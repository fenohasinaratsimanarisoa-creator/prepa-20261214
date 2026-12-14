<?php
/**
 * Initialisation : configuration, connexion PDO, vues, routes.
 */
$config = require __DIR__ . '/config.php';
date_default_timezone_set($config['app']['timezone']);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require __DIR__ . '/../helpers.php';

Flight::set('config', $config);
Flight::set('flight.views.path', __DIR__ . '/../views');
Flight::set('flight.log_errors', true);

$db = $config['db'];
$dsn = $db['socket'] !== ''
    ? "mysql:unix_socket={$db['socket']};dbname={$db['name']};charset=utf8mb4"
    : "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8mb4";

Flight::register('db', PDO::class, [$dsn, $db['user'], $db['password'], [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]]);

// Page d'erreur lisible (ex : base non créée)
Flight::map('error', function (Throwable $e) {
    Flight::response()->status(500);
    Flight::render('erreur', ['message' => $e->getMessage()], 'content');
    Flight::render('layout', ['titre' => 'Erreur']);
});

Flight::map('notFound', function () {
    Flight::response()->status(404);
    Flight::render('erreur', ['message' => 'Page introuvable : ' . Flight::request()->url], 'content');
    Flight::render('layout', ['titre' => 'Page introuvable']);
});

require __DIR__ . '/routes.php';
