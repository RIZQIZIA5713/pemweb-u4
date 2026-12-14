@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
  <section class="intro">
    <div class="eyebrow">Portal editorial / {{ now()->format('d.m.Y') }}</div>
    <h1>Berita &amp; <em>perspektif.</em></h1>
    <div class="intro-side">
      <p>Baca tulisan terbaru dari para penulis Lensa.</p><a class="textlink" href="#terbaru">Jelajahi berita ↓</a>
    </div>
  </section>
  <section id="terbaru">
    <div class="section-head">
      <h2>Berita terbaru</h2><span class="eyebrow">Edisi terkini</span>
    </div>
    @forelse($articles as $article)
      @if ($loop->first)
        <article class="featured"><a href="{{ route('articles.show', $article) }}">@include('partials.article-image')</a>
          <div class="feature-copy"><span class="eyebrow accent">Sorotan / 01</span>
            <h2><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h2>
            <p>{{ \Illuminate\Support\Str::limit($article->body, 220) }}</p>
            <div class="meta">{{ $article->user->name }} · {{ $article->created_at->format('d M Y') }}</div><a
              class="textlink" href="{{ route('articles.show', $article) }}">Baca artikel ↗</a>
          </div>
        </article>
        @if (!$loop->last)
          <div class="news-grid">
        @endif
      @else<article class="story"><a href="{{ route('articles.show', $article) }}">@include('partials.article-image')</a>
          <div class="meta">{{ $article->created_at->format('d M Y') }} · {{ $article->user->name }}</div>
          <h3><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
          <p>{{ \Illuminate\Support\Str::limit($article->body, 120) }}</p><a class="textlink"
            href="{{ route('articles.show', $article) }}">Baca selengkapnya ↗</a>
        </article>
        @if ($loop->last)
          </div>
        @endif
      @endif
    @empty<div class="empty"><span class="eyebrow accent">Belum ada publikasi</span>
        <h2>Belum ada artikel.</h2>
        <p>Artikel yang diterbitkan akan muncul di sini.</p>@auth<a class="btn"
          href="{{ route('articles.create') }}">Tulis artikel pertama</a>@else<a class="btn"
          href="{{ route('register') }}">Bergabung sebagai penulis</a>@endauth
      </div>
    @endforelse
  </section>
@endsection
