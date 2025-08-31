<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\Patient;
use App\Services\PatientService;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
  public function __construct(private PatientService $patientService)
  {
    $this->patientService = $patientService;
  }

  public function index(Patient $patient, Request $request)
  {
    return view('pages.patient.index', [
      'title' => 'Patients Dashboard',
      'patients' => $this->patientService->indexpatient($patient, $request),
    ]);
  }

  public function create()
  {
    return view('pages.patient.create', [
      'title' => 'Create Patient',
    ]);
  }

  public function store(Request $request)
  {
    $request->session()->put('temp', [
      'name' => $request->name,
      'phone' => $request->phone,
      'hospital_id' => $request->hopital_id,
      'hospital_name' => $request->hospital_name,
      'address' => $request->address,
    ]);

    $data = $request->validate([
      'name' => 'required|string|min:3|max:255',
      'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:9',
      'hospital_id' => 'required|integer|exists:hospitals,id',
      'address' => 'required|string|min:3|max:255',
    ]);
    $this->patientService->storePatient($data);

    $request->session()->forget('temp');

    return redirect()->route('patients.index')->with([
      'success' => 'Patient has been created successfully'
    ]);

  }

  public function edit(Patient $patient)
  {
    return view('pages.patient.edit', [
      'title' => "Edit Patient: {$patient->name}",
      'patient' => $patient->join('hospitals', 'patients.hospital_id', '=', 'hospitals.id')->where('patients.id', $patient->id)->first([
        'patients.id',
        'patients.name',
        'patients.phone',
        'patients.address',
        'patients.hospital_id',
        'hospitals.name as hospital_name',
      ]),
    ]);
  }

  public function update(Request $request, Patient $patient)
  {
    $data = $request->validate([
      'name' => 'required|string|min:3|max:255',
      'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:9',
      'hospital_id' => 'required|integer|exists:hospitals,id',
      'address' => 'required|string|min:3|max:255',
    ]);
    $this->patientService->updatePatient($data, $patient);
    return redirect()->route('patients.index')->with([
      'success' => 'Patient has been updated successfully'
    ]);
  }

  public function show(Patient $patient)
  {
    return view('pages.patient.show', [
      'title' => "Detail Patient: {$patient->name}",
      'patient' => $patient->join('hospitals', 'patients.hospital_id', '=', 'hospitals.id')->where('patients.id', $patient->id)->first([
        'patients.id',
        'patients.name',
        'patients.phone',
        'patients.address',
        'patients.hospital_id',
        'patients.created_at',
        'patients.updated_at',
        'hospitals.name as hospital_name',
      ]),

    ]);
  }

  public function destroy(Patient $patient, Request $request)
  {
    $this->patientService->deletePatient($patient);
    $request->session()->flash('success', 'Data patient has been deleted successfully');
  }

}
