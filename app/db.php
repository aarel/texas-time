<?php

declare(strict_types=1);

/**
 * Simple PDO wrapper that bootstraps a consistent appointments schema.
 * Supports SQLite (default for dev) and MySQL when env vars are set.
 */
class Database
{
    private static ?PDO $connection = null;
    private static ?array $config = null;

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $config = self::config();
        $settings = $config['db'] ?? [];
        $driver = strtolower($settings['driver'] ?? 'sqlite');

        if ($driver === 'sqlite') {
            $path = $settings['sqlite_path'] ?? __DIR__ . '/../storage/database.sqlite';
            $dsn = 'sqlite:' . $path;
            self::$connection = new PDO($dsn);
        } else {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $settings['host'] ?? '127.0.0.1',
                $settings['port'] ?? '3306',
                $settings['database'] ?? '',
                $settings['charset'] ?? 'utf8mb4'
            );

            self::$connection = new PDO(
                $dsn,
                $settings['username'] ?? 'root',
                $settings['password'] ?? ''
            );
        }

        self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        self::bootSchema();

        return self::$connection;
    }

    private static function config(): array
    {
        if (self::$config !== null) {
            return self::$config;
        }

        self::$config = require __DIR__ . '/../config/config.php';
        date_default_timezone_set(self::$config['app']['timezone']);

        return self::$config;
    }

    private static function bootSchema(): void
    {
        $driver = self::$connection->getAttribute(PDO::ATTR_DRIVER_NAME);
        $sql = <<<SQL
            CREATE TABLE IF NOT EXISTS appointments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                client_name TEXT NOT NULL,
                location TEXT DEFAULT '',
                start_at TEXT NOT NULL,
                end_at TEXT NOT NULL,
                owner TEXT NOT NULL DEFAULT '',
                notes TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
        SQL;

        self::$connection->exec($sql);

        $hasOwner = false;
        if ($driver === 'sqlite') {
            $columns = self::$connection->query('PRAGMA table_info(appointments)')->fetchAll();
            foreach ($columns as $column) {
                if (($column['name'] ?? '') === 'owner') {
                    $hasOwner = true;
                    break;
                }
            }

            if (! $hasOwner) {
                self::$connection->exec("ALTER TABLE appointments ADD COLUMN owner TEXT NOT NULL DEFAULT ''");
            }
        } else {
            $columns = self::$connection->query("SHOW COLUMNS FROM appointments LIKE 'owner'")->fetchAll();
            $hasOwner = ! empty($columns);
            if (! $hasOwner) {
                self::$connection->exec("ALTER TABLE appointments ADD COLUMN owner VARCHAR(255) NOT NULL DEFAULT ''");
            }
        }
    }
}
