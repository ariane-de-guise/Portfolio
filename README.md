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
- Dependabot propose chaque lundi les mises à jour mineures et correctives de Composer, npm, Docker et GitHub Actions, sur `develop`.
- Chaque PR reçoit une revue automatique de Claude (voir [`docs/revues-github.md`](docs/revues-github.md)).
- `develop` et `main` sont protégées : aucun push direct, la CI doit passer avant la fusion. Les tags `v*` ne peuvent être ni déplacés ni supprimés.

## Image Docker

L'image de production (FrankenPHP, port 8080) est construite et analysée par Trivy à chaque PR. Elle est publiée sur `ghcr.io/ariane-de-guise/portfolio` à chaque push sur `main` (tag `sha-<commit>`) et à chaque tag de version.

```bash
docker build -t adegiz .
docker run --rm -p 8080:8080 -e APP_KEY="base64:$(openssl rand -base64 32)" -e SESSION_DRIVER=file -e CACHE_STORE=file adegiz
```

## Production

Le site tourne sur un VPS OVH derrière Cloudflare, Nginx et Let's Encrypt. Chaque fusion dans `main` est déployée automatiquement par digest, avec vérification HTTPS et retour arrière en cas d'échec. Préparation du serveur, CD et fichiers utilisés : [`docs/deploiement.md`](docs/deploiement.md).

## Contenu

- Accueil : Chatvardage en vedette, puis la grille des autres projets.
- Une page par projet (`/projets/{slug}`), avec contexte, rôle, technos, défis et captures légendées. Structure dans `config/projets.php`, texte dans `lang/{fr,en}/projets.php`.
- À propos (`/a-propos`) : présentation et liens.
- En français et en anglais (langue du navigateur ou bouton), en clair ou en sombre (préférence du système ou bouton).
