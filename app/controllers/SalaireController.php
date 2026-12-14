<?php
namespace app\controllers;

use app\models\ReferenceModel;
use app\models\SalaireModel;
use Flight;

class SalaireController extends Controller
{
    public function index(): void
    {
        [$du, $au] = $this->periode();
        if (!isset(Flight::request()->query['du'])) {
            $du = $au = (new ReferenceModel())->dernierJour();
        }
        $model = new SalaireModel();
        $salaires = $model->salaires($du, $au);
        $this->render('salaires/index', [
            'du' => $du, 'au' => $au,
            'salaires' => $salaires,
            'totaux' => $model->totauxParLivreur($salaires),
            'parametres' => $model->parametresActuels(),
        ], 'Salaire journalier des livreurs');
    }

    public function minimums(): void
    {
        $model = new SalaireModel();
        $this->render('salaires/minimums', [
            'actuels' => $model->minimumsActuels(),
            'historique' => $model->historiqueMinimums(),
            'motos' => (new ReferenceModel())->motos(),
        ], 'Versement minimum par moto');
    }

    public function enregistrerMinimum(): void
    {
        $d = $this->post();
        $idMoto = (int) ($d['id_moto'] ?? 0);
        $montant = str_replace([' ', ','], ['', '.'], (string) ($d['montant'] ?? ''));
        $date = $d['date_application'] ?? '';
        $erreurs = [];
        if (!$idMoto || !(new ReferenceModel())->moto($idMoto)) {
            $erreurs[] = 'Choisissez une moto.';
        }
        if ($montant === '' || !is_numeric($montant) || (float) $montant < 0) {
            $erreurs[] = 'Le montant doit être un nombre positif.';
        }
        if (!date_valide($date)) {
            $erreurs[] = "Date d'application invalide.";
        } elseif ($date < date('Y-m-d')) {
            $erreurs[] = "La date d'application ne peut pas être dans le passé : les salaires déjà calculés ne doivent pas changer.";
        }
        if ($erreurs) {
            foreach ($erreurs as $e) {
                flash('erreur', $e);
            }
            set_old($d);
        } else {
            (new SalaireModel())->enregistrerMinimum($idMoto, (float) $montant, $date);
            flash('succes', 'Versement minimum enregistré à partir du ' . date_fr($date) . '.');
        }
        Flight::redirect('/salaires/minimums');
    }

    public function parametres(): void
    {
        $model = new SalaireModel();
        $this->render('salaires/parametres', [
            'actuels' => $model->parametresActuels(),
            'historique' => $model->historiqueParametres(),
        ], 'Paramètres du salaire');
    }

    public function enregistrerParametres(): void
    {
        $d = $this->post();
        $haut = str_replace(',', '.', (string) ($d['pourcentage_haut'] ?? ''));
        $bas = str_replace(',', '.', (string) ($d['pourcentage_bas'] ?? ''));
        $date = $d['date_application'] ?? '';
        $erreurs = [];
        foreach (['haut' => $haut, 'bas' => $bas] as $nom => $v) {
            if ($v === '' || !is_numeric($v) || (float) $v < 0 || (float) $v > 100) {
                $erreurs[] = "Le pourcentage $nom doit être compris entre 0 et 100.";
            }
        }
        if (!$erreurs && (float) $bas > (float) $haut) {
            $erreurs[] = 'Le pourcentage bas ne peut pas dépasser le pourcentage haut.';
        }
        if (!date_valide($date)) {
            $erreurs[] = "Date d'application invalide.";
        } elseif ($date < date('Y-m-d')) {
            $erreurs[] = "La date d'application ne peut pas être dans le passé : les salaires déjà calculés ne doivent pas changer.";
        }
        if ($erreurs) {
            foreach ($erreurs as $e) {
                flash('erreur', $e);
            }
            set_old($d);
        } else {
            (new SalaireModel())->enregistrerParametres((float) $haut, (float) $bas, $date);
            flash('succes', 'Nouveaux pourcentages applicables à partir du ' . date_fr($date)
                . '. Les salaires des jours précédents sont inchangés.');
        }
        Flight::redirect('/salaires/parametres');
    }
}
