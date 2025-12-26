<?php

namespace Database\Factories;

use App\Models\TypeTrip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TypeTripData>
 */
class TypeTripDataFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type_trip_id'  => TypeTrip::factory(),
            'lang_id'       => 1,
            'name'          => $this->faker->name,
            'description'   => $this->faker->text,
        ];
    }
}
