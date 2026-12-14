<header class="header">
  <div class="wrap masthead"><a class="brand" href="{{ route('home') }}">lensa<span>.</span></a>
    <nav aria-label="Navigasi utama"><a @if (request()->routeIs('home')) aria-current="page" @endif
        href="{{ route('home') }}">Beranda</a>@auth<a @if (request()->routeIs('dashboard')) aria-current="page" @endif
          href="{{ route('dashboard') }}">Dashboard</a><a @if (request()->routeIs('articles.index', 'articles.create', 'articles.edit')) aria-current="page" @endif
        href="{{ route('articles.index') }}">Artikel</a>@endauth
    </nav>
    <div class="account">@guest<a href="{{ route('login') }}">Masuk</a><a class="btn"
        href="{{ route('register') }}">Daftar</a>@else<span class="username">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn secondary"
          type="submit">Keluar</button></form>@endguest
    </div>
  </div>
</header>
