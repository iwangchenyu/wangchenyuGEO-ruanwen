-- 资源主（供给侧）并入 v2：档案 / 上架申请 / 收益流水 / 提现单
-- 2026-11-24

CREATE TABLE IF NOT EXISTS jf_publishers (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL,
  name varchar(80) NOT NULL DEFAULT '',
  settle_rate_permille int(11) NOT NULL DEFAULT 800 COMMENT '结算比例千分数，800=资源主拿成交价 80%',
  status tinyint(4) NOT NULL DEFAULT 1,
  remark varchar(200) NOT NULL DEFAULT '',
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jf_pub_resources (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  publisher_id bigint(20) unsigned NOT NULL,
  media_type enum('official','selfmedia') NOT NULL DEFAULT 'official',
  name varchar(120) NOT NULL,
  platform varchar(40) NOT NULL DEFAULT '',
  domain varchar(120) NOT NULL DEFAULT '',
  region varchar(60) NOT NULL DEFAULT '',
  price_cent bigint(20) NOT NULL DEFAULT 0 COMMENT '官媒：平台零售价（元转分）',
  price_direct_cent bigint(20) NOT NULL DEFAULT 0 COMMENT '自媒体直发零售价',
  price_repost_cent bigint(20) NOT NULL DEFAULT 0 COMMENT '自媒体转发零售价',
  daily_quota int(11) NOT NULL DEFAULT 2,
  turnaround_hours int(11) NOT NULL DEFAULT 24,
  include_web tinyint(4) NOT NULL DEFAULT 1,
  remark varchar(300) NOT NULL DEFAULT '',
  status enum('pending','online','offline','rejected') NOT NULL DEFAULT 'pending',
  reject_reason varchar(300) NOT NULL DEFAULT '',
  media_id bigint(20) unsigned NOT NULL DEFAULT 0 COMMENT '审核通过后写入的 jf_website / jf_kol 主键',
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at datetime DEFAULT NULL,
  PRIMARY KEY (id),
  KEY k_pub (publisher_id),
  KEY k_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jf_income_records (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  publisher_id bigint(20) unsigned NOT NULL,
  order_id bigint(20) unsigned NOT NULL DEFAULT 0,
  item_id bigint(20) unsigned NOT NULL,
  gross_cent bigint(20) NOT NULL DEFAULT 0 COMMENT '条目成交价',
  rate_permille int(11) NOT NULL DEFAULT 800,
  fee_cent bigint(20) NOT NULL DEFAULT 0 COMMENT '平台服务费',
  net_cent bigint(20) NOT NULL DEFAULT 0 COMMENT '资源主应得',
  status enum('pending','available','settled') NOT NULL DEFAULT 'available',
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_item (item_id),
  KEY k_pub (publisher_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jf_withdrawals (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  publisher_id bigint(20) unsigned NOT NULL,
  amount_cent bigint(20) NOT NULL DEFAULT 0,
  fee_cent bigint(20) NOT NULL DEFAULT 0,
  net_cent bigint(20) NOT NULL DEFAULT 0,
  status enum('applying','approved','paid','rejected') NOT NULL DEFAULT 'applying',
  remark varchar(200) NOT NULL DEFAULT '',
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at datetime DEFAULT NULL,
  PRIMARY KEY (id),
  KEY k_pub (publisher_id),
  KEY k_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 媒体表加归属列（MySQL 5.7 无 IF NOT EXISTS，迁移脚本已做存在性判断后再执行）
ALTER TABLE jf_website ADD COLUMN publisher_id bigint(20) unsigned NOT NULL DEFAULT 0, ADD KEY k_pub (publisher_id);
ALTER TABLE jf_kol ADD COLUMN publisher_id bigint(20) unsigned NOT NULL DEFAULT 0, ADD KEY k_pub (publisher_id);
ALTER TABLE jf_order_items ADD COLUMN published_at datetime DEFAULT NULL;