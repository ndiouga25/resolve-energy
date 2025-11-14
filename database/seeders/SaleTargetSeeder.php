<?php

namespace Database\Seeders;

use App\Models\SaleTarget;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SaleTargetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SaleTarget::factory()->count(20)->create();
    }
}
