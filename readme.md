# CovoitGo 🚗

## Présentation du projet

**CovoitGo** est une application web de covoiturage qui permet aux utilisateurs de rechercher des trajets, de publier leurs propres trajets et de réserver des places.

L'objectif est de faciliter le partage des déplacements entre conducteurs et passagers.

## Technologies utilisées

- **PHP** : développement Backend.
- **MySQL** : gestion de la base de données.
- **PDO** : connexion et communication avec la base de données.
- **HTML5** : structure des pages.
- **CSS3** : mise en forme de l'interface.

## Fonctionnalités principales

### Gestion des utilisateurs
- Inscription.
- Connexion et déconnexion.
- Gestion du profil utilisateur.
- Gestion des sessions.

### Gestion des trajets
- Consulter les trajets disponibles.
- Rechercher un trajet.
- Publier un nouveau trajet.
- Modifier et supprimer ses propres trajets.
- Consulter les détails d'un trajet.

### Gestion des réservations
- Réserver des places.
- Consulter ses réservations.
- Suivre le statut des réservations.

### Gestion des avis
- Ajouter une note et un commentaire après avoir participé à un trajet.

## Base de données

La base de données s'appelle `covoitgo` et contient exactement 4 tables :

| Table | Description |
|---|---|
| `users` | Informations des utilisateurs |
| `trips` | Informations des trajets |
| `reservations` | Réservations des passagers |
| `reviews` | Notes et commentaires |

Les relations entre les tables sont définies avec des clés primaires (PK) et des clés étrangères (FK).

## Règles de gestion et sécurité

- Un conducteur ne peut pas réserver son propre trajet.
- Le nombre de places réservées ne doit pas dépasser les places disponibles.
- Seul un utilisateur ayant participé au trajet peut laisser un avis.
- Les mots de passe sont stockés sous forme hachée.
- Les requêtes SQL utilisent `prepare()` et `execute()`.
- Les données affichées sont protégées avec `htmlspecialchars()`.
- Les pages privées sont accessibles uniquement après connexion.
