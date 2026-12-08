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

## Contribuer

- `develop` est la branche par défaut. Chaque changement part d'une branche `feature/<sujet>` et revient par une PR vers `develop`.
- Une PR `develop` → `main` livre une version en production.
- Les conventions (aucun commentaire dans le code, couverture à 100 %, validation avant PR) sont dans [`AGENTS.md`](AGENTS.md).
- Dependabot propose chaque lundi les mises à jour mineures et correctives de Composer, npm et GitHub Actions, sur `develop`.

## À venir

- CI, revue automatique des PR par Claude et image Docker analysée par Trivy
- Déploiement automatique sur le VPS à chaque fusion dans `main`
- Page d'accueil d'après la maquette « Autocollants » (direction E), avec Chatvardage en vedette
