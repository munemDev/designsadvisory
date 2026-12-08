# Asset Inventory & Replacement Checklist

**Policy:** asset rights for the reference site were not provided, so **no image, video, font, logo, testimonial, review, address or legal text was copied** from logoorbit.com. Nothing is hot-linked. Every visual in this build is either (a) original work generated for this project, (b) an open-licence font, or (c) a clearly labelled development placeholder.

## Reference assets observed (not imported)

| Type | Location on reference | Count (approx.) | Permission | Action |
|---|---|---|---|---|
| Portfolio images (logo, web, branding, social, stationery) | `/frontend/assets/…` portfolio grid | ~220 | Unknown | Not imported. Replace via Admin → Portfolio once rights confirmed |
| Hero / service background photos | various | ~30 | Unknown | Not imported |
| Commercial videos | `/frontend/assets/videos/web_commercial_HD.mp4`, `compress.mp4` | 2 | Unknown | Not imported |
| Video testimonials | YouTube `iWWRjBnSdxk`, `h9AnqwY0PzA`, `OnhRo18bmrk` | 3 | Belongs to reference brand | Not used |
| Animated logo samples | Dropbox links | 8 | Unknown | Not used |
| Brand logo | Logo Orbit wordmark | 1 | Not ours | Not used |
| Text reviews (Trustpilot/Google) | `/reviews` | many | Belong to reference brand | Not used |
| Legal copy (Orbit Technologies LLC) | legal pages | 4 | Not ours | Not used; neutral templates written |

## Assets shipped in this repository

| Path | What | Source / licence | Status |
|---|---|---|---|
| `resources/logo-engine/symbols.php` → `logo_symbols` table | 40 SVG icon symbols + 6 monogram containers | Original, drawn for this project | Production-usable |
| `public/assets/fonts/logo/*.woff2` | Logo-engine fonts | Google Fonts, SIL OFL 1.1 (redistribution allowed) | Production-usable; keep `OFL.txt` |
| `public/assets/fonts/site/*.woff2` | Site UI fonts (Bricolage Grotesque, Manrope) | SIL OFL 1.1 | Production-usable |
| `public/assets/images/brand/*` | Placeholder brand mark (configurable) | Original | **Replace** with approved brand logo |
| `public/assets/images/portfolio/**` (generated SVG) | Sample concept artwork rendered by our own engine with fictional names | Original | **Development placeholder** — shown with a "Sample concept" badge (`portfolio_items.is_placeholder`) |
| `resources/views/components/mockups/*` | SVG mockups (card, letterhead, web header, social, signage, packaging, T-shirt) | Original | Production-usable |
| `public/assets/images/og-default.png` | Social share image | Original | Replace with brand artwork |

## Replacement checklist (owner action)

- [ ] Approved brand name, logo (SVG + PNG), favicon → Admin → Settings.
- [ ] Real portfolio items with documented rights → Admin → Portfolio; then delete placeholders (`is_placeholder = 1`).
- [ ] Verified testimonials (with written permission) → Admin → Testimonials.
- [ ] Video testimonials (approved files or YouTube IDs) → Admin → Testimonials (type = video).
- [ ] Animated-logo sample videos → Admin → Packages → samples.
- [ ] Legal pages reviewed by counsel → Admin → Pages.
- [ ] Business address, phone, email, social links → Admin → Settings.
- [ ] Final package prices approved → Admin → Packages (see REFERENCE-AUDIT §7 for conflicts).

## Machine-readable manifest

`database/data/asset-manifest.json` lists every shipped asset with: `source_url` (null for original work), `local_path`, `category`, `file_type`, `usage`, `permission_status`, `replacement_status`.

## Site imagery added in the visual uplift (2026-12-08)

All files live in `public/assets/images/site/` and are served with `asset()`. Nothing is hotlinked.

| Folder | Files | Source | Status |
|---|---|---|---|
| `hero/` | studio.webp, studio-poster.webp, studio.mp4, studio-720.mp4 | Copied from the team's earlier project `Logo-Orbit-Clone-v4/public/assets/hero`. AI-generated scene with fictional brands (EverPeak, PulseLab, GreenHive, NovaTech). | Confirm the team holds the generation rights before launch. |
| `about/` | desk, desk-crop, moodboard, studio (.webp) | Same project, AI-generated workspace scenes, no real brands. | Same as above. |
| `identity/` | apparel, apps, brand-identity, business-cards, lifestyle, packaging, social, stationery, websites (.webp) | Same project, AI-generated mockups of fictional brands (Salt, Pulse, Ember, Verde, Bloom, Lumi, Crust, North, Ridge). | Same as above. |
| `promos/` | logo-maker(-cut), logo-types(-cut) (.webp) | Same project, AI-generated. | Same as above. |
| `services/` | amazon, book, branding, intro-*, logo-design, mobile, video, website (.webp) | Same project, AI-generated. | Same as above. |
| `why/` | unique, timely, portfolio, satisfaction, team, one-stop (.webp) | Same project, AI-generated. | Same as above. |
| `team/` | team.jpg | Same project. Appears to be a Pexels stock photo (overhead team at a table, photographer "fauxels"). | Verify against the Pexels licence and record the original URL before launch. |

