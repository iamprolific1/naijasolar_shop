# Route and feature inventory

| Path | Current page behavior | Backend status | Future verification |
|---|---|---|---|
| `/` | Hero, featured packages, trust points, advisor CTA | Static recovered content | Layout, links, responsive breakpoints |
| `/shop` | Nine package cards and quote-pricing note | Static partial catalogue | Catalogue completeness, unknown IDs |
| `/details/{id}`, `/product/{id}` | Package details, inclusions, supported loads | Static data; cart action active | Valid/invalid IDs, POST action, duplicate handling |
| `/cart` | Session-backed items, remove and checkout link | No order backend | Session persistence, CSRF, empty state |
| `/checkout` | Explains checkout is not configured | No order or payment creation | Ensure no payment/order is implied |
| `/confirmation` | Explains order lookup is unavailable | No confirmation lookup | Add only with secure order identifier flow |
| `/finder` | Advisor CTA; no estimated system size | Sizing rules unavailable | Confirm inputs, calculations, and outputs |
| `/inquiry`, `/contact` | Email and WhatsApp links | No form processor | Confirm contact details and submission service |
| `/affiliate` | Program summary and support email | No enrollment or tracking | Confirm terms, attribution, payouts, controls |
| `/about`, `/faq`, `/terms`, `/privacy` | Static informational views | No content-management backend | Confirm policy text and business accuracy |
| `/admin` | Disabled admin sign-in explanation | Supabase config/schema absent | Confirm identity provider, roles, authorization |
| `/admin/{section}`, `/admin/{section}/{subsection}` | Unavailable admin workspace | No admin queries or data access | Confirm sections and permissions |
| Other paths | 404 page | Implemented | Confirm status code and page |

The production bundle map contains the main shop, finder, inquiry, checkout, confirmation, affiliate, about, FAQ, legal, and admin routes. The recovered React reconstruction adds `/cart`, `/product/{id}`, `/contact`, and an inferred `/admin/affiliates` path. This PHP migration retains these reconstructed paths for continuity.

## Interactions

- Navigation uses server-rendered links.
- Add/remove cart actions are POST requests and require CSRF tokens.
- FAQ entries use native disclosure elements.
- Contact links open email or WhatsApp; there is no backend form action.
- No payment provider, remote API, Supabase query, or order write is active.

## Evidence gaps

The original finder formula and input rules are missing. Package data is partial and has no reliable prices. The bundle references Supabase and Paystack, but schema/policies, order/payment verification, and credentials are unavailable. Admin and affiliate UI strings do not establish authorization or payout workflows.
