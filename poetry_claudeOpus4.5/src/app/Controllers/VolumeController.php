<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Volume;
use App\Models\Book;

/**
 * Контролер томів
 */
class VolumeController extends Controller
{
    /**
     * Показати том зі збірками
     */
    public function show(string $id): void
    {
        $volume = Volume::findWithBook((int) $id);
        
        if (!$volume) {
            $this->notFound();
        }
        
        $collections = Volume::getCollections((int) $id);
        
        $this->render('volumes/show', [
            'title' => $volume['title'],
            'volume' => $volume,
            'book' => $volume['book'],
            'collections' => $collections
        ]);
    }
}