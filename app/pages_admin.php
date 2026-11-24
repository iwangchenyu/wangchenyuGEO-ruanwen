<?php
declare(strict_types=1);

/** 后台：概览 / 同步 / 订单 / 询价 / 资源 */

function page_admin(): void
{
    require_admin();
    $stat = [
        'website' => (int) db()->query('SELECT COUNT(*) FROM jf_website')->fetchColumn(),
        'kol'     => (int) db()->query('SELECT COUNT(*) FROM jf_kol')->fetchColumn(),
        'users'   => (int) db()->query('SELECT COUNT(*) FROM jf_users')->fetchColumn(),
        'orders'  => (int) db()->query('SELECT COUNT(*) FROM jf_orders')->fetchColumn(),
        'gmv'     => (int) db()->query('SELECT COALESCE(SUM(amount_cent),0) FROM jf_orders WHERE status NOT IN ("cancelled","refunded")')->fetchColumn(),
        'pending' => (int) db()->query('SELECT COUNT(*) FROM jf_order_items WHERE status="pending_push"')->fetchColumn(),
        'inq'     => (int) db()->query('SELECT COUNT(*) FROM jf_inquiries WHERE status="pending"')->fetchColumn(),
    ];
    $syncs = db()->query('SELECT * FROM jf_sync_log ORDER BY id DESC LIMIT 8')->fetchAll();
    $recent = db()->query('SELECT o.*,u.name,u.mobile FROM jf_orders o LEFT JOIN jf_users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 10')->fetchAll();
    layout_start(['title' => '管理后台']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1100px">
  <div class="sec-h"><div><h2>管理后台</h2><p>资源同步、价格与毛利、订单推送、用户余额</p></div>
    <div class="btn-row">
      <a class="btn btn-ghost btn-sm" href="/admin/pricing">价格与收款</a>
      <a class="btn btn-ghost btn-sm" href="/admin/users">用户与余额</a>
      <a class="btn btn-ghost btn-sm" href="/admin/levels">会员等级</a>
      <a class="btn btn-ghost btn-sm" href="/admin/publishers">资源主与提现</a>
      <form method="post" action="/admin/sync"><?= csrf_field() ?><button class="btn btn-primary btn-sm" type="submit" data-confirm="将从小青蛙开放平台全量拉取网站媒体与自媒体，耗时约 1-3 分钟，继续？">同步上游资源</button></form>
    </div>
  </div>

  <div class="grid3" style="grid-template-columns:repeat(4,1fr);gap:12px">
    <div class="card"><span class="small muted">官媒资源</span><div style="font-size:26px;font-weight:700"><?= e((string) $stat['website']) ?></div></div>
    <div class="card"><span class="small muted">自媒体资源</span><div style="font-size:26px;font-weight:700"><?= e((string) $stat['kol']) ?></div></div>
    <div class="card"><span class="small muted">累计成交</span><div style="font-size:26px;font-weight:700"><?= e(money($stat['gmv'])) ?></div></div>
    <div class="card"><span class="small muted">待处理</span><div style="font-size:26px;font-weight:700"><?= e((string) ($stat['pending'] + $stat['inq'])) ?></div><div class="tiny muted">送审 <?= $stat['pending'] ?> / 询价 <?= $stat['inq'] ?></div></div>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>最近订单</h3><a class="small muted" href="/admin/orders">全部订单 →</a></div>
    <div class="panel-b" style="padding:0 20px">
      <table class="tb">
        <tr><th>订单号</th><th>客户</th><th>金额</th><th>状态</th><th>时间</th><th class="r"></th></tr>
        <?php foreach ($recent as $o): ?>
          <tr><td><a class="mono" href="/admin/orders/<?= (int) $o['id'] ?>"><?= e($o['order_no']) ?></a></td><td class="small"><?= e($o['name'] ?: $o['mobile']) ?></td><td><?= e(money((int) $o['amount_cent'])) ?></td><td><span class="status <?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></td><td class="muted small"><?= e($o['created_at']) ?></td><td class="r"><a class="small" href="/admin/orders/<?= (int) $o['id'] ?>">处理 →</a></td></tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>同步记录</h3><span class="small muted">上游：小青蛙开放平台</span></div>
    <div class="panel-b" style="padding:0 20px">
      <table class="tb">
        <tr><th>时间</th><th>类型</th><th>页数</th><th>条数</th><th>结果</th></tr>
        <?php foreach ($syncs as $s): ?>
          <tr><td class="muted small"><?= e($s['ts']) ?></td><td><?= e($s['kind']) ?></td><td><?= (int) $s['pages'] ?></td><td><?= (int) $s['items'] ?></td><td><?= (int) $s['ok'] ? '<span class="status published">成功</span>' : '<span class="status rejected">' . e($s['msg']) . '</span>' ?></td></tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>
<?php
    layout_end();
}

function act_admin_sync(): void
{
    require_admin();
    csrf_check();
    $t0 = microtime(true);
    $d = sync_dicts();
    $w = sync_media('website');
    $k = sync_media('kol');
    $msg = sprintf('同步完成：字典 %d 条 / 官媒 %d 条（%d 页）/ 自媒体 %d 条（%d 页），耗时 %.1fs',
        $d, $w['items'], $w['pages'], $k['items'], $k['pages'], microtime(true) - $t0);
    flash($msg, ($w['ok'] && $k['ok']) ? 'ok' : 'err');
    redirect('/admin');
}

function page_admin_orders(): void
{
    require_admin();
    $st = db()->query('SELECT o.*,u.name,u.mobile FROM jf_orders o LEFT JOIN jf_users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 60');
    $rows = $st->fetchAll();
    layout_start(['title' => '订单管理']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1100px">
  <div class="sec-h"><div><h2>订单管理</h2><p>点击订单查看条目，失败可重推</p></div><a class="small" href="/admin">回后台</a></div>
  <div class="panel"><div class="panel-b" style="padding:0 20px">
    <table class="tb">
      <tr><th>订单号</th><th>客户</th><th>金额</th><th>状态</th><th>支付</th><th>时间</th><th class="r"></th></tr>
      <?php foreach ($rows as $o): ?>
        <tr><td><a class="mono" href="/admin/orders/<?= (int) $o['id'] ?>"><?= e($o['order_no']) ?></a></td><td class="small"><?= e($o['name'] ?: $o['mobile']) ?></td><td><?= e(money((int) $o['amount_cent'])) ?></td><td><span class="status <?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></td><td class="small muted"><?= e($o['pay_method']) ?></td><td class="muted small"><?= e($o['created_at']) ?></td><td class="r"><a class="small" href="/admin/orders/<?= (int) $o['id'] ?>">详情 →</a></td></tr>
      <?php endforeach; ?>
    </table>
  </div></div>
</div>
<?php
    layout_end();
}

function page_admin_order(int $id): void
{
    require_admin();
    $st = db()->prepare('SELECT * FROM jf_orders WHERE id=?');
    $st->execute([$id]);
    $o = $st->fetch();
    if (!$o) {
        http_response_code(404);
        exit('订单不存在');
    }
    $st = db()->prepare('SELECT * FROM jf_order_items WHERE order_id=? ORDER BY id');
    $st->execute([$id]);
    $items = $st->fetchAll();
    layout_start(['title' => '订单处理']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1000px">
  <div class="sec-h"><div><h2><?= e($o['order_no']) ?></h2><p><?= e(money((int) $o['amount_cent'])) ?> · <?= e($o['created_at']) ?></p></div>
    <div class="btn-row">
      <form method="post" action="/admin/push"><?= csrf_field() ?><input type="hidden" name="order_id" value="<?= (int) $id ?>"><button class="btn btn-primary btn-sm" type="submit">重推失败条目</button></form>
      <form method="post" action="/admin/poll"><?= csrf_field() ?><input type="hidden" name="order_id" value="<?= (int) $id ?>"><button class="btn btn-ghost btn-sm" type="submit">从平台拉状态</button></form>
    </div>
  </div>
  <?php foreach ($items as $it): ?>
    <div class="card" style="margin-bottom:10px">
      <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <div style="min-width:0">
          <b><?= e($it['media_name']) ?></b> <span class="tag tag-muted"><?= e($it['kind']) ?></span>
          <div class="small muted" style="margin-top:4px"><?= e($it['title']) ?></div>
          <div class="small muted">上游单号 <span class="mono"><?= e($it['upstream_nid'] ?: '—') ?></span> · 资源 <?= e($it['upstream_id']) ?></div>
          <?php if ($it['order_url'] !== ''): ?><a class="small" href="<?= e($it['order_url']) ?>" target="_blank"><?= e($it['order_url']) ?></a><?php endif; ?>
          <?php if ($it['message'] !== ''): ?><div class="small" style="color:var(--err);margin-top:4px"><?= e(mb_substr($it['message'], 0, 160)) ?></div><?php endif; ?>
          <?php $rev = j((string) $it['revise_json']); if ($rev !== []): ?>
            <div class="revise-box">
              <b>客户申请改稿 · <?= e((string) ($rev['at'] ?? '')) ?></b>
              <div class="small" style="margin-top:6px">新标题：<?= e((string) ($rev['title'] ?? '')) ?></div>
              <div class="tiny muted" style="margin-top:4px"><?= e(mb_substr((string) ($rev['content'] ?? ''), 0, 140)) ?></div>
              <div class="tiny muted">原因：<?= e((string) ($rev['reason'] ?? '未填')) ?></div>
              <form method="post" action="/admin/orders/revise" style="margin-top:10px">
                <?= csrf_field() ?><input type="hidden" name="item_id" value="<?= (int) $it['id'] ?>">
                <button class="btn btn-accent btn-sm" type="submit">应用改稿到这条稿件</button>
              </form>
            </div>
          <?php endif; ?>
          <?php $evs = art_events((int) $it['id']); if ($evs !== []): ?>
            <div class="ev"><div class="ev-h">事件流水</div>
              <?php foreach ($evs as $ev): ?>
                <div class="ev-row"><b><?= e(art_event_label($ev['event'])) ?></b><span><?= e(art_actor_label($ev['actor'])) ?> · <?= e($ev['created_at']) ?><?= $ev['reason'] !== '' ? ' · ' . e($ev['reason']) : '' ?></span></div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        <div style="text-align:right"><span class="status <?= e($it['status']) ?>"><?= e(status_label($it['status'])) ?></span><div class="small muted" style="margin-top:6px"><?= e(money((int) $it['price_cent'])) ?></div></div>
      </div>
    </div>
  <?php endforeach; ?>
  <a class="small muted" href="/admin/orders">← 回订单列表</a>
</div>
<?php
    layout_end();
}

function act_admin_push(): void
{
    require_admin();
    csrf_check();
    $orderId = int_v(post('order_id'));
    $n = push_order($orderId);
    flash($n > 0 ? "已重推 {$n} 条" : '没有需要重推的条目，或上游仍失败，请看条目错误信息', $n > 0 ? 'ok' : 'err');
    redirect('/admin/orders/' . $orderId);
}

/** 从上游拉状态并回写 */
function poll_order(int $orderId): int
{
    $st = db()->prepare('SELECT * FROM jf_order_items WHERE order_id=? AND upstream_nid<>""');
    $st->execute([$orderId]);
    $items = $st->fetchAll();
    $updated = 0;
    foreach (['website', 'kol', 'b2b'] as $kind) {
        $nids = [];
        foreach ($items as $it) {
            if ($it['kind'] === $kind) {
                $nids[] = (string) $it['upstream_nid'];
            }
        }
        if ($nids === []) {
            continue;
        }
        $data = up_info($kind, $nids);
        if (!isset($data[0]) && isset($data['order_nid'])) {
            $data = [$data];
        }
        foreach ($data as $d) {
            $nid = (string) ($d['order_nid'] ?? '');
            if ($nid === '') {
                continue;
            }
            $status = map_status($kind, (int) ($d['status'] ?? 0));
            $url = (string) ($d['order_url'] ?? '');
            $msg = (string) ($d['refund_info'] ?: ($d['rejection_info'] ?: ($d['message'] ?? '')));
            db()->prepare('UPDATE jf_order_items SET status=?,order_url=?,message=?,updated_at=? WHERE upstream_nid=?')
                ->execute([$status, $url, mb_substr($msg, 0, 200), now(), $nid]);
            $updated++;
        }
    }
    return $updated;
}

function act_admin_poll(): void
{
    require_admin();
    csrf_check();
    $orderId = int_v(post('order_id'));
    $n = poll_order($orderId);
    flash("已从平台更新 {$n} 条状态");
    redirect('/admin/orders/' . $orderId);
}

function page_admin_inquiries(): void
{
    require_admin();
    $rows = db()->query('SELECT i.*,u.name,u.mobile FROM jf_inquiries i LEFT JOIN jf_users u ON u.id=i.user_id ORDER BY i.id DESC LIMIT 50')->fetchAll();
    layout_start(['title' => 'B2B 询价']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1000px">
  <div class="sec-h"><div><h2>B2B 询价</h2><p>报价后客户端可见；成交走合同与账期</p></div><a class="small" href="/admin">回后台</a></div>
  <div class="panel"><div class="panel-b" style="padding:0 20px">
    <table class="tb">
      <tr><th>时间</th><th>公司</th><th>联系</th><th>数量</th><th>预算</th><th>状态</th><th class="r">报价</th></tr>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td class="muted small"><?= e($r['created_at']) ?></td>
          <td><?= e($r['company']) ?></td>
          <td class="small"><?= e($r['contact']) ?> <?= e($r['phone']) ?></td>
          <td><?= (int) $r['qty'] ?> 篇</td>
          <td><?= $r['budget_cent'] > 0 ? e(money((int) $r['budget_cent'])) : '待议' ?></td>
          <td><span class="status <?= e($r['status']) ?>"><?= e(status_label($r['status'])) ?></span></td>
          <td class="r">
            <form method="post" action="/admin/quote" style="display:flex;gap:6px;justify-content:flex-end">
              <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
              <input name="quote" inputmode="numeric" placeholder="合同价/元" style="width:100px;height:32px;border:1px solid var(--line);border-radius:8px;padding:0 8px">
              <button class="btn btn-ghost btn-sm" type="submit">保存</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div></div>
</div>
<?php
    layout_end();
}

function act_admin_quote(): void
{
    require_admin();
    csrf_check();
    $id = int_v(post('id'));
    $quote = int_v(post('quote')) * 100;
    db()->prepare('UPDATE jf_inquiries SET quote_cent=?,status=?,updated_at=? WHERE id=?')
        ->execute([$quote, $quote > 0 ? 'quoted' : 'pending', now(), $id]);
    flash('报价已保存');
    redirect('/admin/inquiries');
}

/* ================= 价格与收款 ================= */

function page_admin_pricing(): void
{
    require_admin();
    $mk = (array) cfg('upstream.markup');
    $min = (int) cfg('upstream.min_margin', 500);

    $stat = [];
    foreach (['website' => 'jf_website', 'kol' => 'jf_kol'] as $kind => $tbl) {
        $r = db()->query("SELECT COUNT(*) c, COALESCE(SUM(cost_cent),0) sc, COALESCE(SUM(price_cent),0) sp FROM $tbl WHERE accept=1")->fetch();
        $stat[$kind] = [
            'c'  => (int) $r['c'],
            'sc' => (int) $r['sc'],
            'sp' => (int) $r['sp'],
        ];
    }
    $b2 = db()->query('SELECT COUNT(*) c, COALESCE(SUM(cost_cent),0) sc, COALESCE(SUM(price_cent),0) sp FROM jf_b2b_products WHERE status=1')->fetch();
    $stat['b2b'] = ['c' => (int) $b2['c'], 'sc' => (int) $b2['sc'], 'sp' => (int) $b2['sp']];

    // 预览：每板块取最低价 / 最高价 / 高权重各一条
    $prev = [];
    $picks = [
        ['website', 'jf_website', 'ORDER BY price_cent ASC LIMIT 1'],
        ['website', 'jf_website', 'ORDER BY price_cent DESC LIMIT 1'],
        ['website', 'jf_website', 'ORDER BY publish_rate DESC, price_cent DESC LIMIT 1'],
        ['kol', 'jf_kol', 'ORDER BY price_cent ASC LIMIT 1'],
        ['kol', 'jf_kol', 'ORDER BY price_cent DESC LIMIT 1'],
        ['kol', 'jf_kol', 'ORDER BY publish_rate DESC, price_cent DESC LIMIT 1'],
    ];
    $seen = [];
    foreach ($picks as [$kind, $tbl, $tail]) {
        $r = db()->query("SELECT id,name,cost_cent,price_cent FROM $tbl WHERE accept=1 $tail")->fetch();
        if (!$r || isset($seen[$tbl . $r['id']])) {
            continue;
        }
        $seen[$tbl . $r['id']] = 1;
        $prev[] = ['kind' => $kind, 'name' => $r['name'], 'cost' => (int) $r['cost_cent'], 'price' => (int) $r['price_cent']];
    }
    foreach (db()->query('SELECT id,name,cost_cent,price_cent FROM jf_b2b_products WHERE status=1 ORDER BY price_cent DESC LIMIT 1') as $r) {
        $prev[] = ['kind' => 'b2b', 'name' => $r['name'], 'cost' => (int) $r['cost_cent'], 'price' => (int) $r['price_cent']];
    }

    $qr = (string) cfg('site.wechat_qr', '');
    $wx = (string) cfg('site.service_wechat', '');

    layout_start(['title' => '价格与收款']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1080px">
  <div class="sec-h"><div><h2>价格与收款</h2><p>整体加价幅度决定所有在售资源的零售价；改完必须重算才生效</p></div><a class="small" href="/admin">回后台</a></div>

  <div class="stat-mini">
    <?php foreach (['website' => '官媒软文', 'kol' => '自媒体', 'b2b' => 'B2B'] as $k => $label):
        $row = $stat[$k];
        $gross = $row['sp'] - $row['sc'];
        $ratio = $row['sc'] > 0 ? $row['sp'] / $row['sc'] : 0;
        $rate = $row['sp'] > 0 ? $gross / $row['sp'] : 0; ?>
      <div class="card">
        <span class="small muted"><?= e($label) ?> · <?= e(number_format($row['c'])) ?> 条</span>
        <b style="display:block;margin-top:6px">×<?= e(number_format($ratio, 3)) ?></b>
        <div class="small muted" style="margin-top:2px">加成倍数</div>
        <div class="small" style="margin-top:8px">毛利率 <b><?= e($row['sp'] > 0 ? number_format($rate * 100, 1) . '%' : '—') ?></b></div>
        <div class="small">总毛利 <b><?= e(money($gross)) ?></b></div>
        <div class="small muted">成本 <?= e(money($row['sc'])) ?> / 售价 <?= e(money($row['sp'])) ?></div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>整体加价幅度</h3><span class="small muted">零售价 = 上游成本 × 倍率，且不低于「成本 + 最低毛利」</span></div>
    <div class="panel-b">
      <form method="post" action="/admin/pricing/save">
        <?= csrf_field() ?>
        <div class="form-grid" style="grid-template-columns:repeat(2,minmax(0,1fr))">
          <div class="form-row"><label>官媒软文倍率（%）</label><input name="mk_website" inputmode="decimal" value="<?= e(number_format((float) ($mk['website'] ?? 1.35) * 100, 0)) ?>"><div class="hint">当前 <?= e(number_format((float) ($mk['website'] ?? 1.35), 2)) ?> 倍</div></div>
          <div class="form-row"><label>自媒体倍率（%）</label><input name="mk_kol" inputmode="decimal" value="<?= e(number_format((float) ($mk['kol'] ?? 1.45) * 100, 0)) ?>"><div class="hint">当前 <?= e(number_format((float) ($mk['kol'] ?? 1.45), 2)) ?> 倍</div></div>
          <div class="form-row"><label>B2B 倍率（%）</label><input name="mk_b2b" inputmode="decimal" value="<?= e(number_format((float) ($mk['b2b'] ?? 1.5) * 100, 0)) ?>"><div class="hint">当前 <?= e(number_format((float) ($mk['b2b'] ?? 1.5), 2)) ?> 倍</div></div>
          <div class="form-row"><label>最低毛利（元 / 篇）</label><input name="min_margin" inputmode="decimal" value="<?= e(number_format($min / 100, 2, '.', '')) ?>"><div class="hint">低价资源的兜底：卖价至少 = 成本 + 这个数</div></div>
        </div>
        <div class="btn-row" style="margin-top:6px">
          <button class="btn btn-primary" type="submit">保存加价设置</button>
          <span class="small muted" style="align-self:center">保存后仅影响之后同步的新资源，存量需点下面的重算</span>
        </div>
      </form>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>调价预览</h3><span class="small muted">按当前设置的倍率计算</span></div>
    <div class="panel-b" style="padding:0 20px">
      <table class="tb">
        <tr><th>板块</th><th>资源</th><th class="r">上游成本</th><th class="r">当前售价</th><th class="r">按新倍率</th><th class="r">差额</th></tr>
        <?php foreach ($prev as $r):
            $m = (float) ($mk[$r['kind']] ?? 1.4);
            $newp = max((int) round($r['cost'] * $m), $r['cost'] + $min);
            $diff = $newp - $r['price']; ?>
          <tr>
            <td class="small"><?= e(['website' => '官媒', 'kol' => '自媒体', 'b2b' => 'B2B'][$r['kind']]) ?></td>
            <td class="small"><?= e($r['name']) ?></td>
            <td class="r mono"><?= e(money($r['cost'])) ?></td>
            <td class="r mono"><?= e(money($r['price'])) ?></td>
            <td class="r mono"><b><?= e(money($newp)) ?></b></td>
            <td class="r mono" style="color:<?= $diff > 0 ? 'var(--ok)' : ($diff < 0 ? 'var(--err)' : 'var(--sub)') ?>"><?= $diff === 0 ? '不变' : ($diff > 0 ? '+' : '') . money($diff) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>重算存量售价</h3><span class="small muted">约 3.9 万条资源，分批执行</span></div>
    <div class="panel-b">
      <p class="small muted" style="margin-bottom:12px">按当前倍率与最低毛利，把在售资源的售价全部重算一遍。改倍率后不点这里，前台价格不会变。</p>
      <form method="post" action="/admin/pricing/recalc"><?= csrf_field() ?><button class="btn btn-accent" type="submit" data-confirm="将按当前倍率重算全部在售资源售价，可能耗时 10-60 秒，继续？">按当前设置重算全部售价</button></form>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>充值收款方式</h3><span class="small muted">客服代充：用户扫码加微信，报手机号入账</span></div>
    <div class="panel-b">
      <div style="display:flex;gap:26px;flex-wrap:wrap;align-items:flex-start">
        <div>
          <?php if ($qr !== ''): ?>
            <img class="qr-img" src="<?= e($qr) ?>" alt="客服微信二维码">
            <form method="post" action="/admin/qr"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><button class="btn btn-ghost btn-sm" type="submit">删除二维码</button></form>
          <?php else: ?>
            <div class="qr-empty">还没有上传客服二维码<br><span class="small">上传后前台充值区会显示</span></div>
          <?php endif; ?>
        </div>
        <div style="flex:1;min-width:260px">
          <form method="post" action="/admin/qr" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-row"><label>上传微信二维码（PNG / JPG / WEBP，≤1MB）</label><input type="file" name="qr" accept="image/png,image/jpeg,image/webp" required></div>
            <button class="btn btn-primary btn-sm" type="submit">上传并启用</button>
          </form>
          <form method="post" action="/admin/qr" style="margin-top:16px">
            <?= csrf_field() ?><input type="hidden" name="do" value="wechat">
            <div class="form-row"><label for="wx-id">客服微信号（前台充值区与页脚会显示）</label><input id="wx-id" name="service_wechat" maxlength="40" value="<?= e($wx) ?>" placeholder="例如 wangshifucn"></div>
            <button class="btn btn-primary btn-sm" type="submit">保存微信号</button>
          </form>
          <p class="hint" style="margin-top:12px">前台充值不再自助到账；用户扫码后由客服在「用户与余额」里代充，余额立即生效并写入流水。</p>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
    layout_end();
}

/* ================= 用户与余额 ================= */

function page_admin_users(): void
{
    $me = require_admin();
    $rows = db()->query('SELECT u.*, (SELECT COUNT(*) FROM jf_orders o WHERE o.user_id=u.id) oc, (SELECT COALESCE(SUM(o.amount_cent),0) FROM jf_orders o WHERE o.user_id=u.id AND o.status NOT IN ("cancelled","refunded")) spent FROM jf_users u ORDER BY u.id')->fetchAll();
    $logs = db()->query('SELECT l.*,u.mobile,u.name FROM jf_wallet_logs l LEFT JOIN jf_users u ON u.id=l.user_id ORDER BY l.id DESC LIMIT 20')->fetchAll();
    layout_start(['title' => '用户与余额']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1080px">
  <div class="sec-h"><div><h2>用户与余额</h2><p>客服代充：按用户手机号入账，写余额流水</p></div><a class="small" href="/admin">回后台</a></div>

  <div class="panel">
    <div class="panel-h"><h3>用户列表</h3><span class="small muted">共 <?= e((string) count($rows)) ?> 个账号</span></div>
    <div class="panel-b" style="padding:0 20px">
      <table class="tb">
        <tr><th>手机号</th><th>称呼</th><th>角色</th><th>等级</th><th class="r">余额</th><th class="r">订单</th><th class="r">累计下单</th><th>注册</th><th class="r">客服代充</th></tr>
        <?php foreach ($rows as $u): ?>
          <tr>
            <td class="mono"><?= e($u['mobile']) ?></td>
            <td><?= e($u['name'] ?: '—') ?></td>
            <td class="small"><?= e($u['role'] === 'admin' ? '管理员' : '客户') ?></td>
            <td>
              <form method="post" action="/admin/users/level" style="display:flex;gap:4px;align-items:center">
                <?= csrf_field() ?><input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                <select name="level_id" style="height:30px;border:1px solid var(--line);border-radius:7px;padding:0 4px;font-size:12.5px">
                  <?php foreach (all_user_levels() as $lvRow): ?>
                    <option value="<?= (int) $lvRow['id'] ?>" <?= (int) $u['level_id'] === (int) $lvRow['id'] ? 'selected' : '' ?>><?= e($lvRow['code'] . ' ' . $lvRow['name']) ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="btn btn-ghost btn-sm" type="submit" style="height:30px;padding:0 8px">改</button>
              </form>
            </td>
            <td class="r mono"><b><?= e(money((int) $u['balance_cent'])) ?></b></td>
            <td class="r"><?= (int) $u['oc'] ?></td>
            <td class="r mono"><?= e(money((int) $u['spent'])) ?></td>
            <td class="muted small"><?= e(substr((string) $u['created_at'], 0, 10)) ?></td>
            <td class="r">
              <form method="post" action="/admin/users/recharge" style="display:flex;gap:6px;justify-content:flex-end">
                <?= csrf_field() ?><input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                <input name="amount" inputmode="decimal" placeholder="金额/元" style="width:90px;height:32px;border:1px solid var(--line);border-radius:8px;padding:0 8px">
                <input name="note" placeholder="备注（可空）" style="width:120px;height:32px;border:1px solid var(--line);border-radius:8px;padding:0 8px">
                <button class="btn btn-ghost btn-sm" type="submit">入账</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>最近余额流水</h3><span class="small muted">含充值、支付、退款</span></div>
    <div class="panel-b" style="padding:0 20px">
      <table class="tb">
        <tr><th>时间</th><th>用户</th><th>类型</th><th class="r">金额</th><th>备注</th></tr>
        <?php foreach ($logs as $l): ?>
          <tr>
            <td class="muted small"><?= e($l['created_at']) ?></td>
            <td class="mono small"><?= e($l['mobile'] ?: '—') ?></td>
            <td class="small"><?= e(['recharge' => '充值', 'pay' => '支付', 'refund' => '退款'][$l['type']] ?? $l['type']) ?></td>
            <td class="r mono" style="color:<?= (int) $l['amount_cent'] > 0 ? 'var(--ok)' : 'var(--ink)' ?>"><?= e(($l['amount_cent'] > 0 ? '+' : '') . money((int) $l['amount_cent'])) ?></td>
            <td class="muted small"><?= e($l['note']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>
<?php
    layout_end();
}

/* ================= 会员等级 ================= */

function page_admin_levels(): void
{
    require_admin();
    $levels = all_user_levels();
    $cnt = [];
    foreach (db()->query('SELECT level_id,COUNT(*) c FROM jf_users GROUP BY level_id') as $r) {
        $cnt[(int) $r['level_id']] = (int) $r['c'];
    }
    layout_start(['title' => '会员等级']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1080px">
  <div class="sec-h"><div><h2>会员等级</h2><p>等级决定下单折扣与授信额度；累计消费达标可自动升级</p></div><a class="small" href="/admin">回后台</a></div>

  <div class="panel">
    <div class="panel-h"><h3>等级列表</h3><span class="small muted">折扣按千分数存：900 = 9 折，1000 = 原价</span></div>
    <div class="panel-b">
      <?php foreach ($levels as $lv): ?>
        <form method="post" action="/admin/levels/save" class="lv-row" style="border-bottom:1px dashed var(--line-2);padding:12px 0">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $lv['id'] ?>">
          <div class="form-row" style="margin:0"><label>编码 / 名称</label>
            <div style="display:flex;gap:6px">
              <input name="code" value="<?= e($lv['code']) ?>" maxlength="16" style="width:76px;height:38px;border:1px solid var(--line);border-radius:8px;padding:0 8px">
              <input name="name" value="<?= e($lv['name']) ?>" maxlength="30" style="flex:1;min-width:0;height:38px;border:1px solid var(--line);border-radius:8px;padding:0 8px">
            </div>
          </div>
          <div class="form-row" style="margin:0"><label>折扣（千分）</label><input name="discount_permille" value="<?= (int) $lv['discount_permille'] ?>" inputmode="numeric" style="height:38px;border:1px solid var(--line);border-radius:8px;padding:0 8px"><div class="hint"><?= e(discount_label((int) $lv['discount_permille'])) ?></div></div>
          <div class="form-row" style="margin:0"><label>授信额度（元）</label><input name="credit" value="<?= e(number_format((int) $lv['credit_cent'] / 100, 2, '.', '')) ?>" inputmode="decimal" style="height:38px;border:1px solid var(--line);border-radius:8px;padding:0 8px"></div>
          <div class="form-row" style="margin:0"><label>升级门槛（累计消费/元）</label><input name="min_spent" value="<?= e(number_format((int) $lv['min_spent_cent'] / 100, 2, '.', '')) ?>" inputmode="decimal" style="height:38px;border:1px solid var(--line);border-radius:8px;padding:0 8px"></div>
          <div class="form-row" style="margin:0"><label>状态</label>
            <select name="status" style="height:38px;border:1px solid var(--line);border-radius:8px;padding:0 6px">
              <option value="1" <?= (int) $lv['status'] === 1 ? 'selected' : '' ?>>启用</option>
              <option value="0" <?= (int) $lv['status'] === 0 ? 'selected' : '' ?>>停用</option>
            </select>
          </div>
          <div style="display:flex;gap:6px;align-items:flex-end;padding-bottom:18px">
            <button class="btn btn-ghost btn-sm" type="submit">保存</button>
            <span class="tiny muted"><?= (int) ($cnt[(int) $lv['id']] ?? 0) ?> 人</span>
          </div>
        </form>
      <?php endforeach; ?>

      <form method="post" action="/admin/levels/save" class="lv-row" style="padding-top:16px">
        <?= csrf_field() ?><input type="hidden" name="id" value="0">
        <div class="form-row" style="margin:0"><label>新增等级编码 / 名称</label>
          <div style="display:flex;gap:6px">
            <input name="code" placeholder="V4" maxlength="16" style="width:76px;height:38px;border:1px solid var(--line);border-radius:8px;padding:0 8px">
            <input name="name" placeholder="钻石会员" maxlength="30" style="flex:1;min-width:0;height:38px;border:1px solid var(--line);border-radius:8px;padding:0 8px">
          </div>
        </div>
        <div class="form-row" style="margin:0"><label>折扣（千分）</label><input name="discount_permille" value="850" inputmode="numeric" style="height:38px;border:1px solid var(--line);border-radius:8px;padding:0 8px"></div>
        <div class="form-row" style="margin:0"><label>授信额度（元）</label><input name="credit" value="0" inputmode="decimal" style="height:38px;border:1px solid var(--line);border-radius:8px;padding:0 8px"></div>
        <div class="form-row" style="margin:0"><label>升级门槛（累计消费/元）</label><input name="min_spent" value="0" inputmode="decimal" style="height:38px;border:1px solid var(--line);border-radius:8px;padding:0 8px"></div>
        <div class="form-row" style="margin:0"><label>状态</label>
          <select name="status" style="height:38px;border:1px solid var(--line);border-radius:8px;padding:0 6px"><option value="1">启用</option><option value="0">停用</option></select>
        </div>
        <div style="display:flex;align-items:flex-end;padding-bottom:18px"><button class="btn btn-primary btn-sm" type="submit">新增等级</button></div>
      </form>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>规则说明</h3></div>
    <div class="panel-b">
      <ul class="small" style="padding-left:18px;line-height:2;color:var(--ink-2)">
        <li>折扣只作用于官媒与自媒体的零售价；B2B 走合同价，不受等级折扣影响。</li>
        <li>购物车与结算页会显示「原价 / 折扣 / 应付」，订单按折后金额扣余额，条目也按折后价记录，退款按条目金额原路退回。</li>
        <li>升级门槛按累计消费计算（不含取消与退款订单）；结算成功后自动比对门槛并升级，只升不降。</li>
        <li>停用等级不影响已绑定用户，他们会回退到排序最前的启用等级。</li>
      </ul>
    </div>
  </div>
</div>
<?php
    layout_end();
}
