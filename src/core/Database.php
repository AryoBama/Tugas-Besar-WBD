<?php
namespace App\Core;

use PDO;
use PDOException;

class Database {
    private static $pdoInstance = null;

    public static function getConnection(): PDO {
        if (self::$pdoInstance === null) {
            $config = require __DIR__ . '/../config/database.php';

            $dsn = "pgsql:host={$config['host']};port={$config['port']};dbname={$config['dbname']}";
            
            try {
                self::$pdoInstance = new PDO(
                    $dsn,
                    $config['username'],
                    $config['password'],
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }
        }
        return self::$pdoInstance;
    }
}