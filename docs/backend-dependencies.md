# Backend dependencies and open questions

The recovered source does not include enough evidence to implement these operations safely. The application keeps them informational or disabled until the corresponding contract is confirmed.

| Capability | Missing dependency or decision | Verification needed |
|---|---|---|
| Database and ERD | Authoritative entities, fields, relationships, lifecycle, constraints, and indexes | Review supplied schema/business rules; approve ERD before migrations |
| Product catalogue | Complete products, authoritative attributes, image mapping, availability, price source | Compare imported catalogue against business source of truth |
| Orders and checkout | Customer details, order lifecycle, price acceptance, inventory effects, confirmation rules | Walk through an approved order flow end to end |
| Payments | Paystack configuration, server initialization, signature verification, webhook, refunds and reconciliation | Sandbox and webhook verification without exposing secrets |
| Admin | Identity provider or credential model, roles, permissions, allowed operations | Test unauthorized and role-limited access per route/action |
| System finder | Inputs, engineering rules, supported configurations, validation, disclaimers | Validate calculations with an authorized solar engineer |
| Affiliates | Enrollment approval, attribution, commission rules, payout process | Verify attribution, eligibility, commission and payout cases |
| Contact forms | Destination/service, retention, consent, spam controls | Verify valid/invalid submissions and delivery |
| Privacy/legal pages | Confirmed company policy and customer data practices | Business/legal owner review before treating as authoritative |

Until these are supplied, no schema, payment flow, account system, sizing calculation, or transactional form should be inferred from display copy alone.
