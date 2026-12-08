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
- Utilisateur : saisit les commandes, consulte les clients
- Gestionnaire : responsable de l'activité, peut modifier et supprimer
- Administrateur : gère les comptes et les droits

## Installation

1. Cloner le dépôt
2. Installer les dépendances : `composer install`
3. Créer la base : `php init_db.php`
4. Lancer : `php -S localhost:8000 -t public`

## Vérification

Ouvrir `http://localhost:8000`, se connecter avec
`admin@gsf.local` / `admin123`, et vérifier que la liste des clients s'affiche.

## Comptes de démonstration

- admin@gsf.local / admin123 (administrateur)
- gestion@gsf.local / gestion123 (gestionnaire)
- employe@gsf.local / employe123 (utilisateur)

## Fonctionnalités réalisées

### Authentification
- Inscription (rôle `utilisateur` imposé, jamais accepté du client)
- Connexion avec mot de passe haché (`password_hash` / `password_verify`)
- Déconnexion
- Session PHP native

### Autorisation
- 4 rôles : visiteur, utilisateur, gestionnaire, administrateur
- Routes clients protégées par `requireLogin()`
- Modification et suppression réservées à `gestionnaire` et `administrateur`
- Vérification côté serveur (`requireAnyRole()`), pas seulement masquage des boutons

### Navigation
- Menu commun (header/footer)
- Une adresse par écran
- Page 404 globale
- Lien de déconnexion visible

### Clients
- Liste (tableau, état vide)
- Détail (404 si introuvable)
- Création avec validation serveur
- Modification
- Suppression logique avec confirmation

### À venir
- Tableau de bord
- Profil et changement de mot de passe
- Produits et commandes (Niveau 2)
- Pagination, tri, recherche, filtres
- Maquettes et retours visuels complets

## Structure du projet

- `public/` : point d'entrée unique (`index.php`)
- `app/routes.php` : définition des routes
- `app/auth.php` : helpers de session et de rôles
- `app/controllers/` : contrôleurs (Auth, Customer)
- `app/models/` : modèles (Customer)
- `app/views/` : vues (header, footer, 404, auth, clients)
- `database/` : scripts SQL (`schema.sql`, `seed.sql`)
- `data/` : base SQLite (non versionnée)
- `init_db.php` : script de création de la base

## Notes
- Les vues sont cherchées dans `app/views/` (configuré dans `public/index.php`).
- La suppression des clients est logique (`deleted_at`), pas physique.
- Le rôle n'est jamais accepté depuis un formulaire client.