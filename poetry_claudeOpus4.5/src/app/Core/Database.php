<?php
namespace App\Core;

use PDO;
use PDOException;

/**
 * Клас для роботи з базою даних (Singleton)
 */
class Database
{
    private static ? PDO $instance = null;
    private static array $config = [];
    
    /**
     * Приватний конструктор (Singleton)
     */
    private function __construct() {}
    
    /**
     * Ініціалізація конфігурації БД
     */
    public static function initialize(array $config): void
    {
        self::$config = $config;
    }
    
    /**
     * Отримання екземпляру PDO
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            try {
                $dsn = sprintf(
                    'mysql:host=%s;dbname=%s;charset=%s',
                    self::$config['host'],
                    self::$config['database'],
                    self::$config['charset']
                );
                
                self::$instance = new PDO(
                    $dsn,
                    self::$config['username'],
                    self::$config['password'],
                    self::$config['options']
                );
            } catch (PDOException $e) {
                die('Помилка підключення до бази даних: ' . $e->getMessage());
            }
        }
        
        return self::$instance;
    }
    
    /**
     * Виконання запиту з параметрами
     */
    public static function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    
    /**
     * Отримання останнього вставленого ID
     */
    public static function lastInsertId(): string
    {
        return self::getInstance()->lastInsertId();
    }
}