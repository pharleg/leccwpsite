export function stripHtml(html) {
  if (html == null) return '';
  return String(html)
    .replace(/<[^>]*>/g, ' ')
    .replace(/\s+/g, ' ')
    .trim()
    .replace(/&lt;/g, '<')
    .replace(/&gt;/g, '>')
    .replace(/&quot;/g, '"')
    .replace(/&#39;/g, "'")
    .replace(/&apos;/g, "'")
    .replace(/&amp;/g, '&');
}

export function formatPrice(amount, currency, platform) {
  const value = Number(amount);
  if (Number.isNaN(value)) throw new Error(`invalid price amount: ${amount}`);
  if (platform === 'meta') {
    return `${Math.round(value * 100)} ${currency}`;
  }
  return `${value.toFixed(2)} ${currency}`;
}
