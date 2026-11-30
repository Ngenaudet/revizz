-- =====================================================================
--  Révizz : des flashcards pour réviser à plusieurs
--  MPD pour MySQL 8 (InnoDB, utf8mb4)
--  4 tables : etudiant, matiere, carte, revision
-- =====================================================================

DROP DATABASE IF EXISTS revizz;
CREATE DATABASE revizz CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE revizz;

-- ---------------------------------------------------------------------
-- 1. Les tables « entités » d'abord, puis celles qui les référencent
-- ---------------------------------------------------------------------

CREATE TABLE etudiant (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  pseudo        VARCHAR(30)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  promo         VARCHAR(30)  NOT NULL,
  date_inscription DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE matiere (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  nom      VARCHAR(50) NOT NULL UNIQUE,
  couleur  CHAR(7)     NOT NULL DEFAULT '#2F4BFF'   -- code couleur hexadécimal
) ENGINE=InnoDB;

-- CARTE : 1,1 vers MATIERE (APPARTENIR) et 1,1 vers ETUDIANT (CRÉER)
--         => deux clés étrangères dans carte (règle 1)
CREATE TABLE carte (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  question       VARCHAR(255) NOT NULL,
  reponse        TEXT         NOT NULL,
  niveau         TINYINT      NOT NULL DEFAULT 1,    -- 1 facile, 2 moyen, 3 difficile
  date_creation  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  matiere_id     INT NOT NULL,
  auteur_id      INT NOT NULL,
  CONSTRAINT chk_carte_niveau CHECK (niveau BETWEEN 1 AND 3),
  CONSTRAINT fk_carte_matiere FOREIGN KEY (matiere_id)
    REFERENCES matiere(id) ON DELETE CASCADE,
  CONSTRAINT fk_carte_auteur  FOREIGN KEY (auteur_id)
    REFERENCES etudiant(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- REVISION : table d'association issue de RÉVISER (0,N — 0,N, règle 2).
-- Elle a son propre id : un étudiant révise la même carte plusieurs fois.
CREATE TABLE revision (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  etudiant_id    INT NOT NULL,
  carte_id       INT NOT NULL,
  date_revision  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  reussie        BOOLEAN  NOT NULL,                  -- 1 = « je savais », 0 = « à revoir »
  CONSTRAINT fk_revision_etudiant FOREIGN KEY (etudiant_id)
    REFERENCES etudiant(id) ON DELETE CASCADE,
  CONSTRAINT fk_revision_carte    FOREIGN KEY (carte_id)
    REFERENCES carte(id) ON DELETE CASCADE,
  INDEX idx_revision_etudiant_date (etudiant_id, date_revision)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. Jeu de données d'exemple (fictif)
-- ---------------------------------------------------------------------

INSERT INTO etudiant (id, pseudo, email, promo) VALUES
  (1, 'lea_dev', 'lea.martin@exemple.fr', 'M1 Web'),
  (2, 'yanis.php', 'yanis.benali@exemple.fr', 'M1 Web'),
  (3, 'ines_sql', 'ines.durand@exemple.fr', 'M2 Web'),
  (4, 'tom42', 'tom.leroy@exemple.fr', 'M2 Web');

INSERT INTO matiere (id, nom, couleur) VALUES
  (1, 'SQL', '#2F4BFF'),
  (2, 'PHP', '#7A5CFA'),
  (3, 'JavaScript', '#E0A100'),
  (4, 'Merise', '#13A07F');

INSERT INTO carte (id, question, reponse, niveau, matiere_id, auteur_id) VALUES
  (1, 'Quelle clause filtre les groupes après un GROUP BY ?',
      'HAVING', 2, 1, 3),
  (2, 'Quelle jointure garde les lignes de gauche sans correspondance ?',
      'LEFT JOIN', 2, 1, 3),
  (3, 'Comment tester qu’une colonne ne contient rien ?',
      'colonne IS NULL (jamais = NULL)', 1, 1, 1),
  (4, 'Que compte COUNT(*) par rapport à COUNT(colonne) ?',
      'COUNT(*) compte toutes les lignes, COUNT(colonne) ignore les NULL', 3, 1, 2),
  (5, 'Quelle méthode PDO prépare une requête ?',
      '$pdo->prepare($sql)', 1, 2, 1),
  (6, 'Quelle fonction protège un texte affiché dans du HTML ?',
      'htmlspecialchars()', 2, 2, 2),
  (7, 'Différence entre include et require ?',
      'require arrête le script si le fichier manque, include affiche seulement un avertissement', 2, 2, 2),
  (8, 'Différence entre let et const ?',
      'const interdit la réaffectation de la variable, let l’autorise', 1, 3, 4),
  (9, 'Que renvoie fetch() ?',
      'Une promesse (Promise) qui se résout en objet Response', 2, 3, 4),
  (10, 'Que devient une association 0,N — 0,N au MLD ?',
      'Une table d’association, avec une clé étrangère vers chaque entité', 2, 4, 3),
  (11, 'Où va la clé étrangère pour une association 0,N — 1,1 ?',
      'Dans la table du côté 1,1', 2, 4, 3),
  (12, 'Que signifie la cardinalité 1,1 ?',
      'Exactement une fois : participation obligatoire et unique', 1, 4, 1),
  (13, 'Que veut dire MPD ?',
      'Modèle Physique de Données : le script SQL pour un SGBD précis', 1, 4, 4);

INSERT INTO revision (etudiant_id, carte_id, date_revision, reussie) VALUES
  (1, 1, '2026-11-18 18:05:00', 0),
  (1, 3, '2026-11-18 18:07:00', 1),
  (1, 1, '2026-11-20 18:10:00', 1),
  (1, 2, '2026-11-21 19:00:00', 1),
  (1, 4, '2026-11-21 19:02:00', 0),
  (1, 5, '2026-11-22 20:15:00', 1),
  (1, 10, '2026-11-23 17:40:00', 0),
  (1, 10, '2026-11-24 17:45:00', 1),
  (1, 8, '2026-11-24 17:50:00', 1),
  (2, 5, '2026-11-19 12:30:00', 1),
  (2, 6, '2026-11-19 12:32:00', 1),
  (2, 7, '2026-11-19 12:35:00', 0),
  (2, 1, '2026-11-22 21:00:00', 0),
  (2, 3, '2026-11-22 21:02:00', 1),
  (2, 11, '2026-11-25 08:15:00', 1),
  (3, 1, '2026-11-17 10:00:00', 1),
  (3, 2, '2026-11-17 10:01:00', 1),
  (3, 4, '2026-11-17 10:03:00', 1),
  (3, 9, '2026-11-20 14:20:00', 0),
  (3, 10, '2026-11-21 16:00:00', 1),
  (3, 11, '2026-11-21 16:02:00', 1),
  (3, 12, '2026-11-21 16:03:00', 1),
  (3, 6, '2026-11-24 09:10:00', 0),
  (4, 8, '2026-11-23 22:40:00', 1),
  (4, 9, '2026-11-23 22:42:00', 1);
