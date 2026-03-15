<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\v1\ModuleSeeder;
use Database\Seeders\v1\SubscriptionPlanSeeder;
use Database\Seeders\v1\SubscriptionProductSeeder;
use Database\Seeders\v1\SubscriptionSeeder;
use Database\Seeders\v1\{
    Inspection_group,
    Inspection_sub_group,
    Inspection_sction,
    Inspector_sub_group,
    Inspection_field,
    Inspection_field_option
};
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

final class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        //  $this->call([
        //     RolesAndPermissionsSeeder::class
        // ]);

         return;

        // Create the role if not exists

        $this->call([
//             v1\DepartmentSeeder::class,
//             ImportSeeder::class,
//             PermissionsSeeder::class,
//             RolesAndPermissionsSeeder::class,
//            v1\FaqSeeder::class,
//            \Database\Seeders\v1\BankSeeder::class,
//            \Database\Seeders\v1\PaymentGatewaySeeder::class,
//            LocationSeeder::class,
//             v1\DescriptionTipSeeder::class,
//            \Database\Seeders\v1\Inspection_group::class,
//            \Database\Seeders\v1\Inspection_sub_group::class,
//            \Database\Seeders\v1\Inspection_sction::class,
//            \Database\Seeders\v1\Inspector_sub_group::class,
           \Database\Seeders\v1\Inspection_field::class,
//            \Database\Seeders\v1\Inspection_field_option::class,
            //SubscriptionProductSeeder::class,
            //SubscriptionPlanSeeder::class,
            //ModuleSeeder::class,
        ]);
    }
}
