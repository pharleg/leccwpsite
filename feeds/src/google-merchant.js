import { formatPrice } from './format.js';

function esc(s) {
  return String(s)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;').replace(/'/g, '&apos;');
}

function item(i) {
  const lines = [
    `<g:id>${esc(i.id)}</g:id>`,
    `<g:title>${esc(i.title)}</g:title>`,
    `<g:description>${esc(i.description)}</g:description>`,
    `<g:link>${esc(i.link)}</g:link>`,
    `<g:image_link>${esc(i.imageLink)}</g:image_link>`,
    `<g:availability>${esc(i.availability)}</g:availability>`,
    `<g:price>${esc(formatPrice(i.priceAmount, i.currency, 'google'))}</g:price>`,
    `<g:brand>${esc(i.brand)}</g:brand>`,
    `<g:condition>${esc(i.condition)}</g:condition>`,
  ];
  if (i.gtin) lines.push(`<g:gtin>${esc(i.gtin)}</g:gtin>`);
  if (i.mpn) lines.push(`<g:mpn>${esc(i.mpn)}</g:mpn>`);
  if (!i.gtin && !i.mpn) lines.push(`<g:identifier_exists>false</g:identifier_exists>`);
  return `<item>${lines.join('')}</item>`;
}

export function buildGoogleFeed(items, shopMeta) {
  return `<?xml version="1.0" encoding="UTF-8"?>` +
    `<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">` +
    `<channel>` +
    `<title>${esc(shopMeta.title)}</title>` +
    `<link>${esc(shopMeta.link)}</link>` +
    `<description>${esc(shopMeta.description)}</description>` +
    items.map(item).join('') +
    `</channel></rss>`;
}
