<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Volume;
use App\Models\Book;

/**
 * Контролер адміністрування томів
 */
class AdminVolumeController extends Controller
{
    public function __construct()
    {
        if (!isAdmin()) {
            header('Location: /admin/login');
            exit;
        }
    }
    
    /**
     * Список томів
     */
    public function index(): void
    {
        $volumes = Volume::all('id', 'DESC');
        
        // Додаємо інформацію про книгу
        foreach ($volumes as &$volume) {
            $volume['book'] = Book::find($volume['book_id']);
        }
        
        $this->render('admin/volumes/index', [
            'title' => 'Керування томами',
            'volumes' => $volumes
        ], 'admin');
    }
    
    /**
     * Форма створення тому
     */
    public function create(): void
    {
        $books = Book::all('title', 'ASC');
        
        $this->render('admin/volumes/create', [
            'title' => 'Додати том',
            'books' => $books
        ], 'admin');
    }
    
    /**
     * Збереження нового тому
     */
    public function store(): void
    {
        $bookId = (int) $this->getPost('book_id', 0);
        $title = trim($this->getPost('title', ''));
        $description = trim($this->getPost('description', ''));
        $volumeNumber = (int) $this->getPost('volume_number', 1);
        
        if (empty($title) || $bookId === 0) {
            setFlash('error', 'Заповніть всі обов\'язкові поля');
            $this->redirect('/admin/volumes/create');
        }
        
        Volume::create([
            'book_id' => $bookId,
            'title' => $title,
            'description' => $description,
            'volume_number' => $volumeNumber
        ]);
        
        setFlash('success', 'Том успішно додано');
        $this->redirect('/admin/volumes');
    }
    
    /**
     * Форма редагування тому
     */
    public function edit(string $id): void
    {
        $volume = Volume::find((int) $id);
        
        if (!$volume) {
            $this->notFound();
        }
        
        $books = Book::all('title', 'ASC');
        
        $this->render('admin/volumes/edit', [
            'title' => 'Редагувати том',
            'volume' => $volume,
            'books' => $books
        ], 'admin');
    }
    
    /**
     * Оновлення тому
     */
    public function update(string $id): void
    {
        $volume = Volume::find((int) $id);
        
        if (!$volume) {
            $this->notFound();
        }
        
        $bookId = (int) $this->getPost('book_id', 0);
        $title = trim($this->getPost('title', ''));
        $description = trim($this->getPost('description', ''));
        $volumeNumber = (int) $this->getPost('volume_number', 1);
        
        Volume::update((int) $id, [
            'book_id' => $bookId,
            'title' => $title,
            'description' => $description,
            'volume_number' => $volumeNumber
        ]);
        
        setFlash('success', 'Том успішно оновлено');
        $this->redirect('/admin/volumes');
    }
    
    /**
     * Видалення тому
     */
    public function delete(string $id): void
    {
        Volume::delete((int) $id);
        setFlash('success', 'Том успішно видалено');
        $this->redirect('/admin/volumes');
    }
}