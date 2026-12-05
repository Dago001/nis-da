<?php

namespace Tests\Feature;

use App\Domain\Officer\ValueObjects\ServiceNumber;
use App\Domain\Training\Engine\RankTrainingAssignmentEngine;
use App\Models\Course;
use App\Models\CourseAssignment;
use App\Models\CourseCategory;
use App\Models\Officer;
use App\Models\Rank;
use App\Models\TrainingRequirementRule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class RankTrainingAssignmentEngineTest extends TestCase
{
    use RefreshDatabase;

    public function test_rank_based_automatic_course_assignment(): void
    {
        $admin = User::factory()->create();
        $instructor = User::factory()->create();
        $rankASI = Rank::create(['uuid' => (string) Str::uuid(), 'name' => 'Assistant Superintendent I', 'code' => 'ASI-I', 'level' => 10]);
        $rankDSI = Rank::create(['uuid' => (string) Str::uuid(), 'name' => 'Deputy Superintendent', 'code' => 'DSI', 'level' => 9]);

        $category = CourseCategory::create(['name' => 'Security', 'slug' => 'security']);
        $course = Course::create([
            'uuid' => (string) Str::uuid(),
            'course_code' => 'NIS-SEC-101',
            'title' => 'Immigration Security Fundamentals',
            'slug' => 'immigration-security-fundamentals',
            'primary_instructor_id' => $instructor->id,
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        // Rule: Mandatory for ASI-I rank
        TrainingRequirementRule::create([
            'uuid' => (string) Str::uuid(),
            'title' => 'ASI-I Mandatory Security Training',
            'rank_id' => $rankASI->id,
            'course_id' => $course->id,
            'requirement_type' => 'mandatory',
            'due_days_after_assignment' => 30,
            'status' => 'active',
            'created_by_user_id' => $admin->id,
        ]);

        $officerUser = User::factory()->create();
        $officer = Officer::create([
            'uuid' => (string) Str::uuid(),
            'user_id' => $officerUser->id,
            'service_number' => '98765',
            'first_name' => 'Tunde',
            'surname' => 'Ade',
            'rank_id' => $rankASI->id,
        ]);

        $engine = app(RankTrainingAssignmentEngine::class);
        $assignments = $engine->evaluateAndAssign($officer, 'rank_rule');

        $this->assertCount(1, $assignments);
        $this->assertDatabaseHas('course_assignments', [
            'officer_id' => $officer->id,
            'course_id' => $course->id,
            'requirement_type' => 'mandatory',
            'status' => 'not_started',
        ]);
    }
}
