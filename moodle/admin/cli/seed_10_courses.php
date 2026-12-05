<?php
// NIS Digital Academy (NIS-DA) — 10-Course Comprehensive Curriculum Seeder.
// Populates 10 real NIS courses with 3 modules each, rich study notes, playable video briefings,
// and interactive auto-graded Moodle quizzes (30 multiple-choice questions total).

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/modlib.php');
require_once($CFG->dirroot . '/lib/enrollib.php');
require_once($CFG->dirroot . '/lib/questionlib.php');
require_once($CFG->dirroot . '/mod/quiz/locallib.php');

// Run as Superadmin so Moodle capability & question bank checks succeed cleanly.
$admin = $DB->get_record('user', ['username' => 'superadmin'], '*', MUST_EXIST);
\core\session\manager::set_user($admin);

echo "=== Seeding 10 Real NIS-DA Courses with Study Notes, Videos & Quizzes ===\n";

// 1. Ensure 6 Official NIS Course Categories
$catdefs = [
    'BORDER'     => ['name' => 'Border Management & Operations', 'desc' => 'Statutory powers, port-of-entry inspection, ECOWAS protocols, and border patrol operations.'],
    'CYBER'      => ['name' => 'Cybersecurity & Data Governance', 'desc' => 'AI & Blockchain modernization, SEVS, biometric data protection, and ICT security.'],
    'CTIP'       => ['name' => 'Counter-Trafficking & Investigation', 'desc' => 'Anti-human trafficking, smuggling enforcement, border intelligence, and risk profiling.'],
    'ETHICS'     => ['name' => 'Ethics & Professional Conduct', 'desc' => 'Institutional integrity, discipline, anti-corruption, and public service standards.'],
    'PASSPORT'   => ['name' => 'Passport & Visa Administration', 'desc' => 'Enhanced e-Passport issuance, document forensics, Nigerian Visa Policy, and e-Visa adjudication.'],
    'LEADERSHIP' => ['name' => 'Leadership & Command Management', 'desc' => 'Strategic command leadership, operational planning, and personnel resource management.'],
];

