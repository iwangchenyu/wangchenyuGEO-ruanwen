<?php
declare(strict_types=1);

/** 公共布局：头部、导航、页脚、提示 */

function layout_start(array $opt = []): void
{
    $title = $opt['title'] ?? cfg('site.name');
    $nav   = $opt['nav'] ?? '';
    $u     = current_user();
    $desc  = $opt['desc'] ?? cfg('site.slogan');
    $siteName = (string) cfg('site.name');
    $isHttps = (($_SERVER['HTTPS'] ?? '') === 'on') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $origin  = ($isHttps ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'geo.jishifa.com');
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $pgNo    = (int) ($_GET['page'] ?? 0);
    $canonical = (string) ($opt['canonical'] ?? ($pgNo > 1 ? $reqPath . '?page=' . $pgNo : $reqPath));
    $absUrl    = str_starts_with($canonical, 'http') ? $canonical : $origin . $canonical;
    $ogType    = (string) ($opt['og_type'] ?? 'website');
    $ld        = [];
    $ld[] = ['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => $siteName,
        'url' => $origin . '/', 'logo' => $origin . '/assets/favicon.svg'];
    $ld[] = ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => $siteName, 'url' => $origin . '/',
        'potentialAction' => ['@type' => 'SearchAction', 'target' => $origin . '/official?kw={search_term_string}',
        'query-input' => 'required name=search_term_string']];
    if (!empty($opt['breadcrumb'])) {
        $items = [['@type' => 'ListItem', 'position' => 1, 'name' => '首页', 'item' => $origin . '/']];
        $pos = 2;
        foreach ($opt['breadcrumb'] as $nm => $pth) {
            $items[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => (string) $nm, 'item' => $origin . $pth];
        }
        $ld[] = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }
    foreach (($opt['jsonld'] ?? []) as $one) {
        $ld[] = $one;
    }
    $ldFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP;
    ?>
<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?> · <?= e($siteName) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($absUrl) ?>">
<meta property="og:type" content="<?= e($ogType) ?>">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($title) ?> · <?= e($siteName) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($absUrl) ?>">
<meta name="twitter:card" content="summary">
<?php foreach ($ld as $one): ?>
<script type="application/ld+json"><?= json_encode($one, $ldFlags) ?></script>
<?php endforeach; ?>
<link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/app.css?v=2026s">
<script>window.JF={csrf:"<?= e(csrf_token()) ?>"};</script>
</head>
<body>
<header class="hd">
  <div class="hd-in">
    <a class="brand" href="/">
      <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 12h10"/><path d="m11 6 6 6-6 6"/></svg></span>
      <span class="brand-txt"><b><?= e(cfg('site.name')) ?></b><i>软文发稿 · 三板块</i></span>
    </a>
    <nav class="nav" aria-label="主导航">
      <a class="<?= $nav === 'official' ? 'on' : '' ?>" href="/official">官媒软文</a>
      <a class="<?= $nav === 'kol' ? 'on' : '' ?>" href="/kol">自媒体大V</a>
      <a class="<?= $nav === 'b2b' ? 'on' : '' ?>" href="/b2b">B2B 分发</a>
      <a class="<?= $nav === 'help' ? 'on' : '' ?>" href="/help">发稿指南</a>
    </nav>
    <div class="hd-act">
      <a class="cart-btn" href="/cart" aria-label="购物车">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.6a2 2 0 0 0 2-1.6L21 8H6"/><circle cx="10" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/></svg>
        <span class="cart-n" data-cart-count><?= e((string) cart_count()) ?></span>
      </a>
      <?php if ($u): ?>
        <div class="usr">
          <a class="usr-name" href="/account"><?= e($u['name'] ?: substr($u['mobile'], -4) . '客户') ?></a>
          <div class="usr-menu">
            <a href="/articles">我的稿件</a>
            <a href="/orders">我的订单</a>
            <a href="/account">账户与余额</a>
            <?php if (is_publisher((int) $u['id'])): ?><a href="/owner">资源主工作台</a><?php endif; ?>
            <?php if ($u['role'] === 'admin'): ?><a href="/admin">管理后台</a><?php endif; ?>
            <a href="/logout">退出</a>
          </div>
        </div>
      <?php else: ?>
        <a class="btn btn-ghost btn-sm" href="/login">登录</a>
        <a class="btn btn-primary btn-sm" href="/register">免费注册</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<nav class="mnav" aria-label="移动导航">
  <a class="<?= $nav === 'official' ? 'on' : '' ?>" href="/official">官媒软文</a>
  <a class="<?= $nav === 'kol' ? 'on' : '' ?>" href="/kol">自媒体大V</a>
  <a class="<?= $nav === 'b2b' ? 'on' : '' ?>" href="/b2b">B2B 分发</a>
  <a class="<?= $nav === 'help' ? 'on' : '' ?>" href="/help">发稿指南</a>
