<?php
declare(strict_types=1);

/** 及时发 v2 · 启动与基础函数 */

function cfg(?string $path = null, $default = null)
{
    static $c = null;
    if ($c === null) {
        $c = require __DIR__ . '/config.php';
    }
    $val = $default;
    if ($path === null) {
        $val = $c;
    } else {
        $cur = $c;
        $found = true;
        foreach (explode('.', $path) as $seg) {
            if (!is_array($cur) || !array_key_exists($seg, $cur)) {
                $found = false;
                break;
            }
            $cur = $cur[$seg];
        }
        if ($found) {
            $val = $cur;
        }
    }
    // 后台写入 jf_settings 的配置优先于 config.php（config 仍是默认值兜底）
    $ov = $GLOBALS['JF_OVERRIDES'] ?? [];
    if ($path !== null && array_key_exists($path, $ov)) {
        return $ov[$path];
    }
    return $val;
}

/** 读取后台设置，覆盖 cfg 的点路径（表不存在时静默使用默认值） */
function load_settings(): void
{
    $GLOBALS['JF_OVERRIDES'] = [];
    try {
        foreach (db()->query('SELECT k,v FROM jf_settings') as $r) {
            $decoded = json_decode((string) $r['v'], true);
            $GLOBALS['JF_OVERRIDES'][(string) $r['k']] = $decoded === null ? (string) $r['v'] : $decoded;
        }
    } catch (Throwable $e) {
        // 首次部署时表可能还不存在，按 config.php 默认值运行
    }
}

function save_setting(string $k, $v, int $adminId = 0): void
{
    db()->prepare('INSERT INTO jf_settings (k,v,updated_at,updated_by) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE v=VALUES(v),updated_at=VALUES(updated_at),updated_by=VALUES(updated_by)')
        ->execute([$k, json_encode($v, JSON_UNESCAPED_UNICODE), now(), $adminId]);
    $decoded = json_decode((string) json_encode($v, JSON_UNESCAPED_UNICODE), true);
    $GLOBALS['JF_OVERRIDES'][$k] = is_array($v) ? $v : (string) $v;
}

function admin_log(int $adminId, string $action, string $detail = ''): void
{
    try {
        db()->prepare('INSERT INTO jf_admin_logs (admin_id,action,detail,created_at) VALUES (?,?,?,?)')
            ->execute([$adminId, $action, mb_substr($detail, 0, 1000), now()]);
    } catch (Throwable $e) {
    }
}

