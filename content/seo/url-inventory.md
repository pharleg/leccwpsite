# Current Site Inventory — lakeerieclothing.com (Wix)

Captured 2026-07-01 from live Wix sitemaps. Source of truth for content migration + the Phase-6 redirect map.

## Brand snapshot
- **Name/locale:** Lake Erie Clothing Co. — Avon, OH · "Great Lakes Apparel"
- **Hero tagline:** "Cute, comfortable clothing for lake days and dock nights."
- **Story line:** "Anchored in Lake Erie. Designed for the Great Lakes."
- **Positioning:** "cozy, easy-to-wear apparel inspired by the moments that make lake life special." / "Inspired by the Lake. Worn everywhere."
- **Voice:** casual, nostalgic, community-focused. Recurring: *lake life, dock, Great Lakes, Back Bay, fresh drops*. Sensory moments (windy mornings, golden sunsets, bonfires), local pride, belonging/membership.

## Nav
HOME · SHOP · THE BACK BAY CLUB · BLOG (Lake Erie Adventures, Festival Fashion, Summer Events) · PARTNER WITH US · ABOUT US

## Core pages (Wix → target WP slug)
| Wix URL | Target WP slug | Notes |
|---|---|---|
| `/` | `/` | Home — Customer Favorites above Our Story |
| `/about-us` | `/about` | |
| `/partner-with-us` | `/partner-with-us` | → wholesale@lakeerieclothing.com |
| `/the-back-bay-club` | `/back-bay-club` | Klaviyo signup, TBBC10 code |
| `/blog` | `/blog` | posts in separate sitemap (migrate later) |
| `/reviews-collection-page` | (Fera reviews block) | Wix reviews → Fera |
| `/reviews-thank-you-page` | (drop or redirect home) | |
| `/blank` | (drop — junk) | 404/redirect home |
| — new — | `/shipping` `/privacy` `/terms` `/refund` | legal pages (new) |

## Categories (12) — Wix `/category/<slug>` → WP `/product-category/<slug>`
new-arrivals · unisex-clothing · fishing-apparel · hoodies-sweatshirts · t-shirts-tees · womens-clothing · youth-apparel · customer-favorites · pirate-fest-2026 · ou-rugby *(HIDDEN)* · lake-living · lake-erie-clothing-all-products

## Products — 68 total
Wix pattern `/product-page/<slug>` → WP pattern `/product/<slug>`.
Sample slugs: pirates-of-port-clinton-pirate-fest-anchor-t-shirt · catch-the-wave-crewneck-sweatshirt-surf-club-graphic · lake-erie-anchor-hoodie-yellow-bow-back-bay-edit · vintage-embroidered-cap-lake-erie-born-and-bred · great-lakes-always-fresh-sometimes-frozen-vintage-tee · born-on-the-shores-of-lake-erie-baby-onesie
(Full 68 pulled from store-products-sitemap.xml at redirect-map build time — Printify slugs on WP may differ; map by product, not by blind slug rewrite.)

## SEO opportunity notes
- Strong local + niche angle underused: "Lake Erie apparel", "Great Lakes clothing", "Avon OH", "lake life apparel", nautical/anchor, fishing, Ohio University rugby (OU Rugby hidden category).
- Wix titles thin; WooCommerce + Rank Math lets us own titles/metas/schema and build a topic cluster around Lake Erie / Great Lakes lifestyle apparel.
