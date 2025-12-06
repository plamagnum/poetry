<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Book;

/**
 * Контролер книг
 */
class BookController extends Controller
{
    /**
     * Показати книгу з томами
     */
    public function show(string $id): void
    {
        $book = Book::find((int) $id);
        
        if (!$book) {
            $this->notFound();
        }
        
        $volumes = Book::getVolumes((int) $id);
        
        $this->render('books/show', [
            'title' => $book['title'],
            'book' => $book,
            'volumes' => $volumes
        ]);
    }
}