#!/usr/bin/env node
/**
 * Verify the 301 redirect map post-cutover.
 * Reads 301-map.csv, requests each old_url with redirects disabled, and asserts
 * the response is a 301 whose Location resolves to the mapped new_path.
 *
 * Run AFTER DNS cutover (old URLs must resolve to the new WordPress site).
 * Usage: node verify-redirects.js [--base https://lakeerieclothing.com]
 */
import { readFileSync } from 'node:fs';

const baseArg = process.argv.indexOf('--base');
const NEW_BASE = baseArg !== -1 ? process.argv[baseArg + 1] : 'https://lakeerieclothing.com';

function parseCsv(text) {
  const [header, ...lines] = text.trim().split('\n');
  return lines.map((line) => {
    // simple split — our map has no commas inside fields
    const [old_url, new_path, type] = line.split(',');
    return { old_url, new_path, type };
  });
}

const rows = parseCsv(readFileSync(new URL('./301-map.csv', import.meta.url), 'utf8'));

let pass = 0;
const failures = [];

for (const { old_url, new_path, type } of rows) {
  try {
    const res = await fetch(old_url, { redirect: 'manual' });
    const loc = res.headers.get('location') || '';
    const locPath = loc.startsWith('http') ? new URL(loc).pathname : loc;
    const want = new_path.replace(/\/$/, '') || '/';
    const got = locPath.replace(/\/$/, '') || '/';
    if ((res.status === 301 || res.status === 308) && got === want) {
      pass += 1;
    } else {
      failures.push({ old_url, type, status: res.status, location: loc, expected: new_path });
    }
  } catch (e) {
    failures.push({ old_url, type, error: e.message, expected: new_path });
  }
}

console.log(`redirects: ${pass}/${rows.length} passed`);
if (failures.length) {
  console.log(`\n${failures.length} FAILURES:`);
  for (const f of failures) console.log('  ', JSON.stringify(f));
  process.exit(1);
}
