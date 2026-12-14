<?php
namespace app\models;

/**
 * Tables de référence : motos, livreurs, dépôts, zones, distances.
 */
class ReferenceModel extends Model
{
    public function motos(): array
    {
        return $this->all('SELECT * FROM moto ORDER BY immatriculation');
    }

    public function moto(int $id)
    {
        return $this->one('SELECT * FROM moto WHERE id_moto = ?', [$id]);
    }

    public function livreurs(): array
    {
        return $this->all("SELECT l.*, CONCAT(l.prenom, ' ', l.nom) AS nom_complet
                           FROM livreur l ORDER BY l.prenom, l.nom");
    }

    public function livreur(int $id)
    {
        return $this->one("SELECT l.*, CONCAT(l.prenom, ' ', l.nom) AS nom_complet
                           FROM livreur l WHERE id_livreur = ?", [$id]);
    }

    public function depots(): array
    {
        return $this->all('SELECT * FROM depot ORDER BY nom');
    }

    public function zones(): array
    {
        return $this->all('SELECT * FROM zone_livraison ORDER BY nom');
    }

    public function distances(): array
    {
        return $this->all('SELECT d.id_depot, d.id_zone, d.km, dp.nom AS depot, z.nom AS zone
                           FROM distance d
                           JOIN depot dp ON dp.id_depot = d.id_depot
                           JOIN zone_livraison z ON z.id_zone = d.id_zone
                           ORDER BY dp.nom, z.nom');
    }

    public function distance(int $idDepot, int $idZone)
    {
        return $this->value('SELECT km FROM distance WHERE id_depot = ? AND id_zone = ?', [$idDepot, $idZone]);
    }

    /** Dernière journée qui contient des tournées (date par défaut des écrans). */
    public function dernierJour(): string
    {
        $jour = $this->value('SELECT MAX(date_jour) FROM affectation a
                              WHERE EXISTS (SELECT 1 FROM tournee t WHERE t.id_affectation = a.id_affectation)');
        return $jour ?: date('Y-m-d');
    }

    public function premierJour(): string
    {
        $jour = $this->value('SELECT MIN(date_jour) FROM affectation');
        return $jour ?: date('Y-m-d');
    }

    public function compteurs(): array
    {
        return $this->one('SELECT
            (SELECT COUNT(*) FROM moto)    AS motos,
            (SELECT COUNT(*) FROM livreur) AS livreurs,
            (SELECT COUNT(*) FROM tournee) AS tournees,
            (SELECT COUNT(*) FROM panne)   AS pannes,
            (SELECT COALESCE(SUM(recette - carburant), 0) FROM tournee) AS benefice');
    }
}
