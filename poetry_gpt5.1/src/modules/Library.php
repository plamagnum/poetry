<?php
class Library {
    private Database $db;

    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function books(): void {
        $books = $this->db->all("SELECT * FROM books ORDER BY created_at DESC");
        View::render('books', ['books' => $books]);
    }

    public function volumes(array $params): void {
        $bookId = (int)$params['id'];
        $book = $this->db->one("SELECT * FROM books WHERE id=?", [$bookId]);
        $volumes = $this->db->all("SELECT * FROM volumes WHERE book_id=? ORDER BY created_at DESC", [$bookId]);
        View::render('volumes', ['book' => $book, 'volumes' => $volumes]);
    }

    public function collections(array $params): void {
        $volumeId = (int)$params['id'];
        $volume = $this->db->one("SELECT v.*, b.title AS book_title, b.id AS book_id
                                  FROM volumes v JOIN books b ON v.book_id=b.id WHERE v.id=?", [$volumeId]);
        $collections = $this->db->all("SELECT * FROM collections WHERE volume_id=? ORDER BY created_at DESC", [$volumeId]);
        View::render('collections', ['volume' => $volume, 'collections' => $collections]);
    }

    public function collectionPoems(array $params): void {
        $collectionId = (int)$params['id'];
        $collection = $this->db->one("
            SELECT c.*, v.title AS volume_title, v.id AS volume_id,
                   b.title AS book_title, b.id AS book_id
            FROM collections c
            JOIN volumes v ON c.volume_id=v.id
            JOIN books b ON v.book_id=b.id
            WHERE c.id=?", [$collectionId]);
        $poems = $this->db->all("SELECT * FROM poems WHERE collection_id=? ORDER BY created_at DESC", [$collectionId]);
        View::render('collection_poems', ['collection' => $collection, 'poems' => $poems]);
    }

    public function poem(array $params): void {
        $poemId = (int)$params['id'];
        $poem = $this->db->one("SELECT p.*, c.title AS collection_title, v.title AS volume_title, b.title AS book_title,
                                       c.id AS collection_id, v.id AS volume_id, b.id AS book_id
                                FROM poems p
                                JOIN collections c ON p.collection_id=c.id
                                JOIN volumes v ON c.volume_id=v.id
                                JOIN books b ON v.book_id=b.id
                                WHERE p.id=?", [$poemId]);
        View::render('poem', ['poem' => $poem]);
    }
}