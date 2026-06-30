// feeds/src/mapper.js
import { stripHtml } from './format.js';

export function mapProduct(p, config) {
  const sku = p.sku || '';
  return {
    id: p.id,
    title: p.name || '',
    description: stripHtml(p.description),
    link: p.permalink || '',
    imageLink: p.images?.[0]?.src || '',
    availability: p.stock_status === 'instock' ? 'in_stock' : 'out_of_stock',
    priceAmount: p.price ?? p.regular_price ?? '',
    currency: config.currency,
    brand: p.brands?.[0]?.name || config.brandDefault,
    mpn: sku,
    gtin: null,
    condition: 'new',
    retailerId: sku,
  };
}
