<?php

declare(strict_types=1);

function loadEnvFile(string $path): void
{
    if (!file_exists($path) || !is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }

        $key = trim($parts[0]);
        $value = trim($parts[1]);
        $value = trim($value, "\"'");

        if ($key === '') {
            continue;
        }

        $_ENV[$key] = $value;
        putenv($key . '=' . $value);
    }
}

loadEnvFile(__DIR__ . '/../.env');

define('TMDB_API_KEY', getenv('TMDB_API_KEY') ?: 'VOTRE_CLE_API');
define('TMDB_BASE_URL', 'https://api.themoviedb.org/3');
define('TMDB_LANGUAGE', 'fr-FR');
define('FAVORITES_FILE', __DIR__ . '/../storage/favorites.json');
