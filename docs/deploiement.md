# Déploiement

Le site tourne sur un VPS OVH (VPS-2, Ubuntu 24.04). Nginx reçoit le trafic HTTPS et le transmet au conteneur de l'application, lié à `127.0.0.1:8080`.

```text
Visiteur ──HTTPS──► Nginx (Let's Encrypt) ──HTTP──► 127.0.0.1:8080 ──► conteneur adegiz (FrankenPHP)
```

Les fichiers utilisés sur le VPS sont dans [`deploy/`](../deploy) :

| Fichier                                                      | Rôle                                                                                        |
| ------------------------------------------------------------ | ------------------------------------------------------------------------------------------- |
| [`preparer-vps.sh`](../deploy/preparer-vps.sh)               | Préparation unique du VPS : mises à jour, SSH sans mot de passe, pare-feu, Docker, Nginx    |
| [`nginx/adegiz.conf`](../deploy/nginx/adegiz.conf)           | Site Nginx de `adegiz.com` et `www.adegiz.com` ; Certbot y ajoute le HTTPS                  |
| [`docker-compose.yml`](../deploy/docker-compose.yml)         | Conteneur de production : image GHCR par digest, `storage/` dans un volume, aucune capacité |
| [`env.production.example`](../deploy/env.production.example) | Modèle du `.env` de production, sans secret                                                 |

Les commandes ci-dessous se lancent dans WSL sur le poste (`poste$`) ou sur le VPS (`vps$`). Remplacer `<IP>` par l'adresse IPv4 du VPS, visible dans l'espace client OVH.

## 1. Accès SSH sans mot de passe

OVH crée le compte `ubuntu` et envoie son mot de passe temporaire par courriel. Il ne sert qu'une fois : après cette section, seules les clés SSH sont acceptées.

1. Vérifier qu'une clé existe sur le poste, sinon la créer :

    ```bash
    poste$ ls ~/.ssh/id_ed25519.pub || ssh-keygen -t ed25519 -C "poste-ariane"
    ```

2. Première connexion avec le mot de passe du courriel. Ubuntu peut exiger de le changer : choisir un mot de passe fort, il ne servira plus pour SSH.

    ```bash
    poste$ ssh ubuntu@<IP>
    vps$ exit
    ```

3. Copier la clé publique sur le VPS, puis vérifier que la connexion ne demande plus de mot de passe :

    ```bash
    poste$ ssh-copy-id -i ~/.ssh/id_ed25519.pub ubuntu@<IP>
    poste$ ssh ubuntu@<IP>
    ```

4. Facultatif, un raccourci dans `~/.ssh/config` du poste, pour taper `ssh adegiz` :

    ```text
    Host adegiz
        HostName <IP>
        User ubuntu
        IdentityFile ~/.ssh/id_ed25519
    ```

Les mots de passe sont désactivés à l'étape 3, par le script, qui refuse de le faire tant qu'aucune clé n'est installée.

## 2. DNS

Chez le registraire de `adegiz.com`, ajouter :

| Type   | Nom   | Valeur                                      |
| ------ | ----- | ------------------------------------------- |
| `A`    | `@`   | `<IP>`                                      |
| `A`    | `www` | `<IP>`                                      |
| `AAAA` | `@`   | IPv6 du VPS (facultatif, si OVH en fournit) |
| `AAAA` | `www` | IPv6 du VPS (facultatif)                    |

Ne pas toucher aux enregistrements `MX` et `TXT` : ils servent au courriel. Supprimer un ancien `A` ou `CNAME` sur `@` ou `www` qui pointerait ailleurs (page de parking du registraire). La propagation prend de quelques minutes à quelques heures :

```bash
poste$ dig +short adegiz.com
poste$ dig +short www.adegiz.com
```

Les deux doivent répondre `<IP>` avant la section 4.

## 3. Préparer le VPS

Télécharger le script, le lire, puis le lancer :

```bash
vps$ curl -fsSLO https://raw.githubusercontent.com/ariane-de-guise/adegiz/develop/deploy/preparer-vps.sh
vps$ less preparer-vps.sh
vps$ sudo bash preparer-vps.sh
```

Le script :

- met le système à jour et active les mises à jour de sécurité automatiques ;
- désactive la connexion SSH par mot de passe et celle de `root` (`/etc/ssh/sshd_config.d/00-adegiz.conf`, lu avant le `50-cloud-init.conf` d'OVH) ;
- n'ouvre que SSH, 80 et 443 avec `ufw` ;
- installe fail2ban, Docker Engine et Compose (dépôt officiel de Docker), Nginx et Certbot ;
- ajoute `ubuntu` au groupe `docker` et crée `/srv/adegiz`.

**Avant de fermer la session**, ouvrir un deuxième terminal et vérifier que la clé fonctionne toujours, puis que le mot de passe est refusé :

```bash
poste$ ssh ubuntu@<IP>
poste$ ssh -o PubkeyAuthentication=no ubuntu@<IP>
```

La seconde commande doit répondre `Permission denied (publickey)`. Se déconnecter puis se reconnecter pour que le groupe `docker` s'applique, et vérifier :

```bash
vps$ docker run --rm hello-world
vps$ sudo ufw status
```

## 4. Nginx et HTTPS

Installer le site Nginx et retirer celui par défaut :

```bash
vps$ sudo curl -fsSL https://raw.githubusercontent.com/ariane-de-guise/adegiz/develop/deploy/nginx/adegiz.conf -o /etc/nginx/sites-available/adegiz.conf
vps$ sudo ln -s /etc/nginx/sites-available/adegiz.conf /etc/nginx/sites-enabled/adegiz.conf
vps$ sudo rm /etc/nginx/sites-enabled/default
vps$ sudo nginx -t && sudo systemctl reload nginx
```

Une fois le DNS propagé (section 2), obtenir le certificat. Certbot ajoute le HTTPS et la redirection de HTTP vers HTTPS dans `adegiz.conf`, puis renouvelle le certificat automatiquement :

```bash
vps$ sudo certbot --nginx -d adegiz.com -d www.adegiz.com --redirect -m ariane@adegiz.com
vps$ sudo certbot renew --dry-run
```

Tant que l'application n'est pas déployée, `https://adegiz.com` répond `502 Bad Gateway` : c'est attendu.

## 5. Fichiers de l'application

```bash
vps$ cd /srv/adegiz
vps$ curl -fsSLO https://raw.githubusercontent.com/ariane-de-guise/adegiz/develop/deploy/docker-compose.yml
vps$ curl -fsSL https://raw.githubusercontent.com/ariane-de-guise/adegiz/develop/deploy/env.production.example -o .env
vps$ chmod 600 .env
vps$ sed -i "s#^APP_KEY=.*#APP_KEY=base64:$(openssl rand -base64 32)#" .env
```

`APP_KEY` est généré sur le VPS et n'en sort jamais. `ADEGIZ_IMAGE` reste vide : le CD (étape suivante) le remplit avec le digest de l'image à livrer, puis démarre le conteneur.

## Points de contrôle

- Le conteneur n'écoute que sur `127.0.0.1:8080` : Docker contourne `ufw` pour les ports publiés, il ne faut donc jamais publier un port sur toutes les interfaces.
- `SESSION_SECURE_COOKIE=true` et `trustProxies` : Laravel fait confiance aux en-têtes `X-Forwarded-*` de Nginx, pour générer des liens en HTTPS. Seul Nginx peut joindre le port 8080.
- Le volume Docker `adegiz_storage` conserve `storage/` (journaux de Laravel, sessions, cache) d'un déploiement à l'autre.
