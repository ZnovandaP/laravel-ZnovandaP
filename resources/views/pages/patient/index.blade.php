<x-layout>
  <h2 class="mt-3">{{ $title }}</h1>

    <div class="d-flex justify-content-end align-items-center mt-3 flex-wrap gap-3">
      <form style="height:fit-content">
        @if (request('name'))
          <input type="search" name="name" value="{{ request('name') }}" hidden>
        @endif
        <div class="input-group">
          <input type="search" class="form-control border-primary" autocomplete="off" placeholder="Search by name..."
            aria-label="Search by title" name="name" aria-describedby="button-addon2" value="{{ request('name') }}">
          <button class="btn btn-primary" type="submit" id="button-addon2">Search</button>
        </div>
      </form>

      @if (request('name'))
        <a href="{{ route('patients.index') }}" class="btn btn-danger">Reset</a>
      @endif
    </div>

    <section class="mt-3 overflow-x-auto">
      <table class="table-hover table-bordered table" style="min-width: 1200px">
        <thead>
          <tr>
            <th scope class="bg-primary text-light text-center">No.</th>
            <th scope class="bg-primary text-light text-center">Name</th>
            <th scope class="bg-primary text-light text-center">Phone</th>
            <th scope class="bg-primary text-light text-center">Hospital</th>
            <th scope class="bg-primary text-light text-center">Address</th>
            <th scope class="bg-primary text-light text-center">Created At</th>
            <th scope class="bg-primary text-light text-center">Updated At</th>
            <th scope class="bg-primary text-light text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($patients as $key => $patient)
            <tr>
              <th scope="row">{{ $patients->firstItem() + $key }}</th>
              <td>{{ $patient->name }}</td>
              <td>{{ $patient->phone }}</td>
              <td><a href="{{ route('hospitals.show', $patient->hospital_id) }}"><span
                    class="badge text-bg-primary">{{ $patient->hospital_name }}</span></a></td>
              <td>{{ $patient->address }}</td>
              <td>{{ $patient->created_at }}</td>
              <td>{{ $patient->updated_at }}</td>
              <td class="d-flex gap-2">
                <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-primary" title="Edit Patient">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <a href="{{ route('patients.show', $patient->id) }}" class="btn btn-info" title="Preview/Show Patient">
                  <i class="bi bi-search text-white"></i>
                </a>
                <button class="btn btn-danger" title="Delete patient" onClick="injectIdToModal('{{ $patient->id }}')"
                  data-bs-toggle="modal" data-bs-target="#modal-permission">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr class="table-danger text-center">
              <td colspan="8">Data patient is Empty</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </section>

    <div class="mb-4">
      {{ $patients->links() }}
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modal-permission" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Post Permission</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <h3 class="text-center">Are you sure delete this patient data?</h3>
          </div>
          <div class="modal-footer">
            <input type="hidden" name="hospital_id" id="delete-id">
            <div class="d-flex justify-content-end gap-2">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
              <button type="button" id="patients-btn-delete" class="btn btn-danger">Delete</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    @push('scripts')
      <script>
        function injectIdToModal(id) {
          const buttonDelete = document.querySelector('#patients-btn-delete');
          buttonDelete.dataset.id = id;
          console.log(buttonDelete);
        }
      </script>
    @endpush

    <a href="{{ route('patients.create') }}" class="btn btn-primary floating-btn position-fixed rounded-circle"
      title="Create/add new post">
      <i class="bi bi-plus fs-2"></i>
    </a>
</x-layout>