# NaijaSolarShop

NaijaSolarShop is being migrated from a recovered React/Vite storefront to a native PHP MVC application. The original source, build, and production reference remain in the repository for comparison.

## Requirements

- PHP 8.3 or newer with PDO and the MySQL PDO driver enabled
- Composer
- Apache with `mod_rewrite` and `.htaccess` overrides enabled
- MySQL 8 or compatible

## Local WAMP setup

1. Point Apache at this project directory or open it under `http://localhost/naijasolarshop/`. The root `.htaccess` forwards requests to `public/index.php` and blocks internal source directories.
2. Copy `.env.example` to `.env` and set `APP_URL` and database credentials. WAMP defaults to `root` with an empty password when values are omitted.
3. Run `composer install` to generate the PSR-4 autoloader.
4. Run `php database/setup.php` to create the configured database, apply the product schema, and safely seed/update the 30 product records.
5. Open the project URL.

For a production-style virtual host, set the document root to `public/`. In that setup, set `APP_URL` to the site's public origin and ensure private project directories are outside the document root.

## Current implementation

- Native PHP 8.3 MVC entry point, router, view renderer, controller, and PDO connection factory.
- Server-rendered storefront pages with the recovered styles and assets.
- Database-backed 30-product catalogue with brand/tier mapping, product technical details, supplied prices, and source-document import data.
- Session-backed cart with quantities, current server-side prices, CSRF-protected mutations, and clear handling for quote-priced products.
- No payment submission, order creation, admin authentication, affiliate enrollment, or system sizing is connected. The required service contracts and backend data were absent from the recovered project.
- `database/migrations/001_create_products.sql` defines the catalog table; `database/catalog.json` holds the extracted product information used by the repeatable seed process.

## Documentation

- [Migration audit and technical specification](docs/migration-audit.md)
- [Route and feature inventory](docs/routes-and-features.md)
- [Backend dependencies and open questions](docs/backend-dependencies.md)

## Legacy reference

The React/Vite recovery remains under `src/`, its original build is retained in `production-reference/dist/`, and the original archive remains `dist.zip`. The current Vite development scripts remain available for visual comparison; the PHP application is served through Apache.
