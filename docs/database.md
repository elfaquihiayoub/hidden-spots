# Database

MySQL / MariaDB, `utf8mb4`, InnoDB. The full creation script — including seed
categories — is [`database/schema.sql`](../database/schema.sql). The design
was modelled with Merise (MCD → MLD → MPD); see the diagrams in
[`docs/uml/`](uml/).

## Tables

### `users`
Registered accounts.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | INT PK, auto-increment | |
| `username` | VARCHAR(25) | |
| `email` | VARCHAR(60) | UNIQUE, used to sign in |
| `password` | VARCHAR(255) | `password_hash()` value, never plain text |
| `birthday` | DATETIME | nullable, reserved for profile completion |
| `created_at` | TIMESTAMP | default `CURRENT_TIMESTAMP` |

### `categories`
Place categories. Seeded with: Nature, Cafe, Food, Culture, Adventure,
Relaxing, Studying, Romantic.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | INT PK, auto-increment | |
| `name` | VARCHAR(30) | UNIQUE |

### `places`
One hidden spot published by a user.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | INT PK, auto-increment | |
| `user_id` | INT FK → `users.id` | `ON DELETE CASCADE` |
| `category_id` | INT FK → `categories.id` | `ON DELETE RESTRICT` |
| `name` | VARCHAR(50) | |
| `description` | TEXT | nullable |
| `location_name` | VARCHAR(200) | human-readable location |
| `latitude` | DECIMAL(10,8) | nullable |
| `longitude` | DECIMAL(11,8) | nullable |
| `created_at` | TIMESTAMP | default `CURRENT_TIMESTAMP` |

### `place_images`
Photos of a place. The files themselves live in `/uploads/`; only the
relative path (e.g. `uploads/1781550308_0_photo.jpg`) is stored.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | INT PK, auto-increment | |
| `place_id` | INT FK → `places.id` | `ON DELETE CASCADE` |
| `image_path` | VARCHAR(255) | |

### `reviews`
One review per user per place (enforced by the unique key); saving again
updates the existing review.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | INT PK, auto-increment | |
| `user_id` | INT FK → `users.id` | `ON DELETE CASCADE` |
| `place_id` | INT FK → `places.id` | `ON DELETE CASCADE` |
| `rating` | INT | `CHECK (rating BETWEEN 1 AND 5)` |
| `comment` | TEXT | nullable |
| `created_at` | TIMESTAMP | default `CURRENT_TIMESTAMP` |
| | | UNIQUE (`user_id`, `place_id`) |

### `favorites`
Places a user saved.

| Column | Type | Notes |
| --- | --- | --- |
| `id` | INT PK, auto-increment | |
| `user_id` | INT FK → `users.id` | `ON DELETE CASCADE` |
| `place_id` | INT FK → `places.id` | `ON DELETE CASCADE` |
| | | UNIQUE (`user_id`, `place_id`) |

## Relationships

```text
users ──1:N── places ──1:N── place_images
  │             │
  │             ├──N:1── categories
  │             │
  ├──1:N── reviews ──N:1── places
  └──1:N── favorites ──N:1── places
```

Deleting a user cascades to their places, reviews and favorites; deleting a
place cascades to its images, reviews and favorites. A category that still
has places cannot be deleted (`RESTRICT`).

## Which class uses which table

| Class | Tables |
| --- | --- |
| `classes/user.php` (`User`) | `users` |
| `classes/Place.php` (`Place`) | `places`, `categories`, `place_images` (+ joins for author/category/first image, average rating subquery) |
| `classes/Review.php` (`Review`) | `reviews` (+ join `users` for reviewer name) |
| `classes/favorite.php` (`Favorite`) | `favorites` (+ join `places`, `place_images`) |
