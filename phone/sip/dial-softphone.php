<?php
// Target of the main-line Studio flow's "softphone_dial" add-twiml-redirect widget.
// Connects the caller to the Mac softphone (Telephone.app) registered as `troymac`.
// voice agent, 2026-09-09.
//
// Mirrors the existing `screened_dial` pattern deliberately: return TwiML, let the
// Dial run, and when it ends control returns to Studio, whose return/timeout/fail
// transitions all land on voicemail_prompt. So an unanswered or failed dial falls
// through to the normal main-line voicemail with no extra wiring.
//
// NOTE: the softphone only rings while Telephone.app is running and REGISTERED.
// A sleeping laptop fails fast and the caller goes to voicemail, which is the
// intended and safe outcome for a business line.
header('Content-Type: text/xml; charset=utf-8');

$sipDomain = 'serendipity.sip.twilio.com';
$target    = 'troymac';
$timeout   = 20;              // seconds to ring before giving up to voicemail
$fallbackCallerId = '+14075456070';

$from = isset($_REQUEST['From']) ? trim($_REQUEST['From']) : '';
if ($from !== '' && $from[0] !== '+' && ctype_digit($from)) { $from = '+' . $from; }

// Show the real caller on the softphone; fall back to the main line if the From
// is anonymous or malformed so Dial never receives a bad callerId.
$callerId = preg_match('/^\+[1-9][0-9]{7,14}$/', $from) ? $from : $fallbackCallerId;

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
   . '<Response>'
   . '<Dial answerOnBridge="true" timeout="' . (int)$timeout . '" '
   . 'callerId="' . htmlspecialchars($callerId, ENT_QUOTES) . '">'
   . '<Sip>sip:' . htmlspecialchars($target, ENT_QUOTES) . '@' . htmlspecialchars($sipDomain, ENT_QUOTES) . '</Sip>'
   . '</Dial>'
   . '</Response>';
