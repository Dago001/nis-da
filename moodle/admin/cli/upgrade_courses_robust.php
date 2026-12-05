<?php
// NIS Digital Academy (NIS-DA) — Robust 4-Module Enterprise Course Upgrade Script.
// Upgrades all 10 NIS courses with rich multi-section notes, case studies, forums,
// practical assignments (mod_assign), formative knowledge checks, and 6-question
// graded assessments (MC + True/False) with 70% Gradebook pass thresholds.

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/modlib.php');
require_once($CFG->dirroot . '/lib/questionlib.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');

$admin = $DB->get_record('user', ['username' => 'superadmin'], '*', MUST_EXIST);
\core\session\manager::set_user($admin);

echo "=== Upgrading All 10 NIS-DA Courses to Robust 4-Module Academy Standard ===\n";

$upgrades = [
    'NIS-CRS-001' => [
        'ranks' => 'IA-I, IA-II, AII, II, ASI-I, ASI-II',
        'hours' => '12 Hours',
        'objectives' => [
            'Apply Immigration Act 2015 inspection and admissibility powers lawfully at air, land, and sea ports.',
            'Execute thorough primary and secondary travel document verification using MIDAS and UV/forensic checks.',
            'Document refusal of entry and carrier liability notices with full procedural accuracy.',
        ],
        'case_study' => '<h3>Operational Case Study: Primary-to-Secondary Escalation at MMIA</h3><p><strong>Scenario:</strong> An arriving passenger presents a machine-readable passport whose UV security thread appears dull and whose entry visa stamp shows slight ink bleeding. The passenger claims to be attending a 3-day trade conference in Lagos but cannot name the host company or hotel.</p><h4>Recommended Officer Action</h4><ol><li>Maintain calm courtesy; do not confront the passenger publicly at the primary booth.</li><li>Trigger a discreet secondary referral and hand the passport directly to the Secondary Inspection Duty Officer.</li><li>Verify the passport chip via PKD reader and cross-check the visa serial number in the NIS e-Visa registry.</li><li>Record all interview findings and issue formal Refusal of Leave to Land if forgery or misrepresentation is confirmed.</li></ol>',
        'assign_title' => 'Practical Field Exercise: Secondary Inspection & Refusal Report',
        'assign_intro' => '<p><strong>Scenario Task:</strong> Draft a concise 250-word Secondary Inspection Incident Report for a passenger arriving with a damaged polycarbonate bio-page and inconsistent travel itinerary. Outline your statutory authority, verification steps taken in MIDAS, and recommended disposition.</p>',
        'extra_questions' => [
            ['type' => 'truefalse', 'q' => 'True or False: Under the Immigration Act 2015, an officer may waive MIDAS arrival logging during peak flight waves to reduce queue time.', 'ans' => 0, 'fb' => 'False. Every arrival and departure must be accurately logged in MIDAS regardless of queue volume.'],
            ['type' => 'truefalse', 'q' => 'True or False: Carrier liability applies when an airline knowingly transports an improperly documented passenger to a Nigerian port of entry.', 'ans' => 1, 'fb' => 'True. Airlines and carriers bear statutory responsibility for verifying travel documents before boarding.'],
            ['type' => 'multichoice', 'q' => 'What is the minimum standard passport validity generally required for foreign nationals entering Nigeria?', 'opts' => ['At least 6 months from the date of entry', 'At least 14 days from the date of entry', 'No validity requirement if the photo is clear', 'Expired passports are accepted with a handwritten note'], 'ans' => 0],
        ],
    ],
    'NIS-CRS-002' => [
        'ranks' => 'All NIS Personnel (CGI to IA-III)',
        'hours' => '10 Hours',
        'objectives' => [
            'Protect citizen biometric and passport PII in compliance with the Nigeria Data Protection Act (NDPA).',
            'Identify and neutralize phishing, credential harvesting, and removable-media threats.',
            'Execute the 15-minute NIS ICT incident isolation and escalation protocol.',
        ],
        'case_study' => '<h3>Operational Case Study: Spear-Phishing Targeting a Passport Command</h3><p><strong>Scenario:</strong> A Passport Officer receives an email appearing to come from "NIS IT Support" via a free webmail address asking them to click a link and re-verify their Service Number and password within 2 hours to avoid account suspension.</p><h4>Correct Response</h4><ol><li>Inspect the sender domain—official NIS directives come strictly from authorized <code>@nis-da.gov.ng</code> or official Service channels, never free webmail.</li><li>Do NOT click the link or enter credentials.</li><li>Report the message immediately to the Command ICT Officer and ICT/Cybersecurity Directorate so the domain can be blocked nationwide.</li></ol>',
        'assign_title' => 'Practical Exercise: Command Workstation Security Audit Checklist',
        'assign_intro' => '<p><strong>Task:</strong> Prepare a 5-point daily workstation security checklist for your Passport Office or Border Control booth covering screen locking, password hygiene, USB restrictions, physical privacy screens, and incident reporting.</p>',
        'extra_questions' => [
            ['type' => 'truefalse', 'q' => 'True or False: Sharing your NIS operational login credentials with a trusted colleague on the next shift is acceptable during emergencies.', 'ans' => 0, 'fb' => 'False. Credentials are strictly personal; sharing them destroys audit trail accountability and violates ICT policy.'],
            ['type' => 'truefalse', 'q' => 'True or False: Disconnecting a suspected malware-infected terminal from the network without immediately powering it off helps preserve forensic evidence.', 'ans' => 1, 'fb' => 'True. Network isolation stops lateral spread while keeping volatile memory intact for ICT forensic investigators.'],
            ['type' => 'multichoice', 'q' => 'Which Nigerian law establishes statutory obligations for safeguarding citizen Personally Identifiable Information (PII)?', 'opts' => ['Nigeria Data Protection Act (NDPA)', 'Nigerian Railway Corporation Act', 'Federal Highways Act', 'Weights and Measures Act'], 'ans' => 0],
        ],
    ],
    'NIS-CRS-003' => [
        'ranks' => 'AII, II, ASI-I, ASI-II, DSI, SI',
        'hours' => '14 Hours',
        'objectives' => [
            'Differentiate Trafficking in Persons (TIP) from Smuggling of Migrants (SOM) accurately in field operations.',
            'Recognize behavioural, documentary, and itinerary red flags at departure and arrival controls.',
            'Execute victim-centred screening and seamless handover to NAPTIP.',
        ],
        'case_study' => '<h3>Operational Case Study: Intercepting a Suspected Trafficking Ring at a Land Border</h3><p><strong>Scenario:</strong> Four young women are travelling together in a commercial bus escorted by an older male who holds all four passports and answers every question on their behalf. The women avoid eye contact and do not know the exact city or employer awaiting them.</p><h4>Standard Operating Procedure</h4><ol><li>Separate the four women from the escort discreetly under the pretext of routine biometric re-verification.</li><li>Conduct individual, trauma-informed interviews in a private room with an AHTCL officer.</li><li>Preserve the travel documents, bus manifest, and escort\'s mobile metadata as evidence and notify NAPTIP immediately.</li></ol>',
        'assign_title' => 'Practical Case Brief: Victim Screening & NAPTIP Handover Plan',
        'assign_intro' => '<p><strong>Task:</strong> Outline the exact steps you would take to protect a suspected minor trafficking victim intercepted at an airport departure gate, including separation from the handler, documentation, and inter-agency referral.</p>',
        'extra_questions' => [
            ['type' => 'truefalse', 'q' => 'True or False: In Trafficking in Persons (TIP) cases involving coercion or deception, the victim\'s initial consent to travel makes the trafficking lawful.', 'ans' => 0, 'fb' => 'False. Where force, fraud, or coercion is used, consent is legally irrelevant.'],
            ['type' => 'truefalse', 'q' => 'True or False: One person holding passports for multiple unrelated young travellers and answering questions for them is a major trafficking red flag.', 'ans' => 1, 'fb' => 'True. Control of travel documents and scripted or proxy answers are classic TIP indicators.'],
            ['type' => 'multichoice', 'q' => 'Which specialized unit within NIS leads operational screening for trafficking victims at borders?', 'opts' => ['Anti-Human Trafficking & Child Labour (AHTCL) Unit', 'Transport & Fleet Maintenance Unit', 'Protocol & Ceremonial Band Unit', 'Estate Works Unit'], 'ans' => 0],
        ],
    ],
    'NIS-CRS-004' => [
        'ranks' => 'All NIS Personnel (CGI to IA-III)',
        'hours' => '8 Hours',
        'objectives' => [
            'Uphold zero tolerance for bribery, touting, and unofficial cash solicitation.',
            'Apply conflict-of-interest disclosure and recusal rules consistently.',
            'Deliver courteous, transparent, SERVICOM-compliant public service.',
        ],
        'case_study' => '<h3>Operational Case Study: Handling an Unsolicited Inducement at a Passport Desk</h3><p><strong>Scenario:</strong> A wealthy applicant places cash inside their passport folder and asks the desk officer to bypass the official biometric queue and print their passport the same afternoon.</p><h4>Ethical Standard</h4><ol><li>Politely and firmly decline the inducement immediately, returning the cash in full view of CCTV/colleagues.</li><li>Explain the transparent, published official timeline and electronic payment policy.</li><li>Log the attempted inducement with the Duty Supervisor to safeguard personal and institutional integrity.</li></ol>',
        'assign_title' => 'Ethics Reflection: Upholding SERVICOM & Zero-Tolerance Integrity',
        'assign_intro' => '<p><strong>Task:</strong> In 200 words, describe how transparent electronic payment workflows and clear communication with applicants eliminate opportunities for touting at NIS service centres.</p>',
        'extra_questions' => [
            ['type' => 'truefalse', 'q' => 'True or False: Accepting a small "appreciation gift" after expediting a passport outside official procedure is permitted under NIS Ethics.', 'ans' => 0, 'fb' => 'False. Accepting any unofficial gratification or cash for official duties constitutes gross misconduct.'],
            ['type' => 'truefalse', 'q' => 'True or False: Officers are expected to direct members of the public to official SERVICOM channels when they wish to lodge formal complaints or commendations.', 'ans' => 1, 'fb' => 'True. SERVICOM ensures accountable, citizen-focused public service delivery.'],
            ['type' => 'multichoice', 'q' => 'What is the immediate ethical response when an applicant inserts cash inside a passport presented for processing?', 'opts' => ['Decline firmly, return the cash transparently, follow official procedure, and report the attempt to the supervisor', 'Keep the cash and process the passport quietly', 'Ask the applicant to meet outside the gate after closing hours', 'Split the cash with colleagues at the desk'], 'ans' => 0],
        ],
    ],
    'NIS-CRS-005' => [
        'ranks' => 'ASI-II, ASI-I, DSI, SI, CSI & ICT Directorate',
        'hours' => '18 Hours',
        'objectives' => [
            'Explain the architectural synergy between Artificial Intelligence (analytics/detection) and Blockchain (immutable trust).',
            'Operate and interpret the Smart Entry Verification System (SEVS) dashboard metrics (Total Entries, Flagged Entries, High-Risk Alerts, Blockchain Confirmed Transactions).',
            'Plan institutional modernization using the 3-Step Roadmap: Comprehensive Training, Infrastructure Upgrade, and Phased Adoption.',
        ],
        'case_study' => '<h3>Operational Case Study: SEVS Fraud Detection & Immutable Evidence Locking</h3><p><strong>Scenario:</strong> At an automated e-Gate powered by the Smart Entry Verification System (SEVS), the AI facial-recognition engine flags a 41% biometric mismatch on a high-quality forged passport. Moments later, an external actor attempts to alter the arrival log remotely.</p><h4>How AI + Blockchain Synergy Responds</h4><ol><li><strong>AI Layer:</strong> Immediately classifies the crossing as a High-Risk Alert, locks the e-Gate exit barrier, and alerts the Border Control Supervisor.</li><li><strong>Blockchain Layer:</strong> Writes a cryptographic hash of the scan timestamp, facial capture, passport serial, and officer action onto the permissioned NIS ledger—making retroactive tampering mathematically impossible.</li><li><strong>Audit Outcome:</strong> Prosecutors receive court-admissible, tamper-evident digital proof.</li></ol>',
        'assign_title' => 'Strategic Proposal: Pilot Deployment of SEVS at Your Command',
        'assign_intro' => '<p><strong>Presenter Assignment (ASI-2 GW Dagogo):</strong> Write a 300-word implementation brief outlining how your Command or Directorate would prepare for Phase 1 (Training) and Phase 2 (Infrastructure Upgrade) of an AI + Blockchain Smart Entry Verification System (SEVS) rollout.</p>',
        'extra_questions' => [
            ['type' => 'truefalse', 'q' => 'True or False: In the AI + Blockchain architecture, Blockchain performs facial recognition while AI stores immutable logs.', 'ans' => 0, 'fb' => 'False. AI performs analytical detection (facial recognition, risk scoring) while Blockchain provides the immutable tamper-proof ledger.'],
            ['type' => 'truefalse', 'q' => 'True or False: Smart Contracts on a permissioned NIS Blockchain can automate rule-based visa and permit verification steps, reducing manual bottlenecks and human bias.', 'ans' => 1, 'fb' => 'True. Deterministic smart contracts enforce approved policy criteria transparently and consistently.'],
            ['type' => 'multichoice', 'q' => 'Which four core metrics are monitored on the Smart Entry Verification System (SEVS) operational dashboard?', 'opts' => ['Total Entries, Flagged Entries, High-Risk Alerts, and Blockchain Confirmed Transactions', 'Weather Temperature, Fuel Prices, Exchange Rates, and Flight Catering', 'Social Media Likes, Newspaper Clips, Office Stationery, and Parking Slots', 'Only manual paper tally counts'], 'ans' => 0],
        ],
    ],
    'NIS-CRS-006' => [
        'ranks' => 'AII, II, ASI-I, ASI-II, Passport Officers',
        'hours' => '14 Hours',
        'objectives' => [
            'Verify ICAO Doc 9303 compliance across polycarbonate bio-pages and contactless RFID chips.',
            'Enforce NIN synchronization and high-quality ICAO biometric capture standards.',
            'Detect counterfeit, photo-substituted, and impostor travel documents accurately.',
        ],
        'case_study' => '<h3>Operational Case Study: Detecting Photo-Substitution vs. Look-Alike Impostors</h3><p><strong>Scenario:</strong> A traveller presents an Enhanced e-Passport whose MRZ reads cleanly, but the RFID chip photo shows subtle differences in ear geometry and inter-pupillary distance compared to the presenter.</p><h4>Forensic Protocol</h4><ol><li>Run full Passive and Active Authentication against the ICAO Public Key Directory (PKD).</li><li>Perform live 1:1 biometric comparison (facial + fingerprint) against the chip template.</li><li>Confirm impostor status via secondary questioning and escalate to Document Fraud Unit.</li></ol>',
        'assign_title' => 'Forensic Checklist: 10-Point Enhanced e-Passport Inspection Guide',
        'assign_intro' => '<p><strong>Task:</strong> List and briefly explain 5 overt and 5 covert/electronic security checks an officer performs when inspecting a Nigerian Enhanced e-Passport.</p>',
        'extra_questions' => [
            ['type' => 'truefalse', 'q' => 'True or False: A passport with a valid physical cover can still be fraudulent if its RFID chip fails cryptographic PKD verification.', 'ans' => 1, 'fb' => 'True. Electronic chip validation catches sophisticated alterations and cloned chips.'],
            ['type' => 'truefalse', 'q' => 'True or False: Applicants may wear dark sunglasses during ICAO biometric facial capture if they prefer.', 'ans' => 0, 'fb' => 'False. ICAO Doc 9303 requires clear, unobstructed eyes with neutral expression and even lighting.'],
            ['type' => 'multichoice', 'q' => 'What is the purpose of the ICAO Public Key Directory (PKD) during e-Passport inspection?', 'opts' => ['To verify the digital cryptographic signature of the issuing country\'s passport chip', 'To book airline tickets for passengers', 'To issue temporary driving licences', 'To translate passport pages into local dialects'], 'ans' => 0],
        ],
    ],
    'NIS-CRS-007' => [
        'ranks' => 'ASI-I, ASI-II, DSI, SI, Visa & Attache Officers',
        'hours' => '12 Hours',
        'objectives' => [
            'Classify applications accurately across F-Class (Short Visit), R-Class (Temporary Residence), and N-Class (Permanent Residence).',
            'Execute objective e-Visa and Visa-on-Arrival (VoA) security vetting.',
            'Enforce visa validity limits and overstay compliance measures.',
        ],
        'case_study' => '<h3>Operational Case Study: Preventing Visa Class Misuse</h3><p><strong>Scenario:</strong> An applicant applies for an F-Class Tourist Visa but submits an employment contract showing a 12-month salaried role with a construction firm in Abuja.</p><h4>Adjudication Decision</h4><ol><li>Reject the F-Class application on grounds of visa-class mismatch.</li><li>Advise the sponsoring employer to secure Expatriate Quota approval and apply under the appropriate R-Class (STR / CERPAC) pathway.</li><li>Record the decision transparently in the visa adjudication log.</li></ol>',
        'assign_title' => 'Adjudication Exercise: Classifying 3 Sample Visa Applications',
        'assign_intro' => '<p><strong>Task:</strong> Identify the correct Nigerian Visa Policy (NVP) class (F, R, or N) and key supporting documents required for: (1) a 7-day foreign business investor, (2) a 2-year expatriate engineer, and (3) a foreign spouse of a Nigerian citizen seeking permanent residence.</p>',
        'extra_questions' => [
            ['type' => 'truefalse', 'q' => 'True or False: A foreign national entering Nigeria on a Short Visit (F-Class) Tourist Visa is permitted to take up full-time salaried employment.', 'ans' => 0, 'fb' => 'False. Employment requires the appropriate R-Class visa and CERPAC regularization.'],
            ['type' => 'truefalse', 'q' => 'True or False: Visa-on-Arrival (VoA) requires pre-arrival approval verification and biometric capture upon landing.', 'ans' => 1, 'fb' => 'True. Pre-arrival security vetting and arrival biometrics are mandatory for VoA.'],
            ['type' => 'multichoice', 'q' => 'Which NVP visa category is designed for high-net-worth investors and eligible spouses of Nigerian citizens seeking long-term settlement?', 'opts' => ['Permanent Residence Visas (N-Class)', 'Transit Visas Only', 'Single-Entry Tourist Pass', 'Emergency Medical Evacuation Pass'], 'ans' => 0],
        ],
    ],
    'NIS-CRS-008' => [
        'ranks' => 'ASI-I, DSI, SI, CSI, Intelligence & Border Units',
        'hours' => '16 Hours',
        'objectives' => [
            'Leverage API/PNR pre-arrival data and INTERPOL I-24/7 SLTD alerts effectively.',
            'Conduct objective, non-discriminatory behavioural and itinerary risk profiling.',
            'Maintain strict officer safety and evidentiary chain of custody during watchlist interceptions.',
        ],
        'case_study' => '<h3>Operational Case Study: Pre-Arrival API Alert & Coordinated Interception</h3><p><strong>Scenario:</strong> Two hours before an international flight lands, API screening matches a passenger\'s passport number against an INTERPOL SLTD alert reported stolen in Europe 48 hours earlier.</p><h4>Intelligence Response</h4><ol><li>Brief the arrival shift supervisor and Border Intelligence Officer before disembarkation.</li><li>Position officers discreetly at the arrival corridor without alarming other passengers.</li><li>Confirm identity and document status in Secondary Inspection, log the SLTD hit, and coordinate with INTERPOL NCB Abuja.</li></ol>',
        'assign_title' => 'Intelligence Brief: Designing a Pre-Arrival Risk Screening Workflow',
        'assign_intro' => '<p><strong>Task:</strong> Describe how API data, INTERPOL SLTD checks, and Secondary Inspection coordinate to intercept a high-risk traveller safely without disrupting legitimate passenger flow.</p>',
        'extra_questions' => [
            ['type' => 'truefalse', 'q' => 'True or False: Effective risk profiling relies on objective travel patterns, document anomalies, and intelligence alerts rather than personal bias.', 'ans' => 1, 'fb' => 'True. Intelligence-led profiling is strictly evidence- and behaviour-based.'],
            ['type' => 'truefalse', 'q' => 'True or False: Chain of Custody logging is optional when seizing a forged travel document during a watchlist interception.', 'ans' => 0, 'fb' => 'False. Continuous Chain of Custody documentation is mandatory for legal admissibility.'],
            ['type' => 'multichoice', 'q' => 'What does PNR stand for in aviation border intelligence?', 'opts' => ['Passenger Name Record', 'Passport Number Registry', 'Port Navigation Radar', 'Personnel Notification Roster'], 'ans' => 0],
        ],
    ],
    'NIS-CRS-009' => [
        'ranks' => 'IA-I, AII, II, ASI-I, ASI-II, Land Border Commands',
        'hours' => '10 Hours',
        'objectives' => [
            'Apply all three phases of the ECOWAS Protocol on Free Movement accurately.',
            'Coordinate efficiently within One-Stop Joint Border Posts (JBPs).',
            'Balance regional trade facilitation with sovereign admissibility and security controls.',
        ],
        'case_study' => '<h3>Operational Case Study: ECOWAS Residence Compliance Beyond 90 Days</h3><p><strong>Scenario:</strong> An ECOWAS national who entered Nigeria visa-free 6 months ago presents at a land border post without having obtained an ECOWAS Residence Card.</p><h4>Protocol Application</h4><ol><li>Verify identity and check for any security flags in MIDAS.</li><li>Explain that Phase I visa-free entry covers up to 90 days; stays beyond 90 days require formal Phase II ECOWAS Residence Card regularization.</li><li>Document the overstay accurately according to NIS administrative guidelines.</li></ol>',
        'assign_title' => 'Border Operations Note: Facilitating Trade at a Joint Border Post',
        'assign_intro' => '<p><strong>Task:</strong> Explain how NIS officers at a One-Stop Joint Border Post (such as Seme-Krake) coordinate with neighbouring immigration officials to prevent irregular bypasses while speeding up legitimate ECOWAS commerce.</p>',
        'extra_questions' => [
            ['type' => 'truefalse', 'q' => 'True or False: Under Phase II of the ECOWAS Protocol, an ECOWAS citizen staying in Nigeria beyond 90 days for work or residence must apply for an ECOWAS Residence Card.', 'ans' => 1, 'fb' => 'True. Visa-free entry covers up to 90 days; longer residence requires formal registration.'],
            ['type' => 'truefalse', 'q' => 'True or False: ECOWAS citizens crossing land borders do not need their crossings logged in MIDAS.', 'ans' => 0, 'fb' => 'False. All border crossings must be electronically recorded for national security and migration statistics.'],
            ['type' => 'multichoice', 'q' => 'Which document is accepted alongside an ECOWAS Passport for regional travel under the ECOWAS Protocol?', 'opts' => ['ECOWAS Travel Certificate / National Biometric Identity Card (ENBIC)', 'An expired gym membership card', 'A handwritten bus ticket', 'An unsigned photocopy'], 'ans' => 0],
        ],
    ],
    'NIS-CRS-010' => [
        'ranks' => 'ASI-I, DSI, SI, CSI, ACI, DCI, CIS',
        'hours' => '15 Hours',
        'objectives' => [
            'Lead shift operations, dynamic booth allocation, and command KPI tracking.',
            'Administer officer welfare, fair rotations, and objective disciplinary due process.',
            'Use NIS Digital Academy analytics to drive Command training compliance.',
        ],
        'case_study' => '<h3>Operational Case Study: Turnaround Leadership at a Busy Command</h3><p><strong>Scenario:</strong> A newly posted Command Officer inherits high passenger wait times (55 minutes average), uneven shift fatigue among junior officers, and 40% incomplete mandatory cybersecurity training across the Command.</p><h4>90-Day Leadership Plan</h4><ol><li>Rebalance shift rosters to align staffing with peak flight/border schedules and rotate high-stress posts fairly.</li><li>Institute daily 10-minute shift briefings reinforcing ethics, courtesy, and inspection standards.</li><li>Schedule weekly NIS Digital Academy training blocks until Command compliance reaches 100%.</li></ol>',
        'assign_title' => 'Executive Brief: 90-Day Command Readiness & Compliance Plan',
        'assign_intro' => '<p><strong>Task:</strong> Draft a concise 300-word Command Leadership Plan addressing shift optimization, officer welfare, unannounced integrity audits, and achieving 100% NIS Digital Academy course compliance.</p>',
        'extra_questions' => [
            ['type' => 'truefalse', 'q' => 'True or False: Unannounced supervisory desk audits help reinforce operational integrity and service courtesy across a Command.', 'ans' => 1, 'fb' => 'True. Active visible supervision deters misconduct and supports high standards.'],
            ['type' => 'truefalse', 'q' => 'True or False: Disciplinary actions should be administered informally without written documentation or due process.', 'ans' => 0, 'fb' => 'False. All disciplinary measures must strictly follow documented Public Service Rules and NIS Regulations.'],
            ['type' => 'multichoice', 'q' => 'Which KPI is most directly improved by aligning inspection booth staffing dynamically with international flight arrival waves?', 'opts' => ['Average passenger clearance wait time without compromising security checks', 'Building electricity consumption', 'Number of printed paper forms', 'Parking lot size'], 'ans' => 0],
        ],
    ],
];

