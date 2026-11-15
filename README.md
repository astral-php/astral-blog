# astral-blog

Application **blog complet** pour [Astral](https://github.com/astral-php) — basée sur le starter + métier blog.

Articles, catégories, tags, commentaires modérés, auth, admin utilisateurs.  
UI : **Nova Design orange** (maquette journal).

[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Version](https://img.shields.io/badge/version-2.1.0-blue)](./CHANGELOG.md)

> Écosystème : [Astral MVC](https://github.com/astral-php/astral) · [Packagist astral-php](https://packagist.org/packages/astral-php/).
> App `create-project` — pas un package `require`.

## Installation

### Option A — base démo (rendu réaliste)

Inclut admin, 4 catégories, 6 articles publiés, tags et 1 commentaire approuvé.

```bash
composer create-project astral-php/astral-blog:^2.1 mon-blog
cd mon-blog
cp .env.example .env
composer nova:publish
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
composer nova:publish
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
composer nova:publish
composer run serve
```

## Contenu

| Élément | Statut |
|---------|--------|
| Base starter (auth, admin users, layout) | ✅ |
| Front `/blog` (liste, recherche, catégories, tags) | ✅ |
| Article + commentaires publics (modération) | ✅ |
| Admin articles / catégories / tags / commentaires | ✅ |
| Migrations SQLite / MySQL | ✅ |
| `database/demo.sqlite` (aperçu maquette) | ✅ |
| `astral-php/astral-core` ^2.2 + Nova Design orange | ✅ |
| `astral-php/astral-form` (admin formulaires) | ✅ |

## Routes principales

| Route | Description |
|-------|-------------|
| `/` | Accueil + derniers articles |
| `/blog` | Liste + recherche `?q=` |
| `/blog/:slug` | Article + commentaires |
| `/blog/category/:slug` | Filtre catégorie |
| `/blog/tag/:slug` | Filtre tag |
| `/admin/blog/posts` | CRUD articles (admin) |
| `/admin/blog/categories` | CRUD catégories |
| `/admin/blog/tags` | CRUD tags |
| `/admin/blog/comments` | Modération commentaires |

## Configuration

```env
APP_NAME="Astral Blog"
AUTH_REGISTRATION=direct   # ou confirm
DB_DRIVER=sqlite
DB_DATABASE=database/blog.sqlite
```

## Licence

MIT