**Deliberately not imported** from that project: `portfolio/logo/*`, `portfolio/animated/*`, `trust-*.png` and `avatar-*.png`. They show real client brands and real or likely-real people (for example, "Doug Turner Law Consulting"). They may be used only with written permission from each client. Once permission is confirmed, add them through Admin → Portfolio with `permission_on_file`.

## Portfolio — the team's own work

| Folder | Files | Source | Status |
|---|---|---|---|
| `public/assets/images/portfolio/work/logo-design/` | 12 logo presentations (.webp) | Supplied by the team from `assets for website portfolio/logo`. | Team's own client work. Confirm each client is happy to be shown publicly. |
| `public/assets/images/portfolio/work/branding/` | 12 branding mockups (8 landscape, 4 portrait) | Supplied by the team from `assets for website portfolio/branding`. | Same as above. Check the mockup templates' licences allow portfolio use. |
| `public/assets/images/portfolio/work/website-design/` | 12 device mockups + 12 full-page screenshots (`*-full.webp`) | Supplied by the team from `assets for website portfolio/website`. | Same as above. |

The originals were 400 px wide. They were upscaled 2× (Lanczos3 plus light sharpening) and converted to WebP. This is a resize, not an AI upscale, so fine detail cannot be recovered. Sharper results need higher-resolution exports from the source files. The `all/` folder contained only duplicates of the other three and was not imported.

The data is in `database/data/portfolio-work.json` and is loaded with `php artisan db:seed --class=PortfolioWorkSeeder`, which is idempotent and matches items by slug. Item titles were read from the artwork; where the brand name was not legible, a descriptive title was used. Edit the titles in the JSON file and re-run the seeder.

## AI-generated media (Higgsfield, 2026-12-08)

| File | What | Model / job |
|---|---|---|
| `public/assets/images/site/hero/brand-loop.mp4`, `brand-loop-720.mp4`, `brand-loop-poster.webp` | Homepage hero background loop (transcoded HEVC → H.264, ping-pong, faststart). Abstract, no brands. | Higgsfield seedance_2_5 |
| `public/assets/images/site/about/collage-stationery.webp` | New scene of the studio's own Austin Quarter Kitchen stationery (logo is the team's real work; props and layout AI-generated from the original portfolio image) | gpt_image_2_6, job 08bde9ec-1251-476d-86f8-dedc76f199db |
| `public/assets/images/site/about/collage-bag.webp` | New scene of the team's Really by Relle bag design | gpt_image_2_6, job 55ce4bda-1de6-4356-9136-ce34d9cfc1e3 |
| `public/assets/images/site/about/collage-badge.webp` | Team's Saluda Sports logo shown as an illuminated wall sign | gpt_image_2_6, job 6caf12eb-5399-4fb7-9233-93628b807436 |

Reference inputs were the team's own portfolio files in `portfolio/work/`. The renders are presentation mockups, not photos of installed client work.
### Hero logo strip
`public/assets/images/site/hero/logos/*.webp`: transparent cut-outs of six of the team's own logos (Alpha Elite, Yellow Hammer, Visionary House, Ownage Ink, Steel Fishing, Sheri Holloway), made from `portfolio/work/logo-design/*`. Five were cut out with the Higgsfield background remover; Sheri Holloway was keyed locally (light artwork on black). No third-party logos are used.

Update: the hero strip now uses `public/assets/images/site/hero/clients/*.png` (American Grappler, LifeChangers, Wilshire Realty, Competent Caregiving, Mid Atlantic, Premier Security). These white logo marks were copied from logoorbit.com, which the client states is their own site and work. They are served locally, not hotlinked. The `hero/logos/*.webp` cut-outs are no longer referenced.

Hero video (current): `public/assets/images/site/hero/sketch-loop.mp4` (1280×720), `sketch-loop-540.mp4` (mobile) and `sketch-loop-poster.webp`. AI-generated with Higgsfield seedance_2_5, job 9670611e-93e3-4e08-b6c0-8c0cbb37bfcb, 10 s. Shows a hand sketching an abstract mark and colouring it with markers; no brands. Re-encoded to H.264 with faststart and 0.4 s fades so the loop point is soft. The older `brand-loop*` and `studio*` files are no longer referenced.

