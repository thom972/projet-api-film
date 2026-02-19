<?php

declare(strict_types=1);

require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../services/FavoritesService.php';

class FavoriteController
{
    public static function list(): void
    {
        try {
            $favorites = FavoritesService::list();
            Response::json(200, ['favorites' => $favorites]);
        } catch (RuntimeException $exception) {
            Response::json(500, ['error' => $exception->getMessage()]);
        } catch (Throwable $exception) {
            Response::json(500, ['error' => 'Erreur serveur']);
        }
    }

    public static function create(): void
    {
        try {
            $rawBody = file_get_contents('php://input');
            $payload = json_decode($rawBody ?: '', true);

            if (!is_array($payload)) {
                Response::json(400, ['error' => 'Corps JSON invalide']);
            }

            $favorite = FavoritesService::add($payload);
            Response::json(201, [
                'message' => 'Favori ajoute',
                'favorite' => $favorite,
            ]);
        } catch (InvalidArgumentException $exception) {
            Response::json(400, ['error' => $exception->getMessage()]);
        } catch (RuntimeException $exception) {
            Response::json(500, ['error' => $exception->getMessage()]);
        } catch (Throwable $exception) {
            Response::json(500, ['error' => 'Erreur serveur']);
        }
    }

    public static function delete(string $id): void
    {
        try {
            $removed = FavoritesService::removeById($id);
            Response::json(200, [
                'message' => 'Favori supprime',
                'favorite' => $removed,
            ]);
        } catch (InvalidArgumentException $exception) {
            Response::json(404, ['error' => $exception->getMessage()]);
        } catch (RuntimeException $exception) {
            Response::json(500, ['error' => $exception->getMessage()]);
        } catch (Throwable $exception) {
            Response::json(500, ['error' => 'Erreur serveur']);
        }
    }
}
