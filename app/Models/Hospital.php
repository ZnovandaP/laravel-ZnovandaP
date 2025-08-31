<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
  /** @use HasFactory<\Database\Factories\HospitalFactory> */
  use HasFactory;

  public $fillable = [
    'name',
    'phone',
    'address',
    'email',
    'updated_at',
    'created_at'
  ];

  public function patients()
  {
    return $this->hasMany(Patient::class);
  }
}
