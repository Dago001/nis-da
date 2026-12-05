<?php
// NIS Digital Academy (NIS-DA) Moodle Provisioning & Seeding CLI Script.

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->dirroot . '/cohort/lib.php');
require_once($CFG->dirroot . '/lib/enrollib.php');

echo "=== Provisioning NIS Digital Academy (NIS-DA) on Moodle ===\n";

// 1. Activate NIS-DA Theme & Brand Settings
set_config('theme', 'nisda');
set_config('registerauth', 'email');
set_config('frontpage', '6'); // List of courses
set_config('frontpageloggedin', '6'); // List of courses
set_config('defaulthomepage', HOMEPAGE_SITE);
set_config('enablecompletion', 1);
echo "[OK] Activated theme_nisda and enabled email self-registration & completion tracking.\n";

// 2. Create Custom User Profile Category & Fields (Numeric Service Number, NIS Rank, Command)
$cat = $DB->get_record('user_info_category', ['name' => 'NIS Personnel Identity']);
if (!$cat) {
    $cat = new stdClass();
    $cat->name = 'NIS Personnel Identity';
    $cat->sortorder = 1;
    $cat->id = $DB->insert_record('user_info_category', $cat);
}

$ranks = [
    'Comptroller General of Immigration (CGI)',
    'Deputy Comptroller General of Immigration (DCG)',
    'Assistant Comptroller General of Immigration (ACG)',
    'Comptroller of Immigration (CIS)',
    'Deputy Comptroller of Immigration (DCI)',
    'Assistant Comptroller of Immigration (ACI)',
    'Chief Superintendent of Immigration (CSI)',
    'Superintendent of Immigration (SI)',
    'Deputy Superintendent of Immigration (DSI)',
    'Assistant Superintendent of Immigration I (ASI-I)',
    'Assistant Superintendent of Immigration II (ASI-II)',
    'Inspector of Immigration (II)',
    'Assistant Inspector of Immigration (AII)',
    'Chief Immigration Assistant (CIA)',
    'Senior Immigration Assistant (SIA)',
    'Immigration Assistant I (IA-I)',
    'Immigration Assistant II (IA-II)',
    'Immigration Assistant III (IA-III)',
];

if (!$DB->record_exists('user_info_field', ['shortname' => 'service_number'])) {
    $field = new stdClass();
    $field->shortname = 'service_number';
    $field->name = 'Service Number (Numbers Only)';
    $field->datatype = 'text';
    $field->description = 'Official NIS numeric Service Number (digits only, leading zeroes preserved, e.g. 001234).';
    $field->descriptionformat = FORMAT_HTML;
    $field->categoryid = $cat->id;
    $field->sortorder = 1;
    $field->required = 1;
    $field->locked = 0;
    $field->visible = 2;
    $field->forceunique = 1;
    $field->signup = 1;
    $field->defaultdata = '';
    $field->defaultdataformat = 0;
    $field->param1 = 30;
    $field->param2 = 32;
    $field->param3 = 0;
    $DB->insert_record('user_info_field', $field);
}

if (!$DB->record_exists('user_info_field', ['shortname' => 'nis_rank'])) {
    $field = new stdClass();
    $field->shortname = 'nis_rank';
    $field->name = 'NIS Official Rank';
    $field->datatype = 'menu';
    $field->description = 'Select your current Nigeria Immigration Service rank.';
    $field->descriptionformat = FORMAT_HTML;
    $field->categoryid = $cat->id;
    $field->sortorder = 2;
    $field->required = 1;
    $field->locked = 0;
    $field->visible = 2;
    $field->forceunique = 0;
    $field->signup = 1;
    $field->defaultdata = 'Assistant Superintendent of Immigration I (ASI-I)';
    $field->defaultdataformat = 0;
    $field->param1 = implode("\n", $ranks);
    $DB->insert_record('user_info_field', $field);
}

