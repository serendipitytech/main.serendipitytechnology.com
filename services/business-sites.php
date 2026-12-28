<?php
/**
 * /services/business-sites: Website packages (Website, Website Plus)
 *
 * Hosted websites. Prices are the locked set (rate card, 2026-12-28).
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Small Business Website Packages | Serendipity Technology</title>
  <meta name="description" content="Small business websites with hosting, SSL and daily backups. $20/month plus $99 setup, or $49/month plus $199 setup for up to 5 pages.">
  <link rel="icon" href="/img/logos/serendipity_icon_150.png">

  <!-- Open Graph -->
  <meta property="og:title" content="Website Packages | From $20/month">
  <meta property="og:description" content="Websites we build, host and keep secure. Two simple plans, month to month or yearly.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://serendipitytechnology.com/services/business-sites">
  <meta property="og:image" content="https://serendipitytechnology.com/img/logos/serendipity_icon_500.png">

  <link rel="canonical" href="https://serendipitytechnology.com/services/business-sites">

  <!-- Schema.org Service -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Small business website design and hosting",
    "name": "Small Business Websites",
    "description": "Small business websites we build, host and keep secure, with changes on request.",
    "provider": {
      "@type": "Organization",
      "name": "Serendipity Technology",
      "url": "https://serendipitytechnology.com"
    },
    "areaServed": [
      { "@type": "Place", "name": "Volusia County, FL" },
      { "@type": "Place", "name": "Central Florida" },
      { "@type": "State", "name": "Florida" }
    ],
    "offers": {
      "@type": "Offer",
      "price": "20",
      "priceCurrency": "USD",
      "description": "Website package, from $20/month plus $99 setup",
      "url": "https://serendipitytechnology.com/services/business-sites"
    }
  }
  </script>

  <?php include __DIR__ . '/partials/service-styles.php'; ?>
</head>
<body class="svc-page has-fixed-header">

<?php
$header_always_visible = true;
$header_chat_action = 'openBusinessContactModal()';
include __DIR__ . '/../partials/site-header.php';
?>

<?php
/* ============ HERO ============ */
$hero_bg_image    = 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=2000&q=70';
$hero_eyebrow     = 'Websites';
$hero_title       = 'Small business websites, hosted and looked after';
$hero_lede        = 'We build your site, host it and keep it secure. When something needs to change, send us the request. From $20/month.';
$hero_accent_text = 'Get Started';
$hero_accent_href = 'javascript:openBusinessContactModal()';
$hero_cta_text    = 'See Pricing';
$hero_cta_href    = '#pricing';
$hero_secondary_text = "What's Included";
$hero_secondary_href = '#features';
include __DIR__ . '/partials/service-hero.php';
?>

<?php
/* ============ FEATURES ============ */
$features_title    = 'Everything your business site needs';
$features_subtitle = 'No servers to manage. A professional web presence, with a real person on the other end.';
$features_items = [
  [
    'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07M8.46 8.46a5 5 0 0 0 0 7.07"/></svg>',
    'title' => 'Changes on Request',
    'desc'  => 'Update your hours, swap a photo, post an announcement. Send us the request and we make the change.',
  ],
  [
    'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
    'title' => 'Hosting, SSL and Daily Backups',
    'desc'  => 'Managed hosting with automatic SSL certificates, daily backups and server-level security monitoring. Nothing for you to install or maintain.',
  ],
  [
    'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
    'title' => 'Email at Your Domain',
    'desc'  => 'Website Plus includes 2 mailboxes, so you can write to customers from your own domain instead of a free address.',
  ],
  [
    'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>',
    'title' => 'Mobile-Responsive Design',
    'desc'  => 'Your site looks and works well on phones, tablets and desktops. We design for phones first.',
  ],
  [
    'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
    'title' => 'Clear Change Pricing',
    'desc'  => 'Website changes are $19 each. Website Plus includes 2 changes a month, then $10 each.',
  ],
  [
    'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
    'title' => 'One Page or Five',
    'desc'  => 'Website is a single page. Website Plus covers up to 5 pages.',
  ],
  [
    'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
    'title' => 'Your Own Domain',
    'desc'  => 'Bring your existing domain or we help you pick one. We handle DNS and SSL. You own the domain.',
  ],
  [
    'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    'title' => 'Real Human Support',
    'desc'  => 'We are a small team, and a person answers you.',
  ],
  [
    'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.6L19.5 10l-5.6 1.9L12 17.5l-1.9-5.6L4.5 10l5.6-1.4z"/></svg>',
    'title' => 'AI-Assisted Edits',
    'desc'  => 'Included. AI helps draft your change, and we check it before it goes live.',
  ],
  [
    'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/></svg>',
    'title' => 'Client Portal',
    'desc'  => 'Included. Send change requests and follow their status in your own portal.',
  ],
  [
    'icon' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
    'title' => 'GA4 Analytics',
    'desc'  => 'Included. Google Analytics (GA4) reporting, so you can see where visitors come from and which pages they read.',
  ],
];
include __DIR__ . '/partials/service-features.php';
?>

