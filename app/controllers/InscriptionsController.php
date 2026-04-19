<?php
/**
 * Contrôleur InscriptionsController
 *
 * Gère l'affichage des inscriptions du participant connecté.
 * Accessible uniquement aux participants authentifiés (session active).
 *
 * Actions disponibles :
 *   - getInscriptions() : récupère et affiche les conférences
 *                         auxquelles le participant est inscrit
 */
require_once __DIR__ . "/../ApiClient.php";

class InscriptionsController {

    /**
     * Affiche la liste des conférences auxquelles le participant connecté est inscrit.
     *
     * - Vérifie que le participant est bien connecté (présence de 'participant_id' en session).
     * - Si non connecté : affiche un message d'erreur et stoppe l'exécution.
     * - Si connecté : appelle ApiClient::getInscriptions() avec l'ID de session,
     *   puis inclut la vue inscriptions/getInscriptions.php via le layout.
     *
     * Variable transmise à la vue inscriptions/getInscriptions.php :
     *   $inscriptions (array) — Tableau des conférences avec description, horaire, salle, intervenant
     */
    public function getInscriptions() {
        $ApiClient      = new ApiClient();
        $participant_id = $_SESSION['participant_id'] ?? null;

        // Vérification de la connexion — accès refusé si non authentifié
        if (!$participant_id) {
            echo "Vous devez être connecté pour voir vos inscriptions.";
            return;
        }

        // Récupération des inscriptions du participant via l'API
        $inscriptions = $ApiClient->getInscriptions($participant_id);

        include __DIR__ . '/../views/layout.php';
    }
}
?>
