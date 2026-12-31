#!/usr/bin/env bash
# Builds a static copy of the live WordPress site into _site/ for GitHub Pages.
# GitHub Pages serves this repo at /larkline/, so every link is rewritten to that prefix.
# SKIP_FETCH=1 skips the download and only runs the rewrite (used for testing with a fixture in ./mirror).
set -euo pipefail

SITE="${SITE:-https://sierrak5.sg-host.com}"
HOST="${SITE#https://}"
BASE="${BASE:-/larkline}"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

if [ "${SKIP_FETCH:-0}" != "1" ]; then
  rm -rf mirror
  mkdir -p mirror
  (
    cd mirror
    # Some links on the site end in 404s or are not pages (login, feeds, REST), so wget may exit non-zero.
    wget --mirror --page-requisites --adjust-extension --no-parent --no-host-directories \
      --restrict-file-names=unix --execute robots=off --tries=3 --timeout=30 --wait=0.1 \
      --reject-regex '(wp-json|xmlrpc|wp-login|wp-admin|/feed/|[?&]s=|oembed|replytocom)' \
      "$SITE/" || true

    # The property filters call this REST route. Save the full list so the page keeps working as a static copy.
    mkdir -p wp-json/larkline/v1
    curl -fsSL "$SITE/wp-json/larkline/v1/properties" -o wp-json/larkline/v1/properties || true

    # A real 404 page for GitHub Pages.
    curl -sSL -o 404.html "$SITE/this-page-does-not-exist-404/" || true
  )
fi

test -s mirror/index.html || { echo "No index.html in mirror: the download failed." >&2; exit 1; }

# 1. Strip query strings from saved file names (main.css?ver=1.0.0 -> main.css).
find mirror -type f -name '*\?*' | while IFS= read -r f; do
  dir="$(dirname "$f")"; name="$(basename "$f")"
  new="${name%%\?*}"
  mv -f "$f" "$dir/$new"
done

# 2. Rewrite links in pages, styles, scripts and the saved REST response.
find mirror -type f \( -name '*.html' -o -name '*.css' -o -name '*.js' -o -path 'mirror/wp-json/*' \) | while IFS= read -r f; do
  sed -E -i \
    -e "s#(href|src|action|poster)=\"/([^/\"])#\\1=\"${BASE}/\\2#g" \
    -e "s#(href|src|action|poster)=\"/\"#\\1=\"${BASE}/\"#g" \
    -e "s#(href|src|action|poster)='/([^/'])#\\1='${BASE}/\\2#g" \
    -e "s#url\\((['\"]?)/([^/])#url(\\1${BASE}/\\2#g" \
    -e "s#https?://${HOST//./\\.}#${BASE}#g" \
    -e "s#https?:\\\\/\\\\/${HOST//./\\.}#${BASE//\//\\\\/}#g" \
    -e "s#(\\.(css|js|svg|png|webp|jpe?g|gif|woff2?|ico))\\?[^\"' )]*#\\1#g" \
    "$f"
done

# 3. Assemble the site: the copy, the earlier HTML prototype under /prototype/, and no Jekyll.
rm -rf _site
mkdir -p _site/prototype
cp -a mirror/. _site/
cp -a index.html homes.html property.html journal.html article.html neighbourhood-*.html agent-*.html css js assets _site/prototype/
touch _site/.nojekyll

grep -q 'Vancouver real estate agents' _site/index.html || { echo "Home page looks wrong, not publishing." >&2; exit 1; }
echo "Built _site with $(find _site -type f | wc -l) files."
