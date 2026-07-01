// feeds/src/generate.js
import { mkdir, writeFile } from 'node:fs/promises';
import { fetchAllProducts } from './woo-client.js';
import { mapProduct } from './mapper.js';
import { validateProduct } from './validator.js';
import { buildGoogleFeed } from './google-merchant.js';
import { buildMetaFeed } from './meta-feed.js';

const url = process.env.WOO_URL;
const key = process.env.WOO_KEY;
const secret = process.env.WOO_SECRET;
const outDir = process.env.FEED_OUTPUT_DIR || './output';
const config = { currency: 'USD', brandDefault: 'Lake Erie Clothing Company' };
const shop = { title: 'Lake Erie Clothing Company', link: url, description: 'Coastal apparel' };

const raw = await fetchAllProducts({ url, key, secret });
const items = raw.map((p) => mapProduct(p, config));

const invalid = [];
const perItem = items.map((item) => {
  const g = validateProduct(item, 'google');
  const m = validateProduct(item, 'meta');
  if (!g.valid || !m.valid) invalid.push({ id: item.id, errors: [...g.errors, ...m.errors] });
  return { item, googleOk: g.valid, metaOk: m.valid };
});
const validGoogle = perItem.filter((x) => x.googleOk).map((x) => x.item);
const validMeta = perItem.filter((x) => x.metaOk).map((x) => x.item);

await mkdir(outDir, { recursive: true });
await writeFile(`${outDir}/google-feed.xml`, buildGoogleFeed(validGoogle, shop));
await writeFile(`${outDir}/meta-feed.xml`, buildMetaFeed(validMeta, shop));
await writeFile(`${outDir}/invalid-report.json`, JSON.stringify(invalid, null, 2));

console.log(`feeds: ${validGoogle.length} google, ${validMeta.length} meta, ${invalid.length} flagged -> ${outDir}`);
