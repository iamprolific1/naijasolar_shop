# NaijaSolarShop — Business, Product and Technical Implementation Report

**Prepared:** 23 November 2026  
**Project:** Native PHP MVC storefront at `C:\\wamp64\\www\\naijasolarshop`

## Executive summary

NaijaSolarShop is a Nigerian solar package and energy-solutions storefront. The application helps households and businesses explore solar systems, understand their specifications, request a product quote through WhatsApp, or submit a more detailed enquiry for advisor follow-up. Administrators can manage catalog records, enquiries, reviews, WhatsApp configuration and newsletter subscribers.

The current application is a custom PHP 8.3+ MVC application using Composer, server-rendered PHP views, vanilla JavaScript, PDO and MySQL. It is an enquiry-led commerce experience: product discovery and quote requests are implemented, while customer cart, checkout and payment flows are not part of the current public purchase journey.

This report is based on the current routes, controllers, models, services, views, migrations and local WAMP database. Some existing README and audit documents describe earlier migration stages (including an active cart and unavailable admin/form backends); they are historical snapshots and do not accurately describe all current code.

## What the business does

NaijaSolarShop presents solar equipment and complete solar package options for Nigerian residential and commercial customers. Its business proposition combines product commerce with practical guidance: visitors can compare package tiers and technical capacities, request a package-specific quote, or submit their energy needs for an advisor to review.

The application supports these customer-facing parts of that proposition:

- Browse a 30-record catalog of ElitePower, PrimePower and CorePower solar packages.
- Explore the ElitePower, PrimePower and CorePower package series; product names, descriptions, inverter labels, specifications and component details consistently use the requested series names.
- Search and filter packages by text, brand, tier and capacity; sort and paginate the results.
- Review product specifications and related packages.
- See database-backed prices, including a “Price on request” state when a product has no listed price.
- Ask for a product quote through a WhatsApp handoff, or request advisor guidance through the enquiry form.
- Submit customer reviews for moderation and view only reviews that meet verification and publication-consent conditions.

The business messaging addresses customer concerns around unreliable grid electricity, choosing a system that matches actual loads, understanding system options, and reaching a team for package or installation guidance. The site also presents nationwide delivery and installation coordination as part of its business proposition; the codebase does not itself verify logistics coverage or dispatch performance.

## Business needs the platform addresses

| Customer or business need | Application support |
|---|---|
| Find an alternative power solution for a home or business | Solar package collections, product catalog and technical detail pages |
| Avoid choosing only by brand or arbitrary package size | Tier and capacity labels, technical details, filtering, and advisor enquiries |
| Understand the price before committing | Database-backed price display and “Price on request” for null-priced records |
| Get help with sizing, customisation or installation questions | Product-prefilled and general enquiry forms, with admin follow-up workflow |
| Request a quote without placing a retail-style order | Product-specific WhatsApp quote handoff using current product data and admin-configured destination |
| Establish trust and reduce unsupported public testimonials | Review verification, publication consent, moderation queue and activity history |
| Maintain customer contact with consent | Newsletter confirmation and unsubscribe workflow |
| Keep the storefront catalog and customer conversations manageable | Admin product tools, enquiry status management, review tools and subscriber management |

## Implemented features

### Storefront and product discovery

- Homepage hero, solar package collections, “Why NaijaSolarShop?” section, customer stories, FAQ and newsletter section.
- The homepage hero now uses the supplied Nigerian homeowner/solar-equipment photograph, served as an optimized WebP; its “Talk to an advisor” action uses a telephone link, and the header displays the same configured number below the logo.
- Header navigation labels the existing `/inquiry` destination “Enquiry”. The featured package tabs show the tier names without count badges, and the homepage displays the business-provided 3-day average-install claim.
- Responsive header/navigation and reusable layout and partials.
- Shop page with database search, brand/tier/capacity filters, price sorting and pagination.
- Product detail pages with specifications, pricing, quote/advisor actions, related products and eligible published reviews.
- Tier-based product display names, for example “Elite 1.5k Solar System”; the existing slugs remain stable so links continue working.
- About, FAQ, privacy, terms, reviews, enquiry and affiliate-information pages.

### Enquiry-first quote journey

