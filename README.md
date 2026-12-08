# NaijaSolarShop

NaijaSolarShop is a solar product catalogue and enquiry platform associated with SolarCAD Technology Limited. Customers can explore solar packages from the ElitePower, PrimePower and CorePower ranges, compare specifications and contact the business about a system. The application focuses on discovery and enquiries; it does not currently take payments or place orders.

## What it does

- Presents the storefront, product catalogue, product details and a solar system finder entry point.
- Lets visitors search and filter products, review package specifications and submit product enquiries.
- Provides WhatsApp enquiry links, customer reviews and newsletter subscription flows.
- Provides an authenticated admin area for product management, enquiries, review moderation, newsletter subscriber export, WhatsApp settings and price visibility settings.

## Technology

The application uses PHP 8.3+, MySQL, PDO, Composer and PHPMailer. It is a custom object-oriented PHP MVC application with server-rendered views, a small in-project router and Apache rewrite rules. The frontend uses HTML, CSS and JavaScript; `package.json` also retains a Vite/React recovery toolchain, but the current PHP storefront is served by Apache.

## How a request is handled

Apache routes requests to `public/index.php`, which loads `bootstrap/app.php`, helper functions and `routes/web.php`. The router matches the HTTP method and path, then dispatches to a controller. Controllers coordinate request handling and repositories/services; views render HTML. Models and repositories use the shared PDO connection in `app/Core/Database.php`. The migration runner applies schema changes when `database/setup.php` is run.

Admin routes use session-based authentication, password hashes, login throttling and CSRF checks for state-changing requests. Configure a private `APP_KEY` before using admin sign-in.

## Project layout

```text
app/
  Controllers/       Public and admin request handlers
  Core/              Router, request/response, view, database and migrations
  Helpers/           Shared view and request helpers
  Models/            Catalog and database repositories
  Services/          Authentication and enquiry/review/newsletter services
bootstrap/            Environment loading and session/error setup
bin/                  CLI utilities, including first-admin creation
database/
  migrations/         Ordered MySQL schema and data migrations
  catalog.json        Catalogue data used by setup/seeding
docs/                 Developer notes and audits
public/
  assets/             Public images and JavaScript
  index.php           Apache front controller
resources/
  data/               Static content data
  views/              Layouts, pages, partials and admin templates
routes/web.php        Route definitions
storage/              Runtime sessions, logs, cache and uploads
config/               Application and database configuration
.env.example          Local configuration template
composer.json         PHP requirements and autoload configuration
package.json          Retained frontend tooling configuration
```

## Local setup

Requirements: PHP 8.3 or newer with `pdo_mysql` and `json`, Composer, MySQL, and Apache with `mod_rewrite` and `AllowOverride` enabled.

1. Clone the repository and install PHP packages:

   ```sh
   composer install
   ```

2. Copy `.env.example` to `.env`. Set `APP_URL`, database connection values (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, `DB_PASSWORD`) and a unique random `APP_KEY` of at least 32 characters. The bootstrap reads these values from `.env`; do not commit that file. Configure SMTP values if newsletter email delivery is needed.

3. Create a MySQL user/database with permissions to create the schema and tables, then run:

   ```sh
   php database/setup.php
   ```

   This script creates the configured database if needed, applies pending files in `database/migrations/`, and seeds the catalogue only when the products table is empty. Review the setup script and migrations before running against any database with existing data.

4. Configure Apache to use the project root for local WAMP routing (the root `.htaccess` forwards requests to `public/index.php`) or use `public/` as the virtual host document root. Ensure rewrite rules and overrides are enabled.

5. Start Apache and MySQL, then open the local URL matching `APP_URL` (the example value is `http://localhost/naijasolarshop`). Create the first admin from PowerShell with `bin/create-admin.ps1` or directly with `php bin/create-admin.php`; the scripts prompt for the password. Sign in at `/admin`.

## Where to explore

- `public/index.php`, `bootstrap/app.php`, and `routes/web.php` show request startup and routing.
- `app/Core/` contains the MVC and database foundation.
- `app/Controllers/` and `app/Services/` show customer and admin workflows.
- `app/Models/` contains product and database access logic.
- `resources/views/pages/`, `partials/`, and `admin/` contain the rendered UI.
- `database/migrations/` and `database/setup.php` define schema setup and catalog initialization.
- `docs/` contains route, dependency and review moderation notes; confirm their status before treating audit notes as current product behavior.

## Configuration and status

Keep `.env`, credentials, and production-specific values out of version control. Use separate credentials and a secure `APP_KEY` per environment, and set `SESSION_SECURE=true` when serving over HTTPS. A public checkout/payment flow is not implemented. The repository includes catalogue, enquiry, review, newsletter and admin workflows; configure local database and mail services to exercise them. No production credentials or hosted service access are provided here.
