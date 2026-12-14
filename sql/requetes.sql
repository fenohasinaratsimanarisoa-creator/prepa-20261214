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
