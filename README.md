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
