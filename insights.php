<?php
/**
 * Insights hub (/insights/) and articles (/insights/<slug>). Copy lives in content/insights/.
 */
require_once __DIR__ . '/lib/content-page.php';
$slug = preg_replace('/[^a-z0-9\-]/', '', strtolower((string) ($_GET['slug'] ?? '')));
if ($slug === '') {
    $page = st_load_content('insights', '_index');
    if ($page) { $page['slug'] = 'insights'; st_render_content_page($page, 'hub'); exit; }
} elseif (isset(st_article_pillars()[$slug]) && ($page = st_load_content('insights', $slug))) {
    st_render_content_page($page, 'article');
    exit;
}
http_response_code(404);
header('X-Robots-Tag: noindex');
echo '<!DOCTYPE html><title>Not found</title><h1>Page not found</h1><p><a href="/insights/">Insights</a> &middot; <a href="/">Home</a></p>';
