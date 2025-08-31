<x-layout title="Detail Hospital {{ $hospital->name }}">
  <div class="d-flex mt-3 gap-4">
    <a href="{{ route('hospitals.index') }}" class="btn btn-outline-primary d-flex align-items-center gap-2"
      style="flex-shrink: 1;">
      <i class="bi bi-arrow-return-left"></i>Back</a>
    <h1 class="">{{ $title }}</h1>
  </div>

  <table class="table-hover table-bordered table mt-4" style="min-width: 1200px">
    <thead>
      <tr>
        <th scope class="bg-primary text-light font-bold text-center">Name</th>
        <td scope class="text-primary text-center">{{ $hospital->name }}</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope class="bg-primary text-light font-bold text-center">Phone</th>
        <td scope class="text-primary text-center">{{ $hospital->phone }}</td>
      </tr>
      <tr>
        <th scope class="bg-primary text-light font-bold text-center">Email</th>
        <td class="text-center"><span class="badge text-bg-primary text-center">{{ $hospital->email }}</span></td>
      </tr>
      <tr>
        <th scope class="bg-primary text-light font-bold text-center">Address</th>
        <td scope class="text-primary text-center">{{ $hospital->address }}</td>
      </tr>
      <tr>
        <th scope class="bg-primary text-light font-bold text-center">Created At</th>
        <td scope class="text-primary text-center">{{ $hospital->created_at }}</td>
      </tr>
      <tr>
        <th scope class="bg-primary text-light font-bold text-center">Updated At</th>
        <td scope class="text-primary text-center">{{ $hospital->updated_at }}</td>
      </tr>
    </tbody>
  </table>

</x-layout>