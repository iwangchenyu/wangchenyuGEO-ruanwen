-- 资源主改价留痕：谁在什么时候把价格/配额/时效改成了多少
-- 2026-11-24

CREATE TABLE IF NOT EXISTS jf_pub_price_logs (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  resource_id bigint(20) unsigned NOT NULL,
  publisher_id bigint(20) unsigned NOT NULL,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0 COMMENT '操作人 jf_users.id',
  old_price_cent bigint(20) NOT NULL DEFAULT 0,
  new_price_cent bigint(20) NOT NULL DEFAULT 0,
  old_quota int(11) NOT NULL DEFAULT 0,
  new_quota int(11) NOT NULL DEFAULT 0,
  old_hours int(11) NOT NULL DEFAULT 0,
  new_hours int(11) NOT NULL DEFAULT 0,
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY k_res (resource_id),
  KEY k_pub (publisher_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;