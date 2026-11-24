<?php
declare(strict_types=1);

/** 及时发 v2 · 前端控制器 */

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => '/']);
session_start();

require __DIR__ . '/../app/boot.php';
require __DIR__ . '/../app/layout.php';
require __DIR__ . '/../app/upstream.php';
require __DIR__ . '/../app/pages_market.php';
require __DIR__ . '/../app/pages_user.php';
require __DIR__ . '/../app/pages_admin.php';
require __DIR__ . '/../app/owner.php';
require __DIR__ . '/../app/pages_owner.php';
require __DIR__ . '/../app/articles.php';
require __DIR__ . '/../app/pages_articles.php';
require __DIR__ . '/../app/actions.php';

load_settings();

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . trim(urldecode($path), '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// 静态美化：去掉 index.php
if ($path === '/index.php') {
    $path = '/';
}

try {
    switch (true) {
        /* 商品线 A */
        case $path === '/':
            page_home();
            break;

        case $path === '/official':
            page_official();
            break;

        case preg_match('#^/official/(\d+)$#', $path, $m) === 1:
            page_detail('website', (int) $m[1]);
            break;

        /* 商品线 B */
        case $path === '/kol':
            page_kol();
            break;

        case preg_match('#^/kol/(\d+)$#', $path, $m) === 1:
            page_detail('kol', (int) $m[1]);
            break;

        /* B2B */
        case $path === '/b2b':
            page_b2b();
            break;

        case $path === '/inquiry':
            if ($method === 'POST') {
                act_inquiry();
            } else {
                page_inquiry();
            }
            break;

        /* 购物车与结算 */
        case $path === '/cart':
            page_cart();
            break;

        case $path === '/cart/add':
            act_cart_add();
            break;

        case $path === '/cart/add-batch':
            act_cart_add_batch();
            break;

        case $path === '/cart/remove':
            act_cart_remove();
            break;

        case $path === '/checkout':
            if ($method === 'POST') {
                act_checkout();
            } else {
                page_checkout();
            }
            break;

        /* 账户 */
        case $path === '/login':
            if ($method === 'POST') {
                act_login();
            } else {
                page_login();
            }
            break;

        case $path === '/register':
            if ($method === 'POST') {
                act_register();
            } else {
                page_register();
            }
            break;

        case $path === '/logout':
            act_logout();
            break;

        case $path === '/account':
            page_account();
            break;

        case $path === '/account/recharge':
            act_recharge();
            break;

        case $path === '/orders':
            page_orders();
            break;

        case preg_match('#^/orders/(\d+)$#', $path, $m) === 1:
            page_order_detail((int) $m[1]);
            break;

        case $path === '/orders/appeal':
            act_appeal();
            break;

        case $path === '/orders/cancel':
            act_cancel();
            break;

        case $path === '/orders/revise':
            act_revise();
            break;

        case $path === '/orders/refund':
            act_refund_request();
            break;

        /* 稿件中心 */
        case $path === '/articles':
            page_articles();
            break;

        case $path === '/drafts/save':
            act_draft_save();
            break;

        case $path === '/drafts/restore':
            act_draft_restore();
            break;

        case $path === '/drafts/delete':
            act_draft_delete();
            break;

        /* 资源主（供给侧） */
        case $path === '/owner':
            page_owner();
            break;

        case $path === '/owner/apply':
            act_owner_apply();
            break;

        case $path === '/owner/resources':
            page_owner_resources();
            break;

        case $path === '/owner/resources/new':
            page_owner_resource_new();
            break;

        case $path === '/owner/resources/edit':
            page_owner_resource_edit();
            break;

        case $path === '/owner/resources/save':
            act_owner_resource_save();
            break;

        case $path === '/owner/resources/toggle':
            act_owner_resource_toggle();
            break;

        case $path === '/owner/orders':
            page_owner_orders();
            break;

        case $path === '/owner/publish':
            act_owner_publish();
            break;

        case $path === '/owner/income':
            page_owner_income();
            break;

        case $path === '/owner/withdraw':
            act_owner_withdraw();
            break;

        /* 后台 */
        case $path === '/admin':
            page_admin();
            break;

        case $path === '/admin/sync':
            act_admin_sync();
            break;

        case $path === '/admin/orders':
            page_admin_orders();
            break;

        case preg_match('#^/admin/orders/(\d+)$#', $path, $m) === 1:
            page_admin_order((int) $m[1]);
            break;

        case $path === '/admin/push':
            act_admin_push();
            break;

        case $path === '/admin/poll':
            act_admin_poll();
            break;

        case $path === '/admin/orders/revise':
            act_admin_revise_apply();
            break;

        case $path === '/admin/inquiries':
            page_admin_inquiries();
            break;

        case $path === '/admin/quote':
            act_admin_quote();
            break;

        case $path === '/admin/pricing':
            page_admin_pricing();
            break;

        case $path === '/admin/pricing/save':
            act_admin_pricing_save();
            break;

        case $path === '/admin/pricing/recalc':
            act_admin_pricing_recalc();
            break;

        case $path === '/admin/qr':
            act_admin_qr_upload();
            break;

        case $path === '/admin/users':
            page_admin_users();
            break;

        case $path === '/admin/users/recharge':
            act_admin_user_recharge();
            break;

        case $path === '/admin/levels':
            page_admin_levels();
            break;

        case $path === '/admin/levels/save':
            act_admin_level_save();
            break;

        case $path === '/admin/users/level':
            act_admin_user_level();
            break;

        case $path === '/admin/publishers':
            page_admin_publishers();
            break;

        case $path === '/admin/publishers/create':
            act_admin_pub_create();
            break;

        case $path === '/admin/publishers/rate':
            act_admin_pub_rate();
            break;

        case $path === '/admin/publishers/status':
            act_admin_pub_status();
            break;

        case $path === '/admin/publishers/review':
            act_admin_pub_review();
            break;

        case $path === '/admin/publishers/wd':
            act_admin_pub_wd();
            break;

        /* 内容页 */
        case $path === '/help':
            page_help();
            break;

        case $path === '/robots.txt':
            header('Content-Type: text/plain; charset=utf-8');
            echo "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /account\nDisallow: /orders\nSitemap: https://" . ($_SERVER['HTTP_HOST'] ?? 'geo.jishifa.com') . "/sitemap.xml\n";
            break;

        case $path === '/sitemap.xml':
            header('Content-Type: application/xml; charset=utf-8');
            $host = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'geo.jishifa.com');
            $per = 5000;
            $nW = max(1, (int) ceil((int) db()->query('SELECT COUNT(*) FROM jf_website WHERE accept=1')->fetchColumn() / $per));
            $nK = max(1, (int) ceil((int) db()->query('SELECT COUNT(*) FROM jf_kol WHERE accept=1')->fetchColumn() / $per));
            echo '<?xml version="1.0" encoding="UTF-8"?><sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            echo '<sitemap><loc>' . $host . '/sitemap-main.xml</loc></sitemap>';
            for ($i = 1; $i <= $nW; $i++) {
                echo '<sitemap><loc>' . $host . '/sitemap-official-' . $i . '.xml</loc></sitemap>';
            }
            for ($i = 1; $i <= $nK; $i++) {
                echo '<sitemap><loc>' . $host . '/sitemap-kol-' . $i . '.xml</loc></sitemap>';
            }
            echo '</sitemapindex>';
            break;

        case $path === '/sitemap-main.xml':
            header('Content-Type: application/xml; charset=utf-8');
            $host = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'geo.jishifa.com');
            echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            foreach (['/', '/official', '/kol', '/b2b', '/help'] as $p) {
                echo '<url><loc>' . $host . $p . '</loc></url>';
            }
            echo '</urlset>';
            break;

        case preg_match('#^/sitemap-(official|kol)-(\d+)\.xml$#', $path, $sm) === 1:
            header('Content-Type: application/xml; charset=utf-8');
            $kind   = $sm[1] === 'kol' ? 'kol' : 'website';
            $tbl    = $kind === 'kol' ? 'jf_kol' : 'jf_website';
            $prefix = $kind === 'kol' ? '/kol/' : '/official/';
            $per    = 5000;
            $off    = (max(1, (int) $sm[2]) - 1) * $per;
            $total  = (int) db()->query('SELECT COUNT(*) FROM ' . $tbl . ' WHERE accept=1')->fetchColumn();
            if ($off >= $total) {
                http_response_code(404);
                exit;
            }
            $st = db()->prepare('SELECT id FROM ' . $tbl . ' WHERE accept=1 ORDER BY id LIMIT ' . $per . ' OFFSET ' . $off);
            $st->execute();
            $host = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'geo.jishifa.com');
            echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            foreach ($st as $r) {
                echo '<url><loc>' . $host . $prefix . (int) $r['id'] . '</loc></url>';
            }
            echo '</urlset>';
            break;

        default:
            http_response_code(404);
            layout_start(['title' => '页面不存在']);
            echo '<div class="wrap" style="padding-top:40px">' . empty_state('没有找到这个页面', '<a class="btn btn-primary" href="/">回首页</a>') . '</div>';
            layout_end();
    }
} catch (Throwable $t) {
    http_response_code(500);
    error_log('[JF] ' . $t->getMessage() . ' @ ' . $t->getFile() . ':' . $t->getLine());
    if (($_SERVER['HTTP_X_DEBUG'] ?? '') === '1') {
        echo '<pre>' . htmlspecialchars($t->getMessage() . "\n" . $t->getTraceAsString()) . '</pre>';
    } else {
        echo '服务暂时不可用，请稍后再试';
    }
}
