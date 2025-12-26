<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Driver>
 */
class DriverFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name'             => $this->faker->name,
            'email'                 => $this->faker->unique()->safeEmail,
            'phone'                 => $this->faker->unique()->phoneNumber,
            'identity_number'       => $this->faker->unique()->numerify('##############'), // '##############' is a placeholder for 12 digits, e.g. '123456789012
            'password'              => '$2y$10$' . $this->faker->sha256,
            'address'               => $this->faker->address,
            'national_id'           => $this->faker->unique()->numerify('##############'),
            'driving_license'       => $this->faker->unique()->numerify('##############'),
            'car_license'           => $this->faker->unique()->numerify('##############'),
            'car_model'             => $this->faker->word,
            'car_brand'             => $this->faker->word,
            'car_color'             => $this->faker->colorName,
            'car_plate_number'      => $this->faker->unique()->numerify('###-###-##'),
            'car_mode'             => $this->faker->boolean,
            'status'                => $this->faker->randomElement(['active', 'inactive', 'blocked']),
            'phone_verified_at'     => $this->faker->optional()->dateTime,
            'pin_code'              => $this->faker->numerify('####'),
            'api_token'             => $this->faker->sha256,
            'work_area'             => $this->faker->word,
            'lat'                   => $this->faker->latitude,
            'long'                  => $this->faker->longitude,

        ];
    }
}
