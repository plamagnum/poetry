<?php
class Admin {
    private Database $db;
    private array $cfg;

    public function __construct(Database $db, array $cfg) {
        $this->db = $db;
        $this->cfg = $cfg;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function requireAuth(): void {
        if (!($_SESSION[$this->cfg['admin']['session_key']] ?? false)) {
            header('Location: /admin/login');
            exit;
        }
    }

    private function requireCsrf(): void {
        $token = $_POST['_csrf'] ?? null;
        if (!Csrf::validate($this->cfg['admin']['csrf_key'], $token)) {
            http_response_code(400);
            echo "CSRF token invalid";
            exit;
        }
    }

    private function jsonError(array $errors): void {
        http_response_code(422);
        header('Content-Type: application/json');
        echo json_encode(['errors' => $errors], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function loginForm(): void {
        View::render('admin_form_login', ['csrf' => Csrf::token($this->cfg['admin']['csrf_key'])]);
    }

    public function login(): void {
        $this->requireCsrf();
        $u = $_POST['username'] ?? '';
        $p = $_POST['password'] ?? '';
        $admin = $this->db->one("SELECT * FROM admins WHERE username=?", [$u]);
        if ($admin && password_verify($p, $admin['password_hash'])) {
            $_SESSION[$this->cfg['admin']['session_key']] = $admin['id'];
            header('Location: /admin');
        } else {
            http_response_code(401);
            echo "Невірні дані";
        }
    }

    public function logout(): void {
        session_destroy();
        header('Location: /');
    }

    public function dashboard(): void {
        $this->requireAuth();
        $books = $this->db->all("SELECT * FROM books ORDER BY created_at DESC");
        $volumes = $this->db->all("SELECT v.*, b.title AS book_title FROM volumes v JOIN books b ON v.book_id=b.id ORDER BY v.created_at DESC");
        $collections = $this->db->all("SELECT c.*, v.title AS volume_title, b.title AS book_title, v.id AS volume_id
            FROM collections c
            JOIN volumes v ON c.volume_id=v.id
            JOIN books b ON v.book_id=b.id
            ORDER BY c.created_at DESC");
        $poems = $this->db->all("SELECT p.*, c.title AS collection_title, v.title AS volume_title, b.title AS book_title
            FROM poems p
            JOIN collections c ON p.collection_id=c.id
            JOIN volumes v ON c.volume_id=v.id
            JOIN books b ON v.book_id=b.id
            ORDER BY p.created_at DESC");

        View::render('admin_dashboard', [
            'books' => $books,
            'volumes' => $volumes,
            'collections' => $collections,
            'poems' => $poems,
            'csrf' => Csrf::token($this->cfg['admin']['csrf_key']),
        ]);
    }

    // Books
    public function saveBook(): void {
        $this->requireAuth();
        $this->requireCsrf();
        $data = [
            'id' => $_POST['id'] ?? null,
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
        $errors = Validation::errors($data, [
            'title' => ['required' => true, 'max' => 255],
        ]);
        if ($errors) $this->jsonError($errors);

        if ($data['id']) {
            $this->db->exec("UPDATE books SET title=?, description=? WHERE id=?", [$data['title'], $data['description'], $data['id']]);
        } else {
            $this->db->exec("INSERT INTO books (title, description) VALUES (?, ?)", [$data['title'], $data['description']]);
        }
        header('Location: /admin');
    }

    public function deleteBook(array $params): void {
        $this->requireAuth();
        $id = (int)$params['id'];
        $this->db->exec("DELETE FROM books WHERE id=?", [$id]);
        header('Location: /admin');
    }

    // Volumes
    public function saveVolume(): void {
        $this->requireAuth();
        $this->requireCsrf();
        $data = [
            'id' => $_POST['id'] ?? null,
            'book_id' => (int)($_POST['book_id'] ?? 0),
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
        $errors = Validation::errors($data, [
            'book_id' => ['required' => true],
            'title' => ['required' => true, 'max' => 255],
        ]);
        if ($errors) $this->jsonError($errors);

        if ($data['id']) {
            $this->db->exec("UPDATE volumes SET book_id=?, title=?, description=? WHERE id=?", [$data['book_id'], $data['title'], $data['description'], $data['id']]);
        } else {
            $this->db->exec("INSERT INTO volumes (book_id, title, description) VALUES (?, ?, ?)", [$data['book_id'], $data['title'], $data['description']]);
        }
        header('Location: /admin');
    }

    public function deleteVolume(array $params): void {
        $this->requireAuth();
        $id = (int)$params['id'];
        $this->db->exec("DELETE FROM volumes WHERE id=?", [$id]);
        header('Location: /admin');
    }

    // Collections
    public function saveCollection(): void {
        $this->requireAuth();
        $this->requireCsrf();
        $data = [
            'id' => $_POST['id'] ?? null,
            'volume_id' => (int)($_POST['volume_id'] ?? 0),
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
        $errors = Validation::errors($data, [
            'volume_id' => ['required' => true],
            'title' => ['required' => true, 'max' => 255],
        ]);
        if ($errors) $this->jsonError($errors);

        if ($data['id']) {
            $this->db->exec("UPDATE collections SET volume_id=?, title=?, description=? WHERE id=?", [$data['volume_id'], $data['title'], $data['description'], $data['id']]);
        } else {
            $this->db->exec("INSERT INTO collections (volume_id, title, description) VALUES (?, ?, ?)", [$data['volume_id'], $data['title'], $data['description']]);
        }
        header('Location: /admin');
    }

    public function deleteCollection(array $params): void {
        $this->requireAuth();
        $id = (int)$params['id'];
        $this->db->exec("DELETE FROM collections WHERE id=?", [$id]);
        header('Location: /admin');
    }

    // Poems
    public function savePoem(): void {
        $this->requireAuth();
        $this->requireCsrf();
        $data = [
            'id' => $_POST['id'] ?? null,
            'collection_id' => (int)($_POST['collection_id'] ?? 0),
            'title' => trim($_POST['title'] ?? ''),
            'body' => trim($_POST['body'] ?? ''),
        ];
        $errors = Validation::errors($data, [
            'collection_id' => ['required' => true],
            'title' => ['required' => true, 'max' => 255],
            'body' => ['required' => true],
        ]);
        if ($errors) $this->jsonError($errors);

        if ($data['id']) {
            $this->db->exec("UPDATE poems SET collection_id=?, title=?, body=? WHERE id=?", [$data['collection_id'], $data['title'], $data['body'], $data['id']]);
        } else {
            $this->db->exec("INSERT INTO poems (collection_id, title, body) VALUES (?, ?, ?)", [$data['collection_id'], $data['title'], $data['body']]);
        }
        header('Location: /admin');
    }

    public function deletePoem(array $params): void {
        $this->requireAuth();
        $id = (int)$params['id'];
        $this->db->exec("DELETE FROM poems WHERE id=?", [$id]);
        header('Location: /admin');
    }
}