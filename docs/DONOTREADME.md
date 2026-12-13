# Helpdesk – Gestion des tickets

## Présentation du projet

Ce projet a été réalisé dans le cadre des TP de PHP orienté objet.

Le but est de créer une petite application de gestion de tickets informatiques. Elle permet notamment de représenter des utilisateurs, de créer des tickets, de les associer à leur créateur et de gérer leur stockage dans une base de données.

Au fil des quatre TP, le projet a été amélioré progressivement afin d'utiliser les notions de programmation orientée objet, les interfaces, les services, les dépôts, MySQL et l'authentification.



## Technologies utilisées

- **PHP** : langage utilisé pour développer l'application.
- **MySQL** : base de données permettant de stocker les utilisateurs et les tickets.
- **PDO** : permet à PHP de communiquer avec la base de données.
- **Composer** : gestion de l'autoload des classes PHP.
- **Laragon** : environnement local utilisé pour lancer le projet.
- **HTML / CSS** : création et mise en forme des pages.



# TP 1 – Premières bases de la programmation orientée objet

Pour ce premier TP, j'ai commencé à construire les bases du projet Helpdesk en utilisant la programmation orientée objet en PHP.

L'objectif était de comprendre comment organiser le code avec des classes, des propriétés, des méthodes et des objets.

J'ai notamment commencé à travailler sur les éléments principaux du projet :

- La classe `Ticket`, qui représente un ticket informatique.
- Les propriétés permettant de stocker les informations d'un ticket.
- Les méthodes permettant de récupérer ou d'afficher ces informations.
- La création d'objets à partir des classes.

Ce premier TP m'a permis de découvrir comment organiser un projet PHP en utilisant des classes plutôt que de regrouper tout le code dans un seul fichier.

# TP 2 – Relations entre les classes et notions avancées de POO

Dans le deuxième TP, le projet a été développé pour mieux représenter les relations entre les différents éléments du Helpdesk.

J'ai notamment travaillé sur :

- La classe abstraite `Utilisateur`.
- Les classes `Client` et `Technicien`, qui héritent de `Utilisateur`.
- La classe `Commentaire`, associée à un ticket.
- L'association d'un technicien à un ticket.
- La gestion des commentaires d'un ticket.
- Les interfaces et le polymorphisme.

L'objectif était de mieux organiser les responsabilités de chaque classe et de pouvoir réutiliser certaines méthodes grâce à l'héritage et aux interfaces.

# TP 3 – Organisation du projet et séparation des responsabilités

Le troisième TP a permis de structurer davantage le projet.

J'ai commencé à séparer les différentes parties du code pour éviter de tout regrouper dans les classes principales.

### Namespaces et autoload

Les classes ont été organisées dans différents dossiers sous `src/`.

Les namespaces permettent de mieux identifier les classes et d'éviter les conflits de noms.

Composer est utilisé pour charger automatiquement les classes grâce à la norme PSR-4.

La configuration utilisée dans `composer.json` est :

json
"autoload": {
    "psr-4": {
        "App\\": "src/"
    }
}


### Interfaces et dépôts

J'ai créé des interfaces pour définir les méthodes que les dépôts doivent proposer.

Le dépôt permet de gérer les données des tickets sans que le reste du projet ait besoin de connaître leur mode de stockage.

Un dépôt en mémoire a également été créé pour manipuler les tickets sans utiliser directement une base de données.

### Services et contrôleurs

Le projet utilise également :

- `TicketService` : gère les opérations et les règles liées aux tickets.
- `TicketControleur` : fait le lien entre les demandes et le service.
- Les exceptions : permettent de gérer certaines erreurs, comme un ticket introuvable ou déjà fermé.

Cette organisation permet de mieux séparer les responsabilités dans le projet.

# TP 4 – Base de données, authentification et sécurité

Le quatrième TP a permis de connecter le projet à une véritable base de données MySQL et d'ajouter un système d'authentification.

### Connexion à MySQL

La connexion à la base de données est réalisée avec PDO.

