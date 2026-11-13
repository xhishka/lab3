<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Семейство черепах')</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('turtles.index') }}">
        <i class="fas fa-paw"></i>
        <span class="fw-bold">Семейство черепах</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
              aria-controls="mainNav" aria-expanded="false" aria-label="Меню">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item">
            <a class="nav-link @if(request()->routeIs('turtles.index')) active @endif"
               href="{{ route('turtles.index') }}">Главная</a>
          </li>
          <li class="nav-item">
            <a class="nav-link @if(request()->routeIs('turtles.trashed')) active @endif"
               href="{{ route('turtles.trashed') }}">Корзина</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-primary ms-lg-3 mt-2 mt-lg-0" href="{{ route('turtles.create') }}">
              <i class="fas fa-plus"></i> Добавить
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- MAIN -->
  <main class="main py-5">
    <div class="container">
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
        </div>
      @endif

      @yield('content')
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="bg-dark text-white text-center py-3 mt-auto">
    <p class="mb-0 small">made by: Иванов Фёдор Александрович</p>
  </footer>

  @yield('modals')

  <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
