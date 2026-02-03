<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class InstructorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->create(['role' => 'instructor'])->id,
            'postcode' => $this->faker->postcode(),
            'transmission' => $this->faker->randomElement(['manual', 'auto', 'both']),
            'bio' => $this->faker->paragraph(),
            'hourly_rate' => $this->faker->numberBetween(40, 100),
            'vehicle_make' => $this->faker->word(),
            'vehicle_model' => $this->faker->word(),
            'approved' => $this->faker->boolean(80), // 80% chance of being approved
        ];
    }
}
