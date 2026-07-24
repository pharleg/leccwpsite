#!/bin/bash
# Media repair after host migration: re-download every attachment's original
# image from its source (Wix static) into the correct uploads path, then
# regenerate thumbnails. Run ON the server from inside the WP docroot.
#
# Source of truth per attachment:
#   _wp_attached_file      -> local path under wp-content/uploads/ (target)
#   _wc_attachment_source  -> original https://static.wixstatic.com/... URL
# Fallback when no _wc_attachment_source: derive the Wix URL from the filename
# (WP sanitized "~mv2" -> "mv2"; restore the tilde).
#
# Usage: bash media_repair.sh
set -uo pipefail

UPLOADS="$(wp eval 'echo wp_get_upload_dir()["basedir"];' 2>/dev/null)"
echo "uploads basedir: $UPLOADS"

TSV="$(wp db query "SELECT p.ID, pm1.meta_value AS file, COALESCE(pm2.meta_value,'') AS src \
FROM ${TP}posts p \
JOIN ${TP}postmeta pm1 ON p.ID=pm1.post_id AND pm1.meta_key='_wp_attached_file' \
LEFT JOIN ${TP}postmeta pm2 ON p.ID=pm2.post_id AND pm2.meta_key='_wc_attachment_source' \
WHERE p.post_type='attachment';" --skip-column-names 2>/dev/null)"

ok=0; fail=0; skip=0
FAILED=""
while IFS=$'\t' read -r id file src; do
  [ -z "$file" ] && continue
  target="$UPLOADS/$file"
  # already present + non-empty?
  if [ -s "$target" ]; then skip=$((skip+1)); continue; fi
  mkdir -p "$(dirname "$target")"
  # derive source if missing
  if [ -z "$src" ]; then
    base="$(basename "$file")"
    # restore ~ before mv2 if the sanitized name has "mv2"
    if echo "$base" | grep -q "mv2"; then
      wixname="$(echo "$base" | sed 's/mv2/~mv2/')"
    else
      wixname="$base"
    fi
    src="https://static.wixstatic.com/media/$wixname"
  fi
  if curl -fsSL --max-time 40 "$src" -o "$target" 2>/dev/null && [ -s "$target" ]; then
    ok=$((ok+1))
  else
    fail=$((fail+1)); FAILED="$FAILED\n  id=$id file=$file src=$src"; rm -f "$target"
  fi
done <<< "$TSV"

echo "downloaded=$ok  skipped_existing=$skip  failed=$fail"
[ -n "$FAILED" ] && echo -e "FAILED:$FAILED"
