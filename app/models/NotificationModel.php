<?php

/**
 * FlowFinance Model - Notification
 */

require_once __DIR__ . '/../../core/Model.php';

class NotificationModel extends Model
{
    protected string $table = 'notifications';

    public function getForUser(int $userId, int $limit = 20): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM `notifications` WHERE `user_id` = ? ORDER BY `created_at` DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    public function countUnread(int $userId): int
    {
        $row = $this->db->fetch(
            "SELECT COUNT(*) as cnt FROM `notifications` WHERE `user_id` = ? AND `is_read` = 0",
            [$userId]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    public function markAllRead(int $userId): void
    {
        $this->db->execute(
            "UPDATE `notifications` SET `is_read` = 1 WHERE `user_id` = ?",
            [$userId]
        );
    }

    public function createNotification(int $userId, string $type, string $title, string $message, array $data = []): string|false
    {
        $id = $this->db->insert(
            "INSERT INTO `notifications` (`user_id`, `type`, `title`, `message`, `data`) VALUES (?, ?, ?, ?, ?)",
            [$userId, $type, $title, $message, !empty($data) ? json_encode($data) : null]
        );

        // Send to Telegram if connected
        $user = $this->db->fetch("SELECT telegram_chat_id FROM users WHERE id = ?", [$userId]);
        if ($user && !empty($user['telegram_chat_id'])) {
            require_once __DIR__ . '/../controllers/TelegramController.php';
            
            $icon = '🔔';
            if ($type === 'limit_reached') $icon = '🚨';
            elseif ($type === 'limit_warning') $icon = '⚠️';
            elseif ($type === 'savings_completed') $icon = '🎉';

            $telegramMsg = "{$icon} *{$title}*\n\n{$message}\n\n_FlowFinance Notification_";
            TelegramController::send($user['telegram_chat_id'], $telegramMsg);
        }

        return $id;
    }
}
