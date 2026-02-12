<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * This seeder is idempotent - it can be run multiple times without errors.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Create or find roles
            $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
            $this->command->info('✓ Super Admin role ensured');

            // Create or find permissions
            $permissions = [
                // Users management
                'users.create',
                'users.edit',
                'users.delete',
                'users.view',
                
                // Roles management
                'roles.create',
                'roles.edit',
                'roles.delete',
                'roles.view',
                
                // Schools management
                'schools.create',
                'schools.edit',
                'schools.delete',
                'schools.view',
                
                // Students management
                'students.create',
                'students.edit',
                'students.delete',
                'students.view',
                
                // Submissions management
                'submissions.create',
                'submissions.edit',
                'submissions.delete',
                'submissions.view',
                
                // Tabs Visibility Permissions
                'submissions.tabs.re-interview',
                'submissions.tabs.waiting',
                'submissions.tabs.interview',
                'submissions.tabs.review',
                'submissions.tabs.accreditation',
                'submissions.tabs.accepted',
                'submissions.tabs.rejected',

                // Moving/Status Update Permissions
                'submissions.move.re-interview',
                'submissions.move.waiting',
                'submissions.move.interview',
                'submissions.move.review',
                'submissions.move.accreditation',
                'submissions.move.accepted',
                'submissions.move.rejected',
                
                // Grades (Semesters) management
                'grades.create',
                'grades.edit',
                'grades.delete',
                'grades.view',

                // Settings management
                'settings.view',
                'settings.edit',

                // Instructions management
                'instructions.view',
                'instructions.edit',

                // Reports
                'reports.view',
                'reports.export',
            ];

            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission]);
            }

            // Clean up old redundant permissions if they exist
            Permission::whereIn('name', [
                'submissions.status.re-interview',
                'submissions.status.waiting',
                'submissions.status.interview',
                'submissions.status.review',
                'submissions.status.accepted',
                'submissions.status.rejected',
            ])->delete();

            $this->command->info('✓ All permissions ensured and cleaned');

            // Assign all permissions to Super Admin
            $superAdminRole->syncPermissions(Permission::all());
            $this->command->info('✓ Super Admin permissions synced');

            $this->command->info('✓ RoleSeeder completed successfully!');
        });
    }
}
