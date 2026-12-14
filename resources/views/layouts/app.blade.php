<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Beranda') — Lensa</title>
  <link rel="stylesheet" href="{{ asset('css/editorial.css') }}">
  <link rel="icon" type="image/svg+xml" href="{{ asset('lensa.svg') }}">
  <script src="{{ asset('js/editorial.js') }}" defer></script>
</head>

<body><a class="skip" href="#main">Lewati ke konten</a>@include('partials.nav')
  <main id="main" class="wrap main">
    @if (session('success'))
      <div class="notice" role="status">{{ session('success') }}</div>
    @endif @yield('content')
  </main>
  <footer class="wrap footer">
    <div><a class="brand" href="{{ route('home') }}">lensa<span>.</span></a>
      <p>Ruang untuk cerita dan perspektif.</p>
    </div><small>© {{ date('Y') }} Lensa · Portal editorial</small>
  </footer>
</body>

</html>
