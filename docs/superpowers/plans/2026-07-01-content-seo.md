# Content + SEO Implementation Plan

> **For agentic workers:** this plan is research + writing (not TDD). Each task produces a file deliverable verified by inspection + an editorial/SEO review pass. Uses the SuperSEO skills. Steps use checkbox (`- [ ]`) syntax.

**Goal:** Produce keyword-targeted, on-brand copy + SEO/AEO metadata for the WordPress storefront — landing it in a better SEO position than the current Wix site.

**Architecture:** A keyword/topic-cluster strategy sets the frame. Then per-page: SuperSEO `content-brief` → `write-content`, emitting brand-voiced copy + title/meta + AEO FAQ blocks. Category and product metadata are generated at scale from patterns. All outputs are Markdown/CSV in `content/` for paste-in during the Phase-5 page build (or push via WP-CLI over SSH).

**Tech Stack:** SuperSEO skills (topic-cluster-planning, content-brief, write-content, page-audit). Rank Math consumes the titles/metas/schema on-site. No code.

## Global Constraints (verbatim brand + SEO rules)

- Brand voice: casual, nostalgic, community-focused. Lexicon: *lake life, dock, Great Lakes, Back Bay, fresh drops*, anchor/nautical, sensory lake moments. Never corporate/generic-AI.
- Locale for local SEO: **Avon, OH**; region **Great Lakes / Lake Erie**.
- Follow the SuperSEO anti-AI-slop ruleset in `write-content` (banned vocabulary/phrases/structures).
- SEO title ≤ 60 chars; meta description ≤ 155 chars; one clear primary keyword per page.
- Partner page CTA → wholesale@lakeerieclothing.com. Back Bay Club → Klaviyo signup + code **TBBC10**.
- Home: "Customer Favorites" above "Our Story".
- OU Rugby category stays hidden (no indexable landing copy pushed live).
- Every output file is brand-checked against the voice above before it's considered done.

---

## File Structure

```
content/
  seo/
    url-inventory.md          (done — current-site crawl)
    topic-cluster.md          hub/spoke keyword map + internal-linking plan
    brand-voice.md            distilled voice guide + banned/preferred words
  home.md  about.md  partner-with-us.md  back-bay-club.md
  legal/shipping.md  privacy.md  terms.md  refund.md
  categories.md               per-category: H1, intro copy, title, meta
  products-seo.md             product title/meta pattern + top-8 hero rewrites
  seo-metas.csv               every URL: slug, title, meta, primary keyword
```

---

## Task 1: Keyword + topic-cluster strategy

**Deliverable:** `content/seo/topic-cluster.md`
**Skill:** topic-cluster-planning

- [ ] Run topic-cluster-planning for a Lake Erie / Great Lakes lifestyle-apparel store based in Avon, OH. Identify the hub topic, 6–10 spokes (e.g. lake-life apparel, Great Lakes gifts, fishing apparel, nautical/anchor tees, Ohio local pride, Back Bay Club), map each spoke to existing categories/pages from `url-inventory.md`, and specify internal-linking (hub↔spoke, page→product).
- [ ] Output must name primary + secondary keywords per spoke and flag content gaps vs the current Wix site.
- [ ] Verify: every existing category in `url-inventory.md` is assigned to a spoke or explicitly deprioritized.

## Task 2: Brand voice guide

**Deliverable:** `content/seo/brand-voice.md`

- [ ] Distill `url-inventory.md` brand cues into a one-page voice guide: tone, do/don't, preferred lexicon, banned generic-AI phrasing (align with write-content's ruleset), example sentences (on-brand vs off-brand). Every later writing task references this.

## Task 3: Home page

**Deliverable:** `content/home.md` (+ rows appended to `seo-metas.csv`)
**Skills:** content-brief → write-content

- [ ] Brief then write: hero, "Customer Favorites" section (above "Our Story"), "Our Story", category teasers, Back Bay Club CTA, footer trust signals. Include SEO title, meta description, primary keyword, and an AEO FAQ block (3–5 Q&A) for FAQPage schema.
- [ ] Verify against `brand-voice.md`; title ≤60, meta ≤155; "Customer Favorites" precedes "Our Story".

## Task 4: About page

**Deliverable:** `content/about.md` (+ csv row)
**Skills:** content-brief → write-content

- [ ] Write the LECC origin/story with local Avon/Great Lakes E-E-A-T signals (who, where, why). SEO title + meta + primary keyword. Verify voice + limits.

## Task 5: Partner With Us

**Deliverable:** `content/partner-with-us.md` (+ csv row)

- [ ] Wholesale/partnership pitch, benefits, process, CTA → wholesale@lakeerieclothing.com. Keyword target around wholesale/stockist Great Lakes apparel. Verify voice + limits.

## Task 6: Back Bay Club

**Deliverable:** `content/back-bay-club.md` (+ csv row)

- [ ] Club value prop + Klaviyo signup framing + welcome code **TBBC10**. AEO FAQ block (what is it, perks, how to join). Verify voice + limits.

## Task 7: Legal pages

**Deliverable:** `content/legal/{shipping,privacy,terms,refund}.md`

- [ ] Draft Shipping, Privacy, Terms, Refund tailored to a Printify-fulfilled POD apparel store (POD production + shipping times, returns policy for POD, data/Klaviyo/analytics disclosure). Plain, accurate, not keyword-stuffed. Titles + metas (low priority, noindex optional).

## Task 8: Category metadata

**Deliverable:** `content/categories.md` (+ csv rows)

- [ ] For each of the 12 categories in `url-inventory.md`: H1, 2–3 sentence brand-voiced intro (indexable category copy), SEO title, meta description, primary keyword — mapped to its topic-cluster spoke. OU Rugby: metadata only, marked noindex/hidden.

## Task 9: Product SEO patterns + hero rewrites

**Deliverable:** `content/products-seo.md`
**Skills:** page-audit heuristics

- [ ] Define a product SEO title/meta **pattern** (e.g. `{Product} — {Category} | Lake Erie Clothing Co.`) applicable across all 68. Then hand-optimize the **top 8 hero/customer-favorite products** (title, meta, opening description paragraph) from the sample in `url-inventory.md`. Note that base descriptions come from Printify; these are the SEO overlays.

## Task 10: Assemble seo-metas.csv

**Deliverable:** `content/seo-metas.csv`

- [ ] Consolidate every page/category/hero-product into one CSV: `url_slug,page_type,seo_title,meta_description,primary_keyword,noindex`. This is the import sheet for Rank Math metadata during Phase 5. Verify: no title >60, no meta >155, every core page + 12 categories present.

---

## Execution notes
- Tasks 1–2 first (strategy + voice) — everything downstream depends on them.
- Tasks 3–9 are largely independent → parallel subagent build, each running its SuperSEO skill, each brand-checked.
- Task 10 is the barrier/assembly step.
- Blog-post migration (separate Wix sitemap) is deferred to a later content pass.