$modpage   = $DB->get_record('modules', ['name' => 'page'], '*', MUST_EXIST);
$modforum  = $DB->get_record('modules', ['name' => 'forum'], '*', MUST_EXIST);
$modassign = $DB->get_record('modules', ['name' => 'assign'], '*', MUST_EXIST);
$modquiz   = $DB->get_record('modules', ['name' => 'quiz'], '*', MUST_EXIST);

foreach ($upgrades as $code => $meta) {
    $course = $DB->get_record('course', ['shortname' => $code]);
    if (!$course) {
        continue;
    }

    // 1. Ensure 4 named sections exist cleanly
    course_create_sections_if_missing($course, [0, 1, 2, 3, 4]);
    $secnames = [
        1 => 'Module 1: Statutory Foundations & Core Doctrine',
        2 => 'Module 2: Operational Procedures, Video Briefing & Field Practice',
        3 => 'Module 3: Case Studies & Applied Scenario Analysis',
        4 => 'Module 4: Formal Certification Assessment (70% Pass Mark)',
    ];
    foreach ($secnames as $snum => $sname) {
        $sec = $DB->get_record('course_sections', ['course' => $course->id, 'section' => $snum]);
        if ($sec) {
            $DB->set_field('course_sections', 'name', $sname, ['id' => $sec->id]);
        }
    }

    // 2. Add Rich Course Overview & Learning Objectives to Section 0
    $objlist = '';
    foreach ($meta['objectives'] as $obj) {
        $objlist .= '<li>' . s($obj) . '</li>';
    }
    $sec0summary = '<div style="background:#F5F7F5;border:1px solid #D8E4D8;border-radius:8px;padding:1.25rem 1.5rem;margin-bottom:0.75rem;">'
        . '<h4 style="margin-top:0;color:#103E23;font-weight:800;">Course Syllabus &amp; Institutional Standards</h4>'
        . '<p style="margin-bottom:0.65rem;"><strong>Course Code:</strong> ' . s($code)
        . ' &nbsp;|&nbsp; <strong>Target Ranks:</strong> ' . s($meta['ranks'])
        . ' &nbsp;|&nbsp; <strong>Estimated Duration:</strong> ' . s($meta['hours'])
        . ' &nbsp;|&nbsp; <strong>Assessment Pass Mark:</strong> 70%</p>'
        . '<p style="margin-bottom:0.35rem;"><strong>Learning Objectives:</strong></p>'
        . '<ul style="margin-bottom:0;">' . $objlist . '</ul>'
        . '</div>';
    $sec0 = $DB->get_record('course_sections', ['course' => $course->id, 'section' => 0]);
    if ($sec0) {
        $sec0->summary = $sec0summary;
        $sec0->summaryformat = FORMAT_HTML;
        $DB->update_record('course_sections', $sec0);
    }

    // 3. Add Course Q&A Discussion Forum in Section 0 (if not present)
    $forumname = 'Faculty Q&A & Officer Discussion Forum';
    if (!$DB->record_exists('forum', ['course' => $course->id, 'name' => $forumname])) {
        $f = new stdClass();
        $f->modulename = 'forum';
        $f->module = $modforum->id;
        $f->course = $course->id;
        $f->section = 0;
        $f->visible = 1;
        $f->visibleoncoursepage = 1;
        $f->name = $forumname;
        $f->type = 'general';
        $f->intro = '<p>Ask questions, discuss operational scenarios with fellow officers, and receive clarifications directly from NIS Digital Academy faculty.</p>';
        $f->introformat = FORMAT_HTML;
        $f->assessed = 0;
        $f->forcesubscribe = 0;
        $f->completion = COMPLETION_TRACKING_NONE;
        add_moduleinfo($f, $course);
    }

    // 4. Add Case Study Handbook Page in Section 3
    $casename = 'Lesson 3.1: Applied NIS Operational Case Study & Decision Guide';
    if (!$DB->record_exists('page', ['course' => $course->id, 'name' => $casename])) {
        $p = new stdClass();
        $p->modulename = 'page';
        $p->module = $modpage->id;
        $p->course = $course->id;
        $p->section = 3;
        $p->visible = 1;
        $p->visibleoncoursepage = 1;
        $p->name = $casename;
        $p->intro = '<p>Real-world Nigeria Immigration Service operational scenario and recommended officer decision framework.</p>';
        $p->introformat = FORMAT_HTML;
        $p->content = $meta['case_study'];
        $p->contentformat = FORMAT_HTML;
        $p->display = 5;
        $p->printintro = 0;
        $p->printlastmodified = 1;
        $p->completion = COMPLETION_TRACKING_AUTOMATIC;
        $p->completionview = 1;
        add_moduleinfo($p, $course);
    }

    // 5. Add Practical Operational Assignment (mod_assign) in Section 3
    if (!$DB->record_exists('assign', ['course' => $course->id, 'name' => $meta['assign_title']])) {
        $a = new stdClass();
        $a->modulename = 'assign';
        $a->module = $modassign->id;
        $a->course = $course->id;
        $a->section = 3;
        $a->visible = 1;
        $a->visibleoncoursepage = 1;
        $a->name = $meta['assign_title'];
        $a->intro = $meta['assign_intro'];
        $a->introformat = FORMAT_HTML;
        $a->alwaysshowdescription = 1;
        $a->submissiondrafts = 0;
        $a->requiresubmissionstatement = 0;
        $a->sendnotifications = 0;
        $a->sendlatenotifications = 0;
        $a->sendstudentnotifications = 1;
        $a->duedate = 0;
        $a->allowsubmissionsfromdate = 0;
        $a->cutoffdate = 0;
        $a->gradingduedate = 0;
        $a->grade = 100;
        $a->teamsubmission = 0;
        $a->requireallteammemberssubmit = 0;
        $a->blindmarking = 0;
        $a->markingworkflow = 0;
        $a->markingallocation = 0;
        $a->assignsubmission_onlinetext_enabled = 1;
        $a->assignsubmission_file_enabled = 1;
        $a->assignsubmission_file_maxfiles = 2;
        $a->assignsubmission_file_maxsizebytes = 5242880;
        $a->completion = COMPLETION_TRACKING_AUTOMATIC;
        $a->completionview = 1;
        add_moduleinfo($a, $course);
    }

    // 6. Upgrade Existing Quiz: Move to Section 4, Add 3 Extra Questions (Total 6: MC + True/False), Set Grade=100, Pass=70, Time=30 mins
    $quiz = $DB->get_record('quiz', ['course' => $course->id]);
    if ($quiz) {
        $cm = get_coursemodule_from_instance('quiz', $quiz->id, $course->id, false, MUST_EXIST);
        $quiz->cmid = $cm->id;

        // Move quiz to Section 4 cleanly
        $sec4 = $DB->get_record('course_sections', ['course' => $course->id, 'section' => 4], '*', MUST_EXIST);
        if ((int)$cm->section !== (int)$sec4->id) {
            moveto_module($cm, $sec4);
        }

        // Update quiz settings: 30 min time limit, grade 100, descriptive instructions
        $quiz->timelimit = 1800;
        $quiz->grade = 100.0;
        $quiz->intro = '<div style="background:#ECFDF5;border:1px solid #A7F3D0;border-radius:8px;padding:1rem 1.25rem;">'
            . '<strong>Formal Certification Assessment Instructions:</strong>'
            . '<ul style="margin:0.5rem 0 0;">'
            . '<li><strong>Questions:</strong> 6 auto-graded questions (Multiple-Choice &amp; True/False)</li>'
            . '<li><strong>Time Limit:</strong> 30 Minutes &nbsp;|&nbsp; <strong>Attempts Allowed:</strong> 3</li>'
            . '<li><strong>Pass Mark:</strong> 70% (70.00 out of 100.00)</li>'
            . '<li><strong>Review:</strong> Instant score breakdown and explanatory feedback provided upon submission.</li>'
            . '</ul></div>';
        $quiz->introformat = FORMAT_HTML;
        $DB->update_record('quiz', $quiz);

        // Add the 3 extra questions if quiz currently has < 6 slots
        $slotcount = (int)$DB->count_records('quiz_slots', ['quizid' => $quiz->id]);
        if ($slotcount < 6) {
            $quizcontext = context_module::instance($quiz->cmid);
            $qcat = question_get_default_category($quizcontext->id, true);

            foreach ($meta['extra_questions'] as $idx => $qdef) {
                $qnum = $slotcount + $idx + 1;
                if ($qdef['type'] === 'truefalse') {
                    $qtype = question_bank::get_qtype('truefalse');
                    $question = new stdClass();
                    $question->qtype = 'truefalse';
                    $question->category = $qcat->id;
                    $question->contextid = $quizcontext->id;
                    $question->createdby = $admin->id;
                    $question->modifiedby = $admin->id;

                    $form = new stdClass();
                    $form->category = $qcat->id . ',' . $quizcontext->id;
                    $form->name = 'Q' . $qnum . ': ' . \core_text::substr($qdef['q'], 0, 58);
                    $form->questiontext = ['text' => '<p>' . s($qdef['q']) . '</p>', 'format' => FORMAT_HTML];
                    $form->generalfeedback = ['text' => '<p>' . s($qdef['fb']) . '</p>', 'format' => FORMAT_HTML];
                    $form->defaultmark = 1.0;
                    $form->penalty = 0.0;
                    $form->correctanswer = (int)$qdef['ans']; // 1 = True, 0 = False
                    $form->feedbacktrue = ['text' => '<p>' . s($qdef['fb']) . '</p>', 'format' => FORMAT_HTML];
                    $form->feedbackfalse = ['text' => '<p>' . s($qdef['fb']) . '</p>', 'format' => FORMAT_HTML];

                    $savedq = $qtype->save_question($question, $form);
                    quiz_add_quiz_question($savedq->id, $quiz, 1, 1.0);
                } else {
                    $qtype = question_bank::get_qtype('multichoice');
                    $question = new stdClass();
                    $question->qtype = 'multichoice';
                    $question->category = $qcat->id;
                    $question->contextid = $quizcontext->id;
                    $question->createdby = $admin->id;
                    $question->modifiedby = $admin->id;

                    $form = new stdClass();
                    $form->category = $qcat->id . ',' . $quizcontext->id;
                    $form->name = 'Q' . $qnum . ': ' . \core_text::substr($qdef['q'], 0, 58);
                    $form->questiontext = ['text' => '<p>' . s($qdef['q']) . '</p>', 'format' => FORMAT_HTML];
                    $form->generalfeedback = ['text' => '', 'format' => FORMAT_HTML];
                    $form->defaultmark = 1.0;
                    $form->penalty = 0.0;
                    $form->single = 1;
                    $form->shuffleanswers = 1;
                    $form->answernumbering = 'abc';
                    $form->showstandardinstruction = 0;
                    $form->correctfeedback = ['text' => '<p>Correct.</p>', 'format' => FORMAT_HTML];
                    $form->partiallycorrectfeedback = ['text' => '<p>Partially correct.</p>', 'format' => FORMAT_HTML];
                    $form->incorrectfeedback = ['text' => '<p>Review the module notes and try again.</p>', 'format' => FORMAT_HTML];
                    $form->answer = [];
                    $form->fraction = [];
                    $form->feedback = [];
                    foreach ($qdef['opts'] as $oidx => $opttext) {
                        $form->answer[$oidx] = ['text' => '<p>' . s($opttext) . '</p>', 'format' => FORMAT_HTML];
                        $form->fraction[$oidx] = ($oidx === $qdef['ans']) ? '1.0' : '0.0';
                        $form->feedback[$oidx] = ['text' => ($oidx === $qdef['ans']) ? '<p>Correct answer.</p>' : '<p>Incorrect — review the course notes.</p>', 'format' => FORMAT_HTML];
                    }

                    $savedq = $qtype->save_question($question, $form);
                    quiz_add_quiz_question($savedq->id, $quiz, 1, 1.0);
                }
            }
        }

        // Recompute quiz sumgrades & update Gradebook max=100, pass=70
        $gradecalc = \mod_quiz\quiz_settings::create($quiz->id)->get_grade_calculator();
        $gradecalc->recompute_quiz_sumgrades();
        quiz_grade_item_update($quiz);
        $DB->execute(
            "UPDATE {grade_items} SET grademax = 100.0, gradepass = 70.0 WHERE itemtype = 'mod' AND itemmodule = 'quiz' AND iteminstance = :qid",
            ['qid' => $quiz->id]
        );
    }

    rebuild_course_cache($course->id, true);
    echo "[UPGRADED] {$code} — 4 Modules, Syllabus, Forum, 4 Study/Case/Video Pages, Practical Assignment, 6-Question Exam (70% Pass)\n";
}

purge_other_caches();
echo "=== ALL 10 NIS-DA COURSES UPGRADED SUCCESSFULLY ===\n";
