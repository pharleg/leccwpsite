# Redirects Implementation Plan

**Goal:** A complete Wix→WordPress 301 redirect map so no ranking/link equity is lost at cutover, importable into Rank Math with an `.htaccess` fallback, plus an automated post-cutover verifier.

**Architecture:** A builder script turns three inputs — a deterministic pages map, a category slug map, and a product slug match (Wix product-page slug → imported Woo product slug) — into `301-map.csv`. From that single source it emits the Rank Math import CSV and an `.htaccess` fallback. `verify-redirects.js` reads the map and asserts each old URL 301s to the right target (run post-cutover against the live domain).

**Tech:** Python builder (robust CSV), Node verifier (native fetch). No deps.

## Global Constraints
- Old host (pre-cutover): `https://www.lakeerieclothing.com`. New paths are root-relative.
- Category base: Woo `/product-category/<slug>`. Product base: Woo `/product/<slug>`.
- Every redirect is **301** (permanent).
- Product mapping is by matched slug, NEVER a blind prefix rewrite (Woo slugs derive from product names and differ from Wix `/product-page/` slugs).
- Unmatched product URLs are reported, not silently dropped.

## File Structure
```
redirects/
  build_redirects.py       pages + category maps + product matcher -> outputs
  data/
    wix-products.txt        all Wix /product-page/ URLs (from sitemap)
    woo-products.tsv        slug<TAB>name from live Woo (pulled post-import via SSH)
  301-map.csv              old_url,new_path,type  (source of truth)
  rankmath-import.csv      Rank Math redirect-manager import format
  htaccess-fallback.txt    Apache 301 rules
  verify-redirects.js      hits each old_url, asserts 301 -> new_path
```

## Tasks
1. **Pages + category map (now).** Deterministic mappings in `build_redirects.py`:
   - `/about-us`→`/about`, `/the-back-bay-club`→`/back-bay-club`, `/partner-with-us`→`/partner-with-us`, `/blog`→`/blog`, `/shop`→`/shop`, `/reviews-collection-page`→`/`, `/reviews-thank-you-page`→`/`, `/blank`→`/`.
   - `/category/<slug>`→`/product-category/<slug>`, with `lake-erie-clothing-all-products`→`all-products`; all other category slugs identity.
   Generate the pages+categories portion of `301-map.csv`.
2. **Product match (post-import).** Pull `woo-products.tsv` (slug+name) from live Woo over SSH. Normalize both Wix `/product-page/` slugs and Woo slugs (lowercase, strip punctuation, collapse dashes) and match. Emit `/product/<woo-slug>` targets. Report unmatched both directions.
3. **Emit formats.** From `301-map.csv` generate `rankmath-import.csv` and `htaccess-fallback.txt`.
4. **Verifier.** `verify-redirects.js` reads `301-map.csv`, requests each old_url with redirects disabled, asserts status 301 and Location resolves to new_path. Run post-cutover; report failures.

## Verification
- Builder: output CSV parses; counts match input (12 categories, N core pages, matched products + unmatched list).
- Verifier: run after DNS cutover against the live domain; 100% expected 301→correct-target or the failures are listed.
