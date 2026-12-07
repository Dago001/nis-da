<?php
// NIS Digital Academy (NIS-DA) — Enterprise Security Hardening CLI Script.
// Configures Moodle 5.1 core security settings against brute-force, XSS, CSRF,
// clickjacking, SSRF, session hijacking, and user/profile enumeration.

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../config.php');

echo "=== Applying Enterprise Security Hardening to NIS Digital Academy (Moodle 5.1) ===\n";

$settings = [
    // 1. Brute-Force & Account Lockout Protection
    'lockoutthreshold' => 5,          // Lock account after 5 consecutive failed logins
    'lockoutwindow'    => 1800,       // 30-minute observation window
    'lockoutduration'  => 1800,       // 30-minute automatic lockout duration

    // 2. Strong Password Policy
    'passwordpolicy'             => 1,
    'minpasswordlength'          => 10,
    'minpassworddigits'          => 1,
    'minpasswordlower'           => 1,
    'minpasswordupper'           => 1,
    'minpasswordnonalphanum'     => 1,
    'passwordreuselimit'         => 5,
    'maxconsecutiveidentchars'   => 3,

    // 3. Session & Cookie Security (XSS / CSRF / Session Hijacking Mitigation)
    'cookiehttponly'   => 1,          // Prevent JS document.cookie access
    'sessiontimeout'   => 3600,       // 60-minute idle session timeout
    'allowframembedding' => 0,        // Anti-clickjacking (X-Frame-Options)

    // 4. Privacy, Enumeration & Information Disclosure Prevention
    'guestloginbutton'           => 0, // Hide guest access button on enterprise login page
    'forceloginforprofiles'      => 1, // Block unauthenticated scraping of officer profiles
    'forceloginforprofileimage'  => 1, // Block unauthenticated access to officer photos
    'protectusernames'           => 1, // Prevent Service Number enumeration on password reset
    'cronclionly'                => 1, // Block web-based cron DoS
    'debug'                      => 0, // Disable debug stack traces
    'debugdisplay'               => 0, // Never display PHP/SQL errors to users
    'perfdebug'                  => 0,
    'showcrondebugging'          => 0,

    // 5. SSRF (Server-Side Request Forgery) Protection
    'curlsecurityblockedhosts' => implode("\n", [
        '127.0.0.0/8',
        '169.254.169.254',
        '10.0.0.0/8',
        '172.16.0.0/12',
        '192.168.0.0/16',
        '0.0.0.0',
        'localhost',
        '::1',
    ]),
    'curlsecurityallowedport' => "80\n443",

    // 6. Content & Upload Hardening
    'enabletrusttext'  => 0,          // Never allow unfiltered JS in user content
    'maxbytes'         => 10485760,   // Cap uploads at 10MB
];

foreach ($settings as $key => $val) {
    set_config($key, $val);
    echo "[HARDENED] {$key} configured.\n";
}

purge_all_caches();
echo "=== Security Hardening Complete & Caches Purged ===\n";