$catmap = [];
foreach ($catdefs as $code => $cdef) {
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

// 2. Define 10 Real NIS Courses with Full Notes, Video Briefing & 3-Question Quiz
$coursesdata = [
    [
        'shortname' => 'NIS-CRS-001',
        'fullname' => 'Institutional Border Control & Passports Procedure',
        'category' => 'BORDER',
        'summary' => 'Comprehensive operational manual on Immigration Act 2015 statutory powers, travel document security inspection, e-Passport verification, and border patrol procedures.',
        'note1_title' => 'Lesson 1.1: Immigration Act 2015 & Statutory Powers at Ports of Entry',
        'note1_html' => '<h3>Statutory Legal Framework</h3><p>The Nigeria Immigration Service operates under the <strong>Immigration Act 2015</strong>, empowering officers at air, land, and sea ports of entry to examine all arriving and departing passengers, inspect travel documents, verify admissibility, and enforce refusal of entry where statutory conditions are unmet.</p><h4>Core Primary Inspection Checklist</h4><ul><li>Verify passport bio-data page integrity, validity period (minimum 6 months for entry), and MRZ alignment.</li><li>Cross-check passenger biometrics against the Advance Passenger Information (API) and Watchlist systems.</li><li>Validate entry visa class, number of entries, and permitted duration of stay.</li><li>Record every arrival and departure accurately in the Migration Information and Data Analysis System (MIDAS).</li></ul>',
        'video_title' => 'Lesson 2.1: Video Briefing — Travel Document Security Features & UV Inspection',
        'video_summary' => 'Practical briefing demonstrating UV fluorescent security features, optical variable ink (OVI), microprinting, and bio-page lamination integrity checks during primary border inspection.',
        'note2_title' => 'Lesson 2.2: Secondary Inspection & Refusal of Entry Protocols',
        'note2_html' => '<h3>Secondary Inspection Escalation</h3><p>When anomalies are detected at primary control—such as damaged bio-pages, mismatched facial biometrics, suspicious travel patterns, or watchlist hits—the officer must discreetly refer the passenger to <strong>Secondary Inspection</strong>.</p><h4>Documentation & Due Process</h4><ol><li>Conduct a structured interview in a secure inspection booth and record all statements.</li><li>Verify supporting documents (return ticket, host invitation, proof of funds, accommodation).</li><li>Where refusal of entry is warranted, issue the official Refusal of Leave to Land notice and notify the carrier for prompt removal.</li></ol>',
        'quiz_title' => 'Module Assessment: Border Control & Passports Procedure',
        'questions' => [
            ['q' => 'Which primary statute governs the operational powers of Nigeria Immigration Service officers at recognized ports of entry?', 'opts' => ['Immigration Act 2015', 'Customs & Excise Management Act', 'Civil Aviation Regulations 2006', 'Companies and Allied Matters Act'], 'ans' => 0],
            ['q' => 'What is the immediate correct procedure when a primary inspection officer detects a potential watchlist match or altered passport bio-page?', 'opts' => ['Discreetly refer the passenger to Secondary Inspection for verification', 'Stamp the passport and allow entry to avoid queue delays', 'Confiscate luggage without recording a report', 'Ask another passenger to verify the document'], 'ans' => 0],
            ['q' => 'Which system is used at NIS border posts to capture and verify passenger arrival and departure records?', 'opts' => ['MIDAS (Migration Information and Data Analysis System)', 'Payroll Ledger Portal', 'Vehicle Licensing Registry', 'Postal Tracking System'], 'ans' => 0],
        ],
    ],
    [
        'shortname' => 'NIS-CRS-002',
        'fullname' => 'Institutional Cybersecurity & Data Privacy Awareness',
        'category' => 'CYBER',
        'summary' => 'Mandatory officer training on safeguarding citizen biometric records, preventing phishing and credential compromise, and adhering to NIS ICT security directives.',
        'note1_title' => 'Lesson 1.1: Protecting Citizen Biometric & Passport Data',
        'note1_html' => '<h3>Data Protection Mandate</h3><p>Nigeria Immigration Service personnel handle highly sensitive Personally Identifiable Information (PII), including facial biometrics, ten-print fingerprints, passport numbers, and border crossing logs. Under the <strong>Nigeria Data Protection Act (NDPA)</strong> and NIS ICT Policy, unauthorized disclosure, copying, or personal storage of official records is strictly prohibited.</p><h4>Zero-Trust Workstation Rules</h4><ul><li>Never share your numeric Service Number login credentials or smart tokens with colleagues.</li><li>Lock workstations immediately (<code>Win + L</code>) whenever stepping away from an inspection desk.</li><li>Never connect unauthorized personal USB flash drives to NIS operational terminals.</li></ul>',
        'video_title' => 'Lesson 2.1: Video Briefing — Recognizing Phishing & Social Engineering Attacks',
        'video_summary' => 'Operational awareness briefing on identifying spoofed government emails, credential harvesting links, and telephone social engineering targeting immigration personnel.',
        'note2_title' => 'Lesson 2.2: Incident Reporting & ICT Escalation Procedures',
        'note2_html' => '<h3>Rapid Incident Response</h3><p>Early reporting limits the impact of cyber incidents. If an officer suspects malware infection, credential compromise, or an unusual login alert, they must act within 15 minutes.</p><ol><li>Disconnect the affected workstation from the network without powering off (to preserve volatile forensic evidence).</li><li>Notify the Command ICT Officer and the ICT/Cybersecurity Directorate Help Desk immediately.</li><li>Change compromised passwords from a clean, verified workstation and document the incident timeline.</li></ol>',
        'quiz_title' => 'Module Assessment: Cybersecurity & Data Privacy',
        'questions' => [
            ['q' => 'What should an officer do immediately when stepping away from an NIS operational terminal?', 'opts' => ['Lock the workstation screen immediately', 'Leave the session open so the next officer can continue', 'Write their password on a sticky note on the monitor', 'Disable antivirus software'], 'ans' => 0],
            ['q' => 'Why are unauthorized personal USB drives prohibited on NIS border and passport terminals?', 'opts' => ['They pose severe malware infection and sensitive biometric data exfiltration risks', 'They reduce monitor brightness', 'They only work on home computers', 'They slow down passport printing ink'], 'ans' => 0],
            ['q' => 'What is the first step if you suspect an official workstation has been compromised by malware?', 'opts' => ['Isolate/disconnect it from the network and report immediately to the ICT/Cybersecurity Directorate', 'Forward the suspicious file to colleagues to ask their opinion', 'Ignore it until the end of the shift', 'Delete all system logs'], 'ans' => 0],
        ],
    ],
    [
        'shortname' => 'NIS-CRS-003',
        'fullname' => 'Anti-Human Trafficking & Smuggling Enforcement',
        'category' => 'CTIP',
        'summary' => 'Operational protocols for victim identification, border interception, inter-agency intelligence sharing with NAPTIP, and counter-trafficking enforcement.',
        'note1_title' => 'Lesson 1.1: Distinguishing Trafficking in Persons (TIP) vs. Smuggling of Migrants (SOM)',
        'note1_html' => '<h3>Core Legal Distinctions</h3><p>Officers must accurately distinguish between <strong>Trafficking in Persons (TIP)</strong> and <strong>Smuggling of Migrants (SOM)</strong> because victim protection obligations differ fundamentally.</p><ul><li><strong>Trafficking in Persons (TIP):</strong> Involves recruitment, transportation, or harbouring by force, fraud, or coercion for exploitation. Consent is irrelevant where coercion exists, and victims must be treated as survivors needing protection—not criminals.</li><li><strong>Smuggling of Migrants (SOM):</strong> Facilitating illegal border crossing for financial or material gain, generally ending once the border is crossed.</li></ul>',
        'video_title' => 'Lesson 2.1: Video Briefing — Red-Flag Indicators at Land & Air Borders',
        'video_summary' => 'Case-based visual briefing on spotting behavioural, documentary, and travel-group red flags indicative of human trafficking at departure and arrival gates.',
        'note2_title' => 'Lesson 2.2: Victim-Centred Interviewing & NAPTIP Referral Pathway',
        'note2_html' => '<h3>Victim-Centred Standard Operating Procedure</h3><p>When an officer suspects a traveller is a trafficking victim, safety and dignity come first.</p><ol><li>Separate the suspected victim discreetly from the accompanying handler/trafficker.</li><li>Conduct screening in a private space with a trained Anti-Human Trafficking &amp; Child Labour (AHTCL) Unit officer.</li><li>Preserve documentary and digital evidence against suspected traffickers and coordinate immediate handover/referral with <strong>NAPTIP</strong>.</li></ol>',
        'quiz_title' => 'Module Assessment: Anti-Human Trafficking & Smuggling',
        'questions' => [
            ['q' => 'How must a suspected victim of Trafficking in Persons (TIP) be treated during border screening?', 'opts' => ['With a victim-centred approach prioritizing safety, separation from handlers, and referral to NAPTIP', 'Detained alongside the suspected trafficker in the same room', 'Immediately fined and released without documentation', 'Interviewed publicly at the main departure queue'], 'ans' => 0],
            ['q' => 'Which key element distinguishes Trafficking in Persons (TIP) from Smuggling of Migrants (SOM)?', 'opts' => ['Ongoing exploitation through force, fraud, or coercion', 'Use of an aircraft instead of a road vehicle', 'Carrying more than one suitcase', 'Travelling during daytime hours'], 'ans' => 0],
            ['q' => 'Which Nigerian agency is NIS\'s primary statutory partner for trafficking victim referral and prosecution?', 'opts' => ['NAPTIP (National Agency for the Prohibition of Trafficking in Persons)', 'Federal Road Safety Corps', 'Nigerian Meteorological Agency', 'Standards Organisation of Nigeria'], 'ans' => 0],
        ],
    ],
    [
        'shortname' => 'NIS-CRS-004',
        'fullname' => 'Immigration Officers Ethics & Code of Conduct',
        'category' => 'ETHICS',
        'summary' => 'Core institutional values, anti-corruption standards, professional conduct at ports of entry, and public service excellence.',
        'note1_title' => 'Lesson 1.1: Core Values — Discipline, Integrity & Service Excellence',
        'note1_html' => '<h3>Institutional Code of Ethics</h3><p>As the first and last point of contact for visitors entering and leaving Nigeria, every NIS officer represents the sovereignty and reputation of the nation. The Service upholds zero tolerance for bribery, extortion, abuse of office, and discriminatory treatment.</p><h4>Pillars of Officer Conduct</h4><ul><li><strong>Integrity:</strong> Enforce immigration laws fairly, transparently, and without financial inducement.</li><li><strong>Discipline:</strong> Maintain proper uniform turnout, punctuality, chain of command, and lawful compliance.</li><li><strong>Professional Courtesy:</strong> Treat citizens and foreign nationals with respect, firmness, and clarity.</li></ul>',
        'video_title' => 'Lesson 2.1: Video Briefing — Ethical Decision-Making at Border & Passport Desks',
        'video_summary' => 'Scenario walkthrough examining real-world ethical dilemmas at passport issuance centres and border booths, and how to uphold transparent service delivery.',
        'note2_title' => 'Lesson 2.2: Conflict of Interest, SERVICOM & Accountability',
        'note2_html' => '<h3>Accountability & Transparency</h3><p>All official fees for passports, visas, and residence permits are published and paid strictly through approved government electronic channels. Soliciting or accepting unofficial payments constitutes gross misconduct under the Public Service Rules and NIS Disciplinary Regulations.</p><ul><li>Declare any personal or familial conflict of interest before adjudicating an application.</li><li>Direct applicants to official SERVICOM feedback channels for complaints and commendations.</li></ul>',
        'quiz_title' => 'Module Assessment: Ethics & Code of Conduct',
        'questions' => [
            ['q' => 'How must all official NIS passport and visa fees be collected?', 'opts' => ['Strictly through approved official government electronic payment channels', 'In cash directly at the officer\'s desk without a receipt', 'Through personal mobile transfers to an officer\'s account', 'Via third-party touts outside the gate'], 'ans' => 0],
            ['q' => 'What should an officer do if assigned to process an immigration application involving a close family member or business partner?', 'opts' => ['Declare the conflict of interest and recuse themselves according to Service procedure', 'Fast-track it secretly without supervisor knowledge', 'Waive mandatory document checks', 'Approve it immediately without verification'], 'ans' => 0],
            ['q' => 'Which three core principles define Nigeria Immigration Service professional conduct?', 'opts' => ['Discipline, Integrity, and Professional Excellence', 'Speed, Secrecy, and Informality', 'Discretion without records, Cash handling, and Delay', 'Informal negotiation, Tolerance of touting, and Exemptions'], 'ans' => 0],
        ],
    ],
    [
        'shortname' => 'NIS-CRS-005',
        'fullname' => 'AI + Blockchain Integration: Strategic Modernization for NIS',
        'category' => 'CYBER',
        'summary' => 'Presenter: ASI-2 GW DAGOGO (Software & Data Section, ICT/Cybersecurity Directorate). Strategic modernization workshop combining AI analytical power with Blockchain immutability and the Smart Entry Verification System (SEVS).',
        'note1_title' => 'Lesson 1.1: Core Synergy — "An AI Detects; Blockchain Locks"',
        'note1_html' => '<h3>Intelligence + Trust Architecture</h3><p><em>Presented by ASI-2 GW DAGOGO (Software &amp; Data Section, ICT/Cybersecurity Directorate).</em></p><p>Modern border security requires both rapid analytical intelligence and tamper-proof evidentiary trust. <strong>Artificial Intelligence (AI)</strong> powers facial recognition, anomaly detection, and pre-boarding threat scoring, while <strong>Blockchain</strong> creates a decentralized, immutable audit ledger.</p><blockquote><strong>Core Motto:</strong> &ldquo;An AI detects a fraudulent passport; Blockchain locks that evidence permanently.&rdquo;</blockquote><h4>Three Operational Scenarios</h4><ul><li><strong>Passport Issuance:</strong> AI cross-verifies applicant biometrics against duplicates; Blockchain anchors tamper-proof issuance history.</li><li><strong>Border Control:</strong> AI surveillance flags real-time anomalies; Blockchain seals entry/exit logs against alteration.</li><li><strong>Identity Verification:</strong> AI matches live facial/fingerprint biometrics; Blockchain protects citizen identity records from tampering.</li></ul>',
        'video_title' => 'Lesson 2.1: Video Briefing — Smart Entry Verification System (SEVS) & Digital Borders',
        'video_summary' => 'Technical briefing on the Smart Entry Verification System (SEVS) dashboard tracking Total Entries, Flagged Entries, High-Risk Alerts, Blockchain-confirmed transactions, automated e-Gates, and Smart Visas.',
        'note2_title' => 'Lesson 2.2: 3-Step Strategic Implementation Roadmap for NIS',
        'note2_html' => '<h3>Phased Modernization Roadmap</h3><p>Successful institutional adoption of AI and Blockchain across NIS Commands follows three disciplined phases:</p><ol><li><strong>Step 1 — Comprehensive Training:</strong> Build internal ICT and officer capacity through NIS Digital Academy workshops and hands-on simulations.</li><li><strong>Step 2 — Infrastructure Upgrade:</strong> Modernize border connectivity, biometric e-Gates, secure data centres, and resilient API gateways.</li><li><strong>Step 3 — Phased Adoption:</strong> Pilot SEVS at tier-1 international airports (Abuja, Lagos), validate audit metrics, and scale nationwide across land and sea borders.</li></ol>',
        'quiz_title' => 'Module Assessment: AI + Blockchain Integration for NIS',
        'questions' => [
            ['q' => 'What is the core operational synergy of integrating AI and Blockchain in the Nigeria Immigration Service?', 'opts' => ['AI provides analytical detection and pattern recognition while Blockchain locks evidence in an immutable tamper-proof ledger', 'Blockchain replaces all officers at borders while AI prints paper forms', 'AI slows down passport processing while Blockchain deletes old records', 'They are unrelated systems used only for social media'], 'ans' => 0],
            ['q' => 'In the Smart Entry Verification System (SEVS), how does Blockchain protect border entry and exit logs?', 'opts' => ['By recording cryptographic transactions on an immutable ledger that prevents deliberate record alteration', 'By storing logs in unencrypted local spreadsheets', 'By allowing any terminal to overwrite historical timestamps', 'By emailing logs to public forums'], 'ans' => 0],
            ['q' => 'What are the three steps of the NIS Strategic Modernization Roadmap presented by ASI-2 GW Dagogo?', 'opts' => ['Comprehensive Training, Infrastructure Upgrade, and Phased Adoption', 'Immediate Shutdown, Manual Paper Fallback, and Outsourcing', 'Hardware Purchase Only, No Training, and Unchecked Rollout', 'Trial and Error, Public Crowdsourcing, and Decommissioning'], 'ans' => 0],
        ],
    ],
    [
        'shortname' => 'NIS-CRS-006',
        'fullname' => 'Enhanced e-Passport Issuance, Biometrics & Document Forensics',
        'category' => 'PASSPORT',
        'summary' => 'Technical training on ICAO Doc 9303 polycarbonate e-Passport standards, contactless RFID chip verification, biometric enrolment quality, and forgery detection.',
        'note1_title' => 'Lesson 1.1: ICAO Doc 9303 & Enhanced e-Passport Architecture',
        'note1_html' => '<h3>Polycarbonate Enhanced e-Passport Standards</h3><p>Nigeria\'s Enhanced e-Passport adheres to <strong>ICAO Doc 9303</strong> international specifications, incorporating a laser-engraved polycarbonate bio-data page, embedded contactless RFID chip storing encrypted facial and fingerprint templates, and over 25 overt, covert, and forensic security features.</p><h4>Biometric Enrolment Quality Controls</h4><ul><li>Capture ICAO-compliant neutral-expression facial portraits with balanced lighting and zero glare.</li><li>Verify NIN (National Identification Number) synchronization prior to biometric capture and personalization.</li><li>Audit ten-print fingerprint ridge clarity to prevent false non-matches at international e-Gates.</li></ul>',
        'video_title' => 'Lesson 2.1: Video Briefing — Detecting Counterfeit, Altered & Impostor Travel Documents',
        'video_summary' => 'Forensic walkthrough demonstrating photo-substitution detection, MRZ check-digit verification, rainbow printing inspection, and RFID Public Key Directory (PKD) validation.',
        'note2_title' => 'Lesson 2.2: MRZ Check-Digit Validation & Impostor Screening',
        'note2_html' => '<h3>Forensic Document Verification</h3><p>Officers must combine automated e-Passport readers with visual and tactile inspection:</p><ol><li>Confirm the Machine Readable Zone (MRZ) check digits match passport number, date of birth, and expiry date.</li><li>Compare live facial geometry (ears, eye spacing, bridge of nose) against the bio-page portrait to detect look-alike impostors.</li><li>Check page numbering, stitching thread fluorescence, and watermark alignment for page substitution.</li></ol>',
        'quiz_title' => 'Module Assessment: Enhanced e-Passport & Document Forensics',
        'questions' => [
            ['q' => 'Which international standard governs the specifications of the Nigerian Enhanced e-Passport and its MRZ/RFID chip?', 'opts' => ['ICAO Doc 9303', 'ISO 14001 Environmental Standard', 'Maritime Shipping Code 1982', 'IEEE 802.11 Wi-Fi Standard'], 'ans' => 0],
            ['q' => 'What must be synchronized and verified prior to capturing biometrics for a Nigerian Enhanced e-Passport?', 'opts' => ['The applicant\'s National Identification Number (NIN)', 'A utility bill from a neighbour', 'A handwritten character reference only', 'A vehicle registration plate'], 'ans' => 0],
            ['q' => 'Which technique helps an officer detect a "look-alike impostor" using a genuine passport belonging to someone else?', 'opts' => ['Comparing immutable facial features (eye spacing, nose bridge, ear shape) and verifying live biometrics against the RFID chip', 'Checking only the cover colour of the passport', 'Asking the passenger their favourite colour', 'Skipping biometric verification when queues are long'], 'ans' => 0],
        ],
    ],
    [
        'shortname' => 'NIS-CRS-007',
        'fullname' => 'Nigerian Visa Policy (NVP) & e-Visa Adjudication Protocols',
        'category' => 'PASSPORT',
        'summary' => 'Comprehensive guide to the Nigerian Visa Policy (NVP 2020), short-visit, temporary residence, and permanent residence visa classes, Visa-on-Arrival (VoA), and e-Visa vetting.',
        'note1_title' => 'Lesson 1.1: Structure of the Nigerian Visa Policy (NVP)',
        'note1_html' => '<h3>Three Core Visa Groups</h3><p>The <strong>Nigerian Visa Policy (NVP)</strong> modernized Nigeria\'s visa architecture into three transparent groups designed to promote legitimate tourism, investment, and national security:</p><ul><li><strong>Short Visit Visas (F-Class):</strong> Tourism, business, transit, journalism, and short-term official visits (typically up to 90 days, non-employment).</li><li><strong>Temporary Residence Visas (R-Class):</strong> Employment (STR/CERPAC), academic study, expatriate dependents, and NGO/missionary work.</li><li><strong>Permanent Residence Visas (N-Class):</strong> High-net-worth investors, spouses of Nigerian citizens, and eligible diaspora/retiree categories.</li></ul>',
        'video_title' => 'Lesson 2.1: Video Briefing — e-Visa & Visa-on-Arrival (VoA) Vetting Workflow',
        'video_summary' => 'Step-by-step operational walkthrough of digital pre-arrival approval letters, biometric capture on arrival, and fraud-prevention checks during visa adjudication.',
        'note2_title' => 'Lesson 2.2: Objective Adjudication & Overstay Enforcement',
        'note2_html' => '<h3>Adjudication Integrity</h3><p>Visa officers must evaluate every application strictly on statutory eligibility, bona fide purpose of travel, financial sufficiency, and security clearance.</p><ol><li>Verify authenticity of corporate invitation letters, CAC registration, and host immigration status.</li><li>Confirm alignment between declared purpose of visit and requested visa class (never issue a short-visit visa for full-time employment).</li><li>Record precise entry validity and monitor overstay flags through the NIS e-Border system.</li></ol>',
        'quiz_title' => 'Module Assessment: Nigerian Visa Policy & e-Visa Adjudication',
        'questions' => [
            ['q' => 'Under the Nigerian Visa Policy (NVP), which visa category covers short-term tourism and business visits (non-employment)?', 'opts' => ['Short Visit Visas (F-Class)', 'Permanent Residence Visas (N-Class)', 'Diplomatic Immunity Pass', 'Maritime Crew Exemption Only'], 'ans' => 0],
            ['q' => 'What is a key compliance check before approving a corporate business visa or Visa-on-Arrival (VoA) request?', 'opts' => ['Verifying the authenticity of the host company\'s invitation, registration, and security clearance', 'Approving without checking passport expiry', 'Allowing paid employment on a tourist visa', 'Skipping biometric capture on arrival'], 'ans' => 0],
            ['q' => 'Which visa group covers expatriate employment and academic study requiring CERPAC regularization?', 'opts' => ['Temporary Residence Visas (R-Class)', 'Transit Visas Only', 'Single-Day Airport Pass', 'Border Market Permit'], 'ans' => 0],
        ],
    ],
    [
        'shortname' => 'NIS-CRS-008',
        'fullname' => 'Border Intelligence, Risk Profiling & Watchlist Operations',
        'category' => 'CTIP',
        'summary' => 'Intelligence-led border security covering INTERPOL I-24/7 SLTD checks, Advance Passenger Information (API/PNR) risk scoring, and covert surveillance coordination.',
        'note1_title' => 'Lesson 1.1: Intelligence-Led Border Management (API, PNR & INTERPOL)',
        'note1_html' => '<h3>Proactive Pre-Arrival Risk Assessment</h3><p>Modern immigration enforcement shifts from reactive gate inspection to <strong>intelligence-led border management</strong>. By analysing Advance Passenger Information (API) and Passenger Name Records (PNR) before a flight lands, NIS Risk Targeting Units identify high-risk itineraries early.</p><ul><li><strong>INTERPOL SLTD Database:</strong> Real-time screening against Stolen and Lost Travel Documents worldwide.</li><li><strong>National Watchlist:</strong> Flagging wanted persons, court stop-orders, and prior deportees.</li><li><strong>Pattern Analysis:</strong> Detecting anomalous last-minute cash bookings, circuitous routing, and repeat document mules.</li></ul>',
        'video_title' => 'Lesson 2.1: Video Briefing — Risk Profiling & Inter-Agency Intelligence Fusion',
        'video_summary' => 'Operational briefing on non-discriminatory, behaviour-and-data-driven risk profiling and real-time intelligence sharing across NIS, DSS, Police, and INTERPOL.',
        'note2_title' => 'Lesson 2.2: Handling Watchlist Hits & Chain of Custody',
        'note2_html' => '<h3>Watchlist Hit Execution</h3><p>When a terminal displays a confirmed watchlist or INTERPOL SLTD alert:</p><ol><li>Maintain calm, professional demeanour—never alert the subject prematurely or compromise officer safety.</li><li>Signal the Duty Supervisor and Border Intelligence Unit discreetly via internal alert protocol.</li><li>Escort the subject to the secure secondary holding room, verify identity biometrics, and log every action in the formal Chain of Custody register.</li></ol>',
        'quiz_title' => 'Module Assessment: Border Intelligence & Watchlist Operations',
        'questions' => [
            ['q' => 'What does the INTERPOL SLTD database allow NIS border officers to check in real time?', 'opts' => ['Stolen and Lost Travel Documents reported globally', 'Hotel booking prices in destination cities', 'Airline meal preferences', 'Local weather forecasts'], 'ans' => 0],
            ['q' => 'How does Advance Passenger Information (API) strengthen border security?', 'opts' => ['It enables pre-arrival screening of passenger data against watchlists before the aircraft lands', 'It eliminates the need for passports at arrival', 'It replaces secondary inspection entirely', 'It automatically grants visas to all travellers'], 'ans' => 0],
            ['q' => 'When a border terminal triggers a high-priority watchlist hit, what is the officer\'s immediate priority?', 'opts' => ['Maintain calm composure, discreetly alert the Duty Supervisor/Intelligence Unit, and follow secure secondary protocol', 'Announce the alert loudly across the arrival hall', 'Return the passport and let the traveller walk away', 'Post the alert on personal social media'], 'ans' => 0],
        ],
    ],
    [
        'shortname' => 'NIS-CRS-009',
        'fullname' => 'ECOWAS Protocol on Free Movement & Regional Border Cooperation',
        'category' => 'BORDER',
        'summary' => 'Operational guide to the ECOWAS Protocol on Free Movement of Persons, Right of Residence and Establishment, ECOWAS Travel Certificates, and Joint Border Posts.',
        'note1_title' => 'Lesson 1.1: The Three Phases of the ECOWAS Protocol',
        'note1_html' => '<h3>Regional Integration & Legal Compliance</h3><p>Nigeria is a founding signatory to the <strong>ECOWAS Protocol on Free Movement of Persons, Right of Residence and Establishment</strong>. NIS officers at land, air, and sea borders balance facilitation of legitimate regional commerce with national security enforcement.</p><ul><li><strong>Phase I — Right of Entry:</strong> Visa-free entry for ECOWAS citizens holding valid travel documents and International Health Certificates for up to 90 days.</li><li><strong>Phase II — Right of Residence:</strong> Eligible ECOWAS citizens seeking employment or residence beyond 90 days must obtain an ECOWAS Residence Card.</li><li><strong>Phase III — Right of Establishment:</strong> Lawful right to establish and manage businesses subject to host-country regulatory compliance.</li></ul>',
        'video_title' => 'Lesson 2.1: Video Briefing — Joint Border Post (JBP) Operations (Seme-Krake Model)',
        'video_summary' => 'Operational briefing on one-stop Joint Border Post procedures, synchronized entry/exit stamping, and cross-border cooperation with neighbouring immigration authorities.',
        'note2_title' => 'Lesson 2.2: Admissibility Limits & Security Safeguards under ECOWAS',
        'note2_html' => '<h3>Facilitating Movement Without Compromising Security</h3><p>Visa-free entry under ECOWAS does <strong>not</strong> waive border inspection. Member states retain the sovereign right to refuse entry to inadmissible persons (e.g., watchlist fugitives, forged document holders, or persons lacking valid ECOWAS travel credentials).</p><ol><li>Verify ECOWAS National Biometric Identity Card (ENBIC) or ECOWAS Passport validity.</li><li>Ensure every crossing is logged electronically—never permit undocumented informal bypasses.</li></ol>',
        'quiz_title' => 'Module Assessment: ECOWAS Free Movement & Regional Borders',
        'questions' => [
            ['q' => 'For how long may an ECOWAS citizen with valid travel documents enter Nigeria visa-free under Phase I of the ECOWAS Protocol?', 'opts' => ['Up to 90 days', 'Indefinitely without registration', 'Only 24 hours', '5 years automatically'], 'ans' => 0],
            ['q' => 'Does the ECOWAS Protocol prevent NIS officers from refusing entry to a traveller carrying a forged passport or wanted on a security watchlist?', 'opts' => ['No — member states retain full sovereign authority to refuse inadmissible persons', 'Yes — officers must admit everyone from West Africa unconditionally', 'Yes — passports cannot be inspected at land borders', 'Only airlines can refuse entry'], 'ans' => 0],
            ['q' => 'What is the primary operational goal of a One-Stop Joint Border Post (such as Seme-Krake)?', 'opts' => ['Coordinated single-stop inspection by neighbouring agencies to speed legitimate trade while strengthening joint security', 'Removing all border checks between countries', 'Replacing immigration officers with private toll collectors', 'Closing the border to commercial vehicles'], 'ans' => 0],
        ],
    ],
    [
        'shortname' => 'NIS-CRS-010',
        'fullname' => 'Command Leadership, Discipline & Strategic Resource Management',
        'category' => 'LEADERSHIP',
        'summary' => 'Executive training for senior and mid-level officers on command supervision, shift roster optimization, officer welfare, disciplinary administration, and KPI compliance.',
        'note1_title' => 'Lesson 1.1: Principles of Para-Military Command & Supervision',
        'note1_html' => '<h3>Leading with Accountability</h3><p>Effective command leadership in the Nigeria Immigration Service requires balancing firm para-military discipline with mentorship, fairness, and operational clarity. Senior officers (ASI through CGI) are accountable for both mission outcomes and the ethical conduct of personnel under their watch.</p><h4>Core Leadership Responsibilities</h4><ul><li>Establish clear shift briefings, post assignments, and measurable operational standards.</li><li>Conduct regular unannounced desk audits to ensure integrity and courtesy at public service points.</li><li>Champion continuous learning by monitoring subordinate training compliance on NIS Digital Academy.</li></ul>',
        'video_title' => 'Lesson 2.1: Video Briefing — Strategic Resource Planning & Shift Management',
        'video_summary' => 'Executive leadership briefing on managing peak passenger waves at international airports, allocating inspection booths dynamically, and tracking Command KPIs.',
        'note2_title' => 'Lesson 2.2: Performance Appraisal, Welfare & Disciplinary Due Process',
        'note2_html' => '<h3>Fairness & Institutional Readiness</h3><p>High-performing Commands combine transparent performance metrics with structured officer welfare and strict adherence to disciplinary due process.</p><ol><li>Document commendations and infractions objectively in accordance with Service Regulations.</li><li>Ensure fair rotation across high-intensity border posts to prevent fatigue and burnout.</li><li>Use Academy completion records and examination scores to guide merit-based postings and career progression.</li></ol>',
        'quiz_title' => 'Module Assessment: Command Leadership & Resource Management',
        'questions' => [
            ['q' => 'How should a Command supervisor manage peak international passenger arrival waves efficiently?', 'opts' => ['Dynamically allocate trained officers across inspection booths based on flight arrival schedules and KPI wait-time targets', 'Close half the inspection booths during peak arrivals', 'Skip biometric checks to clear queues faster', 'Assign untrained personnel without supervision'], 'ans' => 0],
            ['q' => 'Why is fair shift rotation across high-intensity border posts an essential leadership practice?', 'opts' => ['It prevents officer fatigue, maintains vigilance, and supports personnel welfare and integrity', 'It eliminates the need for shift briefings', 'It increases paperwork unnecessarily', 'It replaces formal training'], 'ans' => 0],
            ['q' => 'How does NIS Digital Academy support merit-based command leadership?', 'opts' => ['By providing verifiable training completion records and assessment scores to inform readiness and career progression', 'By replacing all operational duties with social networking', 'By hiding officer training history from supervisors', 'By eliminating professional standards'], 'ans' => 0],
        ],
    ],
];

// Helper: Add a mod_page activity to a course section if not already present.
$ensurepage = function($course, int $sectionnum, string $name, string $htmlcontent, string $intro = '') use ($DB) {
    $mod = $DB->get_record('modules', ['name' => 'page'], '*', MUST_EXIST);
    $existing = $DB->get_record('page', ['course' => $course->id, 'name' => $name]);
    if ($existing) {
        return $existing;
    }
    $moduleinfo = new stdClass();
    $moduleinfo->modulename = 'page';
    $moduleinfo->module = $mod->id;
    $moduleinfo->course = $course->id;
    $moduleinfo->section = $sectionnum;
    $moduleinfo->visible = 1;
    $moduleinfo->visibleoncoursepage = 1;
    $moduleinfo->name = $name;
    $moduleinfo->intro = $intro ?: '<p>Official NIS Digital Academy learning material.</p>';
    $moduleinfo->introformat = FORMAT_HTML;
    $moduleinfo->content = $htmlcontent;
    $moduleinfo->contentformat = FORMAT_HTML;
    $moduleinfo->display = 5; // RESOURCELIB_DISPLAY_OPEN
    $moduleinfo->printintro = 0;
    $moduleinfo->printlastmodified = 1;
    $moduleinfo->completion = COMPLETION_TRACKING_AUTOMATIC;
    $moduleinfo->completionview = 1;
    return add_moduleinfo($moduleinfo, $course);
};

// Helper: Add a mod_quiz activity with 3 real multiple-choice questions if not already present.
$ensurequiz = function($course, int $sectionnum, string $quiztitle, array $questions) use ($DB) {
    $mod = $DB->get_record('modules', ['name' => 'quiz'], '*', MUST_EXIST);
    $existing = $DB->get_record('quiz', ['course' => $course->id, 'name' => $quiztitle]);
    if ($existing) {
        return $existing;
    }

    $moduleinfo = new stdClass();
    $moduleinfo->modulename = 'quiz';
    $moduleinfo->module = $mod->id;
    $moduleinfo->course = $course->id;
    $moduleinfo->section = $sectionnum;
    $moduleinfo->visible = 1;
    $moduleinfo->visibleoncoursepage = 1;
    $moduleinfo->name = $quiztitle;
    $moduleinfo->intro = '<p>Complete this official NIS Digital Academy assessment. Pass mark: 70%. Multiple-choice questions are auto-graded immediately upon submission.</p>';
    $moduleinfo->introformat = FORMAT_HTML;
    $moduleinfo->timeopen = 0;
    $moduleinfo->timeclose = 0;
    $moduleinfo->timelimit = 1200; // 20 minutes
    $moduleinfo->overduehandling = 'autosubmit';
    $moduleinfo->graceperiod = 0;
    $moduleinfo->attempts = 3;
    $moduleinfo->grademethod = QUIZ_GRADEHIGHEST;
    $moduleinfo->questionsperpage = 0; // All questions on 1 page for smooth flow
    $moduleinfo->navmethod = 'free';
    $moduleinfo->shuffleanswers = 1;
    $moduleinfo->preferredbehaviour = 'deferredfeedback';
    $moduleinfo->canredoquestions = 0;
    $moduleinfo->attemptonlast = 0;
    $moduleinfo->grade = 10;
    $moduleinfo->sumgrades = 0;
    $moduleinfo->decimalpoints = 2;
    $moduleinfo->questiondecimalpoints = -1;
    $moduleinfo->quizpassword = '';
    $moduleinfo->subnet = '';
    $moduleinfo->browsersecurity = '-';
    $moduleinfo->delay1 = 0;
    $moduleinfo->delay2 = 0;
    $moduleinfo->showuserpicture = 0;
    $moduleinfo->showblocks = 0;
    $moduleinfo->completion = COMPLETION_TRACKING_AUTOMATIC;
    $moduleinfo->completionview = 1;
    // Review options: show attempt, correctness, marks & feedback immediately after attempt.
    $allreview = 0x11110;
    $moduleinfo->reviewattempt = $allreview;
    $moduleinfo->reviewcorrectness = $allreview;
    $moduleinfo->reviewmaxmarks = $allreview;
    $moduleinfo->reviewmarks = $allreview;
    $moduleinfo->reviewspecificfeedback = $allreview;
    $moduleinfo->reviewgeneralfeedback = $allreview;
    $moduleinfo->reviewrightanswer = $allreview;
    $moduleinfo->reviewoverallfeedback = $allreview;

    $created = add_moduleinfo($moduleinfo, $course);
    $quiz = $DB->get_record('quiz', ['id' => $created->instance], '*', MUST_EXIST);
    $quiz->cmid = $created->coursemodule;
    $quizcontext = context_module::instance($quiz->cmid);
    $qcat = question_get_default_category($quizcontext->id, true);

    $qtype = question_bank::get_qtype('multichoice');
    foreach ($questions as $idx => $qdef) {
        $question = new stdClass();
        $question->qtype = 'multichoice';
        $question->category = $qcat->id;
        $question->contextid = $quizcontext->id;
        $question->createdby = 2;
        $question->modifiedby = 2;

        $form = new stdClass();
        $form->category = $qcat->id . ',' . $quizcontext->id;
        $form->name = 'Q' . ($idx + 1) . ': ' . \core_text::substr($qdef['q'], 0, 60);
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
            $form->feedback[$oidx] = ['text' => ($oidx === $qdef['ans']) ? '<p>Well done.</p>' : '<p>Not quite right.</p>', 'format' => FORMAT_HTML];
        }

        $savedq = $qtype->save_question($question, $form);
        quiz_add_quiz_question($savedq->id, $quiz, 1, 1.0);
    }

    // Recompute sumgrades on quiz so grading works accurately.
    $gradecalc = \mod_quiz\quiz_settings::create($quiz->id)->get_grade_calculator();
    $gradecalc->recompute_quiz_sumgrades();

    return $quiz;
};

