#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
OUT_DIR="$ROOT_DIR/dist"
OUT_FILE="$OUT_DIR/coupon-cms-hostinger.zip"

mkdir -p "$OUT_DIR"
rm -f "$OUT_FILE"

cd "$ROOT_DIR"
zip -r "$OUT_FILE" \
  .env.example \
  README.md \
  cron_archive_coupons.php \
  database \
  public \
  src \
  -x "*.git*" "dist/*" "scripts/*"

echo "Created: $OUT_FILE"
