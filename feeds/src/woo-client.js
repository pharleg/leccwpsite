// feeds/src/woo-client.js
export async function fetchAllProducts({ url, key, secret, perPage = 100 }) {
  if (!url || !key || !secret) throw new Error('woo-client: missing url/key/secret');
  const auth = 'Basic ' + Buffer.from(`${key}:${secret}`).toString('base64');
  const all = [];
  let page = 1;
  for (;;) {
    const endpoint = `${url.replace(/\/$/, '')}/wp-json/wc/v3/products?per_page=${perPage}&page=${page}`;
    const res = await fetch(endpoint, { headers: { Authorization: auth } });
    if (!res.ok) throw new Error(`woo-client: ${res.status} ${res.statusText}`);
    const batch = await res.json();
    all.push(...batch);
    if (batch.length < perPage) break;
    page += 1;
  }
  return all;
}
