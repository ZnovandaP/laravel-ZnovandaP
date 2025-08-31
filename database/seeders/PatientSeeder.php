<?php

namespace Database\Seeders;

use App\Models\Hospital;
use App\Models\Patient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    Patient::factory(20)->recycle([
      Hospital::all()
    ])->create();
  }
}
