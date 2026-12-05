<?php

namespace Database\Seeders;

use App\Models\OrganizationalUnit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrganizationalUnitSeeder extends Seeder
{
    public function run(): void
    {
        $hq = OrganizationalUnit::updateOrCreate(
            ['code' => 'NIS-SHQ'],
            ['uuid' => (string) Str::uuid(), 'name' => 'Service Headquarters', 'type' => 'zone', 'status' => 'active']
        );

        $zoneA = OrganizationalUnit::updateOrCreate(
            ['code' => 'NIS-ZONE-A'],
            ['uuid' => (string) Str::uuid(), 'name' => 'Zone A (Lagos)', 'type' => 'zone', 'parent_id' => $hq->id, 'status' => 'active']
        );

        $lagosCommand = OrganizationalUnit::updateOrCreate(
            ['code' => 'NIS-CMD-LAGOS'],
            ['uuid' => (string) Str::uuid(), 'name' => 'Lagos State Command', 'type' => 'command', 'parent_id' => $zoneA->id, 'status' => 'active']
        );

        $mmiaFormation = OrganizationalUnit::updateOrCreate(
            ['code' => 'NIS-FMT-MMIA'],
            ['uuid' => (string) Str::uuid(), 'name' => 'Murtala Muhammed International Airport Formation', 'type' => 'formation', 'parent_id' => $lagosCommand->id, 'status' => 'active']
        );

        $borderDept = OrganizationalUnit::updateOrCreate(
            ['code' => 'NIS-DEPT-BORDER'],
            ['uuid' => (string) Str::uuid(), 'name' => 'Border Management Department', 'type' => 'department', 'parent_id' => $mmiaFormation->id, 'status' => 'active']
        );

        $clearanceUnit = OrganizationalUnit::updateOrCreate(
            ['code' => 'NIS-UNIT-CLR'],
            ['uuid' => (string) Str::uuid(), 'name' => 'Passenger Clearance Unit', 'type' => 'unit', 'parent_id' => $borderDept->id, 'status' => 'active']
        );
    }
}
