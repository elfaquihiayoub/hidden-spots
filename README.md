<div align="center">

<img src="assets/images/logo.png" alt="Hidden Spots Finder logo" width="120" />

# Hidden Spots Finder

**Discover places only locals know.**

A full-stack web application to find, share and review lesser-known places —
quiet corners, secret viewpoints, small cafés and hidden gems that never make
it into the tourist guides.

![PHP](https://img.shields.io/badge/PHP-Native%20OOP-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-PDO-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-38BDF8?style=flat-square&logo=tailwindcss&logoColor=white)
![Preline UI](https://img.shields.io/badge/Preline%20UI-2563EB?style=flat-square)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

</div>

---

## Why this project?

Every city has two maps: the official one, with the famous landmarks, and the
real one that only locals carry in their heads — the calm rooftop, the beach
cove nobody photographs, the café hidden at the end of an alley. In Morocco,
and especially around Tangier, those places are everywhere, but there is no
simple place to collect and share them.

**Hidden Spots Finder** was built to close that gap: a community platform
where anyone can publish a hidden spot with photos and coordinates, and where
explorers can search by category, save favorites, and rate the places they
visit — so good spots are discovered through people, not algorithms.

It is also a learning project: it was developed as the *projet fil rouge*
(capstone project) of my web development training at **Solicode Tanger**, with
the goal of building a complete application from scratch — database design
(MCD/MLD/MPD), UML modelling, native PHP object-oriented code, security
(sessions, CSRF tokens, hashed passwords), and a modern responsive interface.
No framework: every layer is hand-written so the fundamentals stay visible.

## Features

- **Accounts** — register, sign in / sign out, edit profile, change password
  (passwords hashed with `password_hash()`, forms protected by CSRF tokens)
- **Publish hidden spots** — name, category, description, location name,
  latitude/longitude, and up to 5 photos (JPG/PNG/WEBP, 5 MB each) with
  live image preview before upload
- **Explore & live search** — browse all places with pagination, filter by
  category, and search instantly (AJAX) by keyword
- **Place details** — photo gallery, category, location, coordinates,
  average rating, and owner actions (edit / delete, manage photos)
- **Favorites** — save places you love and find them again in your profile
- **Reviews & ratings** — 1–5 star rating with comment, one review per user
  per place, editable and deletable
- **Profile** — your shared places, your favorites, and account statistics
- **Modern UI** — responsive design built with Tailwind CSS + Preline UI,
  scroll-reveal animations, mobile navigation drawer

## Tech stack

| Layer | Technology |
| --- | --- |
| Backend | Native PHP (OOP, no framework), sessions, CSRF protection |
| Database | MySQL / MariaDB via PDO (prepared statements, singleton connection) |
| Frontend | HTML5, Tailwind CSS, Preline UI, vanilla JavaScript (fetch/AJAX) |
| Modelling | UML (use case, class, sequence diagrams), MCD / MLD / MPD |
| Server | Apache (XAMPP) |

## Project structure

```text
hidden-spots/
├── index.php               # Entry point: redirects to home or login
├── actions/                # Form handlers (POST endpoints)
│   ├── auth.php            #   login / register
│   ├── place.php           #   add / update / delete place, delete image
│   ├── favorite.php        #   add / remove favorite
│   ├── review.php          #   save / delete review
│   ├── profile.php         #   update profile / change password
│   ├── search_api.php      #   JSON endpoint for live search
│   └── logout.php
├── classes/                # Business logic / data access (PDO)
│   ├── user.php            #   User
│   ├── Place.php           #   Place + categories + images + search
│   ├── Review.php          #   Review + average rating
│   └── favorite.php        #   Favorite
├── config/
│   ├── configue.php        # Database settings (env-overridable)
│   └── database.php        # PDO singleton connection
├── includes/
│   ├── header.php          # Layout: head, Tailwind/Preline, navbar
│   ├── footer.php          # Layout: footer, scripts
│   ├── auth_check.php      # Redirects guests to login
│   └── csrf.php            # CSRF token helpers
├── pages/
│   ├── home.php            # Hero, categories, hand-picked discoveries
│   ├── auth/               # login.php, register.php
│   ├── places/             # list, details, add, edit, user_places
│   └── profile/            # profil.php, edit.php
├── assets/
│   ├── images/             # Logo, auth background, placeholder
│   └── js/                 # main.js (nav, reveal, stars), search.js
├── uploads/                # User-uploaded place photos (not versioned)
├── database/
│   └── schema.sql          # Database creation + category seed data
└── docs/
    ├── architecture.md     # Layers and request flow
    ├── database.md         # Tables and relationships
    └── uml/                # UML + MCD/MLD diagrams (.puml + .png)
```

## Getting started (XAMPP)

1. **Install XAMPP** and start **Apache** and **MySQL** from the control panel.
2. **Clone the project** into your `htdocs` folder:

   ```powershell
   cd C:\xampp\htdocs
   git clone https://github.com/elfaquihiayoub/hidden-spots.git
   ```

3. **Create the database**: open <http://localhost/phpmyadmin>, go to the
   **Import** tab, and import `database/schema.sql`.
   This creates the `hidden_spots` database, all tables, and the default
   categories (Nature, Cafe, Food, Culture, Adventure, Relaxing, Studying,
   Romantic).
4. **Check the configuration** in `config/configue.php` — the defaults match
   a standard XAMPP install (`localhost` / `root` / empty password). You can
   override them with the `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
   environment variables.
5. **Open the app**: <http://localhost/hidden-spots/>
   Create an account, then share your first hidden spot.

> The interface loads Tailwind CSS and Preline UI from a CDN, so an internet
> connection is needed for styling.

## Documentation

- [Architecture](docs/architecture.md) — layers, request flow, security
- [Database](docs/database.md) — tables, keys and relationships
- [UML diagrams](docs/uml/) — use case, class and sequence diagrams, MCD/MLD

## Roadmap

- [ ] Interactive map view of spots (Leaflet / OpenStreetMap)
- [ ] Admin moderation of published places
- [ ] Password reset by email
- [ ] Rebuild with Laravel (the author's current main stack)
- [ ] Deploy a live demo

## Author

**Ayoub Elfaquihi** — Full-stack web developer from Tangier, Morocco,
Solicode Tanger graduate.

- GitHub: [@elfaquihiayoub](https://github.com/elfaquihiayoub)
- Email: elfaquihi.ayoub@gmail.com
- LinkedIn: [AYOUB FH](https://www.linkedin.com/in/ayoub-fh-8ba568374/)

---

<div align="center">
<sub>Find · Explore · Share</sub>
</div>
