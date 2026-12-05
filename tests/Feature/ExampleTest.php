<?php

namespace Tests\Feature;

use Database\Seeders\OrganizationalUnitSeeder;
use Database\Seeders\RankSeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\TestDevelopmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed([
            RoleAndPermissionSeeder::class,
            RankSeeder::class,
            OrganizationalUnitSeeder::class,
            TestDevelopmentSeeder::class,
        ]);

        $response = $this->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('NIS Digital Academy');
        $response->assertSee('My Required Training');
    }
}
