<?php
declare(strict_types=1);

/** 前台页面：首页 / 官媒 / 自媒体 / B2B / 详情 / 购物车 / 结算 / 指南 */

function dict_map(string $kind): array
{
    static $cache = [];
    if (isset($cache[$kind])) {
        return $cache[$kind];
    }
    $st = db()->prepare('SELECT field_type,field_id,title FROM jf_dicts WHERE kind=?');
    $st->execute([$kind]);
    $map = [];
    foreach ($st as $r) {
        $map[$r['field_type']][(string) $r['field_id']] = $r['title'];
    }
    return $cache[$kind] = $map;
}

function field_title(string $kind, string $ft, $id): string
{
    if ($id === null || $id === '') {
        return '';
    }
    $m = dict_map($kind);
    $key = $ft;
    if (!isset($m[$key]) && preg_match('/^f(\d+)$/', $ft, $mm) === 1) {
        $key = 'field_' . $mm[1];
    }
    return $m[$key][(string) $id] ?? '';
}

function field_titles(string $kind, array $pairs): array
{
    $out = [];
    foreach ($pairs as [$ft, $id]) {
        $t = field_title($kind, $ft, $id);
        if ($t !== '') {
            $out[] = $t;
        }
    }
    return $out;
}

/* ================= 首页 ================= */

/** 出稿时长：>72h 视为媒体不定时，不展示夸张小时数 */
function fmt_eta(int $sec): string
{
    // 统一口径：1 小时内 / 约 N 小时 / 约 N 天，不再混用 0.1h、1.2h、当天
    if ($sec <= 0) {
        return '当天出稿';
    }
    if ($sec > 259200) {
        return '以媒体答复为准';
    }
    if ($sec < 3600) {
        return '1 小时内';
    }
    if ($sec < 86400) {
        return '约 ' . (int) ceil($sec / 3600) . ' 小时';
    }
    $d = (int) ceil($sec / 86400);
    return '约 ' . $d . ' 天';
}

