# Reference Audit — logoorbit.com

Audit date: 2026-12-08. Method: headless Chromium (Playwright 1.65) crawl of every same-host link reachable from the homepage and the six named reference URLs, plus targeted GET navigation into the logo-engine entry (`step1.php?cname=…`). No forms were submitted, no orders or payments were attempted, no authenticated areas were accessed. Raw capture data (JSON + full-page screenshots) was kept outside the repository because it contains third-party content.

## 1. Platform observations

| Area | Observation |
|---|---|
| Stack | PHP 8.0 (`x-powered-by`), Laravel behind legacy `.php` URLs (error page on `/how_its_work.php` exposes `App\Http\Controllers\FrontendController`), jQuery, Bootstrap 4, Video.js |
| Pages reached | 23 unique URLs returned 200; `/how_its_work.php` returns **500** (missing controller method) |
| Third-party scripts | ~100 external hosts: GTM, GA (UA + GA4), Facebook Pixel, TikTok, Reddit, Bing, Quora, LinkedIn, AdRoll, Clarity, Plerdy, ClickCease, Zendesk/Zopim live chat, Growify, YouTube embeds, many ad-sync pixels |
| Live chat | Zopim/Zendesk widget auto-opens after 4 s; logo-engine fields push tags/email/phone into the chat session |
| Lead tracking | Every form carries hidden `gclid`, `fbclid`, `igclid`, `ttclid`, `fingerprint`, `stable_session_id`, `full_phone`, `country_flag` |
| Phone input | intl-tel-input style (`+1` dial prefix, flag) |
| Consent | Single combined checkbox "Check the box so we can communicate via SMS or EMAIL" — SMS and email not separated |
| Captcha | reCAPTCHA on contact page |

## 2. Navigation

Header: Logo · About (dropdown: About us, Mission & Vision) · Our Story · Pricing · Website · Animation (dropdown: Video Animation, Logo Animation) · Book Publication · Mobile App · Amazon Marketing · Portfolio · Call Now (`tel:`).
Footer: About Us · Terms and Condition · Cancellation Policy · Refund Policy · Privacy Policy · FAQs · Contact Us · Designer · Reviews · social links (Facebook, Twitter, Google+ (dead service), YouTube, Pinterest, Instagram) · phone · email · two postal addresses · hours "Mon–Fri 11 AM – 8 PM".

## 3. Homepage sections (in order)

1. Hero: "Online Logo Maker & Custom Design Services" / "Get a Custom Logo Made in 03:00 minutes" / business-name input + **Design** button (GET → `step1.php?cname=`).
2. Three entry blocks: *Choose the right type* (logo types), *Are you a designer?* (sell unused logos), *Online logo maker*.
3. About Us / How It Works tabs (`#tab_sec1`, `#tab_sec2`) with long copy.
4. Why Us — six benefits: Unique & Exclusive Designs, Professionalism with Timeliness, Highly Diversified Portfolio, Guaranteed Satisfaction, In-house Design Team, One Stop Shop.
5. "Try our Online Logo Maker" CTA band (Start Now).
6. ROI copy block + "What logo design services are you looking for? Start Now".
7. Video testimonials (3 YouTube embeds) + "Join 1,000+ happy customers".
8. Text testimonials ("rated 4.5 by 8503 customers").
9. "Join Our Logo Design Team — Apply Here" (opens resume modal: name, email, subject, message, file upload).
10. "Need help?" contact form (name, email, phone, service, message, consent).
11. Footer.

## 4. Logo engine (`step1.php`)

The publicly observable "Logo Engine" is **a six-field lead-capture wizard**, not a logo generator:

| # | Field | Required |
|---|---|---|
| 1 | Company name (pre-filled from `cname`) | yes |
| 2 | Slogan | optional |
| 3 | Industry (55 options) | optional |
| 4 | Keyword | optional |
| 5 | Email | yes (regex validated client-side) |
| 6 | Phone | optional |

Full-screen gradient UI, left/right arrows, Enter advances, "Step 1" keyboard icon, decorative **3-minute countdown timer**. "Go to next Step" POSTs the serialized form to `step-store.php` via AJAX, then redirects to `selectPackages.php?<same query string>`. `step2.php`–`step5.php` return 404. No logo concepts, editor, or downloads are reachable without credentials. The FAQ describes a keyword-matching "design engine" over designer-submitted logos; that engine is not publicly exposed.

