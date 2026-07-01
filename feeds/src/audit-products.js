export function auditProducts(wooProducts, printifyCount) {
  const counts = new Map();
  const missingSku = [];
  for (const p of wooProducts) {
    const sku = p.sku || '';
    if (!sku) { missingSku.push(p.id); continue; }
    counts.set(sku, (counts.get(sku) || 0) + 1);
  }
  const duplicates = [...counts.entries()].filter(([, n]) => n > 1).map(([sku]) => sku);
  const countMismatch = wooProducts.length === printifyCount
    ? null
    : { woo: wooProducts.length, printify: printifyCount };
  return { total: wooProducts.length, duplicates, missingSku, countMismatch };
}
