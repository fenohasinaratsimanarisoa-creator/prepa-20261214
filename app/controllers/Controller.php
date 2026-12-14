<?php
namespace app\controllers;

use app\models\ReferenceModel;
use Flight;

/**
 * Classe de base des contrôleurs : rendu avec le gabarit commun,
 * lecture d'une période (du / au) dans l'URL.
 */
abstract class Controller
{
    protected function render(string $vue, array $donnees, string $titre): void
    {
        $donnees['titre'] = $titre;
        Flight::render($vue, $donnees, 'content');
        Flight::render('layout', ['titre' => $titre, 'flashes' => flashes()]);
        clear_old();
    }

    /**
     * Période demandée ?du=AAAA-MM-JJ&au=AAAA-MM-JJ.
     * Par défaut : le mois de la dernière journée travaillée.
     */
    protected function periode(): array
    {
        $q = Flight::request()->query;
        $ref = new ReferenceModel();
        $dernier = $ref->dernierJour();
        $du = date_valide($q['du']) ? $q['du'] : substr($dernier, 0, 8) . '01';
        $au = date_valide($q['au']) ? $q['au'] : date('Y-m-t', strtotime($dernier));
        if ($au < $du) {
            [$du, $au] = [$au, $du];
        }
        return [$du, $au];
    }

    protected function post(): array
    {
        return Flight::request()->data->getData();
    }
}
