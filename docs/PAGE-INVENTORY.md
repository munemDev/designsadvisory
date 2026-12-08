# Page Inventory & Route Map

Legend — **Ref**: reference URL · **New**: route in this app · **Status**: ✅ built & verified, 🟡 built, not yet verified, ⏳ pending.
Status is maintained in docs/PROGRESS.md; this file is the map.

## Public marketing pages

| Ref | New route | Name | Notes |
|---|---|---|---|
| `/` | `/` | home | 16 sections (spec §06) |
| `/about_us.php` | `/about` | about | includes mission & values block |
| `/mission-vision.php` | `/about#mission` | — | 301 redirect |
| `/how_its_work.php` (500 on ref) | `/how-it-works` | how-it-works | reflects the real implemented flow |
| — | `/logo-design` | services.logo-design | Custom logo design service page |
| home block | `/logo-types` | logo-types | 10 styles; selection carries to maker/brief |
| `/step1.php` | `/logo-maker` | logo-maker.start | `?name=` / legacy `?cname=` prefills |
| `/website-design.php` | `/services/website-design` | services.website | 7-phase process |
| — | `/services/branding` | services.branding | |
| `/logo-animation.php` | `/services/logo-animation` | services.logo-animation | |
| `/animated-videos.php` | `/services/video-animation` | services.show | data-driven service template |
| `/book-publications.php` | `/services/book-publishing` | services.show | |
| `/mobile-application.php` | `/services/mobile-apps` | services.show | |
| `/amazon-marketing.php` | `/services/amazon-marketing` | services.show | |
| `/portfolio.php` | `/portfolio` | portfolio.index | DB filters, load more, lightbox |
| — | `/portfolio/{slug}` | portfolio.show | detail + related |
| `/pricing.php` | `/pricing` | pricing | DB-driven categories |
| `/selectPackages.php` | `/select-package` | select-package | journey chooser, keeps business info |
| `/reviews` | `/reviews` | reviews | only published, verified testimonials |
| `/faqs.php` | `/faqs` | faqs | grouped, from DB |
| `/contact_us.php` | `/contact` | contact | lead form |
| `/designer.php` | `/designers` | designers.index | recruitment + application form |

## Functional journeys

| Route | Purpose |
|---|---|
| `GET /logo-maker` → `POST /logo-maker` | Stage 1 business info |
| `GET/POST /logo-maker/preferences` | Stage 2 styles, icons, personality, colours, type |
| `GET /logo-maker/concepts` (+ `GET /logo-maker/concepts/feed` JSON) | Stage 3 generated concepts, filters, favourites, load more |
| `POST /logo-maker/designs` | save a concept → SavedLogoDesign |
| `GET /logo-maker/editor/{design}` · `PUT /logo-maker/designs/{design}` | Stage 4 editor, autosave JSON + PNG preview |
| `GET /logo-maker/mockups/{design}` | Stage 5 live mockups |
| `GET /logo-maker/packages/{design}` | Stage 6 packages for the design |
| `GET /logo-maker/designs/{design}/download/{format}` | server-authorised SVG/PNG download |
| `GET /custom-logo-design` | brief landing |
| `POST /brief` → `GET/POST /brief/{brief}/step/{n}` | 9-step wizard, DB drafts |
| `GET/POST /brief/{brief}/skip` | Skip Brief compact form |
| `GET /brief/{brief}/review` · `POST /brief/{brief}/submit` | review & package |
| `GET /checkout/{package}` · `POST /checkout` | order summary + submission |
| `GET /orders/{order}/confirmation` | signed URL confirmation |
| `GET /payment/{order}/success` · `/failed` | gateway return pages |
| `POST /webhooks/payments/{driver}` | signature-verified webhook |
| `POST /contact`, `POST /leads/quick` | lead capture (page + modal) |
| `POST /designers/apply` | designer application |

## Accounts

| Route | Purpose |
|---|---|
| `/login`, `/register`, `/logout`, `/forgot-password`, `/reset-password/{token}`, `/email/verify*` | auth |
| `/account` | dashboard |
| `/account/designs`, `/account/briefs`, `/account/orders`, `/account/orders/{order}`, `/account/profile`, `/account/support` | customer portal |
| `/account/downloads/{asset}` | signed, policy-protected download |
| `/designer` | approved-designer dashboard (assigned orders) |
| `/admin/*` | admin panel (see FEATURE-PARITY §Admin) |

## Legal & utility

| Ref | New |
|---|---|
| `/privacy-policy.php` | `/privacy-policy` |
| `/terms-condition.php` | `/terms-and-conditions` |
| `/cancellation-policy.php` | `/cancellation-policy` |
| `/refund-policy.php` | `/refund-policy` |
| — | `/sitemap.xml`, `/robots.txt`, custom 404/500 |

All `*.php` reference URLs 301 to their new routes (routes/legacy.php).
