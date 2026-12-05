<?php

namespace Tests\Feature;

use Database\Seeders\OrganizationalUnitSeeder;
use Database\Seeders\RankSeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\TestDevelopmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalsIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            RoleAndPermissionSeeder::class,
            RankSeeder::class,
            OrganizationalUnitSeeder::class,
            TestDevelopmentSeeder::class,
        ]);
    }

    public function test_superadmin_portal_routes_render_successfully(): void
    {
        $this->get('/admin/dashboard')->assertStatus(200)->assertSee('Superadmin');
        $this->get('/admin/officers')->assertStatus(200)->assertSee('Officer Personnel Directory');
        $this->get('/admin/training-rules')->assertStatus(200)->assertSee('Rank-to-Course Training Requirement Matrix');
        $this->get('/admin/audit-logs')->assertStatus(200)->assertSee('System Audit Trail');
    }

    public function test_teacher_instructor_portal_routes_render_successfully(): void
    {
        $this->get('/instructor/dashboard')->assertStatus(200)->assertSee('Instructor Command Center');
        $this->get('/instructor/courses/create')->assertStatus(200)->assertSee('Author');
        $this->get('/instructor/grading')->assertStatus(200)->assertSee('Examiner Candidate Grading Queue');
    }

    public function test_student_learner_portal_routes_render_successfully(): void
    {
        $this->get('/dashboard')->assertStatus(200)->assertSee('My Required Training');
        $this->get('/catalogue')->assertStatus(200)->assertSee('Course Catalogue');
        $this->get('/my-certificates')->assertStatus(200)->assertSee('My Issued Digital Certificates');
        $this->get('/my-examinations')->assertStatus(200)->assertSee('Formal Examinations Directory');
    }
}
