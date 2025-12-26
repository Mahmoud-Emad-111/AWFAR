<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Driver;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Rate>
 */
class RateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
               'client_id'       => Client::factory(),
                'driver_id'      => Driver::factory(),
                'trip_id'        => Trip::factory(),
                'rate'           => $this->faker->numberBetween(1, 5),
                'comment'        => $this->faker->text(),
        ];
    }
}
