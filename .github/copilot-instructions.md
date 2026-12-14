# Projet Livraison — instructions Copilot

Ce projet utilise PHP 8+, FlightPHP et SQLite.

## Structure

- `app/config/services.php` enregistre les services, notamment la connexion PDO SQLite.
- `app/controllers/` contient les contrôleurs HTTP.
- `app/models/` contient l'accès aux données et les modèles métier.
- `app/views/` contient les vues PHP.
- `database/init.php` crée le schéma et insère les données de départ.
- `database/livraison.sqlite` est la base locale.
- `public/index.php` est l'unique point d'entrée web.

## Conventions

- Utiliser `declare(strict_types=1);` dans les nouveaux fichiers PHP.
- Utiliser les namespaces `app\controllers` et `app\models`.
- Ne jamais concaténer une entrée utilisateur dans une requête SQL ; employer des requêtes préparées.
- Garder les contrôleurs fins et placer l'accès aux données dans les modèles.
- N'ajouter une dépendance Composer que si elle est réellement nécessaire.
- Exposer uniquement le dossier `public/` comme racine web.