function page_home(): void
{
    $db = db();
    $cntW = (int) $db->query('SELECT COUNT(*) FROM jf_website WHERE accept=1')->fetchColumn();
    $cntK = (int) $db->query('SELECT COUNT(*) FROM jf_kol WHERE accept=1')->fetchColumn();
    $b2b = $db->query('SELECT * FROM jf_b2b_products WHERE status=1 ORDER BY price_cent ASC')->fetchAll();
    $cntB = count($b2b);

    $minW = (int) $db->query('SELECT MIN(price_cent) FROM jf_website WHERE accept=1')->fetchColumn();
    $minK = (int) $db->query('SELECT MIN(price_cent) FROM jf_kol WHERE accept=1')->fetchColumn();

    // 报价与计价样例：取中低价位、出稿率高的在售资源，价格全部来自库内真实字段
    $qW = $db->query("SELECT * FROM jf_website WHERE accept=1 AND price_cent BETWEEN 20000 AND 40000 ORDER BY publish_rate DESC, pc_weight DESC LIMIT 1")->fetch() ?: null;
    $qK = $db->query("SELECT * FROM jf_kol WHERE accept=1 AND price_cent BETWEEN 1500 AND 4000 ORDER BY publish_rate DESC, price_cent ASC LIMIT 1")->fetch() ?: null;
    $b2bP = $b2b[0] ?? null;

    // 资源预览：低 / 中 / 高三个价档各取两条，避免只露出高价资源
    $pickW = [];
    $st = $db->prepare('SELECT * FROM jf_website WHERE accept=1 AND price_cent>=? AND price_cent<? ORDER BY publish_rate DESC, pc_weight DESC LIMIT 2');
    foreach ([[20000, 60000], [80000, 150000], [150000, 300000]] as [$lo, $hi]) {
        $st->execute([$lo, $hi]);
        foreach ($st->fetchAll() as $r) {
            $pickW[(int) $r['id']] = $r;
        }
    }
    $pickW = array_slice(array_values($pickW), 0, 6);

    $rowsK = $db->query('SELECT * FROM jf_kol WHERE accept=1 AND price_cent BETWEEN 1500 AND 20000 ORDER BY price_cent ASC LIMIT 80')->fetchAll();
    $pickK = [];
    $seenPlat = [];
    $nK = count($rowsK);
    foreach ([0, (int) ($nK * 0.28), (int) ($nK * 0.55), (int) ($nK * 0.8)] as $from) {
        for ($i = $from; $i < $nK; $i++) {
            $k = $rowsK[$i];
            $pl = (string) $k['platform'];
            if (isset($seenPlat[$pl])) {
                continue;
            }
            $seenPlat[$pl] = 1;
            $pickK[] = $k;
            break;
        }
    }

    $add = cfg('addons');
    $qWprice = $qW ? (int) $qW['price_cent'] : 0;
    $qKprice = $qK ? (int) $qK['price_cent'] : 0;

    layout_start(['title' => '一站式软文发稿平台', 'nav' => 'home', 'desc' => '官媒软文按篇、自媒体大V按条、B2B 按项目；官媒与自媒体可同一购物车混选、一次结算，稿况与回链全程可查。']);
    ?>
<section class="h2-hero">
  <div class="h2-hero-in">
    <div class="h2-hero-l">
      <span class="h2-eyebrow">上游直连 · 官媒 <?= e(number_format($cntW)) ?> 个发布位 · 自媒体 <?= e(number_format($cntK)) ?> 个账号</span>
      <h1 class="h2-h1">官媒与大V，<br><em>一稿多投</em>，一次结算</h1>
      <p class="h2-sub">官媒买「站点 + 频道」的发布位，按篇计费；自媒体买「账号」的一次发布，按条计费。两类资源放进同一辆购物车，一次余额支付，出稿状态和回链在订单里逐条可见。B2B 批量分发走项目询价与合同账期。</p>
      <div class="h2-actions">
        <a class="btn btn-accent btn-lg" href="/official">开始选媒体</a>
        <a class="btn btn-lg h2-btn-ghost" href="/help">看计价规则</a>
      </div>
      <ul class="h2-points">
        <li>价格含平台服务费，增值项明码加价</li>
        <li>排队 / 送审 / 已发布，逐条回写</li>
        <li>未发布可取消，已发布可申诉</li>
        <li>普票、专票与 B2B 账期</li>
      </ul>
    </div>

    <div class="h2-hero-r">
      <div class="h2-quote">
        <div class="h2-quote-h"><b>一单混选示例</b><span>取自在售资源</span></div>
        <?php if ($qW): ?>
        <a class="h2-quote-row" href="/official/<?= (int) $qW['id'] ?>">
          <span class="h2-q-k">官媒</span>
          <span class="h2-q-n"><?= e($qW['name']) ?></span>
          <span class="h2-q-p"><?= e(money($qWprice)) ?><i>/篇</i></span>
        </a>
        <?php endif; ?>
        <?php if ($qK): ?>
        <a class="h2-quote-row" href="/kol/<?= (int) $qK['id'] ?>">
          <span class="h2-q-k alt">自媒体</span>
          <span class="h2-q-n"><?= e($qK['name']) ?><i><?= e(field_title('kol', 'field_1', $qK['platform']) ?: '账号') ?></i></span>
          <span class="h2-q-p"><?= e(money($qKprice)) ?><i>/条</i></span>
        </a>
        <?php endif; ?>
        <div class="h2-quote-sum">
          <span>两件一起结算</span>
          <b><?= e(money($qWprice + $qKprice)) ?></b>
        </div>
        <div class="h2-quote-foot">同一篇稿投两处，支付后系统按资源拆成两条投放任务，各自回链、各自退改。</div>
      </div>
      <?php if ($b2bP): ?>
      <a class="h2-quote-mini" href="/b2b">
        <span>B2B 批量分发</span>
        <b><?= e(money((int) $b2bP['price_cent'])) ?> 起 / 篇</b>
        <i><?= e((string) $cntB) ?> 个平台 · 项目询价</i>
      </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<div class="wrap">
  <section class="sec h2-sec-first">
    <div class="sec-h">
      <div><h2>三条商品线，计价方式各不相同</h2><p>官媒按篇、自媒体按条可以混着买；B2B 按项目，单独走合同与账期</p></div>
      <a class="small" href="/help">计价规则全文 →</a>
    </div>
    <div class="h2-lines">
      <a class="h2-line" href="/official">
        <div class="h2-line-top"><span class="h2-line-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 5h16v11H9l-4 3z"/><path d="M8 9h8M8 12.5h5"/></svg></span><span class="h2-line-tag">按篇</span></div>
        <h3>官媒软文</h3>
        <p>买具体站点 + 频道的发布位。带图、首页推荐、加急、周末发布按项加价，勾选时价格实时变。</p>
        <div class="h2-line-price"><b><?= e(money_short($minW)) ?></b><span>起 / 篇</span></div>
        <div class="h2-line-foot"><span>在售 <b><?= e(number_format($cntW)) ?></b> 个发布位</span><em>去选媒体 →</em></div>
      </a>
      <a class="h2-line" href="/kol">
        <div class="h2-line-top"><span class="h2-line-ico alt"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="3.2"/><path d="M5 20c0-3.6 3.1-6 7-6s7 2.4 7 6"/></svg></span><span class="h2-line-tag alt">按条</span></div>
        <h3>自媒体大V</h3>
        <p>买账号的一次发布。同一账号分直发 / 转发 / 原创三档价格，按平台与领域筛人。</p>
        <div class="h2-line-price"><b><?= e(money_short($minK)) ?></b><span>起 / 条</span></div>
        <div class="h2-line-foot"><span>在售 <b><?= e(number_format($cntK)) ?></b> 个账号</span><em>去选账号 →</em></div>
      </a>
      <a class="h2-line" href="/b2b">
        <div class="h2-line-top"><span class="h2-line-ico green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M4 10h16M10 10v10"/></svg></span><span class="h2-line-tag green">按项目</span></div>
        <h3>B2B 批量分发</h3>
        <p>渠道商、代理与按月铺量的品牌方。批量稿件统一提交，签合同、开授信、按月对账。</p>
        <div class="h2-line-price"><b><?= e($b2bP ? money_short((int) $b2bP['price_cent']) : '—') ?></b><span>起 / 篇</span></div>
        <div class="h2-line-foot"><span>在售 <b><?= e((string) $cntB) ?></b> 个平台</span><em>提交项目需求 →</em></div>
      </a>
    </div>
  </section>

  <section class="sec">
    <div class="sec-h">
      <div><h2>一笔钱怎么算出来的</h2><p>用平台在售资源举三个例子，价格逐项列出，不含隐藏费用</p></div>
    </div>
    <div class="h2-calc">
      <?php if ($qW): ?>
      <div class="h2-calc-col">
        <div class="h2-calc-h"><span>官媒 · 按篇</span><b><?= e($qW['name']) ?></b></div>
        <div class="h2-calc-row"><span>基础发布价</span><em><?= e(money($qWprice)) ?></em></div>
        <div class="h2-calc-row"><span>带图（正文插图 1–3 张）</span><em>+<?= e(money((int) $add['image'])) ?></em></div>
        <div class="h2-calc-row muted"><span>首页推荐 / 加急 / 周末</span><em>+<?= e((int) round($add['home_rate'] * 100)) ?>% / +<?= e((int) round($add['rush_rate'] * 100)) ?>% / +<?= e((int) round($add['weekend_rate'] * 100)) ?>%</em></div>
        <div class="h2-calc-total"><span>带图合计</span><b><?= e(money($qWprice + (int) $add['image'])) ?></b></div>
      </div>
      <?php endif; ?>
      <?php if ($qK): ?>
      <div class="h2-calc-col">
        <div class="h2-calc-h"><span>自媒体 · 按条</span><b><?= e($qK['name']) ?></b></div>
        <div class="h2-calc-row"><span>直发（稿子交给账号发）</span><em><?= e(money(kol_price($qK, 'direct'))) ?></em></div>
        <div class="h2-calc-row"><span>转发（转已有内容）</span><em><?= e(money(kol_price($qK, 'repost'))) ?></em></div>
        <div class="h2-calc-row"><span>原创（账号撰写并发布）</span><em><?= e(money(kol_price($qK, 'original'))) ?></em></div>
        <div class="h2-calc-total"><span>直发一条</span><b><?= e(money(kol_price($qK, 'direct'))) ?></b></div>
      </div>
      <?php endif; ?>
      <?php if ($b2bP): ?>
      <div class="h2-calc-col">
        <div class="h2-calc-h"><span>B2B · 按项目</span><b><?= e($b2bP['name']) ?></b></div>
        <div class="h2-calc-row"><span>单篇价格</span><em><?= e(money((int) $b2bP['price_cent'])) ?></em></div>
        <div class="h2-calc-row"><span>起订量</span><em><?= e((string) $b2bP['min_qty']) ?> 篇</em></div>
        <div class="h2-calc-row"><span>出稿时效</span><em><?= e($b2bP['sla'] ?: '1–2 天') ?></em></div>
        <div class="h2-calc-total"><span>按 50 篇估算</span><b><?= e(money((int) $b2bP['price_cent'] * 50)) ?></b></div>
      </div>
      <?php endif; ?>
    </div>
    <p class="hint" style="margin-top:12px">加价项属平台服务费，随稿提交时在备注注明，能否执行以媒体编辑答复为准；未执行部分可退。</p>
  </section>

  <section class="sec">
    <div class="sec-h">
      <div><h2>页面指标的可核验口径</h2><p>决定一条资源值不值这个价的四个词，按同一口径统计</p></div>
      <a class="small" href="/help">计价与售后规则 →</a>
    </div>
    <div class="glossary">
      <div class="gloss"><b>出稿率</b><p>该媒体近 30 天成功发布的订单 ÷ 提交订单，四舍五入到整数百分比。<br>低于 85% 的会在列表标「稳发程度一般」，不是刷出来的好评数。</p></div>
      <div class="gloss"><b>收录（包 / 不包）</b><p>「包网页收录」指发布后 7 天内可在搜索引擎搜到该 URL；<br>「包资讯收录」指进入资讯频道聚合。两者都不承诺排名与快照时长。</p></div>
      <div class="gloss"><b>PC 权重 / 移动权重</b><p>第三方站长工具对站点的评分（0–10），反映站点被收录的广度。<br>权重高不等于你这篇稿一定被收录，收录仍以上面的条款为准。</p></div>
      <div class="gloss"><b>平均出稿</b><p>近 30 天从「已安排」到「已发布」的平均耗时。<br>显示「以媒体答复为准」的媒体不承诺固定时效，排期请预留缓冲。</p></div>
    </div>
    <?php
    $proofs = [];
    try {
        $proofs = db()->query("SELECT id,name,case_link,publish_rate,avg_seconds FROM jf_website WHERE accept=1 AND case_link<>'' ORDER BY publish_rate DESC, id ASC LIMIT 3")->fetchAll();
    } catch (Throwable $e) {
        $proofs = [];
    }
    ?>
    <?php if ($proofs): ?>
    <div class="proof">
      <div class="proof-h"><b>已发布案例（可直接核验）</b><span>由媒体或资源主提供落地页，点开就是实际发布结果，不是示意图</span></div>
      <div class="proof-list">
        <?php foreach ($proofs as $p): ?>
        <a class="proof-item" href="<?= e($p['case_link']) ?>" target="_blank" rel="noopener nofollow">
          <span class="proof-name"><?= e($p['name']) ?></span>
          <span class="proof-meta">出稿率 <?= e($p['publish_rate'] !== null ? $p['publish_rate'] . '%' : '—') ?> · <?= e(fmt_eta((int) $p['avg_seconds'])) ?></span>
          <span class="proof-link">查看落地页 ↗</span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </section>

  <section class="sec">
    <div class="sec-h">
      <div><h2>在售官媒</h2><p>按不同价位抽样展示，价格与出稿率随上游同步</p></div>
      <a class="small" href="/official">全部 <?= e(number_format($cntW)) ?> 个发布位 →</a>
    </div>
    <div class="h2-rows">
      <?php foreach ($pickW as $m): ?>
      <div class="h2-row">
        <div class="h2-row-main">
          <div class="h2-row-t">
            <a href="/official/<?= (int) $m['id'] ?>"><?= e($m['name']) ?></a>
            <?php foreach (field_titles('website', [['f1', $m['f1']], ['f3', $m['f3']], ['f5', $m['f5']]]) as $t): ?><?= badge($t, 'muted') ?><?php endforeach; ?>
          </div>
          <div class="h2-row-m">
            <span>出稿率 <b><?= e($m['publish_rate'] !== null ? $m['publish_rate'] . '%' : '—') ?></b></span>
            <span>权重 <b><?= e($m['pc_weight'] !== '' ? $m['pc_weight'] : '—') ?></b></span>
            <span>出稿 <b><?= e(fmt_eta((int) $m['avg_seconds'])) ?></b></span>
            <?php if (trim((string) $m['remark']) !== ''): ?><span class="h2-row-note"><?= e(mb_substr($m['remark'], 0, 42)) ?></span><?php endif; ?>
          </div>
        </div>
        <div class="h2-row-side">
          <b><?= e(money_short((int) $m['price_cent'])) ?><i>/篇</i></b>
          <button class="btn btn-ghost btn-sm" type="button" data-add-cart data-kind="website" data-media-id="<?= (int) $m['id'] ?>">加车</button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="sec-h" style="margin-top:30px">
      <div><h2>在售自媒体</h2><p>同一账号直发 / 转发 / 原创三档价，按平台与领域挑人</p></div>
      <a class="small" href="/kol">全部 <?= e(number_format($cntK)) ?> 个账号 →</a>
    </div>
    <div class="h2-kols">
      <?php foreach ($pickK as $k): ?>
      <div class="h2-kol">
        <div class="h2-kol-top">
          <span class="h2-kol-plat"><?= e(field_title('kol', 'field_1', $k['platform']) ?: '自媒体') ?></span>
          <span class="h2-kol-rate">出稿率 <?= e($k['publish_rate'] !== null ? $k['publish_rate'] . '%' : '—') ?></span>
        </div>
        <a class="h2-kol-n" href="/kol/<?= (int) $k['id'] ?>"><?= e($k['name']) ?></a>
        <?php $kNote = trim((string) $k['remark']); ?>
        <p class="h2-kol-note"><?= e($kNote === '' ? '账号可直发，限制见详情' : mb_substr($kNote, 0, 34) . (mb_strlen($kNote) > 34 ? '…' : '')) ?></p>
        <div class="h2-kol-foot">
          <b><?= e(money_short((int) $k['price_cent'])) ?><i>/条</i></b>
          <button class="btn btn-ghost btn-sm" type="button" data-add-cart data-kind="kol" data-media-id="<?= (int) $k['id'] ?>">加车</button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="sec">
    <div class="sec-h"><div><h2>从下单到拿到链接，四步</h2><p>每一步的状态都能在订单里看到，不用反复问客服</p></div></div>
    <div class="h2-steps">
      <?php
      $steps = [
          ['01', '选媒体 / 账号', '按分类、价格、出稿率筛选。官媒和自媒体可以混着加进购物车。'],
          ['02', '填稿并支付', '在线写标题正文，余额一次支付。稿件留档，可复用再投。'],
          ['03', '平台安排发布', '上游反馈「已安排 / 已发布」，状态逐条回写到对应订单。'],
          ['04', '拿链接与售后', '出链后可查；未收录、链接失效、结果不符可在订单内申诉。'],
      ];
      foreach ($steps as $s): ?>
      <div class="h2-step">
        <span class="h2-step-n"><?= e($s[0]) ?></span>
        <h3><?= e($s[1]) ?></h3>
        <p><?= e($s[2]) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="sec">
    <div class="h2-guard">
      <div class="h2-guard-l">
        <h2>出了问题，按规则退改</h2>
        <p>稿件没发出去、发出去没收录、链接失效，都不需要靠客服口头承诺。平台把可退、可申诉的边界写在订单里，处理结果回写到同一张订单。</p>
        <a class="btn btn-ghost" href="/help#refund">看退稿与申诉规则</a>
      </div>
      <ul class="h2-guard-r">
        <li><b>未安排可取消</b><span>资源还没进入发布流程，取消即全额退回余额。</span></li>
        <li><b>已拒稿可改可退</b><span>按拒稿原因改稿重投；改稿不通过可转退款。</span></li>
        <li><b>已发布可申诉</b><span>未收录或链接失效，在订单内提交申诉，平台向媒体申请补发或退款。</span></li>
        <li><b>发票与账期</b><span>零售单可开普票 / 专票；B2B 合同客户按月对账，支持 30 / 60 天账期。</span></li>
      </ul>
    </div>
  </section>

  <section class="sec">
    <div class="sec-h"><div><h2>常见问题</h2><p>下单前最容易卡住的五个问题</p></div></div>
    <div class="h2-faq">
      <details open><summary>官媒和自媒体能放在一起下单吗？</summary><p>可以。同一辆购物车里官媒按篇、自媒体按条，合计后一次余额支付。支付后系统按资源拆成多条投放任务，每条有独立状态、独立链接、独立退改，不会因为其中一个出问题影响其他。</p></details>
      <details><summary>B2B 为什么不能加进购物车？</summary><p>B2B 是批量采购：按项目议价、走合同与授信、按月对账，单价和交付方式都与零售不同。所以 B2B 单独提交项目需求，由运营报价，确认后签约再批量下单。</p></details>
      <details><summary>下单后多久能出稿？</summary><p>官媒通常在 1–36 小时内，具体看媒体当时的审稿节奏；自媒体按账号排期。订单里能看到「排队 / 送审 / 已发布」，出链接会直接回写到订单。</p></details>
      <details><summary>发出去没收录、链接打不开怎么办？</summary><p>在订单内发起申诉，写明问题与证据，平台向媒体申请补发或退款。已发布的稿件按媒体规则不能修改或撤回，所以标题与正文请在提交前确认。</p></details>
      <details><summary>能开发票吗？可以走账期吗？</summary><p>零售订单支付时可填发票类型、抬头与税号，开增值税普票或专票；B2B 合同客户按合同约定开票，账期支持 30 / 60 天。</p></details>
    </div>
  </section>
</div>

<section class="h2-cta">
  <div class="h2-cta-in">
    <div><b>先选两个资源试试</b><span>官媒与自媒体混选，支付前能看到每一项的价格</span></div>
    <div class="h2-cta-btns">
      <a class="btn btn-accent btn-lg" href="/official">选官媒</a>
      <a class="btn btn-lg h2-btn-ghost" href="/kol">选自媒体</a>
    </div>
  </div>
</section>
<?php
    layout_end();
}

