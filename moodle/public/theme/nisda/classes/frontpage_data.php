<?php
// This file is part of Moodle - http://moodle.org/
//
// NIS Digital Academy (NIS-DA) Frontpage Data Provider.
// Retrieves only public/authorized Moodle data using Moodle APIs.

namespace theme_nisda;

defined('MOODLE_INTERNAL') || die();

/**
 * Provides dynamic Moodle data for the NIS Digital Academy landing page.
 */
class frontpage_data {

    /**
     * Return all frontpage data from a fast 5-minute local cache (eliminates 12+ SQL queries per page load).
     *
     * @return array
     */
    public static function get_cached_bundle(): array {
        global $CFG;
        $cachefile = $CFG->localcachedir . '/nisda_frontpage_bundle.json';
        if (file_exists($cachefile) && (time() - filemtime($cachefile)) < 300) {
            $decoded = json_decode((string) file_get_contents($cachefile), true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        $bundle = [
            'programmes' => self::get_training_programmes(),
            'liveclasses' => self::get_live_classes(),
            'resources' => self::get_learning_resources(),
            'stats' => self::get_training_statistics(),
            'announcements' => self::get_announcements(),
        ];
        @file_put_contents($cachefile, json_encode($bundle), LOCK_EX);
        return $bundle;
    }

    /**
     * Get visible course categories and their visible courses.
     *
     * @return array
     */
    public static function get_training_programmes(): array {
        global $DB;

        $categories = $DB->get_records('course_categories', ['visible' => 1], 'sortorder ASC');
        $programmes = [];

        foreach ($categories as $cat) {
            $courses = $DB->get_records_select(
                'course',
                'category = :catid AND id > 1 AND visible = 1',
                ['catid' => $cat->id],
                'sortorder ASC',
                'id, fullname, shortname, summary, summaryformat'
            );

            $courselist = [];
            foreach ($courses as $course) {
                $summary = html_entity_decode(trim(strip_tags(format_text($course->summary, $course->summaryformat))), ENT_QUOTES, 'UTF-8');
                if (\core_text::strlen($summary) > 145) {
                    $summary = \core_text::substr($summary, 0, 142) . '...';
                }
                $courselist[] = [
                    'id' => (int) $course->id,
                    'shortname' => format_string($course->shortname, true, ['escape' => false]),
                    'fullname' => format_string($course->fullname, true, ['escape' => false]),
                    'summary' => $summary,
                    'url' => (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
                ];
            }

            if (!empty($courselist)) {
                $catdesc = html_entity_decode(trim(strip_tags(format_text($cat->description ?? '', $cat->descriptionformat ?? FORMAT_HTML))), ENT_QUOTES, 'UTF-8');
                $programmes[] = [
                    'id' => (int) $cat->id,
                    'name' => format_string($cat->name, true, ['escape' => false]),
                    'description' => $catdesc,
                    'coursecount' => count($courselist),
                    'categoryurl' => (new \moodle_url('/course/index.php', ['categoryid' => $cat->id]))->out(false),
                    'courses' => $courselist,
                ];
            }
        }

        return $programmes;
    }

    /**
     * Get upcoming live virtual classes from BigBlueButton or public/site calendar events.
     *
     * @return array
     */
    public static function get_live_classes(): array {
        global $DB;

        $sessions = [];
        $now = time();

        // 1. Check BigBlueButton scheduled sessions in visible courses.
        if ($DB->get_manager()->table_exists('bigbluebuttonbn')) {
            $sql = "SELECT b.id, b.name, b.openingtime, b.closingtime, c.id AS courseid, c.fullname AS coursename,
                           cm.id AS cmid
                      FROM {bigbluebuttonbn} b
                      JOIN {course} c ON c.id = b.course AND c.visible = 1
                      JOIN {modules} m ON m.name = 'bigbluebuttonbn'
                      JOIN {course_modules} cm ON cm.instance = b.id AND cm.module = m.id AND cm.visible = 1
                     WHERE (b.openingtime >= :now OR (b.openingtime > 0 AND b.closingtime >= :now2))
                  ORDER BY b.openingtime ASC";
            $records = $DB->get_records_sql($sql, ['now' => $now, 'now2' => $now], 0, 6);
            foreach ($records as $rec) {
                $duration = ($rec->closingtime > $rec->openingtime)
                    ? round(($rec->closingtime - $rec->openingtime) / 60) . ' mins'
                    : 'Scheduled session';
                $sessions[] = [
                    'title' => format_string($rec->name),
                    'course' => format_string($rec->coursename),
                    'instructor' => self::get_course_primary_instructor((int) $rec->courseid),
                    'date' => userdate($rec->openingtime, '%d %B %Y'),
                    'time' => userdate($rec->openingtime, '%H:%M'),
                    'duration' => $duration,
                    'status' => ($rec->openingtime <= $now) ? 'In Progress' : 'Upcoming',
                    'url' => (new \moodle_url('/mod/bigbluebuttonbn/view.php', ['id' => $rec->cmid]))->out(false),
                ];
            }
        }

        // 2. Also include upcoming site-level or visible course live-session calendar events if BBB has none.
        if (empty($sessions)) {
            $sql = "SELECT e.id, e.name, e.timestart, e.timeduration, e.courseid, c.fullname AS coursename
                      FROM {event} e
                 LEFT JOIN {course} c ON c.id = e.courseid
                     WHERE e.visible = 1
                       AND e.timestart >= :now
                       AND (e.eventtype = 'site' OR (e.eventtype = 'course' AND c.visible = 1))
                  ORDER BY e.timestart ASC";
            $events = $DB->get_records_sql($sql, ['now' => $now], 0, 6);
            foreach ($events as $ev) {
                $duration = ($ev->timeduration > 0)
                    ? round($ev->timeduration / 60) . ' mins'
                    : 'Scheduled event';
                $sessions[] = [
                    'title' => format_string($ev->name),
                    'course' => !empty($ev->coursename) ? format_string($ev->coursename) : 'Academy Event',
                    'instructor' => !empty($ev->courseid) ? self::get_course_primary_instructor((int) $ev->courseid) : 'NIS Digital Academy',
                    'date' => userdate($ev->timestart, '%d %B %Y'),
                    'time' => userdate($ev->timestart, '%H:%M'),
                    'duration' => $duration,
                    'status' => 'Scheduled',
                    'url' => (new \moodle_url('/calendar/view.php', ['view' => 'upcoming']))->out(false),
                ];
            }
        }

        return $sessions;
    }

    /**
     * Get primary instructor display name for a course (without exposing private fields).
     *
     * @param int $courseid
     * @return string
     */
    private static function get_course_primary_instructor(int $courseid): string {
        global $DB;
        if ($courseid <= 1) {
            return 'NIS Digital Academy';
        }
        $context = \context_course::instance($courseid, IGNORE_MISSING);
        if (!$context) {
            return 'Academy Faculty';
        }
        $role = $DB->get_record('role', ['shortname' => 'editingteacher'], 'id');
        if (!$role) {
            return 'Academy Faculty';
        }
        $users = get_role_users($role->id, $context, false, 'u.id, u.firstname, u.lastname, u.firstnamephonetic, u.lastnamephonetic, u.middlename, u.alternatename');
        if (!empty($users)) {
            $first = reset($users);
            return fullname($first);
        }
        return 'Academy Faculty';
    }

    /**
     * Get summary of available learning resources across visible Moodle courses.
     *
     * @return array
     */
    public static function get_learning_resources(): array {
        global $DB;

        $types = [
            'page' => ['label' => 'Digital Briefings & Guides', 'desc' => 'Structured institutional manuals, standard operating procedures and lesson guides.'],
            'resource' => ['label' => 'Downloadable Course Documents', 'desc' => 'Official policy documents, PDF handbooks and reference materials.'],
            'url' => ['label' => 'Recorded Video & External Briefings', 'desc' => 'Curated recorded lectures, operational demonstrations and multimedia lessons.'],
            'quiz' => ['label' => 'Assessments & Examinations', 'desc' => 'Timed officer evaluations, knowledge checks and formal certification exams.'],
        ];

        $resources = [];
        foreach ($types as $modname => $meta) {
            $mod = $DB->get_record('modules', ['name' => $modname, 'visible' => 1], 'id');
            $count = 0;
            if ($mod) {
                $sql = "SELECT COUNT(cm.id)
                          FROM {course_modules} cm
                          JOIN {course} c ON c.id = cm.course AND c.id > 1 AND c.visible = 1
                         WHERE cm.module = :modid AND cm.visible = 1 AND cm.deletioninprogress = 0";
                $count = (int) $DB->count_records_sql($sql, ['modid' => $mod->id]);
            }
            $resources[] = [
                'type' => $modname,
                'label' => $meta['label'],
                'description' => $meta['desc'],
                'count' => $count,
                'hascount' => $count > 0,
                'url' => (new \moodle_url('/course/index.php'))->out(false),
            ];
        }

        return $resources;
    }

    /**
     * Get verified live Moodle statistics (never fabricated; omits zero metrics).
     *
     * @return array
     */
    public static function get_training_statistics(): array {
        global $DB;

        $stats = [];

        $courses = (int) $DB->count_records_select('course', 'id > 1 AND visible = 1');
        if ($courses > 0) {
            $stats[] = [
                'value' => number_format($courses),
                'label' => 'Available Courses',
                'note' => 'Published institutional programmes',
            ];
        }

        $categories = (int) $DB->count_records('course_categories', ['visible' => 1]);
        if ($categories > 0) {
            $stats[] = [
                'value' => number_format($categories),
                'label' => 'Training Directorates',
                'note' => 'Active programme categories',
            ];
        }

        $learners = (int) $DB->count_records_select(
            'user',
            'deleted = 0 AND suspended = 0 AND confirmed = 1 AND username <> :guest',
            ['guest' => 'guest']
        );
        if ($learners > 0) {
            $stats[] = [
                'value' => number_format($learners),
                'label' => 'Registered Accounts',
                'note' => 'Verified Academy personnel',
            ];
        }

        $completions = (int) $DB->count_records_select('course_completions', 'timecompleted IS NOT NULL');
        if ($completions > 0) {
            $stats[] = [
                'value' => number_format($completions),
                'label' => 'Completed Courses',
                'note' => 'Verified course completions',
            ];
        }

        $badges = $DB->get_manager()->table_exists('badge_issued')
            ? (int) $DB->count_records('badge_issued')
            : 0;
        if ($badges > 0) {
            $stats[] = [
                'value' => number_format($badges),
                'label' => 'Credentials Issued',
                'note' => 'Awarded digital credentials',
            ];
        }

        return $stats;
    }

    /**
     * Get public site announcements from Moodle's Site News forum.
     *
     * @return array
     */
    public static function get_announcements(): array {
        global $DB;

        $newsforum = $DB->get_record('forum', ['course' => SITEID, 'type' => 'news']);
        if (!$newsforum) {
            return [];
        }

        $sql = "SELECT d.id, d.name, d.timemodified, p.message, p.messageformat
                  FROM {forum_discussions} d
                  JOIN {forum_posts} p ON p.id = d.firstpost
                 WHERE d.forum = :forumid
              ORDER BY d.pinned DESC, d.timemodified DESC";
        $records = $DB->get_records_sql($sql, ['forumid' => $newsforum->id], 0, 4);

        $items = [];
        foreach ($records as $rec) {
            $excerpt = trim(strip_tags(format_text($rec->message, $rec->messageformat)));
            if (\core_text::strlen($excerpt) > 180) {
                $excerpt = \core_text::substr($excerpt, 0, 177) . '...';
            }
            $items[] = [
                'title' => format_string($rec->name),
                'date' => userdate($rec->timemodified, '%d %B %Y'),
                'excerpt' => $excerpt,
                'url' => (new \moodle_url('/mod/forum/discuss.php', ['d' => $rec->id]))->out(false),
            ];
        }

        return $items;
    }
}
