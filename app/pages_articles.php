<?php
declare(strict_types=1);

/** 稿件中心与改稿/退稿动作 */

function art_tab_url(string $tab): string
{
    return '/articles?tab=' . urlencode($tab);
}

function art_status_chip(array $it): string
{
    $s = (string) $it['status'];
    $cls = in_array($s, ['rejected', 'after_sale', 'refunded'], true) ? 'revise' : $s;
    $label = status_label($s);
    if ($s === 'queued') {
        $label = '已派资源主';
    }
    if (!empty($it['revise_json'])) {
        return '<span class="status revise">改稿待处理</span>';
    }
    return '<span class="status ' . e($cls) . '">' . e($label) . '</span>';
}

function page_articles(): void
{
    $u = require_login('/articles');
    $uid = (int) $u['id'];
    $tab = (string) get('tab', 'all');
    $views = art_views();
    if ($tab !== 'drafts' && !isset($views[$tab])) {
        $tab = 'all';
    }
    $page = max(1, int_v(get('page', 1)));
    $counts = art_counts($uid);
    layout_start(['title' => '我的稿件', 'nav' => 'articles']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1120px">
  <div class="sec-h">
    <div><h2>我的稿件</h2><p>按稿件维度跟踪：待处理、发布中、已发布、问题稿件与资金流水；草稿存在草稿箱，不占订单</p></div>
    <a class="small" href="/official">再发一篇 →</a>
  </div>

  <div class="tabs" role="tablist">
    <?php foreach ($views as $k => $v): ?>
      <a class="tab <?= $tab === $k ? 'on' : '' ?>" href="<?= e(art_tab_url($k)) ?>" role="tab">
        <?= e($v['label']) ?><i><?= (int) ($counts[$k] ?? 0) ?></i>
      </a>
    <?php endforeach; ?>
    <a class="tab <?= $tab === 'drafts' ? 'on' : '' ?>" href="<?= e(art_tab_url('drafts')) ?>" role="tab">
      草稿箱<i><?= (int) ($counts['drafts'] ?? 0) ?></i>
    </a>
  </div>

  <?php if ($tab === 'drafts'): ?>
    <?php $drafts = draft_list($uid); ?>
    <div class="panel"><div class="panel-b" style="padding:0">
      <?php if ($drafts === []): ?>
        <?= empty_state('草稿箱是空的：在结算页点「存草稿」即可暂存未提交的稿件', '<a class="btn btn-primary" href="/official">去选媒体</a>') ?>
      <?php else: ?>
        <table class="tb" style="padding:0 18px">
          <tr><th style="padding-left:18px">草稿标题</th><th>媒体</th><th>保存时间</th><th class="r" style="padding-right:18px">操作</th></tr>
          <?php foreach ($drafts as $d): ?>
            <?php $cart = json_decode((string) $d['cart_json'], true) ?: []; ?>
            <tr>
              <td style="padding-left:18px">
                <b><?= e($d['title'] !== '' ? mb_substr($d['title'], 0, 30) : '（未填标题）') ?></b>
                <div class="tiny muted"><?= e(mb_substr(trim(strip_tags((string) $d['content'])), 0, 42)) ?: '正文为空' ?></div>
              </td>
              <td class="small"><?= e((string) count($cart)) ?> 个发布位</td>
              <td class="small muted"><?= e(substr((string) $d['updated_at'], 5, 11)) ?></td>
              <td class="r" style="padding-right:18px">
                <form method="post" action="/drafts/restore" style="display:inline">
                  <?= csrf_field() ?><input type="hidden" name="draft_id" value="<?= (int) $d['id'] ?>">
                  <button class="btn btn-primary btn-sm" type="submit" <?= $cart === [] ? 'disabled title="请先在媒体列表加车"' : '' ?>>继续发稿</button>
                </form>
                <form method="post" action="/drafts/delete" style="display:inline" onsubmit="return confirm('删除这份草稿？')">
                  <?= csrf_field() ?><input type="hidden" name="draft_id" value="<?= (int) $d['id'] ?>">
                  <button class="btn btn-ghost btn-sm" type="submit">删除</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      <?php endif; ?>
    </div></div>
  <?php else: ?>
    <?php $res = art_items($uid, $tab, $page); ?>
    <div class="panel"><div class="panel-b" style="padding:0">
      <?php if ($res['rows'] === []): ?>
        <?= empty_state('这个视图还没有稿件', '<a class="btn btn-primary" href="/official">去选媒体</a>') ?>
      <?php else: ?>
        <table class="tb" style="padding:0 18px">
          <tr>
            <th style="padding-left:18px">稿件 / 媒体</th><th>订单</th><th>金额</th><th>状态</th><th>更新</th><th class="r" style="padding-right:18px">操作</th>
          </tr>
          <?php foreach ($res['rows'] as $it): ?>
            <tr id="item-<?= (int) $it['id'] ?>">
              <td style="padding-left:18px;max-width:330px">
                <b><?= e(mb_substr((string) $it['title'], 0, 34)) ?></b>
                <div class="tiny muted"><?= e($it['media_name']) ?> · <?= $it['kind'] === 'kol' ? '自媒体' : '官媒' ?></div>
                <?php if (!empty($it['revise_json'])): ?>
                  <div class="tiny" style="color:var(--accent);margin-top:4px">已提交改稿申请，等待运营处理</div>
                <?php elseif ($it['message'] !== ''): ?>
                  <div class="tiny muted"><?= e(mb_substr((string) $it['message'], 0, 40)) ?></div>
                <?php endif; ?>
              </td>
              <td class="small"><a class="mono" href="/orders/<?= (int) $it['order_id'] ?>"><?= e($it['order_no']) ?></a></td>
              <td><?= e(money((int) $it['price_cent'])) ?></td>
              <td><?= art_status_chip($it) ?></td>
              <td class="small muted"><?= e(substr((string) $it['updated_at'], 5, 11)) ?></td>
              <td class="r" style="padding-right:18px;min-width:130px">
                <a class="btn btn-ghost btn-sm" href="/orders/<?= (int) $it['order_id'] ?>">查看</a>
                <?php if (art_can_direct_edit($it) || art_can_request_revise($it)): ?>
                  <details class="art-ops">
                    <summary class="btn btn-ghost btn-sm">改稿</summary>
                    <form method="post" action="/orders/revise" class="art-form">
                      <?= csrf_field() ?><input type="hidden" name="item_id" value="<?= (int) $it['id'] ?>">
                      <label>新标题<input name="title" maxlength="120" value="<?= e((string) $it['title']) ?>" required></label>
                      <label>新正文<textarea name="content" rows="5" required><?= e((string) $it['content']) ?></textarea></label>
                      <label>改稿原因<input name="reason" maxlength="200" placeholder="例如：标题需带品牌词"></label>
                      <button class="btn btn-accent btn-sm" type="submit"><?= art_can_direct_edit($it) ? '直接改稿' : '提交改稿申请' ?></button>
                      <?php if (art_can_request_revise($it)): ?><p class="tiny muted">该稿已送上游，平台无改稿接口，运营会按新稿线下处理并回填。</p><?php endif; ?>
                    </form>
                  </details>
                <?php elseif (art_can_refund($it)): ?>
                  <details class="art-ops">
                    <summary class="btn btn-ghost btn-sm">退稿</summary>
                    <form method="post" action="/orders/refund" class="art-form">
                      <?= csrf_field() ?><input type="hidden" name="item_id" value="<?= (int) $it['id'] ?>">
                      <label>退稿原因
                        <select name="reason">
                          <option value="1">未收录，申请退款</option>
                          <option value="2">结果与案例不一致</option>
                          <option value="3">链接打不开</option>
                          <option value="4">其他（补充说明）</option>
                        </select>
                      </label>
                      <label>补充说明<input name="info" maxlength="200" placeholder="选填"></label>
                      <button class="btn btn-ghost btn-sm" type="submit">提交退稿申请</button>
                    </form>
                  </details>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      <?php endif; ?>
    </div></div>
    <?php if ($res['pg']['pages'] > 1): ?>
      <div class="pager">
        <?php foreach ($res['pg']['links'] as $l): ?>
          <?php if (!empty($l['gap'])): ?><span>…</span>
          <?php else: ?><a class="<?= $l['n'] === $res['pg']['page'] ? 'on' : '' ?>" href="<?= e($l['url']) ?>"><?= e((string) $l['n']) ?></a><?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if ($tab === 'finance'): ?>
      <p class="hint" style="margin-top:10px">财务口径：金额为条目成交价（已含会员折扣）；「已退款」条目款项已退回账户余额，可在账户页流水核对。</p>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php
    layout_end();
}

/* ---------------- 草稿动作 ---------------- */

function act_draft_save(): void
{
    $u = require_login('/checkout');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/checkout');
    }
    csrf_check();
    $title = trim((string) post('title'));
    $content = (string) post('content');
    $remark = trim((string) post('remark'));
    if ($title === '' && trim($content) === '') {
        flash('标题和正文都是空的，没什么可存', 'err');
        redirect('/checkout');
    }
    draft_save((int) $u['id'], $title, $content, $remark, $_SESSION['cart'] ?? []);
    flash('已存入草稿箱，购物车保留，可随时回来提交');
    redirect(art_tab_url('drafts'));
}

