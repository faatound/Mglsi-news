<?php
require_once __DIR__ . '/Database.php';

class Categorie {
    /**
     * Fetch all categories
     */
    public static function getAll() {
        try {
            $db = Database::getConnection();
            $stmt = $db->query("SELECT id, libelle FROM Categorie ORDER BY id ASC");
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            die("Erreur de chargement des catégories : " . htmlspecialchars($e->getMessage()));
        }
    }
}
