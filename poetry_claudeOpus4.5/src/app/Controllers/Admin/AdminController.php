<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Admin;
use App\Models\Book;
use App\Models\Volume;
use App\Models\Collection;
use App\Models\Poem;

/**
 * Головний контролер адмін-панелі
 */
class AdminController extends Controller
{
    /**
     * Перевірка авторизації
     */
    protected function requireAuth(): void
    {
        if (! isAdmin()) {
            $this->redirect('/admin/login');
        }
    }
    
    /**
     * Сторінка входу
     */
    public function login(): void
    {
        if (isAdmin()) {
            $this->redirect('/admin');
        }
        
        $error = null;
        
        if ($this->isPost()) {
            $username = $this->getPost('username', '');
            $password = $this->getPost('password', '');
            
            $admin = Admin::authenticate($username, $password);
            
            if ($admin) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $this->redirect('/admin');
            } else {
                $error = 'Невірне ім\'я користувача або пароль';
            }
        }
        
        $this->render('admin/login', [
            'title' => 'Вхід в адмін-панель',
            'error' => $error
        ], 'admin');
    }
    
    /**
     * Вихід з системи
     */
    public function logout(): void
    {
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_username']);
        session_destroy();
        $this->redirect('/admin/login');
    }
    
    /**
     * Головна сторінка адмін-панелі
     */
    public function dashboard(): void
    {
        $this->requireAuth();
        
        $stats = [
            'books' => Book::count(),
            'volumes' => Volume::count(),
            'collections' => Collection::count(),
            'poems' => Poem::count()
        ];
        
        $this->render('admin/dashboard', [
            'title' => 'Адмін-панель',
            'stats' => $stats
        ], 'admin');
    }
}