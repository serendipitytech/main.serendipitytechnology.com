#!/usr/bin/env bash
# Regenerate sitemap.xml from the page list below. lastmod = date of the last git commit that touched the
# page's source file(s) (falls back to today for uncommitted files). No changefreq/priority (Google ignores them).
# Rules (2026-12 SEO spec 4.1): list only indexable, 200, self-canonical URLs. NEVER list noindexed or redirected
# URLs (/templates, /engagement-terms, candidates signup/thanks, /book/upfront-demo, retired project pages).
# Run from the site root AFTER committing content changes:   _build/build-sitemap.sh && git add sitemap.xml
set -euo pipefail
cd "$(dirname "$0")/.."
BASE="https://serendipitytechnology.com"
today=$(date +%F)
lm() { local d; d=$(git log -1 --format=%cs -- "$@" 2>/dev/null || true); echo "${d:-$today}"; }

# "<path> <source files...>"
PAGES=(
  "/ index.php"
  "/fractional-cto content/pillars/fractional-cto.md"
  "/custom-software-development content/pillars/custom-software-development.md"
  "/ai-built-app-review content/pillars/ai-built-app-review.md"
  "/insights/ content/insights/_index.md"
  "/insights/fractional-cto-cost content/insights/fractional-cto-cost.md"
  "/insights/fractional-cto-for-nonprofits content/insights/fractional-cto-for-nonprofits.md"
  "/insights/fractional-cto-for-political-campaigns content/insights/fractional-cto-for-political-campaigns.md"
  "/insights/fractional-cto-vs-full-time-cto-vs-agency content/insights/fractional-cto-vs-full-time-cto-vs-agency.md"
  "/insights/custom-software-cost-small-business content/insights/custom-software-cost-small-business.md"
  "/insights/vibe-coded-app-security-checklist content/insights/vibe-coded-app-security-checklist.md"
  "/insights/launch-app-built-with-ai content/insights/launch-app-built-with-ai.md"
  "/insights/show-up-in-ai-search-answers content/insights/show-up-in-ai-search-answers.md"
  "/how-we-work how-we-work.php"
  "/services/ services/index.php"
  "/services/business-sites services/business-sites.php"
  "/services/candidates services/candidates.php"
  "/services/event-checkin services/event-checkin.php"
  "/services/membership services/membership.php"
  "/services/upfront services/upfront.php"
  "/get-started get-started.php"
  "/book book.php"
  "/events events.php"
  "/media media.php"
  "/privacy-policy privacy-policy.php"
  "/terms terms.php"
  "/project.php?slug=custom-membership-platform projects/custom-membership-platform.md"
  "/project.php?slug=custom-ecommerce-platform projects/custom-ecommerce-platform.md"
  "/project.php?slug=cancer-card projects/cancer-card.md"
  "/project.php?slug=client-portal-project-hub projects/client-portal-project-hub.md"
)
{
  echo '<?xml version="1.0" encoding="UTF-8"?>'
  echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
  for row in "${PAGES[@]}"; do
    set -- $row
    path="$1"; shift
    printf '  <url>\n    <loc>%s%s</loc>\n    <lastmod>%s</lastmod>\n  </url>\n' "$BASE" "${path//&/&amp;}" "$(lm "$@")"
  done
  echo '</urlset>'
} > sitemap.xml
echo "sitemap.xml: ${#PAGES[@]} URLs"