/* ================= 官媒列表 ================= */

function page_official(): void
{
    $kw = trim((string) get('kw'));
    $f1 = (string) get('f1');
    $price = (string) get('price');
    $sort = (string) get('sort', 'rate');
    $page = max(1, int_v(get('page', 1)));
    $per = 20;

    $where = ['accept=1'];
    $args = [];
    if ($kw !== '') {
        $where[] = '(name LIKE ? OR remark LIKE ?)';
        $args[] = '%' . $kw . '%';
        $args[] = '%' . $kw . '%';
    }
    if ($f1 !== '') {
        $where[] = 'f1=?';
        $args[] = $f1;
    }
    $ranges = ['1' => [0, 2000], '2' => [2000, 5000], '3' => [5000, 10000], '4' => [10000, 0]];
    if (isset($ranges[$price])) {
        $where[] = 'price_cent>=?';
        $args[] = $ranges[$price][0];
        if ($ranges[$price][1] > 0) {
            $where[] = 'price_cent<?';
            $args[] = $ranges[$price][1];
        }
    }
    $orderBy = ['rate' => 'publish_rate DESC, price_cent ASC', 'price_asc' => 'price_cent ASC', 'price_desc' => 'price_cent DESC', 'weight' => 'CAST(pc_weight AS SIGNED) DESC'][$sort] ?? 'publish_rate DESC';

    $sqlBase = 'SELECT %s FROM jf_website WHERE ' . implode(' AND ', $where);
    $st = db()->prepare(sprintf($sqlBase, 'COUNT(*)'));
    $st->execute($args);
    $total = (int) $st->fetchColumn();

    $pg = paginate($total, $page, $per, '/official?' . http_build_query(array_filter(['kw' => $kw, 'f1' => $f1, 'price' => $price, 'sort' => $sort])));
    $st = db()->prepare(sprintf($sqlBase, '*') . " ORDER BY $orderBy LIMIT $per OFFSET {$pg['offset']}");
    $st->execute($args);
    $rows = $st->fetchAll();

    // 分类 chips（取数量前 14 个）
    $cats = db()->query('SELECT f1, COUNT(*) c FROM jf_website WHERE accept=1 AND f1<>"" GROUP BY f1 ORDER BY c DESC LIMIT 14')->fetchAll();

    $qs = function (array $over) use ($kw, $f1, $price, $sort): string {
        $q = array_filter(array_merge(['kw' => $kw, 'f1' => $f1, 'price' => $price, 'sort' => $sort], $over), fn($v) => $v !== '' && $v !== null);
        return '/official?' . http_build_query($q);
    };

    layout_start(['title' => '官媒软文', 'nav' => 'official', 'desc' => '官媒发布位按篇定价，覆盖央媒、门户、地方与行业站。', 'breadcrumb' => ['官媒软文' => '/official']]);
    ?>
<div class="wrap">
  <?php if (user_discount() < 1000): ?>
    <div class="member-tip" style="margin-top:18px">
      你的会员等级「<?= e(user_level()['name']) ?>」享 <?= e(discount_label(user_discount())) ?>，列表价格已按会员价显示；未登录用户看到的是原价。
    </div>
  <?php endif; ?>
  <section class="sec" style="padding-bottom:0">
    <div class="sec-h">
      <div><h1>官媒软文 · 站点与频道发布位</h1><p>按篇计费；带图、首页、加急、周末在结算页单独加价</p></div>
      <span class="small muted">共 <?= e((string) $total) ?> 个发布位</span>
    </div>

    <h2 class="sr-only">发布位筛选与结果列表</h2>
    <div class="filter">
      <?php
      $sel = [];
      if ($f1 !== '') {
          $sel[] = '分类：' . (field_title('website', 'f1', $f1) ?: mb_substr($f1, 0, 12));
      }
      if ($price !== '') {
          $sel[] = '价格：' . (['1' => '¥20 内', '2' => '¥20–50', '3' => '¥50–100', '4' => '¥100 以上'][$price] ?? '');
      }
      if ($kw !== '') {
          $sel[] = '关键词：' . $kw;
      }
      ?>
      <?php if ($sel): ?>
        <div class="f-row f-selected"><span class="f-key">已选</span><div class="f-vals">
          <?php foreach ($sel as $s): ?><span class="chip on"><?= e($s) ?></span><?php endforeach; ?>
          <a class="chip f-clear" href="/official<?= $sort !== 'rate' ? '?sort=' . e($sort) : '' ?>">清除全部</a>
        </div></div>
      <?php endif; ?>
      <details class="f-fold" <?= $f1 !== '' ? 'open' : '' ?>>
        <summary><span class="f-key">分类</span><span class="f-sum"><?= $f1 !== '' ? e(field_title('website', 'f1', $f1) ?: '已选分类') : '全部（' . count($cats) . ' 个分类）' ?></span></summary>
        <div class="f-vals">
          <a class="chip <?= $f1 === '' ? 'on' : '' ?>" href="<?= e($qs(['f1' => ''])) ?>">全部</a>
          <?php foreach ($cats as $c): ?>
            <a class="chip <?= $f1 === $c['f1'] ? 'on' : '' ?>" href="<?= e($qs(['f1' => $c['f1']])) ?>"><?= e(field_title('website', 'f1', $c['f1']) ?: '其他') ?></a>
          <?php endforeach; ?>
        </div>
      </details>
      <div class="f-row"><span class="f-key">价格</span><div class="f-vals">
        <a class="chip <?= $price === '' ? 'on' : '' ?>" href="<?= e($qs(['price' => ''])) ?>">不限</a>
        <a class="chip <?= $price === '1' ? 'on' : '' ?>" href="<?= e($qs(['price' => '1'])) ?>">¥20 内</a>
        <a class="chip <?= $price === '2' ? 'on' : '' ?>" href="<?= e($qs(['price' => '2'])) ?>">¥20–50</a>
        <a class="chip <?= $price === '3' ? 'on' : '' ?>" href="<?= e($qs(['price' => '3'])) ?>">¥50–100</a>
        <a class="chip <?= $price === '4' ? 'on' : '' ?>" href="<?= e($qs(['price' => '4'])) ?>">¥100 以上</a>
      </div></div>
      <div class="f-extra">
        <form action="/official" method="get" style="display:flex;gap:8px;flex:1;min-width:240px">
          <?php foreach (['f1' => $f1, 'price' => $price, 'sort' => $sort] as $k => $v): if ($v !== ''): ?>
            <input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>">
          <?php endif; endforeach; ?>
          <input name="kw" value="<?= e($kw) ?>" placeholder="搜索媒体名或备注关键词" style="flex:1">
          <button class="btn btn-ghost" type="submit">搜索</button>
        </form>
        <?php if ($kw !== ''): ?><a class="small" href="<?= e($qs(['kw' => ''])) ?>">清除「<?= e($kw) ?>」</a><?php endif; ?>
      </div>
    </div>

    <div class="list-head">
      <label class="pick-all"><input type="checkbox" data-pick-all> 全选本页 <span class="muted">（每页 <?= e((string) $per) ?> 条）</span></label>
      <span>共 <b><?= e((string) $total) ?></b> 条 · 第 <?= e((string) $pg['page']) ?>/<?= e((string) $pg['pages']) ?> 页</span>
      <div class="sorts">
        <a class="<?= $sort === 'rate' ? 'on' : '' ?>" href="<?= e($qs(['sort' => 'rate'])) ?>">出稿率</a>
        <a class="<?= $sort === 'price_asc' ? 'on' : '' ?>" href="<?= e($qs(['sort' => 'price_asc'])) ?>">价格低</a>
        <a class="<?= $sort === 'price_desc' ? 'on' : '' ?>" href="<?= e($qs(['sort' => 'price_desc'])) ?>">价格高</a>
      </div>
    </div>

    <?php if ($rows === []): ?>
      <?= empty_state('没有匹配的媒体，换个分类或清空关键词试试', '<a class="btn btn-ghost" href="/official">重置筛选</a>') ?>
    <?php endif; ?>

    <?php foreach ($rows as $m): ?>
      <div class="media pickable">
        <label class="pick"><input type="checkbox" data-pick value="website:<?= (int) $m['id'] ?>" aria-label="选择 <?= e($m['name']) ?>"></label>
        <div class="media-main">
          <div class="media-t">
            <h3><a href="/official/<?= (int) $m['id'] ?>"><?= e($m['name']) ?></a></h3>
            <?php foreach (field_titles('website', [['f3', $m['f3']], ['f5', $m['f5']], ['f6', $m['f6']]]) as $t): ?>
              <?= badge($t) ?>
            <?php endforeach; ?>
            <?php if ((int) $m['publish_rate'] >= 85): ?><?= badge('高出稿', 'green') ?><?php endif; ?>
          </div>
          <div class="media-meta">
            <span>出稿率 <b><?= e($m['publish_rate'] !== null ? $m['publish_rate'] . '%' : '—') ?></b></span>
            <span>PC 权重 <b><?= e($m['pc_weight'] !== '' ? $m['pc_weight'] : '—') ?></b></span>
            <span>移动权重 <b><?= e($m['wap_weight'] !== '' ? $m['wap_weight'] : '—') ?></b></span>
            <span>出稿 <b><?= e(fmt_eta((int) $m['avg_seconds'])) ?></b></span>
          </div>
          <div class="media-note"><?= e($m['remark'] !== '' ? $m['remark'] : '常规新闻稿，按媒体要求送审') ?></div>
        </div>
        <div class="media-side">
          <?= price_tag(level_price((int) $m['price_cent'])) ?>
          <button class="btn btn-ghost" data-add-cart data-kind="website" data-media-id="<?= (int) $m['id'] ?>">加入购物车</button>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="pager">
      <?php foreach ($pg['links'] as $l): ?>
        <?php if (!empty($l['gap'])): ?><span>…</span>
        <?php else: ?>
          <a class="<?= $l['n'] === $pg['page'] ? 'on' : '' ?>" href="<?= e($l['url']) ?>"><?= e((string) $l['n']) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <?php if ($pg['pages'] > 9): ?>
    <form class="pager-jump" action="/official" method="get">
      <?php foreach (['kw' => $kw, 'f1' => $f1, 'price' => $price, 'sort' => $sort] as $hk => $hv): if ($hv !== '' && !($hk === 'sort' && $hv === 'rate')): ?>
        <input type="hidden" name="<?= e($hk) ?>" value="<?= e($hv) ?>">
      <?php endif; endforeach; ?>
      <label for="jump-official">跳到</label>
      <input id="jump-official" name="page" inputmode="numeric" value="<?= (int) $pg['page'] ?>" aria-label="跳到第几页">
      <span>/ <?= (int) $pg['pages'] ?> 页</span>
      <button class="btn btn-ghost btn-sm" type="submit">跳转</button>
    </form>
    <?php endif; ?>
  </section>
</div>
<?php
    layout_end();
}

