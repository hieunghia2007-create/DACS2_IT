<?php
// Lumina Floral Boutique - Database Connection Factory (PDO)

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $connection = env('DB_CONNECTION', 'sqlite');

        try {
            switch ($connection) {
                case 'mysql':
                    $host = env('DB_HOST', '127.0.0.1');
                    $port = env('DB_PORT', 3306);
                    $db = env('DB_DATABASE', 'lumina_floral_db');
                    $user = env('DB_USERNAME', 'root');
                    $pass = env('DB_PASSWORD', '');

                    // Connect without db first to ensure db exists
                    try {
                        $tempPdo = new PDO("mysql:host=$host;port=$port", $user, $pass);
                        $tempPdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
                    } catch (Exception $e) {
                        // ignore if user lacks permission
                    }

                    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
                    self::$instance = new PDO($dsn, $user, $pass, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]);
                    break;

                case 'sqlsrv':
                    $host = env('DB_HOST', 'localhost\\SQLEXPRESS');
                    $db = env('DB_DATABASE', 'lumina_floral_db');
                    $user = env('DB_USERNAME', '');
                    $pass = env('DB_PASSWORD', '');

                    if (!empty($user)) {
                        $dsn = "sqlsrv:Server=$host;Database=$db";
                        self::$instance = new PDO($dsn, $user, $pass);
                    } else {
                        // Windows Authentication
                        $dsn = "odbc:Driver={ODBC Driver 17 for SQL Server};Server=$host;Database=$db;Trusted_Connection=yes;";
                        self::$instance = new PDO($dsn);
                    }
                    self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                    break;

                case 'pgsql':
                    $host = env('DB_HOST', '127.0.0.1');
                    $port = env('DB_PORT', 5432);
                    $db = env('DB_DATABASE', 'lumina_floral_db');
                    $user = env('DB_USERNAME', 'postgres');
                    $pass = env('DB_PASSWORD', 'postgrespassword');

                    $dsn = "pgsql:host=$host;port=$port;dbname=$db";
                    self::$instance = new PDO($dsn, $user, $pass, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]);
                    break;

                case 'sqlite':
                default:
                    $dbPath = __DIR__ . '/../database/database.sqlite';
                    $isNew = !file_exists($dbPath) || filesize($dbPath) === 0;

                    self::$instance = new PDO("sqlite:$dbPath", null, null, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]);

                    // Enable foreign keys in SQLite
                    self::$instance->exec("PRAGMA foreign_keys = ON;");

                    if ($isNew) {
                        require_once __DIR__ . '/../database/seed.php';
                        SeedDatabase(self::$instance, 'sqlite');
                    }
                    break;
            }
        } catch (PDOException $e) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Lỗi kết nối Cơ sở dữ liệu: ' . $e->getMessage(),
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        return self::$instance;
    }
}
