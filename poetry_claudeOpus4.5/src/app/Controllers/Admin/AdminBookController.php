<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Book;

/**
 * Контролер адміністрування книг
 */
class AdminBookController extends Controller
{
    /**
     * Конструктор - перевірка авторизації
     */
    public function __construct()
    {
        if (!isAdmin()) {
            header('Location: /admin/login');
            exit;
        }
    }
    
    /**
     * Список книг
     */
    public function index(): void
    {
        $books = Book::all('title', 'ASC');
        
        $this->render('admin/books/index', [
            'title' => 'Керування книгами',
            'books' => $books
        ], 'admin');
    }
    
    /**
     * Форма створення книги
     */
    public function create(): void
    {
        $this->render('admin/books/create', [
            'title' => 'Додати книгу'
        ], 'admin');
    }
    
    /**
     * Збереження нової книги
     */
    public function store(): void
    {
        $title = trim($this->getPost('title', ''));
        $description = trim($this->getPost('description', ''));
        
        if (empty($title)) {
            setFlash('error', 'Назва книги обов\'язкова');
            $this->redirect('/admin/books/create');
        }
        
        Book::create([
            'title' => $title,
            'description' => $description
        ]);
        
        setFlash('success', 'Книгу успішно додано');
        $this->redirect('/admin/books');
    }
    
    /**
     * Форма редагування книги
     */
    public function edit(string $id): void
    {
        $book = Book::find((int) $id);
        
        if (!$book) {
            $this->notFound();
        }
        
        $this->render('admin/books/edit', [
            'title' => 'Редагувати книгу',
            'book' => $book
        ], 'admin');
    }
    
    /**
     * Оновлення книги
     */
    public function update(string $id): void
    {
        $book = Book::find((int) $id);
        
        if (!$book) {
            $this->notFound();
        }
        
        $title = trim($this->getPost('title', ''));
        $description = trim($this->getPost('description', ''));
        
        if (empty($title)) {
            setFlash('error', 'Назва книги обов\'язкова');
            $this->redirect("/admin/books/{$id}/edit");
        }
        
        Book::update((int) $id, [
            'title' => $title,
            'description' => $description
        ]);
        
        setFlash('success', 'Книгу успішно оновлено');
        $this->redirect('/admin/books');
    }
    
    /**
     * Видалення книги
     */
    public function delete(string $id): void
    {
        $book = Book::find((int) $id);
        
        if (!$book) {
            $this->notFound();
        }
        
        Book::delete((int) $id);
        
        setFlash('success', 'Книгу успішно видалено');
        $this->redirect('/admin/books');
    }
}