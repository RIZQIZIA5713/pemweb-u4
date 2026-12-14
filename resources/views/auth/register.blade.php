@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
  <section class="auth-layout">
    <aside class="auth-aside"><span class="eyebrow">Lensa / Ruang penulis</span>
      <h2>Ruang untuk<br>para penulis<span>.</span></h2>
      <p>Tulis, terbitkan, dan kelola artikel di Lensa.</p><span class="auth-mark" aria-hidden="true">L.</span>
    </aside>
    <div class="auth-form"><span class="eyebrow accent">Bergabung</span>
      <h1>Buat akun</h1>
      <p>Mulai perjalananmu sebagai penulis.</p>
      <form class="form-stack" method="POST" action="{{ route('register') }}">@csrf <div><label
            for="name">Nama</label><input id="name" name="name" type="text" autocomplete="name" required
            value="{{ old('name') }}">
          @error('name')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
        <div><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email"
            required value="{{ old('email') }}">
          @error('email')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
        <div><label for="password">Kata sandi</label>
          <div class="password-field"><input id="password" name="password" type="password" autocomplete="new-password"
              required minlength="8"><button type="button" class="password-toggle" data-password="password"
              aria-controls="password" aria-pressed="false" hidden>Tampilkan</button></div>
          @error('password')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
        <div><label for="password_confirmation">Konfirmasi kata sandi</label>
          <div class="password-field"><input id="password_confirmation" name="password_confirmation" type="password"
              autocomplete="new-password" required minlength="8"><button type="button" class="password-toggle"
              data-password="password_confirmation" aria-controls="password_confirmation" aria-pressed="false"
              hidden>Tampilkan</button></div>
          @error('password_confirmation')
            <p class="error">{{ $message }}</p>
          @enderror
        </div><button class="btn" type="submit">Daftar</button>
      </form>
      <p class="hint">Sudah punya akun? <a class="textlink" href="{{ route('login') }}">Masuk</a></p>
    </div>
  </section>
@endsection