Hero video (current, replaces sketch-loop): `public/assets/images/site/hero/story-loop.mp4` (1280×720, 22.8 s), `story-loop-540.mp4` (mobile) and `story-loop-poster.webp`. Five AI-generated scenes (Higgsfield seedance_2_5, 5 s each) joined with 0.6 s crossfades: pencil sketch (job 1a0a7322-ea4c-4ab9-8723-e8bdee34a444), tablet vector work (8b77b699-f464-4cc5-9e74-3a8c328c2058), business cards (46a4cc5c-2b99-447b-b5ca-97e033ef986a), lit storefront sign (e8fb8986-ae3f-40f3-8a49-0ef9b575e065), and cup, tote and phone (dbd5341b-285d-47ca-940f-feffdc5e7c59). The leaf mark is an invented, abstract symbol with no lettering and no real brand.

### Services bento (home)
`public/assets/images/site/svc/{logo-design,branding,website-design,business-stationery}.webp`: Higgsfield gpt_image_2_6 re-renders (about 20% changed) of the team's own portfolio pieces (Alpha Elite, Maria Bella, Final Touch Events, Austin Quarter Kitchen). Job IDs: dc7847e4-8d6c-4e44-b99f-0e973fdcc668, 33498985-aa7a-49bf-8d28-10b7ef9ea793, dfd65d4a-a824-42db-96d7-dfa4edb78bfd, b0bcc724-8793-4c55-81fc-223e9f3da387. Presentation mockups, not photos of installed work.

### Entry cards (home)
`public/assets/images/site/entry/{logo-types,designers,logo-maker}.webp`: Higgsfield gpt_image_2_6, generated in the site palette (emerald #00C896, mint, dark ink). Minimal versions, jobs 36b8b139-6570-4117-b7ec-23b870245820, e07cd546-1168-4be6-bf48-55d47f701d12, fd545d30-254a-4f45-a3f1-099b15a79797. Abstract shapes only; no text and no real brands.

## Logo maker showcase mockups (2026-12-08)

| File | Source | Notes |
|---|---|---|
| `public/assets/images/site/maker/cards.webp` | Higgsfield gpt_image_2_6, job `e7d1a2d9-284e-435b-a63d-8e10e0fc2de4` | AI-generated business-card mockup of the fictional demo logo "Atlas Freight". |
| `public/assets/images/site/maker/sign.webp` | Higgsfield gpt_image_2_6, job `b715176d-3e30-4b8c-a3ed-f0020b0b2d1c` | AI-generated office-sign mockup of the same fictional demo logo. |

## Testimonial reviewer photos

Reviewer photos are uploaded per review in Admin → Testimonials → "Reviewer photo" (`storage/uploads/testimonials`). Use only real reviewers' own photos, with their permission. No stock or AI faces.

## Entry cards v3 — sketchbook style (2026-12-08)

Replaces the minimal entry images. Higgsfield gpt_image_2_6, styled after a user-supplied reference photo, in site colours (#00C896 / #101820 / #EAFBF5). "Verdant" is a fictional placeholder word.

| File | Job |
|---|---|
| `public/assets/images/site/entry/logo-types.webp` | `d28f1af9-a528-4757-806d-a5bd5a53b3dc` |
| `public/assets/images/site/entry/designers.webp` | `d46e13b7-d103-4065-b30c-b90bcf3ea5a0` |
| `public/assets/images/site/entry/logo-maker.webp` | `0b65f55e-3aee-4146-ac88-3f69f9ae6f49` |

## Contact section image (2026-12-08)

`public/assets/images/site/help/contact-desk.webp` comes from Higgsfield gpt_image_2_6, job `3fe4849f-4bfb-4150-b2ee-fd525c39274b`. It uses the same sketchbook style and site colours as the entry cards, and replaces the low-res Top Dog portfolio photo.

## Services bento v3 — cohesive 3D set (2026-12-08)

Replaces the earlier services bento images. Higgsfield gpt_image_2_6, dark ink with emerald/mint, no real brands.

| File | Job |
|---|---|
| `public/assets/images/site/svc/logo-design.webp` | `260a5a2e-4a45-49c3-9bb7-85e1df48b27c` |
| `public/assets/images/site/svc/branding.webp` | `55859064-2692-4a86-8fc5-2ddb35db6a01` |
| `public/assets/images/site/svc/website-design.webp` | `65d1b7a5-3918-4e58-a826-1fe63f514c8f` |
| `public/assets/images/site/svc/business-stationery.webp` | `aabd2798-7e86-449a-a5df-89480a7cd7af` |
| `public/assets/images/site/svc/social-media-design.webp` | `4139cfed-cfc5-4c11-92bc-28252033bebc` |
