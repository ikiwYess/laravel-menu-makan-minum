<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Restoran Awan</title>
  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #0d0d0d, #2a003f);
      color: #e0e0e0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
    }

    .navbar {
       background: linear-gradient(#2a003f, #0d0d0d, 135deg);
      backdrop-filter: blur(1px);
      border-bottom: 1px solid rgba(255,255,255,0.1);
      box-shadow: 0 4px 20px rgba(0,0,0,0.6);
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.3rem;
      color: #d8b4fe !important;
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    .nav-link {
      color: #e0e0e0 !important;
      transition: color 0.3s ease, transform 0.2s ease;
      font-weight: 500;
    }

    .nav-link:hover {
      color: #d8b4fe !important;
      transform: translateY(-2px);
    }

    .container {
      background: rgba(20, 20, 30, 0.95);
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 6px 25px rgba(0,0,0,0.7);
      margin-bottom: 40px;
    }

    .alert-success {
      background-color: rgba(46, 125, 50, 0.2);
      border: 1px solid #66bb6a;
      color: #b9f6ca;
    }

    .alert-danger {
      background-color: rgba(179, 38, 30, 0.2);
      border: 1px solid #ef5350;
      color: #ffcdd2;
    }

     a {
      text-decoration: none;
      transition: color 0.5s ease;

    }

    a:hover {
      text-shadow: 0 0 12px rgba(168, 85, 247, 0.7);
    transform: translateY(-2px);
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg mb-4">
    <div class="container">
      <a class="navbar-brand" href="{{ route('orders.create') }}">Restoran Awan</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">Menu Pesanan</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('menus.index') }}">Kelola Menu</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">
    @if(session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </div>

  <script src="{{ asset('js/bootstrap.min.js') }}"></script>
  @stack('scripts')
</body>
</html>
