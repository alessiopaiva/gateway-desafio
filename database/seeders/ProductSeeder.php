<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Notebook',
            'amount' => 350000
        ]);

        Product::create([
            'name' => 'Mouse Gamer',
            'amount' => 15000
        ]);
    }
}