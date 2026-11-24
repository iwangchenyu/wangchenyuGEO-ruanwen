<?php
declare(strict_types=1);

/**
 * 小青蛙开放平台适配层（仅三板块：网站媒体 / 自媒体 / B2B）
 *
 * 接口对照（2026-11 实测）：
 *  网站媒体  POST /api/media/media_list · /api/media/send · /api/media/order_info
 *            /api/media/rejection · /api/media/cancel_order
 *  自媒体    POST /api/zi_media_api/media_list · /send · /order_info · /rejection · /cancel_order
 *  B2B       POST /api/b2b_v2/send_article · /api/b2b_v2/order_info
 *  字典      POST /api/zi_media_api/get_field (media_type=website|wemedia)
 *
 * 所有出站调用写 jf_upstream_calls，失败不阻断本地下单，由 cron 重试。
 */

function up_cfg(): array
{
    return cfg('upstream');
}

function up_endpoints(): array
{
    return [
        'website' => [
            'list'   => '/api/media/media_list',
            'send'   => '/api/media/send',
            'info'   => '/api/media/order_info',
            'reject' => '/api/media/rejection',
            'cancel' => '/api/media/cancel_order',
        ],
        'kol' => [
            'list'   => '/api/zi_media_api/media_list',
            'send'   => '/api/zi_media_api/send',
            'info'   => '/api/zi_media_api/order_info',
            'reject' => '/api/zi_media_api/rejection',
            'cancel' => '/api/zi_media_api/cancel_order',
        ],
        'b2b' => [
            'send' => '/api/b2b_v2/send_article',
            'info' => '/api/b2b_v2/order_info',
        ],
    ];
}

/** POST multipart，返回 [ok(bool), code, msg, data, ms] */
function up_post(string $path, array $fields): array
{
    $c = up_cfg();
    $fields['api_key'] = $c['key'];
    $t0 = (int) (microtime(true) * 1000);
    $ch = curl_init($c['base'] . $path);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $fields,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => (int) $c['timeout'],
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_HTTPHEADER     => ['Expect:'],
    ]);
    $raw = curl_exec($ch);
    $err = curl_error($ch);
    $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $ms = (int) (microtime(true) * 1000) - $t0;
    $j = is_string($raw) ? json_decode($raw, true) : null;
    $code = is_array($j) ? (int) ($j['code'] ?? 0) : 0;
    $msg = is_array($j) ? (string) ($j['msg'] ?? '') : ($err !== '' ? $err : '上游响应解析失败');
    $data = is_array($j) ? ($j['data'] ?? null) : null;

    $logReq = $fields;
    $logReq['api_key'] = 'sk_***';
    if (isset($logReq['content'])) {
        $logReq['content'] = mb_substr((string) $logReq['content'], 0, 200) . '…';
    }
    try {
        db()->prepare('INSERT INTO jf_upstream_calls (endpoint,http_code,req,resp,ok,ms,ts) VALUES (?,?,?,?,?,?,?)')
            ->execute([
                $path, $http,
                json_encode($logReq, JSON_UNESCAPED_UNICODE),
                mb_substr((string) $raw, 0, 8000),
                $code === 1 ? 1 : 0,
                $ms, now(),
            ]);
    } catch (Throwable $t) {
        // 留痕失败不影响主流程
    }

    return [$code === 1, $code, $msg, $data, $ms];
}

/* ---------------- 字典 ---------------- */

function up_fields(string $mediaType): array
{
    [$ok, , , $data] = up_post('/api/zi_media_api/get_field', ['media_type' => $mediaType]);
    return $ok && is_array($data) ? $data : [];
}

