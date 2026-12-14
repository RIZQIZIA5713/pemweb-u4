@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
  <section class="auth-layout">
    <aside class="auth-aside"><span class="eyebrow">Lensa / Ruang penulis</span>
      <h2>Ruang untuk<br>para penulis<span>.</span></h2>
      <p>Tulis, terbitkan, dan kelola artikel di Lensa.</p><span class="auth-mark" aria-hidden="true">L.</span>
    </aside>
    <div class="auth-form"><span class="eyebrow accent">Akses akun</span>
      <h1>Selamat datang kembali</h1>
      <p>Masuk untuk mengelola artikelmu.</p>
      <form class="form-stack" method="POST" action="{{ route('login') }}">@csrf <div><label
            for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" required
            value="{{ old('email') }}">
          @error('email')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
        <div><label for="password">Kata sandi</label>
          <div class="password-field"><input id="password" name="password" type="password"
              autocomplete="current-password" required><button type="button" class="password-toggle"
              data-password="password" aria-controls="password" aria-pressed="false" hidden>Tampilkan</button></div>
          @error('password')
            <p class="error">{{ $message }}</p>
          @enderror
        </div><label class="check"><input type="checkbox" name="remember" value="1" @checked(old('remember'))>
          Ingat saya</label><button class="btn" type="submit">Masuk</button>
      </form>
      <p class="hint">Belum punya akun? <a class="textlink" href="{{ route('register') }}">Daftar</a></p>
    </div>
  </section>
@endsection
