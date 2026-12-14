# Conception de la base de données

Auteurs : RATSIMANARISOA Fenohasina (ETU004715) et RAJAONARISON Fanomezana Brian (ETU004877).

Schéma : [`schema_bdd.png`](schema_bdd.png) (source vectorielle : [`schema_bdd.svg`](schema_bdd.svg)).
Script : [`../sql/create_tables.sql`](../sql/create_tables.sql).

## 1. Règles de gestion

| N° | Règle |
|---|---|
| RG1 | La coopérative possède des **motos** (immatriculation unique) et emploie des **livreurs**. |
| RG2 | Une tournée part d'un **dépôt** et dessert une **zone de livraison** (Analakely, Ivandry…). |
| RG3 | La **distance en km** dépend uniquement du couple (dépôt de départ, zone de livraison). C'est la distance totale parcourue pendant la tournée (aller et retour au dépôt). |
| RG4 | Une tournée a une date et heure de **début**, une date et heure de **fin** (fin > début), un montant de **recette** (frais de livraison encaissés) et un montant de **carburant**. |
| RG5 | Un livreur peut **changer de moto d'un jour à l'autre**, mais **jamais au cours d'une tournée**. Il garde donc la même moto toute la journée. |
| RG6 | Une moto n'est conduite que par **un seul livreur par jour**. |
| RG7 | Les tournées d'une même moto (ou d'un même livreur) ne se chevauchent pas, et une tournée commence et finit le même jour. |
| RG8 | Une moto peut tomber en **panne** sur une période (date de début, date de fin). Une date de fin vide signifie que la panne est en cours. Une moto en panne ne roule pas. Deux pannes d'une même moto ne se chevauchent pas. |
| RG9 | Le **bénéfice** d'une tournée est égal à recette − carburant. |
| RG10 | Le **versement du jour** d'une moto est le total des recettes de ses tournées de la journée. |
| RG11 | Chaque moto a un **versement minimum journalier**, qui peut évoluer dans le temps. |
| RG12 | Le **salaire journalier** du livreur vaut **25 %** du versement si versement ≥ minimum, et **8 %** sinon. |
| RG13 | Les pourcentages (25 % et 8 %) sont **modifiables**, mais une modification ne s'applique qu'à partir d'une date (aujourd'hui ou plus tard). **Les salaires passés restent inchangés.** |
| RG14 | Le **taux de panne** d'une moto pour un mois est égal à jours de panne dans le mois / 25 jours de travail × 100. |

## 2. Modèle conceptuel de données (MCD)

Entités :

- **MOTO** (<u>id_moto</u>, immatriculation, marque, modèle, date_mise_service)
- **LIVREUR** (<u>id_livreur</u>, nom, prénom, téléphone, date_embauche)
- **DÉPÔT** (<u>id_depot</u>, nom, adresse)
- **ZONE_LIVRAISON** (<u>id_zone</u>, nom)
- **AFFECTATION** (<u>id_affectation</u>, date_jour) : la journée de travail d'un livreur sur une moto
- **TOURNÉE** (<u>id_tournee</u>, date_debut, date_fin, recette, carburant)
- **PANNE** (<u>id_panne</u>, date_debut, date_fin, description)
- **VERSEMENT_MINIMUM** (<u>id</u>, montant, date_application)
- **PARAMÈTRE_SALAIRE** (<u>id_parametre</u>, pourcentage_haut, pourcentage_bas, date_application)

Associations et cardinalités :

| Association | Côté 1 | Côté 2 |
|---|---|---|
| *roule sur* | AFFECTATION (1,1) | MOTO (0,n) |
| *est conduite par* | AFFECTATION (1,1) | LIVREUR (0,n) |
| *appartient à* | TOURNÉE (1,1) | AFFECTATION (1,n) |
| *part de / dessert* (porte **km**) | DÉPÔT (0,n) | ZONE_LIVRAISON (0,n) : association DISTANCE |
| *suit le trajet* | TOURNÉE (1,1) | DISTANCE (0,n) |
| *concerne* | PANNE (1,1) | MOTO (0,n) |
| *s'applique à* | VERSEMENT_MINIMUM (1,1) | MOTO (0,n) |

