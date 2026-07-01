# Phase 1 — Environment Setup (clickops)

Do in order. Hand back completed numbers. All on the **SiteGround staging domain** (not the live domain yet).

1. [ ] SiteGround Site Tools → **install WordPress** on the staging domain. Note the wp-admin URL + login.
2. [ ] wp-admin → Plugins → Add New → install + activate **WooCommerce**. Run setup wizard: store address (LECC), currency **USD**, skip payments/tax for now.
3. [ ] wp-admin → WooCommerce → Settings → Advanced → **REST API** → Add key → Description "feeds", Permissions **Read** → Generate. **Send me** the staging URL + consumer key + consumer secret. *(unblocks feed live-run + product audit)*
4. [ ] wp-admin → Appearance → Themes → Add New → search **Kadence** → install + activate.
5. [ ] Plugins → Add New → install + activate **Kadence Blocks** and **Kadence Starter Templates**.
6. [ ] Confirm site loads on staging URL (Kadence default). Send me the staging URL so I can target the child theme.
7. [ ] *(deferred to Phase 6)* Cloudflare — hold; adding it now on staging complicates the DNS cutover.

**After #4–#6:** I build + hand you the **Kadence child theme** (design system: Cream/Navy/Coral/Teal, Cormorant Garamond + Jost) as a zip you upload via Appearance → Themes → Add New → Upload.
