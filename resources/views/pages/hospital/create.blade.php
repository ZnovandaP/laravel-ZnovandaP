<x-layout title="Create Hospital">
  <h1 class="mt-3">{{ $title }}</h1>

  <form action="{{ route('hospitals.store') }}" class="mt-3" method="POST" enctype="multipart/form-data">
    @method('POST')
    @csrf

    <div class="input-group marker">
      <span class="input-group-text border-secondary" id="basic-addon1">Name</span>
      <input type="text" class="form-control border-secondary" placeholder="Hospital Name..." aria-label="name"
        name="name" aria-describedby="basic-addon1" value="{{ session('temp') ? session('temp')['name'] : '' }}">
    </div>
    @error('name')
      <P class="text-danger my-2">{{ $message }}</P>
    @enderror

    <div class="d-flex my-4 gap-4">
      <div class="input-group marker">
        <span class="input-group-text border-secondary" id="basic-addon1">Phone</span>
        <input type="tel" class="form-control border-secondary" placeholder="Hospital Phone..." aria-label="phone"
          name="phone" aria-describedby="basic-addon1" value="{{ session('temp') ? session('temp')['phone'] : '' }}">
      </div>
      @error('phone')
        <P class="text-danger my-2">{{ $message }}</P>
      @enderror

      <div class="input-group marker">
        <span class="input-group-text border-secondary" id="basic-addon1">Email</span>
        <input type="email" class="form-control border-secondary" placeholder="Hospital Email..." aria-label="email"
          name="email" aria-describedby="basic-addon1" value="{{ session('temp') ? session('temp')['email'] : '' }}">
      </div>
      @error('email')
        <P class="text-danger my-2">{{ $message }}</P>
      @enderror
    </div>

    <div class="input-group mt-2">
      <span class="input-group-text bg-light-subtle border-secondary">Adress</span>
      <textarea style="min-height: 180px; max-height: 300px" class="form-control border-secondary"
        aria-label="With textarea"
        name="address">{{ session('temp') ? trim(session('temp')['address']) : '' }}</textarea>
    </div>

    @error('address')
      <P class="text-danger my-2">{{ $message }}</P>
    @enderror

    <div class="d-flex justify-content-end mt-4 gap-2">
      <a href="{{ route('hospitals.index') }}" class="btn btn-danger">Cancel</a>
      <button type="submit" class="btn btn-primary">Submit</button>
    </div>
  </form>
</x-layout>