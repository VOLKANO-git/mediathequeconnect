# Journal de tests manuels

Base MySQL 8.0 dans Docker, remplie avec `schema.SQL` puis `seed.SQL`.
Je lance chaque test seul dans DBeaver et je note le message que MySQL me renvoie.

## Ce qui doit être refusé

**1. Un email déjà utilisé**
SQL
INSERT INTO adherent (nom, prenom, email) VALUES ('Test', 'Doublon', 'yassine.benali@example.com');

Attendu : refusé, `Duplicate entry` (règle `uq_adherent_email`)
Observé : _à remplir_

**2. Un ISBN déjà utilisé**
SQL
INSERT INTO ouvrage (titre, auteur, isbn) VALUES ('Copie', 'Test', '978-2-07-036002-4');

Attendu : refusé, `Duplicate entry` (règle `uq_ouvrage_isbn`)
Observé : _à remplir_

**3. Un statut qui n'existe pas**
SQL
INSERT INTO adherent (nom, prenom, email, statut) VALUES ('Test', 'Statut', 'test.statut@example.com', 'banni');

Attendu : refusé, `Data truncated for column 'statut'`
Observé : _à remplir_

**4. Un stock négatif**
SQL
INSERT INTO ouvrage (titre, auteur, isbn, nb_exemplaires) VALUES ('Test', 'Test', '111-1-11-111111-1', -1);

Attendu : refusé, `Check constraint 'ck_ouvrage_exemplaires' is violated`
Observé : _à remplir_

**5. Un retour prévu avant la sortie**
SQL
INSERT INTO pret (adherent_id, ouvrage_id, date_sortie, date_retour_prevue) VALUES (1, 6, '2026-12-10', '2026-12-01');

Attendu : refusé, `Check constraint 'ck_pret_retour_prevue' is violated`
Observé : _à remplir_

**6. Un prêt pour un adhérent qui n'existe pas**
SQL
INSERT INTO pret (adherent_id, ouvrage_id, date_sortie, date_retour_prevue) VALUES (999, 1, '2026-12-10', '2026-12-31');

Attendu : refusé, `a foreign key constraint fails`
Observé : _à remplir_

**7. Supprimer un adhérent qui a des prêts**
SQL
DELETE FROM adherent WHERE id = 1;

Attendu : refusé, `Cannot delete or update a parent row` (RESTRICT). L'historique est conservé.
Observé : _à remplir_

## Ce qui doit fonctionner

**8. Les valeurs par défaut**
SQL
INSERT INTO adherent (nom, prenom, email) VALUES ('Test', 'Defaut', 'test.defaut@example.com');
SELECT statut, date_inscription FROM adherent WHERE email = 'test.defaut@example.com';
DELETE FROM adherent WHERE email = 'test.defaut@example.com';

Attendu : statut `actif` et la date du jour, puis une ligne supprimée
Observé : _à remplir_

**9. La suppression en cascade**
SQL
INSERT INTO ouvrage (id, titre, auteur, isbn) VALUES (100, 'Livre test', 'Test', '999-9-99-999999-9');
INSERT INTO ouvrage_categorie (ouvrage_id, categorie_id) VALUES (100, 1), (100, 2);
DELETE FROM ouvrage WHERE id = 100;
SELECT COUNT(*) FROM ouvrage_categorie WHERE ouvrage_id = 100;

Attendu : le résultat est 0, les liens ont disparu avec le livre
Observé : _à remplir_

## Bilan

_À remplir : combien de tests ont donné le résultat attendu, et ce que j'ai corrigé si un test a échoué._