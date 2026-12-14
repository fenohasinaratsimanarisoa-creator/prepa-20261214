<?php
/**
 * Fonctions utilitaires pour les vues et contrôleurs.
 */

/** Échappe une valeur pour l'affichage HTML. */
function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

/** URL absolue d'une route en tenant compte du sous-dossier d'installation. */
function url(string $chemin = '/'): string
{
    $base = rtrim(Flight::request()->base, '/');
    return $base . '/' . ltrim($chemin, '/');
}

/** Montant en Ariary : 125 000 Ar */
function ar($montant): string
{
    if ($montant === null || $montant === '') {
        return '—';
    }
    return number_format((float) $montant, 0, ',', ' ') . ' Ar';
}

/** Nombre avec décimales à la française. */
function nb($valeur, int $decimales = 2): string
{
    if ($valeur === null || $valeur === '') {
        return '—';
    }
    return number_format((float) $valeur, $decimales, ',', ' ');
}

/** Date AAAA-MM-JJ -> JJ/MM/AAAA */
function date_fr($date): string
{
    if (!$date) {
        return '—';
    }
    $t = strtotime($date);
    return $t ? date('d/m/Y', $t) : (string) $date;
}

/** Date-heure -> JJ/MM/AAAA HH:MM */
function datetime_fr($date): string
{
    if (!$date) {
        return '—';
    }
    $t = strtotime($date);
    return $t ? date('d/m/Y H:i', $t) : (string) $date;
}

/** Heure seule HH:MM */
function heure($date): string
{
    $t = strtotime((string) $date);
    return $t ? date('H:i', $t) : '—';
}

/** Mois AAAA-MM -> "novembre 2026" */
function mois_fr(string $mois): string
{
    $noms = [1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
        'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $t = strtotime($mois . '-01');
    return $t ? $noms[(int) date('n', $t)] . ' ' . date('Y', $t) : $mois;
}

/** Vérifie qu'une chaîne est une date valide AAAA-MM-JJ. */
function date_valide($date): bool
{
    if (!is_string($date)) {
        return false;
    }
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

/** Message flash (affiché une seule fois après redirection). */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/** Garde les valeurs saisies d'un formulaire après une erreur. */
function old(string $champ, $defaut = '')
{
    return $_SESSION['old'][$champ] ?? $defaut;
}

function set_old(array $donnees): void
{
    $_SESSION['old'] = $donnees;
}

function clear_old(): void
{
    unset($_SESSION['old']);
}

/** Lien de menu actif ? */
function actif(string $prefixe): string
{
    $courant = Flight::request()->url;
    $courant = strtok($courant, '?');
    if ($prefixe === '/') {
        return $courant === '/' ? 'actif' : '';
    }
    return strpos($courant, $prefixe) === 0 ? 'actif' : '';
}
