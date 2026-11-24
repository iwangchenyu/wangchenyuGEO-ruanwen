<?php
declare(strict_types=1);

/** 表单动作：购物车 / 下单 / 登录注册 / 充值 / 询价 / 售后 */

function act_cart_add(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method Not Allowed');
    }
    $kind = post('kind') === 'kol' ? 'kol' : 'website';
    $id = int_v(post('media_id'));
    $tbl = $kind === 'kol' ? 'jf_kol' : 'jf_website';
    $st = db()->prepare("SELECT id,accept FROM $tbl WHERE id=?");
    $st->execute([$id]);
    $m = $st->fetch();
    if (!$m || !(int) $m['accept']) {
        if (str_contains((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''), 'fetch')) {
            header('Content-Type: application/json');
            echo json_encode(['ok' => false, 'msg' => '该资源暂不可售']);
            exit;
        }
        flash('该资源暂不可售', 'err');
        redirect('/');
    }
    $opts = [
        'image'    => (int) post('opt_image'),
        'home'     => (int) post('opt_home'),
        'rush'     => (int) post('opt_rush'),
        'weekend'  => (int) post('opt_weekend'),
        'kol_mode' => in_array(post('kol_mode'), ['direct', 'repost', 'original'], true) ? post('kol_mode') : 'direct',
    ];
    $key = $kind . '-' . $id . '-' . md5(json_encode($opts));
    $_SESSION['cart'][$key] = ['kind' => $kind, 'media_id' => $id, 'opts' => $opts];

    if (str_contains((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''), 'fetch')) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => true, 'count' => count($_SESSION['cart'])], JSON_UNESCAPED_UNICODE);
        exit;
    }
    redirect('/cart');
}

function act_cart_add_batch(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method Not Allowed');
    }
    csrf_check();
    $picks = $_POST['picks'] ?? [];
    if (!is_array($picks)) {
        $picks = [];
    }
    $picks = array_slice($picks, 0, 50);
    $added = 0;
    $failed = [];
    foreach ($picks as $p) {
        $parts = explode(':', (string) $p);
        if (count($parts) !== 2) {
            continue;
        }
        $kind = $parts[0] === 'kol' ? 'kol' : 'website';
        $id = (int) $parts[1];
        $tbl = $kind === 'kol' ? 'jf_kol' : 'jf_website';
        $st = db()->prepare("SELECT id,accept FROM $tbl WHERE id=?");
        $st->execute([$id]);
        $m = $st->fetch();
        if (!$m || !(int) $m['accept']) {
            $failed[] = $p;
            continue;
        }
        $opts = ['image' => 0, 'home' => 0, 'rush' => 0, 'weekend' => 0, 'kol_mode' => 'direct'];
        $key = $kind . '-' . $id . '-' . md5(json_encode($opts));
        $_SESSION['cart'][$key] = ['kind' => $kind, 'media_id' => $id, 'opts' => $opts];
        $added++;
    }
    header('Content-Type: application/json');
    echo json_encode([
        'ok'     => true,
        'added'  => $added,
        'failed' => count($failed),
        'count'  => count($_SESSION['cart']),
    ], JSON_UNESCAPED_UNICODE);
}

function act_cart_remove(): void
{
    $k = (string) get('k');
    unset($_SESSION['cart'][$k]);
    redirect('/cart');
}

