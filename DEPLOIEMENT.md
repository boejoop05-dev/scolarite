# Déploiement : Gestion de la Scolarité

## Prérequis serveur

PHP 8.2+ (extensions : mbstring, pdo_mysql, gd, zip, xml), Composer, Node.js, MySQL 8, Nginx + PHP-FPM, Git.

## Première installation

1. Cloner le dépôt, puis copier `.env.example` vers `.env`.
2. Dans `.env` : `APP_ENV=production`, `APP_DEBUG=false`, les identifiants MySQL, `APP_URL`, et les réglages `MAIL_*` (SMTP réel).
3. Créer la base de données MySQL `scolarite`.
4. `composer install --no-dev --optimize-autoloader`
5. `php artisan key:generate`
6. `php artisan migrate --force` (ajouter `--seed` pour les comptes de démonstration, à éviter en production)
7. `npm ci && npm run build`
8. `php artisan storage:link`
9. Donner les droits d'écriture à `storage` et `bootstrap/cache` pour l'utilisateur du serveur web.
10. Nginx : la racine du site doit pointer vers le dossier `public/`.

## Tâches planifiées (sauvegarde quotidienne à 02:00)

Ajouter cette ligne dans le cron du serveur :
`* * * * * cd /chemin/du/projet && php artisan schedule:run >> /dev/null 2>&1`

Les sauvegardes sont dans `storage/app/private/sauvegardes` (les 14 dernières sont conservées).

## Mises à jour

Lancer `./deploy.sh` à la racine du projet.
