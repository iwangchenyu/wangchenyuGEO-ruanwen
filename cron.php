<?php
declare(strict_types=1);

/**
 * 定时任务：同步资源 + 推送重试 + 状态回写
 * 建议 crontab（宝塔面板里加计划任务）：
 *   每天 04:00   php cron.php sync
 *   每 10 分钟    php cron.php poll
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('cli only');
}

require __DIR__ . '/app/boot.php';
require __DIR__ . '/app/upstream.php';

load_settings();

$job = $argv[1] ?? 'all';
$log = function (string $m): void {
    echo '[' . date('H:i:s') . '] ' . $m . PHP_EOL;
};

if (in_array($job, ['sync', 'all'], true)) {
    $log('同步字典…');
    $d = sync_dicts();
    $log("字典 {$d} 条");
    foreach (['website', 'kol'] as $k) {
        $log("同步 {$k}…");
        $r = sync_media($k);
        $log(sprintf('%s：%d 条 / %d 页%s', $k, $r['items'], $r['pages'], $r['ok'] ? '' : '（失败：' . $r['msg'] . '）'));
    }
}

if (in_array($job, ['poll', 'all'], true)) {
    // 1) 重推失败条目（最多 20 条）
    $st = db()->query('SELECT DISTINCT order_id FROM jf_order_items WHERE status="pending_push" ORDER BY order_id DESC LIMIT 20');
    $orders = $st->fetchAll(PDO::FETCH_COLUMN);
    $log('待重推订单 ' . count($orders) . ' 个');
    foreach ($orders as $oid) {
        $u = null;
        $items = db()->prepare('SELECT * FROM jf_order_items WHERE order_id=? AND status="pending_push"');
        $items->execute([(int) $oid]);
        foreach ($items as $it) {
            [$ok, $msg, $nid] = up_send($it['kind'], ['upstream_id' => $it['upstream_id']], [
                'title' => $it['title'], 'content' => $it['content'],
                'author' => $it['author'], 'phone' => $it['phone'],
                'remark' => $it['remark'], 'third_id' => 'cron-' . $it['order_id'],
            ]);
            if ($ok && $nid !== '') {
                db()->prepare('UPDATE jf_order_items SET upstream_nid=?,status="scheduled",updated_at=? WHERE id=?')
                    ->execute([$nid, now(), (int) $it['id']]);
                $log("重推成功 #{$it['id']} → {$nid}");
            } else {
                db()->prepare('UPDATE jf_order_items SET message=?,updated_at=? WHERE id=?')
                    ->execute([mb_substr($msg, 0, 200), now(), (int) $it['id']]);
                $log("重推失败 #{$it['id']}：{$msg}");
            }
        }
    }

    // 2) 状态回写：按板块批量查
    $open = db()->prepare('SELECT i.*,o.status ostatus FROM jf_order_items i JOIN jf_orders o ON o.id=i.order_id
        WHERE i.upstream_nid<>"" AND i.status IN ("scheduled","processing","after_sale") LIMIT 200');
    $open->execute();
    $items = $open->fetchAll();
    $log('需回写条目 ' . count($items));
    foreach ($items as $it) {
        $data = up_info($it['kind'], [(string) $it['upstream_nid']]);
        if (!isset($data[0]) && isset($data['order_nid'])) {
            $data = [$data];
        }
        foreach ($data as $d) {
            $nid = (string) ($d['order_nid'] ?? '');
            if ($nid !== (string) $it['upstream_nid']) {
                continue;
            }
            $status = map_status($it['kind'], (int) ($d['status'] ?? 0));
            $url = (string) ($d['order_url'] ?? '');
            $msg = (string) ($d['refund_info'] ?: ($d['rejection_info'] ?: ($d['message'] ?? '')));
            db()->prepare('UPDATE jf_order_items SET status=?,order_url=?,message=?,updated_at=? WHERE id=?')
                ->execute([$status, $url, mb_substr($msg, 0, 200), now(), (int) $it['id']]);
            $log("#{$it['id']} → {$status}");
        }
    }

    // 3) 整单状态聚合
    $rows = db()->query('SELECT order_id FROM jf_orders WHERE status IN ("processing","paid") LIMIT 100')->fetchAll();
    foreach ($rows as $r) {
        $s = db()->prepare('SELECT status,COUNT(*) c FROM jf_order_items WHERE order_id=? GROUP BY status');
        $s->execute([(int) $r['order_id']]);
        $all = $s->fetchAll();
        $total = array_sum(array_column($all, 'c'));
        $published = 0;
        $bad = 0;
        foreach ($all as $row) {
            if ($row['status'] === 'published') {
                $published += (int) $row['c'];
            }
            if (in_array($row['status'], ['rejected', 'cancelled'], true)) {
                $bad += (int) $row['c'];
            }
        }
        $status = $published === $total ? 'published' : ($published + $bad === $total ? 'partial' : 'processing');
        db()->prepare('UPDATE jf_orders SET status=?,updated_at=? WHERE id=?')->execute([$status, now(), (int) $r['order_id']]);
    }
    $log('聚合完成');
}

$log('任务结束');
