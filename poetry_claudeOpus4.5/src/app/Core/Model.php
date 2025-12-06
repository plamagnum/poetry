<?php
namespace App\Core;

/**
 * Базовий клас моделі
 */
abstract class Model
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';
    
    /**
     * Отримати всі записи
     */
    public static function all(string $orderBy = 'id', string $order = 'ASC'): array
    {
        $sql = sprintf('SELECT * FROM %s ORDER BY %s %s', static::$table, $orderBy, $order);
        return Database::query($sql)->fetchAll();
    }
    
    /**
     * Знайти запис за ID
     */
    public static function find(int $id): ?array
    {
        $sql = sprintf('SELECT * FROM %s WHERE %s = ? ', static::$table, static::$primaryKey);
        $result = Database::query($sql, [$id])->fetch();
        return $result ?: null;
    }
    
    /**
     * Знайти записи за умовою
     */
    public static function where(string $column, $value, string $orderBy = 'id', string $order = 'ASC'): array
    {
        $sql = sprintf('SELECT * FROM %s WHERE %s = ? ORDER BY %s %s', static::$table, $column, $orderBy, $order);
        return Database::query($sql, [$value])->fetchAll();
    }
    
    /**
     * Знайти один запис за умовою
     */
    public static function findWhere(string $column, $value): ?array
    {
        $sql = sprintf('SELECT * FROM %s WHERE %s = ? LIMIT 1', static::$table, $column);
        $result = Database::query($sql, [$value])->fetch();
        return $result ?: null;
    }
    
    /**
     * Створити новий запис
     */
    public static function create(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = sprintf('INSERT INTO %s (%s) VALUES (%s)', static::$table, $columns, $placeholders);
        Database::query($sql, array_values($data));
        
        return (int) Database::lastInsertId();
    }
    
    /**
     * Оновити запис
     */
    public static function update(int $id, array $data): bool
    {
        $setParts = [];
        foreach (array_keys($data) as $column) {
            $setParts[] = "$column = ?";
        }
        $setString = implode(', ', $setParts);
        
        $sql = sprintf('UPDATE %s SET %s WHERE %s = ? ', static::$table, $setString, static::$primaryKey);
        $params = array_values($data);
        $params[] = $id;
        
        Database::query($sql, $params);
        return true;
    }
    
    /**
     * Видалити запис
     */
    public static function delete(int $id): bool
    {
        $sql = sprintf('DELETE FROM %s WHERE %s = ?', static::$table, static::$primaryKey);
        Database::query($sql, [$id]);
        return true;
    }
    
    /**
     * Підрахунок записів
     */
    public static function count(string $column = null, $value = null): int
    {
        if ($column && $value !== null) {
            $sql = sprintf('SELECT COUNT(*) as count FROM %s WHERE %s = ?', static::$table, $column);
            $result = Database::query($sql, [$value])->fetch();
        } else {
            $sql = sprintf('SELECT COUNT(*) as count FROM %s', static::$table);
            $result = Database::query($sql)->fetch();
        }
        
        return (int) $result['count'];
    }
}