<?php

declare(strict_types=1);

/**
 * Construit database/demo.sqlite (schéma + données de démo).
 *
 * Usage : php database/build-demo.php
 */

$base = dirname(__DIR__);
require $base . '/vendor/autoload.php';

use Database\Migration\Migrator;

$demoPath = $base . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'demo.sqlite';
if (is_file($demoPath)) {
    unlink($demoPath);
}

$pdo = new PDO('sqlite:' . $demoPath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$pdo->exec('PRAGMA foreign_keys = ON');

$migrator = new Migrator($pdo, $base . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'migrations');
$migrator->run();

$passwordHash = password_hash('password', PASSWORD_DEFAULT);
$now = '2026-10-28 10:00:00';

$pdo->prepare(
    'INSERT INTO users (id, name, email, password, role, email_verified_at, created_at)
     VALUES (1, :name, :email, :password, :role, :verified, :created)'
)->execute([
    'name'     => 'Admin Astral',
    'email'    => 'admin@astral.local',
    'password' => $passwordHash,
    'role'     => 'admin',
    'verified' => $now,
    'created'  => $now,
]);

$categories = [
    [1, 'Développement', 'developpement'],
    [2, 'Architecture', 'architecture'],
    [3, 'Carnet', 'carnet'],
    [4, 'Tutoriels', 'tutoriels'],
];
$catStmt = $pdo->prepare(
    'INSERT INTO blog_categories (id, name, slug, created_at) VALUES (:id, :name, :slug, :created)'
);
foreach ($categories as [$id, $name, $slug]) {
    $catStmt->execute([
        'id'      => $id,
        'name'    => $name,
        'slug'    => $slug,
        'created' => $now,
    ]);
}

$tags = [
    [1, 'PHP', 'php'],
    [2, 'Nova', 'nova'],
    [3, 'CLI', 'cli'],
    [4, 'SQLite', 'sqlite'],
];
$tagStmt = $pdo->prepare(
    'INSERT INTO blog_tags (id, name, slug, created_at) VALUES (:id, :name, :slug, :created)'
);
foreach ($tags as [$id, $name, $slug]) {
    $tagStmt->execute([
        'id'      => $id,
        'name'    => $name,
        'slug'    => $slug,
        'created' => $now,
    ]);
}

$posts = [
    [
        1, 3, 'Notes de route : pourquoi un journal Astral',
        'notes-de-route-journal-astral',
        'Les coulisses d’un micro-framework qui refuse la magie — et ce que ça change au quotidien.',
        "Tenir un journal technique, c’est garder une trace des décisions.\n\nAstral Blog sert d’exemple complet : auth, admin, catégories, tags et commentaires modérés, sans ORM magique.",
        '2026-10-28 09:00:00',
    ],
    [
        2, 1, 'Astral PHP : bien démarrer un nouveau projet',
        'astral-php-bien-demarrer',
        'Du create-project à la première page publiée, le parcours minimal pour lancer une app Astral.',
        "Installez le starter, copiez `.env`, publiez Nova, migrez, puis créez votre premier module.\n\nL’objectif : une base claire, typée, et immédiatement utilisable.",
        '2026-10-27 14:30:00',
    ],
    [
        3, 2, 'Architecture explicite : routes, DI, providers',
        'architecture-explicite-routes-di',
        'Comment organiser contrôleurs, DAO et providers sans facades ni lazy-loading opaque.',
        "Les routes restent déclaratives. Le conteneur reçoit des bindings explicites.\n\nCette discipline rend les apps lisibles pour un humain — et pour un agent de code.",
        '2026-10-26 11:15:00',
    ],
    [
        4, 4, 'Publier une maquette Nova orange en production',
        'publier-maquette-nova-orange',
        'Tokens, assets publiés, composition CSS métier : la checklist avant le tag.',
        "Nova Design fournit les fondations. Chaque app ajoute sa composition (`blog.css`) et sa palette.\n\nAvant publication : UTF-8 sans BOM, smoke PHP, smoke HTTP.",
        '2026-10-25 16:45:00',
    ],
    [
        5, 1, 'CLI Astral : migrate, make:module, cache:clear',
        'cli-astral-migrate-make-module',
        'Les commandes essentielles du bin/console pour itérer vite en local.',
        "Le CLI Astral reste volontairement petit.\n\n`migrate`, `make:module`, `cache:clear` couvrent le quotidien ; le reste se code dans `app/Console`.",
        '2026-10-24 08:20:00',
    ],
    [
        6, 3, 'Hello Astral Blog',
        'hello-astral-blog',
        'Premier article — pour vérifier le parcours public de bout en bout.',
        "Bienvenue sur Astral Blog.\n\nCet article de démo confirme le rendu front, les catégories et les commentaires.",
        '2026-09-29 15:44:51',
    ],
];

$postStmt = $pdo->prepare(
    'INSERT INTO blog_posts
        (id, category_id, title, slug, excerpt, body, status, published_at, created_at, updated_at)
     VALUES
        (:id, :category_id, :title, :slug, :excerpt, :body, :status, :published_at, :created_at, :updated_at)'
);
foreach ($posts as [$id, $categoryId, $title, $slug, $excerpt, $body, $published]) {
    $postStmt->execute([
        'id'           => $id,
        'category_id'  => $categoryId,
        'title'        => $title,
        'slug'         => $slug,
        'excerpt'      => $excerpt,
        'body'         => $body,
        'status'       => 'published',
        'published_at' => $published,
        'created_at'   => $published,
        'updated_at'   => $published,
    ]);
}

$linkStmt = $pdo->prepare('INSERT INTO blog_post_tag (post_id, tag_id) VALUES (:post_id, :tag_id)');
foreach ([
    [1, 2], [1, 1],
    [2, 1], [2, 3],
    [3, 1],
    [4, 2],
    [5, 3], [5, 1],
    [6, 4],
] as [$postId, $tagId]) {
    $linkStmt->execute(['post_id' => $postId, 'tag_id' => $tagId]);
}

$pdo->prepare(
    'INSERT INTO blog_comments (id, post_id, author, email, body, status, created_at)
     VALUES (1, 6, :author, :email, :body, :status, :created)'
)->execute([
    'author'  => 'Lecteur',
    'email'   => 'lecteur@example.com',
    'body'    => 'Bel exemple d’app Astral — clair et sans magie.',
    'status'  => 'approved',
    'created' => '2026-09-30 10:00:00',
]);

echo "OK — {$demoPath}\n";
echo "Admin : admin@astral.local / password\n";
echo "Copie locale : copy database\\demo.sqlite database\\blog.sqlite\n";
