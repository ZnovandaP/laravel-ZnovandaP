<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Services\HospitalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HospitalController extends Controller
{
  public function __construct(private HospitalService $hospitalService)
  {
    $this->hospitalService = $hospitalService;
  }

  public function index(Hospital $hospital, Request $request)
  {
    return view('pages.hospital.index', [
      'title' => 'Hospitals Dashboard',
      'hospitals' => $this->hospitalService->indexHospital($hospital, $request),
    ]);
  }

  public function create()
  {
    return view('pages.hospital.create', [
      'title' => 'Create Hospital',
    ]);
  }

  public function store(Request $request)
  {
    $request->session()->put('temp', [
      'name' => $request->name,
      'phone' => $request->phone,
      'email' => $request->email,
      'address' => $request->address,
    ]);

    $data = $request->validate([
      'name' => 'required|string|min:3|max:255',
      'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:9',
      'email' => 'required|email',
      'address' => 'required|string|min:3|max:255',
    ]);
    $this->hospitalService->storeHospital($data);
    return redirect()->route('hospitals.index')->with([
      'success' => 'Hospital has been created successfully'
    ]);
  }

  public function edit(Hospital $hospital)
  {
    return view('pages.hospital.edit', [
      'title' => "Edit Hospital: {$hospital->name}",
      'hospital' => $hospital,
    ]);
  }

  public function update(Request $request, Hospital $hospital)
  {
    $data = $request->validate([
      'name' => 'required|string|min:3|max:255',
      'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:9',
      'email' => 'required|email',
      'address' => 'required|string|min:3|max:255',
    ]);
    $this->hospitalService->updateHospital($data, $hospital);
    return redirect()->route('hospitals.index')->with([
      'success' => 'Hospital has been updated successfully'
    ]);
  }

  public function show(Hospital $hospital)
  {
    return view('pages.hospital.show', [
      'title' => "Detail Hospital: {$hospital->name}",
      'hospital' => $hospital,
    ]);
  }

  public function destroy(Hospital $hospital, Request $request)
  {
    $this->hospitalService->deleteHospital($hospital);
    $request->session()->flash('success', 'Data hospital has been deleted successfully');
  }

  public function searchHospital(Request $request, Hospital $hospital)
  {
    $name = $request->input('name', '');

    $data = $hospital::where(DB::raw("LOWER(name)"), 'LIKE', '%' . strtolower($name) . '%')->orderBy('name', 'asc')->get(['id', 'name']);

    return response()->json($data, 200);
  }
}
