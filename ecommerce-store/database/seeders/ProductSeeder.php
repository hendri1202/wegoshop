<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Product::create([
            'name' => 'Product 1',
            'description' => 'This is a description for product 1.',
            'price' => 10.99,
            'image' => 'https://via.placeholder.com/150',
        ]);

        \App\Models\Product::create([
            'name' => 'Product 2',
            'description' => 'This is a description for product 2.',
            'price' => 19.99,
            'image' => 'https://via.placeholder.com/150',
        ]);

        \App\Models\Product::create([
            'name' => 'Product 3',
            'description' => 'This is a description for product 3.',
            'price' => 29.99,
            'image' => 'https://via.placeholder.com/150',
        ]);
    }
}
