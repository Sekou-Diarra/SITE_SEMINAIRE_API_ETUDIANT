# Projet Séminaire — API REST + Site PHP/MVC

Application web PHP en architecture MVC qui consomme une API REST (JSON) pour gérer les inscriptions aux conférences d'un séminaire.

## Contexte

Projet scolaire réalisé dans le cadre du BTS SIO option SLAM au Lycée Suzanne Valadon (Limoges).

Le Centre de conférence de la ville de Limoges accueille régulièrement des conférences et séminaires. Ce projet permet aux représentants des municipalités de consulter le programme des conférences et de s'y inscrire, après identification, via une API REST en JSON.

## Fonctionnalités

- Consulter le programme des conférences (avec filtre par séminaire)
- Créer un compte participant (représentant de municipalité)
- Se connecter et se déconnecter
- S'inscrire à une conférence (participants connectés uniquement)
- Consulter ses propres inscriptions

## Architecture

Le projet suit le pattern **MVC (Modèle-Vue-Contrôleur)** côté site web.
La communication avec la base de données se fait exclusivement via l'**API REST** (pas d'accès direct à la BDD depuis le site).

```
SITE_SEMINAIRE_API_ETUDIANT/
├── index.php                              # Point d'entrée — routeur principal
├── app/
│   ├── ApiClient.php                      # Client HTTP cURL vers l'API REST
│   ├── controllers/
│   │   ├── AuthController.php             # Connexion, inscription, déconnexion
│   │   ├── ConferenceController.php       # Liste des conférences et inscription
│   │   ├── HomeController.php             # Page d'accueil
│   │   └── InscriptionsController.php     # Mes inscriptions
│   └── views/
│       ├── layout.php                     # Template HTML partagé (inclusion auto des vues)
│       ├── style.css                      # Feuille de styles
│       ├── auth/
│       │   ├── login.php                  # Formulaire de connexion
│       │   └── register.php              # Formulaire d'inscription
│       ├── conference/
│       │   └── list.php                  # Liste des conférences avec filtre
│       ├── home/
│       │   └── index.php                 # Page d'accueil
│       └── inscriptions/
│           └── getInscriptions.php        # Mes inscriptions
└── images/                               # Ressources images (optionnel)
```

## Routage

Le routage est géré par `index.php` via les paramètres GET `c` (contrôleur) et `a` (action) :

```
index.php                                    → HomeController::index()
index.php?c=auth&a=login                     → AuthController::login()
index.php?c=auth&a=register                  → AuthController::register()
index.php?c=auth&a=logout                    → AuthController::logout()
index.php?c=conference&a=list                → ConferenceController::list()
index.php?c=conference&a=list&seminaire_id=1 → Conférences filtrées par séminaire
index.php?c=conference&a=inscrire            → ConferenceController::inscrire() (POST)
index.php?c=inscriptions&a=getInscriptions   → InscriptionsController::getInscriptions()
```

## Communication avec l'API REST

Toutes les données transitent par `ApiClient.php` via cURL en JSON.

| Méthode ApiClient       | Endpoint API      | HTTP | Description                              |
|-------------------------|-------------------|------|------------------------------------------|
| `login()`               | `login`           | POST | Authentification d'un participant        |
| `register()`            | `register`        | POST | Création d'un compte participant         |
| `getConferences()`      | `conferences`     | GET  | Toutes les conférences                   |
| `getConferences($id)`   | `conferences`     | POST | Conférences d'un séminaire               |
| `getSeminaires()`       | `seminaires`      | GET  | Liste de tous les séminaires             |
| `inscrire()`            | `inscription`     | POST | Inscription à une conférence             |
| `getInscriptions()`     | `mesinscriptions` | POST | Inscriptions d'un participant            |

## Technologies utilisées

- PHP (architecture MVC, sessions, cURL)
- API REST JSON
- MySQL (via l'API, pas d'accès direct)
- HTML / CSS
- Postman (tests des endpoints)
- WampServer
- VSCode

## Installation

1. Cloner le repository
   ```bash
   git clone https://github.com/ton-username/SITE_SEMINAIRE_API_ETUDIANT.git
   ```

2. Copier le dossier dans WampServer
   ```
   C:\wamp64\www\SITE_SEMINAIRE_API_ETUDIANT
   ```

3. S'assurer que l'API REST est bien accessible à l'URL :
   ```
   http://localhost/API/api.php
   ```

4. Accéder au site
   ```
   http://localhost/SITE_SEMINAIRE_API_ETUDIANT
   ```

## Auteur

**Sékou Mahamadou Zan DIARRA**  
Étudiant en BTS SIO option SLAM — Lycée Suzanne Valadon, Limoges