</nav>
<?php
    $fl = take_flash();
    if ($fl):
?>
<div class="flash-wrap">
  <?php foreach ($fl as $f): ?>
    <div class="flash <?= e($f['t']) ?>"><?= e($f['m']) ?></div>
  <?php endforeach; ?>
</div>
<?php endif;
}

function layout_end(array $opt = []): void
{
    ?>
<footer class="ft">
  <div class="ft-in">
    <div class="ft-brand">
      <span class="brand-mark sm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 12h10"/><path d="m11 6 6 6-6 6"/></svg></span>
      <div>
        <b><?= e(cfg('site.name')) ?></b>
        <p>官媒软文 / 自媒体大V / B2B 全网分发</p>
      </div>
    </div>
    <div class="ft-cols">
      <div><h4>商品线</h4><a href="/official">官媒软文</a><a href="/kol">自媒体大V</a><a href="/b2b">B2B 分发</a></div>
      <div><h4>服务</h4><a href="/help">发稿指南</a><a href="/help#refund">退稿与售后</a><a href="/help#invoice">发票与账期</a></div>
      <div><h4>资源方</h4><a href="/owner">资源主入驻</a><a href="/owner/resources">上架我的资源</a><a href="/owner/income">收益与提现</a></div>
      <div><h4>联系</h4><span>客服 <?= e(cfg('site.service')) ?></span><span><?php $wxId = (string) cfg('site.service_wechat', ''); echo $wxId !== '' ? '微信 ' . e($wxId) : e(cfg('site.tel')); ?></span></div>
    </div>
  </div>
  <div class="ft-b">© <?= date('Y') ?> <?= e(cfg('site.name')) ?> · 内容与合规由发布方负责，平台提供渠道与发布服务</div>
</footer>
<div class="pickbar" data-pickbar>
  <span>已选 <b data-pick-n>0</b> 项</span>
  <button class="btn btn-accent btn-sm" type="button" data-pick-add>加入购物车</button>
  <button class="btn btn-sm pickbar-x" type="button" data-pick-clear>清空</button>
</div>
<script src="/assets/app.js?v=2026s"></script>
</body>
</html>
<?php
}

/* ---------------- 小组件 ---------------- */

function badge(string $text, string $tone = 'muted'): string
{
    return '<span class="tag tag-' . e($tone) . '">' . e($text) . '</span>';
}

function price_tag(int $cent, string $unit = '篇'): string
{
    return '<div class="price"><em>' . e(money_short($cent)) . '</em><i>/' . e($unit) . '</i></div>';
}

function stars(float $score): string
{
    $n = (int) round($score);
    return '<span class="stars" aria-label="权重 ' . e((string) $score) . '">' . str_repeat('★', max(0, min(5, $n))) . str_repeat('☆', max(0, 5 - $n)) . '</span>';
}

function empty_state(string $msg, string $cta = ''): string
{
    return '<div class="empty"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M5 4h9l5 5v11H5z"/><path d="M14 4v5h5"/><path d="M8 13h8M8 16.5h5"/></svg><p>' . e($msg) . '</p>' . $cta . '</div>';
}

function cart_count(): int
{
    if (empty($_SESSION['cart'])) {
        return 0;
    }
    return array_sum(array_map(fn($i) => 1, $_SESSION['cart']));
}
