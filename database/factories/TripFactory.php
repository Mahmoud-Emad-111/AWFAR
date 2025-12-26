<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Coupon;
use App\Models\Driver;
use App\Models\TypeTrip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trip>
 */
class TripFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
             'client_id'        => Client::factory(),
             'driver_id'        => Driver::factory(),
            'type_trip_id'      => TypeTrip::factory(),
            'coupon_id'        =>  Coupon::factory(),
            'trip_number'       => $this->faker->unique()->randomNumber(8),
             'from'             => $this->faker->city,
            'from_long'         => $this->faker->longitude,
            'from_lat'          => $this->faker->latitude,
             'to'               => $this->faker->city,
            'to_long'           => $this->faker->longitude,
            'to_lat'            => $this->faker->latitude,
             'start_at'         => $this->faker->dateTimeBetween('now', '+1 week'),
             'end_at'           => $this->faker->dateTimeBetween('+1 week', '+2 week'),
             'status'           => $this->faker->randomElement(['pending', 'accepted', 'completed', 'cancelled']),
            'status_driver'    => $this->faker->randomElement(['meeting', 'waiting', 'going']),
             'price'            => $this->faker->randomFloat(2, 10, 1000),
        ];
    }
}
