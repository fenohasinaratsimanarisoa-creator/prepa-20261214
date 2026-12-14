<?php
/**
 * Routes de l'application (voir aussi README.md, section « Routes »).
 */
use app\controllers\PanneController;
use app\controllers\RentabiliteController;
use app\controllers\TourneeController;

// Accueil provisoire : vérifie que Flight et la connexion à la base fonctionnent
Flight::route('GET /', function () {
    try {
        $version = Flight::db()->query('SELECT VERSION()')->fetchColumn();
        $message = '<div class="alerte alerte-succes">Connexion à la base réussie (MySQL ' . e($version) . ').</div>';
    } catch (Throwable $e) {
        $message = '<div class="alerte alerte-erreur">Connexion impossible : ' . e($e->getMessage()) . '</div>';
    }
    Flight::render('layout', [
        'titre' => 'Accueil',
        'content' => '<p>Projet Flight MVC installé.</p>' . $message,
        'flashes' => flashes(),
    ]);
});

// Partie 3 : saisie des tournées
Flight::route('GET /tournees', [TourneeController::class, 'index']);
Flight::route('GET /tournees/nouvelle', [TourneeController::class, 'creer']);
Flight::route('POST /tournees', [TourneeController::class, 'enregistrer']);
Flight::route('POST /tournees/@id:[0-9]+/supprimer', [TourneeController::class, 'supprimer']);

// Partie 4 : bénéfices et rentabilité
Flight::route('GET /rentabilite/journalier', [RentabiliteController::class, 'journalier']);   // requête 1
Flight::route('GET /rentabilite/motos', [RentabiliteController::class, 'parMoto']);          // requête 2
Flight::route('GET /rentabilite/jours', [RentabiliteController::class, 'parJour']);          // requête 3
Flight::route('GET /rentabilite/meilleures', [RentabiliteController::class, 'meilleures']);  // requête 4

// Partie 5 : pannes et disponibilité
Flight::route('GET /pannes', [PanneController::class, 'index']);
Flight::route('POST /pannes', [PanneController::class, 'enregistrer']);
Flight::route('POST /pannes/@id:[0-9]+/terminer', [PanneController::class, 'terminer']);
Flight::route('POST /pannes/@id:[0-9]+/supprimer', [PanneController::class, 'supprimer']);
Flight::route('GET /pannes/disponibles', [PanneController::class, 'disponibles']);           // requête 1
Flight::route('GET /pannes/taux', [PanneController::class, 'taux']);                         // requête 2
