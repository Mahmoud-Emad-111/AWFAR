<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Coupon>
 */
class CouponFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'code'              => $this->faker->unique()->word,
            'value'             => $this->faker->numberBetween(1, 100),
            'percentage'        => $this->faker->numberBetween(1, 100),
            'max_use'           => $this->faker->numberBetween(1, 100),
            'max_use_user'      => $this->faker->numberBetween(1, 100),
            'start_date'        => $this->faker->dateTimeBetween('now', '+1 month'),
            'end_date'          => $this->faker->dateTimeBetween('+1 month', '+2 month'),
            'status'            => $this->faker->boolean,
            'description'       => $this->faker->text,
        ];
    }
}
