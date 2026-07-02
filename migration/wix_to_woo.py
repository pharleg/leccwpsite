#!/usr/bin/env python3
"""Transform a Wix Stores product export CSV into a WooCommerce product-import CSV.

Wix export shape: rows grouped by `handle`, with fieldType PRODUCT | VARIANT | MEDIA.
  PRODUCT row  -> name, plainDescription (HTML), categorySlugs, option names, visibility
  VARIANT rows -> price, sku, inventory, option choices (productOptionChoices1..6)
  MEDIA rows   -> `media` = Wix media id -> https://static.wixstatic.com/media/<id>

Output: WooCommerce CSV importer format. Variable products get a parent row (Type=variable)
plus one Type=variation row per variant. Products with no variants become simple products.
Every product is tagged `wix-import` so the whole batch can be removed in one step at cutover.

Usage: python3 wix_to_woo.py <wix_export.csv> <out_woo.csv>
"""
import csv, sys, collections

WIX_MEDIA_BASE = "https://static.wixstatic.com/media/"

# Slug -> display name overrides; everything else is title-cased.
CAT_NAME = {
    "ou-rugby": "OU Rugby",
    "t-shirts-tees": "T-Shirts & Tees",
    "lake-erie-clothing-all-products": "All Products",
    "hoodies-sweatshirts": "Hoodies & Sweatshirts",
    "pirate-fest-2026": "Pirate Fest 2026",
}

def cat_name(slug):
    slug = slug.strip()
    if not slug:
        return ""
    if slug in CAT_NAME:
        return CAT_NAME[slug]
    return " ".join(w.upper() if w == "ou" else w.capitalize() for w in slug.split("-"))

def media_url(mid):
    mid = (mid or "").strip()
    return WIX_MEDIA_BASE + mid if mid else ""

def uniq(seq):
    seen, out = set(), []
    for x in seq:
        if x and x not in seen:
            seen.add(x); out.append(x)
    return out

WOO_HEADER = [
    "Type", "SKU", "Name", "Published", "Is featured?", "Visibility in catalog",
    "Short description", "Description", "In stock?", "Stock", "Regular price",
    "Categories", "Tags", "Images", "Parent",
    "Attribute 1 name", "Attribute 1 value(s)", "Attribute 1 visible", "Attribute 1 global",
    "Attribute 2 name", "Attribute 2 value(s)", "Attribute 2 visible", "Attribute 2 global",
]

def _norm_name(s):
    import re
    return re.sub(r"[^a-z0-9]+", " ", (s or "").lower()).strip()

