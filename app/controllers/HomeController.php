<?php
/**
 * Contrôleur HomeController
 *
 * Gère la page d'accueil de l'application.
 * C'est le contrôleur chargé par défaut quand aucun paramètre "c"
 * n'est présent dans l'URL (index.php sans paramètres).
 * Le layout inclut automatiquement la vue home/index.php
 * via le mécanisme debug_backtrace() du layout.
 */
class HomeController {

    /**
     * Affiche la page d'accueil.
     * Inclut le layout principal qui charge la vue home/index.php.
     */
    public function index() {
        include __DIR__ . "/../views/layout.php";
    }
}
?>
