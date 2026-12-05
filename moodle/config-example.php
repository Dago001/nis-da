<?php  // Moodle configuration template for NIS Digital Academy (NIS-DA)
// Copy this file to moodle/config.php and supply your PostgreSQL credentials.

unset($CFG);
global $CFG;
$CFG = new stdClass();

$CFG->dbtype    = 'pgsql';
$CFG->dblibrary = 'native';
$CFG->dbhost    = 'localhost';
$CFG->dbname    = 'nisda_moodle';
$CFG->dbuser    = 'postgres';
$CFG->dbpass    = 'CHANGE_ME_STRONG_PASSWORD';
$CFG->prefix    = 'mdl_';
$CFG->dboptions = array (
  'dbpersist' => 0,
  'dbport' => 5432,
  'dbsocket' => '',
);

$CFG->wwwroot   = 'http://127.0.0.1:8080';
$CFG->dataroot  = 'C:\\nis-lms\\moodledata';
$CFG->admin     = 'admin';

$CFG->directorypermissions = 02777;

// NIS-DA Security Hardening: Enforce CSRF login tokens, SameSite cookies, and OWASP HTTP Headers.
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
}

require_once(__DIR__ . '/lib/setup.php');
