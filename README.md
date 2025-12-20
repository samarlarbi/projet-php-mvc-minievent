# MiniEvent - Système de Réservation d'Événements

## Vidéo démo

https://drive.google.com/file/d/13S0EtcoJfj8F01eK5kWUZkY9Uj5jVtSS/view?usp=sharing

## Description du projet

MiniEvent est une application web qui permet aux utilisateurs de consulter une liste d'événements, de voir les détails de chaque événement et de réserver une place en ligne.  
Un espace administrateur sécurisé est également disponible pour gérer les événements (ajouter, modifier, supprimer) et consulter les réservations effectuées.

Le projet a été réalisé dans le cadre d'un projet académique en développement web, en utilisant une architecture MVC en PHP pur.

## Technologies utilisées

- Backend : PHP 7.4 ou supérieur (programmation orientée objet, PDO)
- Base de données : MySQL 5.7 ou supérieur
- Frontend : HTML5, CSS3, JavaScript (vanilla)
- Librairies additionnelles : Font Awesome pour les icônes
- Architecture : MVC (Modèle-Vue-Contrôleur)
- Serveur de développement : Serveur intégré PHP ou Apache avec mod_rewrite

## Consignes d'installation

1. Cloner le dépôt GitHub :
   ```
   git clone https://github.com/samarlarbi/MiniProjet2A-EventReservation-eya-ghribi-et-samar-larbi.git
   cd MiniProjet2A-EventReservation-eya-ghribi-et-samar-larbi
   ```

2. Créer une base de données MySQL nommée `minievent_db`.

3. Importer le script de base de données :
   ```
   mysql -u votre_utilisateur -p minievent_db < database.sql
   ```
   (ou via phpMyAdmin)

4. Lancer le serveur de développement :
   ```
   php -S localhost:8000 -t public
   ```

## Fonctionnalités

### Utilisateur :
- Voir liste événements
- Détails événement
- Faire réservation
- Confirmation

### Admin :
- Utilisateur : admin
- Mot de passe : admin123
- Dashboard
- Ajouter / modifier / supprimer événements
- Voir réservations

## Accès à l'application

- Démarrage du serveur : `php -S localhost:8000 -t public`
- Accueil : http://localhost:8000/
- Événements : http://localhost:8000/events
- Détails événement : http://localhost:8000/events/details?id=1
- Admin login : http://localhost:8000/admin/login
- Dashboard admin : http://localhost:8000/admin/dashboard

## Base de données

- Nom : minievent_db
- Tables : events, reservations, admin

## Membres de l'équipe

- Eya Ghribi G03 SG01
- Samar Larbi G03 SG02
