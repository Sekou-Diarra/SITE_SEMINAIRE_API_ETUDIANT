<?php
/**
 * Classe ApiClient — Client HTTP pour l'API REST du Séminaire
 *
 * Cette classe centralise toutes les communications entre le site PHP/MVC
 * et l'API REST distante (api.php). Elle utilise cURL pour envoyer les
 * requêtes HTTP (GET ou POST) et retourne les réponses décodées en tableau PHP.
 *
 * URL de base de l'API : http://localhost/API/api.php?endpoint=
 *
 * Endpoints disponibles :
 *   - login          : authentification d'un participant (POST)
 *   - register       : inscription d'un nouveau participant (POST)
 *   - conferences    : récupération des conférences (GET ou POST avec filtre)
 *   - seminaires     : récupération de tous les séminaires (GET)
 *   - inscription    : inscription d'un participant à une conférence (POST)
 *   - mesinscriptions: récupération des inscriptions d'un participant (POST)
 */
class ApiClient {

    /** @var string URL de base de l'API REST */
    private $baseUrl = "http://localhost/API/api.php?endpoint=";

    /**
     * Envoie une requête HTTP à l'API REST via cURL.
     *
     * - Pour les requêtes GET : envoie simplement l'URL avec l'endpoint.
     * - Pour les requêtes POST : encode les données en JSON et les envoie
     *   dans le corps de la requête avec le header Content-Type: application/json.
     *
     * @param string      $endpoint Nom de l'endpoint API (ex: "login", "conferences")
     * @param string      $method   Méthode HTTP : "GET" ou "POST" (défaut: "GET")
     * @param array|null  $data     Données à envoyer en POST (encodées en JSON)
     * @return array|null           Réponse de l'API décodée en tableau PHP associatif
     */
    private function request($endpoint, $method = "GET", $data = null) {
        $url  = $this->baseUrl . $endpoint;
        $curl = curl_init();

        // Configuration de base : URL cible et récupération de la réponse en chaîne
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        // Configuration spécifique aux requêtes POST
        if ($method === "POST") {
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
            curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($curl);

        // Affichage de l'erreur cURL en cas d'échec de connexion
        if (curl_errno($curl)) {
            echo "Erreur cURL : " . curl_error($curl);
        }

        curl_close($curl);

        // Décodage de la réponse JSON en tableau PHP associatif
        return json_decode($response, true);
    }

    /**
     * Authentifie un participant via l'API.
     *
     * Envoie l'email et le mot de passe en POST à l'endpoint "login".
     * Retourne les informations du participant en cas de succès.
     *
     * @param string $mail     Adresse email du participant
     * @param string $password Mot de passe du participant
     * @return array           Réponse API : ['message' => '...', 'participant' => [...]]
     */
    public function login($mail, $password) {
        return $this->request("login", "POST", [
            "mail" => $mail,
            "mdp"  => $password
        ]);
    }

    /**
     * Récupère la liste des conférences, avec filtre optionnel par séminaire.
     *
     * - Sans paramètre : retourne toutes les conférences (GET).
     * - Avec $seminaire_id : retourne les conférences du séminaire donné (POST).
     *
     * @param string|int $seminaire_id Identifiant du séminaire (vide = tous)
     * @return array                   Tableau de conférences avec leurs intervenants et créneaux
     */
    public function getConferences($seminaire_id = '') {
        if ($seminaire_id) {
            return $this->request("conferences", "POST", ["seminaire_id" => $seminaire_id]);
        } else {
            return $this->request("conferences");
        }
    }

    /**
     * Inscrit un participant à une conférence via l'API.
     *
     * Envoie les IDs du participant et de la conférence en POST
     * à l'endpoint "inscription".
     *
     * @param int $participant_id Identifiant du participant connecté
     * @param int $conference_id  Identifiant de la conférence visée
     * @return array              Réponse API : ['message' => 'inscription réussie'] ou erreur
     */
    public function inscrire($participant_id, $conference_id) {
        return $this->request("inscription", "POST", [
            "participant_id" => $participant_id,
            "conference_id"  => $conference_id
        ]);
    }

    /**
     * Récupère la liste des conférences auxquelles un participant est inscrit.
     *
     * Envoie l'ID du participant en POST à l'endpoint "mesinscriptions".
     *
     * @param int $participant_id Identifiant du participant connecté (depuis la session)
     * @return array              Tableau des conférences avec description, horaire, salle, intervenant
     */
    public function getInscriptions($participant_id) {
        return $this->request("mesinscriptions", "POST", [
            "participant_id" => $participant_id
        ]);
    }

    /**
     * Enregistre un nouveau participant via l'API.
     *
     * Envoie toutes les informations du formulaire d'inscription en POST
     * à l'endpoint "register".
     *
     * @param string $nom        Nom du participant
     * @param string $prenom     Prénom du participant
     * @param string $profession Profession du participant
     * @param string $ville      Ville de la municipalité représentée
     * @param string $mail       Adresse email (identifiant de connexion)
     * @param string $password   Mot de passe choisi
     * @return array             Réponse API : ['message' => 'inscription réussie'] ou erreur
     */
    public function register($nom, $prenom, $profession, $ville, $mail, $password) {
        return $this->request("register", "POST", [
            "nom"        => $nom,
            "prenom"     => $prenom,
            "profession" => $profession,
            "ville"      => $ville,
            "mail"       => $mail,
            "mdp"        => $password
        ]);
    }

    /**
     * Récupère la liste de tous les séminaires disponibles.
     *
     * Utilisée pour alimenter la liste déroulante de filtrage
     * dans la vue des conférences.
     *
     * @return array Tableau de séminaires (id, intitule, date, etc.)
     */
    public function getSeminaires() {
        return $this->request("seminaires", "GET");
    }
}
