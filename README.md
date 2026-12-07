# Gestion Chaussures Foot

Application web de gestion pour une boutique de chaussures de football.

## Contexte
Back-office permettant de gérer les clients, les produits (chaussures)
et les commandes. 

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
3. Créer la base : `sqlite3 data/app.db < database/schema.sql`
4. Charger les données de démo : `sqlite3 data/app.db < database/seed.sql`
5. Lancer : `php -S localhost:8000 -t public`

## Niveaux
- Niveau 1 (en cours) : inscription, connexion, rôles, gestion des clients
- Niveau 2 : produits, commandes, tableau de bord, profil
- Niveau 3 : mot de passe oublié, historique, corbeille, journal

## Comptes de démonstration
- admin@gsf.local / admin123 (administrateur)
- gestion@gsf.local / gestion123 (gestionnaire)
- employe@gsf.local / employe123 (utilisateur)