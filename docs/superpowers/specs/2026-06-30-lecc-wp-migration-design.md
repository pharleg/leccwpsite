# LECC WordPress / WooCommerce Migration — Design Spec

**Date:** 2026-06-30
**Project:** Migrate lakeerieclothing.com from Wix Studio → WordPress + WooCommerce
**Repo:** `leccwpsite/` (build artifacts + runbook)

---

## 1. Goal & Drivers

Migrate Lake Erie Clothing Company (LECC) storefront off Wix Studio to a self-hosted
WordPress + WooCommerce stack. Land in a **better SEO position than today** — this
migration doubles as an SEO/AEO uplift, not a like-for-like port.

**Drivers:** cost (~$40/mo Wix → ~$20–25/mo), full SEO/AEO control, mobile
performance, no platform ceilings.

**Stack:**
- Hosting: SiteGround (first year ~$35)
- WordPress + WooCommerce (free)
- Theme: **Kadence** + child theme, block editor (decision rationale §4)
- SEO backbone: **Rank Math** (free)
- CDN/perf: Cloudflare (free tier)
- Build on SiteGround staging, flip DNS at cutover

---

## 2. Operating Model

Two kinds of work:

1. **Buildable code artifacts** — produced by sub-agents as files in this repo.
2. **Clickops (manual)** — SiteGround panel, WP admin, plugin config, DNS, Merchant
   Center. Sub-agents **cannot** do these. They are captured as **numbered runbook
   lists** handed to the user. User completes items, hands back completed numbers
   (e.g. "done: 3,5,7"), tracked via the task system.

**Hard gate:** a 7-item credentials block (`runbook/00-credentials.md`) gates the
entire build. Nothing server-side proceeds until those are supplied.

Credentials needed:
1. SiteGround account + staging URL/login
2. Cloudflare account access
3. Printify API key (Shop ID 19246722)
4. Klaviyo API key (company ID SsY6E6)
5. Fera Reviews account credentials
6. GTM container access (G-550SB4LTBE)
7. Domain registrar access (DNS cutover)

---

## 3. Repository Structure

```
leccwpsite/
  feeds/
    woo-client.js          WooCommerce REST wrapper (env creds, paginated)
    google-merchant.js     Google Shopping XML (RSS 2.0 + g: namespace)
    meta-feed.js           Meta catalog feed (cents-string price, retailer_id)
    validator.js           per-product required-field check; batch continues
    audit-products.js      Woo vs Printify count/dupe/missing audit
    test/                  unit + spec-validation tests
    .env.example
  theme/
    kadence-child/
      style.css
      functions.php        design-system vars, JSON-LD injection hooks
      assets/design-system.css
  schema/
    organization.json      JSON-LD templates (only what Rank Math misses)
    product.json           Product + Offer + AggregateRating (Fera)
    faqpage.json           AEO answer blocks
  redirects/
    301-map.csv            old Wix URL → new WP slug
    rankmath-import.csv     Rank Math redirect-manager import format
    htaccess-fallback.txt
    verify-redirects.js     crawl old URLs, assert 301 → correct target
  content/
    seo-metas.csv          per-URL: title, meta description, slug, target keyword
    home.md  about.md  partner-with-us.md  back-bay-club.md
    legal/  (shipping, privacy, terms, refund)
    seo/                   keyword research + content briefs per page
    topic-cluster.md       store-wide hub/spoke map
  runbook/
    00-credentials.md      blocker gate
    phase1.md … phase6.md  numbered clickops checklists
  docs/superpowers/specs/
    2026-06-30-lecc-wp-migration-design.md   (this file)
```

---

## 4. Theme Decision — Kadence

**Chosen: Kadence + child theme, native block editor.**

Over GeneratePress because: native WooCommerce product/cart/checkout styling, built-in
header/footer builder, Kadence Blocks for layout, strong Core Web Vitals defaults.
GeneratePress is lighter but requires more manual WooCommerce styling work — not worth
it for a product-heavy store. Free tier sufficient.

