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
        <a href="{{ route('hospitals.index') }}" class="btn btn-danger">Reset</a>
      @endif
    </div>

    <section class="mt-3 overflow-x-auto">
      <table class="table-hover table-bordered table" style="min-width: 1200px">
        <thead>
          <tr>
            <th scope class="bg-primary text-light text-center">No.</th>
            <th scope class="bg-primary text-light text-center">Name</th>
            <th scope class="bg-primary text-light text-center">Phone</th>
            <th scope class="bg-primary text-light text-center">Email</th>
            <th scope class="bg-primary text-light text-center">Address</th>
            <th scope class="bg-primary text-light text-center">Created At</th>
            <th scope class="bg-primary text-light text-center">Updated At</th>
            <th scope class="bg-primary text-light text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($hospitals as $key => $hospital)
            <tr>
              <th scope="row">{{ $hospitals->firstItem() + $key }}</th>
              <td>{{ $hospital->name }}</td>
              <td>{{ $hospital->phone }}</td>
              <td><span class="badge text-bg-primary">{{ $hospital->email }}</span></td>
              <td>{{ $hospital->address }}</td>
              <td>{{ $hospital->created_at }}</td>
              <td>{{ $hospital->updated_at }}</td>
              <td class="d-flex gap-2">
                <a href="{{ route('hospitals.edit', $hospital->id) }}" class="btn btn-primary" title="Edit Hospital">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <a href="{{ route('hospitals.show', $hospital->id) }}" class="btn btn-info" title="Preview/Show Hospital">
                  <i class="bi bi-search text-white"></i>
                </a>
                <button class="btn btn-danger" title="Delete Hospital"
                  onClick="injectHospitalIdToModal('{{ $hospital->id }}')" data-bs-toggle="modal"
                  data-bs-target="#modal-permission">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          @empty
            <tr class="table-danger text-center">
              <td colspan="8">Data Hospital is Empty</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </section>

    <div class="mb-4">
      {{ $hospitals->links() }}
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
            <h3 class="text-center">Are you sure delete this hospital data?</h3>
          </div>
          <div class="modal-footer">
            <input type="hidden" name="hospital_id" id="delete-id">
            <div class="d-flex justify-content-end gap-2">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
              <button type="button" id="hospital-btn-delete" class="btn btn-danger">Delete</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    @push('scripts')
      <script>
        function injectHospitalIdToModal(id) {
          const buttonDelete = document.querySelector('#hospital-btn-delete');
          buttonDelete.dataset.id = id;
          console.log(buttonDelete);
        }
      </script>
    @endpush

    <a href="{{ route('hospitals.create') }}" class="btn btn-primary floating-btn position-fixed rounded-circle"
      title="Create/add new post">
      <i class="bi bi-plus fs-2"></i>
    </a>
</x-layout>