<?php
require_once __DIR__ . '/Database.php';

class Article {
    /**
     * Fetch all articles with their category names
     */
    public static function getAll() {
        try {
            $db = Database::getConnection();
            $stmt = $db->query("
                SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification, c.libelle as categorie_nom 
                FROM Article a 
                LEFT JOIN Categorie c ON a.categorie = c.id 
                ORDER BY a.dateCreation DESC
            ");
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            die("Erreur de chargement des articles : " . htmlspecialchars($e->getMessage()));
        }
    }

    /**
     * Fetch articles by a specific category ID
     */
    public static function getByCategory($categoryId) {
        try {
            $db = Database::getConnection();
            $stmt = $db->prepare("
                SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification, c.libelle as categorie_nom 
                FROM Article a 
                LEFT JOIN Categorie c ON a.categorie = c.id 
                WHERE a.categorie = :cat_id 
                ORDER BY a.dateCreation DESC
            ");
            $stmt->execute(['cat_id' => $categoryId]);
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            die("Erreur de chargement des articles de la catégorie : " . htmlspecialchars($e->getMessage()));
        }
    }
}
