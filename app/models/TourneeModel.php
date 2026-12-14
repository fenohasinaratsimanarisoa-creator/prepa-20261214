<?php
namespace app\models;

use DateTime;
use PDOException;

/**
 * Tournées et affectations journalières moto <-> livreur.
 */
class TourneeModel extends Model
{
    /** Tournées d'une journée (détail). */
    public function parJour(string $jour): array
    {
        return $this->all('SELECT * FROM v_tournee WHERE jour = ? ORDER BY immatriculation, date_debut', [$jour]);
    }

    /** Affectations d'une journée (moto <-> livreur). */
    public function affectationsDuJour(string $jour): array
    {
        return $this->all("SELECT a.*, m.immatriculation, CONCAT(l.prenom, ' ', l.nom) AS livreur
                           FROM affectation a
                           JOIN moto m ON m.id_moto = a.id_moto
                           JOIN livreur l ON l.id_livreur = a.id_livreur
                           WHERE a.date_jour = ?
                           ORDER BY m.immatriculation", [$jour]);
    }

    /**
     * Contrôle des données d'une nouvelle tournée.
     * Retourne la liste des erreurs (vide si tout est correct) ;
     * $propre reçoit les valeurs normalisées.
     */
    public function valider(array $d, ?array &$propre = null): array
    {
        $erreurs = [];
        $propre = [];
        $ref = new ReferenceModel($this->db);
        $panne = new PanneModel($this->db);

        $idMoto = (int) ($d['id_moto'] ?? 0);
        $idLivreur = (int) ($d['id_livreur'] ?? 0);
        $idDepot = (int) ($d['id_depot'] ?? 0);
        $idZone = (int) ($d['id_zone'] ?? 0);

        $moto = $idMoto ? $ref->moto($idMoto) : null;
        $livreur = $idLivreur ? $ref->livreur($idLivreur) : null;
        if (!$moto) {
            $erreurs[] = 'Choisissez une moto.';
        }
        if (!$livreur) {
            $erreurs[] = 'Choisissez un livreur.';
        }
        if (!$idDepot || !$idZone) {
            $erreurs[] = 'Choisissez le dépôt de départ et la zone de livraison.';
        } elseif ($ref->distance($idDepot, $idZone) === null) {
            $erreurs[] = 'Aucune distance n\'est définie pour ce couple dépôt / zone.';
        }

        $debut = $this->lireDateHeure($d['date_debut'] ?? '');
        $fin = $this->lireDateHeure($d['date_fin'] ?? '');
        if (!$debut) {
            $erreurs[] = 'Date et heure de début invalides.';
        }
        if (!$fin) {
            $erreurs[] = 'Date et heure de fin invalides.';
        }
        if ($debut && $fin) {
            if ($fin <= $debut) {
                $erreurs[] = 'La fin de la tournée doit être postérieure au début.';
            } elseif ($fin->format('Y-m-d') !== $debut->format('Y-m-d')) {
                $erreurs[] = 'Une tournée commence et se termine le même jour.';
            }
        }

        foreach (['recette' => 'La recette', 'carburant' => 'Le montant du carburant'] as $champ => $libelle) {
            $v = str_replace([' ', ','], ['', '.'], (string) ($d[$champ] ?? ''));
            if ($v === '' || !is_numeric($v) || (float) $v < 0) {
                $erreurs[] = "$libelle doit être un nombre positif ou nul.";
            } else {
                $propre[$champ] = round((float) $v, 2);
            }
        }

        if ($erreurs) {
            return $erreurs;
        }

        $jour = $debut->format('Y-m-d');
        $propre += [
            'id_moto' => $idMoto, 'id_livreur' => $idLivreur, 'id_depot' => $idDepot, 'id_zone' => $idZone,
            'jour' => $jour,
            'date_debut' => $debut->format('Y-m-d H:i:s'),
            'date_fin' => $fin->format('Y-m-d H:i:s'),
        ];

        if ($moto['date_mise_service'] > $jour) {
            $erreurs[] = "La moto {$moto['immatriculation']} n'est en service que depuis le " . date_fr($moto['date_mise_service']) . '.';
        }
        if ($panne->estEnPanne($idMoto, $jour)) {
            $erreurs[] = "La moto {$moto['immatriculation']} est en panne le " . date_fr($jour) . '.';
        }

        // Règle : une moto = un seul livreur par jour, un livreur = une seule moto par jour.
        $affMoto = $this->one("SELECT a.*, CONCAT(l.prenom, ' ', l.nom) AS livreur FROM affectation a
                               JOIN livreur l ON l.id_livreur = a.id_livreur
                               WHERE a.date_jour = ? AND a.id_moto = ?", [$jour, $idMoto]);
        if ($affMoto && (int) $affMoto['id_livreur'] !== $idLivreur) {
            $erreurs[] = "La moto {$moto['immatriculation']} est déjà conduite par {$affMoto['livreur']} le " . date_fr($jour) . '.';
        }
        $affLivreur = $this->one('SELECT a.*, m.immatriculation FROM affectation a
                                  JOIN moto m ON m.id_moto = a.id_moto
                                  WHERE a.date_jour = ? AND a.id_livreur = ?', [$jour, $idLivreur]);
        if ($affLivreur && (int) $affLivreur['id_moto'] !== $idMoto) {
            $erreurs[] = "{$livreur['nom_complet']} roule déjà avec la moto {$affLivreur['immatriculation']} le "
                . date_fr($jour) . ' : un livreur ne change pas de moto en cours de journée (ni en cours de tournée).';
        }

        // Pas de chevauchement avec une autre tournée de la même moto ou du même livreur.
        $conflit = $this->one('SELECT * FROM v_tournee
                               WHERE jour = ? AND (id_moto = ? OR id_livreur = ?)
                                 AND ? < date_fin AND ? > date_debut
                               LIMIT 1', [$jour, $idMoto, $idLivreur, $propre['date_debut'], $propre['date_fin']]);
        if ($conflit) {
            $erreurs[] = 'Chevauchement avec la tournée n°' . $conflit['id_tournee'] . ' ('
                . heure($conflit['date_debut']) . ' – ' . heure($conflit['date_fin']) . ').';
        }

        return $erreurs;
    }

    /** Enregistre une tournée déjà validée ; crée l'affectation du jour si besoin. */
    public function creer(array $p): int
    {
        $this->db->beginTransaction();
        try {
            $idAff = $this->value('SELECT id_affectation FROM affectation WHERE date_jour = ? AND id_moto = ? AND id_livreur = ?',
                [$p['jour'], $p['id_moto'], $p['id_livreur']]);
            if (!$idAff) {
                $this->execute('INSERT INTO affectation (date_jour, id_moto, id_livreur) VALUES (?, ?, ?)',
                    [$p['jour'], $p['id_moto'], $p['id_livreur']]);
                $idAff = (int) $this->db->lastInsertId();
            }
            $this->execute('INSERT INTO tournee (id_affectation, id_depot, id_zone, date_debut, date_fin, recette, carburant)
                            VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$idAff, $p['id_depot'], $p['id_zone'], $p['date_debut'], $p['date_fin'], $p['recette'], $p['carburant']]);
            $id = (int) $this->db->lastInsertId();
            $this->db->commit();
            return $id;
        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /** Supprime une tournée (et l'affectation si elle devient vide). */
    public function supprimer(int $id): void
    {
        $this->db->beginTransaction();
        $idAff = $this->value('SELECT id_affectation FROM tournee WHERE id_tournee = ?', [$id]);
        $this->execute('DELETE FROM tournee WHERE id_tournee = ?', [$id]);
        if ($idAff) {
            $this->execute('DELETE FROM affectation WHERE id_affectation = ?
                            AND NOT EXISTS (SELECT 1 FROM tournee WHERE id_affectation = ?)', [$idAff, $idAff]);
        }
        $this->db->commit();
    }

    private function lireDateHeure(string $valeur): ?DateTime
    {
        $valeur = trim($valeur);
        foreach (['Y-m-d\TH:i', 'Y-m-d\TH:i:s', 'Y-m-d H:i', 'Y-m-d H:i:s'] as $format) {
            $d = DateTime::createFromFormat($format, $valeur);
            if ($d && $d->format($format) === $valeur) {
                return $d;
            }
        }
        return null;
    }
}
