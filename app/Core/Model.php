<?php

namespace App\Core;

use PDO;

abstract class Model
{
    protected static string $table;
    protected static string $primaryKey = 'id';

    private const ALLOWED_OPERATORS = ['=', '!=', '<', '<=', '>', '>=', '<>', 'LIKE'];

    protected static function db(): PDO
    {
        return Database::connection();
    }

    public static function find(int $id): ?array
    {
        $stmt = static::db()->prepare('SELECT * FROM ' . static::$table . ' WHERE ' . static::$primaryKey . ' = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function all(?string $orderBy = null): array
    {
        $sql = 'SELECT * FROM ' . static::$table;
        if ($orderBy) {
            // Only allow simple "column [ASC|DESC]" values, never raw input.
            if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*(\s+(ASC|DESC))?$/i', $orderBy)) {
                throw new \InvalidArgumentException('Invalid orderBy expression');
            }
            $sql .= ' ORDER BY ' . $orderBy;
        }
        return static::db()->query($sql)->fetchAll();
    }

    public static function where(string $column, string $operator, mixed $value = null): array
    {
        // where('status', 'approved') shorthand for '='
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }

        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $column)) {
            throw new \InvalidArgumentException('Invalid column name');
        }
        if (!in_array(strtoupper($operator), self::ALLOWED_OPERATORS, true)) {
            throw new \InvalidArgumentException('Invalid operator');
        }

        $stmt = static::db()->prepare('SELECT * FROM ' . static::$table . " WHERE {$column} {$operator} ?");
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }

    public static function insert(array $data): int
    {
        $columns = array_keys($data);
        $placeholders = array_map(fn($c) => ":$c", $columns);
        $sql = 'INSERT INTO ' . static::$table . ' (' . implode(',', $columns) . ') VALUES (' . implode(',', $placeholders) . ')';
        $stmt = static::db()->prepare($sql);
        $stmt->execute($data);
        return (int) static::db()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $set = implode(',', array_map(fn($c) => "$c = :$c", array_keys($data)));
        $data[static::$primaryKey] = $id;
        $sql = 'UPDATE ' . static::$table . " SET {$set} WHERE " . static::$primaryKey . ' = :' . static::$primaryKey;
        return static::db()->prepare($sql)->execute($data);
    }

    public static function delete(int $id, bool $soft = true): bool
    {
        if ($soft) {
            return static::update($id, ['deleted_at' => date('Y-m-d H:i:s')]);
        }
        $stmt = static::db()->prepare('DELETE FROM ' . static::$table . ' WHERE ' . static::$primaryKey . ' = ?');
        return $stmt->execute([$id]);
    }
}
