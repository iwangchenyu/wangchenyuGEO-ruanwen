<?php
declare(strict_types=1);

/** 账户页：登录 / 注册 / 账户 / 订单 / 订单详情 / 询价 */

function status_label(string $s): string
{
    $map = [
        'pending_push' => '待送审',
        'paid'         => '已支付',
        'processing'   => '处理中',
        'scheduled'    => '已安排',
        'queued'       => '已派单',
        'submitted'    => '已提交',
        'media_reviewing' => '媒体审核中',
        'metrics_captured' => '数据已回填',
        'published'    => '已发布',
        'rejected'     => '已拒稿',
        'after_sale'   => '售后中',
        'refunded'     => '已退款',
        'cancelled'    => '已取消',
        'pending_pay'  => '待支付',
        'pending'      => '待报价',
        'quoted'       => '已报价',
        'contracted'   => '已签约',
    ];
    return $map[$s] ?? $s;
}

function page_login(): void
{
    $next = (string) get('next');
    layout_start(['title' => '登录', 'desc' => '登录及时发，管理媒体投放与订单状态。']);
    ?>
<div class="auth-wrap">
  <div class="auth-card">
    <h1>登录及时发</h1>
    <p class="lead">手机号 + 密码，登录后可下单、充值、查订单状态</p>
    <form method="post" action="/login">
      <?= csrf_field() ?>
      <input type="hidden" name="next" value="<?= e($next) ?>">
      <div class="form-row"><label for="lg-mobile">手机号</label><input id="lg-mobile" name="mobile" inputmode="numeric" maxlength="11" required placeholder="11 位手机号" autocomplete="tel"></div>
      <div class="form-row"><label for="lg-pass">密码</label><input id="lg-pass" type="password" name="password" required placeholder="至少 6 位" autocomplete="current-password"></div>
      <button class="btn btn-primary btn-block btn-lg" type="submit">登录</button>
    </form>
    <div class="auth-foot">还没有账号？<a href="/register">免费注册</a></div>
  </div>
</div>
<?php
    layout_end();
}

function page_register(): void
{
    layout_start(['title' => '注册']);
    ?>
<div class="auth-wrap">
  <div class="auth-card">
    <h1>注册账号</h1>
    <p class="lead">注册后即可选媒体、下单、查稿。企业客户可后续开通账期</p>
    <form method="post" action="/register">
      <?= csrf_field() ?>
      <div class="form-row"><label for="rg-mobile">手机号</label><input id="rg-mobile" name="mobile" inputmode="numeric" maxlength="11" required autocomplete="tel"></div>
      <div class="form-row"><label for="rg-pass">密码</label><input id="rg-pass" type="password" name="password" required minlength="6" autocomplete="new-password"></div>
      <div class="form-row"><label for="rg-name">称呼</label><input id="rg-name" name="name" maxlength="20" placeholder="例如：王先生"></div>
      <div class="form-row"><label for="rg-company">公司（选填）</label><input id="rg-company" name="company" maxlength="40" placeholder="开发票或走 B2B 时填写"></div>
      <button class="btn btn-primary btn-block btn-lg" type="submit">注册</button>
    </form>
    <div class="auth-foot">已有账号？<a href="/login">去登录</a></div>
  </div>
</div>
<?php
    layout_end();
}

