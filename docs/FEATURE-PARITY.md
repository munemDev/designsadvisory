# Feature Parity

Parity: **Match** = same capability · **Improved** = same intent, better implementation · **New** = not on reference (required by brief) · **Dropped** = intentionally not carried over (with reason).

| Reference feature | Decision | Implementation |
|---|---|---|
| Hero business-name input → wizard | Improved | `/logo-maker?name=`; legacy `cname` accepted |
| 3-minute countdown timer | Dropped | artificial urgency; replaced by a real progress indicator |
| 6-field logo-engine wizard (lead capture) | Improved | Stage 1–2 collect the same data but produce real logo concepts; email is asked only when saving/ordering |
| Logo concepts / editor / downloads | New | Original template engine: `app/Services/LogoMaker`, SVG symbols, OFL fonts, palettes, layouts; editor with undo/redo; server-side SVG; PNG from client canvas re-encoded by GD |
| 55-industry taxonomy | Match | `industries` table seeded from the observed list |
| Three entry blocks (Types / Designer / Maker) | Improved | Interactive blocks, all with real destinations |
| About / How it works tabs | Improved | Accessible tabs, fixed-height panels (no CLS) |
| Why us (6 benefits) | Improved | Rewritten, no unverifiable claims (no "15+ years", "100%" guarantees) |
| Video testimonials (YouTube) | Match | DB-driven; YouTube or MP4; accessible modal; pauses on close. Hidden until approved assets exist |
| Text testimonials with rating counts | Improved | Only admin-published testimonials; no aggregate rating/customer counts |
| Join design team (resume modal) | Improved | Full application form, file uploads, admin review |
| Designer marketplace (commission 10–40 %) | Dropped (for launch) | payout system not approved; application + approval + project assignment instead |
| Contact form + single SMS/email consent | Improved | Separate, unticked SMS and marketing-email consents recorded in `marketing_consents` |
| reCAPTCHA | Improved | Honeypot + time-trap + rate limiting (no third-party dependency); reCAPTCHA can be added later |
| UTM / click-ID capture (gclid, fbclid, ttclid…) | Match | Captured into `leads.tracking` / `orders.tracking` JSON |
| Browser fingerprinting | Dropped | privacy |
| Zopim live chat | Integration boundary | `settings.chat_embed` (admin) renders an approved provider snippet; off by default |
| ~100 ad/analytics trackers | Dropped | `settings.analytics_head` slot for approved tags only |
| Portfolio class filters (industry + type) | Improved | DB categories & industries, AJAX load more, lightbox, detail pages, related items |
| Pricing anchors + Order Now → chat | Improved | Category tabs; every Order Now → `/checkout/{slug}` with server-side pricing |
| Bundle compare-at prices | Match | `packages.compare_at_cents` |
| Animated logo sample links (Dropbox) | Improved | `package_samples` via `packages.meta.samples` URLs, editable |
| selectPackages "Thank you" | Improved | Real journey chooser keeping business context |
| Checkout | New | Order summary, add-ons, totals, terms, idempotency key, pending-payment flow |
| Payment gateway | Integration boundary | `PaymentGateway` contract; `manual` driver active; Stripe driver activates only when keys are set and webhooks are signature-verified |
| Customer accounts | New | Laravel auth, verification, reset, portal |
| Admin | New | Blade + Bootstrap admin, role-based (admin, manager) |
| Book / Mobile / Amazon / Video animation pages | Match | data-driven `services` with distinct layouts per service type |
| Reviews "Wall of Love" | Improved | Filterable by source; only verified, published entries |
| FAQs (designer / account / buying) | Improved | DB groups; reference copy not reused; prices never hard-coded in answers |
| Legacy `.php` URLs | Match | 301 redirects |
| Social links incl. Google+ | Improved | admin-managed; dead networks removed |

## Feature notes

- **Generated concepts always include the customer's business name** (rendered as live `<text>` in SVG; tests assert it).
- **Downloads** are only served by `LogoDownloadController` after `SavedLogoDesignPolicy::download()` checks: owner + paid order including this design + package `meta.download_formats` contains the format.
- **Skip Brief** keeps answers, records `skipped_at_step`, still requires name, email, phone/country, terms.