- Product cards and detail pages expose “Request a Quote” and “Talk to a Solar Advisor” actions.
- The quote modal presents product context. The WhatsApp quote endpoint re-reads the active product and current WhatsApp setting from the database, then returns a URL-encoded `wa.me` handoff. The customer reviews and sends the message in WhatsApp; opening the URL does not create an order or send a message automatically.
- The advisor enquiry form supports general or product-specific enquiries, customer location, property type, enquiry type and requirements.
- Server-side validation checks submitted values and selected products; CSRF protection and session rate limiting are applied. Submissions are stored in `product_inquiries`, receive an enquiry reference and are acknowledged to the customer. A duplicate request token does not create a second enquiry.
- Administrators can view enquiries and move them through new, contacted, in-discussion, quoted, converted or closed statuses. An enquiry is not automatically treated as a sale.
- The business WhatsApp number is held in the existing application settings table and can be changed from the protected admin settings page. The same setting feeds quote links and the header call link.

### Admin and customer trust features

- Admin login uses password hashes, an application secret, failed-login throttling, active-account checks, session regeneration/expiry and CSRF checks on state-changing actions.
- Product management supports create/edit, catalog search/filter/pagination, price metadata, and active/archive state.
- Review submissions enter moderation. Admins record verification method and notes; approval requires verified status and publication consent. Moderation transitions are written to an activity table.
- Only verified, approved reviews with publication consent are selected for customer stories and public review displays.
- The newsletter stores consent and subscription state, sends a double-opt-in confirmation through PHPMailer/SMTP, and supports confirmation/unsubscribe links. Admins can filter and export active confirmed subscribers. A general newsletter campaign composer/sender is not implemented.

### Presentational claims and their evidence

The homepage displays “23+ systems delivered”, “3 days average install”, and “4.9/5 support rating”. These are supplied business claims in the page content, not independently verified by the application’s database or an operational reporting integration. Similarly, stated nationwide coverage is site messaging; the project contains no delivery tracking or installation dispatch integration that proves it.

## PHP MVC architecture

The request path is:

```text
Browser
  → public/index.php
  → bootstrap/app.php (environment, Composer autoload, HTTP session, exception handling)
  → Request + Router
  → routes/web.php
  → Controller
  → Service and/or Model/Repository
  → PDO / MySQL
  → resources/views (page + shared layout/partials)
  → HTML, JSON or redirect response
```

| Area | Responsibility | Main location |
|---|---|---|
| Front controller | Loads bootstrap/helpers and dispatches the current request | [`public/index.php`](public/index.php) |
| Bootstrap/config | Loads `.env`, Composer autoloading, session policy and exception handling | [`bootstrap/app.php`](bootstrap/app.php), [`config`](config) |
| Routing/request/response | HTTP method/path matching, request values, JSON/redirect/not-found output | [`routes/web.php`](routes/web.php), [`app/Core`](app/Core) |
| Controllers | Coordinate storefront, product, quote, enquiry, newsletter, review and admin flows | [`app/Controllers`](app/Controllers) |
| Services | Business validation and policies such as enquiry validation, WhatsApp normalization, admin authentication and SMTP mail | [`app/Services`](app/Services) |
| Models/repositories | Product catalog access, CRUD, inquiry persistence, review moderation, settings and subscribers | [`app/Models`](app/Models) |
| Views | PHP-rendered pages, shared layout and reusable sections/cards | [`resources/views`](resources/views) |
| Browser interactions | Small vanilla-JS enhancements for navigation, quote modal, enquiry submission, filters, tabs and newsletter UI | [`public/assets`](public/assets) |
| Database | MySQL schema and incremental migrations | [`database/migrations`](database/migrations) |

`ProductCatalog` is the public catalog query/decoding layer and `ProductManagementRepository` handles admin catalog workflows. Controllers call repositories/services rather than embedding SQL in templates. `View::render()` extracts controller-provided data into a PHP view and then wraps it in the shared layout. PDO is created centrally with exception mode, associative fetches and emulated prepares disabled.

The database currently records 20 migrations. They cover products, administrator accounts, legacy order tables, reviews and moderation, app settings, login attempts, product enquiries, newsletter subscribers, product activation, integrity constraints and tier-based product names. The old order tables remain in schema history; current public routes do not expose cart or checkout pages.

## Technical problems encountered and how the implementation addresses them

