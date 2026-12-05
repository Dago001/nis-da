<?php

namespace App\Console\Commands;

use App\Domain\Officer\ValueObjects\ServiceNumber;
use App\Models\Officer;
use App\Models\Rank;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use InvalidArgumentException;

class CreateSuperAdminCommand extends Command
{
    protected $signature = 'nis:create-superadmin 
                            {--email=admin@nis-da.gov.ng : Email address of the Superadmin}
                            {--password=SuperAdmin@2026! : Secure password}
                            {--service-number=000001 : Numeric Service Number}
                            {--first-name=Super : First Name}
                            {--surname=Administrator : Surname}';

    protected $description = 'Create a Super Administrator account for NIS Digital Academy';

    public function handle(): int
    {
        $email = $this->option('email');
        $password = $this->option('password');
        $rawSn = $this->option('service-number');
        $firstName = $this->option('first-name');
        $surname = $this->option('surname');

        try {
            $serviceNumber = new ServiceNumber($rawSn);
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage());
            return Command::FAILURE;
        }

        DB::beginTransaction();
        try {
            // Get or create User
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'uuid' => (string) Str::uuid(),
                    'password' => Hash::make($password),
                    'status' => 'active',
                ]
            );

            // Get CGI or highest rank
            $rank = Rank::where('code', 'CGI')->first() ?? Rank::orderBy('level', 'asc')->first();

            // Create Officer Profile
            $officer = Officer::updateOrCreate(
                ['service_number' => $serviceNumber->getValue()],
                [
                    'uuid' => (string) Str::uuid(),
                    'user_id' => $user->id,
                    'first_name' => $firstName,
                    'surname' => $surname,
                    'rank_id' => $rank ? $rank->id : 1,
                    'onboarding_source' => 'manual_admin',
                    'compliance_status' => 'compliant',
                ]
            );

            // Assign Super Administrator Role
            $superRole = Role::where('name', 'super_administrator')->first();
            if ($superRole) {
                DB::table('role_user')->updateOrInsert([
                    'user_id' => $user->id,
                    'role_id' => $superRole->id,
                ]);
            }

            DB::commit();

            $this->info("==========================================");
            $this->info("SUPERADMIN ACCOUNT CREATED SUCCESSFULLY!");
            $this->info("==========================================");
            $this->line("Email:          {$email}");
            $this->line("Password:       {$password}");
            $this->line("Service Number: {$serviceNumber->getValue()}");
            $this->line("Role:           Super Administrator");
            $this->line("Rank:           " . ($rank ? $rank->name : 'N/A'));
            $this->info("==========================================");

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error("Failed to create superadmin: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
