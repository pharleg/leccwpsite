#!/usr/bin/env python3
"""Phase 5 build: turn content/ markdown + seo-metas.csv into WP-deployable artifacts.

Outputs (in phase5/build/):
  pages/<slug>.html   : converted page body (markdown -> HTML, leading H1 stripped)
  deploy.php          : wp eval-file script that creates the 8 pages, sets Rank Math
                        meta on pages, and applies Rank Math meta to existing
                        category terms + product posts by slug.

Category/product slugs are matched on the server by slug; misses are logged, never
guessed. The all-products category slug is remapped from the Wix export slug to the
live Woo term slug here.

Run: <venv>/bin/python phase5/build_pages.py
Then upload phase5/build/ to server and: wp eval-file /path/deploy.php
"""
import csv, os, re, json, html
import markdown

HERE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.dirname(HERE)
CONTENT = os.path.join(ROOT, "content")
BUILD = os.path.join(HERE, "build")
PAGES_OUT = os.path.join(BUILD, "pages")

# content file -> (wp slug, wp post title, seo-metas key, is_front)
PAGES = [
    ("home.md",              "home",            "Home",                     "/",                is_front := "front"),
    ("about.md",             "about",           "About",                    "/about",           ""),
    ("partner-with-us.md",   "partner-with-us", "Partner With Us",          "/partner-with-us", ""),
    ("back-bay-club.md",     "back-bay-club",   "Back Bay Club",            "/back-bay-club",   ""),
    ("legal/shipping.md",    "shipping",        "Shipping Policy",          "/shipping",        ""),
    ("legal/privacy.md",     "privacy",         "Privacy Policy",           "/privacy",         ""),
    ("legal/terms.md",       "terms",           "Terms of Service",         "/terms",           ""),
    ("legal/refund.md",      "refund",          "Returns & Refund Policy",  "/refund",          ""),
]

# seo-metas.csv category slug -> live Woo term slug (identity unless listed)
CAT_SLUG_REMAP = {"lake-erie-clothing-all-products": "all-products"}


def split_header(text):
    """Return body after the first standalone '---' line (the header separator)."""
    lines = text.splitlines()
    for i, ln in enumerate(lines):
        if ln.strip() == "---":
            return "\n".join(lines[i + 1:]).lstrip("\n")
    return text  # no header found


def strip_leading_h1(body):
    lines = body.splitlines()
    out, dropped = [], False
    for ln in lines:
        if not dropped and ln.startswith("# "):
            dropped = True
            continue
        out.append(ln)
    return "\n".join(out).lstrip("\n")


def md_to_html(body):
    return markdown.markdown(body, extensions=["extra", "sane_lists"])


def load_metas():
    metas = {}
    with open(os.path.join(CONTENT, "seo-metas.csv"), encoding="utf-8") as f:
        for row in csv.DictReader(f):
            metas[row["url_slug"]] = row
    return metas


def main():
    os.makedirs(PAGES_OUT, exist_ok=True)
    metas = load_metas()

    page_manifest = []
    for fname, slug, title, key, front in PAGES:
        raw = open(os.path.join(CONTENT, fname), encoding="utf-8").read()
        body = strip_leading_h1(split_header(raw))
        htmlbody = md_to_html(body)
        open(os.path.join(PAGES_OUT, slug + ".html"), "w", encoding="utf-8").write(htmlbody)
        m = metas.get(key, {})
        page_manifest.append({
            "slug": slug,
            "title": title,
            "seo_title": m.get("seo_title", ""),
            "seo_desc": m.get("meta_description", ""),
            "noindex": (m.get("noindex", "no").strip().lower() == "yes"),
            "front": bool(front),
            "html": slug + ".html",
        })

    cat_manifest, prod_manifest = [], []
    for key, m in metas.items():
        if m["page_type"] == "category":
            slug = key.rsplit("/", 1)[-1]
            slug = CAT_SLUG_REMAP.get(slug, slug)
            cat_manifest.append({
                "slug": slug, "seo_title": m["seo_title"], "seo_desc": m["meta_description"],
                "noindex": (m.get("noindex", "no").strip().lower() == "yes"),
            })
        elif m["page_type"] == "product":
            slug = key.rsplit("/", 1)[-1]
            prod_manifest.append({
                "slug": slug, "seo_title": m["seo_title"], "seo_desc": m["meta_description"],
                "noindex": (m.get("noindex", "no").strip().lower() == "yes"),
            })

    write_deploy_php(page_manifest, cat_manifest, prod_manifest)
    print(f"pages: {len(page_manifest)} | categories: {len(cat_manifest)} | products: {len(prod_manifest)}")
    print(f"build dir: {BUILD}")


