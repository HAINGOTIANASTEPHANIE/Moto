# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL ou PostgreSQL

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
| Étudiant 1 : nom, prénom | HAINGOTIANA Stéphanie|
| Étudiant 1 : numéro étudiant | ETU004626|
| Étudiant 1 : user Git |HAINGOTIANASTEPHANIE|
| Étudiant 2 : nom, prénom | RAHANITRINIARIVO Valiha Andréa|
| Étudiant 2 : numéro étudiant |ETU004761|
| Étudiant 2 : user Git |andrearahanitriniarivo |
| SGBD choisi (MySQL ou PostgreSQL) | SQLite (imposé par le sujet technique) |
| Lien du dépôt Git | https://github.com/HAINGOTIANASTEPHANIE/Moto |
| Date de dernière mise à jour | 14/12/2026 |

## Avancement global

| Partie | Progression (cases cochées / total) |
|---|---|
| 0. Préparation | 5 / 6 |
| 1. Conception de la base | 6 / 8 |
| 2. Jeu de données de test | 3 / 6 |
| 3. Saisie des tournées | 5 / 5 |
| 4. Requêtes : bénéfices et rentabilité | 7 / 7 |
| 5. Pannes et disponibilité | 0 / 5 |
| 6. Salaire des livreurs | 1 / 7 |
| 7. Application web (Flight MVC) | 5 / 7 |
| 8. Finalisation | 1 / 5 |

---

## 0. Préparation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Dépôt Git créé et partagé avec l'enseignant | | À faire | |
| [x] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée | Valiha Andréa | Fait | Formulaire et page de résultats accessibles |
| [x] | Structure MVC en place (`controllers`, `models`, `views`, `config`) | Valiha Andréa | Fait | Modèle, vues, configuration et routes en place |
| [x] | Connexion à la base configurée et testée | Stéphanie | Fait | PDO SQLite enregistré dans `services.php` |
| [x] | Répartition des tâches entre les deux membres du binôme | Stéphanie et Valiha Andréa | Fait | Répartition équilibrée par blocs fonctionnels |
| [x] | Lecture complète du sujet et liste des questions au besoin | Stéphanie | Fait | Sujet PDF analysé pour concevoir les tables |

## 1. Conception de la base de données

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) | Stéphanie | Fait | Chevauchements moto/livreur contrôlés dans le modèle |
| [ ] | Modèle conceptuel de données (MCD) dessiné | | À faire | |
| [ ] | Modèle logique de données (MLD) rédigé | | À faire | |
| [x] | Tables de référence : motos, livreurs, dépôts, zones de livraison | Valiha Andréa | Fait | Créées dans `database/init.php` |
| [x] | Distance en km définie par couple (dépôt de départ, zone de livraison) | Valiha Andréa | Fait | Table `itineraire` avec unicité dépôt-zone |
| [x] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone | Stéphanie | Fait | La tournée référence un itinéraire dépôt-zone |
| [x] | Table des pannes de moto (date de début, date de fin) | Stéphanie | Fait | Table `panne` créée |
| [x] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés) | Stéphanie | Fait | Minimum dans `moto`, taux datés dans `bareme_salaire` |

Livrables de cette partie : schéma (image ou PDF) et script `create_tables.sql` dans le dépôt.

## 2. Jeu de données de test

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Script `insert_data.sql` créé | | À faire | |
| [x] | Au moins 4 motos et 4 livreurs | Valiha Andréa | Fait | 4 motos et 4 livreurs |
| [x] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances | Valiha Andréa | Fait | 2 dépôts, 4 zones et 6 itinéraires |
| [ ] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour | | À faire | |
| [x] | Cas particuliers présents : un livreur sur deux motos à deux jours différents | Stéphanie | Fait | Hery utilise les motos 1234 TAA et 3456 TAD à des dates différentes |
| [ ] | Pannes insérées, dont une qui chevauche deux mois | | À faire | |