Une classe `Database` permet de centraliser la connexion afin de pouvoir la réutiliser dans les dépôts.

Les requêtes SQL utilisent des requêtes préparées afin de limiter les risques d'injection SQL.

### Dépôts MySQL

Un dépôt MySQL a été développé pour gérer les tickets dans la base de données.

Il permet notamment de :

- Créer un ticket.
- Récupérer tous les tickets.
- Rechercher un ticket par son identifiant.
- Rechercher les tickets d'un utilisateur.
- Modifier un ticket.
- Supprimer un ticket.

Les données récupérées depuis MySQL sont retournées sous forme de tableaux associatifs.

### Authentification

Un système de connexion a été ajouté.

L'utilisateur doit renseigner son adresse e-mail et son mot de passe.

Le projet utilise :

- `password_hash()` pour créer les mots de passe chiffrés sous forme de hash.
- `password_verify()` pour vérifier les mots de passe.
- Les sessions PHP pour conserver les informations de l'utilisateur connecté.
- `session_regenerate_id()` pour renouveler l'identifiant de session après connexion.

Une page `logout.php` permet également de se déconnecter.

### Sécurité

Plusieurs protections ont été ajoutées :

- Utilisation de requêtes SQL préparées.
- Validation des données côté serveur.
- Utilisation de `htmlspecialchars()` pour protéger l'affichage HTML.
- Protection CSRF des formulaires.
- Vérification des droits d'accès aux tickets.
- Restriction des méthodes HTTP pour certaines opérations.
- Protection des pages privées grâce à la session utilisateur.



# Installation et lancement du projet

## 1. Prérequis

Pour lancer le projet, il faut disposer de :

- Laragon installé sur son ordinateur.
- PHP.
- MySQL.
- Composer.
- Un navigateur Internet.

## 2. Installation du projet

Placer le dossier `Helpdesk` dans le dossier `www` de Laragon.

Le chemin utilisé pendant le développement était :

text
C:\laragon\www\Helpdesk


## 3. Démarrer Laragon

Ouvrir Laragon puis démarrer les services :

- Apache
- MySQL

## 4. Préparer la base de données

Ouvrir phpMyAdmin depuis Laragon.

Créer une base de données nommée :

text
helpdesk


Créer ensuite les tables nécessaires au fonctionnement du projet, notamment `users` et `tickets`, en respectant les colonnes, les types et les relations définis dans le TP 4.

## 5. Vérifier la configuration de la base de données

La connexion à MySQL est configurée dans le projet.

Les paramètres utilisés par défaut sont :

| Paramètre         | Valeur            |
| Hôte              | `127.0.0.1`       |
| Port              | `3306`            |
| Base de données   | `helpdesk`        |
| Utilisateur       | --------          |
| Mot de passe      | --------          |

Si les identifiants MySQL sont différents, il faut adapter la configuration dans le projet.

## 6. Installer les dépendances Composer

Ouvrir un terminal dans le dossier du projet :

powershell
cd C:\laragon\www\Helpdesk


Installer les dépendances :

powershell
composer install


Puis générer l'autoload :

powershell
composer dump-autoload


Cela permet à Composer de retrouver automatiquement les classes du projet.

## 7. Lancer le projet

Une fois les services démarrés et la base de données configurée, ouvrir le navigateur et accéder à :


http://localhost/Helpdesk/login.php


La page de connexion doit alors s'afficher.

Après connexion, l'utilisateur est redirigé vers la page d'accueil du projet.



# Conclusion

Ces quatre TP m'ont permis de construire progressivement un projet PHP en découvrant plusieurs notions importantes.

J'ai pu apprendre à utiliser la programmation orientée objet, organiser les classes avec des namespaces, séparer les responsabilités entre les dépôts, les services et les contrôleurs, communiquer avec une base de données MySQL et mettre en place une authentification avec des protections de sécurité.

Le projet Helpdesk représente donc une première mise en pratique de ces différentes notions dans une application PHP organisée.