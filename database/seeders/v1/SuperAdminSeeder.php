<?php

namespace Database\Seeders\v1;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Enums\Admin\v1\UserRole;
use App\Enums\Admin\v1\UserStatus;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create the role if not exists
        $role = Role::firstOrCreate([
            'name' => 'super-admin',
            'guard_name' => 'api', // or 'web' based on your guard
        ]);

         // Generate a unique email using ULID or timestamp
        $uniqueEmail = 'superadmin@wisewheels.com';

            // Create the super admin user with a unique email
            $user = User::create([
                'name' => 'Super Admin',
                'email' => $uniqueEmail,
                'ulid' => (string) Str::ulid(),
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                // 'role' => UserRole::SUPER_ADMIN->value,
                'status' => 1,
            ]);

            // Assign role
            $user->assignRole($role);

            // Create and display token
            $token = $user->createToken('super-admin-token')->plainTextToken;

            echo "\nSuper Admin token:\n\n";
            echo "Bearer $token\n\n";
    }
}