<?php
/* ============ PRICING ============ */
$pricing_title    = 'Simple, predictable pricing';
$pricing_subtitle = 'Two plans. Pay monthly, or pay yearly and get one month free.';
$pricing_tiers = [
  [
    'name'    => 'Website',
    'tagline' => 'One page that does the job',
    'price'   => 20,
    'period'  => '/month',
    'setup'   => '$99 one-time setup. Or $220 a year.',
    'features' => [
      '1-page website',
      'Hosting and SSL included',
      'Daily backups',
      'Server-level security monitoring',
      'AI-assisted edits',
      'Client portal',
      'GA4 analytics reporting',
      'Changes <strong>$19 each</strong>',
    ],
    'featured'  => false,
    'cta_text'  => 'Get Started',
    'cta_href'  => 'javascript:openBusinessContactModal()',
  ],
  [
    'name'    => 'Website Plus',
    'tagline' => 'More pages, changes included',
    'price'   => 49,
    'period'  => '/month',
    'setup'   => '$199 one-time setup. Or $539 a year.',
    'features' => [
      'Up to 5 pages',
      'Hosting and SSL included',
      'Daily backups',
      'Server-level security monitoring',
      'AI-assisted edits',
      'Client portal',
      'GA4 analytics reporting',
      '<strong>2 changes a month</strong>, then $10 each',
      '<strong>2 email mailboxes</strong>',
    ],
    'featured' => true,
    'badge'    => 'More included',
    'cta_text' => 'Get Started',
    'cta_href' => 'javascript:openBusinessContactModal()',
  ],
];
$pricing_footnote = 'Yearly price is 11 months for 12 and does not include the one-time setup fee. Running a campaign that ends within 12 months? See <a href="/services/candidates">Campaign Sites</a>. Need more than 5 pages or something custom? <a href="javascript:openBusinessContactModal()">Ask us for a quote</a>.';
include __DIR__ . '/partials/service-pricing.php';
?>

<?php
/* ============ FAQ ============ */
$faq_title = 'Common questions';
$faq_items = [
  [
    'q' => 'Can you move my existing website over?',
    'a' => 'Usually, yes. Send us the address and we will tell you what fits in your plan and what would be quoted, before you commit.',
  ],
  [
    'q' => 'What counts as a change?',
    'a' => 'One content request, such as new hours and a new phone number, swapping photos, or adding an announcement. Redesigns, new sections and new pages are quoted separately.',
  ],
  [
    'q' => 'How do I ask for a change?',
    'a' => 'Send the request through your client portal, or email us. We make the change and let you know when it is live.',
  ],
  [
    'q' => 'Can I cancel anytime?',
    'a' => 'Monthly plans have no contract or early-termination fee. Cancel at the end of any billing month and your site stays up through the period you paid for.',
  ],
  [
    'q' => 'Do I own my domain?',
    'a' => 'Yes. If we register a domain for you, it is registered in your name or your business name. If you leave, it goes with you.',
  ],
  [
    'q' => 'What is the difference between a page and a section?',
    'a' => 'A page has its own address, like /about or /services. Sections are blocks you scroll through on one page. Website is one page with as many sections as the content needs at launch. Website Plus can have up to 5 pages.',
  ],
  [
    'q' => 'How long does it take to launch?',
    'a' => 'It depends mostly on how quickly we have your content and branding. Tell us if you have a hard date and we will say whether we can meet it.',
  ],
  [
    'q' => 'Do you build online stores or booking systems?',
    'a' => 'These plans cover informational and lead-generation websites. Stores, booking and other interactive features are quoted. See <a href="/custom-software-development">custom software development</a> for how those projects run.',
  ],
  [
    'q' => 'Can I see designs before I choose?',
    'a' => 'Yes. Our <a href="/templates">site templates</a> show the starting points we launch from, and each site is adjusted to your content and brand.',
  ],
];
include __DIR__ . '/partials/service-faq.php';
?>

