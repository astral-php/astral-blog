# astral-blog

Application **blog complet** pour [Astral](https://github.com/astral-php) — basée sur le starter + métier blog.

Articles, catégories, tags, commentaires modérés, auth, admin utilisateurs.  
UI : **Nova Design Premium × orange** (canvas pale, CDN jsDelivr — pas de `nova:publish`).

[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Version](https://img.shields.io/badge/version-2.1.1-blue)](./CHANGELOG.md)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](./LICENSE)
[![Tests](https://img.shields.io/badge/tests-PHPUnit-9933CC)](./phpunit.xml)

> Écosystème : [Astral MVC](https://github.com/astral-php/astral) · [Packagist astral-php](https://packagist.org/packages/astral-php/).  
> App `create-project` — pas un package `require`.

## Installation

### Option A — base démo (rendu réaliste)

Inclut admin, 4 catégories, 6 articles publiés, tags et 1 commentaire approuvé.

```bash
composer create-project astral-php/astral-blog:^2.1 mon-blog
cd mon-blog
cp .env.example .env
cp database/demo.sqlite database/blog.sqlite
php -S 127.0.0.1:8083 -t public public/router.php
```

Connexion admin démo :

| Champ | Valeur |
|-------|--------|
| E-mail | `admin@astral.local` |
| Mot de passe | `password` |

> La démo est versionnée (`database/demo.sqlite`). Pour la régénérer : `php database/build-demo.php`.

### Option B — base vide

Schéma seulement : premier compte via `/register`, puis contenu depuis l’admin.

```bash
composer create-project astral-php/astral-blog:^2.1 mon-blog
cd mon-blog
cp .env.example .env
# s’assurer que database/blog.sqlite n’existe pas (ou le supprimer)
php bin/console migrate
php -S 127.0.0.1:8083 -t public public/router.php
```

Ouvrir http://127.0.0.1:8083 → **Créer le compte admin** (`/register`) → publier via `/admin/blog/posts`.

## En local (workspace)

```bash
cd D:\laragon\www\astral-blog
composer install
cp .env.example .env
cp database/demo.sqlite database/blog.sqlite   # ou : php bin/console migrate
composer run serve
```

Nova : `public/assets/nova/nova-config.js` + `nova-boot.js` · `source: 'cdn'` · css/icons `@1.5.0` / `@1.0.0`.

## Contenu

| Élément | Statut |
|---------|--------|
| Base starter (auth, admin users, layout) | ✅ |
| Front `/blog` (liste, recherche, catégories, tags) | ✅ |
| Article + commentaires publics (modération) | ✅ |
| Admin articles / catégories / tags / commentaires | ✅ |
| Migrations SQLite / MySQL | ✅ |
| `database/demo.sqlite` (aperçu maquette) | ✅ |
| `astral-php/astral-core` ^2.2 + `astral-nova-design` ^1.2 | ✅ |
| `astral-php/astral-form` (admin formulaires) | ✅ |

## Routes principales

| Route | Description |
|-------|-------------|
| `/` | Accueil |
| `/blog` | Journal (+ recherche `?q=`) |
| `/blog/{slug}` | Article + commentaires |
| `/blog/category/{slug}` · `/blog/tag/{slug}` | Filtres |
| `/admin/blog/*` | Admin contenu |
| `/login` · `/register` | Auth |

## Configuration

```env
APP_NAME="Astral Blog"
APP_VERSION=2.1.1
AUTH_REGISTRATION=direct   # ou confirm
DB_DRIVER=sqlite
DB_DATABASE=database/blog.sqlite
```

## Licence

MIT
