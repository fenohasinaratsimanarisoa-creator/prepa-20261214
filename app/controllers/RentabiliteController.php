<?php
namespace app\controllers;

use app\models\RentabiliteModel;

/**
 * Partie 4 : bénéfices et rentabilité (requêtes 1 à 4).
 */
class RentabiliteController extends Controller
{
    /** Requête 1 */
    public function journalier(): void
    {
        [$du, $au] = $this->periode();
        $this->render('rentabilite/journalier', [
            'du' => $du, 'au' => $au,
            'lignes' => (new RentabiliteModel())->listeJournaliere($du, $au),
        ], 'Liste journalière motos / livreurs');
    }

    /** Requête 2 */
    public function parMoto(): void
    {
        [$du, $au] = $this->periode();
        $this->render('rentabilite/motos', [
            'du' => $du, 'au' => $au,
            'lignes' => (new RentabiliteModel())->beneficeParMoto($du, $au),
        ], 'Bénéfice par moto');
    }

    /** Requête 3 */
    public function parJour(): void
    {
        [$du, $au] = $this->periode();
        $this->render('rentabilite/jours', [
            'du' => $du, 'au' => $au,
            'lignes' => (new RentabiliteModel())->beneficeParJour($du, $au),
        ], 'Bénéfice par jour');
    }

    /** Requête 4 */
    public function meilleures(): void
    {
        [$du, $au] = $this->periode();
        $this->render('rentabilite/meilleures', [
            'du' => $du, 'au' => $au,
            'lignes' => (new RentabiliteModel())->meilleuresTournees($du, $au),
        ], 'Tournées les plus rentables par jour');
    }
}
