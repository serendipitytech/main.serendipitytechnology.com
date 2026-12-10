<?php
/**
 * Content engine for the SEO pillar pages (/fractional-cto, /custom-software-development,
 * /ai-built-app-review) and the /insights/ hub + articles.
 *
 * Source of truth for copy: marketing's markdown (Marketing/serendipity-organic-copy), copied
 * verbatim into content/pillars/<slug>.md and content/insights/<slug>.md. The loader reads the
 * marketing header block (`# /path`, `**Title:** ...` lines, `---`), so a re-copy needs no conversion.
 *
 * Pure functions, no output at include time. All text is HTML-escaped before inline formatting.
 * [TROY: ...] markers are rendered as a visible highlighted TODO on EVERY host (preview and prod):
 * they must be resolved or waived before promote (scripts/check-troy-placeholders.sh gates this).
 */

const ST_SITE = 'https://serendipitytechnology.com';

/** Pillar pages: slug => [pillar key, service type, pixel category, breadcrumb label] */
function st_pillars(): array {
    return [
        'fractional-cto' => ['fractional_cto', 'Fractional CTO', 'fractional_cto', 'Fractional CTO'],
        'custom-software-development' => ['custom_software', 'Custom software development', 'custom_software', 'Custom Software Development'],
        'ai-built-app-review' => ['ai_app_review', 'Software security review', 'ai_app_review', 'AI-Built App Review'],
    ];
}

/** Which pillar each article feeds (spec section 2.3). */
function st_article_pillars(): array {
    return [
        'fractional-cto-cost' => 'fractional_cto',
        'fractional-cto-for-nonprofits' => 'fractional_cto',
        'fractional-cto-for-political-campaigns' => 'fractional_cto',
        'fractional-cto-vs-full-time-cto-vs-agency' => 'fractional_cto',
        'custom-software-cost-small-business' => 'custom_software',
        'vibe-coded-app-security-checklist' => 'ai_app_review',
        'launch-app-built-with-ai' => 'ai_app_review',
        'show-up-in-ai-search-answers' => 'none',
    ];
}

function st_pillar_titles(): array {
    return [
        'fractional_cto' => ['Fractional CTO', '/fractional-cto'],
        'custom_software' => ['Custom software', '/custom-software-development'],
        'ai_app_review' => ['Apps built with AI', '/ai-built-app-review'],
    ];
}

/** Parse a marketing copy file. Returns meta + body, or null. */
function st_load_content(string $kind, string $slug): ?array {
    $slug = preg_replace('/[^a-z0-9\-_]/', '', strtolower($slug));
    $dir = $kind === 'pillar' ? 'pillars' : 'insights';
    $file = __DIR__ . '/../content/' . $dir . '/' . $slug . '.md';
    if ($slug === '' || !is_file($file)) { return null; }
    $raw = str_replace("\r\n", "\n", file_get_contents($file));
    $parts = preg_split('/^---\s*$/m', $raw, 2);
    $head = $parts[0] ?? '';
    $body = $parts[1] ?? '';
    $meta = [];
    foreach (explode("\n", $head) as $line) {
        if (preg_match('/^\*\*([^:*]+):\*\*\s*(.+)$/', trim($line), $m)) {
            $meta[strtolower(trim($m[1]))] = trim($m[2]);
        }
    }
    // Drop the editorial footer ("**[TROY] placeholders on this page:** ...") but keep the real [TROY: ...] markers in the body.
    $body = preg_replace('/\n---\s*\n\*\*\[TROY\] placeholders on this page:\*\*.*$/s', '', "\n" . $body);
    $updated = '2026-12-05';
    if (!empty($meta['byline']) && preg_match('/(\d{4}-\d{2}-\d{2})/', $meta['byline'], $d)) { $updated = $d[1]; }
    return [
        'slug' => $slug,
        'kind' => $kind,
        'title' => $meta['title'] ?? $slug,
        'description' => $meta['meta description'] ?? '',
        'h1' => $meta['h1'] ?? ($meta['title'] ?? $slug),
        'updated' => $updated,
        'published' => $updated,
        'body' => trim($body),
    ];
}

