USE bibliotech;

SELECT nom, prenom, email
FROM adherent
WHERE statut = 'actif'
ORDER BY nom;

SELECT titre, auteur, annee_publication
FROM ouvrage
WHERE annee_publication > 2000
ORDER BY annee_publication;

SELECT ouvrage.titre, COUNT(pret.id) AS nb_prets
FROM ouvrage
INNER JOIN pret ON pret.ouvrage_id = ouvrage.id
GROUP BY ouvrage.titre
ORDER BY nb_prets DESC, ouvrage.titre
LIMIT 5;

SELECT adherent.nom, adherent.prenom, ouvrage.titre, pret.date_retour_prevue
FROM pret
INNER JOIN adherent ON pret.adherent_id = adherent.id
INNER JOIN ouvrage ON pret.ouvrage_id = ouvrage.id
WHERE pret.date_retour_reelle IS NULL
  AND pret.date_retour_prevue < CURDATE()
ORDER BY pret.date_retour_prevue;

SELECT ouvrage.titre, ouvrage.auteur
FROM ouvrage
LEFT JOIN pret ON pret.ouvrage_id = ouvrage.id
WHERE pret.id IS NULL
ORDER BY ouvrage.titre;

SELECT adherent.nom, adherent.prenom, COUNT(pret.id) AS nb_prets
FROM adherent
LEFT JOIN pret ON pret.adherent_id = adherent.id
GROUP BY adherent.id, adherent.nom, adherent.prenom
ORDER BY nb_prets DESC, adherent.nom;

SELECT adherent.nom, adherent.prenom, COUNT(pret.id) AS nb_prets
FROM adherent
INNER JOIN pret ON pret.adherent_id = adherent.id
GROUP BY adherent.id, adherent.nom, adherent.prenom
HAVING COUNT(pret.id) >= 2
ORDER BY adherent.nom;

SELECT categorie.libelle, COUNT(ouvrage_categorie.ouvrage_id) AS nb_ouvrages
FROM categorie
LEFT JOIN ouvrage_categorie ON ouvrage_categorie.categorie_id = categorie.id
GROUP BY categorie.id, categorie.libelle
ORDER BY nb_ouvrages DESC, categorie.libelle;

SELECT COUNT(*) AS nb_ouvrages,
       SUM(nb_exemplaires) AS total_exemplaires,
       AVG(nb_exemplaires) AS moyenne_exemplaires
FROM ouvrage;