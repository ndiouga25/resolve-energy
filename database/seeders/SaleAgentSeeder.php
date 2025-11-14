<?php

namespace Database\Seeders;

use App\Models\SaleAgent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SaleAgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SaleAgent::factory()->count(20)->create();

    }
}