/** Escape + inline markdown. [TROY: ...] -> visible TODO marker. Only safe link schemes. */
function st_inline(string $t, string $ctaTag = ''): string {
    $t = htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
    $t = preg_replace_callback('/\[TROY:([^\]]*)\]/', function ($m) {
        return '<mark class="troy-todo" data-troy="1">[TROY:' . $m[1] . ']</mark>';
    }, $t);
    $t = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', function ($m) use ($ctaTag) {
        $url = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8');
        if (!preg_match('#^(/|\#|https://|mailto:|tel:)#', $url)) { return $m[0]; }
        $ext = preg_match('#^https://#', $url) && strpos($url, 'serendipitytechnology.com') === false;
        $attr = $ext ? ' rel="noopener"' : '';
        if (preg_match('#^/(book|get-started)(\?|$)#', $url)) { $attr .= ' data-cta="' . ($ctaTag ?: 'body') . '"'; }
        return '<a href="' . htmlspecialchars($url, ENT_QUOTES) . '"' . $attr . '>' . $m[1] . '</a>';
    }, $t);
    $t = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $t);
    $t = preg_replace('/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/s', '<em>$1</em>', $t);
    $t = preg_replace('/`([^`]+)`/', '<code>$1</code>', $t);
    return $t;
}

/** A paragraph that is only links separated by middots/spaces is a CTA row. */
function st_is_cta_row(string $p): bool {
    $p = trim($p);
    $n = preg_match_all('/\[[^\]]+\]\([^)\s]+\)/', $p);
    $rest = trim(str_replace('·', '', preg_replace('/\[[^\]]+\]\([^)\s]+\)/', '', $p)));
    if ($rest !== '' || $n < 1 || $n > 3) { return false; }
    if ($n === 1) { return (bool) preg_match('#\]\(/(book|get-started)(\?[^)]*)?\)$#', $p); }
    return true;
}

/**
 * Block markdown -> HTML. $type 'pillar' strips outline numbers from H2s, turns "Hero" into the
 * hero lede and "Closing CTA" into a closing band; $type 'article' keeps H2 text as written.
 * Returns ['hero' => html, 'main' => html, 'closing' => html, 'faq' => [[q, a]...], 'sections' => [...]].
 */
