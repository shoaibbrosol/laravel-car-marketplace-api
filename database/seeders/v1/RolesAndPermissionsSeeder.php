<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cached permissions and roles
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define modules and actions
        $modules = [
            'categories', 
            'subcategories', 
            'users',
            'brands',
        ];
        
        $actions = [
            'create', 
            'view', 
            'update', 
            'delete',
            'view_any',
            'restore',
            'force_delete',
        ];

        // Create permissions
        $permissions = collect();

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $permissions->push(
                    Permission::firstOrCreate([
                        'name' => "{$module}.{$action}",
                        'guard_name' => 'api',
                    ])
                );
            }
        }

        // Define static roles
        $roleNames = [
            'super admin',
            'admin',
            'manager',
            'dealer',
            'customer',
            'user',
        ];

        $roles = [];

        foreach ($roleNames as $roleName) {
            $roles[$roleName] = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'api',
            ]);
        }

        // Assign all permissions to super admin
        if (isset($roles['super admin'])) {
            $roles['super admin']->syncPermissions(Permission::all());
        }

        // Assign specific permissions to admin
        if (isset($roles['admin'])) {
            $adminPermissions = Permission::whereIn('name', [
                'categories.create',
                'categories.read',
                'categories.update',
                'subcategories.read',
            ])->get();

            $roles['admin']->syncPermissions($adminPermissions);
        }

        // You can optionally assign other permissions to other roles here
    }
}