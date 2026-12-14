<?php
namespace app\models;

class SalaireModel extends Model
{
    public function salaires(string $du, string $au): array
    {
        return $this->all("SELECT x.*,
                                  CASE WHEN x.minimum IS NULL OR x.pct_haut IS NULL THEN NULL
                                       WHEN x.versement >= x.minimum THEN x.pct_haut
                                       ELSE x.pct_bas END AS pourcentage,
                                  CASE WHEN x.minimum IS NULL OR x.pct_haut IS NULL THEN NULL
                                       ELSE ROUND(x.versement * CASE WHEN x.versement >= x.minimum
                                                                     THEN x.pct_haut ELSE x.pct_bas END / 100, 2)
                                  END AS salaire
                           FROM (
                               SELECT a.date_jour AS jour, a.id_livreur, a.id_moto,
                                      CONCAT(l.prenom, ' ', l.nom) AS livreur,
                                      m.immatriculation AS moto,
                                      COUNT(t.id_tournee) AS nb_tournees,
                                      SUM(t.recette) AS versement,
                                      (SELECT vm.montant FROM versement_minimum vm
                                        WHERE vm.id_moto = a.id_moto AND vm.date_application <= a.date_jour
                                        ORDER BY vm.date_application DESC LIMIT 1) AS minimum,
                                      (SELECT ps.pourcentage_haut FROM parametre_salaire ps
                                        WHERE ps.date_application <= a.date_jour
                                        ORDER BY ps.date_application DESC LIMIT 1) AS pct_haut,
                                      (SELECT ps.pourcentage_bas FROM parametre_salaire ps
                                        WHERE ps.date_application <= a.date_jour
                                        ORDER BY ps.date_application DESC LIMIT 1) AS pct_bas
                               FROM affectation a
                               JOIN livreur l ON l.id_livreur = a.id_livreur
                               JOIN moto m ON m.id_moto = a.id_moto
                               JOIN tournee t ON t.id_affectation = a.id_affectation
                               WHERE a.date_jour BETWEEN ? AND ?
                               GROUP BY a.id_affectation, a.date_jour, a.id_livreur, a.id_moto, l.prenom, l.nom, m.immatriculation
                           ) x
                           ORDER BY x.jour, x.livreur", [$du, $au]);
    }

    public function totauxParLivreur(array $salaires): array
    {
        $totaux = [];
        foreach ($salaires as $s) {
            $cle = $s['livreur'];
            if (!isset($totaux[$cle])) {
                $totaux[$cle] = ['livreur' => $cle, 'jours' => 0, 'versement' => 0.0, 'salaire' => 0.0];
            }
            $totaux[$cle]['jours']++;
            $totaux[$cle]['versement'] += (float) $s['versement'];
            $totaux[$cle]['salaire'] += (float) $s['salaire'];
        }
        ksort($totaux);
        return array_values($totaux);
    }

    public function minimumsActuels(): array
    {
        return $this->all('SELECT m.id_moto, m.immatriculation,
                                  (SELECT vm.montant FROM versement_minimum vm
                                    WHERE vm.id_moto = m.id_moto AND vm.date_application <= CURDATE()
                                    ORDER BY vm.date_application DESC LIMIT 1) AS montant,
                                  (SELECT vm.date_application FROM versement_minimum vm
                                    WHERE vm.id_moto = m.id_moto AND vm.date_application <= CURDATE()
                                    ORDER BY vm.date_application DESC LIMIT 1) AS depuis
                           FROM moto m ORDER BY m.immatriculation');
    }

    public function historiqueMinimums(): array
    {
        return $this->all('SELECT vm.*, m.immatriculation FROM versement_minimum vm
                           JOIN moto m ON m.id_moto = vm.id_moto
                           ORDER BY vm.date_application DESC, m.immatriculation');
    }

    public function enregistrerMinimum(int $idMoto, float $montant, string $date): void
    {
        $this->execute('INSERT INTO versement_minimum (id_moto, montant, date_application) VALUES (?, ?, ?)
                        ON DUPLICATE KEY UPDATE montant = VALUES(montant)', [$idMoto, $montant, $date]);
    }

    public function parametresActuels()
    {
        return $this->one('SELECT * FROM parametre_salaire WHERE date_application <= CURDATE()
                           ORDER BY date_application DESC LIMIT 1');
    }

    public function historiqueParametres(): array
    {
        return $this->all('SELECT * FROM parametre_salaire ORDER BY date_application DESC');
    }

    public function enregistrerParametres(float $haut, float $bas, string $date): void
    {
        $this->execute('INSERT INTO parametre_salaire (pourcentage_haut, pourcentage_bas, date_application) VALUES (?, ?, ?)
                        ON DUPLICATE KEY UPDATE pourcentage_haut = VALUES(pourcentage_haut),
                                                pourcentage_bas = VALUES(pourcentage_bas)', [$haut, $bas, $date]);
    }
}