function act_checkout(): void
{
    $u = require_login('/checkout');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/checkout');
    }
    csrf_check();
    $items = cart_items();
    if ($items === []) {
        redirect('/cart');
    }
    $title = trim((string) post('title'));
    $content = trim((string) post('content'));
    if ($title === '' || mb_strlen($title) < 4) {
        flash('标题太短，至少 4 个字', 'err');
        redirect('/checkout');
    }
    if ($content === '' || mb_strlen($content) < 30) {
        flash('正文太短，至少 30 个字', 'err');
        redirect('/checkout');
    }
    $sum = array_sum(array_column($items, 'price'));
    if ((int) $u['balance_cent'] < $sum) {
        flash('余额不足，请先充值', 'err');
        redirect('/account#recharge');
    }

    $no = order_no();
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $pdo->prepare('INSERT INTO jf_orders (order_no,user_id,amount_cent,pay_method,status,contact_name,contact_phone,invoice_json,created_at) VALUES (?,?,?,?,?,?,?,?,?)')
            ->execute([
                $no, (int) $u['id'], $sum, 'balance', 'paid',
                (string) post('author'), (string) post('phone'),
                json_encode([
                    'type'  => (string) post('invoice_type', 'none'),
                    'title' => (string) post('invoice_title'),
                    'tax'   => (string) post('invoice_tax'),
                ], JSON_UNESCAPED_UNICODE),
                now(),
            ]);
        $orderId = (int) $pdo->lastInsertId();
        $ins = $pdo->prepare('INSERT INTO jf_order_items (order_id,kind,media_id,upstream_id,media_name,price_cent,title,content,author,phone,remark,opt_json,status,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        foreach ($items as $it) {
            $ins->execute([
                $orderId, $it['kind'], (int) $it['media']['id'], (string) $it['media']['upstream_id'],
                (string) $it['media']['name'], (int) $it['price'],
                $title, $content,
                (string) post('author'), (string) post('phone'),
                (string) post('remark'),
                json_encode($it['opts'], JSON_UNESCAPED_UNICODE),
                'pending_push', now(), now(),
            ]);
        }
        $pdo->prepare('UPDATE jf_users SET balance_cent=balance_cent-? WHERE id=?')->execute([$sum, (int) $u['id']]);
        $pdo->prepare('INSERT INTO jf_wallet_logs (user_id,type,amount_cent,note,created_at) VALUES (?,?,?,?,?)')
            ->execute([(int) $u['id'], 'pay', -$sum, '订单 ' . $no . ' 支付', now()]);
        $pdo->commit();
    } catch (Throwable $t) {
        $pdo->rollBack();
        flash('下单失败：' . $t->getMessage(), 'err');
        redirect('/cart');
    }

    $_SESSION['cart'] = [];
    push_order($orderId);
    flash('订单已提交，正在送往平台审核');
    $up = auto_upgrade_level((int) $u['id']);
    if ($up) {
        flash('累计消费达标，已升级为「' . $up['name'] . '」，后续下单享 ' . discount_label((int) $up['discount_permille']));
    }
    redirect('/orders/' . $orderId);
}

/** 把订单里待推送的条目送到上游；返回成功条数 */
function push_order(int $orderId): int
{
    $u = current_user();
    $st = db()->prepare('SELECT * FROM jf_order_items WHERE order_id=? AND status="pending_push"');
    $st->execute([$orderId]);
    $okCount = 0;
    $localQueued = 0;
    foreach ($st as $it) {
        // 资源主供的媒体走本地履约：不推上游，等资源主出稿回写
        $pubOwner = 0;
        if ($it['kind'] === 'website' || $it['kind'] === 'kol') {
            $tbl = $it['kind'] === 'website' ? 'jf_website' : 'jf_kol';
            $q = db()->prepare('SELECT publisher_id FROM ' . $tbl . ' WHERE id=? LIMIT 1');
            $q->execute([(int) $it['media_id']]);
            $pubOwner = (int) $q->fetchColumn();
        }
        if ($pubOwner > 0) {
            db()->prepare('UPDATE jf_order_items SET status="queued",message=?,updated_at=? WHERE id=?')
                ->execute(['已派给资源主，等待出稿', now(), (int) $it['id']]);
            $localQueued++;
            continue;
        }
        $article = [
            'title'     => $it['title'],
            'content'   => $it['content'],
            'author'    => $it['author'],
            'phone'     => $it['phone'],
            'remark'    => $it['remark'],
            'third_id'  => (string) ($u['id'] ?? 0) . '-' . $orderId,
        ];
        [$ok, $msg, $nid] = up_send($it['kind'], ['upstream_id' => $it['upstream_id']], $article);
        if ($ok && $nid !== '') {
            db()->prepare('UPDATE jf_order_items SET upstream_nid=?,status="scheduled",updated_at=? WHERE id=?')
                ->execute([$nid, now(), (int) $it['id']]);
            $okCount++;
        } else {
            db()->prepare('UPDATE jf_order_items SET status="pending_push",message=?,updated_at=? WHERE id=?')
                ->execute([mb_substr($msg, 0, 200), now(), (int) $it['id']]);
        }
    }
    if ($okCount > 0 || $localQueued > 0) {
        db()->prepare('UPDATE jf_orders SET status="processing",updated_at=? WHERE id=?')->execute([now(), $orderId]);
    }
    return $okCount + $localQueued;
}

