<?php

namespace Database\Seeders;

use App\Models\User;
use BezhanSalleh\FilamentShield\Support\Utils;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ShieldSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create super_admin role
        $superAdmin = Role::firstOrCreate(
            ['name' => 'super_admin', 'guard_name' => 'web']
        );

        // Create panel_user role
        Role::firstOrCreate(
            ['name' => 'panel_user', 'guard_name' => 'web']
        );

        // Resource permissions
        $resources = [
            'county', 'category', 'attraction', 'business',
            'event', 'accommodation', 'article', 'institution',
            'service', 'review',
        ];

        $actions = ['view_any', 'view', 'create', 'update', 'delete', 'restore', 'force_delete'];

        foreach ($resources as $resource) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => "{$action}_{$resource}",
                    'guard_name' => 'web',
                ]);
            }
        }

        // Give super_admin all permissions
        $superAdmin->syncPermissions(Permission::all());

        // Assign super_admin to the admin user
        $admin = User::where('email', 'admin@pwani.ve.ke')->first();
        if ($admin) {
            $admin->assignRole('super_admin');
        }
    }
}