function sync_dicts(): int
{
    $n = 0;
    foreach (['website' => 'website', 'wemedia' => 'kol'] as $mt => $kind) {
        $rows = up_fields($mt);
        $st = db()->prepare('INSERT INTO jf_dicts (kind,field_type,field_id,title,sort) VALUES (?,?,?,?,?)
                             ON DUPLICATE KEY UPDATE title=VALUES(title), sort=VALUES(sort)');
        foreach ($rows as $r) {
            $st->execute([$kind, $r['field_type'], (string) $r['field_id'], (string) $r['field_title'], (int) ($r['rsort'] ?? 0)]);
            $n++;
        }
    }
    return $n;
}

/* ---------------- 同步 ---------------- */

function sync_media(string $kind): array
{
    $eps = up_endpoints();
    $c = up_cfg();
    $stat = ['kind' => $kind, 'pages' => 0, 'items' => 0, 'ok' => 1, 'msg' => ''];
    $page = 1;
    $seen = [];
    while ($page <= (int) $c['max_pages']) {
        [$ok, , $msg, $data] = up_post($eps[$kind]['list'], ['page' => (string) $page, 'page_size' => (string) $c['page_size']]);
        if (!$ok || !is_array($data) || $data === []) {
            if (!$ok) {
                $stat['ok'] = 0;
                $stat['msg'] = $msg;
            }
            break;
        }
        $dup = 0;
        foreach ($data as $r) {
            $rid = (string) ($r['resource_id'] ?? '');
            if ($rid === '') {
                continue;
            }
            $seen[$rid] = 1;
            $cost = (int) round(((float) ($r['price'] ?? 0)) * 100);
            $price = retail_price($cost, $kind);
            $common = [
                'upstream_id' => $rid,
                'name'        => trim((string) ($r['title'] ?? '')),
                'cost_cent'   => $cost,
                'price_cent'  => $price,
                'publish_rate'=> $r['publish_rate'] !== null && $r['publish_rate'] !== '' ? (int) $r['publish_rate'] : null,
                'avg_seconds' => (int) ($r['publish_time'] ?? 0),
                'case_link'   => (string) ($r['case_link'] ?? ''),
                'remark'      => (string) ($r['remarks'] ?? ''),
                'f1' => (string) ($r['field_1'] ?? ''), 'f2' => (string) ($r['field_2'] ?? ''),
                'f3' => (string) ($r['field_3'] ?? ''), 'f4' => (string) ($r['field_4'] ?? ''),
                'f5' => (string) ($r['field_5'] ?? ''), 'f6' => (string) ($r['field_6'] ?? ''),
                'f7' => (string) ($r['field_7'] ?? ''), 'f8' => (string) ($r['field_8'] ?? ''),
                'f9' => (string) ($r['field_9'] ?? ''),
                'accept'      => (int) ($r['status'] ?? 0) === 1 ? 1 : 0,
                'synced_at'   => now(),
            ];
            $cols = ['upstream_id', 'name', 'cost_cent', 'price_cent', 'publish_rate', 'avg_seconds', 'case_link', 'remark',
                'f1', 'f2', 'f3', 'f4', 'f5', 'f6', 'f7', 'f8', 'f9', 'accept'];
            $vals = [
                $common['upstream_id'], $common['name'], $common['cost_cent'], $common['price_cent'],
                $common['publish_rate'], $common['avg_seconds'], $common['case_link'], $common['remark'],
                $common['f1'], $common['f2'], $common['f3'], $common['f4'], $common['f5'],
                $common['f6'], $common['f7'], $common['f8'], $common['f9'], $common['accept'],
            ];
            $table = 'jf_website';
            if ($kind === 'website') {
                $cols[] = 'pc_weight';
                $vals[] = (string) ($r['pc_weigh'] ?? '');
                $cols[] = 'wap_weight';
                $vals[] = (string) ($r['wap_weigh'] ?? '');
            } else {
                $cols[] = 'platform';
                $vals[] = $common['f1'];
                $table = 'jf_kol';
            }
            $cols[] = 'synced_at';
            $vals[] = now();

            $ph = implode(',', array_fill(0, count($cols), '?'));
            $updates = [];
            foreach ($cols as $col) {
                if ($col !== 'upstream_id') {
                    $updates[] = $col . '=VALUES(' . $col . ')';
                }
            }
            $sql = "INSERT INTO {$table} (" . implode(',', $cols) . ') VALUES (' . $ph . ') ON DUPLICATE KEY UPDATE ' . implode(',', $updates);
            db()->prepare($sql)->execute($vals);
            $stat['items']++;
            if (isset($seen[$rid]) && $dup > 0) {
                // no-op
            }
        }
        if (count($data) < (int) $c['page_size']) {
            $stat['pages'] = $page;
            break;
        }
        $page++;
        $stat['pages'] = $page - 1;
    }
    if ($stat['pages'] === 0) {
        $stat['pages'] = $page;
    }
    db()->prepare('INSERT INTO jf_sync_log (kind,pages,items,ok,msg,ts) VALUES (?,?,?,?,?,?)')
        ->execute([$kind, $stat['pages'], $stat['items'], $stat['ok'], $stat['msg'], now()]);
    return $stat;
}

/* ---------------- 投稿 / 查询 / 售后 ---------------- */

function up_send(string $kind, array $item, array $article): array
{
    $eps = up_endpoints();
    if ($kind === 'b2b') {
        [$ok, $code, $msg, $data] = up_post($eps['b2b']['send'], [
            'type'      => (string) $item['upstream_id'],
            'title'     => (string) $article['title'],
            'content'   => (string) $article['content'],
            'author'    => (string) ($article['author'] ?? ''),
            'phone'     => (string) ($article['phone'] ?? ''),
            'from'      => (string) ($article['from'] ?? ''),
            'image_url' => (string) ($article['image_url'] ?? ''),
            'area'      => (string) ($article['area'] ?? '0'),
        ]);
    } else {
        [$ok, $code, $msg, $data] = up_post($eps[$kind]['send'], [
            'resource_id' => (string) $item['upstream_id'],
            'title'       => (string) $article['title'],
            'content'     => (string) $article['content'],
            'remark'      => (string) ($article['remark'] ?? ''),
            'third_id'    => (string) $article['third_id'],
        ]);
    }
    $nid = is_array($data) ? (string) ($data['order_nid'] ?? '') : '';
    return [$ok, $msg, $nid];
}

function up_info(string $kind, array $nids): array
{
    $eps = up_endpoints();
    if ($nids === []) {
        return [];
    }
    $fields = ['order_nids' => array_values($nids)];
    // PHP curl 数组会被编码成 order_nids[0]=…；上游两种写法都接受
    [$ok, , , $data] = up_post($eps[$kind]['info'], $fields);
    return $ok && is_array($data) ? $data : [];
}

function up_cancel(string $kind, string $nid): array
{
    $eps = up_endpoints();
    [$ok, , $msg] = up_post($eps[$kind]['cancel'], ['order_nid' => $nid]);
    return [$ok, $msg];
}

function up_reject(string $kind, string $nid, int $titleId, string $info): array
{
    $eps = up_endpoints();
    [$ok, , $msg] = up_post($eps[$kind]['reject'], ['order_nid' => $nid, 'title_id' => (string) $titleId, 'info' => $info]);
    return [$ok, $msg];
}

/** 上游状态 → 本地状态 */
function map_status(string $kind, int $st): string
{
    if ($kind === 'b2b') {
        return [0 => 'processing', 1 => 'published', 2 => 'refunded', 3 => 'after_sale', 4 => 'scheduled'][$st] ?? 'processing';
    }
    return [0 => 'scheduled', 1 => 'scheduled', 2 => 'published', 4 => 'rejected', 9 => 'after_sale'][$st] ?? 'processing';
}
