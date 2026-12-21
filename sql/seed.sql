USE bibliotech;

INSERT INTO adherent (id, nom, prenom, email, telephone, date_inscription, statut) VALUES
(1,  'Benali',    'Yassine', 'yassine.benali@example.com',  '0612345678', '2025-09-12', 'actif'),
(2,  'El Amrani', 'Salma',   'salma.elamrani@example.com',  '0623456789', '2025-10-03', 'suspendu'),
(3,  'Dupont',    'Camille', 'camille.dupont@example.com',  '0634567890', '2025-11-21', 'actif'),
(4,  'Haddad',    'Karim',   'karim.haddad@example.com',    '0645678901', '2026-01-14', 'actif'),
(5,  'Martin',    'Léa',     'lea.martin@example.com',      '0656789012', '2026-02-02', 'actif'),
(6,  'Alaoui',    'Nadia',   'nadia.alaoui@example.com',    '0667890123', '2026-02-27', 'actif'),
(7,  'Bernard',   'Thomas',  'thomasa.bernard@example.com',  NULL,         '2026-04-08', 'actif'),
(8,  'Chraibi',   'Omar',    'omar.chraibi@example.com',    '0678901234', '2026-05-19', 'actif'),
(9,  'Moreau',    'Inès',    'ines.moreau@example.com',     '0689012345', '2026-06-30', 'actif'),
(10, 'Tazi',      'Mehdi',   'mehdi.tazi@example.com',      '0690123456', '2026-07-15', 'actif'),
(11, 'Lefèvre',   'Sophie',  'sophie.lefevre@example.com',  '0601234567', '2026-08-22', 'suspendu'),
(12, 'Idrissi',   'Hamza',   'hamza.idrissi@example.com',   '0611223344', '2026-11-30', 'actif');

INSERT INTO categorie (id, libelle, description) VALUES
(1, 'Roman',           'Fiction littéraire, classique et contemporaine'),
(2, 'Policier',        'Enquêtes, thrillers et romans noirs'),
(3, 'Science-fiction', 'Futurs possibles, espace et technologie imaginée'),
(4, 'Histoire',        'Ouvrages historiques et récits du passé'),
(5, 'Sciences',        'Vulgarisation scientifique'),
(6, 'Jeunesse',        'Livres pour enfants et adolescents'),
(7, 'Informatique',    'Programmation et algorithmique');

INSERT INTO ouvrage (id, titre, auteur, isbn, annee_publication, nb_exemplaires) VALUES
(1,  'L''Étranger',                               'Albert Camus',             '978-2-07-036002-4',  1942, 3),
(2,  'Le Petit Prince',                           'Antoine de Saint-Exupéry', '978-2-07-040850-4',  1943, 2),
(3,  'Les Misérables',                            'Victor Hugo',              '978-2-253-09681-6',  1862, 1),
(4,  'Dune',                                      'Frank Herbert',            '978-2-266-32001-1',  1965, 2),
(5,  '1984',                                      'George Orwell',            '978-2-07-036822-8',  1949, 2),
(6,  'Le Nom de la rose',                         'Umberto Eco',              '978-2-253-03328-6',  1980, 1),
(7,  'Sapiens',                                   'Yuval Noah Harari',        '978-2-226-25701-7',  2011, 2),
(8,  'Une brève histoire du temps',               'Stephen Hawking',          '978-2-08-081292-9',  1988, 1),
(9,  'Clean Code',                                'Robert C. Martin',         '978-0-13-235088-4',  2008, 2),
(10, 'Le Seigneur des anneaux',                   'J.R.R. Tolkien',           '978-2-26-607771-1',  1954, 1),
(11, 'Harry Potter à l''école des sorciers',      'J.K. Rowling',             '978-2-07-054120-3',  1997, 3),
(12, 'Le Crime de l''Orient-Express',             'Agatha Christie',          '978-2-253-00632-7',  1934, 1),
(13, 'Les Fourmis',                               'Bernard Werber',           '978-2-253-06104-3',  1991, 1),
(14, 'La Peste',                                  'Albert Camus',             '978-2-07-036042-0',  1947, 2),
(15, 'Fondation',                                 'Isaac Asimov',             '978-2-07-041572-4',  1951, 1),
(16, 'L''Alchimiste',                             'Paulo Coelho',             '978-2-290-34111-6',  1988, 2),
(17, 'Introduction to Algorithms',                'Thomas H. Cormen',         '978-0-262-04630-5',  1990, 1),
(18, 'Le Pain nu',                                'Mohamed Choukri',          '978-2-7071-4115-9',  1973, 1),
(19, 'Astérix le Gaulois',                        'René Goscinny',            '978-2-01-210001-6',  1961, 2),
(20, 'Cosmos',                                    'Carl Sagan',               '978-2-02-043301-5',  1980, 1),
(21, 'Les hommes qui n''aimaient pas les femmes', 'Stieg Larsson',            '978-2-7427-7001-8',  2005, 1),
(22, 'Python Crash Course',                       'Eric Matthes',             '978-1-59327-928-8',  2015, 2);

INSERT INTO ouvrage_categorie (ouvrage_id, categorie_id) VALUES
(1,1),(2,1),(2,6),(3,1),(3,4),(4,3),(5,3),(5,1),(6,2),(6,4),
(7,4),(7,5),(8,5),(9,7),(10,1),(10,6),(11,6),(12,2),(13,3),(13,1),
(14,1),(15,3),(16,1),(17,7),(18,1),(19,6),(20,5),(21,2),(22,7);


INSERT INTO pret (id, adherent_id, ouvrage_id, date_sortie, date_retour_prevue, date_retour_reelle) VALUES
(1,  1,  1,  '2026-09-01', '2026-09-22', '2026-09-20'),
(2,  1,  4,  '2026-10-05', '2026-10-26', '2026-10-30'),
(3,  2,  5,  '2026-10-10', '2026-10-31', NULL),
(4,  3,  1,  '2026-09-15', '2026-10-06', '2026-10-05'),
(5,  3,  7,  '2026-11-02', '2026-11-23', '2026-11-20'),
(6,  4,  2,  '2026-11-10', '2026-12-01', NULL),
(7,  4,  11, '2026-12-05', '2026-12-26', NULL),
(8,  5,  9,  '2026-11-20', '2026-12-11', NULL),
(9,  5,  1,  '2026-12-01', '2026-12-22', NULL),
(10, 6,  3,  '2026-08-20', '2026-09-10', '2026-09-18'),
(11, 6,  14, '2026-10-15', '2026-11-05', '2026-11-04'),
(12, 7,  4,  '2026-12-10', '2026-12-31', NULL),
(13, 8,  18, '2026-11-25', '2026-12-16', NULL),
(14, 9,  8,  '2026-11-01', '2026-11-22', '2026-11-22'),
(15, 10, 11, '2026-10-20', '2026-11-10', '2026-11-12'),
(16, 10, 2,  '2026-12-08', '2026-12-29', NULL),
(17, 11, 13, '2026-11-18', '2026-12-09', NULL);

INSERT INTO bibliothecaire (nom, email, mot_de_passe) VALUES
('Test', 'biblio@example.com', '$2y$10$N3bS1ET.9A9o4e4huff1jOHExfqzjqZEQafacFPJV/cF5iCFjinzK');