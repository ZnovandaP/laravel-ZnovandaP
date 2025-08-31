<x-layout title="Detail Patient {{ $patient->name }}">
  <div class="d-flex mt-3 gap-4">
    <a href="{{ route('patients.index') }}" class="btn btn-outline-primary d-flex align-items-center gap-2"
      style="flex-shrink: 1;">
      <i class="bi bi-arrow-return-left"></i>Back</a>
    <h1 class="">{{ $title }}</h1>
  </div>

  <table class="table-hover table-bordered table mt-4" style="min-width: 1200px">
    <thead>
      <tr>
        <th scope class="bg-primary text-light font-bold text-center">Name</th>
        <td scope class="text-primary text-center">{{ $patient->name }}</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope class="bg-primary text-light font-bold text-center">Phone</th>
        <td scope class="text-primary text-center">{{ $patient->phone }}</td>
      </tr>
      <tr>
        <th scope class="bg-primary text-light font-bold text-center">Hospital</th>
        <td class="text-center"><a href="{{ route('hospitals.show', $patient->hospital_id) }}"><span
              class="badge text-bg-primary">{{ $patient->hospital_name }}</span></a>
        </td>
      </tr>
      <tr>
        <th scope class="bg-primary text-light font-bold text-center">Address</th>
        <td scope class="text-primary text-center">{{ $patient->address }}</td>
      </tr>
      <tr>
        <th scope class="bg-primary text-light font-bold text-center">Created At</th>
        <td scope class="text-primary text-center">{{ $patient->created_at }}</td>
      </tr>
      <tr>
        <th scope class="bg-primary text-light font-bold text-center">Updated At</th>
        <td scope class="text-primary text-center">{{ $patient->updated_at }}</td>
      </tr>
    </tbody>
  </table>

</x-layout>