<?php
// NIS Digital Academy (NIS-DA)
// Adds Comprehensive PDF Study Manuals (mod_resource via TCPDF + original AI+Blockchain PDF),
// Section Topic Quizzes on Modules 1, 2, and 3 (70% pass mark),
// Strict Pass-to-Progress Module Restrictions (availability_completion e=2 PASS),
// and Moodle Course Completion Prerequisites across courses.

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/modlib.php');
require_once($CFG->libdir . '/pdflib.php');
require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');
require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
require_once($CFG->dirroot . '/completion/criteria/completion_criteria_course.php');

$admin = $DB->get_record('user', ['username' => 'superadmin'], '*', MUST_EXIST);
\core\session\manager::set_user($admin);

// Enable Moodle Restrict Access & Completion Tracking globally.
set_config('enableavailability', 1);
set_config('enablecompletion', 1);

echo "=== Adding Comprehensive PDF Manuals, Section Topic Quizzes & Strict Pass Gating ===\n";

$modresource = $DB->get_record('modules', ['name' => 'resource'], '*', MUST_EXIST);
$modquiz     = $DB->get_record('modules', ['name' => 'quiz'], '*', MUST_EXIST);
$fs          = get_file_storage();

// Helper: Generate a clean official NIS-DA PDF Manual binary using Moodle's TCPDF.
$generatepdf = function(string $code, string $title, string $summary, array $pagescontent): string {
    $pdf = new pdf('P', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetCreator('NIS Digital Academy (NIS-DA)');
    $pdf->SetAuthor('Nigeria Immigration Service — ICT & Training Directorate');
    $pdf->SetTitle($code . ' — ' . $title);
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(true);
    $pdf->SetMargins(18, 18, 18);
    $pdf->SetAutoPageBreak(true, 20);
    $pdf->AddPage();

    // Cover / Institutional Header Band
    $pdf->SetFillColor(16, 62, 35); // #103E23 NIS Dark Green
    $pdf->Rect(0, 0, 210, 42, 'F');
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->SetXY(18, 10);
    $pdf->Cell(174, 6, 'NIGERIA IMMIGRATION SERVICE — NIS DIGITAL ACADEMY (NIS-DA)', 0, 1, 'L');
    $pdf->SetFont('helvetica', 'B', 17);
    $pdf->SetX(18);
    $pdf->MultiCell(174, 8, $code . ': ' . $title, 0, 'L');

    // Body Content
    $pdf->SetY(50);
    $pdf->SetTextColor(22, 33, 25);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 8, 'Official Institutional Course Manual & Study Guide', 0, 1, 'L');
    $pdf->SetFont('helvetica', '', 10);
    $pdf->writeHTML('<p>' . s(strip_tags($summary)) . '</p><hr/>', true, false, true, false, '');

    foreach ($pagescontent as $pitem) {
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->SetTextColor(32, 112, 39); // #207027 NIS Green
        $pdf->MultiCell(0, 7, $pitem['name'], 0, 'L');
        $pdf->SetTextColor(30, 41, 59);
        $pdf->SetFont('helvetica', '', 10);
        // Strip <video> tags cleanly for PDF output
        $cleanhtml = preg_replace('/<video\b[^>]*>.*?<\/video>/is', '<p><em>[Video Briefing Available Online in Moodle Course Player]</em></p>', $pitem['html']);
        $pdf->writeHTML($cleanhtml . '<br/>', true, false, true, false, '');
    }

    $pdf->SetFont('helvetica', 'I', 9);
    $pdf->SetTextColor(100, 116, 139);
    $pdf->MultiCell(0, 6, 'Official NIS Digital Academy Publication — For Authorised Nigeria Immigration Service Personnel Only. Pass mark for all module quizzes and final assessment is 70%.', 0, 'L');

    return $pdf->Output('', 'S');
};

