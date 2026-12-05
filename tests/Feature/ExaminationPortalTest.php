<?php

namespace Tests\Feature;

use App\Models\Examination;
use App\Models\Officer;
use App\Models\Rank;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ExaminationPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_officer_can_view_examination_and_submit_answers(): void
    {
        $officerUser = User::factory()->create();
        $rank = Rank::create(['uuid' => (string) Str::uuid(), 'name' => 'Superintendent', 'code' => 'SI', 'level' => 8]);

        $officer = Officer::create([
            'uuid' => (string) Str::uuid(),
            'user_id' => $officerUser->id,
            'service_number' => '12345',
            'first_name' => 'Ibrahim',
            'surname' => 'Musa',
            'rank_id' => $rank->id,
        ]);

        $examination = Examination::create([
            'uuid' => (string) Str::uuid(),
            'exam_code' => 'NIS-EXAM-001',
            'title' => 'Statutory Powers Examination',
            'instructions' => 'Read all questions carefully.',
            'duration_minutes' => 45,
            'pass_mark_percentage' => 70,
            'status' => 'active',
        ]);

        // View Exam
        $response = $this->get('/examinations/' . $examination->uuid);
        $response->assertStatus(200)
            ->assertSee('Statutory Powers Examination')
            ->assertSee('Question 1 of 3');

        // Submit Exam
        $submitResponse = $this->post('/examinations/' . $examination->uuid . '/submit', [
            'q1' => 'A',
            'q2' => 'False',
        ]);

        $submitResponse->assertRedirect('/examinations/' . $examination->uuid . '/result');

        $this->assertDatabaseHas('examination_attempts', [
            'examination_id' => $examination->id,
            'officer_id' => $officer->id,
            'status' => 'submitted',
            'passed' => true,
        ]);
    }
}
