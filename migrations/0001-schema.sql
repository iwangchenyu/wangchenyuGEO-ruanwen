
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `admin_logs`;
/*!50001 DROP VIEW IF EXISTS `admin_logs`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `admin_logs` AS SELECT 
 1 AS `id`,
 1 AS `ts`,
 1 AS `uid`,
 1 AS `action`,
 1 AS `target`,
 1 AS `detail`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `api_keys`;
/*!50001 DROP VIEW IF EXISTS `api_keys`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `api_keys` AS SELECT 
 1 AS `id`,
 1 AS `owner_type`,
 1 AS `owner_id`,
 1 AS `api_key`,
 1 AS `secret_hash`,
 1 AS `ip_whitelist`,
 1 AS `status`,
 1 AS `last_used_at`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `appeals`;
/*!50001 DROP VIEW IF EXISTS `appeals`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `appeals` AS SELECT 
 1 AS `id`,
 1 AS `item_id`,
 1 AS `user_id`,
 1 AS `reason`,
 1 AS `status`,
 1 AS `created_at`,
 1 AS `handled_at`,
 1 AS `result`,
 1 AS `title_id`,
 1 AS `order_no`,
 1 AS `upstream_sent`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `articles`;
/*!50001 DROP VIEW IF EXISTS `articles`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `articles` AS SELECT 
 1 AS `id`,
 1 AS `user_id`,
 1 AS `title`,
 1 AS `title_type`,
 1 AS `content`,
 1 AS `content_format`,
 1 AS `source_url`,
 1 AS `remark`,
 1 AS `tags`,
 1 AS `images`,
 1 AS `brand_words`,
 1 AS `status`,
 1 AS `audit_remark`,
 1 AS `created_at`,
 1 AS `updated_at`,
 1 AS `publish_mode`,
 1 AS `scheduled_at`,
 1 AS `titles`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `audit_logs`;
/*!50001 DROP VIEW IF EXISTS `audit_logs`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `audit_logs` AS SELECT 
 1 AS `id`,
 1 AS `actor_id`,
 1 AS `action`,
 1 AS `target_type`,
 1 AS `target_id`,
 1 AS `before`,
 1 AS `after`,
 1 AS `ip`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `b2b_sites`;
/*!50001 DROP VIEW IF EXISTS `b2b_sites`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `b2b_sites` AS SELECT 
 1 AS `type_id`,
 1 AS `name`,
 1 AS `price_cents`,
 1 AS `note`,
 1 AS `need_contact`,
 1 AS `need_area`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `blacklists`;
/*!50001 DROP VIEW IF EXISTS `blacklists`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `blacklists` AS SELECT 
 1 AS `id`,
 1 AS `user_id`,
 1 AS `media_type`,
 1 AS `media_id`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `cart_items`;
/*!50001 DROP VIEW IF EXISTS `cart_items`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `cart_items` AS SELECT 
 1 AS `id`,
 1 AS `user_id`,
 1 AS `media_type`,
 1 AS `media_id`,
 1 AS `publish_date`,
 1 AS `publish_type`,
 1 AS `opts`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `contracts`;
/*!50001 DROP VIEW IF EXISTS `contracts`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `contracts` AS SELECT 
 1 AS `id`,
 1 AS `contract_no`,
 1 AS `enterprise_id`,
 1 AS `quotation_no`,
 1 AS `amount`,
 1 AS `executed_amount`,
 1 AS `start_date`,
 1 AS `end_date`,
 1 AS `payment_terms`,
 1 AS `status`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `enterprises`;
/*!50001 DROP VIEW IF EXISTS `enterprises`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `enterprises` AS SELECT 
 1 AS `id`,
 1 AS `user_id`,
 1 AS `name`,
 1 AS `license_no`,
 1 AS `license_img`,
 1 AS `bank_account`,
 1 AS `auth_status`,
 1 AS `credit_limit`,
 1 AS `used_credit`,
 1 AS `payment_terms`,
 1 AS `sales_owner`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `favorites`;
/*!50001 DROP VIEW IF EXISTS `favorites`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `favorites` AS SELECT 
 1 AS `id`,
 1 AS `user_id`,
 1 AS `media_type`,
 1 AS `media_id`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `inclusion_records`;
/*!50001 DROP VIEW IF EXISTS `inclusion_records`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `inclusion_records` AS SELECT 
 1 AS `id`,
 1 AS `item_id`,
 1 AS `engine`,
 1 AS `indexed`,
 1 AS `checked_at`,
 1 AS `evidence_url`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `income_records`;
/*!50001 DROP VIEW IF EXISTS `income_records`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `income_records` AS SELECT 
 1 AS `id`,
 1 AS `publisher_id`,
 1 AS `order_no`,
 1 AS `item_id`,
 1 AS `gross`,
 1 AS `rate`,
 1 AS `fee`,
 1 AS `net`,
 1 AS `status`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `inquiries`;
/*!50001 DROP VIEW IF EXISTS `inquiries`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `inquiries` AS SELECT 
 1 AS `id`,
 1 AS `inquiry_no`,
 1 AS `enterprise_id`,
 1 AS `demand`,
 1 AS `channel_types`,
 1 AS `budget`,
 1 AS `deadline`,
 1 AS `status`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `invoices`;
/*!50001 DROP VIEW IF EXISTS `invoices`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `invoices` AS SELECT 
 1 AS `id`,
 1 AS `statement_no`,
 1 AS `enterprise_id`,
 1 AS `type`,
 1 AS `title`,
 1 AS `tax_no`,
 1 AS `amount`,
 1 AS `status`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `jf_admin_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_admin_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint(20) unsigned NOT NULL DEFAULT '0',
  `action` varchar(40) NOT NULL DEFAULT '',
  `detail` text,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ts` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_b2b_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_b2b_products` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(40) NOT NULL,
  `name` varchar(80) NOT NULL,
  `cost_cent` bigint(20) NOT NULL DEFAULT '0',
  `price_cent` bigint(20) NOT NULL DEFAULT '0',
  `min_qty` int(11) NOT NULL DEFAULT '1',
  `sla` varchar(40) NOT NULL DEFAULT '1-2 天',
  `note` varchar(300) NOT NULL DEFAULT '',
  `status` tinyint(4) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_dicts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_dicts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kind` varchar(20) NOT NULL,
  `field_type` varchar(10) NOT NULL,
  `field_id` varchar(20) NOT NULL,
  `title` varchar(80) NOT NULL,
  `sort` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_dict` (`kind`,`field_type`,`field_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1321 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_drafts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_drafts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `title` varchar(200) NOT NULL DEFAULT '',
  `content` mediumtext,
  `remark` varchar(200) NOT NULL DEFAULT '',
  `cart_json` text,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_income_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_income_records` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `publisher_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned NOT NULL DEFAULT '0',
  `item_id` bigint(20) unsigned NOT NULL,
  `gross_cent` bigint(20) NOT NULL DEFAULT '0' COMMENT '条目成交价',
  `rate_permille` int(11) NOT NULL DEFAULT '800',
  `fee_cent` bigint(20) NOT NULL DEFAULT '0' COMMENT '平台服务费',
  `net_cent` bigint(20) NOT NULL DEFAULT '0' COMMENT '资源主应得',
  `status` enum('pending','available','settled') NOT NULL DEFAULT 'available',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_item` (`item_id`),
  KEY `k_pub` (`publisher_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_inquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_inquiries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL DEFAULT '0',
  `company` varchar(80) NOT NULL,
  `contact` varchar(40) NOT NULL DEFAULT '',
  `phone` varchar(30) NOT NULL DEFAULT '',
  `industry` varchar(40) NOT NULL DEFAULT '',
  `qty` int(11) NOT NULL DEFAULT '1',
  `budget_cent` bigint(20) NOT NULL DEFAULT '0',
  `note` varchar(500) NOT NULL DEFAULT '',
  `quote_cent` bigint(20) NOT NULL DEFAULT '0',
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_item_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_item_events` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `item_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL DEFAULT '0',
  `actor` enum('user','admin','publisher','system') NOT NULL DEFAULT 'system',
  `event` varchar(32) NOT NULL,
  `reason` varchar(200) NOT NULL DEFAULT '',
  `meta` text,
  `from_status` varchar(32) NOT NULL DEFAULT '',
  `to_status` varchar(32) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_item` (`item_id`),
  KEY `idx_order` (`order_id`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_kol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_kol` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `upstream_id` varchar(40) NOT NULL,
  `name` varchar(120) NOT NULL,
  `platform` varchar(40) NOT NULL DEFAULT '',
  `cost_cent` bigint(20) NOT NULL DEFAULT '0',
  `price_cent` bigint(20) NOT NULL DEFAULT '0',
  `publish_rate` int(11) DEFAULT NULL,
  `avg_seconds` int(11) NOT NULL DEFAULT '0',
  `case_link` varchar(600) NOT NULL DEFAULT '',
  `remark` text,
  `f1` varchar(60) NOT NULL DEFAULT '',
  `f2` varchar(60) NOT NULL DEFAULT '',
  `f3` varchar(60) NOT NULL DEFAULT '',
  `f4` varchar(60) NOT NULL DEFAULT '',
  `f5` varchar(60) NOT NULL DEFAULT '',
  `f6` varchar(60) NOT NULL DEFAULT '',
  `f7` varchar(60) NOT NULL DEFAULT '',
  `f8` varchar(60) NOT NULL DEFAULT '',
  `f9` varchar(200) NOT NULL DEFAULT '',
  `accept` tinyint(4) NOT NULL DEFAULT '1',
  `synced_at` datetime DEFAULT NULL,
  `publisher_id` bigint(20) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `upstream_id` (`upstream_id`),
  KEY `idx_platform` (`platform`),
  KEY `idx_price` (`price_cent`),
  KEY `idx_accept` (`accept`),
  KEY `k_pub` (`publisher_id`)
) ENGINE=InnoDB AUTO_INCREMENT=50024 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `kind` varchar(12) NOT NULL,
  `media_id` bigint(20) unsigned NOT NULL DEFAULT '0',
  `upstream_id` varchar(40) NOT NULL DEFAULT '',
  `media_name` varchar(120) NOT NULL DEFAULT '',
  `price_cent` bigint(20) NOT NULL DEFAULT '0',
  `title` varchar(200) NOT NULL DEFAULT '',
  `content` mediumtext,
  `author` varchar(40) NOT NULL DEFAULT '',
  `phone` varchar(30) NOT NULL DEFAULT '',
  `remark` varchar(300) NOT NULL DEFAULT '',
  `opt_json` text,
  `upstream_nid` varchar(64) NOT NULL DEFAULT '',
  `status` varchar(20) NOT NULL DEFAULT 'pending_push',
  `order_url` varchar(600) NOT NULL DEFAULT '',
  `message` varchar(300) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `revise_json` text,
  `revised_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_id`),
  KEY `idx_nid` (`upstream_nid`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_no` varchar(32) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `amount_cent` bigint(20) NOT NULL DEFAULT '0',
  `pay_method` varchar(16) NOT NULL DEFAULT 'balance',
  `status` varchar(20) NOT NULL DEFAULT 'pending_pay',
  `contact_name` varchar(40) NOT NULL DEFAULT '',
  `contact_phone` varchar(30) NOT NULL DEFAULT '',
  `invoice_json` text,
  `remark` varchar(300) NOT NULL DEFAULT '',
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_no` (`order_no`),
  KEY `idx_user` (`user_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_pub_price_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_pub_price_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `resource_id` bigint(20) unsigned NOT NULL,
  `publisher_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL DEFAULT '0' COMMENT '操作人 jf_users.id',
  `old_price_cent` bigint(20) NOT NULL DEFAULT '0',
  `new_price_cent` bigint(20) NOT NULL DEFAULT '0',
  `old_quota` int(11) NOT NULL DEFAULT '0',
  `new_quota` int(11) NOT NULL DEFAULT '0',
  `old_hours` int(11) NOT NULL DEFAULT '0',
  `new_hours` int(11) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `k_res` (`resource_id`),
  KEY `k_pub` (`publisher_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_pub_resources`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_pub_resources` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `publisher_id` bigint(20) unsigned NOT NULL,
  `media_type` enum('official','selfmedia') NOT NULL DEFAULT 'official',
  `name` varchar(120) NOT NULL,
  `platform` varchar(40) NOT NULL DEFAULT '',
  `domain` varchar(120) NOT NULL DEFAULT '',
  `region` varchar(60) NOT NULL DEFAULT '',
  `price_cent` bigint(20) NOT NULL DEFAULT '0' COMMENT '官媒：平台零售价（元转分）',
  `price_direct_cent` bigint(20) NOT NULL DEFAULT '0' COMMENT '自媒体直发零售价',
  `price_repost_cent` bigint(20) NOT NULL DEFAULT '0' COMMENT '自媒体转发零售价',
  `daily_quota` int(11) NOT NULL DEFAULT '2',
  `turnaround_hours` int(11) NOT NULL DEFAULT '24',
  `include_web` tinyint(4) NOT NULL DEFAULT '1',
  `remark` varchar(300) NOT NULL DEFAULT '',
  `status` enum('pending','online','offline','rejected') NOT NULL DEFAULT 'pending',
  `reject_reason` varchar(300) NOT NULL DEFAULT '',
  `media_id` bigint(20) unsigned NOT NULL DEFAULT '0' COMMENT '审核通过后写入的 jf_website / jf_kol 主键',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `k_pub` (`publisher_id`),
  KEY `k_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_publishers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_publishers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(80) NOT NULL DEFAULT '',
  `settle_rate_permille` int(11) NOT NULL DEFAULT '800' COMMENT '结算比例千分数，800=资源主拿成交价 80%',
  `status` tinyint(4) NOT NULL DEFAULT '1',
  `remark` varchar(200) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_settings` (
  `k` varchar(64) NOT NULL,
  `v` text,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`k`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_sync_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_sync_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kind` varchar(20) NOT NULL,
  `pages` int(11) NOT NULL DEFAULT '0',
  `items` int(11) NOT NULL DEFAULT '0',
  `ok` tinyint(4) NOT NULL DEFAULT '1',
  `msg` varchar(300) NOT NULL DEFAULT '',
  `ts` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_upstream_calls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_upstream_calls` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `endpoint` varchar(80) NOT NULL,
  `http_code` int(11) NOT NULL DEFAULT '0',
  `req` text,
  `resp` mediumtext,
  `ok` tinyint(4) NOT NULL DEFAULT '0',
  `ms` int(11) NOT NULL DEFAULT '0',
  `ts` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ts` (`ts`)
) ENGINE=InnoDB AUTO_INCREMENT=2096 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_user_levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_user_levels` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(16) NOT NULL,
  `name` varchar(30) NOT NULL,
  `discount_permille` int(11) NOT NULL DEFAULT '1000',
  `credit_cent` bigint(20) NOT NULL DEFAULT '0',
  `min_spent_cent` bigint(20) NOT NULL DEFAULT '0',
  `note` varchar(200) NOT NULL DEFAULT '',
  `sort` int(11) NOT NULL DEFAULT '0',
  `status` tinyint(4) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mobile` varchar(20) NOT NULL,
  `pass_hash` varchar(255) NOT NULL,
  `name` varchar(40) NOT NULL DEFAULT '',
  `company` varchar(80) NOT NULL DEFAULT '',
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `balance_cent` bigint(20) NOT NULL DEFAULT '0',
  `status` tinyint(4) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `level_id` int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `mobile` (`mobile`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_wallet_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_wallet_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `type` varchar(16) NOT NULL,
  `amount_cent` bigint(20) NOT NULL,
  `note` varchar(200) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_website`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_website` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `upstream_id` varchar(40) NOT NULL,
  `name` varchar(120) NOT NULL,
  `cost_cent` bigint(20) NOT NULL DEFAULT '0',
  `price_cent` bigint(20) NOT NULL DEFAULT '0',
  `publish_rate` int(11) DEFAULT NULL,
  `avg_seconds` int(11) NOT NULL DEFAULT '0',
  `case_link` varchar(600) NOT NULL DEFAULT '',
  `remark` text,
  `f1` varchar(60) NOT NULL DEFAULT '',
  `f2` varchar(60) NOT NULL DEFAULT '',
  `f3` varchar(60) NOT NULL DEFAULT '',
  `f4` varchar(60) NOT NULL DEFAULT '',
  `f5` varchar(60) NOT NULL DEFAULT '',
  `f6` varchar(60) NOT NULL DEFAULT '',
  `f7` varchar(60) NOT NULL DEFAULT '',
  `f8` varchar(60) NOT NULL DEFAULT '',
  `f9` varchar(200) NOT NULL DEFAULT '',
  `pc_weight` varchar(20) NOT NULL DEFAULT '',
  `wap_weight` varchar(20) NOT NULL DEFAULT '',
  `accept` tinyint(4) NOT NULL DEFAULT '1',
  `synced_at` datetime DEFAULT NULL,
  `publisher_id` bigint(20) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `upstream_id` (`upstream_id`),
  KEY `idx_f1` (`f1`),
  KEY `idx_price` (`price_cent`),
  KEY `idx_accept` (`accept`),
  KEY `k_pub` (`publisher_id`)
) ENGINE=InnoDB AUTO_INCREMENT=54002 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jf_withdrawals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jf_withdrawals` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `publisher_id` bigint(20) unsigned NOT NULL,
  `amount_cent` bigint(20) NOT NULL DEFAULT '0',
  `fee_cent` bigint(20) NOT NULL DEFAULT '0',
  `net_cent` bigint(20) NOT NULL DEFAULT '0',
  `status` enum('applying','approved','paid','rejected') NOT NULL DEFAULT 'applying',
  `remark` varchar(200) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `k_pub` (`publisher_id`),
  KEY `k_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `login_attempts`;
/*!50001 DROP VIEW IF EXISTS `login_attempts`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `login_attempts` AS SELECT 
 1 AS `id`,
 1 AS `mobile`,
 1 AS `ip`,
 1 AS `ok`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `media_categories`;
/*!50001 DROP VIEW IF EXISTS `media_categories`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `media_categories` AS SELECT 
 1 AS `id`,
 1 AS `parent_id`,
 1 AS `name`,
 1 AS `sort`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `media_fields`;
/*!50001 DROP VIEW IF EXISTS `media_fields`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `media_fields` AS SELECT 
 1 AS `media_type`,
 1 AS `field_type`,
 1 AS `field_id`,
 1 AS `title`,
 1 AS `rsort`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `media_selfmedia`;
/*!50001 DROP VIEW IF EXISTS `media_selfmedia`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `media_selfmedia` AS SELECT 
 1 AS `id`,
 1 AS `name`,
 1 AS `platform`,
 1 AS `account_url`,
 1 AS `category_id`,
 1 AS `followers`,
 1 AS `avg_views`,
 1 AS `engagement_rate`,
 1 AS `domain_tags`,
 1 AS `price_direct`,
 1 AS `price_repost`,
 1 AS `price_original`,
 1 AS `need_review`,
 1 AS `daily_quota`,
 1 AS `status`,
 1 AS `created_at`,
 1 AS `publisher_id`,
 1 AS `enterprise_only`,
 1 AS `cert_type`,
 1 AS `video_ok`,
 1 AS `ai_index`,
 1 AS `night_ok`,
 1 AS `holiday_ok`,
 1 AS `recommend`,
 1 AS `turnaround_hours`,
 1 AS `order_rate`,
 1 AS `upstream_id`,
 1 AS `cost_price`,
 1 AS `case_link`,
 1 AS `accept_status`,
 1 AS `f1`,
 1 AS `f2`,
 1 AS `f3`,
 1 AS `f4`,
 1 AS `f5`,
 1 AS `f6`,
 1 AS `f7`,
 1 AS `f8`,
 1 AS `f9`,
 1 AS `upstream_update`,
 1 AS `sync_at`,
 1 AS `price`,
 1 AS `remark`,
 1 AS `f10`,
 1 AS `f11`,
 1 AS `f12`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `media_sites`;
/*!50001 DROP VIEW IF EXISTS `media_sites`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `media_sites` AS SELECT 
 1 AS `id`,
 1 AS `name`,
 1 AS `domain`,
 1 AS `category_id`,
 1 AS `portal`,
 1 AS `region`,
 1 AS `need_record`,
 1 AS `include_web`,
 1 AS `include_info`,
 1 AS `allow_url`,
 1 AS `allow_contact`,
 1 AS `allow_homepage`,
 1 AS `allow_video`,
 1 AS `ai_index`,
 1 AS `publish_window`,
 1 AS `weekend_ok`,
 1 AS `url_weight`,
 1 AS `include_total`,
 1 AS `ip_flow`,
 1 AS `domain_age_days`,
 1 AS `turnaround_hours`,
 1 AS `price`,
 1 AS `price_api`,
 1 AS `remark`,
 1 AS `status`,
 1 AS `created_at`,
 1 AS `publisher_id`,
 1 AS `order_rate`,
 1 AS `special_tags`,
 1 AS `allow_sign`,
 1 AS `whitelist_src`,
 1 AS `wechat_open`,
 1 AS `with_read`,
 1 AS `no_disclaimer`,
 1 AS `holiday_ok`,
 1 AS `night_ok`,
 1 AS `daily_quota`,
 1 AS `upstream_id`,
 1 AS `cost_price`,
 1 AS `case_link`,
 1 AS `accept_status`,
 1 AS `f1`,
 1 AS `f2`,
 1 AS `f3`,
 1 AS `f4`,
 1 AS `f5`,
 1 AS `f6`,
 1 AS `f7`,
 1 AS `f8`,
 1 AS `f9`,
 1 AS `upstream_update`,
 1 AS `sync_at`,
 1 AS `f10`,
 1 AS `f11`,
 1 AS `f12`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `media_slots`;
/*!50001 DROP VIEW IF EXISTS `media_slots`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `media_slots` AS SELECT 
 1 AS `id`,
 1 AS `media_type`,
 1 AS `media_id`,
 1 AS `date`,
 1 AS `slot`,
 1 AS `quota`,
 1 AS `used`,
 1 AS `price_override`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `order_items`;
/*!50001 DROP VIEW IF EXISTS `order_items`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `order_items` AS SELECT 
 1 AS `id`,
 1 AS `order_no`,
 1 AS `media_type`,
 1 AS `media_id`,
 1 AS `media_name`,
 1 AS `publish_type`,
 1 AS `price_retail`,
 1 AS `price_final`,
 1 AS `publish_date`,
 1 AS `status`,
 1 AS `publish_url`,
 1 AS `screenshot_url`,
 1 AS `published_at`,
 1 AS `reject_reason`,
 1 AS `created_at`,
 1 AS `scheduled_at`,
 1 AS `options`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `orders`;
/*!50001 DROP VIEW IF EXISTS `orders`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `orders` AS SELECT 
 1 AS `id`,
 1 AS `order_no`,
 1 AS `user_id`,
 1 AS `article_id`,
 1 AS `sale_mode`,
 1 AS `amount`,
 1 AS `pay_method`,
 1 AS `status`,
 1 AS `contract_no`,
 1 AS `po_no`,
 1 AS `request_id`,
 1 AS `paid_at`,
 1 AS `created_at`,
 1 AS `publish_mode`,
 1 AS `upstream_nid`,
 1 AS `upstream_type`,
 1 AS `rejection_info`,
 1 AS `refund_info`,
 1 AS `rewrite_info`,
 1 AS `is_refund`,
 1 AS `refund_at`,
 1 AS `express`,
 1 AS `scheduled_at`,
 1 AS `tag`,
 1 AS `b2b_opts`,
 1 AS `push_error`,
 1 AS `published_at`,
 1 AS `publish_url`,
 1 AS `rejected_at`,
 1 AS `batch_no`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `price_rules`;
/*!50001 DROP VIEW IF EXISTS `price_rules`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `price_rules` AS SELECT 
 1 AS `id`,
 1 AS `scope_type`,
 1 AS `scope_id`,
 1 AS `media_type`,
 1 AS `media_id`,
 1 AS `price`,
 1 AS `valid_from`,
 1 AS `valid_to`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `publish_metrics`;
/*!50001 DROP VIEW IF EXISTS `publish_metrics`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `publish_metrics` AS SELECT 
 1 AS `id`,
 1 AS `item_id`,
 1 AS `phase`,
 1 AS `views`,
 1 AS `likes`,
 1 AS `comments`,
 1 AS `shares`,
 1 AS `captured_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `publisher_profiles`;
/*!50001 DROP VIEW IF EXISTS `publisher_profiles`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `publisher_profiles` AS SELECT 
 1 AS `id`,
 1 AS `user_id`,
 1 AS `name`,
 1 AS `contact`,
 1 AS `settle_rate`,
 1 AS `auth_status`,
 1 AS `created_at`,
 1 AS `updated_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `publisher_resources`;
/*!50001 DROP VIEW IF EXISTS `publisher_resources`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `publisher_resources` AS SELECT 
 1 AS `id`,
 1 AS `publisher_id`,
 1 AS `media_type`,
 1 AS `media_id`,
 1 AS `name`,
 1 AS `platform`,
 1 AS `domain`,
 1 AS `region`,
 1 AS `price`,
 1 AS `price_direct`,
 1 AS `price_repost`,
 1 AS `daily_quota`,
 1 AS `turnaround_hours`,
 1 AS `include_web`,
 1 AS `remark`,
 1 AS `status`,
 1 AS `reject_reason`,
 1 AS `created_at`,
 1 AS `updated_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `quotations`;
/*!50001 DROP VIEW IF EXISTS `quotations`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `quotations` AS SELECT 
 1 AS `id`,
 1 AS `quotation_no`,
 1 AS `inquiry_id`,
 1 AS `version`,
 1 AS `total`,
 1 AS `discount_rate`,
 1 AS `valid_until`,
 1 AS `approval_status`,
 1 AS `remark`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `statements`;
/*!50001 DROP VIEW IF EXISTS `statements`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `statements` AS SELECT 
 1 AS `id`,
 1 AS `statement_no`,
 1 AS `enterprise_id`,
 1 AS `contract_no`,
 1 AS `month`,
 1 AS `total`,
 1 AS `unpaid`,
 1 AS `status`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `upstream_calls`;
/*!50001 DROP VIEW IF EXISTS `upstream_calls`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `upstream_calls` AS SELECT 
 1 AS `id`,
 1 AS `ts`,
 1 AS `endpoint`,
 1 AS `req`,
 1 AS `resp`,
 1 AS `code`,
 1 AS `ms`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `users`;
/*!50001 DROP VIEW IF EXISTS `users`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `users` AS SELECT 
 1 AS `id`,
 1 AS `mobile`,
 1 AS `password_hash`,
 1 AS `nickname`,
 1 AS `role`,
 1 AS `level`,
 1 AS `company`,
 1 AS `status`,
 1 AS `balance`,
 1 AS `frozen`,
 1 AS `created_at`,
 1 AS `updated_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `v1_admin_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_admin_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ts` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `uid` bigint(20) unsigned NOT NULL DEFAULT '0',
  `action` varchar(40) NOT NULL,
  `target` varchar(64) NOT NULL DEFAULT '',
  `detail` varchar(500) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_api_keys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_api_keys` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `owner_type` enum('user','enterprise') NOT NULL DEFAULT 'user',
  `owner_id` bigint(20) unsigned NOT NULL,
  `api_key` varchar(40) NOT NULL,
  `secret_hash` varchar(128) NOT NULL COMMENT '只存哈希',
  `ip_whitelist` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT '1',
  `last_used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_key` (`api_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='开放平台密钥';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_appeals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_appeals` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `reason` varchar(500) NOT NULL,
  `status` enum('open','handling','closed') NOT NULL DEFAULT 'open',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `handled_at` datetime DEFAULT NULL,
  `result` varchar(500) DEFAULT NULL,
  `title_id` tinyint(4) NOT NULL DEFAULT '4',
  `order_no` varchar(32) NOT NULL DEFAULT '',
  `upstream_sent` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_ap_item` (`item_id`),
  KEY `idx_ap_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_articles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(120) NOT NULL,
  `title_type` enum('single','multi','batch') NOT NULL DEFAULT 'single',
  `content` mediumtext,
  `content_format` enum('html','text','markdown') NOT NULL DEFAULT 'html',
  `source_url` varchar(255) DEFAULT NULL,
  `remark` varchar(500) DEFAULT NULL,
  `tags` varchar(200) DEFAULT NULL,
  `images` json DEFAULT NULL,
  `brand_words` varchar(200) DEFAULT NULL,
  `status` enum('draft','pending','approved','rejected') NOT NULL DEFAULT 'draft',
  `audit_remark` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `publish_mode` varchar(16) NOT NULL DEFAULT 'now',
  `scheduled_at` datetime DEFAULT NULL,
  `titles` text,
  PRIMARY KEY (`id`),
  KEY `idx_user_status` (`user_id`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COMMENT='稿件';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `actor_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(40) NOT NULL,
  `target_type` varchar(30) DEFAULT NULL,
  `target_id` varchar(40) DEFAULT NULL,
  `before` json DEFAULT NULL,
  `after` json DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_actor_time` (`actor_id`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='操作审计';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_b2b_sites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_b2b_sites` (
  `type_id` int(11) NOT NULL,
  `name` varchar(40) NOT NULL,
  `price_cents` bigint(20) NOT NULL DEFAULT '0',
  `note` varchar(200) NOT NULL DEFAULT '',
  `need_contact` tinyint(4) NOT NULL DEFAULT '0',
  `need_area` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_blacklists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_blacklists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `media_type` enum('official','selfmedia') NOT NULL,
  `media_id` bigint(20) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_bl` (`user_id`,`media_type`,`media_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_cart_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `media_type` enum('official','selfmedia') NOT NULL,
  `media_id` bigint(20) unsigned NOT NULL,
  `publish_date` date DEFAULT NULL,
  `publish_type` varchar(20) NOT NULL DEFAULT 'news',
  `opts` json DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_cart_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_contracts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_contracts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `contract_no` varchar(32) NOT NULL,
  `enterprise_id` bigint(20) unsigned NOT NULL,
  `quotation_no` varchar(32) DEFAULT NULL,
  `amount` bigint(20) NOT NULL DEFAULT '0',
  `executed_amount` bigint(20) NOT NULL DEFAULT '0',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `payment_terms` int(11) NOT NULL DEFAULT '30',
  `status` enum('draft','active','completed','terminated') NOT NULL DEFAULT 'draft',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_contract_no` (`contract_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='合同';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_enterprises`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_enterprises` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(120) NOT NULL,
  `license_no` varchar(40) NOT NULL,
  `license_img` varchar(255) DEFAULT NULL,
  `bank_account` varchar(60) DEFAULT NULL,
  `auth_status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `credit_limit` bigint(20) NOT NULL DEFAULT '0',
  `used_credit` bigint(20) NOT NULL DEFAULT '0',
  `payment_terms` int(11) NOT NULL DEFAULT '30' COMMENT '账期天数',
  `sales_owner` varchar(40) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='B2B 企业客户';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_favorites` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `media_type` enum('official','selfmedia') NOT NULL,
  `media_id` bigint(20) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_fav` (`user_id`,`media_type`,`media_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_inclusion_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_inclusion_records` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) unsigned NOT NULL,
  `engine` varchar(20) NOT NULL DEFAULT 'baidu',
  `indexed` tinyint(4) NOT NULL DEFAULT '0',
  `checked_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `evidence_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_item` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='收录记录';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_income_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_income_records` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `publisher_id` bigint(20) unsigned NOT NULL,
  `order_no` varchar(32) NOT NULL,
  `item_id` bigint(20) unsigned NOT NULL,
  `gross` bigint(20) NOT NULL DEFAULT '0' COMMENT '成交额（分）',
  `rate` decimal(4,2) NOT NULL DEFAULT '0.80',
  `fee` bigint(20) NOT NULL DEFAULT '0' COMMENT '平台服务费（分）',
  `net` bigint(20) NOT NULL DEFAULT '0' COMMENT '资源主应得（分）',
  `status` enum('pending','available','settled') NOT NULL DEFAULT 'available',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_item` (`item_id`),
  KEY `idx_pub` (`publisher_id`),
  KEY `idx_biz` (`order_no`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='资源主收益流水';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_inquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_inquiries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `inquiry_no` varchar(32) NOT NULL,
  `enterprise_id` bigint(20) unsigned NOT NULL,
  `demand` text NOT NULL,
  `channel_types` varchar(40) DEFAULT NULL,
  `budget` bigint(20) NOT NULL DEFAULT '0',
  `deadline` date DEFAULT NULL,
  `status` enum('pending','quoted','contracted','closed') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_no` (`inquiry_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='询价单';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_invoices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `statement_no` varchar(32) DEFAULT NULL,
  `enterprise_id` bigint(20) unsigned NOT NULL,
  `type` enum('normal','special') NOT NULL DEFAULT 'normal',
  `title` varchar(120) NOT NULL,
  `tax_no` varchar(40) DEFAULT NULL,
  `amount` bigint(20) NOT NULL DEFAULT '0',
  `status` enum('applying','issued','void') NOT NULL DEFAULT 'applying',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ent` (`enterprise_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='发票';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_login_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_login_attempts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mobile` varchar(20) NOT NULL,
  `ip` varchar(45) NOT NULL DEFAULT '',
  `ok` tinyint(4) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_la` (`mobile`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_media_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_media_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int(10) unsigned NOT NULL DEFAULT '0',
  `name` varchar(40) NOT NULL,
  `sort` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COMMENT='媒体分类（频道类型）';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_media_fields`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_media_fields` (
  `media_type` varchar(10) NOT NULL,
  `field_type` varchar(10) NOT NULL,
  `field_id` varchar(10) NOT NULL,
  `title` varchar(60) NOT NULL,
  `rsort` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`media_type`,`field_type`,`field_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_media_selfmedia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_media_selfmedia` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL COMMENT '账号名',
  `platform` varchar(24) NOT NULL DEFAULT '',
  `account_url` varchar(255) DEFAULT NULL,
  `category_id` int(10) unsigned DEFAULT NULL,
  `followers` int(11) NOT NULL DEFAULT '0',
  `avg_views` int(11) NOT NULL DEFAULT '0',
  `engagement_rate` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT '互动率 %',
  `domain_tags` text,
  `price_direct` bigint(20) NOT NULL DEFAULT '0' COMMENT '直发价（分）',
  `price_repost` bigint(20) NOT NULL DEFAULT '0' COMMENT '转发价（分）',
  `price_original` bigint(20) NOT NULL DEFAULT '0' COMMENT '原创价（分）',
  `need_review` tinyint(4) NOT NULL DEFAULT '1' COMMENT '需账号方审稿',
  `daily_quota` tinyint(4) NOT NULL DEFAULT '1' COMMENT '每日可接条数',
  `status` tinyint(4) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `publisher_id` bigint(20) unsigned DEFAULT NULL COMMENT '归属资源主',
  `enterprise_only` tinyint(4) NOT NULL DEFAULT '0',
  `cert_type` varchar(10) DEFAULT NULL,
  `video_ok` tinyint(4) NOT NULL DEFAULT '0',
  `ai_index` varchar(60) DEFAULT NULL,
  `night_ok` tinyint(4) NOT NULL DEFAULT '0',
  `holiday_ok` tinyint(4) NOT NULL DEFAULT '0',
  `recommend` tinyint(4) NOT NULL DEFAULT '0',
  `turnaround_hours` decimal(6,2) NOT NULL DEFAULT '0.00',
  `order_rate` tinyint(3) unsigned NOT NULL DEFAULT '0',
  `upstream_id` varchar(32) DEFAULT NULL,
  `cost_price` bigint(20) NOT NULL DEFAULT '0',
  `case_link` varchar(500) NOT NULL DEFAULT '',
  `accept_status` tinyint(4) NOT NULL DEFAULT '1',
  `f1` varchar(100) NOT NULL DEFAULT '',
  `f2` varchar(100) NOT NULL DEFAULT '',
  `f3` varchar(100) NOT NULL DEFAULT '',
  `f4` varchar(100) NOT NULL DEFAULT '',
  `f5` varchar(100) NOT NULL DEFAULT '',
  `f6` varchar(100) NOT NULL DEFAULT '',
  `f7` varchar(100) NOT NULL DEFAULT '',
  `f8` varchar(100) NOT NULL DEFAULT '',
  `f9` varchar(100) NOT NULL DEFAULT '',
  `upstream_update` int(11) NOT NULL DEFAULT '0',
  `sync_at` datetime DEFAULT NULL,
  `price` bigint(20) NOT NULL DEFAULT '0',
  `remark` text,
  `f10` varchar(100) NOT NULL DEFAULT '',
  `f11` varchar(100) NOT NULL DEFAULT '',
  `f12` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_up_self` (`upstream_id`),
  KEY `idx_platform` (`platform`,`status`),
  KEY `idx_followers` (`followers`),
  KEY `idx_publisher` (`publisher_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3013 DEFAULT CHARSET=utf8mb4 COMMENT='自媒体大V资源';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_media_sites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_media_sites` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `domain` varchar(120) NOT NULL,
  `category_id` int(10) unsigned DEFAULT NULL COMMENT '频道类型',
  `portal` varchar(40) DEFAULT NULL COMMENT '综合门户：人民网/新华网/其他',
  `region` varchar(30) DEFAULT NULL COMMENT '所在地区',
  `need_record` tinyint(4) NOT NULL DEFAULT '0' COMMENT '是否备案 1是',
  `include_web` tinyint(4) NOT NULL DEFAULT '0' COMMENT '包网页收录',
  `include_info` tinyint(4) NOT NULL DEFAULT '0' COMMENT '包资讯收录',
  `allow_url` tinyint(4) NOT NULL DEFAULT '0' COMMENT '可带网址',
  `allow_contact` tinyint(4) NOT NULL DEFAULT '0' COMMENT '可带联系方式',
  `allow_homepage` tinyint(4) NOT NULL DEFAULT '0' COMMENT '可首页推荐',
  `allow_video` tinyint(4) NOT NULL DEFAULT '0' COMMENT '可带视频',
  `ai_index` varchar(60) DEFAULT NULL COMMENT 'AI收录：百度/豆包/deepseek 等，逗号分隔',
  `publish_window` varchar(30) DEFAULT NULL COMMENT '可发时段：日常秒出/18-21点/22-24点',
  `weekend_ok` tinyint(4) NOT NULL DEFAULT '0' COMMENT '周末可发',
  `url_weight` int(11) NOT NULL DEFAULT '0' COMMENT '权重',
  `include_total` int(11) NOT NULL DEFAULT '0' COMMENT '网站总收录',
  `ip_flow` int(11) NOT NULL DEFAULT '0' COMMENT 'IP流量',
  `domain_age_days` int(11) NOT NULL DEFAULT '0',
  `turnaround_hours` decimal(6,2) NOT NULL DEFAULT '0.00' COMMENT '平均出稿时间（小时）',
  `price` bigint(20) NOT NULL DEFAULT '0' COMMENT '标价（分）',
  `price_api` bigint(20) NOT NULL DEFAULT '0' COMMENT '开放平台价（分）',
  `remark` text,
  `status` tinyint(4) NOT NULL DEFAULT '1' COMMENT '1上架 0下架',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `publisher_id` bigint(20) unsigned DEFAULT NULL COMMENT '归属资源主',
  `order_rate` tinyint(3) unsigned NOT NULL DEFAULT '0',
  `special_tags` varchar(200) DEFAULT NULL,
  `allow_sign` tinyint(4) NOT NULL DEFAULT '0',
  `whitelist_src` tinyint(4) NOT NULL DEFAULT '0',
  `wechat_open` tinyint(4) NOT NULL DEFAULT '0',
  `with_read` tinyint(4) NOT NULL DEFAULT '0',
  `no_disclaimer` tinyint(4) NOT NULL DEFAULT '0',
  `holiday_ok` tinyint(4) NOT NULL DEFAULT '0',
  `night_ok` tinyint(4) NOT NULL DEFAULT '0',
  `daily_quota` tinyint(4) NOT NULL DEFAULT '3',
  `upstream_id` varchar(32) DEFAULT NULL,
  `cost_price` bigint(20) NOT NULL DEFAULT '0',
  `case_link` varchar(500) NOT NULL DEFAULT '',
  `accept_status` tinyint(4) NOT NULL DEFAULT '1',
  `f1` varchar(100) NOT NULL DEFAULT '',
  `f2` varchar(100) NOT NULL DEFAULT '',
  `f3` varchar(100) NOT NULL DEFAULT '',
  `f4` varchar(100) NOT NULL DEFAULT '',
  `f5` varchar(100) NOT NULL DEFAULT '',
  `f6` varchar(100) NOT NULL DEFAULT '',
  `f7` varchar(100) NOT NULL DEFAULT '',
  `f8` varchar(100) NOT NULL DEFAULT '',
  `f9` varchar(100) NOT NULL DEFAULT '',
  `upstream_update` int(11) NOT NULL DEFAULT '0',
  `sync_at` datetime DEFAULT NULL,
  `f10` varchar(100) NOT NULL DEFAULT '',
  `f11` varchar(100) NOT NULL DEFAULT '',
  `f12` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_up_sites` (`upstream_id`),
  KEY `idx_filter` (`category_id`,`region`,`status`),
  KEY `idx_price` (`price`),
  KEY `idx_publisher` (`publisher_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3016 DEFAULT CHARSET=utf8mb4 COMMENT='网媒/官媒资源';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_media_slots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_media_slots` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `media_type` enum('official','selfmedia') NOT NULL,
  `media_id` bigint(20) unsigned NOT NULL,
  `date` date NOT NULL,
  `slot` varchar(20) NOT NULL DEFAULT 'all' COMMENT '时段，自媒体用',
  `quota` int(11) NOT NULL DEFAULT '1',
  `used` int(11) NOT NULL DEFAULT '0',
  `price_override` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_slot` (`media_type`,`media_id`,`date`,`slot`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='排期/档期库存';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_no` varchar(32) NOT NULL,
  `media_type` enum('official','selfmedia') NOT NULL,
  `media_id` bigint(20) unsigned NOT NULL,
  `media_name` varchar(80) NOT NULL,
  `publish_type` varchar(20) NOT NULL DEFAULT 'news' COMMENT 'news/soft/direct/repost/original',
  `price_retail` bigint(20) NOT NULL DEFAULT '0',
  `price_final` bigint(20) NOT NULL DEFAULT '0',
  `publish_date` date DEFAULT NULL,
  `status` enum('queued','submitted','media_reviewing','slot_locked','content_reviewing','published','rejected','failed','metrics_captured','refund_pending','rewriting') NOT NULL DEFAULT 'queued',
  `publish_url` varchar(255) DEFAULT NULL,
  `screenshot_url` varchar(255) DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `reject_reason` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `scheduled_at` datetime DEFAULT NULL,
  `options` json DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_no`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COMMENT='订单明细';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_no` varchar(32) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `article_id` bigint(20) unsigned DEFAULT NULL,
  `sale_mode` enum('retail','b2b') NOT NULL DEFAULT 'retail',
  `amount` bigint(20) NOT NULL DEFAULT '0' COMMENT '订单总额（分）',
  `pay_method` enum('balance','wechat','alipay','credit') NOT NULL DEFAULT 'balance',
  `status` enum('pending_pay','paid','processing','partial_done','done','cancelled','refunding','refunded','queued','submitted','published','rejected','refund_pending','rewriting') NOT NULL DEFAULT 'pending_pay',
  `contract_no` varchar(32) DEFAULT NULL,
  `po_no` varchar(40) DEFAULT NULL,
  `request_id` varchar(64) DEFAULT NULL COMMENT '幂等键',
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `publish_mode` varchar(16) NOT NULL DEFAULT 'now',
  `upstream_nid` varchar(64) DEFAULT NULL,
  `upstream_type` varchar(10) NOT NULL DEFAULT 'website',
  `rejection_info` varchar(500) NOT NULL DEFAULT '',
  `refund_info` varchar(500) NOT NULL DEFAULT '',
  `rewrite_info` varchar(500) NOT NULL DEFAULT '',
  `is_refund` tinyint(4) NOT NULL DEFAULT '0',
  `refund_at` datetime DEFAULT NULL,
  `express` tinyint(4) NOT NULL DEFAULT '0',
  `scheduled_at` datetime DEFAULT NULL,
  `tag` varchar(60) NOT NULL DEFAULT '',
  `b2b_opts` json DEFAULT NULL,
  `push_error` varchar(300) NOT NULL DEFAULT '',
  `published_at` datetime DEFAULT NULL,
  `publish_url` varchar(500) NOT NULL DEFAULT '',
  `rejected_at` datetime DEFAULT NULL,
  `batch_no` varchar(32) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_order_no` (`order_no`),
  UNIQUE KEY `uk_idem` (`user_id`,`request_id`),
  KEY `idx_user_status` (`user_id`,`status`),
  KEY `idx_up_nid` (`upstream_nid`),
  KEY `idx_batch` (`batch_no`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COMMENT='订单';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_price_rules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_price_rules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `scope_type` enum('all','level','enterprise','user') NOT NULL DEFAULT 'all',
  `scope_id` bigint(20) DEFAULT NULL,
  `media_type` enum('official','selfmedia') NOT NULL,
  `media_id` bigint(20) unsigned NOT NULL,
  `price` bigint(20) NOT NULL,
  `valid_from` date DEFAULT NULL,
  `valid_to` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_lookup` (`media_type`,`media_id`,`scope_type`,`scope_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='三层价格：协议价>等级价>默认价';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_publish_metrics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_publish_metrics` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) unsigned NOT NULL,
  `phase` enum('d1','d3','d7') NOT NULL,
  `views` int(11) NOT NULL DEFAULT '0',
  `likes` int(11) NOT NULL DEFAULT '0',
  `comments` int(11) NOT NULL DEFAULT '0',
  `shares` int(11) NOT NULL DEFAULT '0',
  `captured_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_item_phase` (`item_id`,`phase`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='自媒体发布数据';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_publisher_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_publisher_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(120) NOT NULL COMMENT '资源主名称',
  `contact` varchar(60) DEFAULT NULL,
  `settle_rate` decimal(4,2) NOT NULL DEFAULT '0.80' COMMENT '结算比例（资源主分成）',
  `auth_status` enum('pending','verified','rejected') NOT NULL DEFAULT 'verified',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='资源主档案';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_publisher_resources`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_publisher_resources` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `publisher_id` bigint(20) unsigned NOT NULL,
  `media_type` enum('official','selfmedia') NOT NULL,
  `media_id` bigint(20) unsigned DEFAULT NULL COMMENT '审核通过后写入的正式资源 id',
  `name` varchar(120) NOT NULL,
  `platform` varchar(40) DEFAULT NULL COMMENT '自媒体平台标识',
  `domain` varchar(120) DEFAULT NULL,
  `region` varchar(30) DEFAULT NULL,
  `price` bigint(20) NOT NULL DEFAULT '0' COMMENT '官媒单篇价（分）',
  `price_direct` bigint(20) NOT NULL DEFAULT '0' COMMENT '自媒体直发价（分）',
  `price_repost` bigint(20) NOT NULL DEFAULT '0' COMMENT '自媒体转发价（分）',
  `daily_quota` int(11) NOT NULL DEFAULT '1',
  `turnaround_hours` decimal(6,2) NOT NULL DEFAULT '24.00',
  `include_web` tinyint(4) NOT NULL DEFAULT '1',
  `remark` varchar(255) DEFAULT NULL,
  `status` enum('pending','online','offline','rejected') NOT NULL DEFAULT 'pending',
  `reject_reason` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pub` (`publisher_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='资源主上架资源';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_quotations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_quotations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `quotation_no` varchar(32) NOT NULL,
  `inquiry_id` bigint(20) unsigned NOT NULL,
  `version` int(11) NOT NULL DEFAULT '1',
  `total` bigint(20) NOT NULL DEFAULT '0',
  `discount_rate` decimal(5,2) NOT NULL DEFAULT '1.00' COMMENT '0.95=95折',
  `valid_until` date DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `remark` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_no_version` (`quotation_no`,`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='报价单';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_statements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_statements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `statement_no` varchar(32) NOT NULL,
  `enterprise_id` bigint(20) unsigned NOT NULL,
  `contract_no` varchar(32) DEFAULT NULL,
  `month` char(7) NOT NULL COMMENT 'YYYY-MM',
  `total` bigint(20) NOT NULL DEFAULT '0',
  `unpaid` bigint(20) NOT NULL DEFAULT '0',
  `status` enum('draft','confirmed','invoiced','closed') NOT NULL DEFAULT 'draft',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_statement_no` (`statement_no`),
  UNIQUE KEY `uk_stmt` (`enterprise_id`,`month`,`contract_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='月度对账单（快照）';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_upstream_calls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_upstream_calls` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ts` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `endpoint` varchar(80) NOT NULL,
  `req` text,
  `resp` mediumtext,
  `code` int(11) NOT NULL DEFAULT '0',
  `ms` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_ts` (`ts`)
) ENGINE=InnoDB AUTO_INCREMENT=567 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mobile` varchar(20) NOT NULL COMMENT '手机号，登录账号',
  `password_hash` varchar(255) NOT NULL,
  `nickname` varchar(60) DEFAULT NULL,
  `role` enum('advertiser','publisher','admin','operator','finance') NOT NULL DEFAULT 'advertiser' COMMENT '广告主/资源主/运营',
  `level` tinyint(4) NOT NULL DEFAULT '0' COMMENT 'V0-V5 等级，决定默认折扣',
  `company` varchar(120) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT '1' COMMENT '1正常 0禁用',
  `balance` bigint(20) NOT NULL DEFAULT '0' COMMENT '可用余额（分）',
  `frozen` bigint(20) NOT NULL DEFAULT '0' COMMENT '冻结金额（分）',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_mobile` (`mobile`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COMMENT='用户';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_wallet_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_wallet_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `type` enum('recharge','consume','refund','freeze','unfreeze','withdraw') NOT NULL,
  `amount` bigint(20) NOT NULL COMMENT '正数入账，负数出账（分）',
  `balance_after` bigint(20) NOT NULL,
  `biz_type` varchar(30) DEFAULT NULL COMMENT 'order/recharge/invoice',
  `biz_no` varchar(40) DEFAULT NULL,
  `remark` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_time` (`user_id`,`created_at`),
  KEY `idx_biz` (`biz_no`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COMMENT='资金流水';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `v1_withdrawals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `v1_withdrawals` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `publisher_id` bigint(20) unsigned NOT NULL,
  `amount` bigint(20) NOT NULL COMMENT '申请金额（分）',
  `fee` bigint(20) NOT NULL DEFAULT '0' COMMENT '手续费（分，10%）',
  `net` bigint(20) NOT NULL COMMENT '实际到账（分）',
  `status` enum('applying','approved','paid','rejected') NOT NULL DEFAULT 'applying',
  `remark` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pub` (`publisher_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='提现申请';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `wallet_transactions`;
/*!50001 DROP VIEW IF EXISTS `wallet_transactions`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `wallet_transactions` AS SELECT 
 1 AS `id`,
 1 AS `user_id`,
 1 AS `type`,
 1 AS `amount`,
 1 AS `balance_after`,
 1 AS `biz_type`,
 1 AS `biz_no`,
 1 AS `remark`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;
DROP TABLE IF EXISTS `withdrawals`;
/*!50001 DROP VIEW IF EXISTS `withdrawals`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `withdrawals` AS SELECT 
 1 AS `id`,
 1 AS `publisher_id`,
 1 AS `amount`,
 1 AS `fee`,
 1 AS `net`,
 1 AS `status`,
 1 AS `remark`,
 1 AS `created_at`,
 1 AS `updated_at`*/;
