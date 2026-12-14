DROP DATABASE IF EXISTS cooperative_moto;
CREATE DATABASE cooperative_moto CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE cooperative_moto;

CREATE TABLE moto (
    id_moto           INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation   VARCHAR(20)  NOT NULL UNIQUE,
    marque            VARCHAR(50)  NOT NULL,
    modele            VARCHAR(50)  NOT NULL,
    date_mise_service DATE         NOT NULL
) ENGINE = InnoDB;

CREATE TABLE livreur (
    id_livreur    INT AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(50) NOT NULL,
    prenom        VARCHAR(50) NOT NULL,
    telephone     VARCHAR(20),
    date_embauche DATE        NOT NULL
) ENGINE = InnoDB;

CREATE TABLE depot (
    id_depot INT AUTO_INCREMENT PRIMARY KEY,
    nom      VARCHAR(50)  NOT NULL UNIQUE,
    adresse  VARCHAR(150)
) ENGINE = InnoDB;

CREATE TABLE zone_livraison (
    id_zone INT AUTO_INCREMENT PRIMARY KEY,
    nom     VARCHAR(50) NOT NULL UNIQUE
) ENGINE = InnoDB;

CREATE TABLE distance (
    id_depot INT          NOT NULL,
    id_zone  INT          NOT NULL,
    km       DECIMAL(6,2) NOT NULL,
    PRIMARY KEY (id_depot, id_zone),
    CONSTRAINT fk_distance_depot FOREIGN KEY (id_depot) REFERENCES depot (id_depot),
    CONSTRAINT fk_distance_zone  FOREIGN KEY (id_zone)  REFERENCES zone_livraison (id_zone),
    CONSTRAINT ck_distance_km CHECK (km > 0)
) ENGINE = InnoDB;

CREATE TABLE affectation (
    id_affectation INT AUTO_INCREMENT PRIMARY KEY,
    date_jour      DATE NOT NULL,
    id_moto        INT  NOT NULL,
    id_livreur     INT  NOT NULL,
    CONSTRAINT uq_affectation_moto    UNIQUE (date_jour, id_moto),
    CONSTRAINT uq_affectation_livreur UNIQUE (date_jour, id_livreur),
    CONSTRAINT fk_affectation_moto    FOREIGN KEY (id_moto)    REFERENCES moto (id_moto),
    CONSTRAINT fk_affectation_livreur FOREIGN KEY (id_livreur) REFERENCES livreur (id_livreur)
) ENGINE = InnoDB;

CREATE TABLE tournee (
    id_tournee     INT AUTO_INCREMENT PRIMARY KEY,
    id_affectation INT           NOT NULL,
    id_depot       INT           NOT NULL,
    id_zone        INT           NOT NULL,
    date_debut     DATETIME      NOT NULL,
    date_fin       DATETIME      NOT NULL,
    recette        DECIMAL(12,2) NOT NULL,
    carburant      DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_tournee_affectation FOREIGN KEY (id_affectation) REFERENCES affectation (id_affectation),
    CONSTRAINT fk_tournee_distance    FOREIGN KEY (id_depot, id_zone) REFERENCES distance (id_depot, id_zone),
    CONSTRAINT ck_tournee_dates     CHECK (date_fin > date_debut),
    CONSTRAINT ck_tournee_recette   CHECK (recette >= 0),
    CONSTRAINT ck_tournee_carburant CHECK (carburant >= 0)
) ENGINE = InnoDB;

CREATE INDEX idx_tournee_debut ON tournee (date_debut);

CREATE TABLE panne (
    id_panne    INT AUTO_INCREMENT PRIMARY KEY,
    id_moto     INT  NOT NULL,
    date_debut  DATE NOT NULL,
    date_fin    DATE NULL,
    description VARCHAR(255),
    CONSTRAINT fk_panne_moto FOREIGN KEY (id_moto) REFERENCES moto (id_moto),
    CONSTRAINT ck_panne_dates CHECK (date_fin IS NULL OR date_fin >= date_debut)
) ENGINE = InnoDB;

