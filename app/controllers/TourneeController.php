<?php
namespace app\controllers;

use app\models\ReferenceModel;
use app\models\TourneeModel;
use Flight;
use PDOException;

class TourneeController extends Controller
{
    /** Liste des tournées d'une journée. */
    public function index(): void
    {
        $ref = new ReferenceModel();
        $jour = Flight::request()->query['jour'];
        if (!date_valide($jour)) {
            $jour = $ref->dernierJour();
        }
        $model = new TourneeModel();
        $this->render('tournees/index', [
            'jour' => $jour,
            'precedent' => date('Y-m-d', strtotime("$jour -1 day")),
            'suivant' => date('Y-m-d', strtotime("$jour +1 day")),
            'tournees' => $model->parJour($jour),
            'affectations' => $model->affectationsDuJour($jour),
        ], 'Tournées du ' . date_fr($jour));
    }

    /** Formulaire de saisie. */
    public function creer(): void
    {
        $ref = new ReferenceModel();
        $this->render('tournees/form', [
            'motos' => $ref->motos(),
            'livreurs' => $ref->livreurs(),
            'depots' => $ref->depots(),
            'zones' => $ref->zones(),
            'distances' => $ref->distances(),
            'erreurs' => $_SESSION['erreurs'] ?? [],
        ], 'Saisir une tournée');
        unset($_SESSION['erreurs']);
    }

    /** Enregistrement. */
    public function enregistrer(): void
    {
        $donnees = $this->post();
        $model = new TourneeModel();
        $erreurs = $model->valider($donnees, $propre);
        if (!$erreurs) {
            try {
                $id = $model->creer($propre);
                flash('succes', "Tournée n°$id enregistrée.");
                Flight::redirect('/tournees?jour=' . $propre['jour']);
                return;
            } catch (PDOException $e) {
                $erreurs[] = 'Refus de la base de données : ' . ($e->errorInfo[2] ?? $e->getMessage());
            }
        }
        $_SESSION['erreurs'] = $erreurs;
        set_old($donnees);
        Flight::redirect('/tournees/nouvelle');
    }

    public function supprimer(int $id): void
    {
        $jour = Flight::request()->data['jour'];
        (new TourneeModel())->supprimer($id);
        flash('succes', "Tournée n°$id supprimée.");
        Flight::redirect('/tournees' . (date_valide($jour) ? '?jour=' . $jour : ''));
    }
}
