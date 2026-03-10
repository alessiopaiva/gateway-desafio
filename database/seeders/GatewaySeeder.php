<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gateway;

class GatewaySeeder extends Seeder
{
    public function run()
    {
        Gateway::create([
            'name' => 'gateway1',
            'is_active' => true,
            'priority' => 1
        ]);

        Gateway::create([
            'name' => 'gateway2',
            'is_active' => true,
            'priority' => 2
        ]);
    }
}