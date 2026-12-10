<?php

require_once __DIR__ . '/config.php';

class Database {
    private static ?PDO $instance = null;
    private array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public static function getInstance(array $config = null): PDO {
        if (self::$instance === null) {
            if ($config === null) {
                $config = require __DIR__ . '/config.php';
            }
            $dbConfig = $config['db'];
            $dsn = "sqlite:{$dbConfig['database']}";
            self::$instance = new PDO($dsn);
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }
        return self::$instance;
    }

    public static function initialize(): void {
        $pdo = self::getInstance();
        
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                category TEXT NOT NULL,
                firstname TEXT NOT NULL,
                lastname TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                gender TEXT NOT NULL,
                birth_date DATE NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_category ON users(category)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_gender ON users(gender)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_birth_date ON users(birth_date)");
    }
}