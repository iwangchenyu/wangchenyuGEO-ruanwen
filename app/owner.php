<?php
declare(strict_types=1);

/**
 * 资源主（供给侧）数据层
 *  - 资源主档案 / 结算比例 / 开通状态
 *  - 资源上架申请、运营审核后写入 jf_website / jf_kol
 *  - 本地履约条目（queued）→ 出稿回写 → 收益入账
 *  - 提现申请与后台审核
 */

function yuan_to_cent(string $yuan): int
{
    $s = preg_replace('/[^0-9.]/', '', $yuan);
    if ($s === '' || !is_numeric($s)) {
        return 0;
    }
    return (int) round(((float) $s) * 100);
}

function is_publisher(int $uid): bool
{
    static $cache = [];
    if (!array_key_exists($uid, $cache)) {
        $st = db()->prepare('SELECT id FROM jf_publishers WHERE user_id=? AND status=1 LIMIT 1');
        $st->execute([$uid]);
        $cache[$uid] = (int) $st->fetchColumn() > 0;
    }
    return $cache[$uid];
}

function pub_profile(int $uid): ?array
{
    $st = db()->prepare('SELECT * FROM jf_publishers WHERE user_id=? LIMIT 1');
    $st->execute([$uid]);
    $r = $st->fetch();
    return $r ?: null;
}

/** 取档案；不存在则按待审核状态建档（status=0） */
function pub_profile_ensure(int $uid, string $name): array
{
    $p = pub_profile($uid);
    if ($p) {
        return $p;
    }
    db()->prepare('INSERT INTO jf_publishers (user_id,name,settle_rate_permille,status) VALUES (?,?,800,0)')
        ->execute([$uid, $name !== '' ? mb_substr($name, 0, 60) : '资源主']);
    return pub_profile($uid) ?? [];
}

function pub_resources(int $pid, string $status = 'all'): array
{
    $sql = 'SELECT * FROM jf_pub_resources WHERE publisher_id=?';
    $args = [$pid];
    if (in_array($status, ['pending', 'online', 'offline', 'rejected'], true)) {
        $sql .= ' AND status=?';
        $args[] = $status;
    }
    $sql .= ' ORDER BY id DESC LIMIT 100';
    $st = db()->prepare($sql);
    $st->execute($args);
    return $st->fetchAll();
}

function pub_resource_add(int $pid, array $d): array
{
    $type = (($d['media_type'] ?? '') === 'selfmedia') ? 'selfmedia' : 'official';
    $name = trim((string) ($d['name'] ?? ''));
    if ($name === '') {
        return ['ok' => false, 'reason' => '资源名称不能为空'];
    }
    $price = yuan_to_cent((string) ($d['price'] ?? '0'));
    if ($price <= 0) {
        return ['ok' => false, 'reason' => ($type === 'official' ? '官媒单篇价' : '自媒体直发价') . '必须大于 0'];
    }
    if ($price > 10000000) {
        return ['ok' => false, 'reason' => '单价过高，请核对（上限 ¥100,000）'];
    }
    $quota = max(1, int_v($d['daily_quota'] ?? 2));
    $hours = max(1, min(240, int_v($d['turnaround_hours'] ?? 24)));
    $pdo = db();
    $pdo->prepare('INSERT INTO jf_pub_resources (publisher_id,media_type,name,platform,domain,region,price_cent,price_direct_cent,price_repost_cent,daily_quota,turnaround_hours,include_web,remark,status,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,"pending",?,?)')
        ->execute([
            $pid, $type, mb_substr($name, 0, 100),
            $type === 'selfmedia' ? mb_substr(trim((string) ($d['platform'] ?? 'wechat')), 0, 30) : '',
            mb_substr(trim((string) ($d['domain'] ?? '')), 0, 100),
            mb_substr(trim((string) ($d['region'] ?? '')), 0, 40),
            $price, $price, (int) round($price * 0.85),
            $quota, $hours, (int) ($d['include_web'] ?? 1) ? 1 : 0,
            mb_substr(trim((string) ($d['remark'] ?? '')), 0, 200),
            now(), now(),
        ]);
    return ['ok' => true, 'id' => (int) $pdo->lastInsertId()];
}

