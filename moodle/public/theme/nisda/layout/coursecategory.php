<?php
// This file is part of Moodle - http://moodle.org/
//
// NIS Digital Academy (NIS-DA) Executive Course Catalog Layout.

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/behat/lib.php');
require_once($CFG->dirroot . '/course/lib.php');

$isloggedin = isloggedin() && !isguestuser();
$canmanage = $isloggedin && (is_siteadmin() || has_capability('moodle/course:create', context_system::instance()));

$selectedcatid = optional_param('categoryid', 0, PARAM_INT);
$searchquery = trim(optional_param('search', '', PARAM_TEXT));

// Retrieve live cached Moodle programmes (zero extra DB load).
$bundle = \theme_nisda\frontpage_data::get_cached_bundle();
$programmes = $bundle['programmes'] ?? [];

$coverpool = [
    $OUTPUT->image_url('hero-hq-day', 'theme_nisda')->out(false),
    $OUTPUT->image_url('auditorium', 'theme_nisda')->out(false),
    $OUTPUT->image_url('reception', 'theme_nisda')->out(false),
    $OUTPUT->image_url('atrium', 'theme_nisda')->out(false),
    $OUTPUT->image_url('hero-hq-twilight', 'theme_nisda')->out(false),
];

$categories = [];
$coursecards = [];
$coveridx = 0;
$activecatname = 'Course Catalog';
$defaultsubtitle = 'Accredited Nigeria Immigration Service training programmes, operational certifications, and rank-based digital courses.';
$activecatsubtitle = $defaultsubtitle;
$totalcourses = 0;

foreach ($programmes as $prog) {
    $catid = (int) $prog['id'];
    $isactive = ($selectedcatid === $catid);
    $catdesc = !empty($prog['description']) ? $prog['description'] : $defaultsubtitle;
    if ($isactive) {
        $activecatname = $prog['name'];
        $activecatsubtitle = $catdesc;
    }
    $count = count($prog['courses']);
    $totalcourses += $count;

    $categories[] = [
        'id' => $catid,
        'name' => $prog['name'],
        'description' => $catdesc,
        'count' => $count,
        'active' => $isactive,
        'url' => $prog['categoryurl'],
    ];

    foreach ($prog['courses'] as $c) {
        $coursecards[] = [
            'id' => (int) $c['id'],
            'catid' => $catid,
            'shortname' => $c['shortname'],
            'fullname' => $c['fullname'],
            'summary' => $c['summary'] ?: 'Authorised Nigeria Immigration Service Digital Academy training programme.',
            'category' => $prog['name'],
            'url' => $c['url'],
            'coverurl' => $coverpool[$coveridx % count($coverpool)],
            'hidden' => ($selectedcatid > 0 && $selectedcatid !== $catid),
        ];
        $coveridx++;
    }
}

// Primary navigation for the standard NIS-DA Boost navbar & mobile drawer.
$primary = new \core\navigation\output\primary($PAGE);
$renderer = $PAGE->get_renderer('core');
$primarymenu = $primary->export_for_template($renderer);
$overflow = '';
if ($PAGE->has_secondary_navigation()) {
    $overflowdata = $PAGE->secondarynav->get_overflow_menu_data();
    if (!is_null($overflowdata)) {
        $overflow = $overflowdata->export_for_template($OUTPUT);
    }
}

// Always invoke main_content() so Moodle's core renderer contract is satisfied.
$moodlemaincontent = $OUTPUT->main_content();

$bodyattributes = $OUTPUT->body_attributes(['nisda-catalog-page']);

$templatecontext = [
    'sitename' => format_string($SITE->fullname, true, ['context' => context_course::instance(SITEID)]),
    'output' => $OUTPUT,
    'bodyattributes' => $bodyattributes,
    'primarymoremenu' => $primarymenu['moremenu'],
    'mobileprimarynav' => $primarymenu['mobileprimarynav'],
    'usermenu' => $primarymenu['user'],
    'langmenu' => $primarymenu['lang'],
    'overflow' => $overflow,
    'isloggedin' => $isloggedin,
    'canmanage' => $canmanage,
    'manageurl' => (new moodle_url('/course/management.php'))->out(false),
    'addcourseurl' => (new moodle_url('/course/edit.php', ['category' => !empty($categories) ? $categories[0]['id'] : 1]))->out(false),
    'homeurl' => (new moodle_url('/'))->out(false),
    'loginurl' => (new moodle_url('/login/index.php'))->out(false),
    'coursesurl' => (new moodle_url('/course/index.php'))->out(false),
    'logourl' => $OUTPUT->image_url('logo', 'theme_nisda')->out(false),
    'heroimgurl' => $OUTPUT->image_url('hero-hq-twilight', 'theme_nisda')->out(false),
    'activecatname' => $activecatname,
    'activecatsubtitle' => $activecatsubtitle,
    'defaultsubtitle' => $defaultsubtitle,
    'selectedcatid' => $selectedcatid,
    'allactive' => ($selectedcatid === 0),
    'searchquery' => $searchquery,
    'categories' => $categories,
    'categorycount' => count($categories),
    'totalcourses' => $totalcourses,
    'coursecards' => $coursecards,
    'hascourses' => !empty($coursecards),
    'currentyear' => date('Y'),
    'moodlemaincontent' => $moodlemaincontent,
];

echo $OUTPUT->render_from_template('theme_nisda/coursecategory', $templatecontext);
