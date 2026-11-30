# Révizz : schéma de la base de données

Base `revizz`, MySQL 8 / MariaDB, moteur InnoDB, encodage utf8mb4.
Le script `sql/revizz.sql` crée la base, les 4 tables et un jeu de données d'exemple.

## MCD

![MCD de Révizz](MCD.png)

## MLD

Convention : clé primaire en **gras**, clé étrangère précédée de `#`.

- ETUDIANT (**id**, pseudo, email, promo, date_inscription)
- MATIERE (**id**, nom, couleur)
- CARTE (**id**, question, reponse, niveau, date_creation, #matiere_id, #auteur_id)
- REVISION (**id**, #etudiant_id, #carte_id, date_revision, reussie)

```
etudiant ──< carte >── matiere          une carte : 1 matière, 1 auteur
   │           │
   └──< revision >┘                     une révision : 1 étudiant, 1 carte
```

## Tables

### etudiant

| Colonne | Type | Contraintes |
|---|---|---|
| id | INT | clé primaire, AUTO_INCREMENT |
| pseudo | VARCHAR(30) | NOT NULL, UNIQUE |
| email | VARCHAR(120) | NOT NULL, UNIQUE |
| promo | VARCHAR(30) | NOT NULL |
| date_inscription | DATETIME | NOT NULL, par défaut la date du jour |

### matiere

| Colonne | Type | Contraintes |
|---|---|---|
| id | INT | clé primaire, AUTO_INCREMENT |
| nom | VARCHAR(50) | NOT NULL, UNIQUE |
| couleur | CHAR(7) | NOT NULL, code hexadécimal, ex. `#2F4BFF` |

### carte

| Colonne | Type | Contraintes |
|---|---|---|
| id | INT | clé primaire, AUTO_INCREMENT |
| question | VARCHAR(255) | NOT NULL |
| reponse | TEXT | NOT NULL |
| niveau | TINYINT | NOT NULL, 1 facile, 2 moyen, 3 difficile |
| date_creation | DATETIME | NOT NULL, par défaut la date du jour |
| matiere_id | INT | NOT NULL, clé étrangère → `matiere.id` (ON DELETE CASCADE) |
| auteur_id | INT | NOT NULL, clé étrangère → `etudiant.id` (ON DELETE RESTRICT) |

### revision

Table d'association entre `etudiant` et `carte`. Elle a son propre `id` : un étudiant peut réviser plusieurs fois la même carte.

| Colonne | Type | Contraintes |
|---|---|---|
| id | INT | clé primaire, AUTO_INCREMENT |
| etudiant_id | INT | NOT NULL, clé étrangère → `etudiant.id` (ON DELETE CASCADE) |
| carte_id | INT | NOT NULL, clé étrangère → `carte.id` (ON DELETE CASCADE) |
| date_revision | DATETIME | NOT NULL, par défaut la date du jour |
| reussie | BOOLEAN | NOT NULL, 1 = « Je savais », 0 = « À revoir » |

## Vocabulaire de l'application

- Une carte est **maîtrisée** par un étudiant s'il l'a réussie **au moins une fois**.
- **Points** au classement = nombre de révisions réussies.
- **Tentatives** = nombre total de révisions, réussies ou non.

## Données d'exemple

4 étudiants (`lea_dev`, `yanis.php`, `ines_sql`, `tom42`), 4 matières (SQL, PHP, JavaScript, Merise), 13 cartes, 25 révisions. Les données sont fictives.
