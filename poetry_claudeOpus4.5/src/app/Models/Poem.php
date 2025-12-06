<?php
namespace App\Models;

use App\Core\Model;

/**
 * Модель вірша
 */
class Poem extends Model
{
    protected static string $table = 'poems';
    
    /**
     * Отримати збірку вірша
     */
    public static function getCollection(int $poemId): ?array
    {
        $poem = self::find($poemId);
        if ($poem) {
            return Collection::find($poem['collection_id']);
        }
        return null;
    }
    
    /**
     * Отримати вірш з повною ієрархією
     */
    public static function findWithHierarchy(int $id): ?array
    {
        $poem = self::find($id);
        if ($poem) {
            $collection = Collection::find($poem['collection_id']);
            if ($collection) {
                $poem['collection'] = $collection;
                $volume = Volume::find($collection['volume_id']);
                if ($volume) {
                    $poem['volume'] = $volume;
                    $poem['book'] = Book::find($volume['book_id']);
                }
            }
        }
        return $poem;
    }
    
    /**
     * Пошук віршів
     */
    public static function search(string $query): array
    {
        $sql = "SELECT * FROM poems WHERE title LIKE ?  OR content LIKE ?  ORDER BY title ASC";
        $param = "%$query%";
        return \App\Core\Database::query($sql, [$param, $param])->fetchAll();
    }
}