**Design system** (set as global styles in customizer + child-theme CSS vars):
- Colors: Cream `#f5f1ea`, Navy `#2b3d52`, Coral `#c96b4a`, Teal `#2e6b5e`
- Fonts: Cormorant Garamond (headings), Jost (body)

---

## 5. Component Designs

### 5.1 Feeds (Node.js)

Rebuilt fresh (not ported from pharleg/lecc-google-merchant-feed or
pharleg/lecc-product-feed).

- **`woo-client.js`** — wraps WooCommerce REST v3. Reads consumer key/secret from
  `.env`. Paginated `GET /products` (+ variations). Single source of product truth
  for both feeds.
- **`google-merchant.js`** — emits Google Shopping XML. Required fields: `g:id`,
  `title`, `description` (HTML-stripped), `link`, `image_link`, `availability`
  (in_stock/out_of_stock), `price`, `brand`, `gtin`/`mpn`, `condition` (`new` default).
- **`meta-feed.js`** — emits Meta catalog feed. Required: `id`, `title`, `description`
  (HTML-stripped), `availability`, `condition`, `price`, `link`, `image_link`, `brand`,
  `retailer_id`.
- **`validator.js`** — checks each product against the target platform's required-field
  list before emit. Structured error `{ field, platform, message, productId }`. Valid
  products emit; invalid flagged + logged. **Batch never aborts for one bad product.**
- **Delivery:** generators write static feed files. Files hosted at a stable URL;
  Merchant Center + Meta pull on schedule. Run via cron / GitHub Action. Decouples
  from API rate limits.

**Price handling.** Price value is pulled **live per product** from the Woo REST
response (`price`/`regular_price`) — never hardcoded. The two feeds differ only in
output *format*: Google = decimal + currency (e.g. `14.99 USD`), Meta = integer-cents
string + currency (e.g. `1499 USD`). A shared `formatPrice(amount, platform)` helper
converts the live value to each platform's required shape.

**Product identifiers (apparel reality).** Printify POD apparel generally has **no
GTIN/UPC**; the Printify Woo plugin sets a per-variant **SKU** and does **not** set
brand. Identifier strategy:
- `brand` → store-level default `Lake Erie Clothing Company` (overridable per product).
- `mpn` → mapped from the Woo SKU.
- `gtin` → omitted when absent; Google feed sets `identifier_exists: false` so products
  still pass review without a GTIN. Meta uses the SKU as `retailer_id` and tolerates
  missing GTIN.
- **Phase-2 runbook step** audits the actual Printify-populated Woo fields (does SKU
  land? any GTIN?) to confirm this mapping before feeds go live. `fieldMappings` stay
  flexible enough to hold per-field overrides + store-level defaults.

### 5.2 Product Migration

Printify WooCommerce plugin auto-imports products. **Printify remains source of truth**
for all POD products — no manual product entry in WP.

- Clickops (runbook): install plugin → connect Shop 19246722 → bulk publish → set
  **OU Rugby** category to hidden (catalog-hidden visibility).
- `audit-products.js` — read Woo via REST, compare product count to Printify, flag
  duplicates and missing items. Covers the duplicate-detection PrintWixSync did. Once
  confirmed functional, PrintWixSync repo retired.

### 5.3 SEO Backbone — Rank Math

Rank Math (free) owns: schema framework, XML sitemaps, meta-tag management, redirect
manager, 404 monitor, Google Search Console integration.

We **supplement, never duplicate**:
- `schema/` JSON-LD injected via child-theme `functions.php` only for gaps: complete
  Product + Offer + AggregateRating (Fera reviews), FAQPage (AEO), Organization.
- Disable theme/WooCommerce default product schema to prevent double-markup.

### 5.4 SEO Content (hybrid + level-up)

