# Lake Erie Clothing Co. — Product SEO Patterns + Hero Overlays

> **Scope:** Base product descriptions come from Printify (source of truth for all copy). This file defines the **SEO overlay fields only** — title tag, meta description, and an optional brand-voiced opening line that replaces the Printify default intro paragraph. Inject these fields per-product via Rank Math. Do not overwrite Printify body copy.
>
> **Brand voice:** All copy follows `content/seo/brand-voice.md`. Banned phrases apply. No exceptions.

---

## 1. Reusable SEO Title Pattern

### Pattern

```
{Core Product Keyword Phrase} | Lake Erie Clothing Co.
```

When the full product name is keyword-rich, use it verbatim if it fits. When it runs long, apply the shortening hierarchy below.

### Character Budget

| Segment | Characters |
|---|---|
| Brand suffix ` \| Lake Erie Clothing Co.` | 25 |
| Available for product/keyword phrase | ≤ 35 |
| Hard cap (total title) | 60 |

Google displays roughly 50–60 characters before truncating. Words at the end get cut first — front-load the keyword.

### Shortening Hierarchy for Long Printify Titles

Apply in order until the product portion is ≤ 35 characters:

1. **Drop color and variant descriptors** ("Yellow Bow," "Heather Grey") — unless the color is the product's key selling point.
2. **Keep noun + primary modifier**: "Anchor Hoodie," "Fishing Shirt," "Baby Onesie."
3. **Front-load "Lake Erie" or "Great Lakes"** — never shorten these phrases. Lose any other word first.
4. **Move "Vintage" off the front** — it competes on a generic high-volume term. Reorder so the noun comes first, or drop it: "Always Fresh Sometimes Frozen Tee" outperforms "Vintage Great Lakes Tee."
5. **Last resort:** Use product's primary differentiating phrase only — the one that makes it distinct from any other hoodie/tee/hat.

### Worked Examples

| Printify title (raw) | SEO title (optimized) | Chars |
|---|---|---|
| Great Lakes Always Fresh Sometimes Frozen Vintage Tee | Always Fresh Sometimes Frozen Tee \| Lake Erie Clothing Co. | 58 |
| Lake Erie Anchor Hoodie — Yellow Bow Back Bay Edit | Women's Lake Erie Anchor Hoodie \| Lake Erie Clothing Co. | 56 |
| Born on the Shores of Lake Erie Baby Onesie | Born on the Shores Baby Onesie \| Lake Erie Clothing Co. | 55 |
| Pirates of Port Clinton — Pirate Fest Anchor T-Shirt | Pirate Fest Port Clinton Tee \| Lake Erie Clothing Co. | 53 |
| Vintage Embroidered Cap — Lake Erie Born and Bred | Lake Erie Born and Bred Cap \| Lake Erie Clothing Co. | 52 |

---

## 2. Reusable Meta Description Pattern

### Pattern

```
{Primary keyword in first 60 chars — use-case hook or product descriptor}. {One concrete product attribute: feel, graphic detail, or silhouette}. {Local/trust anchor or sizing note}.
```

### Character Budget

| Target | Characters |
|---|---|
| Ideal range | 130–150 |
| Hard cap | 155 |
| Primary keyword must appear within | First 60 chars |

Google bolds matched search terms in the snippet. If the keyword doesn't appear early, you lose that visual signal.

### Required Elements (all three per product)

**(a) Use-case hook or product descriptor** — lead with the primary keyword phrase or a concrete use-case. Never lead with the product name (the title already says it). A dock-morning scene beats a generic lifestyle label.

**(b) Product attribute** — one specific, tactile detail: graphic type, fabric feel, print method, silhouette. Not "premium quality." Not "high-quality materials."

**(c) Trust/conversion anchor** — either a local origin signal ("Ships from Avon, OH," "Lake Erie roots") or a sizing/stock note ("Sizes NB–18M," "Unisex sizing"). At least one per meta. Both if character budget allows.

### Banned from All Meta Descriptions

