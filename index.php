<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helpers/Response.php';
require_once __DIR__ . '/controllers/MovieController.php';
require_once __DIR__ . '/controllers/FavoriteController.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($path === '/' && $method === 'GET') {
    Response::json(200, [
        'message' => 'API Films operationnelle',
        'routes' => [
            'GET /app',
            'GET /movies?type=popular',
            'GET /favorites',
            'POST /favorites',
            'DELETE /favorites/{id}',
        ],
    ]);
}

if ($path === '/app' && $method === 'GET') {
    $uiFile = __DIR__ . '/ui/index.html';
    if (!file_exists($uiFile)) {
        Response::json(500, ['error' => 'Interface introuvable']);
    }

    header('Content-Type: text/html; charset=utf-8');
    readfile($uiFile);
    exit;
}

if ($path === '/movies' && $method === 'GET') {
    $type = isset($_GET['type']) ? (string) $_GET['type'] : 'popular';
    MovieController::list($type);
}

if ($path === '/favorites' && $method === 'GET') {
    FavoriteController::list();
}

if ($path === '/favorites' && $method === 'POST') {
    FavoriteController::create();
}

if (preg_match('#^/favorites/(\d+)$#', $path, $matches) === 1 && $method === 'DELETE') {
    FavoriteController::delete($matches[1]);
}

Response::json(404, ['error' => 'Route inconnue']);
