<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>EduFun</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-light mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('home') }}">EduFun</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-3">
        <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Category</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('writers.index') }}">Writers</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('popular.index') }}">Popular</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="container mb-5">
  @yield('content')
</main>
<footer class="border-top py-3 text-center">
  <small>© {{ date('Y') }} EduFun</small>
</footer>
</body>
</html>
