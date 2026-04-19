<?php
/**
 * Contrôleur AuthController
 *
 * Gère l'authentification des participants au séminaire via l'API REST :
 *   - register() : création d'un compte participant
 *   - login()    : connexion et démarrage de session
 *   - logout()   : destruction de la session et redirection
 *
 * Toutes les opérations passent par ApiClient qui communique
 * avec l'API REST en JSON via cURL.
 */
require_once __DIR__ . "/../ApiClient.php";

class AuthController {

    /**
     * Gère l'inscription d'un nouveau participant.
     *
     * - Si le formulaire est soumis (POST), transmet les données à l'API
     *   via ApiClient::register() et affiche le message de retour.
     * - Inclut ensuite le layout qui charge automatiquement la vue
     *   auth/register.php via debug_backtrace().
     *
     * Champs POST attendus : nom, prenom, profession, ville, mail, password
     */
    public function register() {
        $ApiClient = new ApiClient();

        if (isset($_POST['nom'], $_POST['prenom'], $_POST['profession'], $_POST['ville'], $_POST['mail'], $_POST['password'])) {
            $nom        = $_POST['nom'];
            $prenom     = $_POST['prenom'];
            $profession = $_POST['profession'];
            $ville      = $_POST['ville'];
            $mail       = $_POST['mail'];
            $password   = $_POST['password'];

            // Appel à l'API pour créer le compte participant
            $inscription = $ApiClient->register($nom, $prenom, $profession, $ville, $mail, $password);

            // Affichage du message retourné par l'API (succès ou erreur)
            echo "{$inscription['message']}";
        }

        include_once __DIR__ . '/../views/layout.php';
    }

    /**
     * Gère la connexion d'un participant.
     *
     * - Si le formulaire est soumis (POST avec 'mail'), envoie les identifiants
     *   à l'API via ApiClient::login().
     * - En cas de succès : stocke les données du participant en session
     *   ($_SESSION['participant'] et $_SESSION['participant_id'])
     *   et redirige vers la page d'accueil.
     * - En cas d'échec : stocke le message d'erreur dans $error
     *   pour l'afficher dans la vue.
     *
     * Champs POST attendus : mail, password
     */
    public function login() {
        $error     = null;
        $ApiClient = new ApiClient();

        if (isset($_POST['mail'])) {
            $mail     = $_POST['mail'];
            $password = $_POST['password'];

            // Appel à l'API pour vérifier les identifiants
            $connexion = $ApiClient->login($mail, $password);

            if ($connexion['message'] === 'Connexion réussie') {
                // Stockage des données du participant en session
                $_SESSION['participant']    = $connexion['participant'];
                $_SESSION['participant_id'] = $connexion['participant']['id'];

                header('Location:index.php');
                exit;
            } else {
                // Identifiants incorrects : message d'erreur pour la vue
                $error = $connexion['message'];
            }
        }

        include_once __DIR__ . '/../views/layout.php';
    }

    /**
     * Déconnecte le participant en cours.
     *
     * - Démarre la session si elle n'est pas encore active.
     * - Vide toutes les variables de session.
     * - Détruit la session côté serveur.
     * - Redirige vers la page d'accueil.
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Suppression de toutes les variables de session
        $_SESSION = [];

        // Destruction de la session
        session_destroy();

        header("Location: index.php");
        exit;
    }
}
?>
