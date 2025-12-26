<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name'            => $this->faker->firstName,
            'last_name'             => $this->faker->lastName,
            'full_name'             => $this->faker->firstName,
            'email'                 => $this->faker->unique()->safeEmail,
            'phone'                 => $this->faker->unique()->phoneNumber,
            'address'               => $this->faker->address,
            'is_active'             => true,
            'password'              => $this->faker->password,
            'birth_date'            => $this->faker->date,
            'pin_code'              => null,
            'api_token'             => null,
        ];
    }
}
