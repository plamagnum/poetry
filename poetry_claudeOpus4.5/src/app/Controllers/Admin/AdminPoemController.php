<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Poem;
use App\Models\Collection;
use App\Models\Volume;
use App\Models\Book;

/**
 * Контролер адміністрування віршів
 */
class AdminPoemController extends Controller
{
    public function __construct()
    {
        if (!isAdmin()) {
            header('Location: /admin/login');
            exit;
        }
    }
    
    /**
     * Список віршів
     */
    public function index(): void
    {
        $poems = Poem::all('id', 'DESC');
        
        foreach ($poems as &$poem) {
            $poem['collection'] = Collection::find($poem['collection_id']);
        }
        
        $this->render('admin/poems/index', [
            'title' => 'Керування віршами',
            'poems' => $poems
        ], 'admin');
    }
    
    /**
     * Форма створення вірша
     */
    public function create(): void
    {
        $collections = Collection::all('id', 'ASC');
        foreach ($collections as &$collection) {
            $volume = Volume::find($collection['volume_id']);
            if ($volume) {
                $collection['volume'] = $volume;
                $collection['book'] = Book::find($volume['book_id']);
            }
        }
        
        $this->render('admin/poems/create', [
            'title' => 'Додати вірш',
            'collections' => $collections
        ], 'admin');
    }
    
    /**
     * Збереження нового вірша
     */
    public function store(): void
    {
        $collectionId = (int) $this->getPost('collection_id', 0);
        $title = trim($this->getPost('title', ''));
        $content = trim($this->getPost('content', ''));
        $author = trim($this->getPost('author', ''));
        $yearWritten = $this->getPost('year_written') ?  (int) $this->getPost('year_written') : null;
        
        if (empty($title) || empty($content) || $collectionId === 0) {
            setFlash('error', 'Заповніть всі обов\'язкові поля');
            $this->redirect('/admin/poems/create');
        }
        
        $data = [
            'collection_id' => $collectionId,
            'title' => $title,
            'content' => $content,
            'author' => $author
        ];
        
        if ($yearWritten) {
            $data['year_written'] = $yearWritten;
        }
        
        Poem::create($data);
        
        setFlash('success', 'Вірш успішно додано');
        $this->redirect('/admin/poems');
    }
    
    /**
     * Форма редагування вірша
     */
    public function edit(string $id): void
    {
        $poem = Poem::find((int) $id);
        
        if (!$poem) {
            $this->notFound();
        }
        
        $collections = Collection::all('id', 'ASC');
        foreach ($collections as &$collection) {
            $volume = Volume::find($collection['volume_id']);
            if ($volume) {
                $collection['volume'] = $volume;
                $collection['book'] = Book::find($volume['book_id']);
            }
        }
        
        $this->render('admin/poems/edit', [
            'title' => 'Редагувати вірш',
            'poem' => $poem,
            'collections' => $collections
        ], 'admin');
    }
    
    /**
     * Оновлення вірша
     */
    public function update(string $id): void
    {
        $collectionId = (int) $this->getPost('collection_id', 0);
        $title = trim($this->getPost('title', ''));
        $content = trim($this->getPost('content', ''));
        $author = trim($this->getPost('author', ''));
        $yearWritten = $this->getPost('year_written') ? (int) $this->getPost('year_written') : null;
        
        $data = [
            'collection_id' => $collectionId,
            'title' => $title,
            'content' => $content,
            'author' => $author
        ];
        
        if ($yearWritten) {
            $data['year_written'] = $yearWritten;
        }
        
        Poem::update((int) $id, $data);
        
        setFlash('success', 'Вірш успішно оновлено');
        $this->redirect('/admin/poems');
    }
    
    /**
     * Видалення вірша
     */
    public function delete(string $id): void
    {
        Poem::delete((int) $id);
        setFlash('success', 'Вірш успішно видалено');
        $this->redirect('/admin/poems');
    }
}