// 3. Provision Users & Roles for Enrollment
$lecturer = $DB->get_record('user', ['username' => 'asi2.dagogo', 'deleted' => 0]);
$officer5 = $DB->get_record('user', ['username' => '12345', 'deleted' => 0]);
$officerold = $DB->get_record('user', ['username' => 'officer12345', 'deleted' => 0]);
$teacherrole = $DB->get_record('role', ['shortname' => 'editingteacher'], '*', MUST_EXIST);
$studentrole = $DB->get_record('role', ['shortname' => 'student'], '*', MUST_EXIST);
$manualenrol = enrol_get_plugin('manual');

$totalcourses = 0;
$totalpages = 0;
$totalquizzes = 0;

foreach ($coursesdata as $cdef) {
    $course = $DB->get_record('course', ['shortname' => $cdef['shortname']]);
    if (!$course) {
        $newcourse = new stdClass();
        $newcourse->category = $catmap[$cdef['category']];
        $newcourse->shortname = $cdef['shortname'];
        $newcourse->fullname = $cdef['fullname'];
        $newcourse->idnumber = $cdef['shortname'];
        $newcourse->summary = '<p>' . s($cdef['summary']) . '</p>';
        $newcourse->summaryformat = FORMAT_HTML;
        $newcourse->format = 'topics';
        $newcourse->numsections = 3;
        $newcourse->enablecompletion = 1;
        $newcourse->visible = 1;
        $course = create_course($newcourse);
    }
    $totalcourses++;

    // Ensure 3 named sections exist cleanly
    course_create_sections_if_missing($course, [1, 2, 3]);
    $secnames = [
        1 => 'Module 1: Foundations & Statutory Framework',
        2 => 'Module 2: Operational Procedures & Video Briefing',
        3 => 'Module 3: Formal Module Assessment & Quiz',
    ];
    foreach ($secnames as $snum => $sname) {
        $sec = $DB->get_record('course_sections', ['course' => $course->id, 'section' => $snum]);
        if ($sec && $sec->name !== $sname) {
            $DB->set_field('course_sections', 'name', $sname, ['id' => $sec->id]);
        }
    }

    // Add Study Note 1 (Section 1)
    $ensurepage($course, 1, $cdef['note1_title'], $cdef['note1_html']);
    $totalpages++;

    // Add Playable Video Briefing (Section 2)
    $videohtml = '<div style="max-width:860px;margin:0 auto;">'
        . '<video controls playsinline preload="metadata" style="width:100%;border-radius:10px;background:#0B2D19;box-shadow:0 8px 24px rgba(0,0,0,0.18);">'
        . '<source src="https://vjs.zencdn.net/v/oceans.mp4" type="video/mp4">'
        . 'Your browser does not support HTML5 video playback.'
        . '</video>'
        . '<div style="margin-top:1.25rem;padding:1.25rem;background:#F5F7F5;border:1px solid #D8E4D8;border-radius:8px;">'
        . '<h4 style="margin-top:0;color:#103E23;">Briefing Overview</h4>'
        . '<p style="margin-bottom:0;">' . s($cdef['video_summary']) . '</p>'
        . '</div></div>';
    $ensurepage($course, 2, $cdef['video_title'], $videohtml);
    $totalpages++;

    // Add Study Note 2 (Section 2)
    $ensurepage($course, 2, $cdef['note2_title'], $cdef['note2_html']);
    $totalpages++;

    // Add Interactive Auto-Graded Quiz (Section 3)
    $ensurequiz($course, 3, $cdef['quiz_title'], $cdef['questions']);
    $totalquizzes++;

    // Enrol Lecturer & Officer Accounts
    foreach (enrol_get_instances($course->id, true) as $inst) {
        if ($inst->enrol === 'manual') {
            if ($lecturer) {
                $manualenrol->enrol_user($inst, $lecturer->id, $teacherrole->id);
            }
            if ($officer5) {
                $manualenrol->enrol_user($inst, $officer5->id, $studentrole->id);
            }
            if ($officerold) {
                $manualenrol->enrol_user($inst, $officerold->id, $studentrole->id);
            }
            break;
        }
    }

    rebuild_course_cache($course->id, true);
    echo "[OK] {$cdef['shortname']} — {$cdef['fullname']} (3 modules, 2 study notes, 1 video briefing, 1 quiz w/ 3 questions)\n";
}

purge_other_caches();
echo "=== DONE: {$totalcourses} Courses | {$totalpages} Study/Video Pages | {$totalquizzes} Interactive Quizzes (30 Questions) ===\n";
