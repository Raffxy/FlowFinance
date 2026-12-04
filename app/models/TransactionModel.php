<?php

/**
 * FlowFinance Model - Transaction
 */

require_once __DIR__ . '/../../core/Model.php';

class TransactionModel extends Model
{
    protected string $table = 'transactions';

    /**
     * Get paginated transactions for user with optional filters
     */
    public function getFiltered(int $userId, array $filters = [], int $limit = 15, int $offset = 0): array
    {
        $sql    = "SELECT * FROM `transactions` WHERE `user_id` = ?";
        $params = [$userId];

        if (!empty($filters['type'])) {
            $sql     .= " AND `type` = ?";
            $params[] = $filters['type'];
        }
        if (!empty($filters['category'])) {
            $sql     .= " AND `category` = ?";
            $params[] = $filters['category'];
        }
        if (!empty($filters['date_from'])) {
            $sql     .= " AND `transaction_date` >= ?";
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $sql     .= " AND `transaction_date` <= ?";
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['search'])) {
            $sql     .= " AND (`description` LIKE ? OR `category` LIKE ?)";
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY `transaction_date` DESC, `created_at` DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Count filtered transactions
     */
    public function countFiltered(int $userId, array $filters = []): int
    {
        $sql    = "SELECT COUNT(*) as cnt FROM `transactions` WHERE `user_id` = ?";
        $params = [$userId];

        if (!empty($filters['type'])) {
            $sql     .= " AND `type` = ?";
            $params[] = $filters['type'];
        }
        if (!empty($filters['category'])) {
            $sql     .= " AND `category` = ?";
            $params[] = $filters['category'];
        }
        if (!empty($filters['date_from'])) {
            $sql     .= " AND `transaction_date` >= ?";
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $sql     .= " AND `transaction_date` <= ?";
            $params[] = $filters['date_to'];
        }

        $row = $this->db->fetch($sql, $params);
        return (int) ($row['cnt'] ?? 0);
    }

    /**
     * Get monthly summary (income, expense)
     */
    public function getMonthlySummary(int $userId, int $month, int $year): array
    {
        $row = $this->db->fetch(
            "SELECT
                SUM(CASE WHEN type='income' THEN amount ELSE 0 END) as total_income,
                SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) as total_expense
             FROM `transactions`
             WHERE `user_id` = ? AND MONTH(`transaction_date`) = ? AND YEAR(`transaction_date`) = ?",
            [$userId, $month, $year]
        );
        return [
            'income'  => (float) ($row['total_income'] ?? 0),
            'expense' => (float) ($row['total_expense'] ?? 0),
        ];
    }

    /**
     * Get last 6 months data for chart
     */
    public function getLast6MonthsChart(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT
                DATE_FORMAT(`transaction_date`, '%Y-%m') as month_key,
                DATE_FORMAT(`transaction_date`, '%b %Y') as month_label,
                SUM(CASE WHEN type='income' THEN amount ELSE 0 END) as income,
                SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) as expense
             FROM `transactions`
             WHERE `user_id` = ? AND `transaction_date` >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
             GROUP BY month_key, month_label
             ORDER BY month_key ASC",
            [$userId]
        );
    }

    /**
     * Get expense by category for current month
     */
    public function getExpenseByCategory(int $userId, int $month, int $year): array
    {
        return $this->db->fetchAll(
            "SELECT `category`, SUM(`amount`) as total
             FROM `transactions`
             WHERE `user_id` = ? AND `type` = 'expense'
               AND MONTH(`transaction_date`) = ? AND YEAR(`transaction_date`) = ?
             GROUP BY `category`
             ORDER BY total DESC",
            [$userId, $month, $year]
        );
    }

    /**
     * Get recent transactions
     */
    public function getRecent(int $userId, int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM `transactions` WHERE `user_id` = ?
             ORDER BY `transaction_date` DESC, `created_at` DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Get total balance (income - expense) for user
     */
    public function getTotalBalance(int $userId): float
    {
        $row = $this->db->fetch(
            "SELECT
                SUM(CASE WHEN type='income' THEN amount ELSE -amount END) as balance
             FROM `transactions` WHERE `user_id` = ?",
            [$userId]
        );
        return (float) ($row['balance'] ?? 0);
    }

    /**
     * Get spending by category for a period (for limit checks)
     */
    public function getCategorySpending(int $userId, string $category, int $month, int $year): float
    {
        $row = $this->db->fetch(
            "SELECT SUM(amount) as total FROM `transactions`
             WHERE `user_id` = ? AND `type` = 'expense' AND `category` = ?
               AND MONTH(`transaction_date`) = ? AND YEAR(`transaction_date`) = ?",
            [$userId, $category, $month, $year]
        );
        return (float) ($row['total'] ?? 0);
    }

    /**
     * Verify transaction belongs to user
     */
    public function findForUser(int $id, int $userId): array|false
    {
        return $this->db->fetch(
            "SELECT * FROM `transactions` WHERE `id` = ? AND `user_id` = ?",
            [$id, $userId]
        );
    }

    /**
     * Get all transactions (admin)
     */
    public function getAllAdmin(int $limit = 50, int $offset = 0): array
    {
        return $this->db->fetchAll(
            "SELECT t.*, u.name as user_name, u.email as user_email
             FROM `transactions` t
             JOIN `users` u ON t.user_id = u.id
             ORDER BY t.created_at DESC
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }
}
