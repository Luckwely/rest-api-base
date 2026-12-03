<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/api/categories' => [
            [['_route' => 'category.create', '_format' => 'json', '_controller' => 'App\\Controller\\Api\\Categories\\CreateCategoryController'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'category.index', '_controller' => 'App\\Controller\\Api\\Categories\\ListCategoryController'], null, ['GET' => 0], null, false, false, null],
        ],
        '/api' => [[['_route' => 'home', '_controller' => 'App\\Controller\\Api\\HomeController::index'], null, ['GET' => 0], null, false, false, null]],
        '/api/posts' => [
            [['_route' => 'posts.create', '_format' => 'json', '_controller' => 'App\\Controller\\Api\\Posts\\CreatePostController'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'posts.index', '_controller' => 'App\\Controller\\Api\\Posts\\ListPostController'], null, ['GET' => 0], null, false, false, null],
        ],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_error/(\\d+)(?:\\.([^/]++))?(*:35)'
                .'|/api/(?'
                    .'|categories/([^/]++)(?'
                        .'|(*:72)'
                    .')'
                    .'|posts/([^/]++)(?'
                        .'|(*:97)'
                    .')'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        72 => [
            [['_route' => 'categories.remove', '_controller' => 'App\\Controller\\Api\\Categories\\RemoveCategoryController'], ['id'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'category.show', '_controller' => 'App\\Controller\\Api\\Categories\\ShowCategoryController'], ['id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'category.update', '_controller' => 'App\\Controller\\Api\\Categories\\UpdateCategoryController'], ['id'], ['PUT' => 0], null, false, true, null],
        ],
        97 => [
            [['_route' => 'posts.delete', '_controller' => 'App\\Controller\\Api\\Posts\\DeletePostController'], ['id'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'posts.show', '_controller' => 'App\\Controller\\Api\\Posts\\ShowPostController'], ['id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'posts.update', '_controller' => 'App\\Controller\\Api\\Posts\\UpdatePostController'], ['id'], ['PUT' => 0], null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
