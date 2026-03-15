<?php

namespace Database\Seeders;

use App\Enums\Admin\v1\UserStatus;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate existing data
        DB::table('role_has_permissions')->truncate();
        DB::table('model_has_roles')->truncate();
        DB::table('model_has_permissions')->truncate();
        // Permission::truncate();
        Role::truncate();

        // Grouped permissions by module
        $permissions = [
            'users' => [
                'users.manage_menu',
                'users.read',
                'users.create',
                'users.update',
                'users.soft_delete',
                'users.soft_restore',
                'users.force_delete',
                'users.force_restore',
                'users.activation',
                'users.update_status',
                'users.set_default',
                'users.explore_logs',
            ],
            'authentication' => [
                'authentication.reset_password',
                'authentication.verify_email',
                'authentication.verify_number',
            ],
            'authorization' => [
                'roles' => [
                    'roles.manage_menu',
                    'roles.read',
                    'roles.create',
                    'roles.update',
                    'roles.soft_delete',
                    'roles.soft_restore',
                    'roles.force_delete',
                    'roles.force_restore',
                    'roles.activation',
                    'roles.explore_logs',
                    'roles.update_status',
                    'roles.assign_permissions',
                    'roles.assign_role_to_user',
                    'roles.set_default'
                ],
                'permissions' => [
                    'permissions.manage_menu',
                    'permissions.read',
                    'permissions.create',
                    'permissions.update',
                    'permissions.soft_delete',
                    'permissions.soft_restore',
                    'permissions.force_delete',
                    'permissions.force_restore',
                    'permissions.activation',
                    'permissions.explore_logs',
                    'permissions.update_status',
                    'permissions.assign_roles',
                    'permissions.set_default',
                ],
            ],
            'catalog' => [
                'departments' => [
                    'departments.manage_menu',
                    'departments.read',
                    'departments.create',
                    'departments.update',
                    'departments.soft_delete',
                    'departments.soft_restore',
                    'departments.force_delete',
                    'departments.force_restore',
                    'departments.activation',
                    'departments.update_status',
                    'departments.set_default',
                    'departments.explore_logs',
                ],
                'categories' => [
                    'categories.manage_menu',
                    'categories.read',
                    'categories.create',
                    'categories.update',
                    'categories.soft_delete',
                    'categories.soft_restore',
                    'categories.force_delete',
                    'categories.force_restore',
                    'categories.activation',
                    'categories.update_status',
                    'categories.set_default',
                    'categories.explore_logs',
                ],
                'sub_categories' => [
                    'sub_categories.manage_menu',
                    'sub_categories.read',
                    'sub_categories.create',
                    'sub_categories.update',
                    'sub_categories.soft_delete',
                    'sub_categories.soft_restore',
                    'sub_categories.force_delete',
                    'sub_categories.force_restore',
                    'sub_categories.activation',
                    'sub_categories.update_status',
                    'sub_categories.set_default',
                    'sub_categories.explore_logs',
                ],
                'brands' => [
                    'brands.manage_menu',
                    'brands.read',
                    'brands.create',
                    'brands.update',
                    'brands.soft_delete',
                    'brands.soft_restore',
                    'brands.force_delete',
                    'brands.force_restore',
                    'brands.activation',
                    'brands.update_status',
                    'brands.set_default',
                    'brands.explore_logs',
                ],
                'models' => [
                    'models.manage_menu',
                    'models.read',
                    'models.create',
                    'models.update',
                    'models.soft_delete',
                    'models.soft_restore',
                    'models.force_delete',
                    'models.force_restore',
                    'models.activation',
                    'models.update_status',
                    'models.set_default',
                    'models.explore_logs',
                ],
                'variants' => [
                    'variants.manage_menu',
                    'variants.read',
                    'variants.create',
                    'variants.update',
                    'variants.soft_delete',
                    'variants.soft_restore',
                    'variants.force_delete',
                    'variants.force_restore',
                    'variants.activation',
                    'variants.update_status',
                    'variants.set_default',
                    'variants.explore_logs',
                ],
                'attributes' => [
                    'attributes.manage_menu',
                    'attributes.read',
                    'attributes.create',
                    'attributes.update',
                    'attributes.soft_delete',
                    'attributes.soft_restore',
                    'attributes.force_delete',
                    'attributes.force_restore',
                    'attributes.activation',
                    'attributes.update_status',
                    'attributes.set_default',
                    'attributes.explore_logs',
                ],
            ]
        ];

        // Insert or update permissions
        foreach ($permissions as $module => $perms) {
            if (is_array($perms) && is_array(current($perms))) {
                // Case: module has submodules (e.g. catalog -> departments)
                foreach ($perms as $subModule => $subPerms) {
                    foreach ($subPerms as $perm) {
                        Permission::updateOrCreate(
                            ['name' => $perm],
                            [
                                'title'           => ucfirst(str_ireplace('_', ' ', explode('.', $perm)[1])),
                                'guard_name'      => 'api',
                                'module_name'     => $module,
                                'sub_module_name' => $subModule,
                            ]
                        );
                    }
                }
            } else {
                // Case: module has direct permissions (e.g. users, authentication)
                foreach ($perms as $perm) {
                    Permission::updateOrCreate(
                        ['name' => $perm],
                        [
                            'title'           => ucfirst(str_ireplace('_', ' ', explode('.', $perm)[1])),
                            'guard_name'      => 'api',
                            'module_name'     => $module,
                            'sub_module_name' => null,
                        ]
                    );
                }
            }
        }

        // Create or update admin role
        $adminRole = Role::updateOrCreate(
            ['name' => 'super-admin', 'guard_name' => 'api'],
            ['title' => 'Super Admin', 'super_admin' => true]
        );

        // Assign all permissions to admin
        $adminRole->givePermissionTo(Permission::all());

        // Assign to first user if exists
        $user = User::first();
        if ($user) {
            DB::table('model_has_roles')->updateOrInsert(
                ['role_id' => $adminRole->id, 'model_type' => User::class, 'model_id' => $user->id],
                ['role_id' => $adminRole->id, 'model_type' => User::class, 'model_id' => $user->id]
            );
        }

        // Create or update super-admin user
        $uniqueEmail = 'superadmin@wisewheels.com';

        // Create or update the super admin user
        $user = User::updateOrCreate(
            ['email' => $uniqueEmail],
            [
                'name' => 'Super Admin',
                'ulid' => (string) Str::ulid(),
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => UserStatus::VERIFIED->value,
            ]
        );

        // Assign role if the user wasn't assigned yet
        if (!$user->hasRole($adminRole)) {
            $user->assignRole($adminRole);
        }

        // Create and display token
        $token = $user->createToken('super-admin-token')->plainTextToken;

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