/* ================= 自媒体列表 ================= */

function page_kol(): void
{
    $platform = (string) get('platform');
    $kw = trim((string) get('kw'));
    $page = max(1, int_v(get('page', 1)));
    $per = 20;
    $where = ['accept=1'];
    $args = [];
    if ($platform !== '') {
        $where[] = 'platform=?';
        $args[] = $platform;
    }
    if ($kw !== '') {
        $where[] = '(name LIKE ? OR remark LIKE ?)';
        $args[] = '%' . $kw . '%';
        $args[] = '%' . $kw . '%';
    }
    $sql = 'SELECT %s FROM jf_kol WHERE ' . implode(' AND ', $where);
    $st = db()->prepare(sprintf($sql, 'COUNT(*)'));
    $st->execute($args);
    $total = (int) $st->fetchColumn();
    $pg = paginate($total, $page, $per, '/kol?' . http_build_query(array_filter(['platform' => $platform, 'kw' => $kw])));
    $st = db()->prepare(sprintf($sql, '*') . " ORDER BY publish_rate DESC LIMIT $per OFFSET {$pg['offset']}");
    $st->execute($args);
    $rows = $st->fetchAll();
    $plats = db()->query('SELECT platform, COUNT(*) c FROM jf_kol WHERE accept=1 AND platform<>"" GROUP BY platform ORDER BY c DESC LIMIT 16')->fetchAll();

    layout_start(['title' => '自媒体大V', 'nav' => 'kol', 'desc' => '自媒体账号按条发布，直发 / 转发 / 原创三档定价。', 'breadcrumb' => ['自媒体大V' => '/kol']]);
    ?>
<div class="wrap">
  <?php if (user_discount() < 1000): ?>
    <div class="member-tip" style="margin-top:18px">
      你的会员等级「<?= e(user_level()['name']) ?>」享 <?= e(discount_label(user_discount())) ?>，列表价格已按会员价显示；未登录用户看到的是原价。
    </div>
  <?php endif; ?>
  <section class="sec" style="padding-bottom:0">
    <div class="sec-h"><div><h1>自媒体大V · 账号发布</h1><p>按条计费，同一账号直发、转发、原创分别报价</p></div><span class="small muted">共 <?= e((string) $total) ?> 个账号</span></div>
    <h2 class="sr-only">自媒体账号筛选与结果列表</h2>
    <div class="filter">
      <?php
      $selK = [];
      if ($platform !== '') {
          $selK[] = '平台：' . (field_title('kol', 'field_1', $platform) ?: mb_substr($platform, 0, 12));
      }
      if ($kw !== '') {
          $selK[] = '关键词：' . $kw;
      }
      ?>
      <?php if ($selK): ?>
        <div class="f-row f-selected"><span class="f-key">已选</span><div class="f-vals">
          <?php foreach ($selK as $s): ?><span class="chip on"><?= e($s) ?></span><?php endforeach; ?>
          <a class="chip f-clear" href="/kol">清除全部</a>
        </div></div>
      <?php endif; ?>
      <details class="f-fold" <?= $platform !== '' ? 'open' : '' ?>>
        <summary><span class="f-key">平台</span><span class="f-sum"><?= $platform !== '' ? e(field_title('kol', 'field_1', $platform) ?: '已选平台') : '全部（' . count($plats) . ' 个平台）' ?></span></summary>
        <div class="f-vals">
          <a class="chip <?= $platform === '' ? 'on' : '' ?>" href="/kol">全部</a>
          <?php foreach ($plats as $p): ?>
            <a class="chip <?= $platform === $p['platform'] ? 'on' : '' ?>" href="/kol?platform=<?= urlencode($p['platform']) ?>"><?= e(field_title('kol', 'field_1', $p['platform']) ?: '其他平台') ?></a>
          <?php endforeach; ?>
        </div>
      </details>
      <div class="f-extra">
        <form action="/kol" method="get" style="display:flex;gap:8px;flex:1;min-width:240px">
          <?php if ($platform !== ''): ?><input type="hidden" name="platform" value="<?= e($platform) ?>"><?php endif; ?>
          <input name="kw" value="<?= e($kw) ?>" placeholder="搜索账号名、领域" style="flex:1">
          <button class="btn btn-ghost" type="submit">搜索</button>
        </form>
        <?php if ($kw !== ''): ?><a class="small" href="/kol<?= $platform !== '' ? '?platform=' . urlencode($platform) : '' ?>">清除关键词</a><?php endif; ?>
      </div>
    </div>

    <?php if ($rows === []): ?><?= empty_state('这个平台暂时没有可售账号', '<a class="btn btn-ghost" href="/kol">重置筛选</a>') ?><?php endif; ?>

    <div class="list-head">
      <label class="pick-all"><input type="checkbox" data-pick-all> 全选本页 <span class="muted">（每页 <?= e((string) $per) ?> 条）</span></label>
      <span>共 <?= e((string) $total) ?> 个账号 · 第 <?= e((string) $pg['page']) ?>/<?= e((string) $pg['pages']) ?> 页</span>
    </div>

    <?php foreach ($rows as $k): ?>
      <div class="media pickable">
        <label class="pick"><input type="checkbox" data-pick value="kol:<?= (int) $k['id'] ?>" aria-label="选择 <?= e($k['name']) ?>"></label>
        <div class="media-main">
          <div class="media-t">
            <h3><a href="/kol/<?= (int) $k['id'] ?>"><?= e($k['name']) ?></a></h3>
            <?= badge(field_title('kol', 'field_1', $k['platform']) ?: '自媒体', 'orange') ?>
            <?php foreach (field_titles('kol', [['f3', $k['f3']], ['f5', $k['f5']]]) as $t): ?><?= badge($t) ?><?php endforeach; ?>
          </div>
          <div class="media-meta">
            <span>出稿率 <b><?= e($k['publish_rate'] !== null ? $k['publish_rate'] . '%' : '—') ?></b></span>
            <span>出稿 <b><?= e(fmt_eta((int) $k['avg_seconds'])) ?></b></span>
            <span>分类 <b><?= e(field_title('kol', 'f1', $k['f1']) ?: '—') ?></b></span>
          </div>
          <div class="media-note"><?= e(mb_substr($k['remark'], 0, 90) ?: '账号可直发，具体限制见详情') ?></div>
        </div>
        <div class="media-side">
          <?= price_tag(level_price((int) $k['price_cent']), '条') ?>
          <button class="btn btn-ghost" data-add-cart data-kind="kol" data-media-id="<?= (int) $k['id'] ?>">加入购物车</button>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="pager">
      <?php foreach ($pg['links'] as $l): ?>
        <?php if (!empty($l['gap'])): ?><span>…</span>
        <?php else: ?><a class="<?= $l['n'] === $pg['page'] ? 'on' : '' ?>" href="<?= e($l['url']) ?>"><?= e((string) $l['n']) ?></a><?php endif; ?>
      <?php endforeach; ?>
    </div>
    <?php if ($pg['pages'] > 9): ?>
    <form class="pager-jump" action="/kol" method="get">
      <?php foreach (['kw' => $kw, 'platform' => $platform] as $hk => $hv): if ($hv !== ''): ?>
        <input type="hidden" name="<?= e($hk) ?>" value="<?= e($hv) ?>">
      <?php endif; endforeach; ?>
      <label for="jump-kol">跳到</label>
      <input id="jump-kol" name="page" inputmode="numeric" value="<?= (int) $pg['page'] ?>" aria-label="跳到第几页">
      <span>/ <?= (int) $pg['pages'] ?> 页</span>
      <button class="btn btn-ghost btn-sm" type="submit">跳转</button>
    </form>
    <?php endif; ?>
  </section>
</div>
<?php
    layout_end();
}

