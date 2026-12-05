<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'super_administrator' => 'Super Administrator',
            'system_administrator' => 'System Administrator',
            'training_administrator' => 'Training Administrator',
            'training_coordinator' => 'Training Coordinator',
            'instructor' => 'Instructor',
            'assistant_instructor' => 'Assistant Instructor',
            'examiner' => 'Examiner',
            'learner_officer' => 'Learner / Officer',
            'compliance_officer' => 'Compliance Officer',
            'content_moderator' => 'Content Moderator',
            'management_viewer' => 'Management Viewer',
            'finance_officer' => 'Finance Officer',
        ];

        foreach ($roles as $name => $displayName) {
            DB::table('roles')->updateOrInsert(
                ['name' => $name],
                ['display_name' => $displayName, 'is_system' => true, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        $permissions = [
            'users.view', 'users.create', 'users.update', 'users.suspend',
            'roles.view', 'roles.create', 'roles.update', 'roles.delete',
            'courses.view', 'courses.create', 'courses.update', 'courses.delete', 'courses.publish', 'courses.approve',
            'lessons.create', 'lessons.update', 'lessons.delete',
            'enrollments.view', 'enrollments.create', 'enrollments.cancel',
            'assessments.create', 'assessments.update', 'assessments.grade',
            'examinations.create', 'examinations.manage', 'examinations.grade',
            'certificates.issue', 'certificates.revoke', 'certificates.verify',
            'reports.view', 'reports.export',
            'training_rules.view', 'training_rules.create', 'training_rules.update', 'training_rules.delete',
            'audit_logs.view', 'system_settings.manage'
        ];

        foreach ($permissions as $perm) {
            $parts = explode('.', $perm);
            DB::table('permissions')->updateOrInsert(
                ['name' => $perm],
                ['module' => $parts[0], 'display_name' => str_replace('_', ' ', ucfirst($perm)), 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