/** 按当前倍率重算存量售价；返回各板块更新条数 */
function recalc_prices(): array
{
    $mk = (array) cfg('upstream.markup');
    $min = (int) cfg('upstream.min_margin', 500);
    $pdo = db();
    $out = [];
    foreach (['website' => 'jf_website', 'kol' => 'jf_kol'] as $kind => $tbl) {
        $m = (float) ($mk[$kind] ?? 1.4);
        $total = 0;
        $sql = "UPDATE $tbl SET price_cent=GREATEST(ROUND(cost_cent*?), cost_cent+?) WHERE accept=1 AND publisher_id=0 AND price_cent <> GREATEST(ROUND(cost_cent*?), cost_cent+?) LIMIT 5000";
        $st = $pdo->prepare($sql);
        for ($i = 0; $i < 40; $i++) {
            $st->execute([$m, $min, $m, $min]);
            $aff = $st->rowCount();
            $total += $aff;
            if ($aff < 5000) {
                break;
            }
        }
        $out[$kind] = $total;
    }
    $mb = (float) ($mk['b2b'] ?? 1.5);
    $out['b2b'] = (int) $pdo->exec("UPDATE jf_b2b_products SET price_cent=GREATEST(ROUND(cost_cent*$mb), cost_cent+$min) WHERE price_cent <> GREATEST(ROUND(cost_cent*$mb), cost_cent+$min)");
    return $out;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $d = cfg('db');
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $d['host'], $d['port'], $d['name']);
        $pdo = new PDO($dsn, $d['user'], $d['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function get(string $k, $d = '')
{
    return $_GET[$k] ?? $d;
}

function post(string $k, $d = '')
{
    return $_POST[$k] ?? $d;
}

function int_v($v): int
{
    return (int) preg_replace('/[^0-9\-]/', '', (string) $v);
}

function money(int $cent): string
{
    return '¥' . number_format($cent / 100, 2, '.', ',');
}

function money_short(int $cent): string
{
    // 价格统一两位小数 + 千分位，避免同一页出现 ¥7 与 ¥7.00 两种写法
    return money($cent);
}

function redirect(string $to): void
{
    header('Location: ' . $to, true, 302);
    exit;
}

function flash(string $msg, string $type = 'ok'): void
{
    $_SESSION['flash'][] = ['m' => $msg, 't' => $type];
}

function take_flash(): array
{
    $f = $_SESSION['flash'] ?? [];
    $_SESSION['flash'] = [];
    return $f;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $t = (string) post('csrf');
    if ($t === '' || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $t)) {
        http_response_code(419);
        exit('请求已过期，请返回重试');
    }
}

function current_user(): ?array
{
    if (empty($_SESSION['uid'])) {
        return null;
    }
    static $u = null;
    if ($u === null) {
        $st = db()->prepare('SELECT * FROM jf_users WHERE id=? AND status=1 LIMIT 1');
        $st->execute([(int) $_SESSION['uid']]);
        $u = $st->fetch() ?: null;
        if (!$u) {
            unset($_SESSION['uid']);
        }
    }
    return $u ?: null;
}

function require_login(string $back = ''): array
{
    $u = current_user();
    if (!$u) {
        $back = $back !== '' ? $back : ($_SERVER['REQUEST_URI'] ?? '/');
        redirect('/login?next=' . urlencode($back));
    }
    return $u;
}

function require_admin(): array
{
    $u = require_login();
    if (($u['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('无权限访问');
    }
    return $u;
}

function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function j(?string $json): array
{
    $a = json_decode((string) $json, true);
    return is_array($a) ? $a : [];
}

function u(string $path = ''): string
{
    return '/' . ltrim($path, '/');
}

function order_no(string $prefix = 'JSF'): string
{
    return $prefix . date('YmdHi') . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
}

/** 按倍率算零售价（分），保证最低毛利 */
function retail_price(int $costCent, string $kind): int
{
    $markup = (float) (cfg('upstream.markup')[$kind] ?? 1.4);
    $min = (int) cfg('upstream.min_margin', 500);
    $retail = (int) round($costCent * $markup);
    if ($retail < $costCent + $min) {
        $retail = $costCent + $min;
    }
    return $retail;
}

function paginate(int $total, int $page, int $per, string $baseUrl): array
{
    $pages = max(1, (int) ceil($total / max(1, $per)));
    $page = max(1, min($page, $pages));
    $links = [];
    for ($i = 1; $i <= $pages; $i++) {
        if ($pages > 9 && $i > 2 && $i < $pages - 1 && abs($i - $page) > 1) {
            if (end($links) !== ['gap' => true]) {
                $links[] = ['gap' => true];
            }
            continue;
        }
        $links[] = ['n' => $i, 'url' => $baseUrl . (str_contains($baseUrl, '?') ? '&' : '?') . 'page=' . $i];
    }
    return ['page' => $page, 'pages' => $pages, 'links' => $links, 'offset' => ($page - 1) * $per];
}

/* ================= 会员等级 ================= */

/** 当前用户等级（未登录按默认等级处理） */
function user_level(?array $u = null): array
{
    static $levels = null;
    if ($levels === null) {
        $levels = [];
        try {
            foreach (db()->query('SELECT * FROM jf_user_levels WHERE status=1 ORDER BY sort ASC, id ASC') as $r) {
                $levels[(int) $r['id']] = $r;
            }
        } catch (Throwable $e) {
            $levels = [];
        }
    }
    if ($levels === []) {
        return ['id' => 0, 'code' => 'V1', 'name' => '普通会员', 'discount_permille' => 1000, 'credit_cent' => 0, 'min_spent_cent' => 0];
    }
    $u = $u ?: current_user();
    $lid = (int) ($u['level_id'] ?? 0);
    if (isset($levels[$lid])) {
        return $levels[$lid];
    }
    return reset($levels);
}

function all_user_levels(bool $onlyActive = false): array
{
    try {
        $sql = 'SELECT * FROM jf_user_levels' . ($onlyActive ? ' WHERE status=1' : '') . ' ORDER BY sort ASC, id ASC';
        return db()->query($sql)->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

/** 折扣千分数：1000=原价，900=9 折 */
function user_discount(?array $u = null): int
{
    $d = (int) (user_level($u)['discount_permille'] ?? 1000);
    return $d > 0 ? min(1000, $d) : 1000;
}

/** 按会员折扣算应付（分） */
function level_price(int $cent, ?array $u = null): int
{
    $d = user_discount($u);
    if ($d >= 1000 || $cent <= 0) {
        return $cent;
    }
    return (int) max(1, round($cent * $d / 1000));
}

function discount_label(int $permille): string
{
    if ($permille >= 1000) {
        return '原价';
    }
    $v = rtrim(rtrim(number_format($permille / 10, 1), '0'), '.');
    return $v . ' 折';
}

/** 累计消费（不含取消与退款） */
function user_spent(int $uid): int
{
    $st = db()->prepare('SELECT COALESCE(SUM(amount_cent),0) FROM jf_orders WHERE user_id=? AND status NOT IN ("cancelled","refunded")');
    $st->execute([$uid]);
    return (int) $st->fetchColumn();
}

/** 当前等级的下一档（按等级排序，而不是按消费额反推） */
function next_level_for(array $cur): ?array
{
    $curSort = (int) ($cur['sort'] ?? 0);
    foreach (all_user_levels(true) as $lv) {
        if ((int) $lv['sort'] > $curSort) {
            return $lv;
        }
    }
    return null;
}

/** 结算后按累计消费自动升级；只升不降 */
function auto_upgrade_level(int $uid): ?array
{
    $spent = user_spent($uid);
    $target = null;
    foreach (all_user_levels(true) as $lv) {
        if ((int) $lv['min_spent_cent'] <= $spent) {
            $target = $lv;
        }
    }
    if (!$target) {
        return null;
    }
    $st = db()->prepare('SELECT level_id FROM jf_users WHERE id=?');
    $st->execute([$uid]);
    $curId = (int) $st->fetchColumn();
    if ($curId === (int) $target['id']) {
        return null;
    }
    $cur = db()->prepare('SELECT min_spent_cent FROM jf_user_levels WHERE id=?');
    $cur->execute([$curId]);
    $curMin = (int) $cur->fetchColumn();
    if ($curMin >= (int) $target['min_spent_cent']) {
        return null;
    }
    db()->prepare('UPDATE jf_users SET level_id=? WHERE id=?')->execute([(int) $target['id'], $uid]);
    return $target;
}