/* ================= 详情 ================= */

function page_detail(string $kind, int $id): void
{
    $tbl = $kind === 'kol' ? 'jf_kol' : 'jf_website';
    $st = db()->prepare("SELECT * FROM $tbl WHERE id=?");
    $st->execute([$id]);
    $m = $st->fetch();
    if (!$m) {
        http_response_code(404);
        layout_start(['title' => '资源不存在']);
        echo '<div class="wrap">' . empty_state('这个资源不存在或已下架', '<a class="btn btn-primary" href="/">回首页</a>') . '</div>';
        layout_end();
        return;
    }
    $kindKey = $kind === 'kol' ? 'kol' : 'website';
    $add = cfg('addons');
    $base = (int) $m['price_cent'];
    $unit = $kind === 'kol' ? '条' : '篇';

    $dPath = '/' . ($kindKey === 'kol' ? 'kol' : 'official') . '/' . (int) $m['id'];
    $dText = trim((string) preg_replace('/\s+/u', ' ', (string) $m['remark']));
    $dText = $dText !== '' ? mb_substr($dText, 0, 110)
        : ($m['name'] . ($kindKey === 'kol' ? ' 自媒体账号发布，按条计费' : ' 官媒发布位，按篇计费') . '，' . money($base) . ' 起');
    $ldProduct = ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => (string) $m['name'],
        'description' => $dText, 'category' => $kindKey === 'kol' ? '自媒体大V发稿' : '官媒软文发稿', 'url' => $dPath,
        'offers' => ['@type' => 'Offer', 'price' => number_format($base / 100, 2, '.', ''), 'priceCurrency' => 'CNY',
            'availability' => 'https://schema.org/InStock', 'url' => $dPath]];
    layout_start(['title' => $m['name'], 'nav' => $kindKey === 'kol' ? 'kol' : 'official', 'desc' => $dText,
        'og_type' => 'product', 'canonical' => $dPath,
        'breadcrumb' => [$kindKey === 'kol' ? '自媒体大V' : '官媒软文' => $kindKey === 'kol' ? '/kol' : '/official', $m['name'] => $dPath],
        'jsonld' => [$ldProduct]]);
    ?>
