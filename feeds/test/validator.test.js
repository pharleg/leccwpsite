import { test } from 'node:test';
import assert from 'node:assert/strict';
import { validateProduct } from '../src/validator.js';

const good = {
  id: 1, title: 'T', description: 'D', link: 'http://x/p',
  imageLink: 'http://x/i.jpg', availability: 'in_stock',
  priceAmount: '24.99', currency: 'USD', brand: 'LECC', condition: 'new',
  retailerId: 'SKU1',
};

test('valid item passes with no errors', () => {
  const r = validateProduct(good, 'google');
  assert.equal(r.valid, true);
  assert.equal(r.errors.length, 0);
});

test('missing image flagged with structured error', () => {
  const r = validateProduct({ ...good, imageLink: '' }, 'meta');
  assert.equal(r.valid, false);
  assert.deepEqual(r.errors[0], {
    field: 'imageLink', platform: 'meta',
    message: 'imageLink is required', productId: 1,
  });
});

test('zero/non-numeric price flagged', () => {
  assert.equal(validateProduct({ ...good, priceAmount: '0' }, 'google').valid, false);
  assert.equal(validateProduct({ ...good, priceAmount: 'abc' }, 'google').valid, false);
});

test('retailerId required for meta but not google', () => {
  const item = { ...good, retailerId: '' };
  assert.equal(validateProduct(item, 'meta').valid, false);
  assert.equal(validateProduct(item, 'google').valid, true);
});