**Consequence:** the spec's logo maker (concepts, editor, mockups, downloads) has no public reference to replicate. We implement an original template-based SVG engine (see FEATURE-PARITY). We do not claim parity with the proprietary engine.

The 55 industries are reused as the industry taxonomy (a plain factual list).

## 5. `selectPackages.php`

A "Thank you ☺" landing reached after the wizard. One offer card: "Custom Logo Design For Professional Businesses — Starting from $49", bullets (unique designs, copyrights, vector files, hi-res, master files, money-back guarantee), buttons **Visit Portfolio** / **View Packages** (`pricing.php#LogoPackages`). No package choice is actually made on this page.

## 6. Pricing (`pricing.php`) — provisional source of truth

Anchored sections: 3-in-1 Bundles, 2-in-1 Bundles, Diamond (special offer), Logo Packages, Animated Logo, Branding Kits, Website Packages, plus the Award Winning and Extensive Premium plans. Every **Order Now** is `<a class="discuss-now-btn" data-package="bundle3-basic" href="#">`, i.e. it hands a package slug to a chat/lead popup; there is **no cart or checkout**.

| Category | Package | Price | Compare-at | Key features (abridged) |
|---|---|---|---|---|
| Logo | Bronze | $49 | — | 2 concepts, 3 revisions, no hi-res files, 48 h |
| Logo | Silver | $99 | — | 4 concepts, 6 revisions, vector PDF, 48 h, HQ PNG/JPEG, 100% ownership |
| Logo | Gold | $139 | — | 6 concepts, unlimited revisions, EPS/PDF, 24–48 h, PNG/JPEG, ownership |
| Logo | Platinum | $189 | — | unlimited concepts & revisions, editable AI, EPS/PDF, PNG/JPEG, ownership, business card design |
| Promo | Diamond | $499 | — | 10 concepts, unlimited revisions, all formats, stationery (250 printed cards, card/letterhead/envelope/social covers), 1-page dynamic website, 5 stock photos |
| Promo | Award Winning | $399 | — | unlimited concepts/revisions, 24 h, all formats, card, flyer, 2 social covers, guarantees |
| Promo | Extensive Premium | $599 | — | unlimited concepts/revisions, 48 h, all master files, 15+ collateral items |
| Animated logo | Bronze | $299 | — | up to 4 s, 1920×1080, 72 h, template-based |
| Animated logo | Silver | $399 | — | up to 8 s, custom text-based animation |
| Animated logo | Gold | $499 | — | up to 10 s, tagline voice-over, motion graphics |
| Animated logo | Platinum | $899 | — | up to 20 s, element 3D effects |
| Branding kit | Basic | $59 | — | business card, letterhead, envelope |
| Branding kit | Startup | $99 | — | + email signature, 2 social covers |
| Branding kit | Pro | $149 | — | + T-shirt, web banner |
| Branding kit | Corporate | $199 | — | + 4 social covers, signage, car stickers |
| Branding kit | Ultimate | $499 | — | 16 deliverables |
| Website | Static | $699 | — | 5 pages, slider, 3 banners, favicon |
| Website | Dynamic | $1,199 | — | 5 dynamic pages, 10 stock images, 5 banners, social integration |
| Website | E-Commerce | $1,699 | — | unlimited pages, cart, payments, inventory, 50 products/10 categories |
| Website | Portal | from $2,999 | — | job/social/media/real-estate/medical/news/enterprise portal |
| 2-in-1 | Basic | $89 | $108 | Bronze logo + Basic kit |
| 2-in-1 | Pro | $219 | $248 | Silver logo + Pro kit |
| 2-in-1 | Corporate | $299 | $338 | Gold logo + Corporate kit |
| 2-in-1 | Ultimate | $599 | $668 | Platinum logo + Ultimate kit |
| 3-in-1 | Basic | $499 | $557 | Single-page website ($399) + Silver logo + Basic kit |
| 3-in-1 | Pro | $999 | $1,087 | Static website + Platinum logo + Corporate kit |
| 3-in-1 | Corporate | $1,499 | $1,587 | CMS website ($1,199) + Platinum logo + Corporate kit |
| 3-in-1 | Ultimate | $1,999 | $2,387 | E-com website + Platinum logo + Ultimate kit |

