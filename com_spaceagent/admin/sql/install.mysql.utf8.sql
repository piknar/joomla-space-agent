CREATE TABLE IF NOT EXISTS `#__spaceagent_instances` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(100) NOT NULL DEFAULT 'default',
  `space_path` VARCHAR(255) DEFAULT NULL,
  `server_url` VARCHAR(255) DEFAULT NULL,
  `config` JSON,
  `state` TINYINT DEFAULT 1,
  `created` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `modified` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `idx_user_name` (`user_id`, `name`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_state` (`state`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__spaceagent_logs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `instance_id` INT UNSIGNED DEFAULT NULL,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `action` VARCHAR(50) DEFAULT NULL,
  `details` JSON,
  `created` DATETIME DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_instance_id` (`instance_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_action` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
