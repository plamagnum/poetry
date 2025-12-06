<?php
namespace App\Models;

use App\Core\Model;

/**
 * Модель адміністратора
 */
class Admin extends Model
{
    protected static string $table = 'admins';
    
    /**
     * Аутентифікація адміністратора
     */
    public static function authenticate(string $username, string $password): ? array
    {
        $admin = self::findWhere('username', $username);
        
        if ($admin && password_verify($password, $admin['password_hash'])) {
            return $admin;
        }
        
        return null;
    }
    
    /**
     * Створення нового адміністратора
     */
    public static function createAdmin(string $username, string $password): int
    {
        return self::create([
            'username' => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT)
        ]);
    }
}