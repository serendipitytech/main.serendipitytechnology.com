<?php
/**
 * Full-page renderer for pillar pages, insights articles and the insights hub.
 * Usage (from pillar.php / insights.php): st_render_content_page($page, $mode)
 * $mode: 'pillar' | 'article' | 'hub'
 * Tracking: sets content_group / pillar / pixel category BEFORE site-analytics.php loads, so the
 * shared partial (consent -> GA4 -> Pixel) is the only tracker; no tags are written here.
 */
require_once __DIR__ . '/content.php';

function st_render_content_page(array $page, string $mode): void {
    $slug = $page['slug'];
    $pillars = st_pillars();
    $crumbs = [['Home', ST_SITE . '/']];
    $url = ST_SITE . '/' . $slug;
    $pillarKey = 'none';
    $pixelCat = null;
    $graph = [];

    if ($mode === 'pillar') {
        [$pillarKey, $serviceType, $pixelCat, $crumbLabel] = $pillars[$slug];
        $crumbs[] = [$crumbLabel, null];
        $group = 'pillar';
    } elseif ($mode === 'article') {
        $pillarKey = st_article_pillars()[$slug] ?? 'none';
        $url = ST_SITE . '/insights/' . $slug;
        $crumbs[] = ['Insights', ST_SITE . '/insights/'];
        $crumbs[] = [$page['h1'], null];
        $group = 'article';
    } else {
        $url = ST_SITE . '/insights/';
        $crumbs[] = ['Insights', null];
        $group = 'company';
    }

    $rendered = st_render_markdown($page['body'], $mode === 'pillar' ? 'pillar' : 'article');
    $faqLd = st_faq_ld($rendered['faq']);

    // ---- Schema ----
    if ($mode === 'pillar') {
        $graph[] = [
            '@type' => 'Service', 'name' => $page['h1'], 'serviceType' => $serviceType,
            'description' => $page['description'], 'url' => $url,
            'provider' => st_org_ref(),
            'areaServed' => [['@type' => 'State', 'name' => 'Florida'], ['@type' => 'Country', 'name' => 'United States']],
        ];
        $graph[] = ['@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url, 'name' => $page['title'], 'description' => $page['description'],
            'isPartOf' => ['@id' => ST_SITE . '/#site'], 'about' => ['@id' => ST_SITE . '/#org'], 'author' => st_person_ref()];
    } elseif ($mode === 'article') {
        $graph[] = [
            '@type' => 'Article', 'headline' => $page['h1'], 'description' => $page['description'],
            'datePublished' => $page['published'], 'dateModified' => $page['updated'],
            'author' => st_person_ref(), 'publisher' => st_org_ref() + ['logo' => ['@type' => 'ImageObject', 'url' => ST_SITE . '/img/logos/serendipity_icon_500.png']],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url], 'url' => $url,
            'image' => ST_SITE . '/img/logos/serendipity_og_1200x630.png',
        ];
    } else {
        $graph[] = ['@type' => 'CollectionPage', 'name' => $page['h1'], 'description' => $page['description'], 'url' => $url,
            'isPartOf' => ['@id' => ST_SITE . '/#site'], 'publisher' => st_org_ref()];
    }
    $graph[] = st_breadcrumb_ld($crumbs);
    $graph[] = $faqLd;

    // ---- Tracking metadata for site-analytics.php (must be set before it is included) ----
    $st_content_group = $group;
    $st_pillar = $pillarKey;
    if ($pixelCat) { $st_pixel_category = $pixelCat; $st_pixel_name = $page['title']; }
    if ($mode === 'article') { $st_article_slug = $slug; }

    $e = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    $ogImg = ST_SITE . '/img/logos/serendipity_og_1200x630.png';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php include __DIR__ . '/../partials/site-analytics.php'; // consent -> GA4 -> Pixel (shared) ?>
  <title><?= $e($page['title']) ?></title>
  <meta name="description" content="<?= $e($page['description']) ?>">
  <meta name="robots" content="index,follow">
  <link rel="canonical" href="<?= $e($url) ?>">
  <link rel="icon" href="/img/logos/serendipity_icon_150.png">
  <meta property="og:type" content="<?= $mode === 'article' ? 'article' : 'website' ?>">
  <meta property="og:site_name" content="Serendipity Technology">
  <meta property="og:title" content="<?= $e($page['title']) ?>">
  <meta property="og:description" content="<?= $e($page['description']) ?>">
  <meta property="og:url" content="<?= $e($url) ?>">
  <meta property="og:image" content="<?= $e($ogImg) ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Serendipity Technology: a real engineer, directing AI, shipping real software.">
