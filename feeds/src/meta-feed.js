import { formatPrice } from './format.js';

function esc(s) {
  return String(s)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;').replace(/'/g, '&apos;');
}

function item(i) {
  return `<item>` +
    `<g:id>${esc(i.id)}</g:id>` +
    `<g:title>${esc(i.title)}</g:title>` +
    `<g:description>${esc(i.description)}</g:description>` +
    `<g:availability>${esc(i.availability)}</g:availability>` +
    `<g:condition>${esc(i.condition)}</g:condition>` +
    `<g:price>${esc(formatPrice(i.priceAmount, i.currency, 'meta'))}</g:price>` +
    `<g:link>${esc(i.link)}</g:link>` +
    `<g:image_link>${esc(i.imageLink)}</g:image_link>` +
    `<g:brand>${esc(i.brand)}</g:brand>` +
    `<g:retailer_id>${esc(i.retailerId || i.mpn)}</g:retailer_id>` +
    `</item>`;
}

export function buildMetaFeed(items, shopMeta) {
  return `<?xml version="1.0" encoding="UTF-8"?>` +
    `<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">` +
    `<channel>` +
    `<title>${esc(shopMeta.title)}</title>` +
    `<link>${esc(shopMeta.link)}</link>` +
    `<description>${esc(shopMeta.description)}</description>` +
    items.map(item).join('') +
    `</channel></rss>`;
}