function act_draft_restore(): void
{
    $u = require_login('/articles');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect(art_tab_url('drafts'));
    }
    csrf_check();
    $d = draft_get(int_v(post('draft_id')), (int) $u['id']);
    if (!$d) {
        flash('草稿不存在', 'err');
        redirect(art_tab_url('drafts'));
    }
    $cart = json_decode((string) $d['cart_json'], true);
    if (!is_array($cart) || $cart === []) {
        flash('这份草稿没有关联发布位，请先在媒体列表加车', 'err');
        redirect(art_tab_url('drafts'));
    }
    $_SESSION['cart'] = $cart;
    $_SESSION['draft_restore'] = ['title' => (string) $d['title'], 'content' => (string) $d['content'], 'remark' => (string) $d['remark']];
    flash('已恢复草稿内容与购物车，确认后支付提交');
    redirect('/checkout');
}

function act_draft_delete(): void
{
    $u = require_login('/articles');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect(art_tab_url('drafts'));
    }
    csrf_check();
    draft_delete(int_v(post('draft_id')), (int) $u['id']);
    flash('草稿已删除');
    redirect(art_tab_url('drafts'));
}

/* ---------------- 改稿与退稿 ---------------- */

function act_revise(): void
{
    $u = require_login('/articles');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/articles');
    }
    csrf_check();
    $it = art_item(int_v(post('item_id')), (int) $u['id']);
    if (!$it) {
        flash('稿件不存在', 'err');
        redirect('/articles');
    }
    $back = '/orders/' . (int) $it['order_id'] . '#item-' . (int) $it['id'];
    $title = trim((string) post('title'));
    $content = trim((string) post('content'));
    $reason = trim((string) post('reason'));
    if (mb_strlen($title) < 4) {
        flash('标题太短，至少 4 个字', 'err');
        redirect($back);
    }
    if (mb_strlen($content) < 30) {
        flash('正文太短，至少 30 个字', 'err');
        redirect($back);
    }
    $from = (string) $it['status'];
    if (art_can_direct_edit($it)) {
        $msg = $from === 'queued' ? '客户已改稿，请按新标题与正文出稿' : (string) $it['message'];
        db()->prepare('UPDATE jf_order_items SET title=?,content=?,message=?,updated_at=? WHERE id=?')
            ->execute([$title, $content, $msg, now(), (int) $it['id']]);
        art_event_add((int) $it['order_id'], (int) $it['id'], (int) $u['id'], 'user', 'revise_direct', $reason, ['title' => $title], $from, $from);
        flash('稿件已按新版本更新' . ($from === 'queued' ? '，已通知资源主' : ''));
    } elseif (art_can_request_revise($it)) {
        $rev = json_encode(['title' => $title, 'content' => $content, 'reason' => $reason, 'at' => now(), 'by' => (int) $u['id']], JSON_UNESCAPED_UNICODE);
        db()->prepare('UPDATE jf_order_items SET revise_json=?,updated_at=? WHERE id=?')->execute([$rev, now(), (int) $it['id']]);
        art_event_add((int) $it['order_id'], (int) $it['id'], (int) $u['id'], 'user', 'revise_request', $reason, ['title' => $title], $from, $from);
        flash('改稿申请已提交，运营处理后会回填结果');
    } else {
        flash('当前状态不能改稿；已发布的稿件请申请退稿', 'err');
    }
    redirect($back);
}

