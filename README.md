# Révizz : projet à compléter

L'énoncé est dans **`ENONCE.md`**, le schéma de la base dans **`docs/schema-bdd.md`**.

```
revizz-tp/
├── ENONCE.md               les exercices, à lire en premier
├── config.php              paramètres de connexion (à adapter)
├── docs/                   schéma de la base (MCD, MLD, tables)
├── sql/revizz.sql          création de la base et données d'exemple
├── src/
│   ├── db.php              ← exercice 1
│   ├── requetes.php        ← exercices 2 à 6
│   ├── fonctions.php       fourni : e(), rediriger(), flash(), CSRF…
│   └── bootstrap.php       fourni
├── templates/              fourni : en-tête et pied de page
└── public/                 les pages (seul dossier visible du navigateur)
    └── nouvelle-carte.php  ← exercice 5 (bloc TODO)
```

Démarrage rapide : importer `sql/revizz.sql`, adapter `config.php`, puis
`php -S localhost:8000 -t public` et ouvrir http://localhost:8000/connexion.php

Prérequis : PHP 8.1 ou plus avec l'extension `pdo_mysql`, MySQL 8 ou MariaDB 10.5+.


# Révizz : temps indicatif

Durée totale estimée : **3 h 30 à 4 h 30** pour les exercices 1 à 6 et les questions.
Ces temps sont des repères : prenez le temps de tester chaque requête dans phpMyAdmin avant de l'écrire en PHP.

| Étape | Temps indicatif | Points d'attention |
|---|---|---|
| 0. Installation et lecture du schéma | 20 – 30 min | Configuration de `config.php` (port, utilisateur, mot de passe) |
| Ex. 1 : connexion PDO | 15 – 20 min | DSN, options PDO, variable `static` |
| Ex. 2 : trouver un étudiant | 10 min | S'inspirer de `lister_etudiants()` |
| Ex. 3 : tableau de bord | 1 h – 1 h 15 | `progression_par_matiere()` : LEFT JOIN, condition dans le ON, `COUNT(DISTINCT CASE…)` |
| Ex. 4 : réviser | 45 min – 1 h | 6 fonctions, dont la sous-requête `NOT IN` |
| Ex. 5 : créer une carte | 30 – 45 min | Validation de chaque champ du formulaire |
| Ex. 6 : classement | 15 – 20 min | Même principe que l'exercice 3 |
| Questions de compréhension | 20 – 30 min | Réponses dans `REPONSES.md` |
| **Total** | **3 h 30 – 4 h 30** | |



