# Gestion Chaussures Foot

Application web de gestion pour une boutique de chaussures de football.

## Contexte
Back-office permettant de gérer les clients, les produits (chaussures) et les commandes.
Application interne : ce n'est pas un site e-commerce.

## Stack
- PHP (FlightPHP)
- SQLite (PDO)
- HTML / CSS / JS vanilla

## Rôles
- Visiteur : non connecté
- Utilisateur : saisit les commandes, consulte les clients
- Gestionnaire : responsable de l'activité, peut modifier et supprimer
- Administrateur : gère les comptes, les droits, le journal et la corbeille

## Installation

1. Cloner le dépôt
2. Installer les dépendances : `composer install`
3. Créer la base : `php init_db.php`
4. Lancer : `php -S localhost:8000 -t public`

## Vérification

Ouvrir `http://localhost:8000`, se connecter avec `admin@gsf.local` / `admin123`,
et vérifier que la liste des clients s'affiche.

## Comptes de démonstration

- admin@gsf.local / admin123 (administrateur)
- gestion@gsf.local / gestion123 (gestionnaire)
- employe@gsf.local / employe123 (utilisateur)

## Fonctionnalités réalisées

### Authentification et sécurité
- Inscription (rôle `utilisateur` imposé, jamais accepté du client)
- Connexion avec mot de passe haché (`password_hash` / `password_verify`)
- Déconnexion
- Mot de passe oublié (jeton haché, expiration 1h, usage unique, limite de 3 demandes/heure)
- Vérification de l'adresse e-mail (jeton haché, expiration 24h, renvoi possible)
- Journal des actions sensibles (`AuditLog`) : connexions, suppressions, changements de rôle, etc.
- Écran `/admin/journal` réservé à l'administrateur

### Autorisation
- 4 rôles : visiteur, utilisateur, gestionnaire, administrateur
- Routes protégées par `requireLogin()`
- Contrôle des droits côté serveur (`requireRole`, `requireAnyRole`)
- Masquage des boutons selon le rôle (confort visuel)

### Navigation
- Menu commun (header/footer)
- Une adresse par écran
- Page 404 globale
- Page 500 personnalisée (message clair, sans trace technique)
- Fil d'Ariane sur les détails et formulaires
- Lien de déconnexion visible
- Détection de l'état en ligne / hors ligne (bandeau + blocage de l'envoi)

### Clients
- Liste avec pagination, tri, recherche
- Détail (404 si introuvable)
- Création avec validation serveur
- Modification
- Suppression logique avec confirmation
- Suppression définitive réservée à l'admin (bloquée si données liées)
- Corbeille et restauration

### Produits et catégories
- Liste avec pagination, tri, recherche
- Détail
- Création et modification (prix, stock, catégorie)
- Droits : lecture pour l'utilisateur, écriture pour le gestionnaire
- Suppression logique et définitive (admin)
- Corbeille et restauration

### Commandes
- Liste avec pagination, tri, recherche, filtre par statut et par date
- Détail avec les lignes et l'historique des statuts
- Création avec plusieurs lignes (prix unitaire figé)
- Total calculé
- Statuts (draft, validated, delivered, cancelled) avec transitions contrôlées
- Un utilisateur ne modifie que ses propres commandes
- Annulation réservée au gestionnaire

### Tableau de bord
- 4 indicateurs (clients, produits, commandes, chiffre d'affaires) avec choix de la période
- Graphique en barres des commandes par statut
- Alertes : stock bas (seuil 5), commandes en retard (7 jours)

### Profil et préférences
- Modification du nom et de l'e-mail
- Changement de mot de passe (ancien mot de passe exigé)
- Aucun champ « rôle » accepté
- Préférences : langue (fr/en pour les libellés principaux), notifications on/off
- Préférences persistées côté serveur

### Retour utilisateur
- Messages de succès (✔) et d'erreur (✖)
- Erreurs affichées près des champs
- Saisie conservée après une erreur
- Protection contre le double envoi (bouton désactivé + jeton CSRF)
- États : liste vide, chargement, succès, erreur
- Aucune trace technique affichée à l'utilisateur

## Fonctionnalités non terminées (ou partielles)

- **Traduction** : seuls les libellés du menu principal sont traduits (fr/en). Les pages d'administration (journal, corbeille) et les messages d'erreur restent en français. Les données de la base (noms, statuts) ne sont pas traduites.
- **Notifications** : la préférence est enregistrée en base, mais aucun système d'envoi de notifications n'est implémenté.
- **Vider la corbeille automatiquement** : non implémenté. La corbeille conserve les éléments indéfiniment.
- **Envoi réel d'e-mails** : simulé par écriture dans `data/mails.log` (pas de serveur SMTP).

## Structure du projet

- `public/` : point d'entrée unique (`index.php`), assets (CSS)
- `app/routes.php` : définition des routes
- `app/auth.php` : helpers de session et de rôles
- `app/lang.php` : traductions des libellés principaux
- `app/helpers.php` : fonctions partagées (tri, etc.)
- `app/controllers/` : contrôleurs (Auth, Customer, Product, Order, Dashboard, Profile, Preference, Trash, AdminLog, PasswordReset, EmailVerification)
- `app/models/` : modèles (Customer, Product, Category, Order, AuditLog, Trash, UserPreference, PasswordReset, EmailVerification)
- `app/views/` : vues (header, footer, 404, error, auth, clients, products, orders, dashboard, profile, trash, admin)
- `database/` : scripts SQL (`schema.sql`, `seed.sql`)
- `data/` : base SQLite et log des e-mails simulés 
- `init_db.php` : script de création de la base
- `docs/` : maquettes et schéma du modèle 

## Notes
- Les vues sont cherchées dans `app/views/` (configuré dans `public/index.php`).
- La suppression des clients, produits et commandes est logique (`deleted_at`).
- Le rôle n'est jamais accepté depuis un formulaire client.
- Les jetons (reset, vérification) sont hachés en base, jamais stockés en clair.
- L'envoi d'e-mails est simulé : les liens sont écrits dans `data/mails.log`.
