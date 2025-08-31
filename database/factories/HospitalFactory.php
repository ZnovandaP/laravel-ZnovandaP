<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Hospital>
 */
class HospitalFactory extends Factory
{
  /**
   * Define the model's default state.
   *
   * @return array<string, mixed>
   */
  public function definition(): array
  {
    return [
      'name' => 'RS.' . fake()->company(),
      'phone' => fake()->phoneNumber(),
      'address' => fake()->address(),
      'email' => fake()->companyEmail(),
      'updated_at' => now(),
      'created_at' => now(),
    ];
  }
}
