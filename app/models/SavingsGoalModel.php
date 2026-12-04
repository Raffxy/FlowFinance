<?php

/**
 * FlowFinance Model - Savings Goal
 */

require_once __DIR__ . '/../../core/Model.php';

class SavingsGoalModel extends Model
{
    protected string $table = 'savings_goals';

    public function getForUser(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM `savings_goals` WHERE `user_id` = ? ORDER BY `created_at` DESC",
            [$userId]
        );
    }

    public function findForUser(int $id, int $userId): array|false
    {
        return $this->db->fetch(
            "SELECT * FROM `savings_goals` WHERE `id` = ? AND `user_id` = ?",
            [$id, $userId]
        );
    }

    public function addProgress(int $goalId, int $userId, float $amount, string $note = '', string $type = 'deposit'): void
    {
        $this->db->beginTransaction();
        try {
            // Add history
            $this->db->insert(
                "INSERT INTO `savings_histories` (`goal_id`, `user_id`, `amount`, `note`, `type`) VALUES (?, ?, ?, ?, ?)",
                [$goalId, $userId, $amount, $note, $type]
            );

            // Update current amount
            if ($type === 'deposit') {
                $this->db->execute(
                    "UPDATE `savings_goals` SET `current_amount` = `current_amount` + ? WHERE `id` = ?",
                    [$amount, $goalId]
                );
            } else {
                $this->db->execute(
                    "UPDATE `savings_goals` SET `current_amount` = GREATEST(0, `current_amount` - ?) WHERE `id` = ?",
                    [$amount, $goalId]
                );
            }

            // Check if goal reached
            $goal = $this->find($goalId);
            if ($goal && $goal['current_amount'] >= $goal['target_amount']) {
                $this->db->execute(
                    "UPDATE `savings_goals` SET `status` = 'completed' WHERE `id` = ?",
                    [$goalId]
                );
            }

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function getHistory(int $goalId, int $limit = 20): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM `savings_histories` WHERE `goal_id` = ? ORDER BY `created_at` DESC LIMIT ?",
            [$goalId, $limit]
        );
    }

    public function getTotalSaved(int $userId): float
    {
        $row = $this->db->fetch(
            "SELECT SUM(`current_amount`) as total FROM `savings_goals` WHERE `user_id` = ?",
            [$userId]
        );
        return (float) ($row['total'] ?? 0);
    }
}