1. Crawl current lakeerieclothing.com sitemap → inventory existing copy + every live URL.
2. Per page run SuperSEO skills (`keyword-deep-dive`, `content-brief`, `write-content`):
   keyword-targeted copy, SEO titles, meta descriptions, AEO FAQ answer blocks.
3. `topic-cluster-planning` → store-wide hub/spoke (coastal / Lake Erie apparel keywords).
4. Output: `content/<page>.md` + `content/seo-metas.csv`.

Pages: Home (Customer Favorites above Our Story), About, Partner With Us
(`/partner-with-us` → wholesale@lakeerieclothing.com), Back Bay Club, legal (Shipping,
Privacy, Terms, Refund), plus product titles/metas.

### 5.5 Redirects

- Crawl Wix sitemap → every live URL.
- Map each → new WP slug → `301-map.csv`.
- Emit `rankmath-import.csv` (redirect-manager import) + `.htaccess` fallback.
- `verify-redirects.js` — hit each old URL, assert `301` → correct target. Run
  post-cutover.

### 5.6 Integrations (Phase 3, mostly clickops)

- Klaviyo WooCommerce plugin (replaces Wix/Zapier path), company ID SsY6E6.
- Fera Reviews WooCommerce version → feeds AggregateRating schema.
- GA4 via GTM (G-550SB4LTBE) — update existing container.
- Back Bay Club signup form → Klaviyo list (TBBC10 welcome code).

---

## 6. Build Phases

| Phase | Title | Buildable artifacts | Clickops (runbook) |
|-------|-------|---------------------|--------------------|
| 0 | Credentials | — | `00-credentials.md` (gate) |
| 1 | Environment | child theme, design-system CSS | SiteGround, WP+Woo, theme install, Cloudflare |
| 2 | Products | `audit-products.js` | Printify plugin, connect shop, publish, OU Rugby hidden, **audit SKU/GTIN/brand fields** |
| 3 | Integrations | Fera schema hook | Klaviyo, Fera, GTM/GA4, Back Bay form |
| 4 | Feeds | `woo-client`, `google-merchant`, `meta-feed`, `validator`, tests | host feed URLs, register in Merchant Center + Meta |
| 5 | Pages + Content | `content/*` copy, metas, SEO research, schema JSON-LD | build pages in WP, paste copy/metas |
| 6 | SEO + Cutover | `301-map.csv`, `verify-redirects.js`, sitemap | DNS cutover, GSC resubmit, remove Wix, GA4 double-track check |

Phases 1–4 are largely independent once credentials land → parallel sub-agent batches
where dependencies allow (feed code, redirect crawl, content research can all proceed
before the server exists).

---

## 7. Testing & Verification

- **Feeds:** unit tests + validation against Google/Meta required-field specs (§5.1).
- **Products:** `audit-products.js` reconciliation report.
- **Redirects:** `verify-redirects.js` automated crawl-assert (every old URL → 301 → target).
- **Schema:** Google Rich Results Test (runbook step).
- **Performance:** PageSpeed / Lighthouse on staging + post-cutover (runbook step).
- **Analytics:** GA4 no-double-tracking verification (runbook step).
- **Merchant Center:** all products reach Approved status (runbook verification).

---

## 8. Out of Scope / Notes

- Wix POS lost in migration — Square standalone or WooCommerce + Square for
  markets/events. Tracked separately, not in this spec.
- Old Wix order history: CSV export archived; new site starts fresh from go-live.
- PrintWixSync repo retired once Printify Woo plugin + `audit-products.js` confirmed.
- Printify is source of truth — all POD product updates go to Printify first.

---

## 9. Decisions Locked

- Output = code artifacts + numbered runbook lists (user executes clickops).
- Feeds rebuilt fresh in this repo (Node.js, static-file delivery).
- Theme = Kadence + child theme.
- SEO = Rank Math backbone + supplemental JSON-LD; copy SEO-maxed via SuperSEO skills.
- Approach A repo structure (§3).