function act_refund_request(): void
{
    $u = require_login('/articles');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/articles');
    }
    csrf_check();
    $it = art_item(int_v(post('item_id')), (int) $u['id']);
    if (!$it) {
        flash('稿件不存在', 'err');
        redirect('/articles');
    }
    $back = '/orders/' . (int) $it['order_id'] . '#item-' . (int) $it['id'];
    if (!art_can_refund($it)) {
        flash('只有已发布的稿件可以申请退稿', 'err');
        redirect($back);
    }
    $reasonId = max(1, min(4, int_v(post('reason', 1))));
    $info = trim((string) post('info'));
    $from = (string) $it['status'];
    $msg = '';
    if ((string) $it['upstream_nid'] !== '' && $it['kind'] !== 'b2b') {
        [$ok, $err] = up_reject((string) $it['kind'], (string) $it['upstream_nid'], $reasonId, $info);
        if (!$ok) {
            flash('退稿申请提交失败：' . $err, 'err');
            redirect($back);
        }
        $msg = mb_substr('退稿申请已提交上游：' . $info, 0, 160);
    } else {
        $msg = mb_substr('退稿申请待运营处理' . ($info !== '' ? '：' . $info : ''), 0, 160);
    }
    db()->prepare('UPDATE jf_order_items SET status="after_sale",message=?,updated_at=? WHERE id=?')
        ->execute([$msg, now(), (int) $it['id']]);
    art_event_add((int) $it['order_id'], (int) $it['id'], (int) $u['id'], 'user', 'refund_request',
        ['未收录，申请退款', '结果与案例不一致', '链接打不开', '其他'][$reasonId - 1] . ($info !== '' ? '：' . $info : ''),
        ['reason_id' => $reasonId], $from, 'after_sale');
    flash('退稿申请已提交，处理结果会在稿件里更新');
    redirect($back);
}