<?php
/* ============ CLOSING CTA ============ */
$cta_title          = 'Ready to launch your site?';
$cta_subtitle       = 'Tell us about your business and we will take it from there.';
$cta_text           = 'Get Started';
$cta_href           = 'javascript:openBusinessContactModal()';
$cta_secondary_text = 'Have Questions? Contact Us';
$cta_secondary_href = 'javascript:openBusinessContactModal()';
include __DIR__ . '/partials/service-cta.php';
?>

<?php include __DIR__ . '/../partials/site-footer.php'; ?>

<!-- Business Contact Modal -->
<div id="businessContactModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:1000; overflow-y:auto;">
  <div style="min-height:100%; display:flex; align-items:flex-start; justify-content:center; padding:32px 16px;">
    <div style="background:#fff; border-radius:12px; box-shadow:0 20px 60px rgba(0,0,0,0.2); width:100%; max-width:640px; position:relative;">

      <!-- Modal header -->
      <div style="position:sticky; top:0; background:#fff; border-bottom:1px solid #e5e7eb; padding:16px 24px; border-radius:12px 12px 0 0; display:flex; align-items:center; justify-content:space-between; z-index:10;">
        <div>
          <h2 style="margin:0 0 2px; font-size:18px; font-weight:700; color:#1f2937;">Get in Touch</h2>
          <p style="margin:0; font-size:13px; color:#6b7280;">Tell us about your business and we'll get back within 24 hours</p>
        </div>
        <button onclick="closeBusinessContactModal()" aria-label="Close"
          style="width:36px; height:36px; border:none; background:none; cursor:pointer; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#9ca3af; transition:background 0.15s;"
          onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='none'">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </button>
      </div>

      <!-- Form -->
      <form id="businessContactForm" style="padding:24px;" novalidate>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
          <label style="display:block;">
            <span style="font-size:13px; font-weight:600; color:#374151; display:block; margin-bottom:4px;">Name <span style="color:#F7B06A;">*</span></span>
            <input type="text" name="name" required
              style="width:100%; padding:9px 12px; border:1px solid #e5e7eb; border-radius:6px; font-size:14px; background:#f9fafb; box-sizing:border-box; font-family:inherit; color:#1f2937;"
              onfocus="this.style.borderColor='#4FC4F0';this.style.boxShadow='0 0 0 3px rgba(79,196,240,0.15)';this.style.background='#fff'"
              onblur="this.style.borderColor='#e5e7eb';this.style.boxShadow='none';this.style.background='#f9fafb'">
          </label>
          <label style="display:block;">
            <span style="font-size:13px; font-weight:600; color:#374151; display:block; margin-bottom:4px;">Email <span style="color:#F7B06A;">*</span></span>
            <input type="email" name="email" required
              style="width:100%; padding:9px 12px; border:1px solid #e5e7eb; border-radius:6px; font-size:14px; background:#f9fafb; box-sizing:border-box; font-family:inherit; color:#1f2937;"
              onfocus="this.style.borderColor='#4FC4F0';this.style.boxShadow='0 0 0 3px rgba(79,196,240,0.15)';this.style.background='#fff'"
              onblur="this.style.borderColor='#e5e7eb';this.style.boxShadow='none';this.style.background='#f9fafb'">
          </label>
          <label style="display:block;">
            <span style="font-size:13px; font-weight:600; color:#374151; display:block; margin-bottom:4px;">Phone <span style="font-size:12px; font-weight:400; color:#9ca3af;">(optional)</span></span>
            <input type="tel" name="phone"
              style="width:100%; padding:9px 12px; border:1px solid #e5e7eb; border-radius:6px; font-size:14px; background:#f9fafb; box-sizing:border-box; font-family:inherit; color:#1f2937;"
              onfocus="this.style.borderColor='#4FC4F0';this.style.boxShadow='0 0 0 3px rgba(79,196,240,0.15)';this.style.background='#fff'"
              onblur="this.style.borderColor='#e5e7eb';this.style.boxShadow='none';this.style.background='#f9fafb'">
          </label>
          <label style="display:block;">
            <span style="font-size:13px; font-weight:600; color:#374151; display:block; margin-bottom:4px;">Business Name <span style="color:#F7B06A;">*</span></span>
            <input type="text" name="business_name" required
              style="width:100%; padding:9px 12px; border:1px solid #e5e7eb; border-radius:6px; font-size:14px; background:#f9fafb; box-sizing:border-box; font-family:inherit; color:#1f2937;"
              onfocus="this.style.borderColor='#4FC4F0';this.style.boxShadow='0 0 0 3px rgba(79,196,240,0.15)';this.style.background='#fff'"
              onblur="this.style.borderColor='#e5e7eb';this.style.boxShadow='none';this.style.background='#f9fafb'">
          </label>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
          <label style="display:block;">
            <span style="font-size:13px; font-weight:600; color:#374151; display:block; margin-bottom:4px;">Business Type</span>
            <select name="business_type"
              style="width:100%; padding:9px 12px; border:1px solid #e5e7eb; border-radius:6px; font-size:14px; background:#f9fafb; box-sizing:border-box; font-family:inherit; color:#1f2937;"
              onfocus="this.style.borderColor='#4FC4F0';this.style.background='#fff'"
              onblur="this.style.borderColor='#e5e7eb';this.style.background='#f9fafb'">
              <option value="">Select</option>
              <option value="retail">Retail / Shop</option>
              <option value="restaurant">Restaurant / Food</option>
              <option value="services">Professional Services</option>
              <option value="nonprofit">Nonprofit</option>
              <option value="contractor">Contractor / Trades</option>
              <option value="healthcare">Healthcare / Wellness</option>
              <option value="other">Other</option>
            </select>
          </label>
          <label style="display:block;">
            <span style="font-size:13px; font-weight:600; color:#374151; display:block; margin-bottom:4px;">Plan Interest</span>
            <select name="tier_interest"
              style="width:100%; padding:9px 12px; border:1px solid #e5e7eb; border-radius:6px; font-size:14px; background:#f9fafb; box-sizing:border-box; font-family:inherit; color:#1f2937;"
              onfocus="this.style.borderColor='#4FC4F0';this.style.background='#fff'"
              onblur="this.style.borderColor='#e5e7eb';this.style.background='#f9fafb'">
              <option value="">Not sure yet</option>
              <option value="website">Website ($20/mo)</option>
              <option value="website_plus">Website Plus ($49/mo)</option>
              <option value="quote">Something bigger (quote)</option>
            </select>
          </label>
        </div>

        <label style="display:block; margin-bottom:12px;">
          <span style="font-size:13px; font-weight:600; color:#374151; display:block; margin-bottom:4px;">Current Website <span style="font-size:12px; font-weight:400; color:#9ca3af;">(if any)</span></span>
          <input type="url" name="current_website" placeholder="https://yourbusiness.com"
            style="width:100%; padding:9px 12px; border:1px solid #e5e7eb; border-radius:6px; font-size:14px; background:#f9fafb; box-sizing:border-box; font-family:inherit; color:#1f2937;"
            onfocus="this.style.borderColor='#4FC4F0';this.style.boxShadow='0 0 0 3px rgba(79,196,240,0.15)';this.style.background='#fff'"
            onblur="this.style.borderColor='#e5e7eb';this.style.boxShadow='none';this.style.background='#f9fafb'">
        </label>

        <label style="display:block; margin-bottom:16px;">
          <span style="font-size:13px; font-weight:600; color:#374151; display:block; margin-bottom:4px;">Message <span style="font-size:12px; font-weight:400; color:#9ca3af;">(optional)</span></span>
          <textarea name="message" rows="3" placeholder="Tell us about your business, any specific needs, or questions..."
            style="width:100%; padding:9px 12px; border:1px solid #e5e7eb; border-radius:6px; font-size:14px; background:#f9fafb; box-sizing:border-box; font-family:inherit; color:#1f2937; resize:vertical;"
            onfocus="this.style.borderColor='#4FC4F0';this.style.boxShadow='0 0 0 3px rgba(79,196,240,0.15)';this.style.background='#fff'"
            onblur="this.style.borderColor='#e5e7eb';this.style.boxShadow='none';this.style.background='#f9fafb'"></textarea>
        </label>

        <div id="businessFormMessage" style="display:none; margin-bottom:12px; padding:10px 14px; border-radius:6px; font-size:14px;"></div>

        <button type="submit" id="businessSubmitBtn"
          style="display:flex; align-items:center; justify-content:center; gap:8px; width:100%; padding:12px 24px; font-size:15px; font-weight:700; background:#1A7FAA; color:#fff; border:none; border-radius:6px; cursor:pointer; font-family:inherit; transition:background 0.15s;">
          Submit Inquiry
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
          </svg>
        </button>
      </form>
    </div>
  </div>
