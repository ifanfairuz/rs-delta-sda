<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Patient>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'gender' => $this->faker->randomElement(['M', 'F']),
            'birthday' => $this->faker->date(),
            'marital_status' => $this->faker->randomElement(['S', 'M', 'D']),
            'address' => $this->faker->address(),
            'phone' => preg_replace('/\D/', '', $this->faker->phoneNumber()),
        ];
    }
}
