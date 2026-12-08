# Implementation Plan

## Stack (as installed)

| Item | Choice | Note |
|---|---|---|
| PHP | 8.3 locally (8.4 in production recommended) | Laravel 13 requires ≥ 8.3, so the spec's PHP 8.2 fallback is not needed |
| Framework | Laravel 13.45 | |
| DB | MySQL 8 in production · SQLite for local dev & tests | migrations are portable; MySQL not installed on the dev machine |
| Frontend | Blade, Bootstrap 5.3 (SCSS, tree-shaken), vanilla ES modules, GSAP + ScrollTrigger, Swiper (testimonials only) | no Tailwind (removed from skeleton) |
| Build | Vite 8 + laravel-vite-plugin | |
| Tests | PHPUnit 12 (feature + unit), Playwright (E2E + screenshots) | |

## Architecture

```
app/
  Http/Controllers/{Frontend,Admin,Customer,Designer,Auth}
  Http/Requests/…            Form Requests per form
  Http/Middleware/EnsureRole
  Models/                    Eloquent models (money as *_cents ints)
  Policies/                  SavedLogoDesign, Order, Brief, DownloadableAsset
  Services/LogoMaker/        ConceptGenerator, LogoRenderer (SVG), DesignConfig (schema/validate), FontRegistry
  Services/Orders/           PriceCalculator, OrderService (transaction + idempotency)
  Services/Payments/         PaymentGateway contract, ManualGateway, StripeGateway (inactive w/o keys), GatewayManager
  Services/Leads/            LeadRecorder (tracking + consents)
  Support/                   Brand (settings facade), Seo, SvgSanitizer, Money
  Mail/ Notifications/ Jobs/
resources/
  scss/                      tokens, base, components, sections, pages, admin
  js/                        app.js (+ modules: nav, reveal, portfolio, pricing, modal, forms, logo-maker/*, brief)
  views/                     layouts, components, partials, pages, logo-maker, brief, checkout, customer, designer, admin, auth, errors, emails
routes/ web.php, admin.php, legacy.php
```

## Data model (core)

users(role: admin|manager|customer|designer) · industries · logo_categories (styles) · logo_symbols (svg path data, tags, industries) · logo_fonts (family, file, category) · color_palettes · logo_templates (layout presets) · saved_logo_designs (uuid, owner user/guest token, config JSON, preview path) · logo_favorites · portfolio_categories · portfolio_items · package_categories · packages (price_cents, compare_at_cents, features JSON-free → package_features) · package_features · package_addons · package_bundles (bundle → component package) · briefs (uuid, status draft|submitted|skipped, current_step, skipped_at_step) · brief_steps (config) · brief_answers · brief_attachments · leads · marketing_consents · orders (reference, status, payment_status, totals, idempotency_key) · order_items · payments · downloadable_assets · testimonials · faqs · pages · services · media · settings · seo_metadata · designer_applications · designers.

`customers` is represented by `users` with role `customer` plus guest data on orders (avoids a duplicate identity table). `roles` is a column + gate map (two staff roles are enough for launch).

## Logo engine design

- **Config JSON** (`DesignConfig`): `{ v, layout, canvas{bg, transparent}, name{text, font, size, weight, tracking, color, case}, slogan{…}, symbol{id, color, color2, scale, x, y, monogram}, align }`. Validated and clamped server-side.
- **Generation**: `ConceptGenerator` takes business info + preferences, scores symbols by industry/keywords/style, combines with fonts (by style/personality), palettes (by colour preference) and 6 layouts. Deterministic per (input hash, page) so Load more is stable. Returns configs; client renders SVG with the shared JS renderer; server `LogoRenderer` produces the same SVG for downloads (fonts embedded as base64 @font-face, sanitised).
- **PNG**: editor renders to canvas, uploads PNG on save; server validates and re-encodes via GD.

## Phases

1. Audit docs ✅ → 2. Foundation (deps, config, migrations, models, seeders, auth) → 3. Design system (tokens, components, layout) → 4. Homepage → 5. Inner pages → 6. Logo maker → 7. Brief + Skip → 8. Designer applications → 9. Checkout/orders/payments → 10. Admin + customer portal → 11. SEO/a11y/perf/security → 12. Tests, Playwright QA, deployment docs.