// Helper: Add a mod_resource PDF file to a course section if not already present.
$ensurepdfresource = function($course, int $sectionnum, string $name, string $filename, string $pdfbytes, string $intro) use ($DB, $modresource, $fs, $admin) {
    $existing = $DB->get_record('resource', ['course' => $course->id, 'name' => $name]);
    if ($existing) {
        return get_coursemodule_from_instance('resource', $existing->id, $course->id, false, MUST_EXIST);
    }

    // Create draft file first
    $userctx = context_user::instance($admin->id);
    $draftitemid = file_get_unused_draft_itemid();
    $filerecord = [
        'contextid' => $userctx->id,
        'component' => 'user',
        'filearea'  => 'draft',
        'itemid'    => $draftitemid,
        'filepath'  => '/',
        'filename'  => $filename,
    ];
    $fs->create_file_from_string($filerecord, $pdfbytes);

    $m = new stdClass();
    $m->modulename = 'resource';
    $m->module = $modresource->id;
    $m->course = $course->id;
    $m->section = $sectionnum;
    $m->visible = 1;
    $m->visibleoncoursepage = 1;
    $m->name = $name;
    $m->intro = '<p>' . s($intro) . '</p>';
    $m->introformat = FORMAT_HTML;
    $m->display = 0; // Automatic (opens/downloads PDF cleanly)
    $m->files = $draftitemid;
    $m->printintro = 1;
    $m->showsize = 1;
    $m->showtype = 1;
    $m->completion = COMPLETION_TRACKING_AUTOMATIC;
    $m->completionview = 1;

    $created = add_moduleinfo($m, $course);
    return get_coursemodule_from_id('resource', $created->coursemodule, $course->id, false, MUST_EXIST);
};

// Helper: Create a Section Topic Quiz requiring >= 70% pass grade for completion.
$ensuresectionquiz = function($course, int $sectionnum, string $title, string $topiclabel, array $questions) use ($DB, $modquiz, $admin) {
    $existing = $DB->get_record('quiz', ['course' => $course->id, 'name' => $title]);
    if ($existing) {
        $cm = get_coursemodule_from_instance('quiz', $existing->id, $course->id, false, MUST_EXIST);
        return [$existing, $cm];
    }

    $m = new stdClass();
    $m->modulename = 'quiz';
    $m->module = $modquiz->id;
    $m->course = $course->id;
    $m->section = $sectionnum;
    $m->visible = 1;
    $m->visibleoncoursepage = 1;
    $m->name = $title;
    $m->intro = '<div style="background:#FEFCE8;border:1px solid #FDE047;border-radius:8px;padding:0.85rem 1.1rem;">'
        . '<strong>Mandatory Section Gate (' . s($topiclabel) . '):</strong> You must score at least <strong>70%</strong> on this topic quiz to unlock the next module. Unlimited retakes allowed.'
        . '</div>';
    $m->introformat = FORMAT_HTML;
    $m->timeopen = 0;
    $m->timeclose = 0;
    $m->timelimit = 600; // 10 minutes
    $m->overduehandling = 'autosubmit';
    $m->graceperiod = 0;
    $m->attempts = 0; // Unlimited attempts so officer can retake until passing
    $m->grademethod = QUIZ_GRADEHIGHEST;
    $m->questionsperpage = 0;
    $m->navmethod = 'free';
    $m->shuffleanswers = 1;
    $m->preferredbehaviour = 'deferredfeedback';
    $m->canredoquestions = 0;
    $m->attemptonlast = 0;
    $m->grade = 100;
    $m->sumgrades = 0;
    $m->decimalpoints = 2;
    $m->questiondecimalpoints = -1;
    $m->quizpassword = '';
    $m->subnet = '';
    $m->browsersecurity = '-';
    $m->delay1 = 0;
    $m->delay2 = 0;
    $m->showuserpicture = 0;
    $m->showblocks = 0;
    // Completion requires PASSING grade (>= 70%)
    $m->completion = COMPLETION_TRACKING_AUTOMATIC;
    $m->completionview = 0;
    $m->completionusegrade = 1;
    $m->completionpassgrade = 1;
    $allreview = 0x11110;
    $m->reviewattempt = $allreview;
    $m->reviewcorrectness = $allreview;
    $m->reviewmaxmarks = $allreview;
    $m->reviewmarks = $allreview;
    $m->reviewspecificfeedback = $allreview;
    $m->reviewgeneralfeedback = $allreview;
    $m->reviewrightanswer = $allreview;
    $m->reviewoverallfeedback = $allreview;

    $created = add_moduleinfo($m, $course);
    $quiz = $DB->get_record('quiz', ['id' => $created->instance], '*', MUST_EXIST);
    $quiz->cmid = $created->coursemodule;
    $cm = get_coursemodule_from_id('quiz', $quiz->cmid, $course->id, false, MUST_EXIST);

    $quizcontext = context_module::instance($quiz->cmid);
    $qcat = question_get_default_category($quizcontext->id, true);

    foreach ($questions as $idx => $qdef) {
        $qtype = question_bank::get_qtype('truefalse');
        $question = new stdClass();
        $question->qtype = 'truefalse';
        $question->category = $qcat->id;
        $question->contextid = $quizcontext->id;
        $question->createdby = $admin->id;
        $question->modifiedby = $admin->id;

        $form = new stdClass();
        $form->category = $qcat->id . ',' . $quizcontext->id;
        $form->name = $topiclabel . ' Q' . ($idx + 1);
        $form->questiontext = ['text' => '<p>' . s($qdef['q']) . '</p>', 'format' => FORMAT_HTML];
        $form->generalfeedback = ['text' => '<p>' . s($qdef['fb']) . '</p>', 'format' => FORMAT_HTML];
        $form->defaultmark = 1.0;
        $form->penalty = 0.0;
        $form->correctanswer = (int)$qdef['ans'];
        $form->feedbacktrue = ['text' => '<p>' . s($qdef['fb']) . '</p>', 'format' => FORMAT_HTML];
        $form->feedbackfalse = ['text' => '<p>' . s($qdef['fb']) . '</p>', 'format' => FORMAT_HTML];

        $savedq = $qtype->save_question($question, $form);
        quiz_add_quiz_question($savedq->id, $quiz, 1, 1.0);
    }

    $gradecalc = \mod_quiz\quiz_settings::create($quiz->id)->get_grade_calculator();
    $gradecalc->recompute_quiz_sumgrades();
    quiz_grade_item_update($quiz);

    // Enforce 70% pass mark in Gradebook & completionpassgrade on cm
    $DB->execute(
        "UPDATE {grade_items} SET grademax = 100.0, gradepass = 70.0 WHERE itemtype = 'mod' AND itemmodule = 'quiz' AND iteminstance = :qid",
        ['qid' => $quiz->id]
    );
    $DB->set_field('course_modules', 'completionpassgrade', 1, ['id' => $cm->id]);
    $DB->set_field('course_modules', 'completiongradeitemnumber', 0, ['id' => $cm->id]);

    return [$quiz, $cm];
};

