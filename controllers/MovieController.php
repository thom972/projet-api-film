<?php

declare(strict_types=1);

require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../services/TMDBService.php';

class MovieController
{
    public static function list(string $type): void
    {
        try {
            if ($type === '') {
                Response::json(400, ['error' => 'Type manquant']);
            }

            $movies = TMDBService::getMovies($type);
            Response::json(200, $movies);
        } catch (InvalidArgumentException $exception) {
            Response::json(400, ['error' => $exception->getMessage()]);
        } catch (RuntimeException $exception) {
            Response::json(502, ['error' => $exception->getMessage()]);
        } catch (Throwable $exception) {
            Response::json(500, ['error' => 'Erreur serveur']);
        }
    }
}
