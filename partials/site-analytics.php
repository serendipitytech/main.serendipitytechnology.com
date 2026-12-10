<?php
/**
 * Shared analytics head block: cookie notice/opt-out component + GA4 + Meta Pixel + event layer.
 *
 * The ONE place GA4, the Meta Pixel and the consent component are loaded for serendipitytechnology.com
 * (replaces the per-page hard-coded gtag snippets). Include it inside <head>; partials/site-header.php
 * also includes it (idempotent) so pages that never had a head include, e.g. /services/*, are covered.
 * The constant below stops a second include from double-loading.
 *
 * Standard: /docker/patterns/consent-tracking-disclosure.md (US opt-out model: disclose,
 * fire on load, real opt-out, honor Global Privacy Control). LOAD ORDER MATTERS and must not change:
 *   1. st-consent.js   (sync; sets Consent Mode default + applies a stored opt-out / GPC)
 *   2. gtag.js + gtag('set', content_group) + gtag('config')   (GA4 starts only AFTER step 1)
 *   3. Meta Pixel, only if stConsent.adsAllowed()   (fails closed; a no-op fbq stub otherwise)
 *   4. st-conversions.js + site-events.js (deferred; they only call gtag/fbq, never load a tag)
 * Component source of truth: /srv/sites/_shared/components/st-consent.js (copy at assets/js/).
 *
 * UPFRONT AD FUNNEL (/services/upfront, /book/upfront-demo) is deliberately UNTOUCHED: it keeps its
 * bespoke Pixel + funnel events in partials/site-tracking.php. On those two pages this partial emits
 * exactly the consent + GA4 block it always did (no content_group, no base Pixel, no st-conversions,
 * no cta_click), plus a one-line siteTrackLead shim so shared form handlers still work.
 *
 * Optional per-page variables, set BEFORE including this partial:
 *   $st_content_group  company|pillar|article|product|case_study|conversion|legal (auto-derived if unset)
 *   $st_pillar         fractional_cto|custom_software|ai_app_review|none
 *   $st_pixel_category Meta ViewContent content_category (pillar + product + case_study pages)
 *   $st_pixel_name     Meta ViewContent content_name
 *   $st_article_slug   article slug (article pages)
 */
if (defined('SITE_ANALYTICS_LOADED')) { return; }
define('SITE_ANALYTICS_LOADED', true);
const ST_GA4_ID = 'G-G50KCN37LQ';
// Meta Pixel (Events Manager allow list must keep serendipitytechnology.com and subdomains: append, never replace).
if (!defined('META_PIXEL_ID')) { define('META_PIXEL_ID', '1678137287072257'); }

$__st_script = $_SERVER['SCRIPT_NAME'] ?? '';
// PRIVATE / non-marketing surfaces never get any tag: /watch/<secret-slug> recordings (the URL itself is the
// credential; GA4/Meta would receive it), login/admin tools, short links, API and SMS endpoints.
// These pages include site-header.php, which includes this partial, so the exclusion must live here.
if (preg_match('#^/(watch|login|me|call-prep|chat|chat_ui|s|migrate|mail_test|send_sms|sms_inbound|contact_twilio|auth)\.php$#', $__st_script) || strpos($__st_script, '/api/') === 0) { return; }
$__st_upfront = (bool) preg_match('#^/(services/upfront\.php|book-upfront\.php)$#', $__st_script);
?>
<script src="/assets/js/st-consent.js?v=20261031" data-ga="<?= ST_GA4_ID ?>" data-ads="true" data-privacy="/privacy-policy#cookies"></script>
<?php if ($__st_upfront): ?>
<!-- Google Analytics 4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= ST_GA4_ID ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?= ST_GA4_ID ?>');
  window.siteTrackLead = function (p) { try { gtag('event', 'generate_lead', p || {}); } catch (e) {} };
</script>
<?php return; endif; ?>
<?php
// ---- Per-page metadata (content_group etc.) -------------------------------------------------
$__q = [];
if (!empty($_GET['slug'])) { $__q['slug'] = preg_replace('/[^a-z0-9\-]/', '', strtolower((string) $_GET['slug'])); }
$__slug = $__q['slug'] ?? '';

if (!isset($st_content_group)) {
    $st_content_group = 'company';
    if (preg_match('#^/services/([a-z0-9\-]+)\.php$#', $__st_script, $__m) && $__m[1] !== 'index') {
        $st_content_group = 'product';
        $st_pixel_category = $st_pixel_category ?? ('product_' . str_replace('-', '_', $__m[1]));
    } elseif ($__st_script === '/services/index.php') {
        $st_content_group = 'product';
    } elseif ($__st_script === '/project.php') {
        $st_content_group = 'case_study';
        $st_pixel_category = $st_pixel_category ?? ('case_study_' . str_replace('-', '_', $__slug));
    } elseif (in_array($__st_script, ['/book.php', '/get-started.php', '/services/candidates/signup.php', '/services/candidates/thanks.php'], true)) {
        $st_content_group = 'conversion';
    } elseif (in_array($__st_script, ['/privacy-policy.php', '/terms.php', '/engagement-terms.php'], true)) {
        $st_content_group = 'legal';
    }
}
$st_pillar = $st_pillar ?? 'none';
$__st_cfg = [
    'upfront' => false,
    'group'   => $st_content_group,
    'pillar'  => $st_pillar,
    'article' => $st_article_slug ?? '',
];
$__st_vc = (!empty($st_pixel_category))
    ? ['content_name' => $st_pixel_name ?? ($st_content_group . ':' . ($__slug ?: preg_replace('/\.php$/', '', trim($__st_script, '/')))), 'content_category' => $st_pixel_category]
    : null;
?>
<!-- Google Analytics 4 (config runs after st-consent.js has applied Consent Mode) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= ST_GA4_ID ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  window.__stCfg = <?= json_encode($__st_cfg, JSON_UNESCAPED_SLASHES) ?>;
  gtag('js', new Date());
  gtag('set', { content_group: window.__stCfg.group });
  gtag('config', '<?= ST_GA4_ID ?>');
</script>
<?php if (preg_match('/^\d{8,20}$/', META_PIXEL_ID)): ?>
<!-- Meta Pixel: loads only if the visitor has not opted out and is not sending Global Privacy Control (fails closed if st-consent.js is missing) -->
<script>
  if (window.stConsent && stConsent.adsAllowed()) {
  !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '<?= META_PIXEL_ID ?>');
  fbq('track', 'PageView');
<?php if ($__st_vc): ?>
  fbq('track', 'ViewContent', <?= json_encode($__st_vc, JSON_UNESCAPED_SLASHES) ?>);
<?php endif; ?>
  stConsent.onChange(function () { if (!stConsent.adsAllowed()) { try { fbq('consent', 'revoke'); } catch (e) {} } });
  } else { window.fbq = function(){}; }
</script>
<?php else: ?>
<script>window.fbq = window.fbq || function(){};</script>
<?php endif; ?>
<script src="/assets/js/st-conversions.js?v=20261205" defer></script>
<script src="/assets/js/site-events.js?v=20261205" defer></script>
