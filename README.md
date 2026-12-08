# adegiz.com

Portfolio d'Ariane De Guise : développeuse polyvalente, en route vers le DevOps.

Construit avec Laravel 13. Le site sera hébergé sur un VPS OVH.

## Démarrer en local

Prérequis : PHP 8.3 ou plus, Composer et Node.js.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run dev
php artisan serve
```

Le site est ensuite sur http://localhost:8000.

## À venir

- Page d'accueil d'après la maquette « Autocollants » (direction E)
- Section Chatvardage et grille des autres projets
- Déploiement automatique sur le VPS avec GitHub Actions
