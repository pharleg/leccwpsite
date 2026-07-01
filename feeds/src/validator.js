const COMMON = ['id', 'title', 'description', 'link', 'imageLink',
  'availability', 'priceAmount', 'brand', 'condition'];
const REQUIRED = {
  google: COMMON,
  meta: [...COMMON, 'retailerId'],
};

export function validateProduct(item, platform) {
  const errors = [];
  for (const field of (REQUIRED[platform] ?? COMMON)) {
    const v = item[field];
    if (v == null || v === '') {
      errors.push({ field, platform, message: `${field} is required`, productId: item.id });
    }
  }
  const price = Number(item.priceAmount);
  if (item.priceAmount !== '' && (!Number.isFinite(price) || price <= 0)) {
    errors.push({ field: 'priceAmount', platform, message: 'priceAmount must be a number > 0', productId: item.id });
  }
  return { valid: errors.length === 0, errors };
}