<div class="wrap" style="padding-top:26px">
  <div class="detail">
    <div>
      <div class="card">
        <div class="d-head">
          <h1><?= e($m['name']) ?>
            <?php if ($kindKey === 'kol'): ?><?= badge(field_title('kol', 'field_1', $m['platform']) ?: '自媒体', 'orange') ?><?php endif; ?>
          </h1>
          <div class="d-sub">
            <?php foreach (field_titles($kindKey, [['f1', $m['f1']], ['f3', $m['f3']], ['f5', $m['f5']], ['f6', $m['f6']]]) as $t): ?>
              <?= badge($t) ?>
            <?php endforeach; ?>
            <?php if (!empty($m['case_link'])): ?><a class="small" href="<?= e($m['case_link']) ?>" target="_blank" rel="noopener nofollow">看案例链接 ↗</a><?php endif; ?>
          </div>
        </div>
        <div class="kv">
          <div><span>出稿率</span><b><?= e($m['publish_rate'] !== null ? $m['publish_rate'] . '%' : '—') ?></b></div>
          <div><span>平均出稿</span><b><?= e(fmt_eta((int) $m['avg_seconds'])) ?></b></div>
          <?php if ($kindKey === 'website'): ?>
            <div><span>PC 权重</span><b><?= e($m['pc_weight'] !== '' ? $m['pc_weight'] : '—') ?></b></div>
            <div><span>移动权重</span><b><?= e($m['wap_weight'] !== '' ? $m['wap_weight'] : '—') ?></b></div>
          <?php else: ?>
            <div><span>平台</span><b><?= e(field_title('kol', 'field_1', $m['platform']) ?: '—') ?></b></div>
            <div><span>分类</span><b><?= e(field_title('kol', 'f1', $m['f1']) ?: '—') ?></b></div>
          <?php endif; ?>
        </div>

        <h3 style="margin:26px 0 8px;font-size:16px">媒体说明</h3>
        <p class="small" style="color:var(--ink-2);line-height:1.9"><?= nl2br(e($m['remark'] ?: '常规稿件可发，按媒体要求送审；涉及联系方式、二维码、医疗金融等敏感内容的限制以编辑反馈为准。')) ?></p>

        <?php if (trim((string) $m['f9']) !== ''): ?>
          <h3 style="margin:24px 0 8px;font-size:16px">可发布类型</h3>
          <div style="display:flex;gap:6px;flex-wrap:wrap">
            <?php foreach (explode(',', (string) $m['f9']) as $fid): ?><?= badge(field_title($kindKey, 'f9', trim($fid)) ?: '常规', 'blue') ?><?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="card" style="margin-top:16px">
        <h3 style="font-size:16px;margin-bottom:10px">价格与可选服务</h3>
        <table class="tb">
          <tr><th>项目</th><th>说明</th><th class="r">价格</th></tr>
          <tr><td>基础发布（<?= e($unit) ?>）</td><td class="muted"><?= $kindKey === 'website' ? '站点 + 频道发布位，含常规审稿' : '账号直发，含常规审稿' ?></td><td class="r"><b><?= e(money($base)) ?></b></td></tr>
          <?php if ($kindKey === 'website'): ?>
            <tr><td>带图发布</td><td class="muted">正文内插入 1–3 张配图，随稿提交</td><td class="r">+<?= e(money((int) $add['image'])) ?></td></tr>
            <tr><td>首页 / 推荐位</td><td class="muted">加价后向编辑申请，是否可上以媒体答复为准</td><td class="r">+<?= e((int) round($add['home_rate'] * 100)) ?>%</td></tr>
            <tr><td>加急</td><td class="muted">优先安排，备注加急并由编辑确认</td><td class="r">+<?= e((int) round($add['rush_rate'] * 100)) ?>%</td></tr>
            <tr><td>周末 / 节假日</td><td class="muted">媒体支持周末发布时可选</td><td class="r">+<?= e((int) round($add['weekend_rate'] * 100)) ?>%</td></tr>
          <?php else: ?>
            <tr><td>转发</td><td class="muted">账号转发已有内容，不含原创撰写</td><td class="r"><?= e(money(kol_price($m, 'repost'))) ?></td></tr>
            <tr><td>原创</td><td class="muted">账号原创撰写并发布，需提前沟通选题</td><td class="r"><?= e(money(kol_price($m, 'original'))) ?></td></tr>
          <?php endif; ?>
        </table>
        <p class="hint" style="margin-top:12px">加价项为平台服务费，投稿时会在备注中注明，由上游编辑确认后再执行。</p>
      </div>
    </div>

    <aside class="buy card" data-price-calc data-base="<?= $base ?>" data-image="<?= (int) $add['image'] ?>" data-home="<?= e((string) $add['home_rate']) ?>" data-rush="<?= e((string) $add['rush_rate']) ?>" data-weekend="<?= e((string) $add['weekend_rate']) ?>">
      <div class="b-price"><em data-total><?= e(money_short($base)) ?></em><span>/<?= e($unit) ?></span></div>
      <div class="small muted">已含平台服务费，开具发票请在下单时填写抬头</div>

      <div class="buy-opts">
        <?php if ($kindKey === 'website'): ?>
          <div class="opt"><label><input type="checkbox" name="opt_image"> 带图发布</label><em>+<?= e(money((int) $add['image'])) ?></em></div>
          <div class="opt"><label><input type="checkbox" name="opt_home"> 首页 / 推荐位</label><em>+<?= e((int) round($add['home_rate'] * 100)) ?>%</em></div>
          <div class="opt"><label><input type="checkbox" name="opt_rush"> 加急</label><em>+<?= e((int) round($add['rush_rate'] * 100)) ?>%</em></div>
          <div class="opt"><label><input type="checkbox" name="opt_weekend"> 周末发布</label><em>+<?= e((int) round($add['weekend_rate'] * 100)) ?>%</em></div>
        <?php else: ?>
          <div class="opt"><span>发布方式</span><em>结算页可选直发 / 转发 / 原创</em></div>
        <?php endif; ?>
      </div>

      <button class="btn btn-accent btn-lg btn-block" data-add-cart data-kind="<?= e($kindKey) ?>" data-media-id="<?= (int) $m['id'] ?>">加入购物车</button>
      <p class="buy-note">下单后稿件直接进入平台审核队列。<br>未发布可申请退款；已发布但链接失效可申诉补发。</p>
      <div class="small muted" style="margin-top:12px">客服 <?= e(cfg('site.service')) ?></div>
    </aside>
  </div>
