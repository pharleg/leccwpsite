# Phase 2 — Product Migration (clickops + audit)

Printify stays the source of truth — the plugin imports products into WooCommerce. No manual product entry. Do in order.

1. [ ] Printify → My Account → **Connections** → generate an API token. Keep it (used for the plugin and later for the feed/audit).
2. [ ] wp-admin → Plugins → Add New → install + activate **"Printify: Print on Demand"**.
3. [ ] Printify plugin → **Connect**: log into your Printify account, select **Shop ID 19246722**.
4. [ ] In the plugin, **Publish** products from Printify → WooCommerce (bulk publish all).
5. [ ] Verify: WooCommerce → Products count. Note the number; compare to Printify shop product count. Flag any gap to me.
6. [ ] Set the **OU Rugby** category to hidden: Products → Categories → OU Rugby, and/or each product → Catalog visibility → **Hidden**.
7. [ ] **Audit fields** — open 2–3 imported products, check: does each have a **SKU**? Any **GTIN**? Is **brand** set? Report what you see (drives the feed identifier mapping).
8. [ ] *(my side, once I have the Woo REST key + your Printify product count)* I run `audit-products` → dupes / missing SKUs / count-mismatch report.

**Goal of this phase:** real products visible on the staging storefront so we can verify desktop/mobile as the theme lands.
