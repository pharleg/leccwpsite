#!/usr/bin/env python3
"""Build the Wix->WooCommerce 301 redirect map and emit Rank Math + .htaccess formats.

Inputs (in redirects/data/):
  wix-products.txt   : all Wix /product-page/ URLs (one per line)
  woo-products.tsv   : <woo_slug>\t<product_name>  (pulled from live Woo post-import)  [optional]

Outputs (in redirects/):
  301-map.csv          old_url,new_path,type
  rankmath-import.csv  Rank Math redirect-manager import
  htaccess-fallback.txt

Product URLs are matched by NORMALIZED slug (never blind rewrite). Unmatched are reported.
Usage: python3 build_redirects.py
"""
import csv, os, re, sys, unicodedata

HERE = os.path.dirname(os.path.abspath(__file__))
DATA = os.path.join(HERE, "data")
OLD_HOST = "https://www.lakeerieclothing.com"

PAGES = {
    "/about-us": "/about",
    "/the-back-bay-club": "/back-bay-club",
    "/partner-with-us": "/partner-with-us",
    "/blog": "/blog",
    "/shop": "/shop",
    "/reviews-collection-page": "/",
    "/reviews-thank-you-page": "/",
    "/blank": "/",
}

# Wix category slug -> Woo category slug (identity unless listed)
CATEGORY_SLUG_OVERRIDE = {"lake-erie-clothing-all-products": "all-products"}
WIX_CATEGORY_SLUGS = [
    "new-arrivals", "unisex-clothing", "fishing-apparel", "hoodies-sweatshirts",
    "t-shirts-tees", "womens-clothing", "youth-apparel", "customer-favorites",
    "pirate-fest-2026", "ou-rugby", "lake-living", "lake-erie-clothing-all-products",
]

# Wix product slug -> Woo product slug, for cases the normalized match can't resolve.
PRODUCT_SLUG_OVERRIDE = {
    "lake-erie-girls-stay-anchored-bow-anchor-graphic-fitted-tee":
        "lake-erie-girls-stay-anchored-bow-anchor-fitted-teeback-bay-edit",
}

# Wix product slug -> arbitrary new path (product has no 1:1 Woo successor).
PRODUCT_PATH_OVERRIDE = {
    "unisex-heavy-blend-hooded-sweatshirt": "/product-category/hoodies-sweatshirts",
}

def norm(slug):
    s = unicodedata.normalize("NFKD", slug).encode("ascii", "ignore").decode("ascii")
    return re.sub(r"-+", "-", re.sub(r"[^a-z0-9]+", "-", s.lower())).strip("-")

def read_lines(path):
    if not os.path.exists(path):
        return []
    return [l.strip() for l in open(path, encoding="utf-8") if l.strip()]

def build():
    rows = []  # (old_url, new_path, type)

    for path, target in PAGES.items():
        rows.append((OLD_HOST + path, target, "page"))

    for wix in WIX_CATEGORY_SLUGS:
        woo = CATEGORY_SLUG_OVERRIDE.get(wix, wix)
        rows.append((f"{OLD_HOST}/category/{wix}", f"/product-category/{woo}", "category"))

    # Products
    wix_urls = read_lines(os.path.join(DATA, "wix-products.txt"))
    woo_pairs = []
    tsv = os.path.join(DATA, "woo-products.tsv")
    if os.path.exists(tsv):
        for line in read_lines(tsv):
            parts = line.split("\t")
            if parts and parts[0]:
                woo_pairs.append(parts[0].strip())
    woo_by_norm = {norm(s): s for s in woo_pairs}

    unmatched = []
    matched = 0
    for url in wix_urls:
        m = re.search(r"/product-page/([^/?#]+)", url)
        if not m:
            continue
        wix_slug = m.group(1)
        if wix_slug in PRODUCT_PATH_OVERRIDE:
            rows.append((url, PRODUCT_PATH_OVERRIDE[wix_slug], "product"))
            matched += 1
            continue
        woo_slug = PRODUCT_SLUG_OVERRIDE.get(wix_slug) or woo_by_norm.get(norm(wix_slug))
        if woo_slug:
            rows.append((url, f"/product/{woo_slug}", "product"))
            matched += 1
        else:
            unmatched.append(wix_slug)

    return rows, wix_urls, woo_pairs, matched, unmatched

def write_301(rows):
    with open(os.path.join(HERE, "301-map.csv"), "w", newline="", encoding="utf-8") as f:
        w = csv.writer(f)
        w.writerow(["old_url", "new_path", "type"])
        w.writerows(rows)

def write_rankmath(rows):
    # Rank Math import: source (relative), destination, type
    with open(os.path.join(HERE, "rankmath-import.csv"), "w", newline="", encoding="utf-8") as f:
        w = csv.writer(f)
        w.writerow(["sources", "url_to", "header_code", "status"])
        for old_url, new_path, _ in rows:
            src = old_url.replace(OLD_HOST, "")
            if src == new_path:
                continue
            w.writerow([src, new_path, "301", "active"])

def write_htaccess(rows):
    lines = ["# Wix -> WooCommerce 301 redirects (fallback; Rank Math is primary)",
             "<IfModule mod_rewrite.c>", "RewriteEngine On"]
    for old_url, new_path, _ in rows:
        src = old_url.replace(OLD_HOST, "")
        if src == new_path:
            continue
        src_re = "^" + re.escape(src.lstrip("/")) + "/?$"
        lines.append(f"RewriteRule {src_re} {new_path} [R=301,L]")
    lines.append("</IfModule>")
    open(os.path.join(HERE, "htaccess-fallback.txt"), "w", encoding="utf-8").write("\n".join(lines) + "\n")

if __name__ == "__main__":
    rows, wix_urls, woo_pairs, matched, unmatched = build()
    write_301(rows)
    write_rankmath(rows)
    write_htaccess(rows)
    print(f"301-map.csv: {len(rows)} redirects "
          f"({len(PAGES)} pages, {len(WIX_CATEGORY_SLUGS)} categories, {matched} products)")
    print(f"wix product urls: {len(wix_urls)} | woo slugs loaded: {len(woo_pairs)} | unmatched products: {len(unmatched)}")
    if unmatched:
        print("UNMATCHED (need manual mapping):")
        for s in unmatched:
            print("  ", s)