/* ---------------- 后台：应用改稿 ---------------- */

function act_admin_revise_apply(): void
{
    $me = require_admin();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/admin/orders');
    }
    csrf_check();
    $itemId = int_v(post('item_id'));
    $st = db()->prepare('SELECT * FROM jf_order_items WHERE id=?');
    $st->execute([$itemId]);
    $it = $st->fetch();
    if (!$it) {
        flash('条目不存在', 'err');
        redirect('/admin/orders');
    }
    $rev = json_decode((string) $it['revise_json'], true);
    if (!is_array($rev) || trim((string) ($rev['title'] ?? '')) === '') {
        flash('这条没有待处理的改稿申请', 'err');
        redirect('/admin/orders/' . (int) $it['order_id']);
    }
    $title = (string) $rev['title'];
    $content = (string) ($rev['content'] ?? '');
    $msg = (string) $it['status'] === 'queued' ? '改稿已应用，请按新稿出稿' : (string) $it['message'];
    db()->prepare('UPDATE jf_order_items SET title=?,content=?,revise_json=NULL,revised_at=?,message=?,updated_at=? WHERE id=?')
        ->execute([$title, $content, now(), $msg, now(), $itemId]);
    art_event_add((int) $it['order_id'], $itemId, (int) $me['id'], 'admin', 'revise_done',
        (string) ($rev['reason'] ?? ''), ['title' => $title], (string) $it['status'], (string) $it['status']);
    flash('改稿已应用到稿件；若条目仍是「待送审」，请回订单点「重推失败条目」重新提交上游');
    redirect('/admin/orders/' . (int) $it['order_id']);
}