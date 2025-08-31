<nav class="navbar navbar-expand-lg bg-primary">
  <div class="container px-4 py-2">
    <a class="navbar-brand text-light fw-semibold" href="/">Terakorp | Technical Test</a>
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="navbar-collapse collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <x-navlink :active="request()->is('/')" href="/">Home</x-navlink>
        <x-navlink :active="request()->is('hospitals*')" href="{{route('hospitals.index')}}">Hospitals</x-navlink>
        <x-navlink :active="request()->is('patients*')" href="{{route('patients.index')}}">Patients</x-navlink>
        @guest
          <x-navlink :active="request()->is('login')" href="{{route('login')}}">Login</x-navlink>
        @endguest
        @auth
          <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="btn btn-warning ms-2">Logout</button>
          </form>
        @endauth
      </ul>
    </div>
  </div>
</nav>