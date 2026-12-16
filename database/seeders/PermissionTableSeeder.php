<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionTableSeeder extends Seeder
{
    /**
    * Run the database seeds.
    *
    * @return void
    */
    public function run()
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Schema::disableForeignKeyConstraints();
        Permission::truncate();
        Schema::enableForeignKeyConstraints();

        $permissions =
            [
                'create_users',
                'read_users',
                'update_users',
                'delete_users',

                'create_roles',
                'read_roles',
                'update_roles',
                'delete_roles',

                'create_categories',
                'read_categories',
                'update_categories',
                'delete_categories',

                'create_products',
                'read_products',
                'update_products',
                'delete_products',

                'create_clients',
                'read_clients',
                'update_clients',
                'delete_clients',

                'create_orders',
                'read_orders',
                'update_orders',
                'delete_orders',

            ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
    }
}
