<?php
/**
 * form-source.php
 * Shared helper for the site's form handlers: works out which page a form was
 * submitted from, so every notification email says where the lead came from.
 *
 * Uses the browser's Referer header. Only our own hosts are trusted; anything
 * else (missing, another site, malformed) comes back as "unknown page".
 * The value is reduced to scheme + host + path (no query string), so tracking
 * parameters and anything a visitor pasted into the URL stay out of the email.
 */
function form_source_page(): string {
    $ref = $_SERVER['HTTP_REFERER'] ?? '';
    if ($ref === '') {
        return 'unknown page';
    }
    $parts = parse_url($ref);
    $host  = strtolower($parts['host'] ?? '');
    $ours  = ['serendipitytechnology.com', 'www.serendipitytechnology.com'];
    if (!in_array($host, $ours, true)) {
        return 'unknown page';
    }
    $path = $parts['path'] ?? '/';
    // Keep it to plain URL-path characters so nothing odd lands in the email
    $path = preg_replace('#[^A-Za-z0-9/_\-.]#', '', $path);
    return 'https://' . $host . ($path === '' ? '/' : $path);
}

function form_source_line(): string {
    return 'Submitted from: ' . form_source_page() . "\n\n";
}
