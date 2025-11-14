<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sale>
 */
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'amount'=>$this->faker->numberBetween(1000,25000),
            'sale_agent_id'=>$this->faker->numberBetween(1,19),
            'sale_date'=>$this->faker->dateTimeBetween('midnight first day of this month','midnight last day of this month'),
        ];
    }
}