premium · high-quality · perfect for · versatile · elevate · discover · look no further · game-changing · timeless · carefully curated · designed with you in mind · exceptional · seamless · robust

---

## 3. Hero Product Overlays — Top 8

Products selected to span the full topic-cluster spoke map. Six entries use the confirmed sample slugs from `url-inventory.md`; two (marked) are representative entries for spokes with no sample slug — confirm exact slug and product name from the Printify import.

---

### Product 1 — Pirate Fest / Spoke 6

**Product name:** Pirates of Port Clinton — Pirate Fest Anchor T-Shirt  
**WP slug:** `pirates-of-port-clinton-pirate-fest-anchor-t-shirt`  
**Category:** `pirate-fest-2026` / `t-shirts-tees`  
**Primary keyword:** `pirate fest port clinton`  
**Spoke:** Pirate Fest Port Clinton (Spoke 6)

**SEO Title** (53 chars):
```
Pirate Fest Port Clinton Tee | Lake Erie Clothing Co.
```

**Meta Description** (140 chars):
```
The anchor tee for Pirate Fest Port Clinton — graphic cotton, lake-proud design. A Port Clinton staple on festival day. Ships from Avon, OH.
```

**Brand-voiced opening line:**
> Every Pirate Fest needs a shirt worth keeping. This one's got an anchor on the chest and Port Clinton in its bones.

---

### Product 2 — Women's + Nautical / Spokes 2 + 3

**Product name:** Lake Erie Anchor Hoodie — Yellow Bow Back Bay Edit  
**WP slug:** `lake-erie-anchor-hoodie-yellow-bow-back-bay-edit`  
**Category:** `womens-clothing` / `hoodies-sweatshirts`  
**Primary keyword:** `lake erie anchor hoodie`  
**Spoke:** Women's Lake Life Clothing (Spoke 2) + Great Lakes Hoodies (Spoke 3)

**SEO Title** (56 chars):
```
Women's Lake Erie Anchor Hoodie | Lake Erie Clothing Co.
```

**Meta Description** (142 chars):
```
Lake Erie anchor hoodie — soft, lake-proud, Back Bay Club pick with yellow bow back detail. For dock mornings that start cold. Ships from Avon, OH.
```

**Brand-voiced opening line:**
> Anchor on the front, yellow bow at the back. The hoodie the Back Bay Club keeps reordering — soft enough for dock mornings, warm enough for when the lake air turns sharp.

---

### Product 3 — Hoodies & Sweatshirts / Spoke 3

**Product name:** Catch the Wave Crewneck Sweatshirt — Surf Club Graphic  
**WP slug:** `catch-the-wave-crewneck-sweatshirt-surf-club-graphic`  
**Category:** `hoodies-sweatshirts` / `unisex-clothing`  
**Primary keyword:** `great lakes crewneck sweatshirt`  
**Spoke:** Great Lakes Hoodies & Sweatshirts (Spoke 3)

**SEO Title** (59 chars):
```
Catch the Wave Crewneck Sweatshirt | Lake Erie Clothing Co.
```

**Meta Description** (143 chars):
```
Great Lakes crewneck sweatshirt with the Surf Club graphic — soft, unisex, for cold dock mornings and late bonfire nights. Ships from Avon, OH.
```

**Brand-voiced opening line:**
> The one you throw on when the bonfire's still going and the lake air comes in cold. Surf Club graphic, worn-in feel — one crewneck that has the right amount of Lake Erie in it.

---

### Product 4 — Vintage Tees / Spoke 4

**Product name:** Great Lakes Always Fresh Sometimes Frozen Vintage Tee  
**WP slug:** `great-lakes-always-fresh-sometimes-frozen-vintage-tee`  
**Category:** `t-shirts-tees`  
**Primary keyword:** `great lakes vintage tee` (secondary: `lake erie t shirt`)  
**Spoke:** Lake Erie T-Shirts & Graphic Tees (Spoke 4)

**SEO Title** (58 chars):
```
Always Fresh Sometimes Frozen Tee | Lake Erie Clothing Co.
```

