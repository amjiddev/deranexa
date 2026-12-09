<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AttendancePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        // Create attendance permissions
        $permissions = [
            'manage_attendance',
            'view_own_attendance',
            'view_team_attendance',
            'view_all_attendance',
            'approve_attendance',
            'edit_attendance',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign permissions to roles
        if ($superAdminRole = Role::where('name', 'super_admin')->first()) {
            // Super Admin gets ALL permissions, not just attendance ones
            $superAdminRole->syncPermissions(Permission::all());
        }

        if ($adminRole = Role::where('name', 'admin')->first()) {
            $adminRole->syncPermissions([
                'view_all_attendance',
                'approve_attendance',
            ]);
        }

        if ($managerRole = Role::where('name', 'manager')->first()) {
            $managerRole->syncPermissions([
                'view_team_attendance',
                'approve_attendance',
            ]);
        }

        if ($editorRole = Role::where('name', 'editor')->first()) {
            $editorRole->syncPermissions(['view_own_attendance']);
        }

        if ($viewerRole = Role::where('name', 'viewer')->first()) {
            $viewerRole->syncPermissions(['view_own_attendance']);
        }
    }
}
