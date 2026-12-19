#!/usr/bin/env bash
# Script de déploiement : Gestion de la Scolarité
# Usage : ./deploy.sh   (à lancer à la racine du projet, sur le serveur)
set -e

# Quoi qu'il arrive, on remet le site en ligne à la fin
trap 'php artisan up' EXIT

echo "1/7 Mode maintenance"
php artisan down

echo "2/7 Récupération du code"
git pull origin main

echo "3/7 Dépendances PHP"
composer install --no-dev --optimize-autoloader

echo "4/7 Fichiers de style (Tailwind / Vite)"
npm ci
npm run build

echo "5/7 Base de données"
php artisan migrate --force
php artisan storage:link || true

echo "6/7 Optimisation"
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "7/7 Terminé : site remis en ligne"
