<?php

/**
 * FlowFinance Core - Base Model
 */

abstract class Model
{
    protected Database $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find by primary key
     */
    public function find(int $id): array|false
    {
        return $this->db->fetch(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?",
            [$id]
        );
    }

    /**
     * Find all rows
     */
    public function all(string $orderBy = ''): array
    {
        $sql = "SELECT * FROM `{$this->table}`";
        if ($orderBy) $sql .= " ORDER BY {$orderBy}";
        return $this->db->fetchAll($sql);
    }

    /**
     * Find by condition
     */
    public function findWhere(array $conditions, string $operator = 'AND'): array
    {
        $clauses = [];
        $params  = [];
        foreach ($conditions as $col => $val) {
            $clauses[] = "`{$col}` = ?";
            $params[]  = $val;
        }
        $where = implode(" {$operator} ", $clauses);
        return $this->db->fetchAll("SELECT * FROM `{$this->table}` WHERE {$where}", $params);
    }

    /**
     * Find single row by condition
     */
    public function findOneWhere(array $conditions, string $operator = 'AND'): array|false
    {
        $clauses = [];
        $params  = [];
        foreach ($conditions as $col => $val) {
            $clauses[] = "`{$col}` = ?";
            $params[]  = $val;
        }
        $where = implode(" {$operator} ", $clauses);
        return $this->db->fetch("SELECT * FROM `{$this->table}` WHERE {$where} LIMIT 1", $params);
    }

    /**
     * Create new record
     */
    public function create(array $data): string|false
    {
        $cols   = implode('`, `', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql    = "INSERT INTO `{$this->table}` (`{$cols}`) VALUES ({$placeholders})";
        return $this->db->insert($sql, array_values($data));
    }

    /**
     * Update record
     */
    public function update(int $id, array $data): int
    {
        $sets   = implode(' = ?, ', array_map(fn($col) => "`{$col}`", array_keys($data))) . ' = ?';
        $params = array_values($data);
        $params[] = $id;
        return $this->db->execute(
            "UPDATE `{$this->table}` SET {$sets} WHERE `{$this->primaryKey}` = ?",
            $params
        );
    }

    /**
     * Delete record
     */
    public function delete(int $id): int
    {
        return $this->db->execute(
            "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?",
            [$id]
        );
    }

    /**
     * Count rows
     */
    public function count(array $conditions = []): int
    {
        if (empty($conditions)) {
            $row = $this->db->fetch("SELECT COUNT(*) as cnt FROM `{$this->table}`");
        } else {
            $clauses = [];
            $params  = [];
            foreach ($conditions as $col => $val) {
                $clauses[] = "`{$col}` = ?";
                $params[]  = $val;
            }
            $where = implode(' AND ', $clauses);
            $row   = $this->db->fetch("SELECT COUNT(*) as cnt FROM `{$this->table}` WHERE {$where}", $params);
        }
        return (int) ($row['cnt'] ?? 0);
    }
}
