# Projet API Film (PHP)

API REST simple en PHP pour recuperer des films depuis TMDB et gerer des favoris.

## Prerequis

- PHP 8.0+
- Une cle API TMDB

## Installation

1. Configurer la cle TMDB (fichier `.env`):

```env
TMDB_API_KEY=votre_cle_tmdb
```

Alternative terminal:

```bash
export TMDB_API_KEY="votre_cle_tmdb"
```

2. Lancer le serveur local:

```bash
php -S localhost:8000
```

3. Ouvrir:

`http://localhost:8000`

Interface web:

`http://localhost:8000/app`

## Routes disponibles

- `GET /`
  - healthcheck + liste des routes
- `GET /app`
  - interface web pour naviguer dans les films et les favoris
- `GET /movies?type=popular`
  - types autorises: `popular`, `top_rated`, `upcoming`, `now_playing`
- `GET /favorites`
  - liste des favoris stockes dans `storage/favorites.json`
- `POST /favorites`
  - ajoute un favori
- `DELETE /favorites/{id}`
  - supprime un favori par son `id`

## Exemples de requetes

### Recuperer les films populaires

```bash
curl "http://localhost:8000/movies?type=popular"
```

### Ajouter un favori

```bash
curl -X POST "http://localhost:8000/favorites" \
  -H "Content-Type: application/json" \
  -d '{"id": 550, "title": "Fight Club", "poster_path": "/pB8BM7pdSp6B6Ih7QZ4DrQ3PmJK.jpg"}'
```

### Lire les favoris

```bash
curl "http://localhost:8000/favorites"
```

### Supprimer un favori

```bash
curl -X DELETE "http://localhost:8000/favorites/550"
```

## Tests Postman

- Collection: `postman/Projet_API_Film.postman_collection.json`
- Environnement: `postman/Projet_API_Film.postman_environment.json`

### Captures

1. `GET /movies?type=popular` (200 OK)
![GET movies popular](docs/images/postman-get-movies-popular.png)

2. `POST /favorites` (201 Created)
![POST favorites created](docs/images/postman-post-favorites-201.png)

3. `GET /favorites` (200 OK)
![GET favorites ok](docs/images/postman-get-favorites-200.png)

4. `DELETE /favorites/550` (200 OK)
![DELETE favorite 550 ok](docs/images/postman-delete-favorite-550-200.png)

## Structure

```text
.
├── index.php
├── config/
│   └── config.php
├── controllers/
│   ├── FavoriteController.php
│   └── MovieController.php
├── helpers/
│   └── Response.php
├── services/
│   ├── FavoritesService.php
│   └── TMDBService.php
└── storage/
    └── favorites.json
```
