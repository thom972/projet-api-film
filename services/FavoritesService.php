<?php

declare(strict_types=1);

class FavoritesService
{
    public static function list(): array
    {
        self::ensureStorageExists();
        $contents = file_get_contents(FAVORITES_FILE);

        if ($contents === false || trim($contents) === '') {
            return [];
        }

        $decoded = json_decode($contents, true);
        return is_array($decoded) ? $decoded : [];
    }

    public static function add(array $payload): array
    {
        if (!isset($payload['id']) || !isset($payload['title'])) {
            throw new InvalidArgumentException('Champs requis: id, title');
        }

        $id = is_int($payload['id']) || ctype_digit((string) $payload['id'])
            ? (int) $payload['id']
            : null;
        $title = trim((string) $payload['title']);

        if ($id === null || $id <= 0) {
            throw new InvalidArgumentException('Le champ id doit etre un entier positif');
        }

        if ($title === '') {
            throw new InvalidArgumentException('Le champ title ne peut pas etre vide');
        }

        $favorite = [
            'id' => $id,
            'title' => $title,
            'poster_path' => isset($payload['poster_path']) ? (string) $payload['poster_path'] : null,
            'added_at' => date('c'),
        ];

        $favorites = self::list();
        foreach ($favorites as $existing) {
            if (isset($existing['id']) && (string) $existing['id'] === (string) $favorite['id']) {
                throw new InvalidArgumentException('Ce film est deja en favoris');
            }
        }

        $favorites[] = $favorite;
        $written = file_put_contents(
            FAVORITES_FILE,
            json_encode($favorites, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            LOCK_EX
        );

        if ($written === false) {
            throw new RuntimeException('Impossible de sauvegarder les favoris');
        }

        return $favorite;
    }

    public static function removeById(string $id): array
    {
        $id = trim($id);
        if ($id === '' || !ctype_digit($id)) {
            throw new InvalidArgumentException('ID de film invalide');
        }

        $targetId = (int) $id;
        $favorites = self::list();
        $filtered = [];
        $removed = null;

        foreach ($favorites as $favorite) {
            $favoriteId = isset($favorite['id']) ? (int) $favorite['id'] : null;
            if ($favoriteId === $targetId && $removed === null) {
                $removed = $favorite;
                continue;
            }

            $filtered[] = $favorite;
        }

        if ($removed === null) {
            throw new InvalidArgumentException('Favori introuvable');
        }

        $written = file_put_contents(
            FAVORITES_FILE,
            json_encode($filtered, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            LOCK_EX
        );

        if ($written === false) {
            throw new RuntimeException('Impossible de sauvegarder les favoris');
        }

        return $removed;
    }

    private static function ensureStorageExists(): void
    {
        $directory = dirname(FAVORITES_FILE);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Impossible de creer le dossier de stockage');
        }

        if (!file_exists(FAVORITES_FILE)) {
            $written = file_put_contents(FAVORITES_FILE, "[]\n", LOCK_EX);
            if ($written === false) {
                throw new RuntimeException('Impossible d initialiser le fichier de favoris');
            }
        }
    }
}