</div>
<?php
    layout_end();
}

/** 自媒体三档价：直发=基础，转发 0.85，原创 1.30（可在后台改倍率） */
function kol_price(array $k, string $mode): int
{
    $base = (int) $k['price_cent'];
    $rates = ['direct' => 1.0, 'repost' => 0.85, 'original' => 1.30];
    return (int) round($base * ($rates[$mode] ?? 1.0));
}

/* ================= B2B ================= */

function page_b2b(): void
{
    $rows = db()->query('SELECT * FROM jf_b2b_products WHERE status=1 ORDER BY price_cent ASC')->fetchAll();
    layout_start(['title' => 'B2B 分发', 'nav' => 'b2b', 'desc' => 'B2B 平台批量分发，按项目议价，支持合同与账期。']);
    ?>
<div class="wrap">
  <section class="sec" style="padding-bottom:0">
    <div class="sec-h"><div><h1>B2B 订单 · 批量采购</h1><p>前两类资源的批量投放，按项目定价：合同议价、账期结算</p></div><a class="btn btn-ghost btn-sm" href="/inquiry">提交项目需求</a></div>
    <h2 class="sr-only">B2B 平台与计价说明</h2>
    <div class="notice-line">B2B 平台不支持加入购物车：批量采购按项目议价、走合同与账期。请点「提交项目需求」，由运营报价后签约执行。</div>
    <div class="card" style="margin-bottom:18px;display:flex;gap:26px;flex-wrap:wrap">
      <div style="flex:1;min-width:220px"><b>适合谁</b><p class="small muted" style="margin-top:4px">渠道商、代理商、需要按月批量铺量的品牌方</p></div>
      <div style="flex:1;min-width:220px"><b>怎么结算</b><p class="small muted" style="margin-top:4px">签合同 → 授信额度 → 按月对账，支持 30/60 天账期</p></div>
      <div style="flex:1;min-width:220px"><b>怎么交付</b><p class="small muted" style="margin-top:4px">批量稿件统一提交，按平台回传订单台账与链接</p></div>
    </div>

    <?php foreach ($rows as $p): ?>
      <div class="media">
        <div class="media-main">
          <div class="media-t"><h3><?= e($p['name']) ?></h3><?= badge('B2B', 'green') ?><?php if ($p['min_qty'] > 1): ?><?= badge('起订 ' . $p['min_qty'] . ' 篇') ?><?php endif; ?></div>
          <div class="media-meta"><span>单价 <b><?= e(money($p['price_cent'])) ?></b>/篇</span><span>起订 <b><?= e((string) $p['min_qty']) ?> 篇</b></span><span>出稿 <b><?= e($p['sla'] ?: '1–2 天') ?></b></span></div>
          <div class="media-note"><?= e($p['note']) ?></div>
        </div>
        <div class="media-side">
          <?= price_tag((int) $p['price_cent']) ?>
          <a class="btn btn-ghost" href="/inquiry?p=<?= (int) $p['id'] ?>">询价</a>
        </div>
      </div>
    <?php endforeach; ?>
    <p class="hint" style="margin-top:14px">B2B 低价资源通常不允许带联系方式与二维码，投放前请先看平台说明，避免整批退稿。</p>
  </section>
</div>
<?php
    layout_end();
}

/* ================= 购物车 ================= */

function cart_items(): array
{
    $cart = $_SESSION['cart'] ?? [];
    $items = [];
    foreach ($cart as $key => $row) {
        $tbl = $row['kind'] === 'kol' ? 'jf_kol' : 'jf_website';
        $st = db()->prepare("SELECT * FROM $tbl WHERE id=? AND accept=1");
        $st->execute([(int) $row['media_id']]);
        $m = $st->fetch();
        if (!$m) {
            unset($_SESSION['cart'][$key]);
            continue;
        }
        $gross = quote_price($row['kind'], $m, $row['opts'] ?? []);
        $items[] = ['key' => $key, 'kind' => $row['kind'], 'media' => $m, 'opts' => $row['opts'] ?? [], 'gross' => $gross, 'price' => level_price($gross)];
    }
    return $items;
}

function quote_price(string $kind, array $m, array $opts): int
{
    $base = $kind === 'kol' ? kol_price($m, (string) ($opts['kol_mode'] ?? 'direct')) : (int) $m['price_cent'];
    if ($kind === 'website') {
        $add = cfg('addons');
        if (!empty($opts['image'])) {
            $base += (int) $add['image'];
        }
        foreach (['home' => 'home_rate', 'rush' => 'rush_rate', 'weekend' => 'weekend_rate'] as $k => $rateKey) {
            if (!empty($opts[$k])) {
                $base += (int) round($base * (float) $add[$rateKey]);
            }
        }
    }
    return $base;
}

