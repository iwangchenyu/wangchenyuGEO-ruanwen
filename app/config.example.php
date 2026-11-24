<?php
declare(strict_types=1);

/**
 * 及时发 v2 · 配置示例
 *
 * 使用方法：
 *   cp app/config.example.php app/config.php
 * 然后把数据库、上游密钥填成自己的值。
 * app/config.php 已在 .gitignore 中，不会进入仓库。
 */
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'jishifa',
        'user' => 'jishifa',
        'pass' => '请填写数据库密码',
    ],

    'upstream' => [
        // 上游开放平台地址（示例值，按你的通道填写）
        'base'    => 'http://127.0.0.1:8082',
        // 上游密钥，建议用环境变量注入，不要直接写在仓库文件里
        'key'     => getenv('JF_UPSTREAM_KEY') ?: '',
        'timeout' => 25,
        // 零售价 = 上游成本 × 倍率，按板块区分
        'markup'  => ['website' => 1.35, 'kol' => 1.45, 'b2b' => 1.50],
        // 最低加价（分），避免低价资源毛利过薄
        'min_margin' => 500,
        // 同步时单页条数与最大页数
        'page_size'  => 50,
        'max_pages'  => 400,
    ],

    // 官媒增值项（上游接口不支持这些参数，按本地方案计费并在投稿备注中说明）
    'addons' => [
        'image'       => 1000,   // 带图 +10 元
        'home_rate'   => 0.50,   // 首页推荐 +50%
        'rush_rate'   => 0.30,   // 加急 +30%
        'weekend_rate'=> 0.10,   // 周末发布 +10%
    ],

    'site' => [
        'name'    => '及时发',
        'domain'  => 'example.com',
        'slogan'  => '官媒软文 · 自媒体大V · B2B 全网分发',
        'tel'     => '微信客服（见账户页）',
        'service' => '8:00 - 20:00',
    ],

    // 首次初始化管理员的手机号
    'admin_mobile' => '13800000000',
];