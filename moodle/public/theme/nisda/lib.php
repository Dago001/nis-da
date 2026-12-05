<?php
// This file is part of Moodle - http://moodle.org/
//
// NIS Digital Academy (NIS-DA) Official Theme Library.

defined('MOODLE_INTERNAL') || die();

/**
 * Returns the main SCSS content for theme_nisda.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_nisda_get_main_scss_content($theme) {
    global $CFG;

    $scss = '';

    // Pre-SCSS variables overriding Boost defaults with official NIS-DA identity.
    $scss .= file_get_contents($CFG->dirroot . '/theme/nisda/scss/pre.scss');

    // Load Boost's default preset SCSS.
    $scss .= file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss');

    // Post-SCSS custom NIS-DA styles (navbar, landing page, login, cards, footer).
    $scss .= file_get_contents($CFG->dirroot . '/theme/nisda/scss/post.scss');

    return $scss;
}
