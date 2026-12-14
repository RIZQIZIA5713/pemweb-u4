@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
  <div class="workspace-head">
    <div><span class="eyebrow accent">Ruang redaksi</span>
      <h1>Halo, {{ $user->name }}.</h1>
      <p>Kelola tulisan dan pantau aktivitas editorial.</p>
    </div><a class="btn" href="{{ route('articles.create') }}">+ Tulis artikel</a>
  </div>
  <div class="stats">
    <div class="panel"><span class="eyebrow">Total artikel</span><strong>{{ $totalArticles }}</strong>
      <p>Seluruh artikel terbit</p>
    </div>
    <div class="panel"><span class="eyebrow">Artikel saya</span><strong>{{ $myArticles }}</strong>
      <p>Tulisan dari akunmu</p>
    </div>
    <div class="panel"><span class="eyebrow">Akses cepat</span>
      <h3>Kelola tulisan</h3><a class="textlink" href="{{ route('articles.index') }}">Buka daftar artikel ↗</a>
    </div>
  </div>
  <div class="section-head">
    <h2>Aktivitas terbaru</h2><a class="textlink" href="{{ route('articles.index') }}">Semua artikel ↗</a>
  </div>
  <div class="panel list">
    @forelse($latestArticles as $article)
      <article class="list-row">@include('partials.article-image', ['class' => 'thumb'])<div class="grow">
          <h3><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
          <div class="meta">{{ $article->user->name }} · {{ $article->created_at->format('d M Y') }}</div>
      </div><a class="textlink" href="{{ route('articles.show', $article) }}">Baca ↗</a></article>@empty<div
        class="dashboard-empty">
        <p>Belum ada artikel terbaru.</p><a class="textlink" href="{{ route('articles.create') }}">Tulis artikel pertama
          →</a>
      </div>
    @endforelse
  </div>
@endsection