if (!$DB->record_exists('user_info_field', ['shortname' => 'nis_command'])) {
    $field = new stdClass();
    $field->shortname = 'nis_command';
    $field->name = 'Command / Formation / Directorate';
    $field->datatype = 'text';
    $field->description = 'Assigned Service HQ Directorate, Zone, State Command, or Border Formation.';
    $field->descriptionformat = FORMAT_HTML;
    $field->categoryid = $cat->id;
    $field->sortorder = 3;
    $field->required = 0;
    $field->locked = 0;
    $field->visible = 2;
    $field->forceunique = 0;
    $field->signup = 1;
    $field->defaultdata = 'Service Headquarters, Abuja';
    $field->defaultdataformat = 0;
    $field->param1 = 40;
    $field->param2 = 120;
    $field->param3 = 0;
    $DB->insert_record('user_info_field', $field);
}
echo "[OK] Configured NIS Personnel Identity profile fields (Service Number, Rank, Command).\n";

// 3. Create Rank Cohorts at System Context
$sysctx = context_system::instance();
foreach ($ranks as $idx => $rankname) {
    $idnumber = 'NIS-RANK-' . ($idx + 1);
    if (!$DB->record_exists('cohort', ['idnumber' => $idnumber])) {
        $cohort = new stdClass();
        $cohort->contextid = $sysctx->id;
        $cohort->name = $rankname;
        $cohort->idnumber = $idnumber;
        $cohort->description = 'Official NIS Rank Cohort for mandatory training assignment: ' . $rankname;
        $cohort->descriptionformat = FORMAT_HTML;
        $cohort->visible = 1;
        cohort_add_cohort($cohort);
    }
}
echo "[OK] Created official NIS Rank cohorts.\n";

// 4. Create Course Categories
$categorydefs = [
    'BORDER' => ['name' => 'Border Management & Operations', 'desc' => 'Statutory powers, e-Passport verification, and port-of-entry enforcement.'],
    'CYBER'  => ['name' => 'Cybersecurity & Data Governance', 'desc' => 'AI, Blockchain modernization, SEVS, and institutional data security.'],
    'CTIP'   => ['name' => 'Counter-Trafficking & Investigation', 'desc' => 'Anti-human trafficking, smuggling enforcement, and intelligence protocols.'],
    'ETHICS' => ['name' => 'Ethics & Professional Conduct', 'desc' => 'Institutional integrity, discipline, and public service standards.'],
];

$catmap = [];
foreach ($categorydefs as $code => $cdef) {
    $existing = $DB->get_record('course_categories', ['idnumber' => $code]);
    if (!$existing) {
        $newcat = core_course_category::create([
            'name' => $cdef['name'],
            'idnumber' => $code,
            'description' => $cdef['desc'],
            'descriptionformat' => FORMAT_HTML,
            'parent' => 0,
        ]);
        $catmap[$code] = $newcat->id;
    } else {
        $catmap[$code] = $existing->id;
    }
}
echo "[OK] Provisioned 4 NIS-DA course categories.\n";

// 5. Create Sample Lecturer & Student Accounts
$ensureuser = function(array $data, string $serviceno, string $rank, string $command) use ($DB) {
    $user = $DB->get_record('user', ['username' => $data['username'], 'deleted' => 0]);
    if (!$user) {
        $newuser = (object) array_merge([
            'auth' => 'manual',
            'confirmed' => 1,
            'mnethostid' => 1,
            'country' => 'NG',
            'city' => 'Abuja',
        ], $data);
        $newuser->id = user_create_user($newuser, true, false);
        $user = $DB->get_record('user', ['id' => $newuser->id]);
    }
    global $CFG;
    require_once($CFG->dirroot . '/user/profile/lib.php');
    profile_save_custom_fields($user->id, [
        'service_number' => $serviceno,
        'nis_rank' => $rank,
        'nis_command' => $command,
    ]);
    return $user;
};

// Update Superadmin custom profile fields
$admin = $DB->get_record('user', ['username' => 'superadmin']);
if ($admin) {
    require_once($CFG->dirroot . '/user/profile/lib.php');
    profile_save_custom_fields($admin->id, [
        'service_number' => '000001',
        'nis_rank' => 'Comptroller General of Immigration (CGI)',
        'nis_command' => 'Service Headquarters, Abuja',
    ]);
}

$lecturer = $ensureuser([
    'username' => 'asi2.dagogo',
    'password' => 'NIS-DA@Lecturer2026!',
    'firstname' => 'GW',
    'lastname' => 'Dagogo',
    'email' => 'asi2.dagogo@nis-da.gov.ng',
], '002468', 'Assistant Superintendent of Immigration II (ASI-II)', 'ICT & Cybersecurity Directorate');

