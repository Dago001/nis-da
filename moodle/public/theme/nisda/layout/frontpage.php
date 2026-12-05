<?php
// This file is part of Moodle - http://moodle.org/
//
// NIS Digital Academy (NIS-DA) Modern Institutional Landing Page Layout.

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/behat/lib.php');
require_once($CFG->dirroot . '/course/lib.php');

$isloggedin = isloggedin() && !isguestuser();
$isadmin = $isloggedin && is_siteadmin();

// Actual supplied NIS photographs for the full-width hero slideshow.
$heroslides = [
    [
        'index' => 0,
        'number' => '01',
        'url' => $OUTPUT->image_url('hero-hq-day', 'theme_nisda')->out(false),
        'alt' => 'Nigeria Immigration Service Technology Building Headquarters',
        'caption' => 'NIS Technology Headquarters, Abuja',
        'active' => true,
    ],
    [
        'index' => 1,
        'number' => '02',
        'url' => $OUTPUT->image_url('reception', 'theme_nisda')->out(false),
        'alt' => 'Nigeria Immigration Service officers at the Service Headquarters reception desk',
        'caption' => 'Service Headquarters Command & Reception',
        'active' => false,
    ],
    [
        'index' => 2,
        'number' => '03',
        'url' => $OUTPUT->image_url('auditorium', 'theme_nisda')->out(false),
        'alt' => 'Nigeria Immigration Service executive training auditorium',
        'caption' => 'Executive Training Auditorium',
        'active' => false,
    ],
    [
        'index' => 3,
        'number' => '04',
        'url' => $OUTPUT->image_url('atrium', 'theme_nisda')->out(false),
        'alt' => 'Modern glass atrium inside the Nigeria Immigration Service training complex',
        'caption' => 'NIS Training Complex Atrium',
        'active' => false,
    ],
    [
        'index' => 4,
        'number' => '05',
        'url' => $OUTPUT->image_url('hero-hq-twilight', 'theme_nisda')->out(false),
        'alt' => 'Nigeria Immigration Service Headquarters illuminated at twilight',
        'caption' => 'Nigeria Immigration Service Headquarters',
        'active' => false,
    ],
];

// Retrieve live Moodle data via theme_nisda\frontpage_data (never fabricated).
$programmes = \theme_nisda\frontpage_data::get_training_programmes();
$liveclasses = \theme_nisda\frontpage_data::get_live_classes();
$resources = \theme_nisda\frontpage_data::get_learning_resources();
$stats = \theme_nisda\frontpage_data::get_training_statistics();
$announcements = \theme_nisda\frontpage_data::get_announcements();

// Flatten visible Moodle courses for the 3-column Course Catalog cards with real NIS cover photos.
$coverpool = [
    $OUTPUT->image_url('hero-hq-day', 'theme_nisda')->out(false),
    $OUTPUT->image_url('auditorium', 'theme_nisda')->out(false),
    $OUTPUT->image_url('reception', 'theme_nisda')->out(false),
    $OUTPUT->image_url('atrium', 'theme_nisda')->out(false),
    $OUTPUT->image_url('hero-hq-twilight', 'theme_nisda')->out(false),
];
$coursecards = [];
$coveridx = 0;
foreach ($programmes as $prog) {
    foreach ($prog['courses'] as $c) {
        $coursecards[] = [
            'id' => $c['id'],
            'shortname' => $c['shortname'],
            'fullname' => $c['fullname'],
            'summary' => $c['summary'] ?: 'Authorised Nigeria Immigration Service Digital Academy training programme.',
            'category' => $prog['name'],
            'url' => $c['url'],
            'coverurl' => $coverpool[$coveridx % count($coverpool)],
        ];
        $coveridx++;
    }
}

$latestannouncement = !empty($announcements) ? $announcements[0] : null;

$bodyattributes = $OUTPUT->body_attributes(['nisda-landing-page']);

$templatecontext = [
    'sitename' => format_string($SITE->fullname, true, ['context' => context_course::instance(SITEID)]),
    'output' => $OUTPUT,
    'bodyattributes' => $bodyattributes,
    'isloggedin' => $isloggedin,
    'isadmin' => $isadmin,
    'userfullname' => $isloggedin ? fullname($USER) : '',
    'homeurl' => (new moodle_url('/'))->out(false),
    'loginurl' => (new moodle_url('/login/index.php'))->out(false),
    'logouturl' => $isloggedin ? (new moodle_url('/login/logout.php', ['sesskey' => sesskey()]))->out(false) : '',
    'enterurl' => $isloggedin ? (new moodle_url('/my/'))->out(false) : (new moodle_url('/login/index.php'))->out(false),
    'dashboardurl' => (new moodle_url('/my/'))->out(false),
    'mycoursesurl' => (new moodle_url('/my/courses.php'))->out(false),
    'coursesurl' => (new moodle_url('/course/index.php'))->out(false),
    'calendarurl' => (new moodle_url('/calendar/view.php'))->out(false),
    'adminurl' => (new moodle_url('/admin/search.php'))->out(false),
    'privacyurl' => (new moodle_url('/admin/tool/dataprivacy/summary.php'))->out(false),
    'logourl' => $OUTPUT->image_url('logo', 'theme_nisda')->out(false),
    'heroslides' => $heroslides,
    'totalslides' => str_pad((string) count($heroslides), 2, '0', STR_PAD_LEFT),
    'coursecards' => $coursecards,
    'hascourses' => !empty($coursecards),
    'liveclasses' => $liveclasses,
    'hasliveclasses' => !empty($liveclasses),
    'resources' => $resources,
    'stats' => $stats,
    'hasstats' => !empty($stats),
    'announcements' => $announcements,
    'hasannouncements' => !empty($announcements),
    'latestannouncement' => $latestannouncement,
    'currentyear' => date('Y'),
];

echo $OUTPUT->render_from_template('theme_nisda/frontpage', $templatecontext);
