<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Collection;

/**
 * Контролер збірок
 */
class CollectionController extends Controller
{
    /**
     * Показати збірку з віршами
     */
    public function show(string $id): void
    {
        $collection = Collection::findWithHierarchy((int) $id);
        
        if (!$collection) {
            $this->notFound();
        }
        
        $poems = Collection::getPoems((int) $id);
        
        $this->render('collections/show', [
            'title' => $collection['title'],
            'collection' => $collection,
            'volume' => $collection['volume'],
            'book' => $collection['book'],
            'poems' => $poems
        ]);
    }
}