<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Dao\CategoryDao;
use App\Dao\PostDao;
use App\Dao\UserDao;
use App\Models\Category;
use Controller\AbstractController;
use Core\Http\Response;
use Core\View;

/**
 * Accueil Astral Blog — maquette Nova orange.
 */
final class HomeController extends AbstractController
{
    public function __construct(
        View $view,
        private UserDao $userDao,
        private PostDao $postDao,
        private CategoryDao $categoryDao,
        private string $version = '2.0.0',
        private string $githubUrl = 'https://github.com/astral-php/astral-blog',
        private string $websiteUrl = 'https://astral-php.dev',
    ) {
        parent::__construct($view);
    }

    public function index(): Response
    {
        $latest = $this->postDao->paginatePublished(1, 3);
        /** @var list<Category> $categories */
        $categories = $this->categoryDao->findAll('name', 'ASC');

        $categoriesById = [];
        $categoryCounts = [];
        foreach ($categories as $category) {
            $categoriesById[$category->id] = $category;
            $categoryCounts[$category->id] = $this->postDao->paginatePublishedByCategory($category->id, 1, 1)['total'];
        }

        return $this->render('home/index', [
            'title'           => 'Astral Blog',
            'version'         => $this->version,
            'hasUsers'        => $this->userDao->count() > 0,
            'posts'           => $latest['data'],
            'categories'      => array_slice($categories, 0, 4),
            'categoriesById'  => $categoriesById,
            'categoryCounts'  => $categoryCounts,
            'githubUrl'       => $this->githubUrl,
            'websiteUrl'      => $this->websiteUrl,
            'navActive'       => 'home',
        ]);
    }
}