CREATE TABLE versement_minimum (
    id_versement_minimum INT AUTO_INCREMENT PRIMARY KEY,
    id_moto          INT           NOT NULL,
    montant          DECIMAL(12,2) NOT NULL,
    date_application DATE          NOT NULL,
    CONSTRAINT uq_versement_minimum UNIQUE (id_moto, date_application),
    CONSTRAINT fk_vm_moto FOREIGN KEY (id_moto) REFERENCES moto (id_moto),
    CONSTRAINT ck_vm_montant CHECK (montant >= 0)
) ENGINE = InnoDB;

CREATE TABLE parametre_salaire (
    id_parametre     INT AUTO_INCREMENT PRIMARY KEY,
    pourcentage_haut DECIMAL(5,2) NOT NULL,
    pourcentage_bas  DECIMAL(5,2) NOT NULL,
    date_application DATE         NOT NULL UNIQUE,
    CONSTRAINT ck_ps_haut CHECK (pourcentage_haut BETWEEN 0 AND 100),
    CONSTRAINT ck_ps_bas  CHECK (pourcentage_bas  BETWEEN 0 AND 100)
) ENGINE = InnoDB;

CREATE VIEW v_tournee AS
SELECT t.id_tournee,
       a.id_affectation,
       a.date_jour                       AS jour,
       a.id_moto,
       m.immatriculation,
       a.id_livreur,
       CONCAT(l.prenom, ' ', l.nom)      AS livreur,
       t.id_depot,
       dp.nom                            AS depot,
       t.id_zone,
       z.nom                             AS zone,
       t.date_debut,
       t.date_fin,
       d.km,
       t.recette,
       t.carburant,
       t.recette - t.carburant           AS benefice
FROM tournee t
JOIN affectation a     ON a.id_affectation = t.id_affectation
JOIN moto m            ON m.id_moto = a.id_moto
JOIN livreur l         ON l.id_livreur = a.id_livreur
JOIN distance d        ON d.id_depot = t.id_depot AND d.id_zone = t.id_zone
JOIN depot dp          ON dp.id_depot = t.id_depot
JOIN zone_livraison z  ON z.id_zone = t.id_zone;

DELIMITER $$

CREATE TRIGGER trg_affectation_bi BEFORE INSERT ON affectation
FOR EACH ROW
BEGIN
    IF EXISTS (SELECT 1 FROM panne p
               WHERE p.id_moto = NEW.id_moto
                 AND p.date_debut <= NEW.date_jour
                 AND (p.date_fin IS NULL OR p.date_fin >= NEW.date_jour)) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cette moto est en panne a cette date.';
    END IF;
END$$

CREATE TRIGGER trg_tournee_bi BEFORE INSERT ON tournee
FOR EACH ROW
BEGIN
    DECLARE v_jour DATE;
    SELECT date_jour INTO v_jour FROM affectation WHERE id_affectation = NEW.id_affectation;
    IF DATE(NEW.date_debut) <> v_jour OR DATE(NEW.date_fin) <> v_jour THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La tournee doit commencer et finir le jour de l affectation.';
    END IF;
    IF EXISTS (SELECT 1 FROM tournee t
               WHERE t.id_affectation = NEW.id_affectation
                 AND NEW.date_debut < t.date_fin
                 AND NEW.date_fin   > t.date_debut) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Chevauchement avec une autre tournee du meme livreur.';
    END IF;
END$$

CREATE TRIGGER trg_panne_bi BEFORE INSERT ON panne
FOR EACH ROW
BEGIN
    IF EXISTS (SELECT 1 FROM panne p
               WHERE p.id_moto = NEW.id_moto
                 AND p.date_debut <= COALESCE(NEW.date_fin, '9999-12-31')
                 AND COALESCE(p.date_fin, '9999-12-31') >= NEW.date_debut) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cette panne chevauche une panne existante de la meme moto.';
    END IF;
END$$

DELIMITER ;
