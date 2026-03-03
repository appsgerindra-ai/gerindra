<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DewanRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create council/dewan permissions
        $permissions = [
            'council.view_own',        // View own profile
            'council.edit_own',        // Edit own profile
            'council.activity_create', // Create own activities
            'council.activity_edit',   // Edit own activities
            'council.activity_delete', // Delete own activities
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create dewan role with limited permissions
        $dewan = Role::firstOrCreate(['name' => 'dewan']);
        $dewan->syncPermissions($permissions);

        // Also give super-admin and admin full council access
        $adminPermissions = [
            'council.view_own',
            'council.edit_own',
            'council.activity_create',
            'council.activity_edit',
            'council.activity_delete',
        ];

        $superAdmin = Role::findByName('super-admin');
        if ($superAdmin) {
            $superAdmin->givePermissionTo($adminPermissions);
        }

        $admin = Role::findByName('admin');
        if ($admin) {
            $admin->givePermissionTo($adminPermissions);
        }
    }
}
