import { test } from 'node:test';
import assert from 'node:assert/strict';
import { auditProducts } from '../src/audit-products.js';

const woo = [
  { id: 1, sku: 'A' },
  { id: 2, sku: 'A' },
  { id: 3, sku: '' },
  { id: 4, sku: 'B' },
];

test('detects duplicate SKUs, missing SKUs, count mismatch', () => {
  const r = auditProducts(woo, 5);
  assert.deepEqual(r.duplicates, ['A']);
  assert.deepEqual(r.missingSku, [3]);
  assert.deepEqual(r.countMismatch, { woo: 4, printify: 5 });
  assert.equal(r.total, 4);
});

test('no mismatch when counts equal', () => {
  const r = auditProducts(woo, 4);
  assert.equal(r.countMismatch, null);
});