1. **Recovered frontend without an authoritative backend contract.** The recovered React/Vite material did not provide a complete production database, authentication contract, order/payment process or engineering sizing rules. The project was migrated to a small native PHP MVC foundation and only supported backend behavior was implemented. Payment processing, affiliate enrollment/payouts and automated system sizing remain out of scope rather than being inferred.
2. **Product-card undefined keys and catalog drift.** Views and the database catalog evolved through multiple milestones. Catalog decoding and null/default-aware card rendering now use the database-backed shape, and the database schema explicitly stores product, pricing and activity fields. Stable slugs were retained while display names were migrated to tier names.
3. **CLI admin creation failing on session startup.** Web sessions are initialized only for non-CLI requests in bootstrap, allowing command-line admin creation to load the application without attempting an HTTP session.
4. **Enquiry form refresh without a clear saved result.** Enquiry validation/persistence is handled server-side, the browser submits asynchronously, and success is shown only after a database insert returns a reference. CSRF, duplicate-request detection and rate limits are retained. A hidden honeypot was removed after browser autofill could populate it and reject legitimate submissions.
5. **Review approval errors and unsafe state transitions.** Review verification and publication are separate states. Database integrity guards and repository-level transactional checks enforce required verification/consent, while moderation actions and admin identity are logged.
6. **Different SMTP encryption modes.** The newsletter mailer uses implicit TLS for port 465 and STARTTLS otherwise, with SMTP credentials loaded from environment configuration rather than templates.
7. **Outdated project documentation.** Existing README and audit notes still describe earlier cart-only/static stages. This creates maintenance risk; the present report uses current routes and code as evidence and flags this documentation discrepancy.

## Verifiable outcomes

The following checks were run against the current local WAMP application/database on 23 November 2026:

- **MySQL product records:** 30 products total; 10 each under Elite, Prime and Core.
- **Package-series mapping:** ElitePower → ElitePower, PrimePower → PrimePower, CorePower → CorePower.
- **Name audit:** all 30 product names match the tier-and-capacity naming convention after migration `020_rename_products_to_package_tiers.sql` was applied.
- **Migration state:** 28 migrations are recorded in `schema_migrations` after the catalog naming refinements and removal of the redundant legacy manufacturer field.
- **PHP syntax:** 79 PHP files checked; 0 syntax failures.
- **JavaScript syntax:** 11 asset scripts checked with Node; 0 syntax failures.
- **HTTP smoke checks:** `/`, filtered `/shop`, `/product/elitepower-1-5-kva`, `/inquiry`, `/about`, `/faq`, `/reviews` and `/admin` returned HTTP 200 in the local WAMP environment.
- **Quote handoff endpoint:** `/quote/whatsapp/elitepower-1-5-kva` returned JSON with a valid `https://wa.me/` destination.
- **Hero image asset:** optimized WebP is 151,100 bytes; the supplied PNG source is retained at 3,194,782 bytes. The homepage HTML references the WebP asset.
- **Database pricing snapshot:** all 30 current catalog rows have non-null `price_ngn` and `pricing_status='provided'`.

These are code, database and local HTTP checks, not a full production deployment test. No real customer inquiry, email, WhatsApp message, payment or order was sent as part of this report’s checks. Responsive behavior is implemented in CSS breakpoints; this run did not include a browser-based visual pass at every viewport size.

## Important outstanding issue: price-source verification

The current MySQL snapshot contains numeric prices for all 30 products, and `ProductCatalog::seedData()` still contains a static price map with the status `provided`. The project code does not independently establish whether these figures have current, approved source documentation. This should be reconciled against the authoritative product/pricing document before describing the prices as verified or publishing them as final. If the business rule remains that unverified prices must be hidden, use null prices and `price_on_request` status for unverified rows and remove those unverified figures from the seed source.

Other operational capabilities not demonstrated by the current application include payment/order processing, automated engineering system sizing, delivery/install tracking, affiliate attribution/payouts, and bulk newsletter campaigns.

## Source references

- Routes: [`routes/web.php`](routes/web.php)
- Storefront orchestration: [`app/Controllers/StoreController.php`](app/Controllers/StoreController.php)
- Product catalog and queries: [`app/Models/ProductCatalog.php`](app/Models/ProductCatalog.php)
- Enquiry validation: [`app/Services/InquirySubmissionService.php`](app/Services/InquirySubmissionService.php)
- Enquiry persistence schema: [`database/migrations/016_create_product_inquiries.sql`](database/migrations/016_create_product_inquiries.sql)
- Tier name migration: [`database/migrations/020_rename_products_to_package_tiers.sql`](database/migrations/020_rename_products_to_package_tiers.sql)
- Review moderation rules: [`app/Models/ReviewRepository.php`](app/Models/ReviewRepository.php)
- Newsletter delivery: [`app/Services/NewsletterMailer.php`](app/Services/NewsletterMailer.php)
