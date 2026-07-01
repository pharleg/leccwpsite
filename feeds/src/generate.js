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
const valid = items.filter((item) => {
  const errs = [...validateProduct(item, 'google').errors, ...validateProduct(item, 'meta').errors];
  if (errs.length) { invalid.push({ id: item.id, errors: errs }); return false; }
  return true;
});

await mkdir(outDir, { recursive: true });
await writeFile(`${outDir}/google-feed.xml`, buildGoogleFeed(valid, shop));
await writeFile(`${outDir}/meta-feed.xml`, buildMetaFeed(valid, shop));
await writeFile(`${outDir}/invalid-report.json`, JSON.stringify(invalid, null, 2));

console.log(`feeds: ${valid.length} valid, ${invalid.length} flagged -> ${outDir}`);