**Meta Description** (143 chars):
```
Great Lakes vintage tee that earns a nod — the phrase every Lake Erie local knows by February. Soft cotton, unisex sizing, ships from Avon, OH.
```

**Brand-voiced opening line:**
> February on Lake Erie, you know exactly what this says. Vintage wash, soft cotton, and a phrase that earns a nod from anyone who's watched the lake freeze over.

---

### Product 5 — Nautical / Accessories

**Product name:** Vintage Embroidered Cap — Lake Erie Born and Bred  
**WP slug:** `vintage-embroidered-cap-lake-erie-born-and-bred`  
**Category:** `lake-living` / `t-shirts-tees` (cross-listed)  
**Primary keyword:** `lake erie born and bred cap`  
**Spoke:** Nautical/anchor anchor product; cross-links to Spoke 4 (Tees) + Spoke 7 (Lake Living)

**SEO Title** (52 chars):
```
Lake Erie Born and Bred Cap | Lake Erie Clothing Co.
```

**Meta Description** (134 chars):
```
Lake Erie "Born and Bred" embroidered cap — vintage wash, adjustable fit. For anyone who claims the Lake as home. Ships from Avon, OH.
```

**Brand-voiced opening line:**
> If the Lake is home, wear it. Vintage-wash cap with embroidered script — the kind you reach for on a still summer morning when the dock's quiet and the coffee's hot.

---

### Product 6 — Baby/Youth + Gifts / Spoke 5 + Spoke 8

**Product name:** Born on the Shores of Lake Erie Baby Onesie  
**WP slug:** `born-on-the-shores-of-lake-erie-baby-onesie`  
**Category:** `youth-apparel`  
**Primary keyword:** `lake erie baby onesie`  
**Spoke:** Kids & Youth Great Lakes Apparel (Spoke 5); doubles as top gift pick for Spoke 8 (Great Lakes Gifts)

**SEO Title** (55 chars):
```
Born on the Shores Baby Onesie | Lake Erie Clothing Co.
```

**Meta Description** (125 chars):
```
Lake Erie baby onesie — the go-to gift for new lake-family arrivals. Soft, printed, proud. Sizes NB–18M, ships from Avon, OH.
```

**Brand-voiced opening line:**
> Start the lake life early. Soft enough for the newest Erie local, designed for the parents who've never wanted to be anywhere else.

---

### Product 7 — Fishing Apparel / Spoke 1 *(representative — confirm slug on Printify import)*

The `fishing-apparel` category targets the Spoke 1 primary keyword (`lake erie fishing shirts`). No fishing-apparel sample slug appears in `url-inventory.md`. The overlay below is written to the confirmed keyword pattern; apply it to the top fishing product once the Printify import resolves the slug.

**Representative product name:** Lake Erie Fishing Tee *(confirm exact name + slug from Printify)*  
**WP slug:** *(confirm from Printify import — expected under `/product/lake-erie-fishing-*`)*  
**Category:** `fishing-apparel`  
**Primary keyword:** `lake erie fishing shirt`  
**Spoke:** Lake Erie Fishing Shirts & Apparel (Spoke 1)

**SEO Title** (48 chars):
```
Lake Erie Fishing Shirt | Lake Erie Clothing Co.
```

**Meta Description** (137 chars):
```
Lake Erie fishing shirt for walleye season and perch runs — graphic cotton, dock-ready. For anglers who know the Lake. Ships from Avon, OH.
```

**Brand-voiced opening line:**
> You don't go out on Lake Erie in generic. This is the fishing shirt for walleye season and perch runs — the one you reach for when the truck's loaded and it's still dark out.

---

### Product 8 — Great Lakes Gifts / Spoke 8 *(representative — confirm slug on Printify import)*

Spoke 8 (Great Lakes Gifts) draws from the `customer-favorites` category. Product 2 (anchor hoodie) is the #1 gift pick for adults; Product 6 (baby onesie) is the #1 youth gift. The overlay below applies to the second-ranked customer-favorite — a lake-life hoodie or sweatshirt from the `customer-favorites` pool. Confirm the exact product from the Printify import.

