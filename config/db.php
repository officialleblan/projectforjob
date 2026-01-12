<?php

class DB {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (!self::$instance) {
            self::$instance = new PDO(
                "mysql:host=localhost;dbname=library;charset=utf8mb4",
                "root",
                "1234",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }
        return self::$instance;
    }
}