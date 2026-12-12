# AGENTS.md — adegiz

Ce fichier explique aux agents IA (Claude Code, Codex, Copilot, etc.) comment travailler dans ce dépôt.
Lis-le en entier avant toute modification.

## Mission

Portfolio d'Ariane De Guise, publié sur [adegiz.com](https://adegiz.com). Application Laravel 13 (PHP 8.3+), construite avec Vite.

Le site présente une développeuse polyvalente qui s'oriente vers le DevOps : Chatvardage et son infrastructure en vedette, puis une grille des autres projets. Les jeux ne sont pas présentés comme spécialité.

## Commandes

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run dev
php artisan serve
```

## Branches et livraison

- `develop` est la branche par défaut. Tout le travail part d'une branche `feature/<sujet>` (ou `fix/<sujet>`) créée depuis `develop`, et revient par une PR vers `develop`.
- Une livraison passe par une PR `develop` → `main`. La fusion dans `main` déclenche le déploiement en production.
- Les versions sont des tags annotés `v<x.y.z>` posés sur `main` : `git tag -a v<x.y.z> -m "<résumé>"`. Ne jamais déplacer un tag existant ; la version suivante reçoit un nouveau tag. Une release GitHub accompagne chaque tag.
- Mineure si une fonctionnalité s'ajoute, correction si seuls des correctifs sont livrés.
- Jamais de push direct ni de force push sur `develop` ou `main`.

Ces règles sont imposées par deux règles de dépôt GitHub (Settings › Rules › Rulesets), sans contournement, même pour l'administratrice :

| Règle de dépôt           | Cible             | Effet                                                                                                                                |
| ------------------------ | ----------------- | ------------------------------------------------------------------------------------------------------------------------------------ |
| Branches develop et main | `develop`, `main` | PR obligatoire ; checks `lint-test`, `deploiement` et `image` réussis ; discussions de revue résolues ; ni force push ni suppression |
| Tags de version          | `refs/tags/v*`    | Un tag peut être créé, jamais déplacé ni supprimé                                                                                    |

## Code

- **Aucun commentaire dans le code.** Seules les directives d'outils sont permises (`@phpstan-ignore`, `prettier-ignore`, etc.). Les explications vont dans le README, `docs/` ou ce fichier. Les migrations ne sont pas visées.
- **Couverture à 100 %** sur le code de l'application (`app/`). Aucun test artificiel ni exclusion pour gonfler les métriques.
- Le formatage est vérifié en CI : lancer les formateurs avant de pousser.
- Fins de ligne LF partout (imposées par `.gitattributes`).

## Validation obligatoire avant PR

```bash
composer audit
npm audit --audit-level=high
vendor/bin/pint --test
vendor/bin/phpstan analyse
npm run format:check
npm run build
php artisan test --coverage --min=100
```

Le CI (`.github/workflows/ci.yml`) exécute les mêmes étapes. La couverture demande l'extension PHP `pcov` ou `xdebug` ; sans elle, lancer `php artisan test` en local et laisser la CI mesurer la couverture. Correctifs automatiques : `vendor/bin/pint` et `npm run format`. Les pages chargent leurs assets avec `@vite` : lancer `npm run build` (ou `npm run dev`) avant `php artisan test`, sinon les tests de pages échouent faute de manifeste.

Ne jamais déclarer la PR prête si une commande requise échoue.

## Variables et sécurité

- `.env` ne doit jamais être commité. `.env.example` contient seulement des valeurs de développement.
- Aucun secret dans le dépôt, les journaux de CI ni les commentaires de PR : le dépôt est public.

## Choix délibérés (ne pas « corriger »)

- **Pas d'environnement de dev hébergé** : `develop` est validé par la CI seulement ; seule la production tourne sur le VPS. Le contenu d'un portfolio ne justifie pas une deuxième pile.
- **Polices téléchargées au build, servies par le site** : Inter, Bricolage Grotesque et Caveat sont déclarées dans `vite.config.js` (`bunny()` du plugin Laravel) ; le build les copie dans `public/build`. Aucune requête vers un service de polices au chargement de la page. `fontaine`, que le plugin Laravel utilise de lui-même, génère des polices de repli calibrées pour éviter que le texte saute.
- **Projets : structure dans `config/projets.php`, texte dans `lang/{fr,en}/projets.php`, images dans `public/images/projets/`** : sans base de données ni modèle. La config porte ce qui ne se traduit pas (slug, couleur, technos, liens, images) ; les fichiers de langue portent nom, étiquette, accroche, contexte, description, fonctionnalités, défis et légendes (par nom d'image). `App\Support\Catalogue` fusionne les deux pour la langue courante. Ajouter un projet, c'est ajouter une entrée dans la config, son texte dans les deux langues et ses images. Chatvardage a `vedette` : il a sa section sur l'accueil et n'apparaît pas dans la grille.
- **Les faits des pages projets viennent des sources** (README, journaux, remises, historique Git) : ne rien ajouter qui n'y figure pas. Chaque projet renvoie à son code sur GitHub (dépôt d'Ariane ou organisation du projet). L'organisation Chatvardage est liée même si ses dépôts sont encore privés : ils deviennent publics. Aucun lien vers le site ou l'ancienne vidéo de Chatvardage (appelés à disparaître) : les vidéos de présentation sont servies par le site lui-même.
- **Vidéos de présentation dans `public/videos/`** (Chatvardage, PokeLedger et GameJam) : la clé `video` de `config/projets.php` donne le nom de base, et le composant `video` attend `<nom>.mp4`, `<nom>.webp` (affiche), `<nom>.fr.vtt` et `<nom>.en.vtt`. Les deux pistes de sous-titres sont offertes ; celle de la langue du site porte `default` et s'affiche d'elle-même, donc changer la langue du site change les sous-titres. Le MP4 est une copie allégée du montage (H.264 CRF 24, `+faststart`, sans sous-titres incrustés ni métadonnées) pour rester loin des 100 Mo de GitHub ; `preload="none"` : rien n'est téléchargé avant la lecture. La CSP les couvre par `default-src 'self'`. `php artisan serve` ne répond pas aux requêtes partielles (`Range`) : on ne peut pas s'y déplacer dans la vidéo ; pour l'essayer, lancer l'image Docker (FrankenPHP répond `206`). La taille des sous-titres est réduite par `video::cue` dans `resources/css/app.css`.
- **Français et anglais, sans préfixe d'URL** : le middleware global `ChoisirLangue` (global pour que les 404 hors routes suivent aussi la langue ; le cookie `langue` n'est donc pas chiffré, il ne vaut que `fr` ou `en` et il est validé) prend le cookie `langue` s'il vaut `fr` ou `en`, sinon `Accept-Language` du navigateur (français par défaut), et répond avec `Vary: Accept-Language, Cookie`. Le bouton de la navigation passe par `/langue/{fr|en}`, qui enregistre le cookie et revient à la page (jamais hors du site). Tous les textes de l'interface sont dans `lang/{fr,en}/site.php`. `LangueTest` exige les mêmes clés dans les deux langues : ajouter un texte, c'est l'ajouter aux deux fichiers.
- **Les tests envoient `Accept-Language: fr-CA` par défaut** (`tests/TestCase.php`) : sans cela, Symfony simule `en-us` et les pages sortiraient en anglais.
- **Icône et titres d'onglet** : `public/favicon.svg` est un autocollant bleu avec le « a » de Bricolage Grotesque (tracé extrait de la police, pas de texte SVG). `favicon.ico` (16, 32, 48) et `apple-touch-icon.png` (180) en sont des rendus ; les régénérer si le SVG change. L'onglet affiche « adegiz » sur l'accueil et le seul titre de la page ailleurs.
- **En-têtes de sécurité dans Laravel, pas dans Nginx** (`EnTetesDeSecurite`) : ils sont livrés par le CD et testés, alors que la config Nginx du VPS s'installe à la main. CSP stricte sans `unsafe-inline` : un nonce par réponse (`Vite::useCspNonce()`) que portent les scripts et le `<style>` de `@fonts` ; tout nouveau script ou style en ligne doit le porter aussi. Pas de CSP quand le serveur Vite de dev tourne (`public/hot`). La CSP s'applique aussi avec `APP_DEBUG=true` : en développement, la page de débogage de Laravel peut perdre son style ; c'est accepté, la production tourne sans débogage. Les pages d'erreur passent par `errors/minimal` (nonce) : 404 aux couleurs du site, pages du framework pour 401, 402, 403, 419, 429, 500 et 503, et `4xx` ou `5xx` pour les autres codes. HSTS seulement en HTTPS. Aussi : `nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`. Le middleware est global (`$middleware->append`), pour couvrir aussi les 404 hors routes. Les fichiers de `public/` servis directement par FrankenPHP (build, images) n'ont pas ces en-têtes : types MIME corrects, aucun contenu actif.
- **Tailwind lit aussi `config/projets.php`** (`@source` dans `app.css`, copié dans l'étape `assets` du Dockerfile) : les couleurs des projets y sont déclarées.
- **Mode sombre par variables** : `.dark` sur `<html>` redéfinit les couleurs du thème dans `resources/css/app.css` ; les classes ne changent pas. Utiliser `bg-surface` pour une surface (jamais `bg-white`, qui resterait blanc) et `--color-ombre` pour les ombres. Un script dans `<head>` applique le thème avant l'affichage (choix enregistré, sinon `prefers-color-scheme`) ; le bouton enregistre le choix dans `localStorage`. Ce script porte le nonce de la CSP (`Vite::cspNonce()`).
- **Aucune image dans les cartes de la grille** : demande d'Ariane. Les captures sont sur les pages projets, avec une visionneuse (`<dialog>` et `resources/js/app.js`) ; sans JavaScript, le lien ouvre l'image.
- **Versions téléphone des images larges** : `<nom>-telephone.webp`, à côté de l'image, est servie sous 640 px par `<picture>` (composant `capture`, et l'image de Chatvardage sur l'accueil). Les côte-à-côte y sont empilés (damier, Chatvardage) ou en grille 2 × 2 (Apex, PokeLedger). Jamais de défilement horizontal. La visionneuse agrandit la version affichée.
- **Captures prises avec des données fictives** : vidéos de démo, émulateur Android en mode simulé, projets lancés en local avec des données de seed. Aucune IP, aucun identifiant réel, aucune donnée personnelle à l'écran.
- **Runners GitHub seulement** : aucun runner auto-hébergé. Le dépôt est public, et un runner persistant exécuterait le code de PR non fiables sur la machine qui reçoit ensuite les secrets de déploiement.
- **Revue automatique par Claude seulement** : pas de relais Copilot ni Codex dans ce dépôt.
- **Aucune approbation obligatoire dans les règles de dépôt** : le dépôt n'a qu'une contributrice, et GitHub refuse qu'on approuve sa propre PR. Les checks obligatoires et la revue de Claude en tiennent lieu. `claude-review` n'est pas un check obligatoire : il est sauté pour Dependabot et pour `develop` → `main`.
- **Renommer un job de la CI demande de mettre à jour la règle « Branches develop et main »** : un check obligatoire qui n'existe plus bloque toutes les PR.
- **`CLAUDE.md` renvoie à ce fichier** : une seule source de consignes pour tous les agents.
- **Larastan au niveau `max`** : `config/` est analysé aussi ; un `env()` passé à une fonction qui attend une chaîne est converti explicitement (`(string) env(...)`) plutôt qu'exclu de l'analyse.
- **`composer.json` exclu de Prettier** : Composer le réécrit avec son propre format à chaque `require`.

Déploiement (voir `docs/deploiement.md`) :

- **`trustProxies(at: '*')`** : le conteneur ne publie son port que sur `127.0.0.1` du VPS, donc seul Nginx peut le joindre, et l'adresse source vue par Laravel est celle du pont Docker, qui peut changer. Faire confiance à tous les proxys est sûr dans cette topologie ; ne jamais publier le port 8080 sur toutes les interfaces.
- **`X-Forwarded-For $remote_addr` dans Nginx, jamais `$proxy_add_x_forwarded_for`** (revue de la PR #5) : avec `trustProxies(at: '*')`, Laravel retiendrait la première adresse de la chaîne, qu'un visiteur peut forger. Nginx remplace donc l'en-tête par la seule adresse qu'il a vérifiée ; derrière Cloudflare, `real_ip` en fait déjà l'adresse du visiteur.
- **Port lié à `127.0.0.1` dans `deploy/docker-compose.yml`** : Docker contourne `ufw` pour les ports publiés.
- **`APP_KEY` généré sur le VPS** : il n'est ni dans le dépôt ni dans les secrets GitHub.
- **Fichier `00-adegiz.conf` dans `sshd_config.d`** : sshd garde la première valeur lue ; le préfixe `00` passe avant le `50-cloud-init.conf` d'OVH, qui réactive les mots de passe.
- **Cloudflare en mode Full (strict), certificat Let's Encrypt sur le VPS** : le trafic reste chiffré jusqu'à Nginx. `deploy/cloudflare.sh` restreint les ports 80 et 443 aux plages de Cloudflare et fait lire `CF-Connecting-IP` à Nginx ; il refuse de s'exécuter si le site ne passe pas par Cloudflare, pour ne jamais couper un site servi en DNS only.
- **Le guide télécharge `deploy/` depuis `main`** (revue de la PR #5) : c'est la version livrée. `develop` ne sert qu'à la première installation, avant la première livraison.
- **Clé du CD à commande forcée** (`restrict,command="/usr/local/bin/adegiz-cd"`) : plus strict que Chatvardage, où la clé du CD ouvrait un shell. Une fuite de `CD_SSH_KEY` ne permet que livrer une image de GHCR par digest avec le Compose d'un commit de `main`, revenir en arrière ou lire l'état. L'appartenance à `main` est vérifiée par `adegiz-cd` lui-même, sur l'API de GitHub (revue de la PR #7) : la vérification du workflow ne protège pas contre une clé volée. `adegiz-cd` est installé à la main par `root` et jamais par le CD, pour qu'un workflow modifié ne puisse pas élargir ses propres droits.
- **Déploiement lancé par `workflow_dispatch` sur `main`** : un `workflow_run` s'exécute sur la branche par défaut (`develop`), que l'environnement `production` refuse. Le job `declencher-cd` de la CI de `main` lance donc `deploiement.yml` avec `--ref main` ; `GITHUB_TOKEN` a le droit de déclencher un `workflow_dispatch`.
- **Seule la tête de `main` est livrée** (revue de la PR #7) : `declencher-cd` ne lance rien si son commit n'est plus la tête de `main`, et `deploiement.yml` refuse un commit plus ancien sauf si l'entrée `ancien` est cochée. Une CI relancée sur un vieux commit, ou terminée après une plus récente, ne rétrograde donc jamais la production en silence.
- **Retour arrière seulement si le conteneur est en cause** : si `https://adegiz.com` ne répond pas après une livraison mais que `sante` répond sur le VPS, la panne vient de Cloudflare, du DNS ou de Nginx ; la livraison est conservée et le run reste rouge.
- **`adegiz-cd` mémorise toujours l'état en service avant une livraison**, même si le digest ne change pas : `revenir` ramène exactement ce qui tournait juste avant.
- **Le digest vient de `sha-<commit>`, jamais d'un tag mobile** : cet alias n'existe que si la CI du commit a réussi tests et analyses, et il n'est jamais republié.
- **Paquet GHCR public** : le VPS télécharge l'image sans jeton ; aucun identifiant GitHub n'est stocké sur le serveur.
- **Dépôt `Portfolio`, image `portfolio`** : le dépôt s'appelle `ariane-de-guise/Portfolio`, mais GHCR exige des minuscules, d'où `ghcr.io/ariane-de-guise/portfolio` (la CI dérive le nom avec `${GITHUB_REPOSITORY,,}`). GitHub ignore la casse : `depot=ariane-de-guise/portfolio` dans `adegiz-cd` et le nom Composer en minuscules restent valides.
- **Les scripts de `deploy/` n'ont pas de commentaires non plus** : la documentation est dans `docs/deploiement.md`.

