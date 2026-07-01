// feeds/test/google-merchant.test.js
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { buildGoogleFeed } from '../src/google-merchant.js';

const items = [{
  id: 101, title: 'Wave & Tee', description: 'Soft', link: 'http://x/p',
  imageLink: 'http://x/i.jpg', availability: 'in_stock', priceAmount: '24.99',
  currency: 'USD', brand: 'LECC', mpn: 'SKU1', gtin: null, condition: 'new',
}];
const shop = { title: 'LECC', link: 'http://x', description: 'Store' };

test('emits g: namespace and required item fields', () => {
  const xml = buildGoogleFeed(items, shop);
  assert.match(xml, /xmlns:g="http:\/\/base\.google\.com\/ns\/1\.0"/);
  assert.match(xml, /<g:id>101<\/g:id>/);
  assert.match(xml, /<g:price>24\.99 USD<\/g:price>/);
  assert.match(xml, /<g:availability>in_stock<\/g:availability>/);
  assert.match(xml, /<g:mpn>SKU1<\/g:mpn>/);
});

test('escapes XML special chars in title', () => {
  const xml = buildGoogleFeed(items, shop);
  assert.match(xml, /<g:title>Wave &amp; Tee<\/g:title>/);
});

test('no gtin and no mpn sets identifier_exists false', () => {
  const xml = buildGoogleFeed([{ ...items[0], mpn: '', gtin: null }], shop);
  assert.match(xml, /<g:identifier_exists>false<\/g:identifier_exists>/);
});
