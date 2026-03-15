<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'catalog' => [
                'options' => [
                    'options.manage_menu',
                    'options.read',
                    'options.create',
                    'options.activation',
                    'options.set_default',
                    'options.update',
                    'options.soft_delete',
                    'options.force_delete',
                    'options.restore',
                    'options.soft_restore',
                    'options.confirm_delete',
                ],
                'makes' => [
                    'makes.manage_menu',
                    'makes.read',
                    'makes.create',
                    'makes.activation',
                    'makes.set_default',
                    'makes.update',
                    'makes.soft_delete',
                    'makes.force_delete',
                    'makes.restore',
                    'makes.soft_restore'
                ]
            ],
            'payments' => [
                'banks' => [
                    'banks.manage_menu',
                    'banks.read',
                    'banks.create',
                    'banks.activation',
                    'banks.set_default',
                    'banks.update',
                    'banks.soft_delete',
                    'banks.force_delete',
                    'banks.restore',
                    'banks.soft_restore',
                ],
                'subscriptions' => [
                    'subscriptions.manage_menu',
                    'subscriptions.read',
                    'subscriptions.create',
                    'subscriptions.activation',
                    'subscriptions.set_default',
                    'subscriptions.update',
                    'subscriptions.soft_delete',
                    'subscriptions.force_delete',
                    'subscriptions.restore',
                    'subscriptions.soft_restore',
                ],
                'promotions' => [
                    'promotions.manage_menu',
                    'promotions.read',
                    'promotions.create',
                    'promotions.activation',
                    'promotions.set_default',
                    'promotions.update',
                    'promotions.soft_delete',
                    'promotions.force_delete',
                    'promotions.restore',
                    'promotions.soft_restore',
                ],
                'auction_payments' => [
                    'auction_payments.manage_menu',
                    'auction_payments.read',
                    'auction_payments.change_order_status',
                    'auction_payments.change_payment_status',
                    'auction_payments.send_mail',
                    'auction_payments.download',
                    'auction_payments.process_payment'
                ],
                'quota_payments' => [
                    'quota_payments.manage_menu',
                    'quota_payments.read',
                    'quota_payments.assign_quota',
                    'quota_payments.update_payment'
                ],
            ],
            'ads_management' => [
                'ads_management.manage_menu',
                'ads_management.read',
                'ads_management.create',
                'ads_management.update',
                'ads_management.soft_delete',
                'ads_management.soft_restore',
                'ads_management.force_delete',
                'ads_management.force_restore',
                'ads_management.activation',
                'ads_management.update_status',
                'ads_management.set_default',
                'ads_management.explore_logs',
            ]
        ];

        foreach ($permissions as $module => $perms) {
            if (is_array($perms) && is_array(current($perms))) {
                // Case: module has submodules (e.g. catalog -> options, makes)
                foreach ($perms as $subModule => $subPerms) {
                    foreach ($subPerms as $perm) {
                        Permission::updateOrCreate([
                            'name'            => $perm,
                        ], [
                            'title'           => ucfirst(str_ireplace('_', ' ', explode('.', $perm)[1])),
                            'guard_name'      => 'api',
                            'module_name'     => $module,
                            'sub_module_name' => $subModule,
                        ]);
                    }
                }
            } else {
                // Case: module has direct permissions (e.g. ads_management, payments)
                foreach ($perms as $perm) {
                    Permission::updateOrCreate([
                        'name'            => $perm,
                    ], [
                        'title'           => ucfirst(str_ireplace('_', ' ', explode('.', $perm)[1])),
                        'guard_name'      => 'api',
                        'module_name'     => $module,
                        'sub_module_name' => null,
                    ]);
                }
            }
        }
    }
}