// Map courses by shortname
$allcourses = $DB->get_records_select('course', 'id > 1 AND visible = 1', null, 'shortname ASC');
$coursemap = [];
foreach ($allcourses as $c) {
    $coursemap[$c->shortname] = $c;
}

// Original user-uploaded PDF slide deck for NIS-CRS-005
$uploadedslidepdf = 'C:/Users/wgdag/.gemini/antigravity/brain/ad5a02e8-465b-4ca6-be33-846928a31f96/.user_uploaded/media_1787383637586.pdf';

foreach ($allcourses as $course) {
    $code = $course->shortname;

    // 1. Collect all existing page study notes in this course to compile into the Comprehensive PDF Manual
    $pages = $DB->get_records('page', ['course' => $course->id], 'id ASC');
    $pagesforpdf = [];
    foreach ($pages as $pg) {
        $pagesforpdf[] = ['name' => $pg->name, 'html' => $pg->content];
    }

    // Generate & attach Comprehensive PDF Course Manual in Section 1
    $pdfbytes = $generatepdf($code, $course->fullname, $course->summary, $pagesforpdf);
    $ensurepdfresource(
        $course,
        1,
        'Comprehensive Study Manual (PDF) — ' . $code,
        strtolower($code) . '-comprehensive-manual.pdf',
        $pdfbytes,
        'Downloadable official NIS Digital Academy comprehensive PDF study manual covering all modules, legal frameworks, SOPs, and case studies for ' . $code . '.'
    );

    // For NIS-CRS-005, ALSO attach the user's original uploaded presentation PDF slide deck!
    if ($code === 'NIS-CRS-005' && file_exists($uploadedslidepdf)) {
        $ensurepdfresource(
            $course,
            1,
            'Official Presentation Slide Deck (PDF) — AI + Blockchain Integration by ASI-2 GW Dagogo',
            'NIS-AI-Blockchain-Presentation-ASI2-Dagogo.pdf',
            file_get_contents($uploadedslidepdf),
            'Original official presentation slide deck by ASI-2 GW Dagogo (Software & Data Section, ICT/Cybersecurity Directorate).'
        );
    }

    // 2. Add Section Topic Quizzes on Modules 1, 2, and 3 (each requiring >= 70% to pass & unlock next module)
    [$q1, $cm1] = $ensuresectionquiz($course, 1, 'Module 1 Topic Quiz: Statutory Foundations Check', 'Module 1', [
        ['q' => "True or False: Officers completing {$code} ({$course->fullname}) must adhere strictly to official Nigeria Immigration Service statutory authority and documented procedures.", 'ans' => 1, 'fb' => 'True. All NIS operations are grounded in statutory authority and formal SOPs.'],
        ['q' => "True or False: Informal workarounds that bypass official verification records are permitted when handling high passenger volume in {$code}.", 'ans' => 0, 'fb' => 'False. Skipping official verification or documentation violates NIS institutional standards.'],
    ]);

    [$q2, $cm2] = $ensuresectionquiz($course, 2, 'Module 2 Topic Quiz: Operational Procedures & Briefing Check', 'Module 2', [
        ['q' => "True or False: Reviewing the operational video briefing and following documented Standard Operating Procedures (SOPs) is mandatory for {$code} compliance.", 'ans' => 1, 'fb' => 'True. Consistent adherence to SOPs ensures operational readiness and accountability.'],
        ['q' => "True or False: Officers should handle anomalies alone without logging incidents or escalating to Duty Supervisors.", 'ans' => 0, 'fb' => 'False. Timely escalation and formal incident logging are essential NIS safeguards.'],
    ]);

    [$q3, $cm3] = $ensuresectionquiz($course, 3, 'Module 3 Topic Quiz: Applied Case Study Verification', 'Module 3', [
        ['q' => "True or False: Applied case study decision frameworks in {$code} require balancing national security enforcement with professional courtesy and due process.", 'ans' => 1, 'fb' => 'True. NIS officers uphold both security enforcement and lawful, courteous due process.'],
        ['q' => "True or False: Once a case study scenario is reviewed, officers no longer need to pass the Module 4 Formal Certification Assessment.", 'ans' => 0, 'fb' => 'False. Passing the Module 4 Formal Certification Assessment (>= 70%) is mandatory for course completion.'],
    ]);

    // 3. Ensure Module 4 Final Assessment ALSO requires >= 70% passing grade for completion
    $finalquiz = $DB->get_record_select('quiz', 'course = :cid AND name LIKE :pat', ['cid' => $course->id, 'pat' => 'Module Assessment:%']);
    $cm4 = null;
    if ($finalquiz) {
        $cm4 = get_coursemodule_from_instance('quiz', $finalquiz->id, $course->id, false, MUST_EXIST);
        $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $cm4->id]);
        $DB->set_field('course_modules', 'completionview', 0, ['id' => $cm4->id]);
        $DB->set_field('course_modules', 'completiongradeitemnumber', 0, ['id' => $cm4->id]);
        $DB->set_field('course_modules', 'completionpassgrade', 1, ['id' => $cm4->id]);
    }

    // 4. Enforce STRICT Sequential Module Gating using Moodle's native availability_completion (e = 2 => COMPLETION_COMPLETE_PASS)
    $sec2 = $DB->get_record('course_sections', ['course' => $course->id, 'section' => 2]);
    if ($sec2) {
        $avail2 = json_encode(['op' => '&', 'c' => [['type' => 'completion', 'cm' => (int)$cm1->id, 'e' => 2]], 'showc' => [true]]);
        $DB->set_field('course_sections', 'availability', $avail2, ['id' => $sec2->id]);
    }

    $sec3 = $DB->get_record('course_sections', ['course' => $course->id, 'section' => 3]);
    if ($sec3) {
        $avail3 = json_encode(['op' => '&', 'c' => [['type' => 'completion', 'cm' => (int)$cm2->id, 'e' => 2]], 'showc' => [true]]);
        $DB->set_field('course_sections', 'availability', $avail3, ['id' => $sec3->id]);
    }

    $sec4 = $DB->get_record('course_sections', ['course' => $course->id, 'section' => 4]);
    if ($sec4) {
        $avail4 = json_encode(['op' => '&', 'c' => [['type' => 'completion', 'cm' => (int)$cm3->id, 'e' => 2]], 'showc' => [true]]);
        $DB->set_field('course_sections', 'availability', $avail4, ['id' => $sec4->id]);
    }

    // 5. Configure Native Moodle Course Completion Criteria: MUST pass ALL 4 quizzes (Modules 1, 2, 3, and Final Exam)
    $DB->delete_records('course_completion_criteria', ['course' => $course->id]);
    $DB->delete_records('course_completion_aggr_methd', ['course' => $course->id]);

    $aggr = new stdClass();
    $aggr->course = $course->id;
    $aggr->criteriatype = null;
    $aggr->method = COMPLETION_AGGREGATION_ALL;
    $DB->insert_record('course_completion_aggr_methd', $aggr);

    $requiredcms = [$cm1, $cm2, $cm3];
    if ($cm4) {
        $requiredcms[] = $cm4;
    }
    foreach ($requiredcms as $rcm) {
        $crit = new stdClass();
        $crit->course = $course->id;
        $crit->criteriatype = COMPLETION_CRITERIA_TYPE_ACTIVITY;
        $crit->module = 'quiz';
        $crit->moduleinstance = $rcm->id;
        $DB->insert_record('course_completion_criteria', $crit);
    }

    rebuild_course_cache($course->id, true);
    echo "[OK] {$code} — PDF Manual attached, 3 Section Topic Quizzes added, Modules 2/3/4 strictly gated by >=70% quiz pass\n";
}

