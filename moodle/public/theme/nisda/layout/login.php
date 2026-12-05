<?php
// This file is part of Moodle - http://moodle.org/
//
// NIS Digital Academy (NIS-DA) Login / Sign-Up Layout.

defined('MOODLE_INTERNAL') || die();

$bodyattributes = $OUTPUT->body_attributes();

$templatecontext = [
    'sitename' => format_string($SITE->shortname, true, ['context' => context_course::instance(SITEID), "escape" => false]),
    'output' => $OUTPUT,
    'bodyattributes' => $bodyattributes,
    'logourl' => $OUTPUT->image_url('logo', 'theme_nisda')->out(false),
    'homeurl' => (new moodle_url('/'))->out(false),
];

echo $OUTPUT->render_from_template('theme_nisda/login', $templatecontext);
