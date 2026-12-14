<?php
use app\controllers\PanneController;
use app\controllers\RentabiliteController;
use app\controllers\SalaireController;
use app\controllers\TourneeController;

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

Flight::route('GET /tournees', [TourneeController::class, 'index']);
Flight::route('GET /tournees/nouvelle', [TourneeController::class, 'creer']);
Flight::route('POST /tournees', [TourneeController::class, 'enregistrer']);
Flight::route('POST /tournees/@id:[0-9]+/supprimer', [TourneeController::class, 'supprimer']);

Flight::route('GET /rentabilite/journalier', [RentabiliteController::class, 'journalier']);
Flight::route('GET /rentabilite/motos', [RentabiliteController::class, 'parMoto']);
Flight::route('GET /rentabilite/jours', [RentabiliteController::class, 'parJour']);
Flight::route('GET /rentabilite/meilleures', [RentabiliteController::class, 'meilleures']);

Flight::route('GET /pannes', [PanneController::class, 'index']);
Flight::route('POST /pannes', [PanneController::class, 'enregistrer']);
Flight::route('POST /pannes/@id:[0-9]+/terminer', [PanneController::class, 'terminer']);
Flight::route('POST /pannes/@id:[0-9]+/supprimer', [PanneController::class, 'supprimer']);
Flight::route('GET /pannes/disponibles', [PanneController::class, 'disponibles']);
Flight::route('GET /pannes/taux', [PanneController::class, 'taux']);

Flight::route('GET /salaires', [SalaireController::class, 'index']);
Flight::route('GET /salaires/minimums', [SalaireController::class, 'minimums']);
Flight::route('POST /salaires/minimums', [SalaireController::class, 'enregistrerMinimum']);
Flight::route('GET /salaires/parametres', [SalaireController::class, 'parametres']);
Flight::route('POST /salaires/parametres', [SalaireController::class, 'enregistrerParametres']);
