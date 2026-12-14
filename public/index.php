<?php
/**
 * Point d'entrée unique de l'application (front controller Flight).
 */

// Serveur intégré de PHP (php -S) : servir directement les fichiers statiques (CSS…)
if (PHP_SAPI === 'cli-server') {
    $fichier = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($fichier !== __FILE__ && is_file($fichier)) {
        return false;
    }
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/config/bootstrap.php';

Flight::start();
