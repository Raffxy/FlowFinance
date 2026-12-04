<?php

/**
 * FlowFinance Model - User
 */

require_once __DIR__ . '/../../core/Model.php';

class UserModel extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): array|false
    {
        return $this->db->fetch("SELECT * FROM `users` WHERE `email` = ? LIMIT 1", [$email]);
    }

    public function findByRememberToken(string $token): array|false
    {
        return $this->db->fetch("SELECT * FROM `users` WHERE `remember_token` = ? LIMIT 1", [$token]);
    }

    public function findByResetToken(string $token): array|false
    {
        return $this->db->fetch(
            "SELECT * FROM `users` WHERE `reset_token` = ? AND `reset_token_expires` > NOW() LIMIT 1",
            [$token]
        );
    }

    public function updateLastLogin(int $userId): void
    {
        $this->db->execute("UPDATE `users` SET `last_login` = NOW() WHERE `id` = ?", [$userId]);
    }

    public function getAllUsers(int $limit = 50, int $offset = 0): array
    {
        return $this->db->fetchAll(
            "SELECT id, name, email, role, telegram_connected, last_login, is_active, created_at
             FROM `users` ORDER BY `created_at` DESC LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    public function getStats(): array
    {
        $row = $this->db->fetch(
            "SELECT
                COUNT(*) as total,
                SUM(role = 'admin') as admins,
                SUM(is_active = 1) as active,
                SUM(telegram_connected = 1) as telegram
             FROM `users`"
        );
        return $row ?: [];
    }
}