def write_deploy_php(pages, cats, prods):
    data = json.dumps({"pages": pages, "cats": cats, "prods": prods}, ensure_ascii=False)
    php = r'''<?php
/**
 * Phase 5 deployer. Run: wp eval-file deploy.php
 * Creates/updates the 8 pages (content + Rank Math meta), sets the front page,
 * and applies Rank Math meta to existing category terms + product posts by slug.
 * Idempotent: pages matched by slug are updated in place, not duplicated.
 */
$DIR = __DIR__;
$DATA = json_decode(<<<'JSON'
%s
JSON
, true);

function rm_robots($noindex) {
    return $noindex ? array('noindex') : array('index');
}

// ---- Pages ----
$front_id = 0;
foreach ($DATA['pages'] as $p) {
    $existing = get_page_by_path($p['slug'], OBJECT, 'page');
    $content = file_get_contents($DIR . '/pages/' . $p['html']);
    $postarr = array(
        'post_title'   => $p['title'],
        'post_name'    => $p['slug'],
        'post_content' => $content,
        'post_status'  => 'publish',
        'post_type'    => 'page',
    );
    if ($existing) {
        $postarr['ID'] = $existing->ID;
        $id = wp_update_post($postarr);
        $verb = 'updated';
    } else {
        $id = wp_insert_post($postarr);
        $verb = 'created';
    }
    if (is_wp_error($id) || !$id) { WP_CLI::warning("page {$p['slug']}: insert failed"); continue; }
    update_post_meta($id, 'rank_math_title', $p['seo_title']);
    update_post_meta($id, 'rank_math_description', $p['seo_desc']);
    update_post_meta($id, 'rank_math_robots', rm_robots($p['noindex']));
    if (!empty($p['front'])) $front_id = $id;
    WP_CLI::log("page {$verb}: {$p['slug']} (#{$id})");
}

// ---- Front page ----
if ($front_id) {
    update_option('show_on_front', 'page');
    update_option('page_on_front', $front_id);
    WP_CLI::log("front page set -> #{$front_id}");
}

// ---- Privacy policy option -> our /privacy page ----
$priv = get_page_by_path('privacy', OBJECT, 'page');
if ($priv) update_option('wp_page_for_privacy_policy', $priv->ID);

// ---- Trash stale default drafts ----
foreach (array('sample-page', 'privacy-policy', 'refund_returns') as $slug) {
    $pg = get_page_by_path($slug, OBJECT, 'page');
    if ($pg && $pg->post_status !== 'publish') { wp_trash_post($pg->ID); WP_CLI::log("trashed stale: {$slug}"); }
}

// ---- Category terms ----
foreach ($DATA['cats'] as $c) {
    $term = get_term_by('slug', $c['slug'], 'product_cat');
    if (!$term) { WP_CLI::warning("category slug not found: {$c['slug']}"); continue; }
    update_term_meta($term->term_id, 'rank_math_title', $c['seo_title']);
    update_term_meta($term->term_id, 'rank_math_description', $c['seo_desc']);
    update_term_meta($term->term_id, 'rank_math_robots', rm_robots($c['noindex']));
    WP_CLI::log("category meta: {$c['slug']} (#{$term->term_id})");
}

// ---- Product posts ----
foreach ($DATA['prods'] as $pr) {
    $post = get_page_by_path($pr['slug'], OBJECT, 'product');
    if (!$post) { WP_CLI::warning("product slug not found: {$pr['slug']}"); continue; }
    update_post_meta($post->ID, 'rank_math_title', $pr['seo_title']);
    update_post_meta($post->ID, 'rank_math_description', $pr['seo_desc']);
    update_post_meta($post->ID, 'rank_math_robots', rm_robots($pr['noindex']));
    WP_CLI::log("product meta: {$pr['slug']} (#{$post->ID})");
}

WP_CLI::success('Phase 5 deploy complete.');
''' % data
    open(os.path.join(BUILD, "deploy.php"), "w", encoding="utf-8").write(php)


if __name__ == "__main__":
    main()
