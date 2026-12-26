# MédiathèqueConnect

Application web interne pour gérer une médiathèque : catalogue, ouvrages, prêts et retours.
Développée en PHP procédural avec PDO et MySQL, sans framework. Projet B9, Sprint 4, réalisé en individuel.

Auteur : _à remplir_
Kanban : _à remplir (lien du GitHub Project ou Trello)_

## Fonctionnalités

| User story | Fonctionnalité |
|---|---|
| US-01 | Connexion et déconnexion des bibliothécaires (session, mot de passe haché) |
| US-02 | Catalogue des ouvrages avec recherche par titre ou auteur |
| US-03 | Ajout d'un ouvrage avec une ou plusieurs catégories |
| US-04 | Modification et suppression d'un ouvrage (avec confirmation) |
| US-05 | Enregistrement des prêts, liste des prêts en cours, retours |
| US-06 | Protection : requêtes préparées, échappement des sorties, validation serveur, pages protégées |
| US-07 | Dépôt Git, README, journal de tests, export SQL |

Règles de gestion des prêts :
- un adhérent suspendu ne peut pas emprunter ;
- un ouvrage n'est prêtable que s'il reste un exemplaire non prêté ;
- la date de retour prévue est la date du jour + 21 jours ;
- un retour ne peut pas être enregistré deux fois, l'historique est conservé ;
- un ouvrage qui a des prêts ne peut pas être supprimé.

## Structure du projet

```
mediathequeconnect/
├── .env.example          modèle du fichier de configuration
├── Dockerfile            PHP 8.2 + Apache + pdo_mysql
├── docker-compose.yml    services web et db
├── config/
│   └── database.php      connexion PDO (ERRMODE_EXCEPTION)
├── functions/
│   ├── auth.php          session, requireLogin(), h(), messages flash
│   ├── bibliothecaire.php
│   ├── ouvrage.php       accès aux données des ouvrages, validation
│   └── pret.php          accès aux données des prêts
├── includes/
│   ├── header.php        menu commun
│   ├── footer.php
│   └── ouvrage_form.php  formulaire partagé ajout / modification
├── public/               seul dossier accessible depuis le navigateur
│   ├── css/style.css
│   ├── index.php, login.php, logout.php
│   ├── catalogue.php
│   ├── ouvrage_ajouter.php, ouvrage_modifier.php, ouvrage_supprimer.php
│   └── prets.php, pret_ajouter.php
├── sql/
│   ├── schema.sql        création de la base et des tables
│   ├── seed.sql          jeu de test et compte de test
│   └── queries.sql       requêtes du projet précédent (B8)
└── docs/
    ├── erd.png
    └── test-log.md       journal des tests manuels
```

Seul `public/` est servi par Apache : la configuration, les fonctions et les scripts SQL ne sont pas accessibles par URL.

## Base de données

6 tables : `adherent`, `ouvrage`, `categorie`, `ouvrage_categorie` (table de liaison), `pret` et `bibliothecaire` (comptes de connexion).
Le schéma ERD est dans `docs/erd.png`.

## Installation

### Prérequis
- Docker Desktop (lancé, "Engine running")
- Git
- Un client SQL, par exemple DBeaver

### Étapes

1. Récupérer le projet :
   ```
   git clone <url-du-depot>
   cd mediathequeconnect
   ```
2. Créer le fichier de configuration : copier `.env.example` en `.env`, puis renseigner le mot de passe de la base :
   ```
   DB_PASSWORD=root
   ```
   `root` est un mot de passe de test pour un usage local uniquement.
3. Démarrer l'application :
   ```
   docker compose up -d --build
   ```
4. Attendre environ 30 secondes que MySQL démarre.
5. Créer la base, dans cet ordre.

   **Avec DBeaver** : se connecter (hôte `localhost`, port `3306`, utilisateur `root`, mot de passe de `.env`), puis exécuter en entier (Alt+X) `sql/schema.sql`, puis `sql/seed.sql`.
   Si l'erreur "Public Key Retrieval is not allowed" apparaît, mettre `allowPublicKeyRetrieval` à `true` dans *Driver properties*.

   **Sans client SQL** (PowerShell) :
   ```
   Get-Content sql/schema.sql | docker exec -i bibliotech-db mysql -uroot -proot
   Get-Content sql/seed.sql | docker exec -i bibliotech-db mysql -uroot -proot
   ```
   (cmd, Git Bash, macOS, Linux : `docker exec -i bibliotech-db mysql -uroot -proot < sql/schema.sql`)
6. Vérifier : `SHOW TABLES;` doit afficher 6 tables.
7. Ouvrir **http://localhost:8090**

`schema.sql` supprime et recrée la base : il faut relancer `seed.sql` ensuite.

### Compte de test

| Champ | Valeur |
|---|---|
| Email | `biblio@example.com` |
| Mot de passe | `biblio123` |

Le mot de passe est stocké haché (`password_hash`, bcrypt) dans la table `bibliothecaire`.

### Arrêter ou réinitialiser

```
docker compose stop        arrête les conteneurs, les données sont conservées
docker compose down -v     supprime les conteneurs ET la base
```

### Consulter les erreurs techniques

Les erreurs ne sont jamais affichées à l'utilisateur. Elles sont écrites dans les logs :
```
docker logs bibliotech-web --tail 20
```

## Sécurité

| Risque | Mesure |
|---|---|
| Injection SQL | Toutes les requêtes sont préparées (paramètres nommés) |
| XSS | Toute donnée affichée passe par `htmlspecialchars` (fonction `h()`) |
| Entrées invalides | Validation côté serveur avec `filter_var`, longueurs et valeurs contrôlées, identifiants de catégories vérifiés en base |
| Accès non autorisé | `requireLogin()` en tête de chaque page protégée, suivi de `exit` |
| Mots de passe | Hachés avec `password_hash`, vérifiés avec `password_verify` |
| Fixation de session | `session_regenerate_id(true)` à la connexion |
| Message de connexion | Message unique "Identifiants invalides", sans indice |
| Erreurs techniques | `ERRMODE_EXCEPTION`, `try/catch`, message générique, détail dans les logs |
| Secrets | Paramètres de base dans `.env`, exclu de Git par `.gitignore` |
| Modification de données | Suppression et retour de prêt uniquement en POST |

## Tests

Voir [docs/test-log.md](docs/test-log.md) : cas testé, résultat attendu, résultat obtenu.

## Planning

| Jour | Travail |
|---|---|
| Lundi 21/12 | Environnement Docker, connexion PDO, table des bibliothécaires |
| Mardi 22/12 | Connexion et déconnexion, catalogue et recherche |
| Mercredi 23/12 | Ajout, modification, suppression des ouvrages |
| Jeudi 24/12 | Style, finitions des pages ouvrages |
| Vendredi 25/12 | Prêts et retours, sécurité, tests, README, démo |

## Limites et améliorations possibles

- Protection CSRF par jeton non implémentée.
- L'application se connecte à MySQL avec `root` : en production, créer un utilisateur dédié avec des droits limités.
- Pas de gestion des adhérents ni des catégories dans l'interface (lecture seule dans les listes déroulantes).
- Un seul rôle : pas de distinction entre bibliothécaire et responsable.