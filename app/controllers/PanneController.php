<?php
namespace app\controllers;

use app\models\PanneModel;
use app\models\ReferenceModel;
use Flight;
use PDOException;

/**
 * Partie 5 : pannes et disponibilité.
 */
class PanneController extends Controller
{
    public function index(): void
    {
        $this->render('pannes/index', [
            'pannes' => (new PanneModel())->liste(),
            'motos' => (new ReferenceModel())->motos(),
            'erreurs' => $_SESSION['erreurs'] ?? [],
        ], 'Pannes des motos');
        unset($_SESSION['erreurs']);
    }

    public function enregistrer(): void
    {
        $donnees = $this->post();
        $model = new PanneModel();
        $erreurs = $model->valider($donnees, $propre);
        if (!$erreurs) {
            try {
                $model->creer($propre);
                flash('succes', 'Panne enregistrée.');
                Flight::redirect('/pannes');
                return;
            } catch (PDOException $e) {
                $erreurs[] = 'Refus de la base de données : ' . ($e->errorInfo[2] ?? $e->getMessage());
            }
        }
        $_SESSION['erreurs'] = $erreurs;
        set_old($donnees);
        Flight::redirect('/pannes');
    }

    public function terminer(int $id): void
    {
        $date = Flight::request()->data['date_fin'];
        if (!date_valide($date)) {
            flash('erreur', 'Date de fin invalide.');
        } else {
            (new PanneModel())->terminer($id, $date);
            flash('succes', 'Panne clôturée au ' . date_fr($date) . '.');
        }
        Flight::redirect('/pannes');
    }

    public function supprimer(int $id): void
    {
        (new PanneModel())->supprimer($id);
        flash('succes', 'Panne supprimée.');
        Flight::redirect('/pannes');
    }

    /** Requête 1 : motos disponibles à une date. */
    public function disponibles(): void
    {
        $jour = Flight::request()->query['date'];
        if (!date_valide($jour)) {
            $jour = date('Y-m-d');
        }
        $model = new PanneModel();
        $this->render('pannes/disponibles', [
            'jour' => $jour,
            'disponibles' => $model->motosDisponibles($jour),
            'enPanne' => $model->motosEnPanne($jour),
        ], 'Motos disponibles le ' . date_fr($jour));
    }

    /** Requête 2 : taux de pannes par mois et par moto. */
    public function taux(): void
    {
        $model = new PanneModel();
        $tousMois = $model->moisAvecPannes();
        $q = Flight::request()->query;
        $valideMois = function ($m) { return is_string($m) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $m); };
        $du = $valideMois($q['du']) ? $q['du'] : ($tousMois[0] ?? date('Y-m'));
        $au = $valideMois($q['au']) ? $q['au'] : (end($tousMois) ?: date('Y-m'));
        if ($au < $du) {
            [$du, $au] = [$au, $du];
        }
        $base = (int) Flight::get('config')['app']['jours_mois'];
        $lignes = $model->tauxPannes($du, $au, $base);

        // Tableau croisé : motos en lignes, mois en colonnes
        $mois = [];
        $croise = [];
        foreach ($lignes as $l) {
            $mois[$l['mois']] = true;
            $croise[$l['immatriculation']][$l['mois']] = $l;
        }
        $this->render('pannes/taux', [
            'du' => $du, 'au' => $au, 'base' => $base,
            'mois' => array_keys($mois),
            'croise' => $croise,
            'lignes' => $lignes,
        ], 'Taux de pannes par mois et par moto');
    }
}