SET character_set_client = @saved_cs_client;
/*!50001 DROP VIEW IF EXISTS `admin_logs`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `admin_logs` AS select `v1_admin_logs`.`id` AS `id`,`v1_admin_logs`.`ts` AS `ts`,`v1_admin_logs`.`uid` AS `uid`,`v1_admin_logs`.`action` AS `action`,`v1_admin_logs`.`target` AS `target`,`v1_admin_logs`.`detail` AS `detail` from `v1_admin_logs` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `api_keys`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `api_keys` AS select `v1_api_keys`.`id` AS `id`,`v1_api_keys`.`owner_type` AS `owner_type`,`v1_api_keys`.`owner_id` AS `owner_id`,`v1_api_keys`.`api_key` AS `api_key`,`v1_api_keys`.`secret_hash` AS `secret_hash`,`v1_api_keys`.`ip_whitelist` AS `ip_whitelist`,`v1_api_keys`.`status` AS `status`,`v1_api_keys`.`last_used_at` AS `last_used_at`,`v1_api_keys`.`created_at` AS `created_at` from `v1_api_keys` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `appeals`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `appeals` AS select `v1_appeals`.`id` AS `id`,`v1_appeals`.`item_id` AS `item_id`,`v1_appeals`.`user_id` AS `user_id`,`v1_appeals`.`reason` AS `reason`,`v1_appeals`.`status` AS `status`,`v1_appeals`.`created_at` AS `created_at`,`v1_appeals`.`handled_at` AS `handled_at`,`v1_appeals`.`result` AS `result`,`v1_appeals`.`title_id` AS `title_id`,`v1_appeals`.`order_no` AS `order_no`,`v1_appeals`.`upstream_sent` AS `upstream_sent` from `v1_appeals` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `articles`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `articles` AS select `v1_articles`.`id` AS `id`,`v1_articles`.`user_id` AS `user_id`,`v1_articles`.`title` AS `title`,`v1_articles`.`title_type` AS `title_type`,`v1_articles`.`content` AS `content`,`v1_articles`.`content_format` AS `content_format`,`v1_articles`.`source_url` AS `source_url`,`v1_articles`.`remark` AS `remark`,`v1_articles`.`tags` AS `tags`,`v1_articles`.`images` AS `images`,`v1_articles`.`brand_words` AS `brand_words`,`v1_articles`.`status` AS `status`,`v1_articles`.`audit_remark` AS `audit_remark`,`v1_articles`.`created_at` AS `created_at`,`v1_articles`.`updated_at` AS `updated_at`,`v1_articles`.`publish_mode` AS `publish_mode`,`v1_articles`.`scheduled_at` AS `scheduled_at`,`v1_articles`.`titles` AS `titles` from `v1_articles` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `audit_logs`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `audit_logs` AS select `v1_audit_logs`.`id` AS `id`,`v1_audit_logs`.`actor_id` AS `actor_id`,`v1_audit_logs`.`action` AS `action`,`v1_audit_logs`.`target_type` AS `target_type`,`v1_audit_logs`.`target_id` AS `target_id`,`v1_audit_logs`.`before` AS `before`,`v1_audit_logs`.`after` AS `after`,`v1_audit_logs`.`ip` AS `ip`,`v1_audit_logs`.`created_at` AS `created_at` from `v1_audit_logs` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `b2b_sites`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `b2b_sites` AS select `v1_b2b_sites`.`type_id` AS `type_id`,`v1_b2b_sites`.`name` AS `name`,`v1_b2b_sites`.`price_cents` AS `price_cents`,`v1_b2b_sites`.`note` AS `note`,`v1_b2b_sites`.`need_contact` AS `need_contact`,`v1_b2b_sites`.`need_area` AS `need_area` from `v1_b2b_sites` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `blacklists`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `blacklists` AS select `v1_blacklists`.`id` AS `id`,`v1_blacklists`.`user_id` AS `user_id`,`v1_blacklists`.`media_type` AS `media_type`,`v1_blacklists`.`media_id` AS `media_id`,`v1_blacklists`.`created_at` AS `created_at` from `v1_blacklists` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `cart_items`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `cart_items` AS select `v1_cart_items`.`id` AS `id`,`v1_cart_items`.`user_id` AS `user_id`,`v1_cart_items`.`media_type` AS `media_type`,`v1_cart_items`.`media_id` AS `media_id`,`v1_cart_items`.`publish_date` AS `publish_date`,`v1_cart_items`.`publish_type` AS `publish_type`,`v1_cart_items`.`opts` AS `opts`,`v1_cart_items`.`created_at` AS `created_at` from `v1_cart_items` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `contracts`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `contracts` AS select `v1_contracts`.`id` AS `id`,`v1_contracts`.`contract_no` AS `contract_no`,`v1_contracts`.`enterprise_id` AS `enterprise_id`,`v1_contracts`.`quotation_no` AS `quotation_no`,`v1_contracts`.`amount` AS `amount`,`v1_contracts`.`executed_amount` AS `executed_amount`,`v1_contracts`.`start_date` AS `start_date`,`v1_contracts`.`end_date` AS `end_date`,`v1_contracts`.`payment_terms` AS `payment_terms`,`v1_contracts`.`status` AS `status`,`v1_contracts`.`created_at` AS `created_at` from `v1_contracts` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `enterprises`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `enterprises` AS select `v1_enterprises`.`id` AS `id`,`v1_enterprises`.`user_id` AS `user_id`,`v1_enterprises`.`name` AS `name`,`v1_enterprises`.`license_no` AS `license_no`,`v1_enterprises`.`license_img` AS `license_img`,`v1_enterprises`.`bank_account` AS `bank_account`,`v1_enterprises`.`auth_status` AS `auth_status`,`v1_enterprises`.`credit_limit` AS `credit_limit`,`v1_enterprises`.`used_credit` AS `used_credit`,`v1_enterprises`.`payment_terms` AS `payment_terms`,`v1_enterprises`.`sales_owner` AS `sales_owner`,`v1_enterprises`.`created_at` AS `created_at` from `v1_enterprises` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `favorites`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `favorites` AS select `v1_favorites`.`id` AS `id`,`v1_favorites`.`user_id` AS `user_id`,`v1_favorites`.`media_type` AS `media_type`,`v1_favorites`.`media_id` AS `media_id`,`v1_favorites`.`created_at` AS `created_at` from `v1_favorites` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `inclusion_records`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `inclusion_records` AS select `v1_inclusion_records`.`id` AS `id`,`v1_inclusion_records`.`item_id` AS `item_id`,`v1_inclusion_records`.`engine` AS `engine`,`v1_inclusion_records`.`indexed` AS `indexed`,`v1_inclusion_records`.`checked_at` AS `checked_at`,`v1_inclusion_records`.`evidence_url` AS `evidence_url` from `v1_inclusion_records` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `income_records`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `income_records` AS select `v1_income_records`.`id` AS `id`,`v1_income_records`.`publisher_id` AS `publisher_id`,`v1_income_records`.`order_no` AS `order_no`,`v1_income_records`.`item_id` AS `item_id`,`v1_income_records`.`gross` AS `gross`,`v1_income_records`.`rate` AS `rate`,`v1_income_records`.`fee` AS `fee`,`v1_income_records`.`net` AS `net`,`v1_income_records`.`status` AS `status`,`v1_income_records`.`created_at` AS `created_at` from `v1_income_records` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `inquiries`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `inquiries` AS select `v1_inquiries`.`id` AS `id`,`v1_inquiries`.`inquiry_no` AS `inquiry_no`,`v1_inquiries`.`enterprise_id` AS `enterprise_id`,`v1_inquiries`.`demand` AS `demand`,`v1_inquiries`.`channel_types` AS `channel_types`,`v1_inquiries`.`budget` AS `budget`,`v1_inquiries`.`deadline` AS `deadline`,`v1_inquiries`.`status` AS `status`,`v1_inquiries`.`created_at` AS `created_at` from `v1_inquiries` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `invoices`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `invoices` AS select `v1_invoices`.`id` AS `id`,`v1_invoices`.`statement_no` AS `statement_no`,`v1_invoices`.`enterprise_id` AS `enterprise_id`,`v1_invoices`.`type` AS `type`,`v1_invoices`.`title` AS `title`,`v1_invoices`.`tax_no` AS `tax_no`,`v1_invoices`.`amount` AS `amount`,`v1_invoices`.`status` AS `status`,`v1_invoices`.`created_at` AS `created_at` from `v1_invoices` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `login_attempts`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `login_attempts` AS select `v1_login_attempts`.`id` AS `id`,`v1_login_attempts`.`mobile` AS `mobile`,`v1_login_attempts`.`ip` AS `ip`,`v1_login_attempts`.`ok` AS `ok`,`v1_login_attempts`.`created_at` AS `created_at` from `v1_login_attempts` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `media_categories`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `media_categories` AS select `v1_media_categories`.`id` AS `id`,`v1_media_categories`.`parent_id` AS `parent_id`,`v1_media_categories`.`name` AS `name`,`v1_media_categories`.`sort` AS `sort` from `v1_media_categories` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `media_fields`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `media_fields` AS select `v1_media_fields`.`media_type` AS `media_type`,`v1_media_fields`.`field_type` AS `field_type`,`v1_media_fields`.`field_id` AS `field_id`,`v1_media_fields`.`title` AS `title`,`v1_media_fields`.`rsort` AS `rsort` from `v1_media_fields` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `media_selfmedia`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `media_selfmedia` AS select `v1_media_selfmedia`.`id` AS `id`,`v1_media_selfmedia`.`name` AS `name`,`v1_media_selfmedia`.`platform` AS `platform`,`v1_media_selfmedia`.`account_url` AS `account_url`,`v1_media_selfmedia`.`category_id` AS `category_id`,`v1_media_selfmedia`.`followers` AS `followers`,`v1_media_selfmedia`.`avg_views` AS `avg_views`,`v1_media_selfmedia`.`engagement_rate` AS `engagement_rate`,`v1_media_selfmedia`.`domain_tags` AS `domain_tags`,`v1_media_selfmedia`.`price_direct` AS `price_direct`,`v1_media_selfmedia`.`price_repost` AS `price_repost`,`v1_media_selfmedia`.`price_original` AS `price_original`,`v1_media_selfmedia`.`need_review` AS `need_review`,`v1_media_selfmedia`.`daily_quota` AS `daily_quota`,`v1_media_selfmedia`.`status` AS `status`,`v1_media_selfmedia`.`created_at` AS `created_at`,`v1_media_selfmedia`.`publisher_id` AS `publisher_id`,`v1_media_selfmedia`.`enterprise_only` AS `enterprise_only`,`v1_media_selfmedia`.`cert_type` AS `cert_type`,`v1_media_selfmedia`.`video_ok` AS `video_ok`,`v1_media_selfmedia`.`ai_index` AS `ai_index`,`v1_media_selfmedia`.`night_ok` AS `night_ok`,`v1_media_selfmedia`.`holiday_ok` AS `holiday_ok`,`v1_media_selfmedia`.`recommend` AS `recommend`,`v1_media_selfmedia`.`turnaround_hours` AS `turnaround_hours`,`v1_media_selfmedia`.`order_rate` AS `order_rate`,`v1_media_selfmedia`.`upstream_id` AS `upstream_id`,`v1_media_selfmedia`.`cost_price` AS `cost_price`,`v1_media_selfmedia`.`case_link` AS `case_link`,`v1_media_selfmedia`.`accept_status` AS `accept_status`,`v1_media_selfmedia`.`f1` AS `f1`,`v1_media_selfmedia`.`f2` AS `f2`,`v1_media_selfmedia`.`f3` AS `f3`,`v1_media_selfmedia`.`f4` AS `f4`,`v1_media_selfmedia`.`f5` AS `f5`,`v1_media_selfmedia`.`f6` AS `f6`,`v1_media_selfmedia`.`f7` AS `f7`,`v1_media_selfmedia`.`f8` AS `f8`,`v1_media_selfmedia`.`f9` AS `f9`,`v1_media_selfmedia`.`upstream_update` AS `upstream_update`,`v1_media_selfmedia`.`sync_at` AS `sync_at`,`v1_media_selfmedia`.`price` AS `price`,`v1_media_selfmedia`.`remark` AS `remark`,`v1_media_selfmedia`.`f10` AS `f10`,`v1_media_selfmedia`.`f11` AS `f11`,`v1_media_selfmedia`.`f12` AS `f12` from `v1_media_selfmedia` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `media_sites`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `media_sites` AS select `v1_media_sites`.`id` AS `id`,`v1_media_sites`.`name` AS `name`,`v1_media_sites`.`domain` AS `domain`,`v1_media_sites`.`category_id` AS `category_id`,`v1_media_sites`.`portal` AS `portal`,`v1_media_sites`.`region` AS `region`,`v1_media_sites`.`need_record` AS `need_record`,`v1_media_sites`.`include_web` AS `include_web`,`v1_media_sites`.`include_info` AS `include_info`,`v1_media_sites`.`allow_url` AS `allow_url`,`v1_media_sites`.`allow_contact` AS `allow_contact`,`v1_media_sites`.`allow_homepage` AS `allow_homepage`,`v1_media_sites`.`allow_video` AS `allow_video`,`v1_media_sites`.`ai_index` AS `ai_index`,`v1_media_sites`.`publish_window` AS `publish_window`,`v1_media_sites`.`weekend_ok` AS `weekend_ok`,`v1_media_sites`.`url_weight` AS `url_weight`,`v1_media_sites`.`include_total` AS `include_total`,`v1_media_sites`.`ip_flow` AS `ip_flow`,`v1_media_sites`.`domain_age_days` AS `domain_age_days`,`v1_media_sites`.`turnaround_hours` AS `turnaround_hours`,`v1_media_sites`.`price` AS `price`,`v1_media_sites`.`price_api` AS `price_api`,`v1_media_sites`.`remark` AS `remark`,`v1_media_sites`.`status` AS `status`,`v1_media_sites`.`created_at` AS `created_at`,`v1_media_sites`.`publisher_id` AS `publisher_id`,`v1_media_sites`.`order_rate` AS `order_rate`,`v1_media_sites`.`special_tags` AS `special_tags`,`v1_media_sites`.`allow_sign` AS `allow_sign`,`v1_media_sites`.`whitelist_src` AS `whitelist_src`,`v1_media_sites`.`wechat_open` AS `wechat_open`,`v1_media_sites`.`with_read` AS `with_read`,`v1_media_sites`.`no_disclaimer` AS `no_disclaimer`,`v1_media_sites`.`holiday_ok` AS `holiday_ok`,`v1_media_sites`.`night_ok` AS `night_ok`,`v1_media_sites`.`daily_quota` AS `daily_quota`,`v1_media_sites`.`upstream_id` AS `upstream_id`,`v1_media_sites`.`cost_price` AS `cost_price`,`v1_media_sites`.`case_link` AS `case_link`,`v1_media_sites`.`accept_status` AS `accept_status`,`v1_media_sites`.`f1` AS `f1`,`v1_media_sites`.`f2` AS `f2`,`v1_media_sites`.`f3` AS `f3`,`v1_media_sites`.`f4` AS `f4`,`v1_media_sites`.`f5` AS `f5`,`v1_media_sites`.`f6` AS `f6`,`v1_media_sites`.`f7` AS `f7`,`v1_media_sites`.`f8` AS `f8`,`v1_media_sites`.`f9` AS `f9`,`v1_media_sites`.`upstream_update` AS `upstream_update`,`v1_media_sites`.`sync_at` AS `sync_at`,`v1_media_sites`.`f10` AS `f10`,`v1_media_sites`.`f11` AS `f11`,`v1_media_sites`.`f12` AS `f12` from `v1_media_sites` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `media_slots`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `media_slots` AS select `v1_media_slots`.`id` AS `id`,`v1_media_slots`.`media_type` AS `media_type`,`v1_media_slots`.`media_id` AS `media_id`,`v1_media_slots`.`date` AS `date`,`v1_media_slots`.`slot` AS `slot`,`v1_media_slots`.`quota` AS `quota`,`v1_media_slots`.`used` AS `used`,`v1_media_slots`.`price_override` AS `price_override` from `v1_media_slots` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `order_items`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `order_items` AS select `v1_order_items`.`id` AS `id`,`v1_order_items`.`order_no` AS `order_no`,`v1_order_items`.`media_type` AS `media_type`,`v1_order_items`.`media_id` AS `media_id`,`v1_order_items`.`media_name` AS `media_name`,`v1_order_items`.`publish_type` AS `publish_type`,`v1_order_items`.`price_retail` AS `price_retail`,`v1_order_items`.`price_final` AS `price_final`,`v1_order_items`.`publish_date` AS `publish_date`,`v1_order_items`.`status` AS `status`,`v1_order_items`.`publish_url` AS `publish_url`,`v1_order_items`.`screenshot_url` AS `screenshot_url`,`v1_order_items`.`published_at` AS `published_at`,`v1_order_items`.`reject_reason` AS `reject_reason`,`v1_order_items`.`created_at` AS `created_at`,`v1_order_items`.`scheduled_at` AS `scheduled_at`,`v1_order_items`.`options` AS `options` from `v1_order_items` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `orders`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `orders` AS select `v1_orders`.`id` AS `id`,`v1_orders`.`order_no` AS `order_no`,`v1_orders`.`user_id` AS `user_id`,`v1_orders`.`article_id` AS `article_id`,`v1_orders`.`sale_mode` AS `sale_mode`,`v1_orders`.`amount` AS `amount`,`v1_orders`.`pay_method` AS `pay_method`,`v1_orders`.`status` AS `status`,`v1_orders`.`contract_no` AS `contract_no`,`v1_orders`.`po_no` AS `po_no`,`v1_orders`.`request_id` AS `request_id`,`v1_orders`.`paid_at` AS `paid_at`,`v1_orders`.`created_at` AS `created_at`,`v1_orders`.`publish_mode` AS `publish_mode`,`v1_orders`.`upstream_nid` AS `upstream_nid`,`v1_orders`.`upstream_type` AS `upstream_type`,`v1_orders`.`rejection_info` AS `rejection_info`,`v1_orders`.`refund_info` AS `refund_info`,`v1_orders`.`rewrite_info` AS `rewrite_info`,`v1_orders`.`is_refund` AS `is_refund`,`v1_orders`.`refund_at` AS `refund_at`,`v1_orders`.`express` AS `express`,`v1_orders`.`scheduled_at` AS `scheduled_at`,`v1_orders`.`tag` AS `tag`,`v1_orders`.`b2b_opts` AS `b2b_opts`,`v1_orders`.`push_error` AS `push_error`,`v1_orders`.`published_at` AS `published_at`,`v1_orders`.`publish_url` AS `publish_url`,`v1_orders`.`rejected_at` AS `rejected_at`,`v1_orders`.`batch_no` AS `batch_no` from `v1_orders` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `price_rules`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `price_rules` AS select `v1_price_rules`.`id` AS `id`,`v1_price_rules`.`scope_type` AS `scope_type`,`v1_price_rules`.`scope_id` AS `scope_id`,`v1_price_rules`.`media_type` AS `media_type`,`v1_price_rules`.`media_id` AS `media_id`,`v1_price_rules`.`price` AS `price`,`v1_price_rules`.`valid_from` AS `valid_from`,`v1_price_rules`.`valid_to` AS `valid_to` from `v1_price_rules` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `publish_metrics`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `publish_metrics` AS select `v1_publish_metrics`.`id` AS `id`,`v1_publish_metrics`.`item_id` AS `item_id`,`v1_publish_metrics`.`phase` AS `phase`,`v1_publish_metrics`.`views` AS `views`,`v1_publish_metrics`.`likes` AS `likes`,`v1_publish_metrics`.`comments` AS `comments`,`v1_publish_metrics`.`shares` AS `shares`,`v1_publish_metrics`.`captured_at` AS `captured_at` from `v1_publish_metrics` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `publisher_profiles`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `publisher_profiles` AS select `v1_publisher_profiles`.`id` AS `id`,`v1_publisher_profiles`.`user_id` AS `user_id`,`v1_publisher_profiles`.`name` AS `name`,`v1_publisher_profiles`.`contact` AS `contact`,`v1_publisher_profiles`.`settle_rate` AS `settle_rate`,`v1_publisher_profiles`.`auth_status` AS `auth_status`,`v1_publisher_profiles`.`created_at` AS `created_at`,`v1_publisher_profiles`.`updated_at` AS `updated_at` from `v1_publisher_profiles` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `publisher_resources`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `publisher_resources` AS select `v1_publisher_resources`.`id` AS `id`,`v1_publisher_resources`.`publisher_id` AS `publisher_id`,`v1_publisher_resources`.`media_type` AS `media_type`,`v1_publisher_resources`.`media_id` AS `media_id`,`v1_publisher_resources`.`name` AS `name`,`v1_publisher_resources`.`platform` AS `platform`,`v1_publisher_resources`.`domain` AS `domain`,`v1_publisher_resources`.`region` AS `region`,`v1_publisher_resources`.`price` AS `price`,`v1_publisher_resources`.`price_direct` AS `price_direct`,`v1_publisher_resources`.`price_repost` AS `price_repost`,`v1_publisher_resources`.`daily_quota` AS `daily_quota`,`v1_publisher_resources`.`turnaround_hours` AS `turnaround_hours`,`v1_publisher_resources`.`include_web` AS `include_web`,`v1_publisher_resources`.`remark` AS `remark`,`v1_publisher_resources`.`status` AS `status`,`v1_publisher_resources`.`reject_reason` AS `reject_reason`,`v1_publisher_resources`.`created_at` AS `created_at`,`v1_publisher_resources`.`updated_at` AS `updated_at` from `v1_publisher_resources` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `quotations`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `quotations` AS select `v1_quotations`.`id` AS `id`,`v1_quotations`.`quotation_no` AS `quotation_no`,`v1_quotations`.`inquiry_id` AS `inquiry_id`,`v1_quotations`.`version` AS `version`,`v1_quotations`.`total` AS `total`,`v1_quotations`.`discount_rate` AS `discount_rate`,`v1_quotations`.`valid_until` AS `valid_until`,`v1_quotations`.`approval_status` AS `approval_status`,`v1_quotations`.`remark` AS `remark`,`v1_quotations`.`created_at` AS `created_at` from `v1_quotations` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `statements`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `statements` AS select `v1_statements`.`id` AS `id`,`v1_statements`.`statement_no` AS `statement_no`,`v1_statements`.`enterprise_id` AS `enterprise_id`,`v1_statements`.`contract_no` AS `contract_no`,`v1_statements`.`month` AS `month`,`v1_statements`.`total` AS `total`,`v1_statements`.`unpaid` AS `unpaid`,`v1_statements`.`status` AS `status`,`v1_statements`.`created_at` AS `created_at` from `v1_statements` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `upstream_calls`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `upstream_calls` AS select `v1_upstream_calls`.`id` AS `id`,`v1_upstream_calls`.`ts` AS `ts`,`v1_upstream_calls`.`endpoint` AS `endpoint`,`v1_upstream_calls`.`req` AS `req`,`v1_upstream_calls`.`resp` AS `resp`,`v1_upstream_calls`.`code` AS `code`,`v1_upstream_calls`.`ms` AS `ms` from `v1_upstream_calls` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `users`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `users` AS select `v1_users`.`id` AS `id`,`v1_users`.`mobile` AS `mobile`,`v1_users`.`password_hash` AS `password_hash`,`v1_users`.`nickname` AS `nickname`,`v1_users`.`role` AS `role`,`v1_users`.`level` AS `level`,`v1_users`.`company` AS `company`,`v1_users`.`status` AS `status`,`v1_users`.`balance` AS `balance`,`v1_users`.`frozen` AS `frozen`,`v1_users`.`created_at` AS `created_at`,`v1_users`.`updated_at` AS `updated_at` from `v1_users` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `wallet_transactions`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `wallet_transactions` AS select `v1_wallet_transactions`.`id` AS `id`,`v1_wallet_transactions`.`user_id` AS `user_id`,`v1_wallet_transactions`.`type` AS `type`,`v1_wallet_transactions`.`amount` AS `amount`,`v1_wallet_transactions`.`balance_after` AS `balance_after`,`v1_wallet_transactions`.`biz_type` AS `biz_type`,`v1_wallet_transactions`.`biz_no` AS `biz_no`,`v1_wallet_transactions`.`remark` AS `remark`,`v1_wallet_transactions`.`created_at` AS `created_at` from `v1_wallet_transactions` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!50001 DROP VIEW IF EXISTS `withdrawals`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8 */;
/*!50001 SET character_set_results     = utf8 */;
/*!50001 SET collation_connection      = utf8_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`geo_jishifa_com`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `withdrawals` AS select `v1_withdrawals`.`id` AS `id`,`v1_withdrawals`.`publisher_id` AS `publisher_id`,`v1_withdrawals`.`amount` AS `amount`,`v1_withdrawals`.`fee` AS `fee`,`v1_withdrawals`.`net` AS `net`,`v1_withdrawals`.`status` AS `status`,`v1_withdrawals`.`remark` AS `remark`,`v1_withdrawals`.`created_at` AS `created_at`,`v1_withdrawals`.`updated_at` AS `updated_at` from `v1_withdrawals` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

