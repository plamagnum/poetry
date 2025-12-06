<?php
namespace App\Models;

use App\Core\Model;

/**
 * Модель книги
 */
class Book extends Model
{
    protected static string $table = 'books';
    
    /**
     * Отримати томи книги
     */
    public static function getVolumes(int $bookId): array
    {
        return Volume::where('book_id', $bookId, 'volume_number', 'ASC');
    }
    
    /**
     * Підрахувати кількість томів
     */
    public static function volumesCount(int $bookId): int
    {
        return Volume::count('book_id', $bookId);
    }
}