function act_login(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/login');
    }
    csrf_check();
    $mobile = preg_replace('/\D/', '', (string) post('mobile'));
    $pass = (string) post('password');
    $st = db()->prepare('SELECT * FROM jf_users WHERE mobile=? AND status=1 LIMIT 1');
    $st->execute([$mobile]);
    $u = $st->fetch();
    if (!$u || !password_verify($pass, $u['pass_hash'])) {
        flash('手机号或密码不对', 'err');
        redirect('/login?next=' . urlencode((string) post('next')));
    }
    session_regenerate_id(true);
    $_SESSION['uid'] = (int) $u['id'];
    $next = (string) post('next');
    redirect($next !== '' && str_starts_with($next, '/') ? $next : '/account');
}

function act_register(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/register');
    }
    csrf_check();
    $mobile = preg_replace('/\D/', '', (string) post('mobile'));
    $pass = (string) post('password');
    $name = trim((string) post('name'));
    $company = trim((string) post('company'));
    if (strlen($mobile) !== 11) {
        flash('请输入 11 位手机号', 'err');
        redirect('/register');
    }
    if (strlen($pass) < 6) {
        flash('密码至少 6 位', 'err');
        redirect('/register');
    }
    $st = db()->prepare('SELECT id FROM jf_users WHERE mobile=?');
    $st->execute([$mobile]);
    if ($st->fetch()) {
        flash('该手机号已注册，直接登录', 'err');
        redirect('/login');
    }
    db()->prepare('INSERT INTO jf_users (mobile,pass_hash,name,company,role,balance_cent,status,created_at) VALUES (?,?,?,?,?,?,?,?)')
        ->execute([$mobile, password_hash($pass, PASSWORD_DEFAULT), $name, $company, 'user', 0, 1, now()]);
    $_SESSION['uid'] = (int) db()->lastInsertId();
    flash('注册成功，先充点余额就能下单');
    redirect('/account');
}

function act_logout(): void
{
    $_SESSION = [];
    session_destroy();
    redirect('/');
}

function act_recharge(): void
{
    $u = require_login('/account');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/account#recharge');
    }
    csrf_check();
    // 充值改为客服代充：前台不再自助到账，避免无支付通道时凭空加钱
    flash('充值请扫码加客服微信，报手机号后由客服入账', 'err');
    redirect('/account#recharge');
}

function act_inquiry(): void
{
    $u = require_login('/inquiry');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/inquiry');
    }
    csrf_check();
    $company = trim((string) post('company')) ?: (string) ($u['company'] ?? '');
    $contact = trim((string) post('contact'));
    $phone = preg_replace('/[^0-9\-]/', '', (string) post('phone'));
    $qty = int_v(post('qty'));
    $budget = int_v(post('budget')) * 100;
    $industry = trim((string) post('industry'));
    $note = trim((string) post('note'));
    if ($company === '' || $phone === '') {
        flash('公司名和联系电话必填', 'err');
        redirect('/inquiry');
    }
    db()->prepare('INSERT INTO jf_inquiries (user_id,product_id,company,contact,phone,industry,qty,budget_cent,note,status,created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
        ->execute([
            (int) $u['id'], int_v(post('product_id')), $company, $contact, $phone, $industry, max(1, $qty), $budget, $note, 'pending', now(),
        ]);
    flash('需求已提交，顾问会在 1 个工作日内联系你');
    redirect('/account#inquiries');
}

