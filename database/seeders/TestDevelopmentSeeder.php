<?php

namespace Database\Seeders;

use App\Domain\Training\Engine\RankTrainingAssignmentEngine;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CourseSection;
use App\Models\Examination;
use App\Models\Lesson;
use App\Models\Officer;
use App\Models\OrganizationalUnit;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\Rank;
use App\Models\TrainingRequirementRule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TestDevelopmentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create System Users & Presenters
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@nis-da.gov.ng'],
            [
                'uuid' => (string) Str::uuid(),
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );

        $instructorUser = User::updateOrCreate(
            ['email' => 'instructor@nis-da.gov.ng'],
            [
                'uuid' => (string) Str::uuid(),
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );

        $dagogoPresenter = User::updateOrCreate(
            ['email' => 'asi2.dagogo@nis-da.gov.ng'],
            [
                'uuid' => (string) Str::uuid(),
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );

        // 2. Create Course Categories
        $catBorder = CourseCategory::updateOrCreate(
            ['slug' => 'border-management'],
            ['name' => 'Border Management & Operations', 'description' => 'Courses on border control and security procedures']
        );

        $catCyber = CourseCategory::updateOrCreate(
            ['slug' => 'cybersecurity-data-governance'],
            ['name' => 'Cybersecurity & Data Governance', 'description' => 'Personnel data protection and network security']
        );

        $catTrafficking = CourseCategory::updateOrCreate(
            ['slug' => 'counter-trafficking'],
            ['name' => 'Counter-Trafficking & Investigation', 'description' => 'Anti-human trafficking and migration enforcement']
        );

        $catEthics = CourseCategory::updateOrCreate(
            ['slug' => 'ethics-conduct'],
            ['name' => 'Ethics & Professional Conduct', 'description' => 'Institutional integrity and professional standards']
        );

        // ==========================================
        // COURSE 1: Institutional Border Control
        // ==========================================
        $course1 = Course::updateOrCreate(
            ['course_code' => 'NIS-CRS-001'],
            [
                'uuid' => (string) Str::uuid(),
                'title' => 'Institutional Border Control & Passports Procedure',
                'slug' => 'institutional-border-control-passports-procedure',
                'short_description' => 'Comprehensive operational manual on immigration border enforcement and travel document inspection.',
                'description' => 'Detailed curriculum covering statutory powers of immigration officers, travel document inspection, e-Passport verification, and border patrol security procedures.',
                'primary_instructor_id' => $instructorUser->id,
                'category_id' => $catBorder->id,
                'difficulty' => 'intermediate',
                'estimated_duration_hours' => 12.5,
                'status' => 'published',
                'published_at' => now(),
            ]
        );

        $c1sec1 = CourseSection::updateOrCreate(
            ['course_id' => $course1->id, 'title' => 'Module 1: Statutory Powers & Primary Inspection'],
            ['sort_order' => 1]
        );

        Lesson::updateOrCreate(
            ['section_id' => $c1sec1->id, 'title' => 'Lesson 1.1: Immigration Act Legal Framework'],
            [
                'type' => 'text',
                'content' => "Overview of the Immigration Act statutory provisions regarding entry, exit, and officer powers at recognized ports of entry.\n\nKey Topics Covered:\n• Statutory inspection powers under Section 18\n• Passenger declaration verification\n• Refusal of entry protocols",
                'duration_minutes' => 45,
                'sort_order' => 1,
            ]
        );

        Lesson::updateOrCreate(
            ['section_id' => $c1sec1->id, 'title' => 'Lesson 1.2: Video Briefing - Travel Document Security Features'],
            [
                'type' => 'video',
                'content' => 'Demonstration of UV light inspection, bio-page security features, and microprinting analysis.',
                'video_url' => 'https://vjs.zencdn.net/v/oceans.mp4',
                'duration_minutes' => 15,
                'sort_order' => 2,
            ]
        );

        // ==============================================================================
        // COURSE 5: AI + Blockchain Integration (From Presenter ASI-2 GW DAGOGO)
        // ==============================================================================
        $course5 = Course::updateOrCreate(
            ['course_code' => 'NIS-CRS-005'],
            [
                'uuid' => (string) Str::uuid(),
                'title' => 'AI + Blockchain Integration: Strategic Modernization for NIS',
                'slug' => 'ai-blockchain-integration-strategic-modernization-nis',
                'short_description' => 'Strategic modernization workshop by ASI-2 GW DAGOGO on combining Artificial Intelligence analytical power with Blockchain trust for NIS border operations.',
                'description' => 'Comprehensive technical workshop examining the synergy of Artificial Intelligence (facial recognition, automated threat assessment) and Blockchain (immutable entry/exit logs, tamper-proof passport issuance). Features real-world operational scenarios including Smart Entry Verification System (SEVS), e-Gates, smart visas, and predictive risk analytics.',
                'primary_instructor_id' => $dagogoPresenter->id,
                'category_id' => $catCyber->id,
                'difficulty' => 'advanced',
                'estimated_duration_hours' => 18.0,
                'status' => 'published',
                'published_at' => now(),
            ]
        );

        $c5sec1 = CourseSection::updateOrCreate(
            ['course_id' => $course5->id, 'title' => 'Module 1: Core Concepts & Intelligence + Trust Synergy'],
            ['sort_order' => 1]
        );

        Lesson::updateOrCreate(
            ['section_id' => $c5sec1->id, 'title' => 'Lesson 1.1: Video Briefing - AI & Blockchain Foundations in NIS'],
            [
                'type' => 'video',
                'content' => "Presenter: ASI-2 GW DAGOGO (Software & Data Section, ICT/Cybersecurity Directorate)\n\nOverview of Artificial Intelligence (learning, reasoning, pattern recognition) and Blockchain Technology (decentralized, immutable ledger) in the Nigeria Immigration Service operational context.",
                'video_url' => 'https://vjs.zencdn.net/v/oceans.mp4',
                'duration_minutes' => 25,
                'sort_order' => 1,
            ]
        );

        Lesson::updateOrCreate(
            ['section_id' => $c5sec1->id, 'title' => 'Lesson 1.2: Intelligence + Trust: "AI Detects, Blockchain Locks"'],
            [
                'type' => 'text',
                'content' => "Core Technical Principle:\n\"An AI detects a fraudulent passport; Blockchain locks that evidence permanently.\"\n\nBy combining AI's analytical power with Blockchain's tamper-proof immutability, NIS creates an unalterable audit trail for border threat intelligence.",
                'duration_minutes' => 20,
                'sort_order' => 2,
            ]
        );

        $c5sec2 = CourseSection::updateOrCreate(
            ['course_id' => $course5->id, 'title' => 'Module 2: Transforming NIS Operations & Smart Entry Verification System (SEVS)'],
            ['sort_order' => 2]
        );

        Lesson::updateOrCreate(
            ['section_id' => $c5sec2->id, 'title' => 'Lesson 2.1: Video Demonstration - Smart Entry Verification System (SEVS)'],
            [
                'type' => 'video',
                'content' => 'Demonstration of SEVS dashboard tracking Total Entries, Flagged Entries, High Risk Alerts, and Blockchain confirmed transactions.',
                'video_url' => 'https://www.youtube.com/watch?v=2ePf9rue1Ao',
                'duration_minutes' => 30,
                'sort_order' => 1,
            ]
        );

        Lesson::updateOrCreate(
            ['section_id' => $c5sec2->id, 'title' => 'Lesson 2.2: Passport Issuance, Border Control & Biometric Matching'],
            [
                'type' => 'text',
                'content' => "Key Operational Pillars:\n1. Passport Issuance: AI accelerates application processing & cross-verification; Blockchain secures tamper-proof issuance history.\n2. Border Control: AI surveillance detects real-time anomalies; Blockchain seals entry/exit logs preventing deliberate alteration.\n3. Identity Verification: AI matches facial/fingerprint biometrics; Blockchain safeguards citizen identity records against theft.",
                'duration_minutes' => 35,
                'sort_order' => 2,
            ]
        );

        $c5sec3 = CourseSection::updateOrCreate(
            ['course_id' => $course5->id, 'title' => 'Module 3: Global Trends, Smart Visas & Implementation Roadmap'],
            ['sort_order' => 3]
        );

        Lesson::updateOrCreate(
            ['section_id' => $c5sec3->id, 'title' => 'Lesson 3.1: Video Lecture - Digital Borders, Smart Visas & AI Pre-Screening'],
            [
                'type' => 'video',
                'content' => 'Analysis of global trends: automated e-Gates, digital-only visas with embedded security, and pre-departure AI risk assessment.',
                'video_url' => 'https://vjs.zencdn.net/v/oceans.mp4',
                'duration_minutes' => 28,
                'sort_order' => 1,
            ]
        );

        // 3. Setup Test Ranks & Organizational Units
        $asi1Rank = Rank::where('code', 'ASI-I')->first();
        $borderDept = OrganizationalUnit::where('code', 'NIS-DEPT-BORDER')->first();
        $mmiaFormation = OrganizationalUnit::where('code', 'NIS-FMT-MMIA')->first();

        // 4. Create Test Officers
        $officerUser1 = User::updateOrCreate(
            ['email' => 'officer12345@nis-da.gov.ng'],
            [
                'uuid' => (string) Str::uuid(),
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );

        $officer1 = Officer::updateOrCreate(
            ['service_number' => '12345'],
            [
                'uuid' => (string) Str::uuid(),
                'user_id' => $officerUser1->id,
                'first_name' => 'Ibrahim',
                'middle_name' => 'Kalu',
                'surname' => 'Musa',
                'rank_id' => $asi1Rank->id,
                'department_id' => $borderDept->id,
                'formation_id' => $mmiaFormation->id,
                'onboarding_source' => 'manual_admin',
                'compliance_status' => 'compliant',
            ]
        );

        // 5. Assign Training Requirement Rules
        TrainingRequirementRule::updateOrCreate(
            ['title' => 'Mandatory AI + Blockchain Integration Training for ASI Ranks'],
            [
                'uuid' => (string) Str::uuid(),
                'rank_id' => $asi1Rank->id,
                'course_id' => $course5->id,
                'requirement_type' => 'mandatory',
                'due_days_after_assignment' => 30,
                'status' => 'active',
                'created_by_user_id' => $adminUser->id,
            ]
        );

        // Execute Rank Assignment Engine for Officer 12345
        $engine = app(RankTrainingAssignmentEngine::class);
        $engine->evaluateAndAssign($officer1, 'rank_rule');
    }
}
