# TP Révizz : des flashcards en PHP / PDO

Révizz est une application de révision pour votre promo. Chaque étudiant crée des cartes question-réponse par matière, révise celles des autres, et gagne 1 point par bonne réponse au classement.

**Ce qui vous est fourni :**

- la base de données : `sql/revizz.sql` et son schéma dans `docs/schema-bdd.md` ;
- tout le HTML/CSS, les gabarits et les pages ;
- les fonctions utilitaires (`src/fonctions.php`) : `e()`, `rediriger()`, `flash()`, `pourcentage()`, la session et la protection CSRF.

**Ce que vous écrivez :**

- la connexion PDO (`src/db.php`) ;
- les requêtes SQL, en fonctions PHP (`src/requetes.php`) ;
- le traitement du formulaire de création de carte (`public/nouvelle-carte.php`).

Lisez `docs/schema-bdd.md` avant de commencer.

---

## 0. Installation

1. Importer `sql/revizz.sql` dans phpMyAdmin (onglet Importer), ou :
   `mysql -u root -p < sql/revizz.sql`
2. Adapter `config.php` à votre environnement (port 8889 sous MAMP).
3. Depuis le dossier du projet : `php -S localhost:8000 -t public`
4. Ouvrir http://localhost:8000/connexion.php

À ce stade, la page affiche « Exercice 1 : écrivez la connexion PDO ». C'est normal.

Pour revenir aux données de départ à tout moment : réimporter `sql/revizz.sql`.

---

## Exercice 1 : la connexion PDO

Fichier : `src/db.php`

Écrire la fonction `db()` en suivant les consignes du fichier.

**C'est réussi quand :** la page de connexion affiche la liste des 4 pseudos.

---

## Exercice 2 : se connecter

Fichier : `src/requetes.php`, fonction `trouver_etudiant()`

`lister_etudiants()` est fournie comme modèle : lisez-la d'abord.

**C'est réussi quand :** en choisissant `lea_dev`, vous arrivez sur le tableau de bord, avec son pseudo en haut à droite.

---

## Exercice 3 : le tableau de bord

Fichier : `src/requetes.php`, fonctions `score_etudiant()`, `cartes_maitrisees()`, `progression_par_matiere()`, `cartes_creees_par()`

Testez chaque requête dans phpMyAdmin avec une vraie valeur (par exemple `etudiant_id = 1`) avant de l'écrire en PHP.

**C'est réussi quand**, connecté en `lea_dev` sur une base fraîchement importée :

| Information | Valeur attendue |
|---|---|
| Cartes maîtrisées | 6 / 13 |
| Révisions, réussies, taux | 9, 6, 67 % |
| Progression | JavaScript 1/2, Merise 1/4, PHP 1/3, SQL 3/4 |
| Cartes créées | 3 cartes (SQL, PHP, Merise) |

Vérifiez aussi avec `tom42` : il n'a révisé que 2 cartes, mais **les 4 matières** doivent quand même s'afficher.

---

## Exercice 4 : réviser

Fichier : `src/requetes.php`, fonctions `lister_matieres()`, `trouver_matiere()`, `prochaine_carte()`, `dernier_echec()`, `carte_existe()`, `enregistrer_revision()`

Le traitement du clic (`public/reviser.php`) est déjà écrit : lisez-le pour voir comment vos fonctions sont appelées.

**C'est réussi quand**, connecté en `lea_dev` :

- en SQL, la seule carte proposée est « Que compte COUNT(\*) par rapport à COUNT(colonne) ? » ;
- l'encadré de droite indique qu'elle a été ratée le 21/11/2026 ;
- un clic sur « À revoir » ajoute une ligne dans `revision` (vérifiez dans phpMyAdmin) et la carte revient ;
- un clic sur « Je savais » affiche « Tout est maîtrisé en SQL ! », et le tableau de bord passe à 7 / 13.

---

## Exercice 5 : créer une carte

Fichiers : `src/requetes.php` (fonction `creer_carte()`) et `public/nouvelle-carte.php` (le bloc `TODO`)

**C'est réussi quand :**

- un formulaire vide affiche les messages d'erreur sous les champs, sans rien enregistrer ;
- une question de plus de 255 caractères est refusée ;
- une carte valide apparaît dans « Les cartes que j'ai créées » avec le message « Ta carte a été ajoutée » ;
- une question contenant `<b>test</b>` s'affiche telle quelle, en texte, et non en gras. Pourquoi ?

---

## Exercice 6 : le classement

Fichier : `src/requetes.php`, fonction `classement()`

**C'est réussi quand**, sur une base fraîchement importée :

| Rang | Pseudo | Points | Tentatives | Réussite |
|---|---|---|---|---|
| 1 | ines_sql | 6 | 8 | 75 % |
| 2 | lea_dev | 6 | 9 | 67 % |
| 3 | yanis.php | 4 | 6 | 67 % |
| 4 | tom42 | 2 | 2 | 100 % |

Ajoutez un étudiant sans aucune révision dans phpMyAdmin : il doit apparaître avec 0 point.

---

## Questions de compréhension

À rédiger dans un fichier `REPONSES.md` :

1. Pourquoi ne faut-il jamais écrire `"WHERE id = $id"` dans une requête ? Que permet `prepare()` ?
2. Dans `progression_par_matiere()`, que se passe-t-il si la condition sur l'étudiant est mise dans le `WHERE` au lieu du `ON` ?
3. Pourquoi `revision` a-t-elle son propre `id`, au lieu d'une clé primaire `(etudiant_id, carte_id)` ?
4. Après un « Je savais », la page redirige au lieu d'afficher directement la carte suivante. Que se passerait-il sans cette redirection si l'étudiant appuie sur F5 ?
5. À quoi sert le champ caché `csrf_token` dans chaque formulaire ?

---

## Bonus

- **Mot de passe** : ajouter une colonne `mot_de_passe VARCHAR(255)`, une page d'inscription, et utiliser `password_hash()` / `password_verify()`.
- **Modifier / supprimer ses cartes** : un `UPDATE` et un `DELETE` réservés à l'auteur (`WHERE id = :id AND auteur_id = :etudiant`).
- **Filtrer le classement par promo** avec un paramètre GET.
- **Série de jours** : afficher sur le tableau de bord le nombre de jours consécutifs avec au moins une révision.

## Barème indicatif

| Partie | Points |
|---|---|
| Ex. 1 : connexion PDO | 2 |
| Ex. 2 : connexion étudiant | 1 |
| Ex. 3 : tableau de bord | 5 |
| Ex. 4 : réviser | 4 |
| Ex. 5 : créer une carte | 3 |
| Ex. 6 : classement | 2 |
| Questions | 3 |
| **Total** | **20** |
