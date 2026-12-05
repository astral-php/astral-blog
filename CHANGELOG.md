# Journal des modifications

## [2.1.1] — 2026-12-05

### Modifié

- `astral-nova-design:^1.2` (css `^1.5` · template `^1.2` · icons `^1.0`)
- Nova **Premium** × orange · canvas pale via `nova-config.js` + `nova-boot.js` (**CDN**)
- Suppression de `composer nova:publish` / `post-update-cmd` (aligné starter CDN)
- Layouts `main` / `admin` / `auth` / `marketing` : `data-nova-univers="premium"`
- Accueil : bandeaux cartes soft (plus de dégradés saturés) · fond page pale (`--nova-background`)

## [2.1.0] — 2026-11-15

### Ajouté

- **Nova Design** : `astral-nova-design:^1.1` + `astral-core:^2.2` + `astral-form:^0.2`
- `composer nova:publish` → `public/assets/nova/` (obsolète depuis 2.1.1)
- `public/assets/css/blog.css` — composition métier (tokens orange)
- `database/demo.sqlite` + `database/build-demo.php` (aperçu maquette)
- Layouts template-nova (`admin`, `auth`, `marketing`) + partials navigation

### Modifié

- UI 100 % Nova orange (maquette journal) — plus de Tailwind CDN
- Accueil : hero, à la une, catégories + CTA sur une ligne
- Front blog (liste, article, catégorie, tag, fil d’Ariane, commentaires)
- Admin blog + utilisateurs + profil (classes Nova / blog.css)
- Navigation responsive (hamburger) + barre admin une ligne
- Pagination Nova

### Notes

- News site reportée en fin de vague migrations apps (feuille 2.2).
- Admin démo : `admin@astral.local` / `password` (via `demo.sqlite`).

## [2.0.2] — 2026-10-31

### Corrigé

- Dépendance **astral-core 2.1.2** — restaure `bin/console`.

## [2.0.1] — 2026-10-31

### Modifié

- UI **nova-orange** (tokens + Tailwind `ember` ; plus le vert starter)

## [2.0.0] — 2026-10-31

### Breaking

- PHP minimum : **`^8.3`**
- `astral-php/astral-core` **^2.1**
- `Role::ADMIN` / `USER` / `GUEST` → enum `Role::Admin` / `User` / `Guest`

### Notes

- Feuille 2.1 **P4**. Guide core : [UPGRADE-2.1](https://github.com/astral-php/astral-core/blob/main/UPGRADE-2.1.md) · hub [UPGRADE-2.0](https://github.com/astral-php/astral/blob/main/UPGRADE-2.0.md) pour Role.

## [1.0.2] — 2026-10-08

### Ajouté

- Suite PHPUnit : smokes HTTP (`tests/Http`) — home, `/blog`, auth, admin (migrations auto en test).
- Dépendance `astral-php/astral-core:^1.2.4`.

## [1.0.1] — 2026-10-04

### Ajouté

- `.htaccess` racine : redirection Apache vers `public/` (déploiement mutualisé / OVH, comme Astral MVC).
- `public/.htaccess` : `Options -Indexes` + flag `QSA`.

## [1.0.0] — 2026-09-29

### Ajouté

- Application **astral-blog 1.0** (`type: project`) basée sur **astral-starter**.
- Front : `/blog`, recherche, catégories, tags, article, commentaires publics.
- Admin : CRUD articles / catégories / tags + modération commentaires.
- Auth / admin utilisateurs hérités du starter.
- Migrations blog + users ; UI Fraunces / DM Sans (accent vert).

### Note

- L’ancien package bibliothèque MVP 0.3 est archivé en `astral-blog-legacy-0.3/`.
- Publication GitHub / Packagist : à venir.
