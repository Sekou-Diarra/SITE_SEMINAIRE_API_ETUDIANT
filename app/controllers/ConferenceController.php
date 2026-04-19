<?php
/**
 * Contrôleur ConferenceController
 *
 * Gère l'affichage des conférences et l'inscription d'un participant
 * à une conférence via l'API REST.
 *
 * Actions disponibles :
 *   - list()     : affiche la liste des conférences avec filtre par séminaire
 *   - inscrire() : inscrit le participant connecté à une conférence
 */
require_once __DIR__ . "/../ApiClient.php";

class ConferenceController {

    /**
     * Affiche la liste des conférences.
     *
     * - Si un paramètre GET 'seminaire_id' est fourni, filtre les conférences
     *   par séminaire en envoyant l'ID en POST à l'API.
     * - Sinon, récupère toutes les conférences.
     * - Charge également la liste de tous les séminaires pour alimenter
     *   la liste déroulante de filtrage dans la vue.
     *
     * Variables transmises à la vue conference/list.php :
     *   $Conferences (array) — Tableau de conférences (description, intervenant, salle, horaire, séminaire)
     *   $Seminaires  (array) — Tableau de séminaires pour le filtre
     */
    public function list() {
        $ApiClient = new ApiClient();

        // Filtrage par séminaire si un ID est fourni dans l'URL
        if (isset($_GET['seminaire_id']) && !empty($_GET['seminaire_id'])) {
            $seminaire_id = $_GET['seminaire_id'];
            $Conferences  = $ApiClient->getConferences($seminaire_id);
        } else {
            // Récupération de toutes les conférences sans filtre
            $Conferences = $ApiClient->getConferences();
        }

        // Récupération de tous les séminaires pour la liste déroulante
        $Seminaires = $ApiClient->getSeminaires();

        include_once __DIR__ . '/../views/layout.php';
    }

    /**
     * Inscrit le participant connecté à une conférence.
     *
     * - Requiert les paramètres POST 'conference_id' et 'participant_id'.
     * - Appelle ApiClient::inscrire() qui envoie la requête à l'API.
     * - Affiche un message de confirmation en cas de succès.
     * - Recharge la liste des conférences après traitement.
     *
     * Note : $participant_id est transmis via un champ hidden dans le formulaire,
     * alimenté depuis $_SESSION['participant_id'].
     */
    public function inscrire() {
        $ApiClient = new ApiClient();

        if (isset($_POST['conference_id']) && isset($_POST['participant_id'])) {
            $conference_id  = $_POST['conference_id'];
            $participant_id = $_POST['participant_id'];

            // Appel à l'API pour enregistrer l'inscription
            $inscrire = $ApiClient->inscrire($participant_id, $conference_id);

            if ($inscrire['message'] === 'inscription réussie') {
                $message = $inscrire['message'];
                echo "<p style='color:green;'>$message</p>";
            } else {
                $error = $inscrire['message'];
            }
        }

        include_once __DIR__ . '/../views/layout.php';

        // Rechargement de la liste des conférences après inscription
        $this->list();
    }
}
?>
