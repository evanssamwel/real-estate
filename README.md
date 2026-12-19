# EstateVista — Real Estate Management System (REMS)

A full-featured real estate listing, brokerage, and property management web application built with **Laravel 5.6**. It includes a modern architectural frontend, interactive map explorer, saved homes wishlist, side-by-side property comparison, live mortgage calculator, private tour booking, synced light/dark mode, role-based dashboards (Admin, Advisor/Agent, Buyer/User), CSV exports, and a public REST JSON API.

---

## Features

### Public Frontend & Buyer Tools
- **Modern Architectural UI & Dark Mode:** Slate-navy and champagne-gold design system (`Playfair Display` + `Plus Jakarta Sans`) with a flash-free light/dark theme toggle synced between the frontend and Admin dashboard.
- **Hero Slider & Floating Search:** Full-bleed auto-playing carousel with quick search by city, property type, purpose (`sale` / `rent`), bedrooms, and max price.
- **Interactive Map Explorer (`/map`):** Live Leaflet + OpenStreetMap canvas displaying all listings as custom price pins (`$945K`, `$5.4K/mo`) with rich photo popups synchronized with a filterable listing sidebar.
- **Saved Homes Wishlist (`/saved`):** One-click heart toggle on every listing card, map item, and detail page with a live navbar badge counter (persists to the `favorites` table when signed in and to the session for guests).
- **Side-by-Side Comparison (`/compare`):** Compare up to 3 residences across price, `$/sqft` (with **Best Value** & **Largest** badges), bedrooms, bathrooms, floor area, ratings, advisor, and amenities via a floating comparison dock.
- **Property Detail Experience (`/property/{slug}`):**
  - Multi-photo slider, zoomable architectural floor plan, interactive neighborhood map, nearby highlights, star ratings, and threaded comments.
  - **Interactive Mortgage Calculator** (down payment %, interest rate %, loan term, live stacked Principal/Tax/Insurance breakdown) and **Monthly Lease Estimator** for rentals.
  - **Private Tour Scheduler** (In-Person or Live Video Tour with date & time slot sent straight to the listing advisor's inbox) plus **Save**, **Copy Link**, and **Print** actions.
  - **Recently Viewed Residences** strip tracked automatically per session, plus `$/sqft` badges across cards.
- **Filtering & Sorting:** Filter by city, purpose, type, featured status, price range, and area, and sort by newest, price (low/high), floor area, or bedrooms.
- **Advisors, Gallery & Editorial Journal:** Advisor directory & portfolios (`/agents`), lightbox photo gallery (`/gallery`), and blog with categories, tags, archives, and comments (`/blog`).

### Role-Based Portals & Admin Tools
- **Admin Dashboard (`/admin/dashboard`):** Full CRUD for properties, sliders, services, testimonials, gallery albums, blog posts/categories/tags, site settings, and client messages—plus **Admin Dark Mode** and one-click **CSV Export** for properties (`/admin/export/properties`) and inquiries (`/admin/export/messages`).
- **Advisor / Agent Dashboard (`/agent/dashboard`):** Manage assigned property listings, profile, and buyer inquiries/tour requests.
- **User Dashboard (`/user/dashboard`):** Manage profile, messages, saved homes, ratings, and comments.

### Public REST JSON API
All endpoints live in [`routes/api.php`](routes/api.php) and return JSON with full absolute image URLs and metadata:

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api/properties` | Paginated listings. Supports `city`, `purpose`, `type`, `featured`, `bedroom`, `minprice`, `maxprice`, `sort` (`newest`, `price_asc`, `price_desc`, `area_desc`, `beds_desc`), `per_page`. |
| `GET` | `/api/properties/{slug}` | Detailed residence record including gallery URLs, floor plan URL, coordinates, features, and advisor info. |
| `GET` | `/api/cities` | Active cities with listing count, average price, and cover photo URL. |
| `GET` | `/api/agents` | Property advisors with avatar URL, bio, email, and listing count. |
| `GET` | `/api/posts` | Published journal articles with cover image, author, categories, and tags. |

---

## Tech Stack & Requirements

- **PHP:** `7.1.3` – `7.4.x` *(Laravel 5.6 requires PHP 7.x and is not compatible with PHP 8.x)*
  - Required extensions: `pdo_sqlite` (or `pdo_mysql`), `gd` / `gd2`, `mbstring`, `openssl`, `fileinfo`, `curl`
- **Framework:** Laravel `5.6.*`
- **Database:** SQLite (zero-config local default) or MySQL / MariaDB
- **Maps:** Leaflet + OpenStreetMap (no API key required)
- **Composer:** Composer `2.2 LTS` (or Composer `1.x`)

---

## Local Setup & Installation

### 1. Clone & Install Dependencies
```bash
git clone https://github.com/evanssamwel/real-estate.git
cd real-estate
composer install
```

> **Composer 2 Note for Laravel 5.6:** If `php artisan package:discover` throws `Undefined index: name` in `vendor/laravel/framework/src/Illuminate/Foundation/PackageManifest.php`, update the `installed.json` read in `PackageManifest::build()` to:
> ```php
> $installed = json_decode($this->files->get($path), true);
> $packages = $installed['packages'] ?? $installed;
> ```

### 2. Configure Environment
Copy `.env.example` to `.env` and generate the application key:
```bash
cp .env.example .env
php artisan key:generate
```

#### Option A: SQLite (Fastest Local Setup)
Set `DB_CONNECTION=sqlite` in `.env` (and remove or comment out `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), then create an empty SQLite database file:
```bash
# macOS / Linux
touch database/database.sqlite

# Windows PowerShell
[System.IO.File]::WriteAllBytes("database/database.sqlite", @())
```