function act_appeal(): void
{
    $u = require_login('/orders');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/orders');
    }
    csrf_check();
    $itemId = int_v(post('item_id'));
    $st = db()->prepare('SELECT i.*,o.user_id FROM jf_order_items i JOIN jf_orders o ON o.id=i.order_id WHERE i.id=?');
    $st->execute([$itemId]);
    $it = $st->fetch();
    if (!$it || (int) $it['user_id'] !== (int) $u['id'] || $it['upstream_nid'] === '') {
        flash('这条投放不支持申诉', 'err');
        redirect('/orders');
    }
    if ($it['kind'] === 'b2b') {
        flash('B2B 订单请走合同售后', 'err');
        redirect('/orders/' . (int) $it['order_id']);
    }
    $titleId = int_v(post('reason', 1));
    [$ok, $msg] = up_reject($it['kind'], (string) $it['upstream_nid'], $titleId, (string) post('info'));
    if ($ok) {
        db()->prepare('UPDATE jf_order_items SET status="after_sale",updated_at=? WHERE id=?')->execute([now(), $itemId]);
        flash('申诉已提交，平台审核后会自动退款或补发');
    } else {
        flash('申诉失败：' . $msg, 'err');
    }
    redirect('/orders/' . (int) $it['order_id']);
}

function act_cancel(): void
{
    $u = require_login('/orders');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/orders');
    }
    csrf_check();
    $orderId = int_v(post('order_id'));
    $st = db()->prepare('SELECT * FROM jf_orders WHERE id=? AND user_id=?');
    $st->execute([$orderId, (int) $u['id']]);
    $o = $st->fetch();
    if (!$o) {
        flash('订单不存在', 'err');
        redirect('/orders');
    }
    $items = db()->prepare('SELECT * FROM jf_order_items WHERE order_id=?');
    $items->execute([$orderId]);
    $rows = $items->fetchAll();
    $allCancellable = true;
    foreach ($rows as $r) {
        if (in_array($r['status'], ['published', 'after_sale'], true)) {
            $allCancellable = false;
        }
        if ($r['upstream_nid'] !== '' && in_array($r['status'], ['scheduled', 'processing'], true)) {
            [$ok] = up_cancel($r['kind'], (string) $r['upstream_nid']);
            if (!$ok) {
                $allCancellable = false;
            }
        }
    }
    if (!$allCancellable) {
        flash('已有条目进入发布流程，无法整单取消，请逐条联系客服', 'err');
        redirect('/orders/' . $orderId);
    }
    $pdo = db();
    $pdo->beginTransaction();
    $pdo->prepare('UPDATE jf_orders SET status="cancelled",updated_at=? WHERE id=?')->execute([now(), $orderId]);
    $pdo->prepare('UPDATE jf_order_items SET status="cancelled",updated_at=? WHERE order_id=?')->execute([now(), $orderId]);
    $pdo->prepare('UPDATE jf_users SET balance_cent=balance_cent+? WHERE id=?')->execute([(int) $o['amount_cent'], (int) $u['id']]);
    $pdo->prepare('INSERT INTO jf_wallet_logs (user_id,type,amount_cent,note,created_at) VALUES (?,?,?,?,?)')
        ->execute([(int) $u['id'], 'refund', (int) $o['amount_cent'], '订单 ' . $o['order_no'] . ' 取消退款', now()]);
    $pdo->commit();
    flash('订单已取消，款项已退回余额');
    redirect('/orders/' . $orderId);
}

/* ================= 后台：加价与收款 ================= */

function act_admin_pricing_save(): void
{
    $me = require_admin();
    csrf_check();
    $mk = [];
    foreach (['website' => 'mk_website', 'kol' => 'mk_kol', 'b2b' => 'mk_b2b'] as $kind => $field) {
        $pct = (float) str_replace(['%', ' '], '', (string) post($field));
        if ($pct < 100 || $pct > 300) {
            flash('倍率请填 100–300 之间（百分数）', 'err');
            redirect('/admin/pricing');
        }
        $mk[$kind] = round($pct / 100, 3);
    }
    $minYuan = (float) post('min_margin');
    if ($minYuan < 0 || $minYuan > 1000) {
        flash('最低毛利请填 0–1000 元', 'err');
        redirect('/admin/pricing');
    }
    $old = (array) cfg('upstream.markup');
    $oldMin = (int) cfg('upstream.min_margin', 500);
    save_setting('upstream.markup', $mk, (int) $me['id']);
    save_setting('upstream.min_margin', (int) round($minYuan * 100), (int) $me['id']);
    if (trim((string) post('service_wechat')) !== '') {
        save_setting('site.service_wechat', trim((string) post('service_wechat')), (int) $me['id']);
    }
    admin_log((int) $me['id'], 'pricing_save', json_encode(['old' => $old, 'new' => $mk, 'old_min' => $oldMin, 'new_min' => (int) round($minYuan * 100)], JSON_UNESCAPED_UNICODE));
    flash('加价设置已保存。存量售价未变，请点「按当前设置重算全部售价」');
    redirect('/admin/pricing');
}

