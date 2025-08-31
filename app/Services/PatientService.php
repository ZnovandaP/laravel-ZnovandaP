<?php
namespace App\Services;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientService
{
  public function indexPatient(Patient $patient, Request $request)
  {
    return $patient::join('hospitals', 'patients.hospital_id', '=', 'hospitals.id')->where(
      DB::raw("LOWER(patients.name)"),
      'LIKE',
      '%' . strtolower($request->input('name', '')) . '%'
    )
      ->paginate(10, [
        'patients.id',
        'patients.name',
        'patients.phone',
        'patients.address',
        'patients.hospital_id',
        'patients.created_at',
        'patients.updated_at',
        'hospitals.name as hospital_name',
      ], 'page', $request->input('page', 1))->withQueryString();
  }

  public function storePatient(array $data)
  {
    return Patient::create([
      'name' => $data['name'],
      'phone' => $data['phone'],
      'hospital_id' => $data['hospital_id'],
      'address' => $data['address'],
    ]);
  }

  public function updatePatient(array $data, Patient $patient)
  {
    return $patient->update([
      'name' => $data['name'],
      'phone' => $data['phone'],
      'hospital_id' => $data['hospital_id'],
      'address' => $data['address'],
    ]);
  }

  public function deletePatient(Patient $patient)
  {
    return $patient->delete();
  }
}