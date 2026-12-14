<?php
/**
 * Routes de l'application (voir aussi README.md, section « Routes »).
 */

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
