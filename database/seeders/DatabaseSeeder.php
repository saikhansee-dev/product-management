<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $categories = ['Electronics', 'Clothing', 'Books', 'Home & Garden', 'Sports'];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }

        $products = [
            ['category_id' => 1, 'name' => 'Laptop Pro 15',      'description' => 'High performance laptop.',     'price' => 1299.99, 'stock' => 25, 'enabled' => true],
            ['category_id' => 1, 'name' => 'Wireless Earbuds',   'description' => 'Noise cancelling earbuds.',    'price' => 89.99,   'stock' => 50, 'enabled' => true],
            ['category_id' => 2, 'name' => 'Running Jacket',     'description' => 'Lightweight running jacket.',  'price' => 59.99,   'stock' => 30, 'enabled' => true],
            ['category_id' => 3, 'name' => 'Clean Code',         'description' => 'By Robert C. Martin.',         'price' => 34.99,   'stock' => 100, 'enabled' => true],
            ['category_id' => 4, 'name' => 'Garden Hose 50ft',   'description' => 'Expandable garden hose.',      'price' => 24.99,   'stock' => 0,  'enabled' => false],
        ];

        foreach ($products as $data) {
            Product::create($data);
        }
    }
}
