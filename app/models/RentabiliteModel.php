<?php
namespace app\models;

/**
 * Requêtes de la partie 4 : bénéfices et rentabilité.
 */
class RentabiliteModel extends Model
{
    /** Requête 1 : liste par jour des motos et du livreur, km, recette, carburant. */
    public function listeJournaliere(string $du, string $au): array
    {
        return $this->all("SELECT a.date_jour AS jour,
                                  m.immatriculation AS moto,
                                  CONCAT(l.prenom, ' ', l.nom) AS livreur,
                                  COUNT(t.id_tournee) AS nb_tournees,
                                  SUM(d.km) AS km_effectues,
                                  SUM(t.recette) AS montant_recette,
                                  SUM(t.carburant) AS montant_carburant,
                                  SUM(t.recette - t.carburant) AS benefice
                           FROM affectation a
                           JOIN moto m ON m.id_moto = a.id_moto
                           JOIN livreur l ON l.id_livreur = a.id_livreur
                           JOIN tournee t ON t.id_affectation = a.id_affectation
                           JOIN distance d ON d.id_depot = t.id_depot AND d.id_zone = t.id_zone
                           WHERE a.date_jour BETWEEN ? AND ?
                           GROUP BY a.id_affectation, a.date_jour, m.immatriculation, l.prenom, l.nom
                           ORDER BY a.date_jour, m.immatriculation", [$du, $au]);
    }

    /** Requête 2 : total du bénéfice par moto. */
    public function beneficeParMoto(string $du, string $au): array
    {
        return $this->all('SELECT m.id_moto, m.immatriculation, m.marque, m.modele,
                                  COUNT(v.id_tournee) AS nb_tournees,
                                  COALESCE(SUM(v.km), 0) AS km,
                                  COALESCE(SUM(v.recette), 0) AS total_recette,
                                  COALESCE(SUM(v.carburant), 0) AS total_carburant,
                                  COALESCE(SUM(v.benefice), 0) AS total_benefice
                           FROM moto m
                           LEFT JOIN v_tournee v ON v.id_moto = m.id_moto AND v.jour BETWEEN ? AND ?
                           GROUP BY m.id_moto, m.immatriculation, m.marque, m.modele
                           ORDER BY total_benefice DESC', [$du, $au]);
    }

    /** Requête 3 : total du bénéfice par jour. */
    public function beneficeParJour(string $du, string $au): array
    {
        return $this->all('SELECT v.jour,
                                  COUNT(*) AS nb_tournees,
                                  SUM(v.recette) AS total_recette,
                                  SUM(v.carburant) AS total_carburant,
                                  SUM(v.benefice) AS total_benefice
                           FROM v_tournee v
                           WHERE v.jour BETWEEN ? AND ?
                           GROUP BY v.jour
                           ORDER BY v.jour', [$du, $au]);
    }

    /** Requête 4 : tournées les plus rentables par jour (ex aequo inclus). */
    public function meilleuresTournees(string $du, string $au): array
    {
        return $this->all('SELECT v.*, ROUND(v.benefice / v.km, 2) AS benefice_par_km
                           FROM v_tournee v
                           WHERE v.jour BETWEEN ? AND ?
                             AND v.benefice = (SELECT MAX(v2.benefice) FROM v_tournee v2 WHERE v2.jour = v.jour)
                           ORDER BY v.jour, v.id_tournee', [$du, $au]);
    }
}
