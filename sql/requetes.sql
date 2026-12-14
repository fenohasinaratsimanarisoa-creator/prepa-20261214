-- =====================================================================
--  Requêtes du sujet : requetes.sql
--  Auteurs : RATSIMANARISOA Fenohasina (ETU004715)
--            RAJAONARISON Fanomezana Brian (ETU004877)
--  Base : cooperative_moto (après create_tables.sql + insert_data.sql)
--  Les requêtes s'appuient sur la vue v_tournee (voir create_tables.sql) :
--  une ligne par tournée avec jour, moto, livreur, km, recette, carburant,
--  bénéfice = recette - carburant.
-- =====================================================================
USE cooperative_moto;

-- =====================================================================
-- PARTIE 4 : BÉNÉFICES ET RENTABILITÉ
-- =====================================================================

-- ---------------------------------------------------------------------
-- 1. Liste par jour des motos et du livreur correspondant
--    1.a kilomètres effectués   1.b montant recette   1.c montant carburant
-- ---------------------------------------------------------------------
SELECT a.date_jour                     AS jour,
       m.immatriculation               AS moto,
       CONCAT(l.prenom, ' ', l.nom)    AS livreur,
       COUNT(t.id_tournee)             AS nb_tournees,
       SUM(d.km)                       AS km_effectues,       -- 1.a
       SUM(t.recette)                  AS montant_recette,    -- 1.b
       SUM(t.carburant)                AS montant_carburant   -- 1.c
FROM affectation a
JOIN moto m     ON m.id_moto = a.id_moto
JOIN livreur l  ON l.id_livreur = a.id_livreur
JOIN tournee t  ON t.id_affectation = a.id_affectation
JOIN distance d ON d.id_depot = t.id_depot AND d.id_zone = t.id_zone
GROUP BY a.id_affectation, a.date_jour, m.immatriculation, l.prenom, l.nom
ORDER BY a.date_jour, m.immatriculation;

-- ---------------------------------------------------------------------
-- 2. Total du montant bénéfice par moto (bénéfice = recette - carburant)
-- ---------------------------------------------------------------------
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

-- Variante sur une période :
-- ... LEFT JOIN v_tournee v ON v.id_moto = m.id_moto
--                         AND v.jour BETWEEN '2026-11-01' AND '2026-11-30'

-- ---------------------------------------------------------------------
-- 3. Total du montant bénéfice par jour
-- ---------------------------------------------------------------------
SELECT v.jour,
       COUNT(*)            AS nb_tournees,
       SUM(v.recette)      AS total_recette,
       SUM(v.carburant)    AS total_carburant,
       SUM(v.benefice)     AS total_benefice
FROM v_tournee v
GROUP BY v.jour
ORDER BY v.jour;

-- ---------------------------------------------------------------------
-- 4. Tournées les plus rentables par jour
--    (la ou les tournées dont le bénéfice est maximal pour chaque jour ;
--     en cas d'égalité, toutes les tournées ex aequo sont affichées)
-- ---------------------------------------------------------------------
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

-- =====================================================================
-- PARTIE 5 : PANNES ET DISPONIBILITÉ
-- =====================================================================

-- ---------------------------------------------------------------------
-- 1. Motos disponibles à une date donnée (non en panne à cette date)
-- ---------------------------------------------------------------------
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

-- ---------------------------------------------------------------------
-- 2. Taux de pannes par mois et par moto, en pourcentage
--    Base : 25 jours de travail par mois.
--    jours_panne = nombre de jours de panne tombant dans le mois
--                  (une panne à cheval sur deux mois est découpée) ;
--    taux = MIN(jours_panne, 25) / 25 * 100
--    Une panne en cours (date_fin NULL) est comptée jusqu'à aujourd'hui.
-- ---------------------------------------------------------------------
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

-- Vérification à la main (panne de 2345 TBB du 28/10 au 04/11/2026) :
--   octobre  : 28, 29, 30, 31        -> 4 jours -> 4 / 25 = 16 %
--   novembre : 1, 2, 3, 4            -> 4 jours -> 4 / 25 = 16 %
