<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title ?? 'Pages' }} | Terakorp</title>
  @vite(['resources/js/app.js', 'resources/scss/styles.scss'])
</head>

<body>
  @php
    $withoutNavbar = $withoutNavbar ?? false;
  @endphp
  @if (!$withoutNavbar)
    <x-navbar />
  @endif

  @if (session('success'))
    <div class="alert alert-success mb-0 mt-3 container px-4" role="alert">
      {{ session('success') }}
    </div>
  @endif

  <main class="container px-4">
    {{ $slot }}
  </main>

  <footer>
    <div class="text-center p-3">
      © {{ date('Y') }} Copyright:
      <a class="text-dark" href="#">Terakorp</a>
    </div>
  </footer>

  @stack('scripts')
</body>

</html>