/** 资源主上下架：同步媒体库 accept 标记 */
function pub_resource_toggle(int $id, int $pid): array
{
    $st = db()->prepare('SELECT * FROM jf_pub_resources WHERE id=? AND publisher_id=? LIMIT 1');
    $st->execute([$id, $pid]);
    $r = $st->fetch();
    if (!$r) {
        return ['ok' => false, 'reason' => '资源不存在或不属于你'];
    }
    if (!in_array($r['status'], ['online', 'offline'], true)) {
        return ['ok' => false, 'reason' => '待审核或已驳回的资源不能上下架'];
    }
    $to = $r['status'] === 'online' ? 'offline' : 'online';
    $tbl = $r['media_type'] === 'selfmedia' ? 'jf_kol' : 'jf_website';
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $pdo->prepare('UPDATE jf_pub_resources SET status=?,updated_at=? WHERE id=?')->execute([$to, now(), $id]);
        if ((int) $r['media_id'] > 0) {
            $pdo->prepare('UPDATE ' . $tbl . ' SET accept=? WHERE id=?')->execute([$to === 'online' ? 1 : 0, (int) $r['media_id']]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        return ['ok' => false, 'reason' => '操作失败，请重试'];
    }
    return ['ok' => true, 'status' => $to];
}

/** 资源主视角的接单列表 */
function pub_items(int $pid, string $filter = 'all'): array
{
    $map = [
        'todo'    => ['queued'],
        'doing'   => ['scheduled', 'processing'],
        'done'    => ['published'],
        'problem' => ['rejected', 'after_sale'],
    ];
    $sql = 'SELECT i.id, i.order_id, i.kind, i.media_id, i.media_name, i.price_cent, i.title, i.status,
                   i.order_url, i.message, i.published_at, i.created_at AS item_at,
                   o.order_no, o.created_at AS order_at,
                   COALESCE(w.publisher_id, k.publisher_id) AS pub_id
            FROM jf_order_items i
            JOIN jf_orders o ON o.id = i.order_id
            LEFT JOIN jf_website w ON i.kind = "website" AND w.id = i.media_id
            LEFT JOIN jf_kol k ON i.kind = "kol" AND k.id = i.media_id';
    $args = [];
    $where = [];
    if (isset($map[$filter])) {
        $ph = implode(',', array_fill(0, count($map[$filter]), '?'));
        $where[] = 'i.status IN (' . $ph . ')';
        foreach ($map[$filter] as $v) {
            $args[] = $v;
        }
    }
    $where[] = 'COALESCE(w.publisher_id, k.publisher_id) = ?';
    $args[] = $pid;
    $sql .= ' WHERE ' . implode(' AND ', $where) . ' ORDER BY i.id DESC LIMIT 100';
    $st = db()->prepare($sql);
    $st->execute($args);
    return $st->fetchAll();
}

function pub_counts(int $pid): array
{
    $out = ['todo' => 0, 'doing' => 0, 'done' => 0, 'problem' => 0];
    foreach ($out as $k => $v) {
        $out[$k] = count(pub_items($pid, $k));
    }
    return $out;
}

/** 条目归属的资源主档案 id（非资源主资源返回 0） */
function pub_item_owner(int $itemId): array
{
    $st = db()->prepare('SELECT i.id, i.kind, i.media_id, i.status, i.price_cent, i.order_id,
                COALESCE(w.publisher_id, k.publisher_id) AS pub_id
            FROM jf_order_items i
            LEFT JOIN jf_website w ON i.kind = "website" AND w.id = i.media_id
            LEFT JOIN jf_kol k ON i.kind = "kol" AND k.id = i.media_id
            WHERE i.id = ? LIMIT 1');
    $st->execute([$itemId]);
    return $st->fetch() ?: [];
}

/** 发布成功后按结算比例记收益（按条目幂等） */
function pub_settle_item(int $itemId): void
{
    $it = pub_item_owner($itemId);
    if (!$it || (int) $it['pub_id'] === 0) {
        return;
    }
    $ps = db()->prepare('SELECT * FROM jf_publishers WHERE id=? LIMIT 1');
    $ps->execute([(int) $it['pub_id']]);
    $prof = $ps->fetch();
    if (!$prof) {
        return;
    }
    $gross = (int) $it['price_cent'];
    $rate  = (int) $prof['settle_rate_permille'];
    $net   = (int) round($gross * $rate / 1000);
    $fee   = $gross - $net;
    db()->prepare('INSERT INTO jf_income_records (publisher_id,order_id,item_id,gross_cent,rate_permille,fee_cent,net_cent,status,created_at)
                   VALUES (?,?,?,?,?,?,?,"available",?)
                   ON DUPLICATE KEY UPDATE gross_cent=VALUES(gross_cent),rate_permille=VALUES(rate_permille),fee_cent=VALUES(fee_cent),net_cent=VALUES(net_cent)')
        ->execute([(int) $prof['id'], (int) $it['order_id'], $itemId, $gross, $rate, $fee, $net, now()]);
}

function pub_income(int $pid): array
{
    $st = db()->prepare('SELECT COALESCE(SUM(gross_cent),0) g, COALESCE(SUM(fee_cent),0) f, COALESCE(SUM(net_cent),0) n FROM jf_income_records WHERE publisher_id=?');
    $st->execute([$pid]);
    $row = $st->fetch() ?: ['g' => 0, 'f' => 0, 'n' => 0];
    $st2 = db()->prepare('SELECT status, COALESCE(SUM(amount_cent),0) a FROM jf_withdrawals WHERE publisher_id=? GROUP BY status');
    $st2->execute([$pid]);
    $wg = ['applying' => 0, 'approved' => 0, 'paid' => 0, 'rejected' => 0];
    foreach ($st2->fetchAll() as $w) {
        $wg[$w['status']] = (int) $w['a'];
    }
    $net = (int) $row['n'];
    $locked = $wg['applying'] + $wg['approved'] + $wg['paid'];
    return [
        'gross'       => (int) $row['g'],
        'fee'         => (int) $row['f'],
        'net'         => $net,
        'withdrawing' => $wg['applying'] + $wg['approved'],
        'withdrawn'   => $wg['paid'],
        'available'   => max(0, $net - $locked),
    ];
}

function pub_income_list(int $pid, int $limit = 30): array
{
    $st = db()->prepare('SELECT r.*, o.order_no FROM jf_income_records r LEFT JOIN jf_orders o ON o.id=r.order_id WHERE r.publisher_id=? ORDER BY r.id DESC LIMIT ' . $limit);
    $st->execute([$pid]);
    return $st->fetchAll();
}

function pub_withdraw_list(int $pid, int $limit = 20): array
{
    $st = db()->prepare('SELECT * FROM jf_withdrawals WHERE publisher_id=? ORDER BY id DESC LIMIT ' . $limit);
    $st->execute([$pid]);
    return $st->fetchAll();
}

function pub_withdraw_apply(int $pid, int $cent): array
{
    if ($cent < 10000) {
        return ['ok' => false, 'reason' => '单次提现不低于 ¥100'];
    }
    $sum = pub_income($pid);
    if ($cent > $sum['available']) {
        return ['ok' => false, 'reason' => '可提现金额不足（当前 ' . money($sum['available']) . '）'];
    }
    $fee = (int) round($cent * 0.1);
    $net = $cent - $fee;
    $pdo = db();
    $pdo->prepare('INSERT INTO jf_withdrawals (publisher_id,amount_cent,fee_cent,net_cent,status,remark,created_at) VALUES (?,?,?,?,"applying",?,?)')
        ->execute([$pid, $cent, $fee, $net, '提现手续费 10%', now()]);
    return ['ok' => true, 'id' => (int) $pdo->lastInsertId(), 'fee' => $fee, 'net' => $net];
}

/** 运营审核：资源上架 / 驳回 */
function pub_res_review(int $id, string $act, string $reason = ''): array
{
    $st = db()->prepare('SELECT r.*, p.settle_rate_permille FROM jf_pub_resources r JOIN jf_publishers p ON p.id=r.publisher_id WHERE r.id=? LIMIT 1');
    $st->execute([$id]);
    $r = $st->fetch();
    if (!$r) {
        return ['ok' => false, 'reason' => '资源不存在'];
    }
    if ($act === 'reject') {
        db()->prepare('UPDATE jf_pub_resources SET status="rejected",reject_reason=?,updated_at=? WHERE id=?')
            ->execute([mb_substr(trim($reason) !== '' ? trim($reason) : '不符合上架要求', 0, 200), now(), $id]);
        return ['ok' => true];
    }
    if ($r['status'] !== 'pending') {
        return ['ok' => false, 'reason' => '只有待审核资源可以审核'];
    }
    $price = (int) $r['price_cent'];
    $cost  = (int) round($price * (int) $r['settle_rate_permille'] / 1000);
    $remark = (string) $r['remark'];
    $pdo = db();
    try {
        if ($r['media_type'] === 'selfmedia') {
            $platform = in_array((string) $r['platform'], ['weibo', 'wechat', 'douyin', 'xhs', 'toutiao', 'bili', 'zhihu'], true)
                ? (string) $r['platform'] : 'wechat';
            $pdo->prepare('INSERT INTO jf_kol (upstream_id,name,platform,cost_cent,price_cent,avg_seconds,remark,accept,publisher_id) VALUES (?,?,?,?,?,?,?,1,?)')
                ->execute(['pub-' . $id, $r['name'], $platform, $cost, $price, (int) $r['turnaround_hours'] * 3600, $remark, (int) $r['publisher_id']]);
        } else {
            $pdo->prepare('INSERT INTO jf_website (upstream_id,name,cost_cent,price_cent,avg_seconds,remark,accept,publisher_id) VALUES (?,?,?,?,?,?,1,?)')
                ->execute(['pub-' . $id, $r['name'], $cost, $price, (int) $r['turnaround_hours'] * 3600, $remark, (int) $r['publisher_id']]);
        }
        $mid = (int) $pdo->lastInsertId();
        $pdo->prepare('UPDATE jf_pub_resources SET status="online",media_id=?,reject_reason="",updated_at=? WHERE id=?')
            ->execute([$mid, now(), $id]);
        return ['ok' => true, 'media_id' => $mid, 'cost' => $cost, 'price' => $price];
    } catch (Throwable $e) {
        error_log('[JF] pub_res_review ' . $e->getMessage());
        return ['ok' => false, 'reason' => '上架失败，请检查资源名称与价格后重试'];
    }
}

/** 运营审核：提现 */
function pub_wd_review(int $id, string $act): array
{
    $map = ['approve' => 'approved', 'paid' => 'paid', 'reject' => 'rejected'];
    if (!isset($map[$act])) {
        return ['ok' => false, 'reason' => '未知操作'];
    }
    $st = db()->prepare('SELECT * FROM jf_withdrawals WHERE id=? LIMIT 1');
    $st->execute([$id]);
    $w = $st->fetch();
    if (!$w) {
        return ['ok' => false, 'reason' => '提现单不存在'];
    }
    if ($act === 'paid' && $w['status'] !== 'approved') {
        return ['ok' => false, 'reason' => '只有已通过的提现单可以标记打款'];
    }
    if ($act === 'approve' && $w['status'] !== 'applying') {
        return ['ok' => false, 'reason' => '只有审核中的提现单可以审批'];
    }
    if ($act === 'reject' && !in_array($w['status'], ['applying', 'approved'], true)) {
        return ['ok' => false, 'reason' => '该提现单不能驳回'];
    }
    db()->prepare('UPDATE jf_withdrawals SET status=?,updated_at=? WHERE id=?')->execute([$map[$act], now(), $id]);
    return ['ok' => true];
}

function pub_resource_get(int $id, int $pid): ?array
{
    $st = db()->prepare('SELECT * FROM jf_pub_resources WHERE id=? AND publisher_id=? LIMIT 1');
    $st->execute([$id, $pid]);
    $r = $st->fetch();
    return $r ?: null;
}

/**
 * 编辑自有资源：只允许改价格 / 配额 / 时效 / 备注。
 * 名称、域名、平台不可改，避免用「改价」入口把审核过的资源换成另一个渠道。
 * 已上架的改价立即同步到 jf_website / jf_kol；已驳回的自改后回到待审核。
 */
function pub_resource_update(int $id, int $pid, array $d): array
{
    $r = pub_resource_get($id, $pid);
    if (!$r) {
        return ['ok' => false, 'reason' => '资源不存在或不属于你'];
    }
    $price = yuan_to_cent((string) ($d['price'] ?? '0'));
    if ($price <= 0) {
        return ['ok' => false, 'reason' => '价格必须大于 0'];
    }
    if ($price > 10000000) {
        return ['ok' => false, 'reason' => '单价过高，请核对（上限 ¥100,000）'];
    }
    $quota  = max(1, int_v($d['daily_quota'] ?? 2));
    $hours  = max(1, min(240, int_v($d['turnaround_hours'] ?? 24)));
    $remark = mb_substr(trim((string) ($d['remark'] ?? '')), 0, 200);
    $ps = db()->prepare('SELECT settle_rate_permille FROM jf_publishers WHERE id=? LIMIT 1');
    $ps->execute([$pid]);
    $rate = (int) $ps->fetchColumn();
    $cost = (int) round($price * $rate / 1000);
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $pdo->prepare('UPDATE jf_pub_resources SET price_cent=?,price_direct_cent=?,price_repost_cent=?,daily_quota=?,turnaround_hours=?,remark=?,
                reject_reason=IF(status="rejected","",reject_reason), status=IF(status="rejected","pending",status), updated_at=? WHERE id=?')
            ->execute([$price, $price, (int) round($price * 0.85), $quota, $hours, $remark, now(), $id]);
        if ((int) $r['media_id'] > 0) {
            $tbl = $r['media_type'] === 'selfmedia' ? 'jf_kol' : 'jf_website';
            $pdo->prepare('UPDATE ' . $tbl . ' SET price_cent=?,cost_cent=?,avg_seconds=?,remark=? WHERE id=? AND publisher_id=?')
                ->execute([$price, $cost, $hours * 3600, $remark, (int) $r['media_id'], $pid]);
        }
        // 改价留痕：只有价格 / 配额 / 时效实际变化时才记一条，谁改的、什么时候、从多少到多少
        $changed = (int) $r['price_cent'] !== $price
            || (int) $r['daily_quota'] !== $quota
            || (int) $r['turnaround_hours'] !== $hours;
        if ($changed) {
            $me = current_user();
            $pdo->prepare('INSERT INTO jf_pub_price_logs (resource_id,publisher_id,user_id,old_price_cent,new_price_cent,old_quota,new_quota,old_hours,new_hours,created_at) VALUES (?,?,?,?,?,?,?,?,?,?)')
                ->execute([
                    $id, $pid, (int) ($me['id'] ?? 0),
                    (int) $r['price_cent'], $price,
                    (int) $r['daily_quota'], $quota,
                    (int) $r['turnaround_hours'], $hours,
                    now(),
                ]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        error_log('[JF] pub_resource_update ' . $e->getMessage());
        return ['ok' => false, 'reason' => '保存失败，请重试'];
    }
    return ['ok' => true, 'price' => $price, 'cost' => $cost, 'rate' => $rate, 'relisted' => $r['status'] === 'rejected'];
}

/** 某个资源的改价记录（含操作人） */
function pub_price_logs(int $resId, int $limit = 10): array
{
    $st = db()->prepare('SELECT l.*, u.name AS uname, u.mobile FROM jf_pub_price_logs l LEFT JOIN jf_users u ON u.id=l.user_id WHERE l.resource_id=? ORDER BY l.id DESC LIMIT ' . $limit);
    $st->execute([$resId]);
    return $st->fetchAll();
}

/** 批量取多个资源各自最近一次改价，用于后台列表 */
function pub_price_logs_latest(int $limit = 300): array
{
    $rows = db()->query('SELECT resource_id,old_price_cent,new_price_cent,old_quota,new_quota,old_hours,new_hours,created_at FROM jf_pub_price_logs ORDER BY id DESC LIMIT ' . $limit)->fetchAll();
    $map = [];
    foreach ($rows as $r) {
        if (!isset($map[(int) $r['resource_id']])) {
            $map[(int) $r['resource_id']] = $r;
        }
    }
    return $map;
}