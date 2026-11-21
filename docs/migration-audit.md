# NaijaSolarShop migration audit and technical specification

## Audit basis

This audit covers the recovered React/Vite source, current built output, and the untouched production bundle in `production-reference/dist/`. No original backend source, database export, payment configuration, or full catalogue was present. The recovery is evidence of presentation and some client behavior, not a complete business specification.

## Functional requirements evidenced

- Render the home page, package catalogue, package detail, cart, contact, finder, affiliate, information, policy, confirmation, checkout, and admin entry points.
- Keep the existing identity, copy, Geist typography, solar imagery, color palette, navigation, and responsive layout.
- Display the nine recovered package records; represent pricing as quote-based because prices were absent.
- Let visitors add and remove packages from a cart. The prior build used browser `localStorage`; this migration currently uses a session cart.
- Keep unavailable operations visibly unavailable. Verified payment, order submission, system sizing, admin access, affiliate enrollment, and form processing are not established.

## Non-functional requirements

- PHP 8.3+, Composer PSR-4 autoloading, namespaced OOP, and a small custom MVC layer.
- Server-rendered HTML, PDO prepared-statement defaults, environment-based configuration, and an Apache front controller.
- Escape dynamic output, validate request data, use CSRF tokens on state-changing requests, and use safe session cookie defaults.
- Keep internal application folders outside the public entry point and deny direct access when the project root is used as WAMP document root.
- Preserve source/recovery artifacts until the migration is reviewed and validated.

## Implemented architecture

`public/index.php` loads the bootstrap and routes requests. `app/Core` contains request, response, router, view, and PDO connection classes. `app/Controllers` coordinates page and cart behavior. `app/Models/ProductCatalog.php` contains only the recovered catalogue. `resources/views` contains layouts, partials, and page templates. `config` contains application and database configuration; `.env` is loaded by bootstrap and excluded from version control. Apache rewrite rules route requests through the front controller and protect internal directories.

No database repository, schema, migration, or seeder has been added. Pages and the quote cart do not need database persistence, while the recovered information is insufficient to model actual orders or user roles safely.

## Component migration map

| React element | PHP destination |
|---|---|
| `App.jsx` route tree and page components | `routes/web.php`, `StoreController`, `resources/views/pages/` |
| Header, footer, product card | `resources/views/partials/` |
| `products.js` | `ProductCatalog` model as a read-only recovered data source |
| `CartContext.jsx` | Session cart handlers and POST routes with CSRF validation |
| `styles.css` and media | `public/assets/` |
| Supabase placeholder | Not migrated; schema, policies, and auth contract are missing |
| Paystack reference | Not migrated; verified payment and order requirements are missing |

## Data model findings and ERD status

The source establishes that products are displayed, a cart contains selected products, and the production UI refers to customers, orders, affiliate tracking, and payments. It does not establish authoritative fields, ownership, lifecycle, cardinality, or constraints. Product values in the current reconstruction are a partial static catalogue, not evidence of a production product table. An ERD and schema are deferred until the project supplies or confirms its domain model; inventing relationships now would make the diagram misleading.

## Security architecture

- PDO is configured centrally with exceptions, associative fetches, and emulated prepares disabled.
- HTML output uses `e()` and cart POST actions validate a session CSRF token.
- Sessions use HttpOnly and SameSite=Lax cookies, configurable Secure cookies, and ID regeneration at startup.
- Credentials are read from `.env`, which is ignored and denied by root Apache rules.
- Exceptions are written to `storage/logs/app.log`; debug output is controlled by `APP_DEBUG`.
- Admin actions remain disabled. Authentication and authorization must be designed before enabling admin data routes.

## Milestones

1. Audit recovered source and record unknown backend contracts. **Complete.**
2. Add technical specification and PHP MVC foundation. **Implemented; WAMP/Apache execution still needs local environment validation.**
3. Migrate recoverable storefront views, assets, routes, and cart behavior. **Implemented for current recovered pages.**
4. Confirm product, customer, order, payment, sizing, affiliate, and admin requirements; then design ERD before schema/migrations.
5. Implement only confirmed backend workflows and access controls.
6. Validate Apache routing, database connection once configured, workflows, security, and responsive rendering; document unresolved source gaps.

## Hosting note

The root `.htaccess` approach depends on Apache `mod_rewrite` and `AllowOverride`. Production should use `public/` as document root. Do not publish the project root as a static file directory without the access rules in place.
