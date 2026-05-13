<?php
try {
    // Подключение к SQLite
    $db_file = __DIR__ . '/database.sqlite';
    $pdo = new PDO("sqlite:" . $db_file);
    
    // Включаем поддержку внешних ключей
    $pdo->exec("PRAGMA foreign_keys = ON");
    
    // Устанавливаем режим ошибок
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Создаем таблицы
    createTables($pdo);
    
    echo "✅ Подключение к SQLite успешно!<br>";
    echo "📁 Файл базы: " . $db_file . "<br>";
    
} catch (PDOException $e) {
    die("❌ Ошибка подключения к БД: " . $e->getMessage());
}

/**
 * Создание таблиц для SQLite
 */
function createTables($pdo) {
    // Таблица пользователей
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT UNIQUE NOT NULL,
            phone TEXT,
            password TEXT NOT NULL,
            role TEXT DEFAULT 'user',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Таблица заказов
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS orders (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            service_type TEXT NOT NULL,
            service_name TEXT NOT NULL,
            status TEXT DEFAULT 'new',
            comment TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");
    
    // Триггер для автоматического обновления updated_at
    $pdo->exec("
        CREATE TRIGGER IF NOT EXISTS update_users_timestamp 
        AFTER UPDATE ON users
        BEGIN
            UPDATE users SET updated_at = CURRENT_TIMESTAMP WHERE id = NEW.id;
        END;
    ");
    
    // Проверяем, есть ли администратор
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'");
    if ($stmt->fetchColumn() == 0) {
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, phone, password, role) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            'Администратор', 
            'admin@security.ru', 
            '+7 (999) 999-99-99', 
            $admin_password, 
            'admin'
        ]);
        echo "✅ Администратор создан<br>";
    }
}
?>