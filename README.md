# BiblioTech

Base de données relationnelle (MySQL 8) pour une médiathèque : adhérents, ouvrages, catégories et prêts.
Projet B8 - Sprint 4 (ERD et SQL), réalisé en individuel.

Auteur : _à remplir_
Kanban : _à remplir (lien du GitHub Project)_

## Contenu du dépôt

```
bibliotech/
├── README.md
├── docker-compose.yml     lance MySQL dans Docker
├── sql/
│   ├── schema.sql         création de la base, des tables et des contraintes
│   ├── seed.sql           jeu de test (12 adhérents, 22 ouvrages, 17 prêts)
│   └── queries.sql        9 requêtes documentées
└── docs/
    ├── erd.png            schéma ERD
    └── test-log.md        journal des tests manuels
```

## Schéma (ERD)

![ERD de BiblioTech](docs/erd.png)

| Relation | Cardinalité | Explication |
|---|---|---|
| adherent - pret | 1:N | un adhérent a plusieurs prêts, un prêt concerne un seul adhérent |
| ouvrage - pret | 1:N | un ouvrage a plusieurs prêts, un prêt concerne un seul ouvrage |
| ouvrage - categorie | N:N | un ouvrage a une ou plusieurs catégories, une catégorie regroupe plusieurs ouvrages. Résolu par la table pivot `ouvrage_categorie`. |

`pret` a sa propre clé `id` car un adhérent peut emprunter plusieurs fois le même ouvrage.
`ouvrage_categorie` a une clé primaire composée (`ouvrage_id`, `categorie_id`) pour interdire les doublons.

## Règles d'intégrité

| Règle | Où |
|---|---|
| Email unique | `adherent.email` (UNIQUE) |
| ISBN unique | `ouvrage.isbn` (UNIQUE) |
| Libellé de catégorie unique | `categorie.libelle` (UNIQUE) |
| Statut `actif` ou `suspendu`, `actif` par défaut | `adherent.statut` (ENUM + DEFAULT) |
| Date d'inscription = date du jour par défaut | `adherent.date_inscription` (DEFAULT) |
| Stock jamais négatif | `ouvrage.nb_exemplaires` (CHECK) |
| Retour prévu et retour réel jamais avant la sortie | `pret` (CHECK) |
| `date_retour_reelle` vide tant que l'ouvrage n'est pas rendu | `pret` (NULL) |
| Un adhérent ou un ouvrage qui a des prêts ne peut pas être supprimé | `pret` (ON DELETE RESTRICT) |
| Supprimer un ouvrage ou une catégorie supprime seulement ses liens | `ouvrage_categorie` (ON DELETE CASCADE) |

## Recréer la base

### Prérequis
- Docker Desktop (lancé, "Engine running")
- Un client SQL, par exemple DBeaver
- Git

### Étapes

1. Récupérer le projet :
   ```
   git clone <url-du-depot>
   cd bibliotech
   ```
2. Démarrer MySQL :
   ```
   docker compose up -d
   ```
3. Attendre environ 30 secondes, puis vérifier que MySQL est prêt (chercher "ready for connections") :
   ```
   docker logs bibliotech-db
   ```
4. Se connecter avec le client SQL :

   | Champ | Valeur |
   |---|---|
   | Hôte | `localhost` |
   | Port | `3306` |
   | Utilisateur | `root` |
   | Mot de passe | `root` |

   Avec DBeaver, si l'erreur "Public Key Retrieval is not allowed" apparaît, mettre `allowPublicKeyRetrieval` à `true` dans l'onglet *Driver properties*.
5. Exécuter les scripts **dans cet ordre**, en entier (Alt+X dans DBeaver) :
   1. `sql/schema.sql`
   2. `sql/seed.sql`
6. Vérifier : `SHOW TABLES;` doit afficher 5 tables, et les 3 requêtes ci-dessous doivent donner 12, 22 et 17.
   ```sql
   SELECT COUNT(*) FROM adherent;
   SELECT COUNT(*) FROM ouvrage;
   SELECT COUNT(*) FROM pret;
   ```

`schema.sql` supprime et recrée la base `bibliotech` : il peut être relancé autant de fois que nécessaire. Il faut alors relancer `seed.sql` ensuite.

### Sans client SQL (cmd, Git Bash, macOS, Linux)

```
docker exec -i bibliotech-db mysql -uroot -proot < sql/schema.sql
docker exec -i bibliotech-db mysql -uroot -proot < sql/seed.sql
```

Cette syntaxe ne fonctionne pas dans PowerShell.

### Arrêter ou réinitialiser

```
docker compose stop        arrête MySQL, les données sont conservées
docker compose down -v     supprime le conteneur ET les données
```

## Rejouer les requêtes

Ouvrir `sql/queries.sql` dans le client SQL, cliquer dans une requête et l'exécuter seule (Ctrl+Entrée dans DBeaver).

| # | Besoin | Notions |
|---|---|---|
| Q1 | Adhérents actifs par ordre alphabétique | WHERE, ORDER BY |
| Q2 | Ouvrages publiés après 2000 | WHERE, ORDER BY |
| Q3 | Les 5 ouvrages les plus empruntés | INNER JOIN, COUNT, GROUP BY, LIMIT |
| Q4 | Prêts en retard avec adhérent et ouvrage | INNER JOIN, WHERE |
| Q5 | Ouvrages jamais empruntés | LEFT JOIN, IS NULL |
| Q6 | Nombre de prêts par adhérent | LEFT JOIN, COUNT, GROUP BY |
| Q7 | Adhérents ayant emprunté au moins 2 fois | INNER JOIN, GROUP BY, HAVING |
| Q8 | Nombre d'ouvrages par catégorie | LEFT JOIN, COUNT, GROUP BY |
| Q9 | Statistiques sur le catalogue | COUNT, SUM, AVG |

Q4 utilise `CURDATE()` : le nombre de prêts en retard dépend de la date du jour.

## Jeu de test

12 adhérents (dont 2 suspendus et 1 qui n'a jamais emprunté), 7 catégories, 22 ouvrages, 29 liens ouvrage-catégorie et 17 prêts. Les prêts couvrent : retours à l'heure, retours en retard, prêts en cours et prêts en retard. 10 ouvrages n'ont jamais été empruntés.

## Tests d'intégrité

Voir [docs/test-log.md](docs/test-log.md) : insertions invalides (doublons, valeur hors liste, dates incohérentes, clé étrangère inexistante), suppressions bloquées et suppression en cascade, avec le message d'erreur obtenu pour chaque test.