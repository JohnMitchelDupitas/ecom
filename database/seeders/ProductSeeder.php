<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
 use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       

        Product::create(['name' => 'Laptop', 'stock' => 10, 'price' => 999.99]);
        Product::create(['name' => 'Headphones', 'stock' => 5, 'price' => 89.99]);
        Product::create(['name' => 'Keyboard', 'stock' => 8, 'price' => 49.99]);

    }
}