$officer = $ensureuser([
    'username' => 'officer12345',
    'password' => 'NIS-DA@Officer2026!',
    'firstname' => 'Ibrahim',
    'lastname' => 'Musa',
    'email' => 'officer12345@nis-da.gov.ng',
], '12345', 'Assistant Superintendent of Immigration I (ASI-I)', 'MMIA Border Command, Lagos');

echo "[OK] Provisioned Superadmin (000001), Lecturer ASI-2 GW Dagogo (002468), and Officer Ibrahim Musa (12345).\n";

// 6. Create 5 NIS-DA Courses & Enrol Lecturer + Officer
$coursedefs = [
    [
        'shortname' => 'NIS-CRS-005',
        'fullname' => 'AI + Blockchain Integration: Strategic Modernization for NIS',
        'category' => $catmap['CYBER'],
        'summary' => '<p><strong>Presenter:</strong> ASI-2 GW DAGOGO (Software &amp; Data Section, ICT/Cybersecurity Directorate)</p><p>Strategic modernization workshop combining Artificial Intelligence (facial recognition, automated threat assessment) with Blockchain (immutable entry/exit logs, tamper-proof passport issuance) and the Smart Entry Verification System (SEVS). <em>&ldquo;An AI detects a fraudulent passport; Blockchain locks that evidence permanently.&rdquo;</em></p>',
    ],
    [
        'shortname' => 'NIS-CRS-001',
        'fullname' => 'Institutional Border Control & Passports Procedure',
        'category' => $catmap['BORDER'],
        'summary' => '<p>Comprehensive operational manual on Immigration Act statutory powers, travel document security inspection, e-Passport verification, and border patrol procedures.</p>',
    ],
    [
        'shortname' => 'NIS-CRS-002',
        'fullname' => 'Institutional Cybersecurity & Data Privacy Awareness',
        'category' => $catmap['CYBER'],
        'summary' => '<p>Mandatory officer training on safeguarding biometric records, preventing phishing and credential compromise, and adhering to NIS ICT security directives.</p>',
    ],
    [
        'shortname' => 'NIS-CRS-003',
        'fullname' => 'Anti-Human Trafficking & Smuggling Enforcement',
        'category' => $catmap['CTIP'],
        'summary' => '<p>Operational protocols for victim identification, border interception, inter-agency intelligence sharing, and counter-trafficking enforcement.</p>',
    ],
    [
        'shortname' => 'NIS-CRS-004',
        'fullname' => 'Immigration Officers Ethics & Code of Conduct',
        'category' => $catmap['ETHICS'],
        'summary' => '<p>Core institutional values, anti-corruption standards, professional conduct at ports of entry, and public service excellence.</p>',
    ],
];

$teacherrole = $DB->get_record('role', ['shortname' => 'editingteacher']);
$studentrole = $DB->get_record('role', ['shortname' => 'student']);
$manualenrol = enrol_get_plugin('manual');

foreach ($coursedefs as $cdef) {
    $course = $DB->get_record('course', ['shortname' => $cdef['shortname']]);
    if (!$course) {
        $newcourse = new stdClass();
        $newcourse->category = $cdef['category'];
        $newcourse->shortname = $cdef['shortname'];
        $newcourse->fullname = $cdef['fullname'];
        $newcourse->idnumber = $cdef['shortname'];
        $newcourse->summary = $cdef['summary'];
        $newcourse->summaryformat = FORMAT_HTML;
        $newcourse->format = 'topics';
        $newcourse->numsections = 3;
        $newcourse->enablecompletion = 1;
        $newcourse->visible = 1;
        $course = create_course($newcourse);
    }

    // Enrol lecturer as Editing Teacher and officer as Student
    $instances = enrol_get_instances($course->id, true);
    foreach ($instances as $instance) {
        if ($instance->enrol === 'manual') {
            $manualenrol->enrol_user($instance, $lecturer->id, $teacherrole->id);
            $manualenrol->enrol_user($instance, $officer->id, $studentrole->id);
            break;
        }
    }
}
echo "[OK] Created 5 NIS-DA courses and enrolled Lecturer & Officer accounts.\n";

// 7. Purge Caches so theme_nisda compiles immediately
purge_all_caches();
echo "[OK] Purged all Moodle caches. NIS-DA Moodle provisioning complete!\n";
