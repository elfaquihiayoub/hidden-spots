# Architecture

Hidden Spots Finder is a classic layered PHP application. There is no
framework: each layer has one clear job, which keeps the request flow easy to
follow and debug.

## Layers

| Layer | Folder | Responsibility |
| --- | --- | --- |
| Entry point | `index.php` | Redirects signed-in users to `pages/home.php`, guests to `pages/auth/login.php` |
| Views | `pages/` | Render HTML (Tailwind CSS + Preline UI), read data through classes, never write to the database directly |
| Controllers | `actions/` | Handle every `POST` form and the JSON search endpoint; validate input, check CSRF + session, call classes, then redirect with a flash message (`$_SESSION['success']` / `$_SESSION['error']`) |
| Models | `classes/` | All SQL lives here: `User`, `Place`, `Review`, `Favorite`. PDO prepared statements only |
| Configuration | `config/` | `configue.php` defines DB constants (overridable by environment variables); `database.php` is a singleton that owns the single PDO connection |
| Shared includes | `includes/` | `header.php` / `footer.php` layout, `auth_check.php` guard, `csrf.php` token helpers |
| Client scripts | `assets/js/` | `main.js`: sticky header, mobile drawer, scroll reveal, profile tabs, star rating. `search.js`: live AJAX search + category filter on the places list |

## Request flow

```text
Browser ──GET──▶ pages/places/list.php ──▶ classes/Place.php ──▶ PDO ──▶ MySQL
   │                    │
   │                    └── includes/header.php + footer.php (layout)
   │
   └──POST──▶ actions/place.php ──▶ CSRF check ──▶ session check
                     │
                     ├──▶ classes/Place.php (insert/update/delete)
                     ├──▶ uploads/ (photo files, max 5 × 5 MB, jpg/jpeg/png/webp)
                     └──▶ redirect back to a page with a flash message
```

Live search is the one exception to full-page loads:
`assets/js/search.js` calls `actions/search_api.php?keyword=...&category_id=...`,
which returns JSON that the script renders as place cards.

## Security

- **Passwords** are hashed with `password_hash()` and checked with
  `password_verify()` (`classes/user.php`).
- **CSRF**: every form carries a `_csrf_token`; actions validate it with
  `hash_equals()` before doing anything (`includes/csrf.php`).
- **Sessions**: protected pages include `includes/auth_check.php`, which
  redirects guests to the login page. Place edit/delete and image deletion
  additionally verify ownership (`Place::isOwner()`).
- **SQL injection**: all queries are PDO prepared statements with bound
  parameters.
- **XSS**: user content is escaped with `htmlspecialchars()` in views, and
  the search script escapes values before injecting them into the DOM.
- **Uploads**: extension whitelist (jpg, jpeg, png, webp), 5 MB per file,
  maximum 5 images per place. Uploaded files are not versioned in Git
  (see `.gitignore`).
- **Credentials**: no real secrets in the repository. `config/configue.php`
  holds local XAMPP defaults and reads overrides from environment variables.

## Frontend

Styling uses **Tailwind CSS** (Play CDN) with **Preline UI** components and
its JavaScript bundle, loaded in `includes/header.php` / `footer.php` (and in
the standalone auth pages). The design system is a warm stone background,
emerald green primary color, Playfair Display for headings and Inter for body
text. A small `<style>` block in the header only covers state classes toggled
by JavaScript (mobile drawer, scroll reveal, star rating, active tabs) that
utilities alone cannot express.