## 3. Saisie des tournées

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Formulaire de saisie : date et heure de début | Stéphanie | Fait | `app/views/form.php` |
| [x] | Formulaire de saisie : date et heure de fin | Valiha Andréa | Fait | `app/views/form.php` |
| [x] | Formulaire de saisie : montant de la recette (frais de livraison encaissés) | Valiha Andréa | Fait | Montant entier positif contrôlé |
| [x] | Formulaire de saisie : montant du carburant | Valiha Andréa | Fait | Montant entier positif contrôlé |
| [x] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début | Stéphanie | Fait | Validation et détection des chevauchements dans `UserModel` |

## 4. Requêtes : bénéfices et rentabilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | 1. Liste par jour des motos et du livreur correspondant | Stéphanie | Fait | `getActivitesJournalieres()` |
| [x] | 1.a Colonne « kilomètres effectués » | Valiha Andréa | Fait | Somme des distances des itinéraires |
| [x] | 1.b Colonne « montant recette » | Valiha Andréa | Fait | Affichée dans `liste.php` |
| [x] | 1.c Colonne « montant carburant » | Valiha Andréa | Fait | Affichée dans `liste.php` |
| [x] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant | Stéphanie | Fait | `getBeneficesParMoto()` |
| [x] | 3. Total du montant bénéfice par jour | Stéphanie | Fait | `getBeneficesParJour()` |
| [x] | 4. Tournées les plus rentables par jour | Valiha Andréa | Fait | Classement quotidien avec `RANK()` |

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Saisie d'une période de panne pour une moto | | À faire | |
| [ ] | 1. Motos disponibles à une date donnée (non en panne à cette date) | | À faire | |
| [ ] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois) | | À faire | |
| [ ] | Cas testé : panne à cheval sur deux mois | | À faire | |
| [ ] | Résultats vérifiés à la main sur un exemple | | À faire | |

## 6. Salaire des livreurs

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Saisie du versement minimum par moto | | En cours | Valeurs initiales présentes, formulaire de modification absent |
| [ ] | Versement du jour = total des recettes de la moto pour la journée | | À faire | |
| [ ] | Règle : 25 % du versement si versement ≥ minimum | | À faire | |
| [ ] | Règle : 8 % du versement si versement < minimum | | À faire | |
| [ ] | Pourcentages (25 % et 8 %) modifiables depuis l'application | | À faire | Deux barèmes sont initialisés, mais aucune page de modification |
| [ ] | Affichage du salaire journalier de chaque livreur | | À faire | |
| [x] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés | Stéphanie | Fait | Chaque tournée référence le barème applicable à sa date |

Indice de conception : conserver l'historique des paramètres avec une date d'application, ou enregistrer le pourcentage utilisé au moment du calcul.

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Routes définies et documentées | Valiha Andréa | Fait | Routes formulaire, insertion et résultats dans `public/index.php` |
| [x] | Page liste journalière motos / livreurs (requête 1) | Valiha Andréa | Fait | Section 1 de `liste.php` |
| [x] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3) | Stéphanie | Fait | Sections 2 et 3 de `liste.php` |
| [x] | Page des tournées les plus rentables par jour (requête 4) | Stéphanie | Fait | Section 4 de `liste.php` |
| [ ] | Pages pannes : saisie, motos disponibles, taux de pannes | | À faire | |
| [ ] | Page salaire journalier et page de paramétrage des pourcentages | | À faire | |
| [x] | Navigation entre les pages (menu) | Valiha Andréa | Fait | Liens entre formulaire et résultats |

## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Application testée de bout en bout avec le jeu de données | Stéphanie et Valiha Andréa | Fait | Formulaire, insertion, redirection et résultats testés en HTTP |
| [ ] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` | | À faire | |
| [ ] | `README.md` : installation, identifiants de test, répartition du travail | | À faire | |
| [ ] | Dernier commit poussé avant l'heure limite | | À faire | |
| [ ] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes | | À faire | |

---

## Journal de bord 

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| 14/12/2026 | Base SQLite, données de test, formulaire des tournées et requêtes 1 à 4 ; tâches réparties entre Stéphanie et Valiha Andréa | Pages pannes et salaires encore absentes | Développer les requêtes et pages des parties 5 et 6 |
| | | | |
| | | | |


