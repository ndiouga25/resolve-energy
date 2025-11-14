<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SaleTarget>
 */
class SaleTargetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $periodFromDt = new \DateTime('first day of this month');
        $periodToDt = new \DateTime('last day of this month');
        return [
            'amount_target'=>$this->faker->numberBetween(1000,25000),
            'sale_agent_id'=>$this->faker->numberBetween(1,19),
            'start_date'=>$periodFromDt,
            'end_date'=>$periodToDt
        ];
    }
}
