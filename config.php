<?php
// Vazifalar Boshqaruvi - Konfiguratsiya

define('DB_PATH', __DIR__ . '/tasks.db');
define('API_BASE', '/api');

// Database ba'lgi
class Database {
    private $pdo;
    
    public function __construct() {
        try {
            $this->pdo = new PDO('sqlite:' . DB_PATH);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->init();
        } catch (PDOException $e) {
            die("Database xatosi: " . $e->getMessage());
        }
    }
    
    private function init() {
        // Jadval yaratish agar mavjud bo'lmasa
        $sql = "
            CREATE TABLE IF NOT EXISTS tasks (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                description TEXT,
                status TEXT DEFAULT 'pending',
                priority TEXT DEFAULT 'normal',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ";
        $this->pdo->exec($sql);
    }
    
    public function getPDO() {
        return $this->pdo;
    }
}

$db = new Database();
?>
