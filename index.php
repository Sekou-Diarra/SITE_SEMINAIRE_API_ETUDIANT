<?php
/**
 * Point d'entrée de l'application — Routeur principal (Front Controller)
 *
 * Ce fichier est le seul point d'entrée de l'application.
 * Il lit les paramètres GET "c" (contrôleur) et "a" (action),
 * charge le fichier contrôleur correspondant, l'instancie
 * et appelle la méthode demandée.
 *
 * La session est démarrée ici une seule fois pour toute l'application.
 *
 * Exemples d'URLs :
 *   index.php                            → HomeController::index()
 *   index.php?c=auth&a=login             → AuthController::login()
 *   index.php?c=auth&a=register          → AuthController::register()
 *   index.php?c=conference&a=list        → ConferenceController::list()
 *   index.php?c=conference&a=inscrire    → ConferenceController::inscrire()
 *   index.php?c=inscriptions&a=getInscriptions → InscriptionsController::getInscriptions()
 */
session_start();

// Lecture du contrôleur et de l'action depuis l'URL (valeurs par défaut : home / index)
$controller = $_GET["c"] ?? "home";
$action     = $_GET["a"] ?? "index";

// Construction du nom de classe et du chemin vers le fichier contrôleur
$controllerName = ucfirst($controller) . "Controller";
$controllerFile = __DIR__ . "/app/controllers/" . $controllerName . ".php";

if (file_exists($controllerFile)) {
    require $controllerFile;
    $ctrl = new $controllerName();

    // Vérification que la méthode (action) existe dans le contrôleur
    if (method_exists($ctrl, $action)) {
        $ctrl->$action();
    } else {
        echo "Action introuvable";
    }
} else {
    echo "Contrôleur introuvable";
}
?>
