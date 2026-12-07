<?php  // NIS Digital Academy (NIS-DA) — Cloud Config for Render + Neon PostgreSQL

unset($CFG);
global $CFG;
$CFG = new stdClass();

// Parse Neon DATABASE_URL (e.g. postgresql://user:pass@ep-xxx.neon.tech/neondb?sslmode=require)
$databaseurl = getenv('DATABASE_URL');
if ($databaseurl) {
    $parts = parse_url($databaseurl);
    $dbhost = $parts['host'] ?? 'localhost';
    $dbport = $parts['port'] ?? 5432;
    $dbname = isset($parts['path']) ? ltrim($parts['path'], '/') : 'neondb';
    $dbuser = isset($parts['user']) ? urldecode($parts['user']) : 'postgres';
    $dbpass = isset($parts['pass']) ? urldecode($parts['pass']) : '';
} else {
    $dbhost = getenv('DB_HOST') ?: 'localhost';
    $dbport = (int) (getenv('DB_PORT') ?: 5432);
    $dbname = getenv('DB_NAME') ?: 'nisda_moodle';
    $dbuser = getenv('DB_USER') ?: 'postgres';
    $dbpass = getenv('DB_PASS') ?: '';
}

// Moodle uses session-level PostgreSQL features (prepared statements, temp tables, advisory locks).
// Neon's "-pooler" endpoint uses PgBouncer transaction pooling, which causes "Error reading from database".
// Automatically rewrite Neon "-pooler" hosts to the direct Neon endpoint.
if (strpos($dbhost, '-pooler.') !== false && stripos($dbhost, '.neon.tech') !== false) {
    $dbhost = str_replace('-pooler.', '.', $dbhost);
}

// Require TLS when connecting to Neon Serverless PostgreSQL
if (getenv('PGSSLMODE') === false && $dbhost !== 'localhost' && $dbhost !== '127.0.0.1') {
    putenv('PGSSLMODE=require');
}

$CFG->dbtype    = 'pgsql';
$CFG->dblibrary = 'native';
$CFG->dbhost    = $dbhost;
$CFG->dbname    = $dbname;
$CFG->dbuser    = $dbuser;
$CFG->dbpass    = $dbpass;
$CFG->prefix    = getenv('DB_PREFIX') ?: 'mdl_';
$CFG->dboptions = array(
    'dbpersist' => 0,
    'dbport'    => $dbport,
    'dbsocket'  => '',
);

// Automatically use Render's HTTPS URL or explicit MOODLE_WWWROOT
$wwwroot = getenv('MOODLE_WWWROOT') ?: (getenv('RENDER_EXTERNAL_URL') ?: 'http://127.0.0.1:8080');
$CFG->wwwroot   = rtrim($wwwroot, '/');
$CFG->dataroot  = getenv('MOODLE_DATAROOT') ?: '/var/www/moodledata';
$CFG->admin     = 'admin';
$CFG->directorypermissions = 02777;

// Render terminates HTTPS at its reverse proxy
$ishttps = stripos($CFG->wwwroot, 'https://') === 0;
if ($ishttps) {
    $CFG->sslproxy = true;
    $CFG->cookiesecure = true;
}

// NIS-DA Security Hardening
$CFG->disablelogintoken = false;
$CFG->cookiesamesite = 'Lax';
$CFG->preventexecpath = true;

if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header_remove('X-Powered-By');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
    header('X-XSS-Protection: 0');
    header("Content-Security-Policy: frame-ancestors 'self'; object-src 'none'; base-uri 'self'; form-action 'self'");
    if ($ishttps) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

require_once(__DIR__ . '/lib/setup.php');
