<?php
/**
 * /services/candidates/signup.php
 * Campaign signup form — Pass 1 (data collection, no Stripe yet).
 * Collects full campaign details and posts to /api/candidate-signup.php.
 *
 * TODO: Pass 2 — add Stripe Checkout after candidate-signup.php saves the record.
 */

$error = trim($_GET['error'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campaign Signup | Serendipity Technology</title>
  <meta name="description" content="Start your campaign website. Tell us about your race and we'll get your site live in days.">
  <link rel="icon" href="/img/logos/serendipity_icon_150.png">
  <meta name="robots" content="noindex,follow">
  <link rel="canonical" href="https://serendipitytechnology.com/services/candidates/signup">

  <?php include __DIR__ . '/../partials/service-styles.php'; ?>
  <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  <style>
    /* ---- Signup page extras ---- */
    .signup-hero {
      background: linear-gradient(135deg, #1a2a3a 0%, #0f1e2d 100%);
      padding: 56px 16px 64px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .signup-hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image:
        radial-gradient(circle at 15% 40%, rgba(79,196,240,0.18) 0%, transparent 55%),
        radial-gradient(circle at 85% 60%, rgba(247,176,106,0.15) 0%, transparent 55%);
      pointer-events: none;
    }
    .signup-hero > .svc-container { position: relative; z-index: 1; }

    .signup-card {
      background: #fff;
      border-radius: var(--svc-radius-lg);
      box-shadow: 0 12px 40px rgba(0,0,0,0.16);
      border: 1px solid var(--svc-border);
      max-width: 760px;
      margin: 0 auto;
      overflow: hidden;
    }

    .signup-card-header {
      padding: 28px 32px 20px;
      border-bottom: 1px solid var(--svc-border);
      background: var(--svc-bg-alt);
    }

    .signup-card-header h1 {
      font-family: "Gill Sans", "Gill Sans MT", 'Roboto', sans-serif;
      font-size: 24px;
      font-weight: 700;
      color: var(--svc-text);
      margin: 0 0 4px 0;
    }

    .signup-card-header p {
      font-size: 14px;
      color: var(--svc-text-muted);
      margin: 0;
    }

    .signup-form { padding: 28px 32px 32px; }

    .signup-section {
      margin-bottom: 32px;
    }

    .signup-section-title {
      font-size: 13px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #1A7FAA;
      margin: 0 0 16px 0;
      padding-bottom: 8px;
      border-bottom: 2px solid var(--svc-border);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .signup-section-title::before {
      content: attr(data-num);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: var(--svc-primary-solid, #1A7FAA);
      color: #fff;
      font-size: 11px;
      font-weight: 700;
      flex-shrink: 0;
    }

    .signup-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }
    .signup-grid .full { grid-column: 1 / -1; }

    .signup-field label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: var(--svc-text);
      margin-bottom: 5px;
    }
    .signup-field label .req {
      color: #9a4d0b;
      margin-left: 2px;
    }
    .signup-field label .opt {
      font-weight: 400;
      color: var(--svc-text-muted);
      margin-left: 4px;
      font-size: 12px;
    }

    .signup-input {
      width: 100%;
      padding: 9px 12px;
      font-size: 14px;
      border: 1px solid var(--svc-border);
      border-radius: var(--svc-radius-sm);
      background: var(--svc-bg-alt);
      color: var(--svc-text);
      font-family: inherit;
      box-sizing: border-box;
      transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
    }
    .signup-input:focus {
      outline: none;
      border-color: var(--svc-primary);
      box-shadow: 0 0 0 3px rgba(79,196,240,0.15);
      background: #fff;
    }
    .signup-input::placeholder { color: var(--svc-text-subtle); }

    .signup-checks {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-bottom: 24px;
    }
    .signup-check {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-size: 14px;
      color: var(--svc-text-muted);
      cursor: pointer;
    }
    .signup-check input[type="checkbox"] {
      flex-shrink: 0;
      margin-top: 2px;
      width: 16px;
      height: 16px;
      accent-color: var(--svc-primary);
      cursor: pointer;
    }
    .signup-check a { color: #1A7FAA; text-decoration: underline; }

    .signup-submit {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      width: 100%;
      padding: 14px 24px;
      font-size: 16px;
      font-weight: 700;
      background: var(--svc-accent);
      color: #1F2937;
      border: none;
      border-radius: var(--svc-radius-sm);
      cursor: pointer;
      font-family: inherit;
      transition: background 0.15s, transform 0.1s;
    }
    .signup-submit:hover { background: #f59e0b; }
    .signup-submit:active { transform: translateY(1px); }

    .signup-notice {
      margin-top: 12px;
      font-size: 12px;
      color: var(--svc-text-muted);
      text-align: center;
    }

    .signup-input[aria-invalid="true"] { border-color: #b91c1c; }
    .field-msg { display: block; margin-top: 4px; font-size: 13px; color: #b91c1c; }
    .signup-submit:focus-visible, .signup-check input:focus-visible { outline: 3px solid #1A7FAA; outline-offset: 2px; }

    .error-banner {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #b91c1c;
      border-radius: var(--svc-radius-sm);
      padding: 12px 16px;
      font-size: 14px;
      margin-bottom: 20px;
    }

    @media (max-width: 640px) {
      .signup-grid { grid-template-columns: 1fr; }
      .signup-form { padding: 20px 16px 24px; }
      .signup-card-header { padding: 20px 16px 16px; }
    }
  </style>
</head>
<body class="svc-page has-fixed-header">

<?php
$header_always_visible = true;
$header_chat_action = 'openContactModal()';
include __DIR__ . '/../../partials/site-header.php';
?>

<!-- Hero banner -->
<div class="signup-hero">
  <div class="svc-container">
    <p class="svc-eyebrow" style="color:#F7B06A; text-align:center;">Campaign Site, $20/month + $49 setup</p>
    <h2 style="font-family:'Gill Sans','Gill Sans MT',sans-serif; font-size:32px; font-weight:700; color:#fff; margin:0 0 8px; text-align:center;">
      Tell us about your campaign
    </h2>
    <p style="color:rgba(255,255,255,0.7); font-size:15px; margin:0; text-align:center;">
      We'll review your submission and email you within 1 business day to confirm domain availability and next steps.
    </p>
  </div>
</div>

<!-- Form card -->
<section class="svc-section" style="padding-top:40px; padding-bottom:64px; background:var(--svc-bg-alt);">
  <div class="svc-container">
    <div class="signup-card">
      <div class="signup-card-header">
        <h1>Campaign Signup Form</h1>
        <p>All fields marked <span style="color:#9a4d0b;">*</span> are required. Everything else helps us get your site right the first time.</p>
      </div>

      <form class="signup-form" method="POST" action="/api/candidate-signup.php" id="signupForm">

        <div class="error-banner" id="errorBanner" role="alert" tabindex="-1"<?= $error ? '' : ' hidden' ?>><?= htmlspecialchars($error) ?></div>

        <!-- Section 1: Candidate Info -->
        <div class="signup-section">
          <p class="signup-section-title" data-num="1">Candidate Info</p>
          <div class="signup-grid">
            <div class="signup-field full">
              <label for="candidate_name">Candidate Full Name <span class="req">*</span></label>
              <input class="signup-input" type="text" id="candidate_name" name="candidate_name"
                placeholder="Jane Smith" required>
            </div>
            <div class="signup-field">
              <label for="candidate_email">Candidate Email <span class="req">*</span>
                <span class="opt">(becomes your login)</span></label>
              <input class="signup-input" type="email" id="candidate_email" name="candidate_email"
                placeholder="jane@example.com" required>
            </div>
            <div class="signup-field">
              <label for="candidate_phone">Candidate Phone <span class="opt">(optional)</span></label>
              <input class="signup-input" type="tel" id="candidate_phone" name="candidate_phone"
                placeholder="(407) 555-1234">
            </div>
          </div>
        </div>

        <!-- Section 2: Campaign Details -->
        <div class="signup-section">
          <p class="signup-section-title" data-num="2">Campaign Details</p>
          <div class="signup-grid">
            <div class="signup-field full">
              <label for="campaign_name">Campaign / Committee Name <span class="req">*</span>
                <span class="opt">(as registered with election supervisor)</span></label>
              <input class="signup-input" type="text" id="campaign_name" name="campaign_name"
                placeholder="Jane Smith for Volusia County School Board" required>
            </div>
            <div class="signup-field">
              <label for="office">Office Sought <span class="req">*</span></label>
              <input class="signup-input" type="text" id="office" name="office"
                placeholder="School Board, District 4" required>
            </div>
            <div class="signup-field">
              <label for="jurisdiction">Jurisdiction <span class="opt">(optional)</span></label>
              <input class="signup-input" type="text" id="jurisdiction" name="jurisdiction"
                placeholder="Volusia County">
            </div>
            <div class="signup-field">
              <label for="party">Party Affiliation <span class="opt">(optional)</span></label>
              <select class="signup-input" id="party" name="party">
                <option value="">Select</option>
                <option value="Democrat">Democrat</option>
                <option value="Republican">Republican</option>
                <option value="Nonpartisan">Nonpartisan</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="signup-field">
              <label for="election_date">Election Date <span class="req">*</span></label>
              <input class="signup-input" type="date" id="election_date" name="election_date" required>
            </div>
            <div class="signup-field">
              <label for="primary_date">Primary Date <span class="opt">(if applicable)</span></label>
              <input class="signup-input" type="date" id="primary_date" name="primary_date">
            </div>
            <div class="signup-field">
              <label for="treasurer_name">Treasurer Name <span class="opt">(optional)</span></label>
              <input class="signup-input" type="text" id="treasurer_name" name="treasurer_name"
                placeholder="Bob Jones">
            </div>
            <div class="signup-field">
              <label for="treasurer_email">Treasurer Email <span class="opt">(optional)</span></label>
              <input class="signup-input" type="email" id="treasurer_email" name="treasurer_email"
                placeholder="treasurer@example.com">
            </div>
          </div>
        </div>

        <!-- Section 3: Website Details -->
        <div class="signup-section">
          <p class="signup-section-title" data-num="3">Website Details</p>
          <div class="signup-grid">
            <div class="signup-field">
              <label for="desired_domain">Desired Domain <span class="opt">(optional)</span></label>
              <input class="signup-input" type="text" id="desired_domain" name="desired_domain"
                placeholder="janesmith2026.com">
            </div>
            <div class="signup-field">
              <label for="backup_domains">Backup Domain Options <span class="opt">(optional)</span></label>
              <input class="signup-input" type="text" id="backup_domains" name="backup_domains"
                placeholder="smithforschoolboard.com, votesmith2026.com">
            </div>
            <div class="signup-field">
              <label for="donation_processor">Donation Processor <span class="opt">(optional)</span></label>
              <select class="signup-input" id="donation_processor" name="donation_processor">
                <option value="">Select</option>
                <option value="ActBlue">ActBlue</option>
                <option value="Anedot">Anedot</option>
                <option value="WinRed">WinRed</option>
                <option value="Other">Other</option>
                <option value="None">Not set up yet</option>
              </select>
            </div>
            <div class="signup-field">
              <label for="donation_url">Donation Link URL <span class="opt">(optional)</span></label>
              <input class="signup-input" type="url" id="donation_url" name="donation_url"
                placeholder="https://secure.actblue.com/donate/...">
            </div>
          </div>
        </div>

        <!-- Section 4: Confirmation -->
        <div class="signup-section">
          <p class="signup-section-title" data-num="4">Confirmation</p>
          <div class="signup-checks">
            <label class="signup-check">
              <input type="checkbox" name="confirm_rep" value="1" required>
              <span>I confirm I am the candidate or authorized representative of this campaign.</span>
            </label>
            <label class="signup-check">
              <input type="checkbox" name="confirm_optin" value="1" required>
              <span>I understand that any newsletter add-on is for opt-in subscribers only, no voter file blasts.</span>
            </label>
            <label class="signup-check">
              <input type="checkbox" name="confirm_tos" value="1" required>
              <span>I agree to the <a href="/terms" target="_blank">Terms of Service</a> and <a href="/privacy-policy" target="_blank">Privacy Policy</a>.</span>
            </label>
          </div>

          <button type="submit" class="signup-submit">
            Submit Signup
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
            </svg>
          </button>
          <p class="signup-notice">
            No payment is taken on this page. We'll review your submission, confirm your domain, and then arrange the $49 setup payment with you. For campaigns ending within 12 months.
          </p>
        </div>

      </form>
    </div>

    <p style="text-align:center; margin-top:16px; font-size:13px; color:var(--svc-text-muted);">
      Questions? <a href="mailto:info@serendipitytech.net" style="color:#176E96;">info@serendipitytech.net</a>
      &nbsp;&middot;&nbsp;
      <a href="/services/candidates" style="color:var(--svc-text-muted);">Back to Campaign Site</a>
    </p>
  </div>
</section>

<script>
// Check fields in the page, and keep what was typed if the server sends the visitor back.
(function () {
  var form = document.getElementById('signupForm');
  var banner = document.getElementById('errorBanner');
  var KEY = 'campaignSignup';
  var fields = Array.prototype.slice.call(form.querySelectorAll('input[name], select[name]'));
  form.noValidate = true;

  if (new URLSearchParams(location.search).has('error')) {
    var saved = {};
    try { saved = JSON.parse(sessionStorage.getItem(KEY)) || {}; } catch (e) {}
    fields.forEach(function (f) {
      if (!(f.name in saved)) return;
      if (f.type === 'checkbox') f.checked = saved[f.name]; else f.value = saved[f.name];
    });
    banner.focus();
  }

  function message(f) {
    var v = f.value.trim();
    if (f.required && (f.type === 'checkbox' ? !f.checked : !v)) return f.type === 'checkbox' ? 'Please check this box to continue.' : 'This field is required.';
    if (f.type === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return 'Enter an email address like name@example.com.';
    if (!f.validity.valid) return f.type === 'url' ? 'Enter a full link, starting with https://' : 'Check this value.';
    return '';
  }

  function mark(f) {
    var text = message(f);
    var id = f.name + '_msg';
    var el = document.getElementById(id);
    if (!text) {
      if (el) el.remove();
      f.removeAttribute('aria-invalid');
      f.removeAttribute('aria-describedby');
      return true;
    }
    if (!el) {
      el = document.createElement('span');
      el.id = id;
      el.className = 'field-msg';
      (f.type === 'checkbox' ? f.closest('label').lastElementChild : f.parentNode).appendChild(el);
    }
    el.textContent = text;
    f.setAttribute('aria-invalid', 'true');
    f.setAttribute('aria-describedby', id);
    return false;
  }

  fields.forEach(function (f) {
    f.addEventListener('change', function () { if (f.hasAttribute('aria-invalid')) mark(f); });
  });

  form.addEventListener('submit', function (event) {
    var bad = fields.filter(function (f) { return !mark(f); });
    if (bad.length) {
      event.preventDefault();
      banner.textContent = bad.length === 1 ? 'One item needs attention below.' : bad.length + ' items need attention below.';
      banner.hidden = false;
      bad[0].focus();
      return;
    }
    var data = {};
    fields.forEach(function (f) { data[f.name] = f.type === 'checkbox' ? f.checked : f.value; });
    try { sessionStorage.setItem(KEY, JSON.stringify(data)); } catch (e) {}
  });
})();
</script>

<?php include __DIR__ . '/../../partials/site-footer.php'; ?>
<?php include __DIR__ . '/../../partials/site-contact-modal.php'; ?>

</body>
</html>
