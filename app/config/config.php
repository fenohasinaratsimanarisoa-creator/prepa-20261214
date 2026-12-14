<?php
/**
 * Configuration de l'application.
 * Les valeurs par défaut correspondent au MySQL de XAMPP (root sans mot de passe).
 * Chaque valeur peut être surchargée par une variable d'environnement
 * (DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS, DB_SOCKET).
 */
$env = function ($cle, $defaut) {
    $v = getenv($cle);
    return ($v === false || $v === '') ? $defaut : $v;
};

return [
    'db' => [
        'host'     => $env('DB_HOST', '127.0.0.1'),
        'port'     => $env('DB_PORT', '3306'),
        'name'     => $env('DB_NAME', 'cooperative_moto'),
        'user'     => $env('DB_USER', 'root'),
        'password' => $env('DB_PASS', ''),
        'socket'   => $env('DB_SOCKET', ''),
    ],
    'app' => [
        'nom'          => 'Coopérative Moto Tana',
        'jours_mois'   => 25,   // base du taux de panne
        'timezone'     => 'Indian/Antananarivo',
        'auteurs'      => [
            'RATSIMANARISOA Fenohasina (ETU004715)',
            'RAJAONARISON Fanomezana Brian (ETU004877)',
        ],
    ],
];
