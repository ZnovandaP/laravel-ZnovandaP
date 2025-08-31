<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
  /** @use HasFactory<\Database\Factories\PatientFactory> */
  use HasFactory;

  public $fillable = [
    'name',
    'phone',
    'address',
    'hospital_id',
    'created_at',
    'updated_at'
  ];

  public function hospital()
  {
    return $this->belongsTo(Hospital::class);
  }
}