// 6. Configure Sequential Course-to-Course Completion Prerequisites
// Track A (Core Operations): NIS-CRS-001 -> 002 -> 003 -> 004
// Track B (Modernization & Specialist): NIS-CRS-005 -> 006 -> 007 -> 008 -> 009 -> 010
$prereqchains = [
    'NIS-CRS-002' => 'NIS-CRS-001',
    'NIS-CRS-003' => 'NIS-CRS-002',
    'NIS-CRS-004' => 'NIS-CRS-003',
    'NIS-CRS-006' => 'NIS-CRS-005',
    'NIS-CRS-007' => 'NIS-CRS-006',
    'NIS-CRS-008' => 'NIS-CRS-007',
    'NIS-CRS-009' => 'NIS-CRS-008',
    'NIS-CRS-010' => 'NIS-CRS-009',
];

foreach ($prereqchains as $targetcode => $reqcode) {
    if (!isset($coursemap[$targetcode]) || !isset($coursemap[$reqcode])) {
        continue;
    }
    $target = $coursemap[$targetcode];
    $req = $coursemap[$reqcode];

    $crit = new stdClass();
    $crit->course = $target->id;
    $crit->criteriatype = COMPLETION_CRITERIA_TYPE_COURSE;
    $crit->courseinstance = $req->id;
    $DB->insert_record('course_completion_criteria', $crit);

    // Also add clear Prerequisite Notice in Section 0 summary of target course
    $sec0 = $DB->get_record('course_sections', ['course' => $target->id, 'section' => 0]);
    if ($sec0 && strpos($sec0->summary, 'Prerequisite Course Required') === false) {
        $banner = '<div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:8px;padding:0.9rem 1.25rem;margin-bottom:0.85rem;">'
            . '<strong>Prerequisite Course Required:</strong> Officers must complete and pass all quizzes (&ge; 70%) in '
            . '<a href="' . (new moodle_url('/course/view.php', ['id' => $req->id]))->out(false) . '" style="color:#991B1B;font-weight:700;">'
            . s($req->shortname . ': ' . $req->fullname) . '</a> to satisfy progression requirements for this course.'
            . '</div>';
        $sec0->summary = $banner . $sec0->summary;
        $DB->update_record('course_sections', $sec0);
    }
    rebuild_course_cache($target->id, true);
}

purge_other_caches();
echo "=== DONE: All 10 Courses Upgraded with PDFs, Section Topic Quizzes & Strict Pass-to-Progress Gating ===\n";
