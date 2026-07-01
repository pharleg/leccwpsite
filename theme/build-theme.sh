#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
mkdir -p dist
rm -f dist/kadence-child.zip
zip -r dist/kadence-child.zip kadence-child \
  -x '*.DS_Store'
echo "built dist/kadence-child.zip"