Video animation (`animated-videos.php`): Bronze $499, Silver $799, Gold $999, Platinum $1,499 (60 s, script, storyboard, VO; 4/3-week deadlines). Book writing: "from $2.95/page".

## 7. Pricing inconsistencies found

| # | Location | Conflict |
|---|---|---|
| 1 | FAQ "Does Logo orbit offer any logo package?" | Bronze **free**, Silver **$79**, Gold **$149**, Platinum **$199** vs pricing page $49 / $99 / $139 / $189 |
| 2 | FAQ "branding packages" | Basic **$29**, Startup **$59**, Pro **$79** vs pricing page $59 / $99 / $149; FAQ Pro kit includes a "brand book" not listed on pricing page |
| 3 | 3-in-1 Basic | lists a "Single Page Website $399" that is not sold as a standalone website package |
| 4 | 3-in-1 Corporate | "CMS Website $1,199" is the price of the *Dynamic* package |
| 5 | Bundle compare-at maths | 3-in-1 Ultimate parts sum to $2,387 ✓; 3-in-1 Pro $699+$189+$199 = $1,087 ✓; 3-in-1 Corporate $1,199+$189+$199 = $1,587 ✓; all 2-in-1 sums ✓ |
| 6 | Homepage | "rated 4.5 by 8503 customers"; Reviews page "20,000+ businesses", "4.7★", per-platform 4.4/4.5/4.9 — mutually inconsistent and belong to the reference brand |
| 7 | About / Home | "15+ years", Award package "20+ years", Extensive plan "25+ years" art directors |

Per the brief, the pricing page is used as the provisional source of truth. Seeded prices are marked `needs_owner_approval` in docs/PROGRESS.md and are all editable in admin. Video-animation and book packages are seeded from their own pages for the same reason. Statistics in item 6–7 are **not** reused.

## 8. Portfolio (`portfolio.php`)

Single page, ~220 images, client-side class filtering via `data-filter`: Industry (Apparel & Fashion, Construction, Cleaning Services, Fitness, Photography, Real Estate, Realty/Mortgage, Technology) and type (Logo, Website, Branding, Social Media Banner, Stationery). No detail pages, no load-more, lightbox on click. `?website` query param variants exist.

## 9. Designer program (`designer.php`, FAQ "For Designer")

Marketing copy for selling *unused logo concepts* into the engine for 10–40 % commission. Sign-up form: full name, email, password, user type (radio), terms. Homepage "Apply Here" opens a separate resume form (name, email, subject, message, file). Payout system is described but not observable. **We implement application + admin review only; no commission/payout system** (spec §10).

## 10. Service pages

- **Website design** — hero, UX copy, four plans (Static/Dynamic/E-commerce/Portal), 7-phase process (Analysis, Planning, Design, Content, Development, Testing, Deployment), portfolio.
- **Logo animation** — showreel, why (unique, industry-specific, unlimited revisions), 5 animation types (2D, 3D, Template-based, Intro/Outro voice-over, Mascot), works filter, 4 plans with Dropbox sample links.
- **Video animation** — 6 styles (2D character, 2D graphic, explainer, whiteboard, 3D, kinetic typography), 4 plans, 6-step process (Briefing, Scripting, Storyboard, Voiceover, Animation, Sign off).
- **Book publication**, **Mobile app**, **Amazon marketing** — long-form marketing pages, no pricing tables except book "$2.95/page".

## 11. Legal & utility

Privacy, Terms (operated by "Orbit Technologies LLC"), Cancellation, Refund, FAQs (three groups: For Designer, For Account, Buying), Contact, Reviews ("Wall of Love", Trustpilot/Google/video filter), About, Mission & Vision. Legal copy belongs to the reference operator and is **not** reused; we ship neutral templates flagged for legal review.

## 12. Limitations

- Logo-engine back end (`step-store.php`), designer dashboard and any customer area require submission/credentials — not inspected.
- Order Now popup is driven by the chat/lead script and did not render a DOM modal in headless mode; the observed behaviour is "hand the package slug to sales".
- Asset licensing is unknown → no reference image, video, font or logo is copied into this project (see ASSET-INVENTORY).
