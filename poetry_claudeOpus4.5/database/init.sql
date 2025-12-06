-- Створення бази даних
CREATE DATABASE IF NOT EXISTS poetry_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE poetry_db;

-- Таблиця адміністраторів
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблиця книг
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    cover_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблиця томів
CREATE TABLE volumes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    volume_number INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    INDEX idx_book_id (book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблиця збірок
CREATE TABLE collections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    volume_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (volume_id) REFERENCES volumes(id) ON DELETE CASCADE,
    INDEX idx_volume_id (volume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблиця віршів
CREATE TABLE poems (
    id INT AUTO_INCREMENT PRIMARY KEY,
    collection_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    author VARCHAR(255),
    year_written INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (collection_id) REFERENCES collections(id) ON DELETE CASCADE,
    INDEX idx_collection_id (collection_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Адміністратор за замовчуванням (пароль: admin123)
INSERT INTO admins (username, password_hash) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi. Ye4oKoEa3Ro9llC/. og/at2.uheWG/igi');

-- Тестові дані
INSERT INTO books (title, description) VALUES 
('Кобзар', 'Збірка творів Тараса Шевченка'),
('Лісова пісня', 'Драма-феєрія Лесі Українки');

INSERT INTO volumes (book_id, title, description, volume_number) VALUES 
(1, 'Том перший', 'Ранні твори', 1),
(1, 'Том другий', 'Пізні твори', 2),
(2, 'Том перший', 'Основний твір', 1);

INSERT INTO collections (volume_id, title, description) VALUES 
(1, 'Балади', 'Баладні твори'),
(1, 'Думи', 'Думи та пісні'),
(2, 'Поеми', 'Великі поеми'),
(3, 'Драматичні твори', 'Драми та феєрії');

INSERT INTO poems (collection_id, title, content, author, year_written) VALUES 
(1, 'Причинна', 'Реве та стогне Дніпр широкий,\nСердитий вітер завива,\nДодолу верби гне високі,\nГорами хвилю підійма.\n\nІ блідий місяць на ту пору\nІз хмари де-де виглядав,\nНеначе човен в синім морі,\nТо виринав, то потопав. ', 'Тарас Шевченко', 1837),
(1, 'Тополя', 'По діброві вітер виє,\nГуляє по полю,\nКрай дороги гне тополю\nДо самого долу. ', 'Тарас Шевченко', 1839),
(2, 'Думка', 'Тяжко-важко в світі жити\nСироті без роду:\nНема куди прихилитись —\nВітер в очі віє. ', 'Тарас Шевченко', 1838),
(3, 'Кавказ', 'За горами гори, хмарою повиті,\nЗасіяні горем, кровію политі.\nСпокон віку Прометея\nТам орел карає. ', 'Тарас Шевченко', 1845),
(4, 'Лісова пісня (уривок)', 'Той, хто в ліс не ходить, квітів там не рвав,\nТой краси справжньої у житті не знав.\nЛіс — це дивний світ, чарівний і дивний,\nЛіс — мій друг найвірніший, найщиріший, рідний.', 'Леся Українка', 1911);