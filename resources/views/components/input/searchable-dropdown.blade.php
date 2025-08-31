@props([
    'id' => 'searchable-dropdown',
    'placeholder' => 'Select item',
    'name' => 'hospital_id', // nama input untuk form
    'hospital_id' => ''
])

<div class="dropdown" style="width: 80%">
  <a class="btn btn-outline-secondary dropdown-toggle w-100" id="{{ $id }}-trigger" href="#" role="button" data-bs-toggle="dropdown"
        aria-expanded="false">
        {{ $placeholder }}
    </a>
    <div class="dropdown-menu w-100" style="max-height: 400px; overflow-y: auto; ">
        <input type="text" class="form-control border-primary" id="{{ $id }}-search" placeholder="Search..." autocomplete="off">
        <input type="hidden" name="{{ $name }}" id="{{ $id }}-input" value="{{ $hospital_id ?? '' }}">
        <div class=" w-100" id="{{ $id }}-list">
        </div>
    </div>
</div>

