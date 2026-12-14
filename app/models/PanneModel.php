<?php
namespace app\models;

/**
 * Partie 5 : pannes et disponibilité des motos.
 */
class PanneModel extends Model
{
    public function liste(): array
    {
        return $this->all('SELECT p.*, m.immatriculation,
                                  DATEDIFF(COALESCE(p.date_fin, CURDATE()), p.date_debut) + 1 AS nb_jours
                           FROM panne p JOIN moto m ON m.id_moto = p.id_moto
                           ORDER BY p.date_debut DESC, m.immatriculation');
    }

    public function estEnPanne(int $idMoto, string $jour): bool
    {
        return (bool) $this->value('SELECT COUNT(*) FROM panne
                                    WHERE id_moto = ? AND date_debut <= ?
                                      AND (date_fin IS NULL OR date_fin >= ?)', [$idMoto, $jour, $jour]);
    }

    /** Contrôle d'une nouvelle panne : retourne la liste des erreurs. */
    public function valider(array $d, ?array &$propre = null): array
    {
        $erreurs = [];
        $idMoto = (int) ($d['id_moto'] ?? 0);
        $debut = trim($d['date_debut'] ?? '');
        $fin = trim($d['date_fin'] ?? '');
        $propre = [
            'id_moto' => $idMoto,
            'date_debut' => $debut,
            'date_fin' => $fin === '' ? null : $fin,
            'description' => trim($d['description'] ?? '') ?: null,
        ];

        if (!$idMoto || !(new ReferenceModel($this->db))->moto($idMoto)) {
            $erreurs[] = 'Choisissez une moto.';
        }
        if (!date_valide($debut)) {
            $erreurs[] = 'Date de début invalide.';
        }
        if ($fin !== '' && !date_valide($fin)) {
            $erreurs[] = 'Date de fin invalide.';
        }
        if ($erreurs) {
            return $erreurs;
        }
        if ($propre['date_fin'] !== null && $propre['date_fin'] < $debut) {
            $erreurs[] = 'La date de fin doit être postérieure ou égale à la date de début.';
        }

        $finCalc = $propre['date_fin'] ?? '9999-12-31';
        if ($this->value("SELECT COUNT(*) FROM panne WHERE id_moto = ?
                          AND date_debut <= ? AND COALESCE(date_fin, '9999-12-31') >= ?",
            [$idMoto, $finCalc, $debut])) {
            $erreurs[] = 'Cette période chevauche une panne déjà enregistrée pour cette moto.';
        }
        $nb = (int) $this->value('SELECT COUNT(*) FROM affectation a
                                  WHERE a.id_moto = ? AND a.date_jour BETWEEN ? AND ?', [$idMoto, $debut, $finCalc]);
        if ($nb > 0) {
            $erreurs[] = "La moto a déjà des tournées enregistrées sur $nb jour(s) de cette période : "
                . 'une moto en panne ne peut pas rouler.';
        }
        return $erreurs;
    }

    public function creer(array $p): int
    {
        $this->execute('INSERT INTO panne (id_moto, date_debut, date_fin, description) VALUES (?, ?, ?, ?)',
            [$p['id_moto'], $p['date_debut'], $p['date_fin'], $p['description']]);
        return (int) $this->db->lastInsertId();
    }

    /** Clôture une panne en cours. */
    public function terminer(int $id, string $dateFin): void
    {
        $this->execute('UPDATE panne SET date_fin = ? WHERE id_panne = ? AND date_fin IS NULL AND date_debut <= ?',
            [$dateFin, $id, $dateFin]);
    }

    public function supprimer(int $id): void
    {
        $this->execute('DELETE FROM panne WHERE id_panne = ?', [$id]);
    }

    /** Requête 1 : motos disponibles (non en panne) à une date. */
    public function motosDisponibles(string $jour): array
    {
        return $this->all('SELECT m.*
                           FROM moto m
                           WHERE m.date_mise_service <= ?
                             AND NOT EXISTS (SELECT 1 FROM panne p
                                             WHERE p.id_moto = m.id_moto
                                               AND p.date_debut <= ?
                                               AND (p.date_fin IS NULL OR p.date_fin >= ?))
                           ORDER BY m.immatriculation', [$jour, $jour, $jour]);
    }

    /** Motos en panne à une date (pour l'affichage). */
    public function motosEnPanne(string $jour): array
    {
        return $this->all('SELECT m.immatriculation, p.*
                           FROM panne p JOIN moto m ON m.id_moto = p.id_moto
                           WHERE p.date_debut <= ? AND (p.date_fin IS NULL OR p.date_fin >= ?)
                           ORDER BY m.immatriculation', [$jour, $jour]);
    }

    /** Mois (AAAA-MM) couverts par au moins une panne. */
    public function moisAvecPannes(): array
    {
        $bornes = $this->one('SELECT MIN(date_debut) AS mini, MAX(COALESCE(date_fin, CURDATE())) AS maxi FROM panne');
        if (!$bornes || !$bornes['mini']) {
            return [];
        }
        $mois = [];
        $d = new \DateTime(substr($bornes['mini'], 0, 7) . '-01');
        $fin = new \DateTime(substr($bornes['maxi'], 0, 7) . '-01');
        while ($d <= $fin) {
            $mois[] = $d->format('Y-m');
            $d->modify('+1 month');
        }
        return $mois;
    }

    /**
     * Requête 2 : taux de pannes par mois et par moto (base : $joursBase jours de travail).
     * Une panne à cheval sur deux mois est découpée : seuls les jours du mois comptent.
     */
    public function tauxPannes(string $du, string $au, int $joursBase = 25): array
    {
        return $this->all("WITH RECURSIVE mois AS (
                               SELECT CAST(? AS DATE) AS debut_mois
                               UNION ALL
                               SELECT debut_mois + INTERVAL 1 MONTH FROM mois
                               WHERE debut_mois + INTERVAL 1 MONTH <= CAST(? AS DATE)
                           ),
                           jours AS (
                               SELECT mo.debut_mois, m.id_moto, m.immatriculation,
                                      COALESCE(SUM(DATEDIFF(LEAST(COALESCE(p.date_fin, CURDATE()), LAST_DAY(mo.debut_mois)),
                                                            GREATEST(p.date_debut, mo.debut_mois)) + 1), 0) AS jours_panne
                               FROM mois mo
                               CROSS JOIN moto m
                               LEFT JOIN panne p ON p.id_moto = m.id_moto
                                                AND p.date_debut <= LAST_DAY(mo.debut_mois)
                                                AND COALESCE(p.date_fin, CURDATE()) >= mo.debut_mois
                               GROUP BY mo.debut_mois, m.id_moto, m.immatriculation
                           )
                           SELECT DATE_FORMAT(debut_mois, '%Y-%m') AS mois, id_moto, immatriculation, jours_panne,
                                  ROUND(LEAST(jours_panne, ?) / ? * 100, 2) AS taux
                           FROM jours
                           ORDER BY mois, immatriculation",
            [$du . '-01', $au . '-01', $joursBase, $joursBase]);
    }
}
