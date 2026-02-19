<?php

declare(strict_types=1);

class TMDBService
{
    private const ALLOWED_TYPES = [
        'popular',
        'top_rated',
        'upcoming',
        'now_playing',
    ];

    public static function getMovies(string $type): array
    {
        $type = trim($type);
        if (!in_array($type, self::ALLOWED_TYPES, true)) {
            throw new InvalidArgumentException(
                'Type invalide. Valeurs autorisees: ' . implode(', ', self::ALLOWED_TYPES)
            );
        }

        if (TMDB_API_KEY === '' || TMDB_API_KEY === 'VOTRE_CLE_API') {
            throw new RuntimeException('TMDB_API_KEY non configuree');
        }

        $url = sprintf(
            '%s/movie/%s?api_key=%s&language=%s',
            TMDB_BASE_URL,
            $type,
            urlencode(TMDB_API_KEY),
            urlencode(TMDB_LANGUAGE)
        );

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 10,
                'ignore_errors' => true,
            ],
        ]);

        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new RuntimeException(
                'Impossible de contacter TMDB (verifie la connexion reseau, SSL, et allow_url_fopen)'
            );
        }

        $statusCode = self::extractStatusCode($http_response_header ?? []);
        if ($statusCode < 200 || $statusCode >= 300) {
            $tmdbError = self::extractTmdbErrorMessage($body);
            if ($tmdbError !== null) {
                throw new RuntimeException("TMDB HTTP $statusCode: $tmdbError");
            }

            throw new RuntimeException("TMDB a repondu avec le code HTTP $statusCode");
        }

        $decoded = json_decode($body, true);
        if (!is_array($decoded)) {
            throw new RuntimeException('Reponse TMDB invalide');
        }

        return $decoded;
    }

    private static function extractStatusCode(array $headers): int
    {
        if (!isset($headers[0])) {
            return 500;
        }

        if (preg_match('/\s(\d{3})\s/', $headers[0], $matches) === 1) {
            return (int) $matches[1];
        }

        return 500;
    }

    private static function extractTmdbErrorMessage(string $body): ?string
    {
        $decoded = json_decode($body, true);
        if (!is_array($decoded)) {
            return null;
        }

        if (isset($decoded['status_message']) && is_string($decoded['status_message'])) {
            return trim($decoded['status_message']);
        }

        if (isset($decoded['success']) && $decoded['success'] === false && isset($decoded['status_code'])) {
            return 'Erreur TMDB (status_code ' . (string) $decoded['status_code'] . ')';
        }

        return null;
    }
}
