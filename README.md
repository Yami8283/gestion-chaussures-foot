# Gestion Chaussures Foot

Application web de gestion pour une boutique de chaussures de football.

## Contexte
Back-office permettant de gérer les clients, les produits (chaussures)
et les commandes. Application interne : ce n'est pas un site e-commerce.

## Stack
- PHP (FlightPHP)
- SQLite (PDO)
- HTML / CSS / JS vanilla

## Rôles
- Visiteur : non connecté
- Utilisateur : saisit les commandes
- Gestionnaire : responsable de l'activité
- Administrateur : gère les comptes et les droits

## Installation

1. Cloner le dépôt
2. Copier `.env.example` vers `.env`
3. Installer les dépendances : `composer install`
4. Créer la base : `php init_db.php`
5. Lancer : `php -S localhost:8000 -t public`

## Comptes de démonstration

- admin@gsf.local / admin123 (administrateur)
- gestion@gsf.local / gestion123 (gestionnaire)
- employe@gsf.local / employe123 (utilisateur)

## Fonctionnalités réalisées

### Niveau 1 (socle)
- Liste des clients (tableau, état vide)
- Détail d'un client (404 si introuvable)
- Création d'un client avec validation serveur
- Modification d'un client
- Suppression logique avec confirmation
- Organisation en modèles / contrôleurs / vues

### À venir
- Authentification (inscription, connexion, déconnexion)
- Autorisation (4 rôles)
- Navigation (menu, page 404)
- Produits, commandes, tableau de bord, profil

## Structure du projet

- `public/` : point d'entrée unique (`index.php`)
- `app/routes.php` : définition des routes
- `app/controllers/` : contrôleurs
- `app/models/` : modèles (accès aux données)
- `app/views/` : vues (HTML)
- `database/` : scripts SQL (`schema.sql`, `seed.sql`)
- `data/` : base SQLite (non versionnée)
- `init_db.php` : script de création de la base

## Notes
- Les vues sont cherchées dans `app/views/` (configuré dans `public/index.php`).
- La suppression des clients est logique (`deleted_at`), pas physique.