Contraintes d'unicité de l'affectation : (date_jour, moto) est unique (RG6), et (date_jour, livreur) est unique (RG5).

## 3. Modèle logique de données (MLD)

<u>Souligné</u> = clé primaire, `#` = clé étrangère.

- moto (<u>id_moto</u>, immatriculation, marque, modele, date_mise_service)
- livreur (<u>id_livreur</u>, nom, prenom, telephone, date_embauche)
- depot (<u>id_depot</u>, nom, adresse)
- zone_livraison (<u>id_zone</u>, nom)
- distance (<u>#id_depot, #id_zone</u>, km)
- affectation (<u>id_affectation</u>, date_jour, #id_moto, #id_livreur) ; UNIQUE (date_jour, id_moto) ; UNIQUE (date_jour, id_livreur)
- tournee (<u>id_tournee</u>, #id_affectation, #(id_depot, id_zone), date_debut, date_fin, recette, carburant) ; CHECK (date_fin > date_debut)
- panne (<u>id_panne</u>, #id_moto, date_debut, date_fin, description) ; CHECK (date_fin IS NULL OR date_fin ≥ date_debut)
- versement_minimum (<u>id_versement_minimum</u>, #id_moto, montant, date_application) ; UNIQUE (id_moto, date_application)
- parametre_salaire (<u>id_parametre</u>, pourcentage_haut, pourcentage_bas, date_application) ; UNIQUE (date_application)

Vue **v_tournee** : une ligne par tournée, avec jour, moto, livreur, dépôt, zone, km, recette, carburant et bénéfice. Elle sert de base aux requêtes.

Triggers (sécurité au niveau de la base, en plus des contrôles de l'application) :

- `trg_affectation_bi` : refuse d'affecter une moto en panne.
- `trg_tournee_bi` : la tournée doit se dérouler dans la journée de l'affectation, sans chevauchement.
- `trg_panne_bi` : refuse deux pannes qui se chevauchent pour une même moto.

## 4. Choix de conception justifiés

- **Table `affectation`.** Plutôt que de répéter moto et livreur dans chaque tournée, la tournée référence une affectation (jour, moto, livreur). Les deux contraintes UNIQUE garantissent *structurellement* qu'un livreur ne change pas de moto dans la journée, donc jamais en cours de tournée. Elles garantissent aussi qu'une moto n'a qu'un livreur par jour. La requête « liste par jour des motos et du livreur correspondant » devient alors un simple regroupement par affectation.
- **Distance portée par le couple (dépôt, zone).** Elle n'est pas saisie à chaque tournée : la clé étrangère composée `tournee (id_depot, id_zone) → distance` interdit une tournée sur un trajet dont la distance est inconnue.
- **Historisation des paramètres de salaire.** Chaque changement de pourcentage ou de minimum ajoute une ligne avec une `date_application`. Pour calculer le salaire du jour J, on prend la ligne dont la `date_application` est la plus récente parmi celles ≤ J. Les anciennes lignes ne sont jamais modifiées, et l'application refuse une date d'application passée : les salaires déjà calculés ne changent donc pas.
- **Taux de panne.** Une panne à cheval sur deux mois est découpée avec `GREATEST(début, 1er du mois)` et `LEAST(fin, dernier jour du mois)`. Le nombre de jours est plafonné à 25 (base de travail), pour qu'un taux ne dépasse jamais 100 %. Une panne en cours est comptée jusqu'à aujourd'hui.

## 5. Hypothèses retenues

1. Le km d'une tournée est la distance du couple (dépôt, zone). Une tournée = un trajet complet.
2. Une tournée commence et se termine le même jour. Le « jour » d'une tournée est la date de son début.
3. Le taux de panne compte les jours calendaires de panne du mois, plafonnés à 25.
4. Si aucun versement minimum n'est défini pour une moto à une date, le salaire est affiché « non défini » au lieu d'être calculé avec un minimum arbitraire.
5. Montants en Ariary, avec deux décimales en base.
