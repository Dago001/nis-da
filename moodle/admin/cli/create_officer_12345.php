<?php
define('CLI_SCRIPT', true);
require(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->dirroot . '/lib/enrollib.php');
require_once($CFG->dirroot . '/user/profile/lib.php');

$u = $DB->get_record('user', ['username' => '12345', 'deleted' => 0]);
if (!$u) {
    $new = (object)[
        'auth' => 'manual',
        'confirmed' => 1,
        'mnethostid' => 1,
        'username' => '12345',
        'password' => 'NIS-DA@Officer2026!',
        'firstname' => 'Ibrahim',
        'lastname' => 'Musa',
        'email' => '12345@nis-da.gov.ng',
        'city' => 'Abuja',
        'country' => 'NG',
    ];
    $uid = user_create_user($new, true, false);
    $u = $DB->get_record('user', ['id' => $uid]);
}
profile_save_custom_fields($u->id, [
    'nis_rank' => 'Assistant Superintendent of Immigration I (ASI-I)',
    'nis_command' => 'MMIA Border Command, Lagos',
]);
$role = $DB->get_record('role', ['shortname' => 'student']);
$enrol = enrol_get_plugin('manual');
$courses = $DB->get_records_select('course', 'id > 1 AND visible = 1');
foreach ($courses as $c) {
    foreach (enrol_get_instances($c->id, true) as $inst) {
        if ($inst->enrol === 'manual') {
            $enrol->enrol_user($inst, $u->id, $role->id);
            break;
        }
    }
}
echo "OFFICER_12345_READY\n";