#### Option B: MySQL / MariaDB
Update `.env` with your MySQL credentials (`DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

### 3. Migrate, Seed Demo Data & Link Storage
The repository includes curated architectural photography under `storage/app/public/` and a full `DatabaseSeeder` (sliders, 6 featured residences, galleries, floor plans, services, testimonials, advisors, blog posts, and gallery photos):
```bash
php artisan migrate --seed
php artisan storage:link
```

### 4. Run the Development Server
```bash
php artisan serve --host=127.0.0.1 --port=8000
```
Open **http://127.0.0.1:8000** in your browser.

---

## Demo Login Credentials

Use any of the seeded accounts at `/login` (or click the **Quick Demo** fill buttons on the Sign In page):

| Role | Email | Password | Dashboard |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@admin.com` | `123456` | `/admin/dashboard` |
| **Advisor (Agent)** | `agent@agent.com` | `123456` | `/agent/dashboard` |
| **Advisor (Agent)** | `david@estatevista.com` | `123456` | `/agent/dashboard` |
| **Buyer (User)** | `user@user.com` | `123456` | `/user/dashboard` |

---

## Project Structure Highlights

```text
app/
├── Favorite.php                              # Saved homes model
├── Post.php                                  # Blog posts (MySQL + SQLite archives)
├── Property.php                              # Property model & relationships
├── Http/Controllers/
│   ├── FrontpageController.php               # Homepage, city showcase, stats, search & sort
│   ├── PagesController.php                   # Properties, detail, map, saved, compare, blog
│   ├── Api/RealEstateApiController.php       # Public REST JSON API
│   ├── Admin/ExportController.php            # Admin CSV export (properties & messages)
│   └── Auth/RegisterController.php           # Unique username registration & role redirect
database/
├── migrations/                               # 22 migrations (including favorites)
└── seeds/DatabaseSeeder.php                  # Full demo dataset seeder
public/
├── frontend/css/styles.css                   # EstateVista design system + Dark Mode
└── backend/css/main.css                      # Admin panel styles + synced Dark Mode
resources/views/
├── frontend/                                 # Layout, navbar, hero slider, search, homepage, footer
├── pages/                                    # Properties, single, map, compare, saved, agents, gallery, blog
├── auth/                                     # Split-card Login & Register views
└── backend/ & admin/                         # AdminBSB portal with Dark Mode & CSV export buttons
```

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
