# WP Init Theme
 
Un WordPress avec mon propre thème, déployé automatiquement par GitHub Actions à chaque push sur `main`, et suivi par Matomo sur un deuxième serveur. L'administration des serveurs passe par Tailscale.
 
Site : https://wp-172-239-7-248.nip.io
 
## Architecture
 
```
  GitHub (ce dépôt)
     │  git push sur main
     ▼
  GitHub Actions ── le runner rejoint mon réseau Tailscale (machine éphémère)
     │  SSH avec une clé dédiée, à travers Tailscale
     ▼
  SERVEUR 1 (application)                 SERVEUR 2 (outils)
  ┌──────────────────────────────┐        ┌──────────────────────────────┐
  │ Caddy (80 / 443, HTTPS)      │        │ Caddy (80 / 443, HTTPS)      │
  │  └─ WordPress + mon thème    │ visites│  └─ Matomo (suivi seulement) │
  │      MariaDB (réseau interne)│ ─────► │      MariaDB (réseau interne)│
  └──────────────────────────────┘        └──────────────────────────────┘
                                           interface de Matomo : seulement
                                           via Tailscale (tailscale serve)
```
 
Sur les deux serveurs, seul Caddy écoute sur les ports 80 et 443, les bases de données ne sont pas exposées. Le SSH n'est joignable que par l'interface Tailscale.
 
## Contenu du dépôt
 
À la racine, le `Dockerfile`, le `docker-compose.yml` et le `Caddyfile` du serveur 1, le dossier `theme/`, la pipeline dans `.github/workflows/` et un `.env.example`. Le dossier `server2/` contient le `docker-compose.yml`, le `Caddyfile` et le `.env.example` de Matomo.
 
## Déploiement du serveur 1
 
Je modifie le thème, je commit, je push sur `main`. La pipeline :
 
1. rejoint mon réseau Tailscale, avec un client OAuth limité à un tag qui ne peut joindre que les serveurs ;
2. envoie par SSH le `Dockerfile`, le `docker-compose.yml`, le `Caddyfile` et le thème sur le serveur (jamais le `.env`) ;
3. lance `docker compose up -d --build -V`, puis redémarre Caddy ;
4. vérifie que le site répond avec un `curl`.
 
## Serveur 2 et Matomo
 
Il n'y a pas de pipeline pour le serveur 2. Je copie le contenu de `server2/` dans `~/matomo` sur le serveur, je crée le `.env` à partir du `.env.example`, puis je lance `docker compose up -d`.
 
Sur le domaine public, Caddy ne laisse passer que les fichiers de suivi de Matomo (`matomo.js` et `matomo.php`), le reste renvoie un 403. L'interface de Matomo est publiée avec `tailscale serve` et n'est accessible que depuis mon réseau Tailscale, sur `https://linode-matomo.<réseau>.ts.net:8443`.
 
Le code de suivi est dans le `functions.php` du thème, accroché au hook `wp_footer`, donc il est déployé par la pipeline du serveur 1.
 
## Secrets GitHub
 
Noms uniquement : `SSH_HOST_TS`, `SSH_PORT`, `SSH_USER`, `SSH_PRIVATE_KEY`, `SSH_KNOWN_HOSTS_TS`, `SITE_URL`, `TS_OAUTH_CLIENT_ID`, `TS_OAUTH_SECRET`.
 
Les mots de passe et les domaines sont dans un `.env` créé sur chaque serveur (modèle : `.env.example`).
 
## Sécurité
 
- SSH par clé uniquement, utilisateur de déploiement dédié, pare-feu actif, et port SSH réservé à l'interface Tailscale.
- Les règles Tailscale empêchent les serveurs de joindre mes autres machines, et le runner ne peut atteindre que les serveurs.
- WordPress : `xmlrpc.php` renvoie un 403, `wp-login.php` et `wp-admin` demandent un mot de passe Caddy en plus de celui de WordPress.
 
