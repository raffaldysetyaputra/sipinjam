<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('judul', 'SiPinjam')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ route('alat.index') }}">SiPinjam - Inventaris Alat</a>
      
      @auth
        <div class="d-flex align-items-center text-white">
          <span class="me-3">Halo, {{ Auth::user()->name }}</span>
          <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-light btn-sm">Logout</button>
          </form>
        </div>
      @endauth
    </div>
  </nav>

  <div class="container bg-white p-4 rounded shadow-sm">
    @yield('konten')
  </div>
</body>
</html>