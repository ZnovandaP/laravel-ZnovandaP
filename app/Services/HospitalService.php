<?php
namespace App\Services;

use App\Models\Hospital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class HospitalService
{
  public function indexHospital(Hospital $hospital, Request $request)
  {
    return $hospital::where(
      DB::raw("LOWER(name)"),
      'LIKE',
      '%' . strtolower($request->input('name', '')) . '%'
    )->paginate(10, [
          'id',
          'name',
          'phone',
          'email',
          'address',
          'created_at',
          'updated_at'
        ], 'page', $request->input('page', 1));
  }

  public function storeHospital(array $data)
  {
    Hospital::create([
      'name' => $data['name'],
      'phone' => $data['phone'],
      'email' => $data['email'],
      'address' => $data['address'],
    ]);

    Session::forget('temp');
  }

  public function updateHospital(array $data, Hospital $hospital)
  {
    return $hospital->update([
      'name' => $data['name'],
      'phone' => $data['phone'],
      'email' => $data['email'],
      'address' => $data['address'],
    ]);
  }

  public function deleteHospital(Hospital $hospital)
  {
    return $hospital->delete();
  }
}