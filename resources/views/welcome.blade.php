@php
  use App\Models\Patient;
  use App\Models\Hospital;
@endphp

<x-layout title="Home">
  <h2 class="mt-3">Hello, {{ Auth::user()->name }}</h1>

    <div class="d-flex gap-4 mt-4">
      <div class="card w-50">
        <div class="card-header">
          Featured: Hospital Dashboard
        </div>
        <div class="card-body">
          <h5 class="card-title">Tota Hospitals: {{Hospital::count()}}</h5>
          <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
          <a href="{{route('hospitals.index')}}" class="btn btn-primary">Hospital Dashboard</a>
        </div>
      </div>

      <div class="card w-50">
        <div class="card-header">
          Featured: Patient Dashboard
        </div>
        <div class="card-body">
          <h5 class="card-title">Tota Patients: {{Patient::count()}}</h5>
          <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
          <a href="{{route('patients.index')}}" class="btn btn-primary">Patient Dashboard</a>
        </div>
      </div>
    </div>
</x-layout>