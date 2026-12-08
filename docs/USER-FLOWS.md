# User Flows

## Reference flows (as observed)

1. **Hero → logo engine → thank you.** Name in hero → `step1.php?cname=` → 6 single-field screens (name, slogan, industry, keyword, email, phone) with a 3-minute countdown → AJAX POST `step-store.php` → `selectPackages.php` "Thank you" → *View packages* → pricing → *Order Now* → chat/lead popup. No checkout exists.
2. **Pricing → Order Now →** live-chat/lead popup with `data-package` slug.
3. **Designer** → `designer.php` sign-up (name, email, password) or homepage "Apply here" resume form.
4. **Contact** → form (name, email, phone, service, message, single SMS/email consent) + reCAPTCHA.

## Implemented flows

### A. Online logo maker (template engine)
```
Hero input / Logo Types card / nav CTA
   → /logo-maker (Stage 1: name*, slogan, industry, category)          session: maker
   → /logo-maker/preferences (Stage 2: styles, icon groups, personality, colours, fonts)
   → /logo-maker/concepts (Stage 3: 12 concepts/page generated server-side from
       symbols × fonts × palettes × layouts, deterministic seed; filter by style/colour;
       ♥ favourite; Load more; "Edit")
   → POST save concept → /logo-maker/editor/{design}  (Stage 4: full editor, autosave)
   → /logo-maker/mockups/{design} (Stage 5: logo composited into 7 SVG mockups)
   → /logo-maker/packages/{design} (Stage 6: logo packages; Order → checkout with design attached)
   → /checkout/{package}?design={uuid} → order (pending payment) → confirmation
   → after admin marks order paid: customer downloads SVG/PNG per package permission
```
Guests may use stages 1–5; designs are owned by a guest token (cookie) and attached to the user on login/registration or at checkout (by email).

### B. Custom design brief
```
/custom-logo-design or /select-package "Professional design"
   → POST /brief (creates Brief draft, carries business name / style from session)
   → /brief/{uuid}/step/1..8   (Back / Next / Save & continue; each step persisted to brief_answers)
   → /brief/{uuid}/review (step 9: review, edit links, choose package) → submit
   → /checkout/{package}?brief={uuid} → order → confirmation
Skip Brief (any step) → /brief/{uuid}/skip → compact form (contact + package + consents)
   → brief.status = skipped, skipped_at_step = N, answers kept → order or inquiry
```
Refresh-safe: the UUID URL is the draft; the latest UUID is also stored in session.

### C. Pricing → checkout
`/pricing` (category tabs) → *Order now* (`/checkout/{package-slug}`) → add-ons, customer details, terms → server recalculates totals → order `DA-YYYY-XXXXXX` (status `pending_payment`) → confirmation page + emails. With no gateway credentials configured the order stays pending and the confirmation explains that a team member will send a secure payment link. Nothing is marked paid automatically.

### D. Package selection (`/select-package`)
Shows the business name in context and three routes: Online logo maker · Professional custom design (brief) · Bundles (logo+branding, logo+website) with links to portfolio and pricing.

### E. Designer application
`/designers` → application form (details, specialties, experience, portfolio URL, up to 5 files) → stored, admin notified, applicant emailed → admin approves (creates designer user + password-set email) / rejects / requests info.

### F. Lead capture
Contact page, homepage section, "Discuss your project" modal, pricing "Ask about this package". All create `leads` rows with source page, service, package, UTM/click IDs, separate SMS and email consent records.

### G. Customer portal
Register/login → saved designs, briefs, orders, invoices status, downloads (only for paid orders whose package grants the format), profile, support request.

### H. Admin
Login → dashboard counts → manage leads, orders (status/payment), briefs (incl. skipped), designs, designer applications, catalogue (packages, features, add-ons, categories), content (portfolio, testimonials, FAQs, services, pages), logo engine assets (symbols, fonts, palettes), settings.