**Representative product name:** Great Lakes Lake Life Hoodie *(confirm exact name + slug from Printify)*  
**WP slug:** *(confirm from Printify import — expected under customer-favorites category)*  
**Category:** `customer-favorites` / `hoodies-sweatshirts`  
**Primary keyword:** `great lakes gifts ohio` (secondary: `lake life hoodie`)  
**Spoke:** Great Lakes Gifts — Ohio (Spoke 8)

**SEO Title** (48 chars):
```
Great Lakes Hoodie Gift | Lake Erie Clothing Co.
```

**Meta Description** (136 chars):
```
The Great Lakes gift that always lands — soft lake-life hoodie, ships from Avon, OH. For the person whose whole personality is the Lake.
```

**Brand-voiced opening line:**
> Soft, easy to layer, and anchored in Lake Erie. The lake-life hoodie that works every time as a gift — because some people just need one more reason to think about the water.

---

## 4. Attribute-to-Field Mapping — Scale Guide

When applying the title/meta pattern to all 68 products on import, map these Printify/WooCommerce product attributes to the SEO pattern tokens:

| SEO field element | Source attribute | Notes |
|---|---|---|
| **Primary keyword phrase** | Category slug → Spoke primary keyword + product noun | Map each product to its category spoke first; the spoke keyword is the base phrase |
| **Product noun (title slot)** | Printify product title — extract core noun + 1 modifier | Strip color names, variant descriptors, full tagline strings before fitting the ≤35-char slot |
| **Sensory hook (meta)** | Brand voice sensory anchors from `brand-voice.md` | Rotate across products: "dock mornings," "bonfire nights," "cold lake air," "still summer evenings" — never repeat the same hook in consecutive product metas |
| **Local/trust signal (meta)** | Always "Avon, OH" or "Lake Erie" — never omit both | If character budget is tight (>148 chars), drop "Ships from" but keep "Lake Erie" or "Avon, OH" |
| **Opening line scene** | Product category + season/use-case context | Fishing → pre-dawn launch; hoodies → cold dock or bonfire; onesie/youth → gifting moment; Pirate Fest → event day; vintage tees → local-pride recognition moment |

### Category-to-Keyword Map (Title Prefix by Category)

| WP category slug | Title keyword prefix | Representative title |
|---|---|---|
| `fishing-apparel` | `Lake Erie Fishing {noun}` | Lake Erie Fishing Hoodie \| Lake Erie Clothing Co. |
| `hoodies-sweatshirts` | `Great Lakes {noun}` or `Lake Erie {noun}` | Great Lakes Crewneck Sweatshirt \| Lake Erie Clothing Co. |
| `t-shirts-tees` | `Lake Erie {noun}` or `Great Lakes {noun}` | Lake Erie Anchor Tee \| Lake Erie Clothing Co. |
| `womens-clothing` | `Women's Lake Erie {noun}` | Women's Lake Erie Anchor Hoodie \| Lake Erie Clothing Co. |
| `youth-apparel` | `Lake Erie {noun}` or `Great Lakes Kids {noun}` | Lake Erie Baby Onesie \| Lake Erie Clothing Co. |
| `pirate-fest-2026` | `Pirate Fest {noun}` | Pirate Fest Port Clinton Tee \| Lake Erie Clothing Co. |
| `lake-living` | `Lake Life {noun}` or `Lake Erie {noun}` | Lake Life Graphic Tee \| Lake Erie Clothing Co. |
| `customer-favorites` | Use product's primary category keyword | customer-favorites is a browse filter, not a keyword target — always defer to the product's category spoke |
| `unisex-clothing` | Route to Spoke 3 (hoodies) or Spoke 4 (tees) keyword | Spoke determines title prefix; unisex-clothing is not a search-intent category |

---

*Last updated: 2026-07-01 · Cross-reference: `content/seo/topic-cluster.md` (spoke keywords) · `content/seo/brand-voice.md` (banned phrases, lexicon) · `content/seo/url-inventory.md` (product slugs)*
