<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Poem;

/**
 * Контролер віршів
 */
class PoemController extends Controller
{
    /**
     * Показати вірш
     */
    public function show(string $id): void
    {
        $poem = Poem::findWithHierarchy((int) $id);
        
        if (!$poem) {
            $this->notFound();
        }
        
        $this->render('poems/show', [
            'title' => $poem['title'],
            'poem' => $poem,
            'collection' => $poem['collection'],
            'volume' => $poem['volume'],
            'book' => $poem['book']
        ]);
    }
}