<?php

namespace Database\Seeders;

use App\Models\WakalaProvider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WakalaProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        WakalaProvider::create(['name' => 'M-Pesa', 'agent_number' => '123456', 'current_float' => 500000, 'current_cash' => 200000]);
        WakalaProvider::create(['name' => 'Mixx by Yas', 'agent_number' => '654321', 'current_float' => 300000, 'current_cash' => 150000]);
        WakalaProvider::create(['name' => 'Halo Pesa', 'agent_number' => '654321', 'current_float' => 300000, 'current_cash' => 150000]);
        WakalaProvider::create(['name' => 'Airtel Money', 'agent_number' => '789101', 'current_float' => 200000, 'current_cash' => 100000]);
        WakalaProvider::create(['name' => 'T-Pesa', 'agent_number' => '123456', 'current_float' => 500000, 'current_cash' => 200000]);

        WakalaProvider::create(['name' => 'NMB', 'agent_number' => '633321', 'current_float' => 400000, 'current_cash' => 200000]);
        WakalaProvider::create(['name' => 'CRDB', 'agent_number' => '456356', 'current_float' => 600000, 'current_cash' => 300000]);
        WakalaProvider::create(['name' => 'NBC', 'agent_number' => '458970', 'current_float' => 500000, 'current_cash' => 250000]);
    }
}
