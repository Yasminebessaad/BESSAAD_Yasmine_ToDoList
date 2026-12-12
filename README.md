# ToDo_List — Application MVC en PHP

Application de gestion de tâches développée en PHP 8 selon le patron MVC,
avec PDO/MySQL.

**Auteur :** BESSAAD Yasmine — 2ème Année Cycle Ingénieur (Génie Logiciel), ISSAT Sousse

## Prérequis

- PHP >= 8.0 (extension `pdo_mysql` activée)
- MySQL ou MariaDB
- Apache (XAMPP / WAMP / Laragon) ou le serveur intégré `php -S`
- `mod_rewrite` activé si vous utilisez le `.htaccess` (bonus URL propres)

## Installation

1. Copier le dossier `BESSAAD_Yasmine_ToDoList` dans le répertoire du serveur
   (ex. `htdocs/BESSAAD_Yasmine_ToDoList`) ou dans un dossier de travail.
2. Démarrer MySQL/MariaDB.
3. Importer le script SQL :
   - via phpMyAdmin : onglet « Importer » → `database/todolist.sql`, ou
   - en ligne de commande :
     `mysql -u root -P 3310 -h 127.0.0.1 < database/todolist.sql`
4. Vérifier et configurer la connexion dans `config/database.php`.
5. Lancer l'application :
   - **Apache** : ouvrir `http://localhost/BESSAAD_Yasmine_ToDoList/` (adapter le port Apache si nécessaire, ex. `:8081`)
   - **Serveur PHP intégré** : exécuter `php -S localhost:8000` (ou `C:\xampp\php\php.exe -S localhost:8081` sous XAMPP) depuis la racine du projet, puis ouvrir l'URL correspondante.

## Paramètres de la base à configurer

Dans `config/database.php` :

| Paramètre  | Valeur par défaut du projet |
|------------|-----------------------------|
| host       | 127.0.0.1                   |
| port       | **3310** (le port MySQL standard est 3306, à adapter) |
| dbname     | todolist                    |
| username   | root                        |
| password   | (vide)                      |

## Fonctionnalités réalisées

- Ajouter, afficher, modifier, supprimer une tâche
- Marquer une tâche comme terminée / non terminée
- Architecture MVC avec front controller et routage par liste blanche (404 propre)
- PDO avec requêtes préparées, `ERRMODE_EXCEPTION`, `utf8mb4`
- Échappement `htmlspecialchars()`, validation serveur du titre (non vide, 255 max)
- Actions de modification en POST + Post-Redirect-Get (PRG)
- CSS responsive (flexbox + media query), tâches terminées barrées
- JavaScript : confirmation avant suppression, bouton désactivé si champ vide
- Messages flash (session)
- Protection CSRF par jeton
- Filtres : toutes / en cours / terminées
- Ajout, changement d'état et suppression en AJAX (`fetch`)
- `.htaccess` pour des URL propres (`/task/add`, `/task/edit/3`)

## Structure

```text
BESSAAD_Yasmine_ToDoList/
├── index.php            # Front controller
├── .htaccess
├── README.md
├── app/
│   ├── controllers/TaskController.php
│   ├── models/Task.php
│   └── views/{layout.php, task_list.php}
├── config/database.php
├── database/todolist.sql
└── public/{css/style.css, js/app.js}