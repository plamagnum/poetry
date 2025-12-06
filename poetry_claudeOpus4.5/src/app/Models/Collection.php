<?php
namespace App\Models;

use App\Core\Model;

/**
 * Модель збірки
 */
class Collection extends Model
{
    protected static string $table = 'collections';
    
    /**
     * Отримати том збірки
     */
    public static function getVolume(int $collectionId): ?array
    {
        $collection = self::find($collectionId);
        if ($collection) {
            return Volume::find($collection['volume_id']);
        }
        return null;
    }
    
    /**
     * Отримати вірші збірки
     */
    public static function getPoems(int $collectionId): array
    {
        return Poem::where('collection_id', $collectionId, 'title', 'ASC');
    }
    
    /**
     * Отримати збірку з повною інформацією (том, книга)
     */
    public static function findWithHierarchy(int $id): ?array
    {
        $collection = self::find($id);
        if ($collection) {
            $volume = Volume::find($collection['volume_id']);
            if ($volume) {
                $collection['volume'] = $volume;
                $collection['book'] = Book::find($volume['book_id']);
            }
        }
        return $collection;
    }
}