<?php
// SIP-domain outbound handler for serendipity.sip.twilio.com registered devices.
// Per-device caller ID + e911 routing. CoS 2026-08-31.
// e911=true means emergency calls (911/933) route using this device's location-registered
// Twilio number as caller ID. e911=false lines get a spoken dead-end on 911 (no misroute, no $75 fee).
header('Content-Type: text/xml; charset=utf-8');

$devices = [
    'troydesk'    => ['callerId' => '+14075456070', 'e911' => false], // test desk phone, NOT location-registered
    'atacordless' => ['callerId' => '+15616220395', 'e911' => true],  // HT802 ATA, 561-622-0395, e911 @ PB Gardens
    'desk2'       => ['callerId' => '+14075456070', 'e911' => false], // second test desk phone, NOT location-registered
    // Softphone (Telephone.app on Troy's Mac). e911 is deliberately FALSE and must
    // stay that way: a laptop moves between networks, so there is no dispatchable
    // address to register. 911 from here gets the spoken block, which is the correct
    // and safe outcome. Never flip this to true without a fixed, registered location.
    'troymac'     => ['callerId' => '+14075456070', 'e911' => false], // Mac softphone, main line caller ID
];
$defaultCallerId = '+14075456070';

// Internal extension dialing (intercom). Maps a 3-digit extension to its SIP username
// on the same domain. All four endpoints are live as of 2026-09-09.
$sipDomain = 'serendipity.sip.twilio.com';
$extensions = [
    '101' => 'troydesk',
    '102' => 'desk2',
    '103' => 'atacordless',
    '104' => 'troymac',
];
$extensionByUser = array_flip($extensions);

function xml($s){ echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . $s; exit; }

// Identify the calling device from the SIP From (e.g. sip:atacordless@serendipity.sip.twilio.com)
$from = isset($_REQUEST['From']) ? $_REQUEST['From'] : '';
$user = '';
if (preg_match('/sip:([^@;>]+)@/i', $from, $m)) { $user = strtolower($m[1]); }
$dev = isset($devices[$user]) ? $devices[$user] : ['callerId' => $defaultCallerId, 'e911' => false];

// Parse the dialed target from the SIP To
$to = isset($_REQUEST['To']) ? $_REQUEST['To'] : '';
if (preg_match('/sip:\+?([0-9]+)@/i', $to, $m)) { $digits = $m[1]; }
else { $digits = preg_replace('/[^0-9]/', '', $to); }

// Emergency handling MUST come before E.164 normalization
if (in_array($digits, ['911', '933'], true)) {
    if (!empty($dev['e911'])) {
        xml('<Response><Dial callerId="' . htmlspecialchars($dev['callerId']) . '">' . $digits . '</Dial></Response>');
    }
    xml('<Response><Say voice="Polly.Joanna">Emergency calling is not available on this line. '
      . 'Please hang up and dial 9 1 1 from a mobile phone.</Say><Hangup/></Response>');
}

// Internal extension check MUST come before E.164 normalization, else "101" gets
// mangled into a PSTN-style digit string.
if (isset($extensions[$digits])) {
    $targetUser = $extensions[$digits];
    $callerLabel = isset($extensionByUser[$user]) ? $extensionByUser[$user] : $user;
    xml('<Response><Dial answerOnBridge="true" callerId="' . htmlspecialchars($callerLabel) . '">'
      . '<Sip>sip:' . htmlspecialchars($targetUser) . '@' . htmlspecialchars($sipDomain) . '</Sip></Dial></Response>');
}

if (strlen($digits) === 10) { $digits = '1' . $digits; }
$dest = ($digits !== '') ? '+' . $digits : '';
if ($dest === '') {
    xml('<Response><Say>Sorry, no destination number was dialed.</Say><Hangup/></Response>');
}
xml('<Response><Dial callerId="' . htmlspecialchars($dev['callerId']) . '" answerOnBridge="true">'
  . '<Number>' . htmlspecialchars($dest) . '</Number></Dial></Response>');
