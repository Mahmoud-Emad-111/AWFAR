<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Coupon;
use App\Models\Driver;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'trip_id'     =>  Trip::factory(),
            'client_id'   =>  Client::factory(),
            'driver_id'   =>  Driver::factory(),
            'coupon_id'   =>  Coupon::factory(),
            'invoice'     =>  $this->faker->word,

        ];
    }
}