</div>

<script>
function openBusinessContactModal() {
  document.getElementById('businessContactModal').style.display = 'block';
  document.body.style.overflow = 'hidden';
}
function closeBusinessContactModal() {
  document.getElementById('businessContactModal').style.display = 'none';
  document.body.style.overflow = '';
}
document.getElementById('businessContactModal').addEventListener('click', function(e) {
  if (e.target === this) closeBusinessContactModal();
});
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeBusinessContactModal();
});

document.getElementById('businessContactForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  var btn = document.getElementById('businessSubmitBtn');
  var msg = document.getElementById('businessFormMessage');

  var name          = this.querySelector('[name="name"]').value.trim();
  var email         = this.querySelector('[name="email"]').value.trim();
  var business_name = this.querySelector('[name="business_name"]').value.trim();

  var errors = [];
  if (!name)          errors.push('Name is required.');
  if (!email)         errors.push('Email is required.');
  else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push('Please enter a valid email address.');
  if (!business_name) errors.push('Business name is required.');

  if (errors.length) {
    msg.style.display = 'block';
    msg.style.background = '#fef2f2';
    msg.style.border = '1px solid #fecaca';
    msg.style.color = '#b91c1c';
    msg.textContent = errors.join(' ');
    return;
  }

  btn.disabled = true;
  btn.textContent = 'Sending...';

  var formData = new FormData(this);
  var data = Object.fromEntries(formData);

  try {
    var response = await fetch('/api/business-inquiry.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
    var result = await response.json();

    if (result.success) {
      if (window.siteTrackLead) { siteTrackLead({ form_location: 'service_business_sites', lead_type: 'general_inquiry' }); } else if (typeof gtag === 'function') { gtag('event', 'generate_lead', { form_location: 'service_business_sites' }); }
      msg.style.display = 'block';
      msg.style.background = '#f0fdf4';
      msg.style.border = '1px solid #bbf7d0';
      msg.style.color = '#166534';
      msg.textContent = "Thanks! We'll be in touch within 24 hours.";
      this.reset();
    } else {
      throw new Error(result.message || 'Something went wrong');
    }
  } catch (err) {
    msg.style.display = 'block';
    msg.style.background = '#fef2f2';
    msg.style.border = '1px solid #fecaca';
    msg.style.color = '#b91c1c';
    msg.textContent = err.message || 'Something went wrong. Please try again or email us directly.';
  }

  btn.disabled = false;
  btn.innerHTML = 'Submit Inquiry <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';
});
</script>

</body>
</html>
