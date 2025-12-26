<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Notification>
 */
class NotificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

                'client_id'     => Client::factory(),
                'driver_id'     => Driver::factory(),
                'title'         => $this->faker->sentence,
                'body'          => $this->faker->paragraph,
                'type'          => $this->faker->boolean,
                'is_read'       => $this->faker->boolean,
                'fcm_token'     => $this->faker->word,
                'fcm_response'  => $this->faker->word,
                'fcm_error'     => $this->faker->word,
        ];
    }
}
