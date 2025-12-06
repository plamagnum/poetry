<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Book;

/**
 * Контролер головної сторінки
 */
class HomeController extends Controller
{
    /**
     * Головна сторінка - список книг
     */
    public function index(): void
    {
        $books = Book::all('title', 'ASC');
        
        // Додаємо кількість томів для кожної книги
        foreach ($books as &$book) {
            $book['volumes_count'] = Book::volumesCount($book['id']);
        }
        
        $this->render('home/index', [
            'title' => 'Бібліотека поезії',
            'books' => $books
        ]);
    }
}