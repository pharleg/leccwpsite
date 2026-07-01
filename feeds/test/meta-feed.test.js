// feeds/test/meta-feed.test.js
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { buildMetaFeed } from '../src/meta-feed.js';

const items = [{
  id: 101, title: 'Tee', description: 'Soft', link: 'http://x/p',
  imageLink: 'http://x/i.jpg', availability: 'in_stock', priceAmount: '24.99',
  currency: 'USD', brand: 'LECC', mpn: 'SKU1', retailerId: 'SKU1',
  gtin: null, condition: 'new',
}];
const shop = { title: 'LECC', link: 'http://x', description: 'Store' };

test('emits meta cents price and retailer_id', () => {
  const xml = buildMetaFeed(items, shop);
  assert.match(xml, /<g:price>2499 USD<\/g:price>/);
  assert.match(xml, /<g:retailer_id>SKU1<\/g:retailer_id>/);
  assert.match(xml, /<g:condition>new<\/g:condition>/);
});
