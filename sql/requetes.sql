USE cooperative_moto;

SELECT a.date_jour                     AS jour,
       m.immatriculation               AS moto,
       CONCAT(l.prenom, ' ', l.nom)    AS livreur,
       COUNT(t.id_tournee)             AS nb_tournees,
       SUM(d.km)                       AS km_effectues,
       SUM(t.recette)                  AS montant_recette,
       SUM(t.carburant)                AS montant_carburant
FROM affectation a
JOIN moto m     ON m.id_moto = a.id_moto
JOIN livreur l  ON l.id_livreur = a.id_livreur
JOIN tournee t  ON t.id_affectation = a.id_affectation
JOIN distance d ON d.id_depot = t.id_depot AND d.id_zone = t.id_zone
GROUP BY a.id_affectation, a.date_jour, m.immatriculation, l.prenom, l.nom
ORDER BY a.date_jour, m.immatriculation;

SELECT m.id_moto,
       m.immatriculation,
       COUNT(v.id_tournee)               AS nb_tournees,
       COALESCE(SUM(v.recette), 0)       AS total_recette,
       COALESCE(SUM(v.carburant), 0)     AS total_carburant,
       COALESCE(SUM(v.benefice), 0)      AS total_benefice
FROM moto m
LEFT JOIN v_tournee v ON v.id_moto = m.id_moto
GROUP BY m.id_moto, m.immatriculation
ORDER BY total_benefice DESC;

SELECT v.jour,
       COUNT(*)            AS nb_tournees,
       SUM(v.recette)      AS total_recette,
       SUM(v.carburant)    AS total_carburant,
       SUM(v.benefice)     AS total_benefice
FROM v_tournee v
GROUP BY v.jour
ORDER BY v.jour;

SELECT v.jour,
       v.id_tournee,
       v.immatriculation,
       v.livreur,
       v.depot,
       v.zone,
       v.date_debut,
       v.date_fin,
       v.km,
       v.recette,
       v.carburant,
       v.benefice,
       ROUND(v.benefice / v.km, 2) AS benefice_par_km
FROM v_tournee v
WHERE v.benefice = (SELECT MAX(v2.benefice)
                    FROM v_tournee v2
                    WHERE v2.jour = v.jour)
ORDER BY v.jour, v.id_tournee;

SET @date_choisie = '2026-11-02';

SELECT m.id_moto, m.immatriculation, m.marque, m.modele
FROM moto m
WHERE m.date_mise_service <= @date_choisie
  AND NOT EXISTS (SELECT 1
                  FROM panne p
                  WHERE p.id_moto = m.id_moto
                    AND p.date_debut <= @date_choisie
                    AND (p.date_fin IS NULL OR p.date_fin >= @date_choisie))
ORDER BY m.immatriculation;

WITH RECURSIVE mois AS (
    SELECT CAST(DATE_FORMAT(MIN(date_debut), '%Y-%m-01') AS DATE) AS debut_mois
    FROM panne
    UNION ALL
    SELECT debut_mois + INTERVAL 1 MONTH
    FROM mois
    WHERE debut_mois + INTERVAL 1 MONTH <= (SELECT MAX(COALESCE(date_fin, CURDATE())) FROM panne)
),
jours AS (
    SELECT mo.debut_mois,
           m.id_moto,
           m.immatriculation,
           COALESCE(SUM(DATEDIFF(LEAST(COALESCE(p.date_fin, CURDATE()), LAST_DAY(mo.debut_mois)),
                                 GREATEST(p.date_debut, mo.debut_mois)) + 1), 0) AS jours_panne
    FROM mois mo
    CROSS JOIN moto m
    LEFT JOIN panne p ON p.id_moto = m.id_moto
                     AND p.date_debut <= LAST_DAY(mo.debut_mois)
                     AND COALESCE(p.date_fin, CURDATE()) >= mo.debut_mois
    GROUP BY mo.debut_mois, m.id_moto, m.immatriculation
)
SELECT DATE_FORMAT(debut_mois, '%Y-%m')               AS mois,
       immatriculation                                AS moto,
       jours_panne,
       ROUND(LEAST(jours_panne, 25) / 25 * 100, 2)    AS taux_panne_pct
FROM jours
ORDER BY mois, moto;

SELECT x.jour,
       x.livreur,
       x.moto,
       x.versement,
       x.minimum,
       CASE WHEN x.versement >= x.minimum THEN x.pct_haut ELSE x.pct_bas END AS pourcentage,
       ROUND(x.versement *
             CASE WHEN x.versement >= x.minimum THEN x.pct_haut ELSE x.pct_bas END / 100, 2) AS salaire
FROM (
    SELECT a.date_jour                    AS jour,
           a.id_livreur,
           CONCAT(l.prenom, ' ', l.nom)   AS livreur,
           m.immatriculation              AS moto,
           SUM(t.recette)                 AS versement,
           (SELECT vm.montant FROM versement_minimum vm
             WHERE vm.id_moto = a.id_moto AND vm.date_application <= a.date_jour
             ORDER BY vm.date_application DESC LIMIT 1)          AS minimum,
           (SELECT ps.pourcentage_haut FROM parametre_salaire ps
             WHERE ps.date_application <= a.date_jour
             ORDER BY ps.date_application DESC LIMIT 1)          AS pct_haut,
           (SELECT ps.pourcentage_bas FROM parametre_salaire ps
             WHERE ps.date_application <= a.date_jour
             ORDER BY ps.date_application DESC LIMIT 1)          AS pct_bas
    FROM affectation a
    JOIN livreur l ON l.id_livreur = a.id_livreur
    JOIN moto m    ON m.id_moto = a.id_moto
    JOIN tournee t ON t.id_affectation = a.id_affectation
    GROUP BY a.id_affectation, a.date_jour, a.id_livreur, a.id_moto, l.prenom, l.nom, m.immatriculation
) x
ORDER BY x.jour, x.livreur;

SELECT y.livreur, COUNT(*) AS jours_travailles, SUM(y.salaire) AS total_salaire
FROM (
    SELECT a.date_jour, CONCAT(l.prenom, ' ', l.nom) AS livreur,
           ROUND(SUM(t.recette) *
                 CASE WHEN SUM(t.recette) >= (SELECT vm.montant FROM versement_minimum vm
                                              WHERE vm.id_moto = a.id_moto AND vm.date_application <= a.date_jour
                                              ORDER BY vm.date_application DESC LIMIT 1)
                      THEN (SELECT ps.pourcentage_haut FROM parametre_salaire ps
                            WHERE ps.date_application <= a.date_jour ORDER BY ps.date_application DESC LIMIT 1)
                      ELSE (SELECT ps.pourcentage_bas FROM parametre_salaire ps
                            WHERE ps.date_application <= a.date_jour ORDER BY ps.date_application DESC LIMIT 1)
                 END / 100, 2) AS salaire
    FROM affectation a
    JOIN livreur l ON l.id_livreur = a.id_livreur
    JOIN tournee t ON t.id_affectation = a.id_affectation
    WHERE a.date_jour BETWEEN '2026-11-01' AND '2026-11-30'
    GROUP BY a.id_affectation, a.date_jour, a.id_moto, l.prenom, l.nom
) y
GROUP BY y.livreur
ORDER BY y.livreur;
