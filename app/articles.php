<?php
declare(strict_types=1);

/** 稿件中心：视图分组、事件流水、草稿箱 */

function art_views(): array
{
    return [
        'all'        => ['label' => '全部稿件', 'status' => null],
        'pending'    => ['label' => '待处理',   'status' => ['pending_push', 'pending', 'paid', 'queued']],
        'publishing' => ['label' => '发布中',   'status' => ['scheduled', 'submitted', 'processing', 'media_reviewing']],
        'published'  => ['label' => '已发布',   'status' => ['published', 'metrics_captured']],
        'problem'    => ['label' => '问题稿件', 'status' => ['rejected', 'after_sale', 'refunded']],
        'finance'    => ['label' => '财务明细', 'status' => null],
    ];
}

/** 单个视图的 where 片段与参数 */
function art_filter(string $view): array
{
    $v = art_views();
    if (!isset($v[$view])) {
        $view = 'all';
    }
    if ($view === 'problem') {
        return [' AND (i.status IN ("rejected","after_sale","refunded") OR (i.revise_json IS NOT NULL AND i.revise_json<>""))', []];
    }
    $st = $v[$view]['status'] ?? null;
    if ($st === null) {
        return ['', []];
    }
    return [' AND i.status IN (' . implode(',', array_fill(0, count($st), '?')) . ')', $st];
}

/** 某视图下的稿件条数与列表 */
function art_items(int $uid, string $view, int $page, int $per = 20): array
{
    [$where, $args] = art_filter($view);
    $base = ' FROM jf_order_items i JOIN jf_orders o ON o.id=i.order_id WHERE o.user_id=?' . $where;
    $allArgs = array_merge([$uid], $args);
    $st = db()->prepare('SELECT COUNT(*)' . $base);
    $st->execute($allArgs);
    $total = (int) $st->fetchColumn();
    $pg = paginate($total, $page, $per, '/articles?tab=' . urlencode($view));
    $st = db()->prepare('SELECT i.*, o.order_no, o.status AS order_status, o.created_at AS order_at' . $base . ' ORDER BY i.id DESC LIMIT ' . (int) $per . ' OFFSET ' . (int) $pg['offset']);
    $st->execute($allArgs);
    return ['rows' => $st->fetchAll(), 'total' => $total, 'pg' => $pg];
}

/** 各视图计数（用于 tab 徽标） */
function art_counts(int $uid): array
{
    $out = [];
    foreach (array_keys(art_views()) as $v) {
        [$where, $args] = art_filter($v);
        $st = db()->prepare('SELECT COUNT(*) FROM jf_order_items i JOIN jf_orders o ON o.id=i.order_id WHERE o.user_id=?' . $where);
        $st->execute(array_merge([$uid], $args));
        $out[$v] = (int) $st->fetchColumn();
    }
    $st = db()->prepare('SELECT COUNT(*) FROM jf_drafts WHERE user_id=?');
    $st->execute([$uid]);
    $out['drafts'] = (int) $st->fetchColumn();
    return $out;
}

/** 一条稿件（含归属校验） */
function art_item(int $itemId, int $uid): ?array
{
    $st = db()->prepare('SELECT i.*, o.order_no, o.user_id, o.status AS order_status FROM jf_order_items i JOIN jf_orders o ON o.id=i.order_id WHERE i.id=?');
    $st->execute([$itemId]);
    $it = $st->fetch();
    if (!$it || (int) $it['user_id'] !== $uid) {
        return null;
    }
    return $it;
}

/** 未提交上游，可直接改 */
function art_can_direct_edit(array $it): bool
{
    return in_array((string) $it['status'], ['pending_push', 'pending', 'paid', 'queued'], true);
}

/** 已送上游但未发布，只能提交改稿申请由运营处理 */
function art_can_request_revise(array $it): bool
{
    return in_array((string) $it['status'], ['scheduled', 'submitted', 'processing', 'media_reviewing'], true);
}

/** 已发布，可申请退稿 */
function art_can_refund(array $it): bool
{
    return in_array((string) $it['status'], ['published', 'metrics_captured'], true);
}

function art_event_add(int $orderId, int $itemId, int $uid, string $actor, string $event, string $reason, array $meta, string $from, string $to): void
{
    db()->prepare('INSERT INTO jf_item_events (order_id,item_id,user_id,actor,event,reason,meta,from_status,to_status,created_at) VALUES (?,?,?,?,?,?,?,?,?,?)')
        ->execute([
            $orderId, $itemId, $uid, $actor, $event, mb_substr($reason, 0, 200),
            $meta === [] ? null : json_encode($meta, JSON_UNESCAPED_UNICODE),
            $from, $to, now(),
        ]);
}

function art_events(int $itemId): array
{
    $st = db()->prepare('SELECT * FROM jf_item_events WHERE item_id=? ORDER BY id DESC LIMIT 20');
    $st->execute([$itemId]);
    return $st->fetchAll();
}

function art_events_by_order(int $orderId): array
{
    $st = db()->prepare('SELECT * FROM jf_item_events WHERE order_id=? ORDER BY id DESC LIMIT 80');
    $st->execute([$orderId]);
    $out = [];
    foreach ($st as $r) {
        $out[(int) $r['item_id']][] = $r;
    }
    return $out;
}

function art_event_label(string $ev): string
{
    return [
        'revise_direct'  => '客户直接改稿',
        'revise_request' => '客户申请改稿',
        'revise_done'    => '运营完成改稿',
        'refund_request' => '客户申请退稿',
        'appeal'         => '客户申诉',
        'publish'        => '资源主出稿',
    ][$ev] ?? $ev;
}

function art_actor_label(string $a): string
{
    return ['user' => '客户', 'admin' => '运营', 'publisher' => '资源主', 'system' => '系统'][$a] ?? $a;
}

/* ---------------- 草稿箱 ---------------- */

function draft_save(int $uid, string $title, string $content, string $remark, array $cart): int
{
    $st = db()->prepare('INSERT INTO jf_drafts (user_id,title,content,remark,cart_json,created_at,updated_at) VALUES (?,?,?,?,?,?,?)');
    $st->execute([$uid, mb_substr($title, 0, 200), (string) $content, mb_substr($remark, 0, 200), json_encode($cart, JSON_UNESCAPED_UNICODE), now(), now()]);
    return (int) db()->lastInsertId();
}

function draft_list(int $uid): array
{
    $st = db()->prepare('SELECT * FROM jf_drafts WHERE user_id=? ORDER BY id DESC LIMIT 50');
    $st->execute([$uid]);
    return $st->fetchAll();
}

function draft_get(int $id, int $uid): ?array
{
    $st = db()->prepare('SELECT * FROM jf_drafts WHERE id=? AND user_id=?');
    $st->execute([$id, $uid]);
    $r = $st->fetch();
    return $r ?: null;
}

function draft_delete(int $id, int $uid): void
{
    db()->prepare('DELETE FROM jf_drafts WHERE id=? AND user_id=?')->execute([$id, $uid]);
}