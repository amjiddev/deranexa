<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Define all permissions ────────────────────────────
        $permissions = [
            // Dashboard
            'view_dashboard',

            // Services
            'manage_services', 'create_services', 'edit_services', 'delete_services',

            // Portfolio
            'manage_portfolio', 'create_portfolio', 'edit_portfolio', 'delete_portfolio',

            // Blog
            'manage_blog', 'create_blog', 'edit_blog', 'delete_blog',

            // Testimonials
            'manage_testimonials', 'create_testimonials', 'edit_testimonials', 'delete_testimonials',

            // Team
            'manage_team', 'create_team', 'edit_team', 'delete_team',

            // KPI
            'manage_kpi', 'create_kpi', 'edit_kpi', 'delete_kpi',

            // Brands
            'manage_brands', 'create_brands', 'edit_brands', 'delete_brands',

            // Case Studies
            'manage_case_studies', 'create_case_studies', 'edit_case_studies', 'delete_case_studies',

            // Inquiries & Submissions
            'manage_inquiries', 'view_inquiries',

            // Page Management (separate from system settings)
            'manage_pages', 'edit_pages',

            // System Settings (general, privacy, terms, disclaimer, etc.)
            'manage_settings', 'edit_settings',

            // Users
            'manage_users', 'create_users', 'edit_users', 'delete_users',

            // Roles & Permissions
            'manage_roles', 'create_roles', 'edit_roles', 'delete_roles',
            'manage_permissions', 'create_permissions', 'edit_permissions', 'delete_permissions',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // ── Create roles with permission sets ─────────────────

        // Super Admin — wildcard via Gate::before, but also assign all explicitly
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions($permissions);

        // Admin — everything except role/permission management
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions(array_filter($permissions, fn ($p) =>
            ! in_array($p, ['manage_roles', 'create_roles', 'edit_roles', 'delete_roles',
                             'manage_permissions', 'create_permissions', 'edit_permissions', 'delete_permissions'])
        ));

        // Manager — content management, no user or settings management
        $manager = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $manager->syncPermissions([
            'view_dashboard',
            'manage_services', 'create_services', 'edit_services', 'delete_services',
            'manage_portfolio', 'create_portfolio', 'edit_portfolio', 'delete_portfolio',
            'manage_blog', 'create_blog', 'edit_blog', 'delete_blog',
            'manage_testimonials', 'create_testimonials', 'edit_testimonials', 'delete_testimonials',
            'manage_team', 'create_team', 'edit_team', 'delete_team',
            'manage_kpi', 'create_kpi', 'edit_kpi', 'delete_kpi',
            'manage_brands', 'create_brands', 'edit_brands', 'delete_brands',
            'manage_case_studies', 'create_case_studies', 'edit_case_studies', 'delete_case_studies',
            'manage_pages',  // Can manage pages
            'view_inquiries',
        ]);

        // Editor — create and edit, no delete
        // Editor — can manage content pages only (not system settings)
        $editor = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);
        $editor->syncPermissions([
            'view_dashboard',
            'manage_pages',  // Can edit pages (Landing, About, etc.) but not Settings
        ]);

        // Viewer — read-only
        $viewer = Role::firstOrCreate(['name' => 'viewer', 'guard_name' => 'web']);
        $viewer->syncPermissions([
            'view_dashboard',
            'view_inquiries',
        ]);

        // ── Seed users ────────────────────────────────────────

        // Super Admin
        $superAdminUser = User::updateOrCreate(
            ['email' => 'admin@deranexa.com'],
            [
                'name'              => 'Super Admin',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );
        $superAdminUser->syncRoles('super_admin');

        // Admin
        $adminUser = User::updateOrCreate(
            ['email' => 'manager@deranexa.com'],
            [
                'name'              => 'DeraNexa Admin',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );
        $adminUser->syncRoles('admin');

        // Manager demo
        $managerUser = User::updateOrCreate(
            ['email' => 'content@deranexa.com'],
            [
                'name'              => 'Content Manager',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );
        $managerUser->syncRoles('manager');

        // Editor demo
        $editorUser = User::updateOrCreate(
            ['email' => 'editor@deranexa.com'],
            [
                'name'              => 'Content Editor',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );
        $editorUser->syncRoles('editor');

        // Viewer demo
        $viewerUser = User::updateOrCreate(
            ['email' => 'viewer@deranexa.com'],
            [
                'name'              => 'Viewer Account',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );
        $viewerUser->syncRoles('viewer');

        $this->command->info('✓ Roles and permissions seeded.');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['super_admin', 'admin@deranexa.com',   'password'],
                ['admin',       'manager@deranexa.com', 'password'],
                ['manager',     'content@deranexa.com', 'password'],
                ['editor',      'editor@deranexa.com',  'password'],
                ['viewer',      'viewer@deranexa.com',  'password'],
            ]
        );
    }
}
