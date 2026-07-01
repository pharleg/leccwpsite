// feeds/test/mapper.test.js
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { mapProduct } from '../src/mapper.js';

const products = JSON.parse(
  readFileSync(new URL('./fixtures/woo-products.json', import.meta.url))
);
const config = { currency: 'USD', brandDefault: 'Lake Erie Clothing Company' };

test('maps core fields with HTML-stripped description', () => {
  const item = mapProduct(products[0], config);
  assert.equal(item.id, 101);
  assert.equal(item.title, 'Lake Erie Wave Tee');
  assert.equal(item.description, 'Soft cotton tee.');
  assert.equal(item.link, 'https://staging.example.com/product/wave-tee');
  assert.equal(item.imageLink, 'https://staging.example.com/img/wave-tee.jpg');
  assert.equal(item.availability, 'in_stock');
  assert.equal(item.priceAmount, '24.99');
  assert.equal(item.currency, 'USD');
  assert.equal(item.condition, 'new');
});

test('applies brand default and SKU->mpn/retailerId, gtin null', () => {
  const item = mapProduct(products[0], config);
  assert.equal(item.brand, 'Lake Erie Clothing Company');
  assert.equal(item.mpn, 'LECC-WAVE-TEE-M');
  assert.equal(item.retailerId, 'LECC-WAVE-TEE-M');
  assert.equal(item.gtin, null);
});

test('out of stock + empty sku + no image', () => {
  const item = mapProduct(products[1], config);
  assert.equal(item.availability, 'out_of_stock');
  assert.equal(item.mpn, '');
  assert.equal(item.imageLink, '');
});

test('price fallback: empty price uses regular_price', () => {
  const p = { id: 9, name: 'X', description: '', permalink: '', price: '', regular_price: '19.99', sku: 'S', stock_status: 'instock', images: [], categories: [] };
  const item = mapProduct(p, config);
  assert.equal(item.priceAmount, '19.99');
});
