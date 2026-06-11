<?php
require_once __DIR__ . '/../models/Article.php';
require_once __DIR__ . '/../models/Categorie.php';

class Controller {
    /**
     * Main action to display articles and categories
     */
    public function index() {
        // Fetch all categories for sidebar navigation
        $categories = Categorie::getAll();

        // Check if a specific category is selected
        $selected_category_id = isset($_GET['categorie']) ? (int)$_GET['categorie'] : null;
        $selected_category_name = "Tous les articles";

        // Find selected category name if applicable
        if ($selected_category_id !== null) {
            foreach ($categories as $cat) {
                if ((int)$cat['id'] === $selected_category_id) {
                    $selected_category_name = $cat['libelle'];
                    break;
                }
            }
            $articles = Article::getByCategory($selected_category_id);
        } else {
            $articles = Article::getAll();
        }

        // Title meta information
        $page_title = "MGLSI News - " . $selected_category_name;

        // Render main layout template
        require_once __DIR__ . '/../views/layout.php';
    }

    /**
     * Helper function to format date string to French format
     */
    public static function formatDate($dateString) {
        $date = new DateTime($dateString);
        $months = [
            1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 
            'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'
        ];
        $day = $date->format('j');
        $monthNum = (int)$date->format('n');
        $year = $date->format('Y');
        $time = $date->format('H:i');
        return "le $day {$months[$monthNum]} $year à $time";
    }
}