function act_admin_pricing_recalc(): void
{
    $me = require_admin();
    csrf_check();
    $t0 = microtime(true);
    $r = recalc_prices();
    $sec = number_format(microtime(true) - $t0, 1);
    admin_log((int) $me['id'], 'pricing_recalc', json_encode($r, JSON_UNESCAPED_UNICODE) . " {$sec}s");
    flash(sprintf('重算完成：官媒 %d 条 / 自媒体 %d 条 / B2B %d 行，耗时 %ss', $r['website'], $r['kol'], $r['b2b'], $sec));
    redirect('/admin/pricing');
}

function act_admin_qr_upload(): void
{
    $me = require_admin();
    csrf_check();
    $do = (string) post('do');
    if ($do === 'delete') {
        foreach (['png', 'jpg', 'webp'] as $ext) {
            @unlink(__DIR__ . '/../public/uploads/wechat_qr.' . $ext);
        }
        save_setting('site.wechat_qr', '', (int) $me['id']);
        admin_log((int) $me['id'], 'qr_delete', '');
        flash('二维码已删除');
        redirect('/admin/pricing');
    }
    if ($do === 'wechat') {
        $wx = trim((string) post('service_wechat'));
        if ($wx !== '' && !preg_match('/^[A-Za-z0-9_@.\-]{3,40}$/', $wx)) {
            flash('微信号格式不对：3–40 位字母、数字、下划线、@、点或横线', 'err');
            redirect('/admin/pricing');
        }
        save_setting('site.service_wechat', $wx, (int) $me['id']);
        admin_log((int) $me['id'], 'wechat_id', $wx);
        flash($wx === '' ? '客服微信号已清空' : '客服微信号已保存：' . $wx);
        redirect('/admin/pricing');
    }
    $f = $_FILES['qr'] ?? null;
    if (!$f || (int) ($f['error'] ?? 1) !== UPLOAD_ERR_OK) {
        flash('没有收到图片，或上传失败', 'err');
        redirect('/admin/pricing');
    }
    if ((int) $f['size'] > 1048576) {
        flash('图片不要超过 1MB', 'err');
        redirect('/admin/pricing');
    }
    $info = @getimagesize((string) $f['tmp_name']);
    $allow = [IMAGETYPE_PNG => 'png', IMAGETYPE_JPEG => 'jpg', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($allow[$info[2]])) {
        flash('只支持 PNG / JPG / WEBP 图片', 'err');
        redirect('/admin/pricing');
    }
    $dir = __DIR__ . '/../public/uploads';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    foreach (['png', 'jpg', 'webp'] as $ext) {
        @unlink($dir . '/wechat_qr.' . $ext);
    }
    $name = 'wechat_qr.' . $allow[$info[2]];
    if (!move_uploaded_file((string) $f['tmp_name'], $dir . '/' . $name)) {
        flash('写入失败，请检查 uploads 目录权限', 'err');
        redirect('/admin/pricing');
    }
    save_setting('site.wechat_qr', '/uploads/' . $name, (int) $me['id']);
    admin_log((int) $me['id'], 'qr_upload', $name . ' ' . (int) $f['size'] . 'B');
    flash('二维码已更新，前台充值区立即生效');
    redirect('/admin/pricing');
}