function page_cart(): void
{
    $items = cart_items();
    layout_start(['title' => '购物车']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:860px">
  <div class="sec-h"><div><h2>购物车</h2><p>官媒按篇、自媒体按条，结算时统一支付</p></div><a class="small" href="/official">继续选媒体 →</a></div>
  <div class="card">
    <?php if ($items === []): ?>
      <?= empty_state('购物车还是空的', '<a class="btn btn-primary" href="/official">去选官媒</a> <a class="btn btn-ghost" href="/kol">看自媒体</a>') ?>
    <?php else: ?>
      <?php foreach ($items as $it): ?>
        <div class="cart-line">
          <div class="cl-main">
            <h4><a href="/<?= $it['kind'] === 'kol' ? 'kol' : 'official' ?>/<?= (int) $it['media']['id'] ?>"><?= e($it['media']['name']) ?></a></h4>
            <div class="cl-opts">
              <?= $it['kind'] === 'kol' ? '自媒体 · 按条' : '官媒 · 按篇' ?>
              <?php if ($it['kind'] === 'website'): ?>
                <?php $labels = ['image' => '带图', 'home' => '首页推荐', 'rush' => '加急', 'weekend' => '周末']; foreach ($labels as $k => $lb): if (!empty($it['opts'][$k])): ?>
                  · <?= e($lb) ?>
                <?php endif; endforeach; ?>
              <?php else: ?>
                · <?= e(['direct' => '直发', 'repost' => '转发', 'original' => '原创'][$it['opts']['kol_mode'] ?? 'direct'] ?? '直发') ?>
              <?php endif; ?>
            </div>
          </div>
          <div class="cl-price">
            <div class="price"><em><?= e(money_short($it['price'])) ?></em></div>
            <a class="small muted" href="/cart/remove?k=<?= urlencode($it['key']) ?>">移除</a>
          </div>
        </div>
      <?php endforeach; ?>
      <?php
      $sum = array_sum(array_column($items, 'price'));
      $gross = array_sum(array_column($items, 'gross'));
      $off = $gross - $sum;
      ?>
      <?php if ($off > 0): ?>
        <div class="cart-disc"><span>原价合计 <?= e(money($gross)) ?></span><span><?= e(user_level()['name']) ?> · <?= e(discount_label(user_discount())) ?></span><b>-<?= e(money($off)) ?></b></div>
      <?php endif; ?>
      <div class="total-box"><span>共 <?= count($items) ?> 项，应付</span><b><?= e(money($sum)) ?></b></div>
      <div style="margin-top:18px;text-align:right"><a class="btn btn-accent btn-lg" href="/checkout">去结算</a></div>
    <?php endif; ?>
  </div>
</div>
<?php
    layout_end();
}

/* ================= 结算 ================= */

function page_checkout(): void
{
    $u = require_login('/checkout');
    $items = cart_items();
    $dr = $_SESSION['draft_restore'] ?? null;
    unset($_SESSION['draft_restore']);
    $drTitle = (string) ($dr['title'] ?? '');
    $drContent = (string) ($dr['content'] ?? '');
    $drRemark = (string) ($dr['remark'] ?? '');
    if ($items === []) {
        redirect('/cart');
    }
    $sum = array_sum(array_column($items, 'price'));
    $balance = (int) $u['balance_cent'];
    layout_start(['title' => '提交订单']);
    ?>
<div class="wrap" style="padding-top:26px;max-width:900px">
  <div class="sec-h"><div><h2>提交订单</h2><p>支付后自动送审；同一批稿件会拆成多条投放任务</p></div></div>
  <form method="post" action="/checkout">
    <?= csrf_field() ?>
    <div class="card" style="margin-bottom:14px">
      <h3 style="font-size:16px;margin-bottom:4px">稿件信息</h3>
      <p class="hint" style="margin-bottom:16px">一次提交最多 1 篇长文，多篇请分开下单，便于单独跟踪状态。</p>
      <?php if ($drTitle !== '' || $drContent !== ''): ?>
        <p class="hint" style="margin-bottom:12px;color:var(--brand)">已从草稿箱恢复标题与正文，确认后提交；改动会覆盖原草稿（原草稿可另行删除）。</p>
      <?php endif; ?>
      <div class="form-row"><label for="ck-title">文章标题</label><input id="ck-title" name="title" maxlength="120" required value="<?= e($drTitle) ?>" placeholder="例如：西安旧房改造怎么选装修公司？三个避坑点"></div>
      <div class="form-row"><label for="ck-content">正文（支持 HTML）</label><textarea id="ck-content" name="content" required placeholder="粘贴正文，或直接写纯文本，平台会自动转段落"><?= e($drContent) ?></textarea></div>
      <div class="form-grid">
        <div class="form-row"><label>作者 / 联系人</label><input name="author" maxlength="40" placeholder="选填，B2B 平台要求填写"></div>
        <div class="form-row"><label>联系电话</label><input name="phone" maxlength="20" placeholder="选填，部分平台要求"></div>
      </div>
      <div class="form-row"><label for="ck-remark">投稿备注</label><input id="ck-remark" name="remark" maxlength="200" value="<?= e($drRemark) ?>" placeholder="例如：请不要改标题；周五前出稿"></div>
    </div>

    <div class="card" style="margin-bottom:14px">
      <h3 style="font-size:16px;margin-bottom:10px">发票信息</h3>
      <div class="form-grid">
        <div class="form-row"><label>发票类型</label>
          <select name="invoice_type"><option value="none">暂不开票</option><option value="normal">增值税普通发票</option><option value="special">增值税专用发票</option></select>
        </div>
        <div class="form-row"><label>发票抬头</label><input name="invoice_title" placeholder="公司名称"></div>
      </div>
      <div class="form-row"><label>税号</label><input name="invoice_tax" placeholder="选填"></div>
    </div>

    <div class="card">
      <div class="cart-line" style="padding-top:0">
        <div class="cl-main"><h4>账户余额</h4><div class="cl-opts">当前余额 <?= e(money($balance)) ?><?php if ($balance < $sum): ?> · 不足，请先充值<?php endif; ?></div></div>
        <div class="cl-price"><b><?= e(money($sum)) ?></b></div>
      </div>
      <?php foreach ($items as $it): ?>
        <div class="small muted" style="display:flex;justify-content:space-between;padding:6px 0">
          <span><?= e($it['media']['name']) ?><?= $it['kind'] === 'kol' ? '（自媒体）' : '' ?></span><span><?= e(money($it['price'])) ?></span>
        </div>
      <?php endforeach; ?>
      <?php $grossAll = array_sum(array_column($items, 'gross')); $offAll = $grossAll - $sum; ?>
      <?php if ($offAll > 0): ?>
        <div class="cart-disc"><span>原价合计 <?= e(money($grossAll)) ?></span><span><?= e(user_level($u)['name']) ?> · <?= e(discount_label(user_discount($u))) ?></span><b>-<?= e(money($offAll)) ?></b></div>
      <?php endif; ?>
      <div class="total-box"><span>应付</span><b><?= e(money($sum)) ?></b></div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:16px">
        <a class="btn btn-ghost" href="/cart">返回购物车</a>
        <button class="btn btn-ghost" type="submit" formaction="/drafts/save" formnovalidate>存草稿</button>
        <?php if ($balance < $sum): ?>
          <a class="btn btn-primary" href="/account#recharge">去充值</a>
        <?php else: ?>
          <button class="btn btn-accent btn-lg" type="submit">余额支付并提交</button>
        <?php endif; ?>
      </div>
    </div>
  </form>
</div>
<?php
    layout_end();
}

/* ================= 使用指南 ================= */

function page_help(): void
{
    $faqQa = [
        ['多久出稿？', '官媒一般 0.1–36 小时，自媒体 1–24 小时，以媒体排期为准；超过 72 小时未出稿可申请取消。'],
        ['能否保证收录？', '标「包收录」的媒体未收录可申请补发；未标注的按媒体规则执行，不承诺收录。'],
        ['一张订单能投多个媒体吗？', '可以。官媒与自媒体混选，一次支付、分别出稿，每条状态在订单里单独可见。'],
        ['发票什么时候开？', '订单支付后可申请，电子发票通常 1–2 个工作日开出。'],
    ];
    $ldFaq = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(
        fn(array $q): array => ['@type' => 'Question', 'name' => $q[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $faqQa)];
    layout_start(['title' => '发稿指南', 'nav' => 'help', 'desc' => '计价方式、交付标准与售后规则：官媒按篇、自媒体按条、B2B 按项目。',
        'breadcrumb' => ['发稿指南' => '/help'], 'jsonld' => [$ldFaq]]);
    ?>
<div class="wrap" style="padding-top:32px">
  <div class="prose card" style="padding:30px">
    <h1 style="font-size:24px">发稿指南：三条商品线怎么用</h1>
    <p class="muted small" style="margin-top:6px">计价方式、交付标准、售后规则，都在这一页说清楚。</p>

    <h2>一、官媒软文（按篇）</h2>
    <p>买的是具体「站点 + 频道」的发布位。基础价含常规审稿与发布；带图、首页推荐、加急、周末发布属于增值项，在结算前勾选，价格会实时变化。</p>
    <div class="callout"><b>注意：</b>首页与加急能否执行由媒体编辑确认，未执行的部分可退；带图稿请把图片链接写进正文，避免编辑二次改稿。</div>

    <h2 id="refund">二、退稿、退款与改稿</h2>
    <ol>
      <li><b>未送审：</b>在订单页直接取消，余额即时退回，订单条目作废。</li>
      <li><b>已拒稿：</b>在订单内查看拒稿原因，选择改稿重投或申请退款；退款由客服在订单内确认后原路退回余额，通常 1 个工作日内到账。</li>
      <li><b>已发布：</b>链接打不开、未按约定收录、内容与案例不符的，在订单内发起申诉，平台向媒体申请补发或退款；发布后的稿件不接受内容修改。</li>
      <li><b>改稿：</b>媒体审核前可联系客服替换标题与正文；发布后不可改稿、不可撤稿。</li>
    </ol>
    <p class="small muted">退款去向：余额支付退回账户余额，可继续下单；B2B 合同客户按合同约定走对账冲抵。</p>

    <h2>三、自媒体大V（按条）</h2>
    <p>同一账号分直发、转发、原创三档：直发是稿件交给账号发布；转发是账号转发已有内容；原创由账号撰写，需要提前沟通选题与排期。</p>

    <h2>四、B2B（按项目）</h2>
    <p>适合批量采购。提交项目需求后，平台按数量、行业、平台组合给出项目报价，双方确认后签合同、开授信、按月对账。</p>

    <h2 id="invoice">五、发票与账期</h2>
    <p>零售订单支付后可开<b>增值税电子普通发票</b>或<b>增值税专用发票</b>，在结算页填写抬头与税号，出票后发送到账户手机号。</p>
    <p>B2B 合同客户按合同约定开票，支持 30 / 60 天账期；对账单按自然月生成，确认后开票。</p>

    <h2>六、常见问题</h2>
    <ul>
      <li><b>多久出稿：</b>官媒一般 0.1–36 小时，自媒体 1–24 小时，以媒体排期为准；超过 72 小时未出稿可申请取消。</li>
      <li><b>能否保证收录：</b>标「包收录」的媒体未收录可申请补发；未标注的按媒体规则执行，不承诺收录。</li>
      <li><b>一张订单能投多个媒体吗：</b>可以。官媒与自媒体混选，一次支付、分别出稿，每条状态在订单里单独可见。</li>
      <li><b>发票什么时候开：</b>订单支付后可申请，电子发票通常 1–2 个工作日开出。</li>
    </ul>
  </div>
</div>
<?php
    layout_end();
}