<?php if ($mode === 'article'): ?>
  <meta property="article:published_time" content="<?= $e($page['published']) ?>">
  <meta property="article:modified_time" content="<?= $e($page['updated']) ?>">
  <meta property="article:author" content="Troy Shimkus">
<?php endif; ?>
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= $e($page['title']) ?>">
  <meta name="twitter:description" content="<?= $e($page['description']) ?>">
  <meta name="twitter:image" content="<?= $e($ogImg) ?>">
  <?= st_jsonld($graph) . "\n" ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/content.css?v=20261206">
  <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</head>
<body class="has-fixed-header" data-pillar="<?= $e($pillarKey) ?>">
<?php
$header_always_visible = true;
$header_chat_action = 'openContactModal()';
include __DIR__ . '/../partials/site-header.php';
?>
<div class="gradient-bar"></div>

<?php
    // Breadcrumb (visible; mirrors the BreadcrumbList schema)
    $crumbHtml = '<nav class="crumbs" aria-label="Breadcrumb"><ol>';
    foreach ($crumbs as $i => $c) {
        $last = $i === count($crumbs) - 1;
        $href = $c[1] ? str_replace(ST_SITE, '', $c[1]) : null;
        $crumbHtml .= '<li>' . ($last || !$href ? '<span' . ($last ? ' aria-current="page"' : '') . '>' . $e($c[0]) . '</span>' : '<a href="' . $e($href) . '">' . $e($c[0]) . '</a>') . '</li>';
    }
    $crumbHtml .= '</ol></nav>';
?>
<header class="c-hero">
  <div class="c-wrap">
    <?= $crumbHtml ?>
<?php if ($mode === 'article'): $pt = st_pillar_titles()[$pillarKey] ?? null; ?>
    <p class="eyebrow"><?= $pt ? '<a href="' . $e($pt[1]) . '" style="text-decoration:none;color:inherit">' . $e($pt[0]) . '</a>' : 'Insights' ?></p>
<?php elseif ($mode === 'pillar'): ?>
    <p class="eyebrow"><?= $e($serviceType) ?></p>
<?php else: ?>
    <p class="eyebrow">Serendipity Technology</p>
<?php endif; ?>
    <h1><?= $e($page['h1']) ?></h1>
<?php if ($mode === 'pillar'): echo $rendered['hero']; endif; ?>
<?php if ($mode === 'article'): ?>
    <p class="byline">By <a href="/how-we-work">Troy Shimkus</a> &middot; Updated <time datetime="<?= $e($page['updated']) ?>"><?= $e(date('F j, Y', strtotime($page['updated']))) ?></time></p>
<?php endif; ?>
  </div>
</header>

<main class="c-main" id="main">
  <div class="c-wrap">
<?php if ($mode === 'hub'): echo st_render_hub($rendered['main']); else: echo $rendered['main']; endif; ?>
<?php if ($mode === 'article'): ?>
    <div class="author-box">
      <img src="/img/upfront/troy-headshot-about-square.jpg" width="64" height="64" loading="lazy" alt="Troy Shimkus, founder of Serendipity Technology">
      <p style="margin:0">Written by <strong>Troy Shimkus</strong>, a working engineer who directs AI to build and review real software. <a href="/how-we-work">How we work</a> &middot; <a href="/book" data-cta="author">Book a call</a></p>
    </div>
<?php endif; ?>
  </div>
</main>

<?php if ($mode === 'pillar' && $rendered['closing']): ?>
<section class="c-closing" aria-label="Next step">
  <div class="c-wrap"><?= $rendered['closing'] ?></div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/../partials/site-footer.php'; ?>
<?php include __DIR__ . '/../partials/site-contact-modal.php'; ?>
</body>
</html>
<?php
}

/** Hub: the copy's per-pillar H2 groups + link lists are restyled as cards. */
function st_render_hub(string $html): string {
    // "<li><a ...>title</a>: excerpt</li>" -> card markup
    $html = preg_replace_callback('#<ul>(.*?)</ul>#s', function ($m) {
        $items = preg_replace_callback('#<li>(<a [^>]+>.*?</a>):\s*(.*?)</li>#s', function ($i) {
            return '<li>' . $i[1] . '<p>' . $i[2] . '</p></li>';
        }, $m[1]);
        return '<ul class="hub-list">' . $items . '</ul>';
    }, $html);
    return $html;
}
