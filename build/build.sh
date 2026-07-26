#!/usr/bin/env bash
# Builds the installable extension zip into dist/.
set -euo pipefail
cd "$(dirname "$0")/.."

VERSION=$(sed -n 's/.*<version>\(.*\)<\/version>.*/\1/p' preferredsources_yootheme.xml)
OUT="dist/plg_system_preferredsources_yootheme-${VERSION}.zip"

mkdir -p dist
rm -f "$OUT"

zip -r -q "$OUT" \
    preferredsources_yootheme.xml \
    services \
    src \
    elements \
    language \
    media \
    LICENSE

echo "Built $OUT"
