<?php

namespace Database\Factories;

use App\Models\Hospital;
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
      'name' => fake()->name(),
      'phone' => fake()->phoneNumber(),
      'address' => fake()->address(),
      'hospital_id' => Hospital::factory(),
      'created_at' => now(),
      'updated_at' => now(),
      //
    ];
  }
}
