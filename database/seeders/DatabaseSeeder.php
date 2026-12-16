<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Client;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{


    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            PermissionTableSeeder::class,
            CreateAdminUserSeeder::class,
        ]);

        $client = Client::factory(50)->create();
        $category = Category::factory(10)->create();
        Product::factory(25)->recycle($category)->create();
        Order::factory(100)->recycle($client)->create();
    }
}
