# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL ou PostgreSQL

Dépôt GitHub : https://github.com/fenohasinaratsimanarisoa-creator/prepa-20261214

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git du groupe, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification du groupe

| Champ | Valeur |
|---|---|
| Étudiant 1 : nom, prénom | RATSIMANARISOA Fenohasina |
| Étudiant 1 : numéro étudiant | ETU004715 |
| Étudiant 1 : user Git | fenohasinaratsimanarisoa-creator |
| Étudiant 2 : nom, prénom | RAJAONARISON Fanomezana Brian |
| Étudiant 2 : numéro étudiant | ETU004877 |
| Étudiant 2 : user Git | fanomezanabrian-collab |
| SGBD choisi (MySQL ou PostgreSQL) | MySQL (MariaDB 10.4 de XAMPP) |
| Lien du dépôt Git | [https://github.com/fenohasinaratsimanarisoa-creator/prepa-20261214](https://github.com/fenohasinaratsimanarisoa-creator/prepa-20261214) |
| Date de dernière mise à jour | 14/12/2026 |

## Avancement global

| Partie | Progression (cases cochées / total) |
|---|---|
| 0. Préparation | 6 / 6 |
| 1. Conception de la base | 8 / 8 |
| 2. Jeu de données de test | 6 / 6 |
| 3. Saisie des tournées | 5 / 5 |
| 4. Requêtes : bénéfices et rentabilité | 7 / 7 |
| 5. Pannes et disponibilité | 5 / 5 |
| 6. Salaire des livreurs | 7 / 7 |
| 7. Application web (Flight MVC) | 0 / 7 |
| 8. Finalisation | 0 / 5 |

---

## 0. Préparation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Dépôt Git créé et partagé avec l'enseignant | Fenohasina | Fait | Dépôt public : https://github.com/fenohasinaratsimanarisoa-creator/prepa-20261214 |
| [x] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée | Fenohasina | Fait | Flight v3.19.5 ; lancer avec `php -S localhost:8000 -t public public/index.php` |
| [x] | Structure MVC en place (`controllers`, `models`, `views`, `config`) | Fenohasina | Fait |  |
| [x] | Connexion à la base configurée et testée | Fenohasina | Fait | `app/config/config.php` (root sans mot de passe par défaut) |
| [x] | Répartition des tâches entre les deux membres du binôme | Fenohasina, Brian | Fait | Par partie : voir la section « Répartition du travail » du README |
| [x] | Lecture complète du sujet et liste des questions au besoin | Fenohasina, Brian | Fait | Hypothèses listées dans `docs/conception.md` §5 |

## 1. Conception de la base de données

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) | Fenohasina | Fait | `docs/conception.md` §1 (RG1 à RG14) |
| [x] | Modèle conceptuel de données (MCD) dessiné | Fenohasina | Fait | `docs/conception.md` §2 |
| [x] | Modèle logique de données (MLD) rédigé | Fenohasina | Fait | `docs/conception.md` §3 et `docs/schema_bdd.png` |
| [x] | Tables de référence : motos, livreurs, dépôts, zones de livraison | Fenohasina | Fait |  |
| [x] | Distance en km définie par couple (dépôt de départ, zone de livraison) | Fenohasina | Fait |  |
| [x] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone | Fenohasina | Fait | Moto et livreur via la table `affectation` (UNIQUE jour+moto, jour+livreur) |
| [x] | Table des pannes de moto (date de début, date de fin) | Fenohasina | Fait |  |
| [x] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés) | Fenohasina | Fait | `versement_minimum` et `parametre_salaire` avec `date_application` |

Livrables de cette partie : schéma (image ou PDF) et script `create_tables.sql` dans le dépôt.

## 2. Jeu de données de test

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Script `insert_data.sql` créé | Fenohasina | Fait |  |
| [x] | Au moins 4 motos et 4 livreurs | Fenohasina | Fait | 5 motos (dont 1 de réserve), 4 livreurs |
| [x] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances | Fenohasina | Fait | 2 dépôts, 6 zones, 12 distances |
| [x] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour | Fenohasina | Fait | Oct.–nov. 2026, 628 tournées, 2 à 4 par moto et par jour |
| [x] | Cas particuliers présents : un livreur sur deux motos à deux jours différents | Fenohasina | Fait | Échange Jean/Faly chaque samedi ; Hery sur la moto de réserve |
| [x] | Pannes insérées, dont une qui chevauche deux mois | Fenohasina | Fait | 2345 TBB du 28/10 au 04/11/2026 |

