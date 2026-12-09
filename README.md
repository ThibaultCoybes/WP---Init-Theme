# WP Init Theme

Site : https://wp-172-239-7-248.nip.io

## Architecture

```
  GitHub (ce dépôt)
     │  git push sur main
     ▼
  GitHub Actions
     │  SSH avec une clé dédiée
     ▼
  SERVEUR 1 (application)
  ┌─────────────────────────────────────┐
  │ Caddy (80 / 443, HTTPS)             │
  │  └─ WordPress + mon thème           │
  │      MariaDB (réseau interne)       │
  └─────────────────────────────────────┘

```

## Déploiement

Je modifie le thème, je commit, je push sur `main`. La pipeline :

1. envoie par SSH le `Dockerfile`, le `docker-compose.yml`, le `Caddyfile` et le thème sur le serveur ;
2. lance `docker compose up -d --build -V`, puis redémarre Caddy ;
3. vérifie que le site répond avec un `curl`.

## Secrets GitHub

Noms uniquement : `SSH_HOST`, `SSH_PORT`, `SSH_USER`, `SSH_PRIVATE_KEY`, `SSH_KNOWN_HOSTS`, `SITE_URL`.

Les mots de passe et le domaine sont dans un `.env` créé sur le serveur (modèle : `.env.example`).
