<?php

namespace Tests\Feature;

use App\Models\Officer;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RankSeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateSuperAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_superadmin_artisan_command(): void
    {
        $this->seed([
            RoleAndPermissionSeeder::class,
            RankSeeder::class,
        ]);

        $this->artisan('nis:create-superadmin', [
            '--email' => 'testsuperadmin@nis-da.gov.ng',
            '--password' => 'SecurePass123!',
            '--service-number' => '000999',
            '--first-name' => 'Test',
            '--surname' => 'Admin',
        ])->assertExitCode(0);

        $user = User::where('email', 'testsuperadmin@nis-da.gov.ng')->first();
        $this->assertNotNull($user);

        $officer = Officer::where('service_number', '000999')->first();
        $this->assertNotNull($officer);
        $this->assertEquals('Test Admin', $officer->full_name);

        $superRole = Role::where('name', 'super_administrator')->first();
        $this->assertTrue($user->roles()->where('roles.id', $superRole->id)->exists());
    }
}
