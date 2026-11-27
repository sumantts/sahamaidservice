ALTER TABLE `whatsapp_context`
ADD COLUMN `read_unread` enum('0','1') COLLATE utf8mb4_general_ci NOT NULL DEFAULT '1' AFTER `started_at`;
