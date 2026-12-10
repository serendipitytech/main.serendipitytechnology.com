<?php
/**
 * Pillar landing pages: /fractional-cto, /custom-software-development, /ai-built-app-review
 * Routed by .htaccess to pillar.php?slug=<slug>; copy lives in content/pillars/<slug>.md.
 */
require_once __DIR__ . '/lib/content-page.php';
$slug = preg_replace('/[^a-z0-9\-]/', '', strtolower((string) ($_GET['slug'] ?? '')));
$page = isset(st_pillars()[$slug]) ? st_load_content('pillar', $slug) : null;
if (!$page) { http_response_code(404); header('X-Robots-Tag: noindex'); echo '<!DOCTYPE html><title>Not found</title><h1>Page not found</h1><p><a href="/">Home</a></p>'; exit; }
st_render_content_page($page, 'pillar');
