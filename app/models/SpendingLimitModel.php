<?php

/**
 * FlowFinance Model - Spending Limit
 */

require_once __DIR__ . '/../../core/Model.php';

class SpendingLimitModel extends Model
{
    protected string $table = 'spending_limits';

    public function getForUser(int $userId, ?int $month = null, ?int $year = null): array
    {
        $month = $month ?? (int) date('m');
        $year  = $year  ?? (int) date('Y');
        return $this->db->fetchAll(
            "SELECT * FROM `spending_limits`
             WHERE `user_id` = ? AND (
                 (`period` = 'monthly' AND `month` = ? AND `year` = ?)
                 OR `period` IN ('weekly', 'daily')
             )
             ORDER BY `created_at` DESC",
            [$userId, $month, $year]
        );
    }

    public function findForUser(int $id, int $userId): array|false
    {
        return $this->db->fetch(
            "SELECT * FROM `spending_limits` WHERE `id` = ? AND `user_id` = ?",
            [$id, $userId]
        );
    }

    public function findByCategory(int $userId, string $category, int $month, int $year): array|false
    {
        return $this->db->fetch(
            "SELECT * FROM `spending_limits`
             WHERE `user_id` = ? AND `category` = ? AND `period` = 'monthly' AND `month` = ? AND `year` = ?",
            [$userId, $category, $month, $year]
        );
    }

    public function markNotified(int $id, string $level): void
    {
        $field = $level === '80' ? 'notified_80' : 'notified_100';
        $this->db->execute(
            "UPDATE `spending_limits` SET `{$field}` = 1 WHERE `id` = ?",
            [$id]
        );
    }

    /**
     * Reset monthly notifications for a new month
     */
    public function resetNotifications(int $userId, int $month, int $year): void
    {
        $this->db->execute(
            "UPDATE `spending_limits` SET `notified_80` = 0, `notified_100` = 0
             WHERE `user_id` = ? AND `month` = ? AND `year` = ?",
            [$userId, $month, $year]
        );
    }
}
