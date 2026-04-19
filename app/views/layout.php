<?php
/**
 * Vue layout.php — Template principal partagé
 *
 * Squelette HTML commun à toutes les pages de l'application.
 * Il est inclus par chaque contrôleur et assure :
 *   - L'affichage de la barre de navigation (adaptée selon l'état de connexion)
 *   - L'inclusion automatique de la vue spécifique à l'action en cours,
 *     via debug_backtrace() pour déduire le contrôleur et la méthode appelante.
 *
 * Mécanisme d'inclusion automatique des vues :
 *   Le layout remonte la pile d'appels pour identifier le contrôleur
 *   (ex: "conference") et la méthode (ex: "list"), puis inclut
 *   la vue correspondante : app/views/conference/list.php
 *
 * Navigation conditionnelle :
 *   - Non connecté   → liens Voir les conférences, Inscription, Connexion
 *   - Connecté       → liens Voir les conférences, Mes Inscriptions, Déconnexion
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Séminaire</title>
    <link rel="stylesheet" href="app/views/style.css">
</head>
<body>

<nav>
    <a href="index.php">Accueil</a>
    <a href="index.php?c=conference&a=list">Voir les conférences</a>
    <a href="index.php?c=auth&a=register">Inscription à une conference</a>

    <?php if (isset($_SESSION['participant'])): ?>
        <!-- Liens visibles uniquement pour les participants connectés -->
        <a href="index.php?c=inscriptions&a=getInscriptions">Mes Inscriptions</a>
        <span>Bienvenue, <?= htmlspecialchars($_SESSION['participant']['prenom']) ?> 👋</span>
        <a href="index.php?c=auth&a=logout">Se déconnecter</a>
    <?php else: ?>
        <!-- Lien de connexion visible uniquement pour les visiteurs non connectés -->
        <a href="index.php?c=auth&a=login">Se connecter</a>
    <?php endif; ?>
</nav>

<div>
    <?php
    /**
     * Inclusion automatique de la vue via debug_backtrace().
     *
     * Remonte la pile d'appels pour récupérer :
     *   - $method     : nom de la méthode du contrôleur (ex: "list", "login")
     *   - $controller : nom du contrôleur sans le suffixe "Controller" (ex: "conference")
     *
     * Construit ensuite le chemin vers la vue correspondante et l'inclut si elle existe.
     * Exemple : ConferenceController::list() → app/views/conference/list.php
     */
    $trace      = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);
    $method     = $trace[1]["function"];
    $controller = strtolower(str_replace("Controller", "", get_class($this)));
    $viewFile   = __DIR__ . "/" . $controller . "/" . $method . ".php";

    if (file_exists($viewFile)) {
        include $viewFile;
    }
    ?>
</div>

</body>
</html>