## 3. Saisie des tournées

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Formulaire de saisie : date et heure de début | Brian | Fait |  |
| [x] | Formulaire de saisie : date et heure de fin | Brian | Fait |  |
| [x] | Formulaire de saisie : montant de la recette (frais de livraison encaissés) | Brian | Fait |  |
| [x] | Formulaire de saisie : montant du carburant | Brian | Fait |  |
| [x] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début | Brian | Fait | Contrôles dans le modèle + contraintes et triggers SQL |

## 4. Requêtes : bénéfices et rentabilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | 1. Liste par jour des motos et du livreur correspondant | Brian | Fait |  |
| [x] | 1.a Colonne « kilomètres effectués » | Brian | Fait |  |
| [x] | 1.b Colonne « montant recette » | Brian | Fait |  |
| [x] | 1.c Colonne « montant carburant » | Brian | Fait |  |
| [x] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant | Brian | Fait |  |
| [x] | 3. Total du montant bénéfice par jour | Brian | Fait |  |
| [x] | 4. Tournées les plus rentables par jour | Brian | Fait | Ex aequo inclus |

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie d'une période de panne pour une moto | Brian | Fait |  |
| [x] | 1. Motos disponibles à une date donnée (non en panne à cette date) | Brian | Fait |  |
| [x] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois) | Brian | Fait | Jours plafonnés à 25 |
| [x] | Cas testé : panne à cheval sur deux mois | Brian | Fait | 16 % en octobre et 16 % en novembre |
| [x] | Résultats vérifiés à la main sur un exemple | Brian | Fait | README : journée du 02/11/2026 |

## 6. Salaire des livreurs

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie du versement minimum par moto | Fenohasina | Fait |  |
| [x] | Versement du jour = total des recettes de la moto pour la journée | Fenohasina | Fait |  |
| [x] | Règle : 25 % du versement si versement ≥ minimum | Fenohasina | Fait |  |
| [x] | Règle : 8 % du versement si versement < minimum | Fenohasina | Fait |  |
| [x] | Pourcentages (25 % et 8 %) modifiables depuis l'application | Fenohasina | Fait | `/salaires/parametres` |
| [x] | Affichage du salaire journalier de chaque livreur | Fenohasina | Fait |  |
| [x] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés | Fenohasina | Fait | Testé : salaires de novembre identiques après passage à 30 %/10 % |

Indice de conception : conserver l'historique des paramètres avec une date d'application, ou enregistrer le pourcentage utilisé au moment du calcul.

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Routes définies et documentées | Brian | En cours | Routes des parties 3 à 6 en place ; reste l'accueil et le référentiel |
| [ ] | Page liste journalière motos / livreurs (requête 1) | Brian | En cours | Page créée en partie 4 |
| [ ] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3) | Brian | En cours | Pages créées en partie 4 |
| [ ] | Page des tournées les plus rentables par jour (requête 4) | Brian | En cours | Page créée en partie 4 |
| [ ] | Pages pannes : saisie, motos disponibles, taux de pannes | Brian | En cours | Pages créées en partie 5 |
| [ ] | Page salaire journalier et page de paramétrage des pourcentages | Brian | En cours | Pages créées en partie 6 |
| [ ] | Navigation entre les pages (menu) | Brian | En cours | Menu partiel ; reste l'accueil et le référentiel |

## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Application testée de bout en bout avec le jeu de données | Brian | À faire | |
| [ ] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` | Brian | À faire | |
| [ ] | `README.md` : installation, identifiants de test, répartition du travail | Brian | À faire | |
| [ ] | Dernier commit poussé avant l'heure limite | Fenohasina | À faire | |
| [ ] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes | Fenohasina, Brian | À faire | |

---

## Journal de bord 

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| 14/12/2026 | Parties 0 à 6 : projet Flight, base de données, jeu de test, saisie des tournées, rentabilité, pannes, salaires ; dépôt GitHub public créé | Flight v3 exige PHP ≥ 7.4 alors que XAMPP est en 7.3 : application lancée avec `php -S` | Partie 7 (accueil, référentiel, menu complet) puis partie 8 (README, tests finaux) |
| | | | |
| | | | |


