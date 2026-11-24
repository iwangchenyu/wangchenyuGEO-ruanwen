<?php
declare(strict_types=1);

/** 资源主（供给侧）：工作台 / 我的资源 / 我的接单 / 收益中心 + 后台资源与提现审核 */

function page_owner(): void
{
    $u = require_login('/owner');
    $prof = pub_profile((int) $u['id']);
    if (!$prof || (int) $prof['status'] !== 1) {
        page_owner_apply($prof);
        return;
    }
    $pid = (int) $prof['id'];
    $cnt = pub_counts($pid);
    $s = pub_income($pid);
    $res = pub_resources($pid);
    $online = 0;
    $pending = 0;
    foreach ($res as $x) {
        if ($x['status'] === 'online') {
            $online++;
        } elseif ($x['status'] === 'pending') {
            $pending++;
        }
    }
    $recent = array_slice(pub_items($pid), 0, 6);
    layout_start(['title' => '资源主工作台']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1080px">
  <div class="sec-h">
    <div><h2>资源主工作台</h2><p><?= e($prof['name']) ?> · 结算比例 <?= e((string) ((int) $prof['settle_rate_permille'] / 10)) ?>%（其余为平台服务费）</p></div>
    <div class="btn-row">
      <a class="btn btn-ghost btn-sm" href="/owner/resources">我的资源</a>
      <a class="btn btn-primary btn-sm" href="/owner/orders">处理接单</a>
    </div>
  </div>

  <div class="grid3" style="grid-template-columns:repeat(4,1fr);gap:12px">
    <div class="card"><span class="small muted">待接单</span><div style="font-size:26px;font-weight:700"><?= (int) $cnt['todo'] ?></div><div class="tiny muted">客户已付款，等你出稿</div></div>
    <div class="card"><span class="small muted">进行中</span><div style="font-size:26px;font-weight:700"><?= (int) $cnt['doing'] ?></div><div class="tiny muted">已推送/审核中</div></div>
    <div class="card"><span class="small muted">已出稿</span><div style="font-size:26px;font-weight:700"><?= (int) $cnt['done'] ?></div><div class="tiny muted">收益已入账</div></div>
    <div class="card"><span class="small muted">可提现</span><div style="font-size:26px;font-weight:700;color:var(--brand)"><?= e(money((int) $s['available'])) ?></div><div class="tiny muted">累计应得 <?= e(money((int) $s['net'])) ?></div></div>
  </div>

  <div class="grid3" style="margin-top:16px">
    <a class="card" href="/owner/resources" style="text-decoration:none;color:inherit">
      <h3 style="font-size:16px">我的资源</h3>
      <p class="small muted" style="margin-top:6px">已上架 <?= (int) $online ?> 个 · 待审核 <?= (int) $pending ?> 个</p>
      <span class="small" style="color:var(--brand)">管理 →</span>
    </a>
    <a class="card" href="/owner/orders" style="text-decoration:none;color:inherit">
      <h3 style="font-size:16px">我的接单</h3>
      <p class="small muted" style="margin-top:6px">待接单 / 进行中 / 已出稿 / 问题单</p>
      <span class="small" style="color:var(--brand)">处理 →</span>
    </a>
    <a class="card" href="/owner/income" style="text-decoration:none;color:inherit">
      <h3 style="font-size:16px">收益中心</h3>
      <p class="small muted" style="margin-top:6px">累计应得 <?= e(money((int) $s['net'])) ?> · 已提现 <?= e(money((int) $s['withdrawn'])) ?></p>
      <span class="small" style="color:var(--brand)">结算 →</span>
    </a>
  </div>

  <div class="panel" style="margin-top:18px">
    <div class="panel-h"><h3>最近接单</h3><a class="small muted" href="/owner/orders">全部 →</a></div>
    <div class="panel-b" style="padding:0 20px">
      <table class="tb">
        <tr><th>订单号</th><th>稿件</th><th>资源</th><th>状态</th><th class="r">成交价</th></tr>
        <?php if (!$recent): ?>
          <tr><td colspan="5" class="muted small">还没有接单。资源上架并被客户下单后，这里会出现待处理条目。</td></tr>
        <?php endif; ?>
        <?php foreach ($recent as $it): ?>
          <tr>
            <td><span class="mono small"><?= e($it['order_no']) ?></span></td>
            <td class="small"><?= e(mb_substr((string) $it['title'], 0, 22)) ?></td>
            <td class="small"><?= e($it['media_name']) ?></td>
            <td><span class="status <?= e($it['status']) ?>"><?= e(pub_status_label($it['status'])) ?></span></td>
            <td class="r"><?= e(money((int) $it['price_cent'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>
<?php
    layout_end();
}

function pub_status_label(string $s): string
{
    $map = [
        'queued'     => '待接单',
        'scheduled'  => '已安排',
        'processing' => '进行中',
        'published'  => '已出稿',
        'rejected'   => '已拒稿',
        'after_sale' => '售后中',
        'cancelled'  => '已取消',
    ];
    return $map[$s] ?? status_label($s);
}

function page_owner_apply(?array $prof): void
{
    layout_start(['title' => '申请成为资源主']);
    $waiting = $prof && (int) $prof['status'] === 0;
    $off = $prof && (int) $prof['status'] === 2;
    ?>
<div class="wrap" style="padding-top:26px;max-width:720px">
  <div class="sec-h"><div><h2>申请成为资源主</h2><p>资源主提供媒体渠道：上架资源 → 平台审核 → 客户下单 → 你出稿回写链接 → 按成交价结算</p></div></div>
  <?php if ($waiting): ?>
    <div class="panel"><div class="panel-b">
      <h3 style="font-size:16px">申请已提交，等待平台审核</h3>
      <p class="small muted" style="margin-top:8px">审核通过后可上架资源、接单与提现。如需加快，请联系客服 <?= e(cfg('site.tel')) ?>。</p>
    </div></div>
  <?php elseif ($off): ?>
    <div class="panel"><div class="panel-b">
      <h3 style="font-size:16px">账号已被停用</h3>
      <p class="small muted" style="margin-top:8px">请联系客服 <?= e(cfg('site.tel')) ?> 了解原因。</p>
    </div></div>
  <?php else: ?>
    <div class="panel"><div class="panel-b">
      <h3 style="font-size:16px;margin-bottom:12px">填写工作室信息</h3>
      <form method="post" action="/owner/apply">
        <?= csrf_field() ?>
        <div class="form-row"><label>工作室 / 资源主名称</label><input name="name" maxlength="60" required placeholder="例如：老周媒介工作室"></div>
        <div class="form-row"><label>主营渠道（选填）</label><input name="remark" maxlength="200" placeholder="例如：地方新闻站 30 个、头条号 5 个"></div>
        <p class="small muted">提交后由平台审核开通；结算比例默认 80%，可在后台按账号单独调整。</p>
        <button class="btn btn-primary" type="submit">提交申请</button>
      </form>
    </div></div>
  <?php endif; ?>
</div>
<?php
    layout_end();
}

function act_owner_apply(): void
{
    $u = require_login('/owner');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/owner');
    }
    csrf_check();
    $name = trim((string) post('name'));
    if ($name === '') {
        flash('请填写资源主名称', 'err');
        redirect('/owner');
    }
    $p = pub_profile_ensure((int) $u['id'], $name);
    if ($p && (string) $p['name'] === '资源主') {
        db()->prepare('UPDATE jf_publishers SET name=? WHERE id=?')->execute([mb_substr($name, 0, 60), (int) $p['id']]);
    }
    $remark = mb_substr(trim((string) post('remark')), 0, 200);
    if ($remark !== '') {
        db()->prepare('UPDATE jf_publishers SET remark=? WHERE user_id=?')->execute([$remark, (int) $u['id']]);
    }
    flash('申请已提交，等待平台审核');
    redirect('/owner');
}

function page_owner_resources(): void
{
    $u = require_login('/owner');
    $prof = pub_profile((int) $u['id']);
    if (!$prof || (int) $prof['status'] !== 1) {
        redirect('/owner');
    }
    $pid = (int) $prof['id'];
    $rows = pub_resources($pid);
    $map = ['pending' => '待审核', 'online' => '已上架', 'offline' => '已下架', 'rejected' => '已驳回'];
    layout_start(['title' => '我的资源']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1020px">
  <div class="sec-h"><div><h2>我的资源</h2><p>审核通过即进入平台资源库，客户可直接下单；下架后不再出现在列表</p></div>
    <a class="btn btn-primary btn-sm" href="/owner/resources/new">+ 新增资源</a></div>
  <div class="panel"><div class="panel-b" style="padding:0 20px">
    <table class="tb">
      <tr><th>资源</th><th>类型</th><th>零售价</th><th>配额 / 时效</th><th>状态</th><th class="r">操作</th></tr>
      <?php if (!$rows): ?>
        <tr><td colspan="6" class="muted small">还没有资源，点右上角「新增资源」提交上架申请。</td></tr>
      <?php endif; ?>
      <?php foreach ($rows as $x): ?>
        <tr>
          <td><?= e($x['name']) ?><div class="tiny muted"><?= e($x['media_type'] === 'selfmedia' ? $x['platform'] : $x['domain']) ?: '—' ?></div></td>
          <td class="small"><?= $x['media_type'] === 'selfmedia' ? '自媒体' : '官媒' ?></td>
          <td><?= e(money((int) $x['price_cent'])) ?><?= $x['media_type'] === 'selfmedia' ? '<div class="tiny muted">转发 ' . e(money((int) $x['price_repost_cent'])) . '</div>' : '' ?></td>
          <td class="small"><?= (int) $x['daily_quota'] ?> 条/天 · <?= (int) $x['turnaround_hours'] ?> 小时</td>
          <td><span class="tag tag-<?= $x['status'] === 'online' ? 'green' : ($x['status'] === 'pending' ? 'orange' : ($x['status'] === 'rejected' ? 'red' : 'muted')) ?>"><?= e($map[$x['status']] ?? $x['status']) ?></span>
            <?php if ($x['status'] === 'rejected' && (string) $x['reject_reason'] !== ''): ?><div class="tiny muted"><?= e($x['reject_reason']) ?></div><?php endif; ?>
          </td>
          <td class="r">
            <a class="btn btn-ghost btn-sm" href="/owner/resources/edit?id=<?= (int) $x['id'] ?>">编辑</a>
            <?php if (in_array($x['status'], ['online', 'offline'], true)): ?>
              <form method="post" action="/owner/resources/toggle" style="display:inline">
                <?= csrf_field() ?><input type="hidden" name="res_id" value="<?= (int) $x['id'] ?>">
                <button class="btn btn-ghost btn-sm" type="submit"><?= $x['status'] === 'online' ? '下架' : '上架' ?></button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div></div>
  <p class="small muted">结算规则：客户成交价 × <?= e((string) ((int) $prof['settle_rate_permille'] / 10)) ?>% 计入你的收益，出稿回写后即时入账；提现手续费 10%。</p>
</div>
<?php
    layout_end();
}

function act_owner_resource_toggle(): void
{
    $u = require_login('/owner');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/owner/resources');
    }
    csrf_check();
    $prof = pub_profile((int) $u['id']);
    if (!$prof) {
        redirect('/owner');
    }
    $ret = pub_resource_toggle(int_v(post('res_id')), (int) $prof['id']);
    flash($ret['ok'] ? '操作成功' : (string) $ret['reason'], $ret['ok'] ? 'ok' : 'err');
    redirect('/owner/resources');
}

function page_owner_resource_new(): void
{
    $u = require_login('/owner');
    $prof = pub_profile((int) $u['id']);
    if (!$prof || (int) $prof['status'] !== 1) {
        redirect('/owner');
    }
    layout_start(['title' => '新增资源']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:760px">
  <div class="sec-h"><div><h2>新增资源</h2><p>提交后由平台审核，通过即写入资源库并出现在客户列表</p></div><a class="small" href="/owner/resources">← 返回我的资源</a></div>
  <div class="panel"><div class="panel-b">
    <form method="post" action="/owner/resources/save">
      <?= csrf_field() ?>
      <div class="form-row"><label>资源类型</label>
        <select name="media_type">
          <option value="official">官媒 / 网媒站点（按篇）</option>
          <option value="selfmedia">自媒体账号（按条）</option>
        </select>
      </div>
      <div class="form-row"><label>资源名称</label><input name="name" maxlength="100" required placeholder="例如：某某新闻网 / 某某观察"></div>
      <div class="form-row"><label>域名（官媒填）</label><input name="domain" maxlength="100" placeholder="例如：news.example.com"></div>
      <div class="form-row"><label>平台（自媒体填）</label>
        <select name="platform">
          <option value="wechat">微信公众号</option>
          <option value="weibo">微博</option>
          <option value="douyin">抖音</option>
          <option value="xhs">小红书</option>
          <option value="toutiao">今日头条</option>
          <option value="bili">B站</option>
          <option value="zhihu">知乎</option>
        </select>
      </div>
      <div class="form-row"><label>地区（官媒填）</label><input name="region" maxlength="40" placeholder="例如：北京 / 全国"></div>
      <div class="form-row"><label>零售价（元 / 篇・条）</label><input name="price" inputmode="decimal" required placeholder="例如：120"><div class="tiny muted">客户看到的成交价；你的收益 = 该价 × 结算比例</div></div>
      <div class="form-row"><label>每日可接单量</label><input name="daily_quota" inputmode="numeric" value="2"></div>
      <div class="form-row"><label>平均出稿时长（小时）</label><input name="turnaround_hours" inputmode="numeric" value="24"></div>
      <div class="form-row"><label>备注</label><input name="remark" maxlength="200" placeholder="收录说明、可否带图、链接要求等"></div>
      <button class="btn btn-primary" type="submit">提交上架申请</button>
    </form>
  </div></div>
</div>
<?php
    layout_end();
}

function page_owner_resource_edit(): void
{
    $u = require_login('/owner');
    $prof = pub_profile((int) $u['id']);
    if (!$prof || (int) $prof['status'] !== 1) {
        redirect('/owner');
    }
    $r = pub_resource_get(int_v(get('id')), (int) $prof['id']);
    if (!$r) {
        flash('资源不存在或不属于你', 'err');
        redirect('/owner/resources');
    }
    $rate = (int) $prof['settle_rate_permille'];
    $price = (int) $r['price_cent'];
    $cost = (int) round($price * $rate / 1000);
    $logs = pub_price_logs((int) $r['id']);
    $map = ['pending' => '待审核', 'online' => '已上架', 'offline' => '已下架', 'rejected' => '已驳回'];
    layout_start(['title' => '编辑资源']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:760px">
  <div class="sec-h"><div><h2>编辑资源</h2><p><?= e($r['name']) ?> · <?= e($r['media_type'] === 'selfmedia' ? '自媒体' : '官媒') ?> · 当前<?= e($map[$r['status']] ?? $r['status']) ?></p></div><a class="small" href="/owner/resources">← 返回我的资源</a></div>
  <div class="panel"><div class="panel-b">
    <form method="post" action="/owner/resources/save">
      <?= csrf_field() ?><input type="hidden" name="res_id" value="<?= (int) $r['id'] ?>">
      <div class="form-row"><label>零售价（元）</label><input name="price" inputmode="decimal" required value="<?= e(number_format($price / 100, 2, '.', '')) ?>">
        <div class="tiny muted">按 <?= e((string) ((int) $rate / 10)) ?>% 结算：客户付 <?= e(money($price)) ?>，你到手 <?= e(money($cost)) ?>。保存后客户列表立即按新价展示，已产生的订单不受影响。</div>
      </div>
      <div class="form-row"><label>每日可接单量</label><input name="daily_quota" inputmode="numeric" value="<?= (int) $r['daily_quota'] ?>"></div>
      <div class="form-row"><label>平均出稿时长（小时）</label><input name="turnaround_hours" inputmode="numeric" value="<?= (int) $r['turnaround_hours'] ?>"></div>
      <div class="form-row"><label>备注</label><input name="remark" maxlength="200" value="<?= e((string) $r['remark']) ?>"></div>
      <p class="small muted">资源名称、域名 / 平台属于审核信息，如需更换请下架后重新提交。已驳回的资源保存后会回到待审核。</p>
      <button class="btn btn-primary" type="submit">保存修改</button>
    </form>
  </div></div>

  <div class="panel">
    <div class="panel-h"><h3>改价记录</h3><span class="small muted">最近 10 次变更，含操作人与时间</span></div>
    <div class="panel-b" style="padding:0 20px">
      <table class="tb">
        <tr><th>时间</th><th>操作人</th><th>价格</th><th>每日量</th><th>出稿时长</th></tr>
        <?php if (!$logs): ?>
          <tr><td colspan="5" class="muted small">还没有改价记录。首次保存价格变更后会出现在这里。</td></tr>
        <?php endif; ?>
        <?php foreach ($logs as $l): ?>
          <tr>
            <td class="muted small"><?= e($l['created_at']) ?></td>
            <td class="small"><?= e((string) ($l['uname'] ?: '资源主')) ?>
              <?php if ((string) $l['mobile'] !== ''): ?><div class="tiny muted"><?= e(substr((string) $l['mobile'], 0, 3) . '****' . substr((string) $l['mobile'], -4)) ?></div><?php endif; ?>
            </td>
            <td><?= e(money((int) $l['old_price_cent'])) ?> → <b><?= e(money((int) $l['new_price_cent'])) ?></b></td>
            <td class="small"><?= (int) $l['old_quota'] ?> → <?= (int) $l['new_quota'] ?> 条</td>
            <td class="small"><?= (int) $l['old_hours'] ?>h → <?= (int) $l['new_hours'] ?>h</td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>
<?php
    layout_end();
}

function act_owner_resource_save(): void
{
    $u = require_login('/owner');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/owner/resources/new');
    }
    csrf_check();
    $prof = pub_profile((int) $u['id']);
    if (!$prof || (int) $prof['status'] !== 1) {
        redirect('/owner');
    }
    $resId = int_v(post('res_id'));
    $pid = (int) $prof['id'];
    $ret = $resId > 0 ? pub_resource_update($resId, $pid, $_POST) : pub_resource_add($pid, $_POST);
    if (!$ret['ok']) {
        flash((string) $ret['reason'], 'err');
        redirect($resId > 0 ? '/owner/resources/edit?id=' . $resId : '/owner/resources/new');
    }
    if ($resId > 0) {
        flash(!empty($ret['relisted']) ? '已保存并重新提交审核' : '已保存，客户列表按新价展示（到手 ' . money((int) $ret['cost']) . '）');
    } else {
        flash('已提交上架申请，等待平台审核');
    }
    redirect('/owner/resources');
}

function page_owner_orders(): void
{
    $u = require_login('/owner');
    $prof = pub_profile((int) $u['id']);
    if (!$prof || (int) $prof['status'] !== 1) {
        redirect('/owner');
    }
    $pid = (int) $prof['id'];
    $f = (string) get('f', 'all');
    $rows = pub_items($pid, $f);
    $rate = (int) $prof['settle_rate_permille'];
    $chips = ['all' => '全部', 'todo' => '待接单', 'doing' => '进行中', 'done' => '已出稿', 'problem' => '问题单'];
    layout_start(['title' => '我的接单']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1080px">
  <div class="sec-h"><div><h2>我的接单</h2><p>接单后按「出稿」回写发布链接；平台按 <?= e((string) ((int) $rate / 10)) ?>% 计收益</p></div><a class="small" href="/owner">回工作台</a></div>
  <div class="chips" style="margin-bottom:14px">
    <?php foreach ($chips as $k => $label): ?>
      <a class="chip <?= $f === $k ? 'on' : '' ?>" href="/owner/orders?f=<?= e($k) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
  </div>
  <div class="panel"><div class="panel-b" style="padding:0 20px">
    <table class="tb">
      <tr><th>订单号</th><th>稿件</th><th>资源</th><th>状态</th><th>成交价</th><th>我的结算</th><th class="r">操作</th></tr>
      <?php if (!$rows): ?>
        <tr><td colspan="7" class="muted small">暂无接单记录。</td></tr>
      <?php endif; ?>
      <?php foreach ($rows as $it): $net = (int) round((int) $it['price_cent'] * $rate / 1000); ?>
        <tr>
          <td><span class="mono small"><?= e($it['order_no']) ?></span><div class="tiny muted"><?= e($it['order_at']) ?></div></td>
          <td class="small"><?= e(mb_substr((string) $it['title'], 0, 20)) ?></td>
          <td class="small"><?= e($it['media_name']) ?></td>
          <td><span class="status <?= e($it['status']) ?>"><?= e(pub_status_label($it['status'])) ?></span></td>
          <td><?= e(money((int) $it['price_cent'])) ?></td>
          <td><b><?= e(money($net)) ?></b></td>
          <td class="r">
            <?php if ($it['status'] === 'queued'): ?>
              <form method="post" action="/owner/publish" style="display:flex;gap:6px;justify-content:flex-end">
                <?= csrf_field() ?><input type="hidden" name="item_id" value="<?= (int) $it['id'] ?>">
                <input name="publish_url" required placeholder="发布后的链接" style="width:170px;height:32px;border:1px solid var(--line);border-radius:8px;padding:0 8px">
                <button class="btn btn-primary btn-sm" type="submit">出稿</button>
              </form>
            <?php elseif ((string) $it['order_url'] !== ''): ?>
              <a class="small" href="<?= e($it['order_url']) ?>" target="_blank" rel="noopener nofollow">查看链接</a>
            <?php else: ?>
              <span class="small muted"><?= e(mb_substr((string) $it['message'], 0, 20)) ?: '—' ?></span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div></div>
</div>
<?php
    layout_end();
}

function act_owner_publish(): void
{
    $u = require_login('/owner');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/owner/orders');
    }
    csrf_check();
    $prof = pub_profile((int) $u['id']);
    if (!$prof || (int) $prof['status'] !== 1) {
        redirect('/owner');
    }
    $itemId = int_v(post('item_id'));
    $url = trim((string) post('publish_url'));
    if (!preg_match('#^https?://#i', $url) || mb_strlen($url) < 10) {
        flash('请填写以 http(s):// 开头的发布链接', 'err');
        redirect('/owner/orders');
    }
    $it = pub_item_owner($itemId);
    if (!$it || (int) $it['pub_id'] !== (int) $prof['id']) {
        flash('该条目不属于你的资源', 'err');
        redirect('/owner/orders');
    }
    if ($it['status'] !== 'queued') {
        flash('该条目当前状态不能出稿（' . pub_status_label((string) $it['status']) . '）', 'err');
        redirect('/owner/orders');
    }
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $pdo->prepare('UPDATE jf_order_items SET status="published",order_url=?,published_at=?,updated_at=? WHERE id=?')
            ->execute([mb_substr($url, 0, 600), now(), now(), $itemId]);
        pub_settle_item($itemId);
        // 该订单所有条目都出稿/拒稿后推进订单状态
        $st = $pdo->prepare('SELECT COUNT(*) AS total, SUM(status IN ("published","rejected","after_sale")) AS closed FROM jf_order_items WHERE order_id=?');
        $st->execute([(int) $it['order_id']]);
        $c = $st->fetch();
        if ((int) $c['total'] > 0 && (int) $c['closed'] === (int) $c['total']) {
            $pdo->prepare('UPDATE jf_orders SET status="published",updated_at=? WHERE id=?')->execute([now(), (int) $it['order_id']]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        error_log('[JF] owner publish ' . $e->getMessage());
        flash('出稿失败：' . $e->getMessage(), 'err');
        redirect('/owner/orders');
    }
    flash('出稿成功，收益已入账');
    redirect('/owner/orders');
}

function page_owner_income(): void
{
    $u = require_login('/owner');
    $prof = pub_profile((int) $u['id']);
    if (!$prof || (int) $prof['status'] !== 1) {
        redirect('/owner');
    }
    $pid = (int) $prof['id'];
    $s = pub_income($pid);
    $incomes = pub_income_list($pid);
    $wds = pub_withdraw_list($pid);
    $wmap = ['applying' => '审核中', 'approved' => '已通过', 'paid' => '已打款', 'rejected' => '已驳回'];
    layout_start(['title' => '收益中心']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1020px">
  <div class="sec-h"><div><h2>收益中心</h2><p>结算比例 <?= e((string) ((int) $prof['settle_rate_permille'] / 10)) ?>% · 提现手续费 10% · 单次不低于 ¥100</p></div><a class="small" href="/owner">回工作台</a></div>

  <div class="grid3" style="grid-template-columns:repeat(4,1fr);gap:12px">
    <div class="card"><span class="small muted">累计成交</span><div style="font-size:24px;font-weight:700"><?= e(money((int) $s['gross'])) ?></div></div>
    <div class="card"><span class="small muted">平台服务费</span><div style="font-size:24px;font-weight:700"><?= e(money((int) $s['fee'])) ?></div></div>
    <div class="card"><span class="small muted">累计应得</span><div style="font-size:24px;font-weight:700"><?= e(money((int) $s['net'])) ?></div></div>
    <div class="card"><span class="small muted">可提现</span><div style="font-size:24px;font-weight:700;color:var(--brand)"><?= e(money((int) $s['available'])) ?></div><div class="tiny muted">提现中 <?= e(money((int) $s['withdrawing'])) ?> · 已打款 <?= e(money((int) $s['withdrawn'])) ?></div></div>
  </div>

  <div class="panel" style="margin-top:16px">
    <div class="panel-h"><h3>申请提现</h3></div>
    <div class="panel-b">
      <form method="post" action="/owner/withdraw" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
        <?= csrf_field() ?>
        <input name="amount" inputmode="decimal" required placeholder="提现金额（元）" style="width:180px;height:36px;border:1px solid var(--line);border-radius:9px;padding:0 10px">
        <button class="btn btn-primary" type="submit">提交提现申请</button>
        <span class="small muted">审核通过后由财务打款，手续费 10%</span>
      </form>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>收益流水</h3><span class="small muted">出稿后自动入账</span></div>
    <div class="panel-b" style="padding:0 20px">
      <table class="tb">
        <tr><th>时间</th><th>订单号</th><th>成交额</th><th>比例</th><th>服务费</th><th>应得</th><th>状态</th></tr>
        <?php if (!$incomes): ?>
          <tr><td colspan="7" class="muted small">还没有收益记录，出稿后自动入账。</td></tr>
        <?php endif; ?>
        <?php foreach ($incomes as $r): ?>
          <tr>
            <td class="muted small"><?= e($r['created_at']) ?></td>
            <td class="mono small"><?= e((string) $r['order_no']) ?></td>
            <td><?= e(money((int) $r['gross_cent'])) ?></td>
            <td class="small"><?= e((string) ((int) $r['rate_permille'] / 10)) ?>%</td>
            <td class="small"><?= e(money((int) $r['fee_cent'])) ?></td>
            <td><b><?= e(money((int) $r['net_cent'])) ?></b></td>
            <td><span class="tag tag-<?= $r['status'] === 'available' ? 'green' : 'muted' ?>"><?= $r['status'] === 'available' ? '可提现' : ($r['status'] === 'settled' ? '已结算' : '待确认') ?></span></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>提现记录</h3></div>
    <div class="panel-b" style="padding:0 20px">
      <table class="tb">
        <tr><th>时间</th><th>申请金额</th><th>手续费</th><th>到账</th><th>状态</th></tr>
        <?php if (!$wds): ?>
          <tr><td colspan="5" class="muted small">暂无提现记录。</td></tr>
        <?php endif; ?>
        <?php foreach ($wds as $w): ?>
          <tr>
            <td class="muted small"><?= e($w['created_at']) ?></td>
            <td><?= e(money((int) $w['amount_cent'])) ?></td>
            <td class="small"><?= e(money((int) $w['fee_cent'])) ?></td>
            <td><b><?= e(money((int) $w['net_cent'])) ?></b></td>
            <td><span class="tag tag-<?= $w['status'] === 'paid' ? 'green' : ($w['status'] === 'rejected' ? 'red' : 'orange') ?>"><?= e($wmap[$w['status']] ?? $w['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>
<?php
    layout_end();
}

function act_owner_withdraw(): void
{
    $u = require_login('/owner');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/owner/income');
    }
    csrf_check();
    $prof = pub_profile((int) $u['id']);
    if (!$prof || (int) $prof['status'] !== 1) {
        redirect('/owner');
    }
    $ret = pub_withdraw_apply((int) $prof['id'], yuan_to_cent((string) post('amount')));
    flash($ret['ok'] ? '提现申请已提交，到账 ' . money((int) $ret['net']) . '（手续费 ' . money((int) $ret['fee']) . '）' : (string) $ret['reason'], $ret['ok'] ? 'ok' : 'err');
    redirect('/owner/income');
}

/* ================= 后台：资源主 / 资源审核 / 提现审核 ================= */

function page_admin_publishers(): void
{
    require_admin();
    $pubs = db()->query('SELECT p.*, u.mobile, u.name AS uname,
        (SELECT COUNT(*) FROM jf_pub_resources r WHERE r.publisher_id=p.id) AS res_total,
        (SELECT COUNT(*) FROM jf_pub_resources r WHERE r.publisher_id=p.id AND r.status="online") AS res_online,
        (SELECT COUNT(*) FROM jf_pub_resources r WHERE r.publisher_id=p.id AND r.status="pending") AS res_pending
        FROM jf_publishers p LEFT JOIN jf_users u ON u.id=p.user_id ORDER BY p.id DESC LIMIT 100')->fetchAll();
    $resRows = db()->query('SELECT r.*, p.name AS pub_name FROM jf_pub_resources r JOIN jf_publishers p ON p.id=r.publisher_id ORDER BY r.id DESC LIMIT 100')->fetchAll();
    $wdRows = db()->query('SELECT w.*, p.name AS pub_name FROM jf_withdrawals w JOIN jf_publishers p ON p.id=w.publisher_id ORDER BY w.id DESC LIMIT 100')->fetchAll();
    $priceLogs = pub_price_logs_latest();
    $rmap = ['pending' => '待审核', 'online' => '已上架', 'offline' => '已下架', 'rejected' => '已驳回'];
    $wmap = ['applying' => '审核中', 'approved' => '已通过', 'paid' => '已打款', 'rejected' => '已驳回'];
    layout_start(['title' => '资源主与提现']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:1140px">
  <div class="sec-h"><div><h2>资源主与提现</h2><p>开通资源主、审核上架资源、审批提现；资源审核通过后自动进入资源库</p></div><a class="small" href="/admin">回后台</a></div>

  <div class="panel">
    <div class="panel-h"><h3>开通资源主</h3><span class="small muted">按手机号把已有账号开通为资源主</span></div>
    <div class="panel-b">
      <form method="post" action="/admin/publishers/create" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
        <?= csrf_field() ?>
        <input name="mobile" inputmode="numeric" maxlength="11" required placeholder="11 位手机号" style="width:160px;height:36px;border:1px solid var(--line);border-radius:9px;padding:0 10px">
        <input name="name" maxlength="60" required placeholder="资源主 / 工作室名称" style="width:220px;height:36px;border:1px solid var(--line);border-radius:9px;padding:0 10px">
        <input name="rate" inputmode="numeric" placeholder="结算比例 80" value="80" style="width:120px;height:36px;border:1px solid var(--line);border-radius:9px;padding:0 10px">
        <button class="btn btn-primary btn-sm" type="submit">开通 / 更新</button>
      </form>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>资源主列表</h3><span class="small muted">共 <?= count($pubs) ?> 个</span></div>
    <div class="panel-b" style="padding:0 20px">
      <table class="tb">
        <tr><th>名称</th><th>账号</th><th>结算比例</th><th>资源（上架/待审）</th><th>状态</th><th class="r">操作</th></tr>
        <?php if (!$pubs): ?>
          <tr><td colspan="6" class="muted small">还没有资源主，用上方表单按手机号开通。</td></tr>
        <?php endif; ?>
        <?php foreach ($pubs as $p): ?>
          <tr>
            <td><?= e($p['name']) ?><?php if ((string) ($p['remark'] ?? '') !== ''): ?><div class="tiny muted"><?= e(mb_substr((string) $p['remark'], 0, 30)) ?></div><?php endif; ?></td>
            <td class="small"><?= e((string) ($p['uname'] ?: $p['mobile'])) ?><div class="tiny muted"><?= e((string) ($p['mobile'] ?? '')) ?></div></td>
            <td>
              <form method="post" action="/admin/publishers/rate" style="display:flex;gap:6px">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                <input name="rate" inputmode="numeric" value="<?= e((string) ((int) $p['settle_rate_permille'] / 10)) ?>" style="width:70px;height:30px;border:1px solid var(--line);border-radius:7px;padding:0 6px">
                <button class="btn btn-ghost btn-sm" type="submit">改</button>
              </form>
            </td>
            <td class="small">已上架 <?= (int) $p['res_online'] ?> · 待审 <?= (int) $p['res_pending'] ?> / 共 <?= (int) $p['res_total'] ?></td>
            <td><span class="tag tag-<?= (int) $p['status'] === 1 ? 'green' : 'orange' ?>"><?= (int) $p['status'] === 1 ? '已开通' : '待审核' ?></span></td>
            <td class="r">
              <form method="post" action="/admin/publishers/status" style="display:inline">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                <input type="hidden" name="status" value="<?= (int) $p['status'] === 1 ? '0' : '1' ?>">
                <button class="btn btn-ghost btn-sm" type="submit"><?= (int) $p['status'] === 1 ? '停用' : '开通' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>资源上架审核</h3><span class="small muted">通过后自动写入资源库并回填媒体 id</span></div>
    <div class="panel-b" style="padding:0 20px">
      <table class="tb">
        <tr><th>资源</th><th>类型</th><th>零售价 / 成本</th><th>资源主</th><th>状态</th><th class="r">操作</th></tr>
        <?php if (!$resRows): ?>
          <tr><td colspan="6" class="muted small">暂无上架申请。</td></tr>
        <?php endif; ?>
        <?php foreach ($resRows as $x): ?>
          <tr>
            <td><?= e($x['name']) ?><div class="tiny muted"><?= e($x['media_type'] === 'selfmedia' ? $x['platform'] : $x['domain']) ?> · <?= (int) $x['daily_quota'] ?> 条/天</div></td>
            <td class="small"><?= $x['media_type'] === 'selfmedia' ? '自媒体' : '官媒' ?></td>
            <td><?= e(money((int) $x['price_cent'])) ?>
              <?php $pl = $priceLogs[(int) $x['id']] ?? null; if ($pl): ?>
                <div class="tiny muted"><?= e(substr((string) $pl['created_at'], 5, 11)) ?> 由 <?= e(money((int) $pl['old_price_cent'])) ?> 改为 <b><?= e(money((int) $pl['new_price_cent'])) ?></b></div>
              <?php endif; ?>
            </td>
            <td class="small"><?= e($x['pub_name']) ?></td>
            <td><span class="tag tag-<?= $x['status'] === 'online' ? 'green' : ($x['status'] === 'pending' ? 'orange' : ($x['status'] === 'rejected' ? 'red' : 'muted')) ?>"><?= e($rmap[$x['status']] ?? $x['status']) ?></span></td>
            <td class="r">
              <?php if ($x['status'] === 'pending'): ?>
                <form method="post" action="/admin/publishers/review" style="display:flex;gap:6px;justify-content:flex-end">
                  <?= csrf_field() ?><input type="hidden" name="res_id" value="<?= (int) $x['id'] ?>">
                  <button class="btn btn-primary btn-sm" name="do" value="pass" type="submit">通过上架</button>
                  <input name="reason" placeholder="驳回原因" style="width:120px;height:30px;border:1px solid var(--line);border-radius:7px;padding:0 6px">
                  <button class="btn btn-ghost btn-sm" name="do" value="reject" type="submit">驳回</button>
                </form>
              <?php else: ?>
                <span class="small muted">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="panel">
    <div class="panel-h"><h3>提现审批</h3><span class="small muted">审核中 → 通过 → 标记已打款</span></div>
    <div class="panel-b" style="padding:0 20px">
      <table class="tb">
        <tr><th>资源主</th><th>申请金额</th><th>手续费</th><th>到账</th><th>状态</th><th class="r">操作</th></tr>
        <?php if (!$wdRows): ?>
          <tr><td colspan="6" class="muted small">暂无提现申请。</td></tr>
        <?php endif; ?>
        <?php foreach ($wdRows as $w): ?>
          <tr>
            <td class="small"><?= e($w['pub_name']) ?></td>
            <td><?= e(money((int) $w['amount_cent'])) ?></td>
            <td class="small"><?= e(money((int) $w['fee_cent'])) ?></td>
            <td><b><?= e(money((int) $w['net_cent'])) ?></b></td>
            <td><span class="tag tag-<?= $w['status'] === 'paid' ? 'green' : ($w['status'] === 'rejected' ? 'red' : 'orange') ?>"><?= e($wmap[$w['status']] ?? $w['status']) ?></span></td>
            <td class="r">
              <?php if ($w['status'] === 'applying'): ?>
                <form method="post" action="/admin/publishers/wd" style="display:inline">
                  <?= csrf_field() ?><input type="hidden" name="wd_id" value="<?= (int) $w['id'] ?>">
                  <button class="btn btn-primary btn-sm" name="do" value="approve" type="submit">通过</button>
                  <button class="btn btn-ghost btn-sm" name="do" value="reject" type="submit">驳回</button>
                </form>
              <?php elseif ($w['status'] === 'approved'): ?>
                <form method="post" action="/admin/publishers/wd" style="display:inline">
                  <?= csrf_field() ?><input type="hidden" name="wd_id" value="<?= (int) $w['id'] ?>">
                  <button class="btn btn-primary btn-sm" name="do" value="paid" type="submit">标记已打款</button>
                </form>
              <?php else: ?>
                <span class="small muted">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>
<?php
    layout_end();
}

function act_admin_pub_create(): void
{
    require_admin();
    csrf_check();
    $me = current_user();
    $mobile = preg_replace('/\D/', '', (string) post('mobile'));
    $name = trim((string) post('name'));
    $rate = max(1, min(100, int_v(post('rate', 80))));
    if (strlen($mobile) !== 11 || $name === '') {
        flash('手机号或名称不完整', 'err');
        redirect('/admin/publishers');
    }
    $st = db()->prepare('SELECT id FROM jf_users WHERE mobile=? LIMIT 1');
    $st->execute([$mobile]);
    $uid = (int) $st->fetchColumn();
    if ($uid === 0) {
        flash('该手机号还没有注册账号，请让资源主先注册', 'err');
        redirect('/admin/publishers');
    }
    $prof = pub_profile($uid);
    if ($prof) {
        db()->prepare('UPDATE jf_publishers SET name=?,settle_rate_permille=?,status=1 WHERE id=?')
            ->execute([mb_substr($name, 0, 60), $rate * 10, (int) $prof['id']]);
        $msg = '资源主信息已更新并开通';
    } else {
        db()->prepare('INSERT INTO jf_publishers (user_id,name,settle_rate_permille,status) VALUES (?,?,?,1)')
            ->execute([$uid, mb_substr($name, 0, 60), $rate * 10]);
        $msg = '资源主已开通';
    }
    admin_log((int) $me['id'], 'publisher_open', 'uid=' . $uid . ' name=' . $name . ' rate=' . $rate);
    flash($msg);
    redirect('/admin/publishers');
}

function act_admin_pub_rate(): void
{
    require_admin();
    csrf_check();
    $me = current_user();
    $id = int_v(post('id'));
    $rate = max(1, min(100, int_v(post('rate', 80))));
    db()->prepare('UPDATE jf_publishers SET settle_rate_permille=? WHERE id=?')->execute([$rate * 10, $id]);
    admin_log((int) $me['id'], 'publisher_rate', 'id=' . $id . ' rate=' . $rate);
    flash('结算比例已更新为 ' . $rate . '%');
    redirect('/admin/publishers');
}

function act_admin_pub_status(): void
{
    require_admin();
    csrf_check();
    $id = int_v(post('id'));
    $status = int_v(post('status')) === 1 ? 1 : 0;
    db()->prepare('UPDATE jf_publishers SET status=? WHERE id=?')->execute([$status, $id]);
    flash($status === 1 ? '已开通' : '已停用');
    redirect('/admin/publishers');
}

function act_admin_pub_review(): void
{
    require_admin();
    csrf_check();
    $me = current_user();
    $id = int_v(post('res_id'));
    $act = (string) post('do', 'pass') === 'reject' ? 'reject' : 'pass';
    $ret = pub_res_review($id, $act, (string) post('reason'));
    admin_log((int) $me['id'], 'publisher_review', 'res=' . $id . ' act=' . $act . ' ' . (string) ($ret['reason'] ?? ''));
    flash($ret['ok'] ? ($act === 'pass' ? '资源已上架，售价 ' . money((int) ($ret['price'] ?? 0)) : '已驳回') : (string) $ret['reason'], $ret['ok'] ? 'ok' : 'err');
    redirect('/admin/publishers');
}

function act_admin_pub_wd(): void
{
    require_admin();
    csrf_check();
    $me = current_user();
    $id = int_v(post('wd_id'));
    $act = (string) post('do', 'approve');
    $ret = pub_wd_review($id, $act);
    admin_log((int) $me['id'], 'publisher_withdraw', 'wd=' . $id . ' act=' . $act . ' ' . (string) ($ret['reason'] ?? ''));
    flash($ret['ok'] ? '提现单已更新' : (string) $ret['reason'], $ret['ok'] ? 'ok' : 'err');
    redirect('/admin/publishers');
}