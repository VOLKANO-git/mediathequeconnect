DROP DATABASE IF EXISTS bibliotech;
CREATE DATABASE bibliotech;
USE bibliotech;

CREATE TABLE adherent (
  id               INT          NOT NULL AUTO_INCREMENT,
  nom              VARCHAR(100) NOT NULL,
  prenom           VARCHAR(100) NOT NULL,
  email            VARCHAR(255) NOT NULL,
  telephone        VARCHAR(20),
  date_inscription DATE         NOT NULL DEFAULT (CURRENT_DATE),
  statut           ENUM('actif','suspendu') NOT NULL DEFAULT 'actif',
  PRIMARY KEY (id),
  CONSTRAINT uq_adherent_email UNIQUE (email)
);

CREATE TABLE categorie (
  id          INT          NOT NULL AUTO_INCREMENT,
  libelle     VARCHAR(100) NOT NULL,
  description TEXT,
  PRIMARY KEY (id),
  CONSTRAINT uq_categorie_libelle UNIQUE (libelle)
);

CREATE TABLE ouvrage (
  id                INT          NOT NULL AUTO_INCREMENT,
  titre             VARCHAR(255) NOT NULL,
  auteur            VARCHAR(150) NOT NULL,
  isbn              VARCHAR(20)  NOT NULL,
  annee_publication SMALLINT,
  nb_exemplaires    INT          NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  CONSTRAINT uq_ouvrage_isbn UNIQUE (isbn),
  CONSTRAINT ck_ouvrage_exemplaires CHECK (nb_exemplaires >= 0)
);

CREATE TABLE ouvrage_categorie (
  ouvrage_id   INT NOT NULL,
  categorie_id INT NOT NULL,
  PRIMARY KEY (ouvrage_id, categorie_id),
  CONSTRAINT fk_oc_ouvrage
    FOREIGN KEY (ouvrage_id) REFERENCES ouvrage(id) ON DELETE CASCADE,
  CONSTRAINT fk_oc_categorie
    FOREIGN KEY (categorie_id) REFERENCES categorie(id) ON DELETE CASCADE
);

CREATE TABLE pret (
  id                 INT  NOT NULL AUTO_INCREMENT,
  adherent_id        INT  NOT NULL,
  ouvrage_id         INT  NOT NULL,
  date_sortie        DATE NOT NULL,
  date_retour_prevue DATE NOT NULL,
  date_retour_reelle DATE,
  PRIMARY KEY (id),
  CONSTRAINT fk_pret_adherent
    FOREIGN KEY (adherent_id) REFERENCES adherent(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pret_ouvrage
    FOREIGN KEY (ouvrage_id) REFERENCES ouvrage(id) ON DELETE RESTRICT,
  CONSTRAINT ck_pret_retour_prevue CHECK (date_retour_prevue >= date_sortie),
  CONSTRAINT ck_pret_retour_reelle CHECK (date_retour_reelle >= date_sortie)
);

CREATE TABLE bibliothecaire (
  id           INT          NOT NULL AUTO_INCREMENT,
  nom          VARCHAR(100) NOT NULL,
  email        VARCHAR(255) NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  CONSTRAINT uq_bibliothecaire_email UNIQUE (email)
);