<?php

namespace Tests\Feature;

use App\Domain\Certificate\Services\CertificateGenerationService;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Officer;
use App\Models\Rank;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CertificateVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_certificate_issuance_and_token_generation(): void
    {
        $instructor = User::factory()->create();
        $rank = Rank::create(['uuid' => (string) Str::uuid(), 'name' => 'Superintendent', 'code' => 'SI', 'level' => 8]);
        $category = CourseCategory::create(['name' => 'Border', 'slug' => 'border']);

        $course = Course::create([
            'uuid' => (string) Str::uuid(),
            'course_code' => 'NIS-BRD-201',
            'title' => 'Advanced Border Management',
            'slug' => 'advanced-border-management',
            'primary_instructor_id' => $instructor->id,
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $officerUser = User::factory()->create();
        $officer = Officer::create([
            'uuid' => (string) Str::uuid(),
            'user_id' => $officerUser->id,
            'service_number' => '45678',
            'first_name' => 'Aminu',
            'surname' => 'Bello',
            'rank_id' => $rank->id,
        ]);

        $service = app(CertificateGenerationService::class);
        $certificate = $service->issueForCourse($officer, $course);

        $this->assertNotNull($certificate->verification_token);
        $this->assertEquals('valid', $certificate->status);
        $this->assertStringStartsWith('NIS-CERT-', $certificate->certificate_number);

        $this->assertDatabaseHas('certificates', [
            'officer_id' => $officer->id,
            'course_id' => $course->id,
            'verification_token' => $certificate->verification_token,
            'status' => 'valid',
        ]);
    }
}
