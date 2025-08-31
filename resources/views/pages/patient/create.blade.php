<x-layout title="Create Patient">
  <h1 class="mt-3">{{ $title }}</h1>

  <form action="{{ route('patients.store') }}" class="mt-3" method="POST" enctype="multipart/form-data">
    @method('POST')
    @csrf

    <div class="input-group marker">
      <span class="input-group-text border-secondary" id="basic-addon1">Name</span>
      <input type="text" class="form-control border-secondary" placeholder="Patient Name..." aria-label="name"
        name="name" aria-describedby="basic-addon1" value="{{ session('temp') ? session('temp')['name'] : '' }}">
    </div>
    @error('name')
      <P class="text-danger my-2">{{ $message }}</P>
    @enderror

    <div class="d-flex justify-content-between my-4 gap-4">

      <div class="w-50">
        <div class="input-group marker">
          <span class="input-group-text border-secondary" id="basic-addon1">Phone</span>
          <input type="tel" class="form-control border-secondary" placeholder="Patient Phone..." aria-label="phone"
            name="phone" aria-describedby="basic-addon1" value="{{ session('temp') ? session('temp')['phone'] : '' }}">
        </div>
        @error('phone')
          <P class="text-danger my-2">{{ $message }}</P>
        @enderror
      </div>

      <div class="w-50">
        <div class="input-group marker">
          <span class="input-group-text border-secondary" id="basic-addon1">Hospital</span>
          <x-input.searchable-dropdown />
        </div>
        @error('hospital_id')
          <P class="text-danger my-2">{{ $message }}</P>
        @enderror
      </div>
    </div>

    <div class="input-group mt-2">
      <span class="input-group-text bg-light-subtle border-secondary">Address</span>
      <textarea style="min-height: 180px; max-height: 300px" class="form-control border-secondary"
        aria-label="With textarea"
        name="address">{{ session('temp') ? trim(session('temp')['address']) : '' }}</textarea>
    </div>

    @error('address')
      <P class="text-danger my-2">{{ $message }}</P>
    @enderror

    <div class="d-flex justify-content-end mt-4 gap-2">
      <a href="{{ route('patients.index') }}" class="btn btn-danger">Cancel</a>
      <button type="submit" class="btn btn-primary">Submit</button>
    </div>
  </form>
</x-layout>