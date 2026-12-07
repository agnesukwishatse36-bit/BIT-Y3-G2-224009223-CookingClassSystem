<?php
declare(strict_types=1);
class Database {
    private static ?PDO $connection = null;
    public static function connect(): PDO {
        if (self::$connection === null) {
            $host = 'localhost'; $db = 'cooking_class_booking'; $user = 'root'; $pass = '';
            $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
            self::$connection = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return self::$connection;
    }
}
