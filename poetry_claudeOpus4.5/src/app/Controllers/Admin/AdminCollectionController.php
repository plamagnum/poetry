<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Collection;
use App\Models\Volume;
use App\Models\Book;

/**
 * Контролер адміністрування збірок
 */
class AdminCollectionController extends Controller
{
    public function __construct()
    {
        if (!isAdmin()) {
            header('Location: /admin/login');
            exit;
        }
    }
    
    /**
     * Список збірок
     */
    public function index(): void
    {
        $collections = Collection::all('id', 'DESC');
        
        foreach ($collections as &$collection) {
            $collection['volume'] = Volume::find($collection['volume_id']);
            if ($collection['volume']) {
                $collection['book'] = Book::find($collection['volume']['book_id']);
            }
        }
        
        $this->render('admin/collections/index', [
            'title' => 'Керування збірками',
            'collections' => $collections
        ], 'admin');
    }
    
    /**
     * Форма створення збірки
     */
    public function create(): void
    {
        $volumes = Volume::all('id', 'ASC');
        foreach ($volumes as &$volume) {
            $volume['book'] = Book::find($volume['book_id']);
        }
        
        $this->render('admin/collections/create', [
            'title' => 'Додати збірку',
            'volumes' => $volumes
        ], 'admin');
    }
    
    /**
     * Збереження нової збірки
     */
    public function store(): void
    {
        $volumeId = (int) $this->getPost('volume_id', 0);
        $title = trim($this->getPost('title', ''));
        $description = trim($this->getPost('description', ''));
        
        if (empty($title) || $volumeId === 0) {
            setFlash('error', 'Заповніть всі обов\'язкові поля');
            $this->redirect('/admin/collections/create');
        }
        
        Collection::create([
            'volume_id' => $volumeId,
            'title' => $title,
            'description' => $description
        ]);
        
        setFlash('success', 'Збірку успішно додано');
        $this->redirect('/admin/collections');
    }
    
    /**
     * Форма редагування збірки
     */
    public function edit(string $id): void
    {
        $collection = Collection::find((int) $id);
        
        if (!$collection) {
            $this->notFound();
        }
        
        $volumes = Volume::all('id', 'ASC');
        foreach ($volumes as &$volume) {
            $volume['book'] = Book::find($volume['book_id']);
        }
        
        $this->render('admin/collections/edit', [
            'title' => 'Редагувати збірку',
            'collection' => $collection,
            'volumes' => $volumes
        ], 'admin');
    }
    
    /**
     * Оновлення збірки
     */
    public function update(string $id): void
    {
        $volumeId = (int) $this->getPost('volume_id', 0);
        $title = trim($this->getPost('title', ''));
        $description = trim($this->getPost('description', ''));
        
        Collection::update((int) $id, [
            'volume_id' => $volumeId,
            'title' => $title,
            'description' => $description
        ]);
        
        setFlash('success', 'Збірку успішно оновлено');
        $this->redirect('/admin/collections');
    }
    
    /**
     * Видалення збірки
     */
    public function delete(string $id): void
    {
        Collection::delete((int) $id);
        setFlash('success', 'Збірку успішно видалено');
        $this->redirect('/admin/collections');
    }
}