function st_render_markdown(string $md, string $type): array {
    $md = str_replace("\r\n", "\n", $md);
    $blocks = preg_split('/\n{2,}/', trim($md));
    $out = ['hero' => '', 'main' => '', 'closing' => '', 'faq' => []];
    $zone = ($type === 'pillar') ? 'hero' : 'main'; // pillars open with the Hero section
    $inFaq = false;
    $ctaSeen = 0;
    $buf = '';
    $emit = function (string $html) use (&$out, &$zone) { $out[$zone] .= $html . "\n"; };

    foreach ($blocks as $b) {
        $b = trim($b, "\n");
        if ($b === '') { continue; }
        // Heading
        if (preg_match('/^(#{1,4})\s+(.+)$/', $b, $m) && strpos($b, "\n") === false) {
            $lvl = strlen($m[1]);
            $txt = trim($m[2]);
            if ($type === 'pillar' && $lvl === 2) {
                $txt = preg_replace('/^\d+\.\s*/', '', $txt);
                if (preg_match('/^hero$/i', $txt)) { $zone = 'hero'; $inFaq = false; continue; }
                if (preg_match('/^closing cta$/i', $txt)) { $zone = 'closing'; $inFaq = false; continue; }
                if ($zone !== 'main') { $zone = 'main'; }
            }
            if ($type !== 'pillar' && $lvl === 2 && preg_match('/^intro$/i', $txt)) { continue; }
            $inFaq = ($lvl === 2 && preg_match('/\bFAQ\b|frequently asked/i', $txt));
            $id = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(strip_tags($txt))), '-');
            if ($lvl === 1) { continue; } // the page H1 comes from the meta header
            $tag = 'h' . $lvl;
            $emit("<$tag id=\"$id\">" . st_inline($txt) . "</$tag>");
            continue;
        }
        if (preg_match('/^---+$/', $b)) { $emit('<hr>'); continue; }
        $lines = explode("\n", $b);
        // Table
        if (count($lines) >= 2 && strpos($lines[0], '|') !== false && preg_match('/^\|?\s*:?-{2,}/', $lines[1])) {
            $cells = function ($l) { $l = trim($l); $l = trim($l, '|'); return array_map('trim', explode('|', $l)); };
            $head = $cells($lines[0]);
            $html = '<div class="tbl-wrap"><table><thead><tr>';
            foreach ($head as $h) { $html .= '<th scope="col">' . st_inline($h) . '</th>'; }
            $html .= '</tr></thead><tbody>';
            foreach (array_slice($lines, 2) as $l) {
                $html .= '<tr>';
                foreach ($cells($l) as $i => $c) { $html .= ($i === 0 ? '<th scope="row">' : '<td>') . st_inline($c) . ($i === 0 ? '</th>' : '</td>'); }
                $html .= '</tr>';
            }
            $emit($html . '</tbody></table></div>');
            continue;
        }
        // Lists (ul, task list, ol)
        if (preg_match('/^(\s*)([-*]|\d+\.)\s+/', $lines[0])) {
            $ordered = (bool) preg_match('/^\s*\d+\./', $lines[0]);
            $items = [];
            foreach ($lines as $l) {
                if (preg_match('/^\s*(?:[-*]|\d+\.)\s+(.*)$/', $l, $mm)) { $items[] = $mm[1]; }
                elseif ($items) { $items[count($items) - 1] .= ' ' . trim($l); }
            }
            $isTask = !$ordered && preg_match('/^\[[ xX]\]\s/', $items[0]);
            $html = $ordered ? '<ol>' : ($isTask ? '<ul class="checklist">' : '<ul>');
            foreach ($items as $it) {
                if ($isTask) { $it = preg_replace('/^\[[ xX]\]\s*/', '', $it); }
                $html .= '<li>' . ($isTask ? '<span class="box" aria-hidden="true"></span>' : '') . st_inline($it) . '</li>';
            }
            $emit($html . ($ordered ? '</ol>' : '</ul>'));
            continue;
        }
        // Blockquote
        if ($lines[0][0] === '>') {
            $q = preg_replace('/^>\s?/m', '', $b);
            $emit('<blockquote><p>' . st_inline($q) . '</p></blockquote>');
            continue;
        }
        // CTA row
        if (st_is_cta_row($b) && $zone !== 'hero_skip') {
            $ctaSeen++;
            $loc = $zone === 'hero' ? 'hero' : ($zone === 'closing' ? 'closing' : 'mid');
            $links = [];
            preg_match_all('/\[([^\]]+)\]\(([^)\s]+)\)/', $b, $mm, PREG_SET_ORDER);
            foreach ($mm as $i => $l) {
                $cls = $i === 0 ? 'btn btn-primary' : 'btn btn-ghost';
                $url = htmlspecialchars($l[2], ENT_QUOTES);
                $links[] = '<a class="' . $cls . '" href="' . $url . '" data-cta="' . $loc . '">' . htmlspecialchars($l[1]) . '</a>';
            }
            $emit('<p class="cta-row">' . implode(' ', $links) . '</p>');
            continue;
        }
        // FAQ item: first line fully bold = question, remaining lines = answer
        if ($inFaq && preg_match('/^\*\*(.+?)\*\*\s*\n(.+)$/s', $b, $m)) {
            $q = trim($m[1]); $a = trim(preg_replace('/\s*\n\s*/', ' ', $m[2]));
            $out['faq'][] = [$q, $a];
            $emit('<div class="faq-item"><h3>' . st_inline($q) . '</h3><p>' . st_inline($a, 'faq') . '</p></div>');
            continue;
        }
        // Paragraph (bold-only first line keeps a line break)
        $para = $b;
        if (preg_match('/^\*\*[^*\n]+\*\*\s*\n/', $para)) {
            $first = strtok($para, "\n");
            $rest = trim(substr($para, strlen($first)));
            $emit('<p>' . st_inline($first) . '<br>' . st_inline(preg_replace('/\s*\n\s*/', ' ', $rest)) . '</p>');
        } else {
            $emit('<p>' . st_inline(preg_replace('/\s*\n\s*/', ' ', $para)) . '</p>');
        }
    }
    return $out;
}

/** Plain text for schema (markdown + [TROY] markers stripped). */
function st_plain(string $s): string {
    $s = preg_replace('/\[TROY:[^\]]*\]/', '', $s);
    $s = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $s);
    $s = preg_replace('/[*`]/', '', $s);
    return trim(preg_replace('/\s+/', ' ', $s));
}

function st_person_ref(): array {
    return ['@type' => 'Person', '@id' => ST_SITE . '/#troy', 'name' => 'Troy Shimkus', 'url' => ST_SITE . '/how-we-work'];
}
function st_org_ref(): array {
    return ['@type' => 'ProfessionalService', '@id' => ST_SITE . '/#org', 'name' => 'Serendipity Technology', 'url' => ST_SITE . '/'];
}

/** Breadcrumb JSON-LD node from [[label, absoluteUrl|null]...]. */
function st_breadcrumb_ld(array $crumbs): array {
    $items = [];
    foreach ($crumbs as $i => $c) {
        $it = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0]];
        if (!empty($c[1])) { $it['item'] = $c[1]; }
        $items[] = $it;
    }
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

function st_faq_ld(array $faq): ?array {
    if (!$faq) { return null; }
    $e = [];
    foreach ($faq as $qa) {
        $e[] = ['@type' => 'Question', 'name' => st_plain($qa[0]), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => st_plain($qa[1])]];
    }
    return ['@type' => 'FAQPage', 'mainEntity' => $e];
}

function st_jsonld(array $nodes): string {
    return '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@graph' => array_values(array_filter($nodes))], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>';
}
