<?php
namespace App\Models;

use App\Core\Model;

/**
 * Модель тому
 */
class Volume extends Model
{
    protected static string $table = 'volumes';
    
    /**
     * Отримати книгу тому
     */
    public static function getBook(int $volumeId): ?array
    {
        $volume = self::find($volumeId);
        if ($volume) {
            return Book::find($volume['book_id']);
        }
        return null;
    }
    
    /**
     * Отримати збірки тому
     */
    public static function getCollections(int $volumeId): array
    {
        return Collection::where('volume_id', $volumeId, 'title', 'ASC');
    }
    
    /**
     * Отримати том з повною інформацією
     */
    public static function findWithBook(int $id): ?array
    {
        $volume = self::find($id);
        if ($volume) {
            $volume['book'] = Book::find($volume['book_id']);
        }
        return $volume;
    }
}