def transform(in_path, out_path, exclude_names=None):
    exclude = set(_norm_name(n) for n in (exclude_names or []))
    rows = list(csv.DictReader(open(in_path, encoding="utf-8-sig")))
    groups = collections.OrderedDict()
    for r in rows:
        groups.setdefault(r["handle"], []).append(r)

    out_rows = []
    stats = {"products": 0, "variable": 0, "simple": 0, "variations": 0, "with_images": 0, "skipped_existing": 0}

    for handle, grp in groups.items():
        prod = next((r for r in grp if r["fieldType"] == "PRODUCT"), None)
        if not prod:
            continue
        if exclude and _norm_name(prod["name"]) in exclude:
            stats["skipped_existing"] += 1
            continue
        variants = [r for r in grp if r["fieldType"] == "VARIANT"]
        media = [media_url(r.get("media")) for r in grp if r["fieldType"] == "MEDIA"]
        media = uniq(media)

        name = prod["name"].strip()
        desc = (prod.get("plainDescription") or "").strip()
        cats = ", ".join(cat_name(s) for s in (prod.get("categorySlugs") or "").split(";") if s.strip())
        published = "1"
        visibility = "visible" if (prod.get("visible", "true").strip().lower() == "true") else "hidden"
        parent_sku = "WIX-" + handle
        images = ", ".join(media)
        if media:
            stats["with_images"] += 1

        opt1_name = (prod.get("productOptionName1") or "").strip()
        opt2_name = (prod.get("productOptionName2") or "").strip()

        stats["products"] += 1

        if variants:
            stats["variable"] += 1
            sizes = uniq((v.get("productOptionChoices1") or "").strip() for v in variants)
            colors = uniq((v.get("productOptionChoices2") or "").strip() for v in variants)
            parent = {
                "Type": "variable", "SKU": parent_sku, "Name": name, "Published": published,
                "Is featured?": "0", "Visibility in catalog": visibility,
                "Short description": "", "Description": desc, "In stock?": "1", "Stock": "",
                "Regular price": "", "Categories": cats, "Tags": "wix-import", "Images": images,
                "Parent": "",
                "Attribute 1 name": opt1_name or ("Size" if sizes else ""),
                "Attribute 1 value(s)": ", ".join(sizes),
                "Attribute 1 visible": "1" if sizes else "",
                "Attribute 1 global": "1" if sizes else "",
                "Attribute 2 name": opt2_name or ("Color" if colors else ""),
                "Attribute 2 value(s)": ", ".join(colors),
                "Attribute 2 visible": "1" if colors else "",
                "Attribute 2 global": "1" if colors else "",
            }
            out_rows.append(parent)
            for v in variants:
                stats["variations"] += 1
                size = (v.get("productOptionChoices1") or "").strip()
                color = (v.get("productOptionChoices2") or "").strip()
                out_rows.append({
                    "Type": "variation", "SKU": (v.get("sku") or "").strip(), "Name": name,
                    "Published": published, "Is featured?": "0", "Visibility in catalog": visibility,
                    "Short description": "", "Description": "",
                    "In stock?": "1" if (v.get("inventory") or "").strip().upper() == "IN_STOCK" else "0",
                    "Stock": "", "Regular price": (v.get("price") or "").strip(),
                    "Categories": "", "Tags": "", "Images": "", "Parent": parent_sku,
                    "Attribute 1 name": opt1_name or "Size", "Attribute 1 value(s)": size,
                    "Attribute 1 visible": "", "Attribute 1 global": "1",
                    "Attribute 2 name": opt2_name or "Color", "Attribute 2 value(s)": color,
                    "Attribute 2 visible": "", "Attribute 2 global": "1",
                })
        else:
            stats["simple"] += 1
            out_rows.append({
                "Type": "simple", "SKU": (prod.get("sku") or parent_sku).strip(), "Name": name,
                "Published": published, "Is featured?": "0", "Visibility in catalog": visibility,
                "Short description": "", "Description": desc,
                "In stock?": "1", "Stock": "",
                "Regular price": (prod.get("price") or "").strip(),
                "Categories": cats, "Tags": "wix-import", "Images": images, "Parent": "",
                "Attribute 1 name": "", "Attribute 1 value(s)": "", "Attribute 1 visible": "", "Attribute 1 global": "",
                "Attribute 2 name": "", "Attribute 2 value(s)": "", "Attribute 2 visible": "", "Attribute 2 global": "",
            })

    with open(out_path, "w", newline="", encoding="utf-8") as f:
        w = csv.DictWriter(f, fieldnames=WOO_HEADER)
        w.writeheader()
        w.writerows(out_rows)

    return stats, len(out_rows)

if __name__ == "__main__":
    if len(sys.argv) not in (3, 4):
        print("usage: python3 wix_to_woo.py <wix_export.csv> <out_woo.csv> [existing_woo.tsv]", file=sys.stderr)
        sys.exit(2)
    exclude = None
    if len(sys.argv) == 4:
        exclude = []
        for line in open(sys.argv[3], encoding="utf-8"):
            parts = line.rstrip("\n").split("\t")
            if len(parts) >= 2:
                exclude.append(parts[1])  # product name
    stats, total = transform(sys.argv[1], sys.argv[2], exclude_names=exclude)
    print(f"wrote {sys.argv[2]}: {total} rows")
    print("stats:", stats)