function act_admin_user_recharge(): void
{
    $me = require_admin();
    csrf_check();
    $uid = int_v(post('user_id'));
    $amount = (int) round(((float) post('amount')) * 100);
    $note = trim((string) post('note'));
    if ($uid <= 0 || $amount <= 0 || $amount > 50000000) {
        flash('金额不合法（0.01–500,000 元）', 'err');
        redirect('/admin/users');
    }
    $st = db()->prepare('SELECT id,mobile,balance_cent FROM jf_users WHERE id=?');
    $st->execute([$uid]);
    $u = $st->fetch();
    if (!$u) {
        flash('用户不存在', 'err');
        redirect('/admin/users');
    }
    db()->prepare('UPDATE jf_users SET balance_cent=balance_cent+? WHERE id=?')->execute([$amount, $uid]);
    db()->prepare('INSERT INTO jf_wallet_logs (user_id,type,amount_cent,note,created_at) VALUES (?,?,?,?,?)')
        ->execute([$uid, 'recharge', $amount, $note !== '' ? '客服代充：' . $note : '客服代充（微信）', now()]);
    admin_log((int) $me['id'], 'user_recharge', sprintf('user=%d amount=%d note=%s', $uid, $amount, $note));
    flash('已为 ' . $u['mobile'] . ' 入账 ' . money($amount));
    redirect('/admin/users');
}

/* ================= 后台：会员等级 ================= */

function act_admin_level_save(): void
{
    $me = require_admin();
    csrf_check();
    $id = int_v(post('id'));
    $code = strtoupper(trim((string) post('code')));
    $name = trim((string) post('name'));
    $permille = int_v(post('discount_permille'));
    $credit = (int) round(((float) post('credit')) * 100);
    $minSpent = (int) round(((float) post('min_spent')) * 100);
    $status = (string) post('status') === '0' ? 0 : 1;
    if ($code === '' || $name === '') {
        flash('等级编码与名称必填', 'err');
        redirect('/admin/levels');
    }
    if ($permille < 500 || $permille > 1000) {
        flash('折扣请填 500–1000（千分数，900 = 9 折）', 'err');
        redirect('/admin/levels');
    }
    if ($credit < 0 || $minSpent < 0) {
        flash('授信与门槛不能为负', 'err');
        redirect('/admin/levels');
    }
    $pdo = db();
    try {
        if ($id > 0) {
            $pdo->prepare('UPDATE jf_user_levels SET code=?,name=?,discount_permille=?,credit_cent=?,min_spent_cent=?,status=? WHERE id=?')
                ->execute([$code, $name, $permille, $credit, $minSpent, $status, $id]);
        } else {
            $sort = (int) $pdo->query('SELECT COALESCE(MAX(sort),0)+10 FROM jf_user_levels')->fetchColumn();
            $pdo->prepare('INSERT INTO jf_user_levels (code,name,discount_permille,credit_cent,min_spent_cent,note,sort,status) VALUES (?,?,?,?,?,?,?,?)')
                ->execute([$code, $name, $permille, $credit, $minSpent, '', $sort, $status]);
        }
    } catch (Throwable $t) {
        flash('保存失败：' . $t->getMessage(), 'err');
        redirect('/admin/levels');
    }
    admin_log((int) $me['id'], 'level_save', sprintf('id=%d code=%s permille=%d credit=%d min=%d status=%d', $id, $code, $permille, $credit, $minSpent, $status));
    flash('等级已保存');
    redirect('/admin/levels');
}

function act_admin_user_level(): void
{
    $me = require_admin();
    csrf_check();
    $uid = int_v(post('user_id'));
    $lid = int_v(post('level_id'));
    $st = db()->prepare('SELECT id,mobile,level_id FROM jf_users WHERE id=?');
    $st->execute([$uid]);
    $u = $st->fetch();
    if (!$u) {
        flash('用户不存在', 'err');
        redirect('/admin/users');
    }
    $lv = db()->prepare('SELECT id,name,code FROM jf_user_levels WHERE id=?');
    $lv->execute([$lid]);
    $l = $lv->fetch();
    if (!$l) {
        flash('等级不存在', 'err');
        redirect('/admin/users');
    }
    db()->prepare('UPDATE jf_users SET level_id=? WHERE id=?')->execute([$lid, $uid]);
    admin_log((int) $me['id'], 'user_level', sprintf('user=%d %d->%d', $uid, (int) $u['level_id'], $lid));
    flash('已把 ' . $u['mobile'] . ' 设为「' . $l['name'] . '」');
    redirect('/admin/users');
}
