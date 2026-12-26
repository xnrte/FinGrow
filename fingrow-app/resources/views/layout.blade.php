<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'FinGrow')</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
  <nav class="navbar navbar-expand-md bg-white border-bottom sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold text-success" href="{{ route('home') }}">FinGrow</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Toggle menu"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="menu">
        <div class="navbar-nav ms-auto">
          <a class="nav-link" href="{{ route('home') }}#lessons">Lessons</a>
          <a class="nav-link" href="{{ route('home') }}#calculator">Calculator</a>
          <a class="nav-link" href="{{ route('home') }}#contact">Contact</a>
        </div>
      </div>
    </div>
  </nav>
  <main class="flex-grow-1">@yield('content')</main>
  <footer class="text-center text-muted border-top py-3">&copy; {{ date('Y') }} FinGrow</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
