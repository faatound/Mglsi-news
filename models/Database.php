<?php
/**
 * Database Singleton wrapper
 */
class Database {
    private static $instance = null;

    public static function getConnection() {
        if (self::$instance === null) {
            $host = '127.0.0.1';
            $db   = 'mglsi_news';
            $user = 'mglsi_user';
            $pass = 'passer';
            $charset = 'utf8mb4';

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, $user, $pass, $options);
            } catch (\PDOException $e) {
                die("Erreur de connexion à la base de données : " . htmlspecialchars($e->getMessage()));
            }
        }
        return self::$instance;
    }
}