Image Docker :

- **FrankenPHP** (`dunglas/frankenphp`, Alpine) : PHP et le serveur web dans un seul conteneur, sur le port 8080 en HTTP. Le HTTPS est géré par le reverse proxy du VPS, pas par l'image.
- **Images de base épinglées par tag et digest** : Dependabot (écosystème `docker`) propose les mises à jour des deux ensemble.
- **Utilisateur `adegiz` (UID 10001), jamais root** : `setcap -r` retire à FrankenPHP la capacité d'écouter sous le port 1024, inutile sur 8080.
- **Aucun `config:cache` dans l'image** : la configuration dépend des variables d'environnement fournies au démarrage ; la mettre en cache à la construction figerait des valeurs vides.
- **Trivy bloque les vulnérabilités critiques seulement**, comme Chatvardage. Les vulnérabilités élevées sans correctif (par exemple dans le binaire Go de FrankenPHP) restent visibles dans le journal sans bloquer.
- **Sortie du scan de secrets jamais affichée** : elle contiendrait le secret trouvé ; seul le nombre est publié.
- **Publication sur GHCR seulement depuis `main` et les tags `v*`** : `sha-<commit>` à chaque push sur `main`, plus `v<x.y.z>` sur un tag. Les PR et `develop` construisent et analysent l'image sans la publier.
- **`sha-<commit>` n'est jamais republié** (revue de la PR #3) : un build Docker n'est pas reproductible. Si l'alias existe déjà (tag de version posé sur un commit de `main`, ou relance d'un run), le job réanalyse son digest avec Trivy et le réutilise ; `v<x.y.z>` est créé à partir de ce digest, et le job échoue si le push du tag de version donne un autre digest. Seule une réponse « introuvable » du registre fait construire un nouvel alias ; toute autre erreur arrête la publication. Le job `image` est sérialisé par commit (`concurrency: image-<sha>`), pour que le run de `main` et celui d'un tag posé juste après ne publient pas en même temps. GitHub ne garde qu'un run en attente par groupe : si un troisième run du même commit arrive pendant qu'un autre attend (par exemple une relance), celui qui attendait est annulé et apparaît comme tel dans Actions ; le relancer suffit.
- **Un tag de version doit viser un commit de `main` et suivre `v<x.y.z>`** : sinon le job `image` échoue avant toute construction, et rien n'est publié.
- **Connexion GHCR dans un `DOCKER_CONFIG` temporaire** : le jeton n'est jamais écrit dans la configuration Docker par défaut du runner.