function page_account(): void
{
    $u = require_login('/account');
    $st = db()->prepare('SELECT * FROM jf_wallet_logs WHERE user_id=? ORDER BY id DESC LIMIT 8');
    $st->execute([(int) $u['id']]);
    $logs = $st->fetchAll();
    $inq = db()->prepare('SELECT * FROM jf_inquiries WHERE user_id=? ORDER BY id DESC LIMIT 5');
    $inq->execute([(int) $u['id']]);
    $inqs = $inq->fetchAll();
    layout_start(['title' => '我的账户']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:920px">
  <div class="sec-h"><div><h2><?= e($u['name'] ?: '我的账户') ?></h2><p><?= e($u['company'] ?: '个人客户') ?> · <?= e(substr($u['mobile'], 0, 3)) ?>****<?= e(substr($u['mobile'], -4)) ?></p></div><div style="display:flex;gap:8px;flex-wrap:wrap"><a class="btn btn-ghost btn-sm" href="/owner"><?= is_publisher((int) $u['id']) ? '资源主工作台' : '我要卖资源' ?></a><a class="btn btn-ghost btn-sm" href="/orders">我的订单</a></div></div>

  <?php
  $lv = user_level($u);
  $spent = user_spent((int) $u['id']);
  $nx = next_level_for($lv);
  ?>
  <div class="grid3" style="grid-template-columns:repeat(3,minmax(0,1fr))">
    <div class="card">
      <span class="small muted">会员等级</span>
      <div style="font-size:26px;font-weight:700;letter-spacing:-.02em;margin-top:4px"><?= e($lv['name']) ?> <span class="lv-badge"><?= e($lv['code']) ?></span></div>
      <div class="small muted" style="margin-top:6px"><?= e(discount_label((int) $lv['discount_permille'])) ?> · 累计消费 <?= e(money($spent)) ?></div>
      <?php if ($nx): ?>
        <?php $gap = max(0, (int) $nx['min_spent_cent'] - $spent); ?>
        <div class="small" style="margin-top:8px;color:var(--brand)">
          <?= $gap > 0 ? '再消费 ' . e(money($gap)) . ' 升级 ' : '消费已达标，下一档 ' ?><?= e($nx['name']) ?>（<?= e(discount_label((int) $nx['discount_permille'])) ?>）
        </div>
      <?php else: ?>
        <div class="small muted" style="margin-top:8px">已是最高等级</div>
      <?php endif; ?>
    </div>
    <div class="card">
      <span class="small muted">账户余额</span>
      <div style="font-size:32px;font-weight:700;letter-spacing:-.03em;margin-top:4px"><?= e(money((int) $u['balance_cent'])) ?></div>
      <div class="small muted" style="margin-top:6px">余额支付即时到账，退款也退回这里</div>
      <div style="margin-top:14px"><a class="btn btn-primary btn-sm" href="#recharge">充值</a></div>
    </div>
    <div class="card" id="recharge">
      <h3 style="font-size:16px;margin-bottom:10px">扫码充值</h3>
      <?php $qr = (string) cfg('site.wechat_qr', ''); $wx = (string) cfg('site.service_wechat', ''); ?>
      <?php if ($qr !== ''): ?>
        <img class="qr-img" src="<?= e($qr) ?>" alt="客服微信二维码">
      <?php else: ?>
        <div class="qr-empty">客服微信二维码待配置<br><span class="small">可先电话联系 <?= e(cfg('site.tel')) ?></span></div>
      <?php endif; ?>
      <ol class="qr-steps">
        <li>扫码加客服微信<?php if ($wx !== ''): ?>（微信号 <span class="wx-id"><?= e($wx) ?></span>，点一下可全选复制）<?php endif; ?></li>
        <li>报手机号 <?= e(substr($u['mobile'], 0, 3)) ?>****<?= e(substr($u['mobile'], -4)) ?> 与充值金额</li>
        <li>客服代充到账，余额立即可用，并写入流水</li>
      </ol>
      <p class="hint" style="margin-top:10px">充值统一由客服代充，不走自助通道；需要发票请在留言里说明抬头与税号。</p>
    </div>
  </div>

  <div class="panel" style="margin-top:18px">
    <div class="panel-h"><h3>余额流水</h3><a class="small muted" href="/orders">看订单</a></div>
    <div class="panel-b">
      <?php if ($logs === []): ?>
        <p class="small muted">还没有流水</p>
      <?php else: ?>
        <table class="tb">
          <tr><th>时间</th><th>类型</th><th class="r">金额</th><th>备注</th></tr>
          <?php foreach ($logs as $l): ?>
            <tr>
              <td class="muted"><?= e($l['created_at']) ?></td>
              <td><?= e(['recharge' => '充值', 'pay' => '支付', 'refund' => '退款'][$l['type']] ?? $l['type']) ?></td>
              <td class="r" style="color:<?= (int) $l['amount_cent'] > 0 ? 'var(--ok)' : 'var(--ink)' ?>"><?= e(($l['amount_cent'] > 0 ? '+' : '') . money((int) $l['amount_cent'])) ?></td>
              <td class="muted small"><?= e($l['note']) ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      <?php endif; ?>
    </div>
  </div>

  <div class="panel" id="inquiries">
    <div class="panel-h"><h3>B2B 项目询价</h3><a class="small" href="/inquiry">提交新需求 →</a></div>
    <div class="panel-b">
      <?php if ($inqs === []): ?>
        <p class="small muted">还没有询价记录。批量投放建议走 B2B，可谈合同价与账期。</p>
      <?php else: ?>
        <table class="tb">
          <tr><th>提交时间</th><th>公司</th><th>数量</th><th>预算</th><th>状态</th></tr>
          <?php foreach ($inqs as $i): ?>
            <tr><td class="muted"><?= e($i['created_at']) ?></td><td><?= e($i['company']) ?></td><td><?= (int) $i['qty'] ?> 篇</td><td><?= $i['budget_cent'] > 0 ? e(money((int) $i['budget_cent'])) : '待议' ?></td><td><span class="status <?= e($i['status']) ?>"><?= e(status_label($i['status'])) ?></span></td></tr>
          <?php endforeach; ?>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php
    layout_end();
}

function page_orders(): void
{
    $u = require_login('/orders');
    $st = db()->prepare('SELECT o.*, (SELECT GROUP_CONCAT(media_name SEPARATOR "、") FROM jf_order_items WHERE order_id=o.id) names FROM jf_orders o WHERE o.user_id=? ORDER BY o.id DESC LIMIT 40');
    $st->execute([(int) $u['id']]);
    $rows = $st->fetchAll();
    layout_start(['title' => '我的订单']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:980px">
  <div class="sec-h"><div><h2>我的订单</h2><p>拒稿、未收录、链接失效都可以在订单内发起售后</p></div><a class="small" href="/official">继续发稿 →</a></div>
  <div class="panel">
    <div class="panel-b" style="padding:0">
      <?php if ($rows === []): ?>
        <?= empty_state('还没有订单', '<a class="btn btn-primary" href="/official">选个媒体试试</a>') ?>
      <?php else: ?>
        <table class="tb" style="padding:0 20px">
          <tr><th style="padding-left:20px">订单号</th><th>媒体</th><th>金额</th><th>状态</th><th>时间</th><th class="r" style="padding-right:20px">操作</th></tr>
          <?php foreach ($rows as $o): ?>
            <tr>
              <td style="padding-left:20px"><a class="mono" href="/orders/<?= (int) $o['id'] ?>"><?= e($o['order_no']) ?></a></td>
              <td class="small"><?= e(mb_substr((string) $o['names'], 0, 26)) ?></td>
              <td><?= e(money((int) $o['amount_cent'])) ?></td>
              <td><span class="status <?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></td>
              <td class="muted small"><?= e(substr($o['created_at'], 5, 11)) ?></td>
              <td class="r" style="padding-right:20px"><a class="btn btn-ghost btn-sm" href="/orders/<?= (int) $o['id'] ?>">查看</a></td>
            </tr>
          <?php endforeach; ?>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php
    layout_end();
}

function page_order_detail(int $id): void
{
    $u = require_login('/orders');
    $st = db()->prepare('SELECT * FROM jf_orders WHERE id=? AND user_id=?');
    $st->execute([$id, (int) $u['id']]);
    $o = $st->fetch();
    if (!$o) {
        http_response_code(404);
        layout_start(['title' => '订单不存在']);
        echo '<div class="wrap">' . empty_state('订单不存在', '<a class="btn btn-primary" href="/orders">回订单列表</a>') . '</div>';
        layout_end();
        return;
    }
    $st = db()->prepare('SELECT * FROM jf_order_items WHERE order_id=? ORDER BY id');
    $st->execute([$id]);
    $items = $st->fetchAll();
    $invoice = j((string) $o['invoice_json']);
    layout_start(['title' => '订单 ' . $o['order_no']]);
    ?>
<div class="wrap" style="padding-top:26px;max-width:980px">
  <div class="sec-h">
    <div><h2>订单 <?= e($o['order_no']) ?></h2><p>下单时间 <?= e($o['created_at']) ?> · <?= e(money((int) $o['amount_cent'])) ?> · <?= e(status_label($o['status'])) ?></p></div>
    <div class="btn-row">
      <a class="btn btn-ghost btn-sm" href="/orders">返回列表</a>
      <?php if (!in_array($o['status'], ['published', 'cancelled', 'refunded'], true)): ?>
        <form method="post" action="/orders/cancel" onsubmit="return confirm('确认取消整单？已安排的条目可能无法撤回')">
          <?= csrf_field() ?><input type="hidden" name="order_id" value="<?= (int) $o['id'] ?>">
          <button class="btn btn-ghost btn-sm" type="submit">取消订单</button>
        </form>
      <?php endif; ?>
    </div>
  </div>

  <?php foreach ($items as $it): ?>
    <div class="card" style="margin-bottom:12px">
      <div style="display:flex;justify-content:space-between;gap:14px;flex-wrap:wrap">
        <div>
          <h3 style="font-size:16px"><?= e($it['media_name']) ?> <span class="tag tag-muted"><?= $it['kind'] === 'kol' ? '自媒体' : '官媒' ?></span></h3>
          <div class="small muted" style="margin-top:4px"><?= e($it['title']) ?> · <?= e(money((int) $it['price_cent'])) ?></div>
          <?php if ($it['upstream_nid'] !== ''): ?>
            <div class="small muted" style="margin-top:4px">平台单号 <span class="mono"><?= e($it['upstream_nid']) ?></span></div>
          <?php endif; ?>
          <?php if ($it['order_url'] !== ''): ?>
            <div style="margin-top:8px"><a class="small" href="<?= e($it['order_url']) ?>" target="_blank" rel="noopener nofollow">查看已发布链接 ↗</a></div>
          <?php endif; ?>
          <?php if ($it['message'] !== ''): ?>
            <div class="small" style="color:var(--err);margin-top:6px"><?= e(mb_substr($it['message'], 0, 120)) ?></div>
          <?php endif; ?>
        </div>
        <div style="text-align:right">
          <span class="status <?= e($it['status']) ?>"><?= e(status_label($it['status'])) ?></span>
          <?php if (art_can_refund($it) && $it['kind'] !== 'b2b'): ?>
            <div style="margin-top:10px">
              <form method="post" action="/orders/refund">
                <?= csrf_field() ?>
                <input type="hidden" name="item_id" value="<?= (int) $it['id'] ?>">
                <select name="reason" style="height:34px;border-radius:8px;border:1px solid var(--line);padding:0 8px">
                  <option value="1">未收录，申请退款</option>
                  <option value="2">结果与案例不一致</option>
                  <option value="3">链接打不开</option>
                  <option value="4">其他</option>
                </select>
                <input name="info" placeholder="补充说明" style="height:34px;border-radius:8px;border:1px solid var(--line);padding:0 8px;width:150px">
                <button class="btn btn-ghost btn-sm" type="submit">申请退稿</button>
              </form>
            </div>
          <?php elseif (art_can_direct_edit($it) || art_can_request_revise($it)): ?>
            <div style="margin-top:10px"><a class="btn btn-ghost btn-sm" href="/articles?tab=all#item-<?= (int) $it['id'] ?>">改稿</a></div>
          <?php endif; ?>
        </div>
      </div>
      <?php $evs = art_events((int) $it['id']); if ($evs !== []): ?>
        <div class="ev"><div class="ev-h">稿件动态</div>
          <?php foreach (array_slice($evs, 0, 5) as $ev): ?>
            <div class="ev-row"><b><?= e(art_event_label($ev['event'])) ?></b><span><?= e(art_actor_label($ev['actor'])) ?> · <?= e($ev['created_at']) ?><?= $ev['reason'] !== '' ? ' · ' . e($ev['reason']) : '' ?></span></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

  <div class="card">
    <h3 style="font-size:16px;margin-bottom:10px">订单信息</h3>
    <table class="tb">
      <tr><td class="muted" style="width:120px">联系人</td><td><?= e($o['contact_name'] ?: '—') ?> <?= e($o['contact_phone']) ?></td></tr>
      <tr><td class="muted">发票</td><td><?= e(['none' => '未申请', 'normal' => '普票', 'special' => '专票'][$invoice['type'] ?? 'none'] ?? '—') ?><?= !empty($invoice['title']) ? ' · ' . e($invoice['title']) : '' ?></td></tr>
      <tr><td class="muted">支付方式</td><td>账户余额</td></tr>
    </table>
  </div>
</div>
<?php
    layout_end();
}

function page_inquiry(): void
{
    $u = require_login('/inquiry');
    $pid = int_v(get('p'));
    $p = null;
    if ($pid > 0) {
        $st = db()->prepare('SELECT * FROM jf_b2b_products WHERE id=?');
        $st->execute([$pid]);
        $p = $st->fetch() ?: null;
    }
    layout_start(['title' => 'B2B 项目询价', 'nav' => 'b2b']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:680px">
  <div class="sec-h"><div><h2>提交 B2B 项目需求</h2><p>批量投放按项目议价，顾问会给出合同价与账期方案</p></div></div>
  <div class="card">
    <?php if ($p): ?><p class="small muted" style="margin-bottom:14px">目标平台：<b><?= e($p['name']) ?></b> · 参考单价 <?= e(money((int) $p['price_cent'])) ?>/篇</p><?php endif; ?>
    <form method="post" action="/inquiry">
      <?= csrf_field() ?>
      <input type="hidden" name="product_id" value="<?= (int) ($p['id'] ?? 0) ?>">
      <div class="form-grid">
        <div class="form-row"><label>公司名称</label><input name="company" value="<?= e($u['company'] ?? '') ?>" required></div>
        <div class="form-row"><label>联系人</label><input name="contact" value="<?= e($u['name'] ?? '') ?>" required></div>
        <div class="form-row"><label>联系电话</label><input name="phone" value="<?= e($u['mobile']) ?>" required></div>
        <div class="form-row"><label>投放行业</label><input name="industry" placeholder="例如：装修 / 教育 / 医疗"></div>
        <div class="form-row"><label>预计数量（篇）</label><input name="qty" inputmode="numeric" value="50"></div>
        <div class="form-row"><label>预算（元）</label><input name="budget" inputmode="numeric" placeholder="不填则按顾问报价"></div>
      </div>
      <div class="form-row"><label>需求说明</label><textarea name="note" style="min-height:110px" placeholder="投放周期、目标平台、稿件来源、是否需要发票与账期"></textarea></div>
      <button class="btn btn-primary btn-lg btn-block" type="submit">提交需求</button>
    </form>
  </div>
</div>
<?php
    layout_end();
}
