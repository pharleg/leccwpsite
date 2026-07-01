// feeds/test/format.test.js
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { stripHtml, formatPrice } from '../src/format.js';

test('stripHtml removes tags and collapses whitespace', () => {
  assert.equal(stripHtml('<p>Hello   <b>world</b></p>'), 'Hello world');
});

test('stripHtml handles null/undefined', () => {
  assert.equal(stripHtml(null), '');
  assert.equal(stripHtml(undefined), '');
});

test('formatPrice google = decimal + currency', () => {
  assert.equal(formatPrice('14.99', 'USD', 'google'), '14.99 USD');
  assert.equal(formatPrice(14, 'USD', 'google'), '14.00 USD');
});

test('formatPrice meta = integer cents string + currency', () => {
  assert.equal(formatPrice('14.99', 'USD', 'meta'), '1499 USD');
  assert.equal(formatPrice(14, 'USD', 'meta'), '1400 USD');
});

test('stripHtml decodes HTML entities', () => {
  assert.equal(stripHtml('<p>Salt &amp; Pepper</p>'), 'Salt & Pepper');
});
