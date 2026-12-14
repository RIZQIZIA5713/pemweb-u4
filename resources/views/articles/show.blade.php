@extends('layouts.app')
@section('title', $article->title)
@section('content')
  <article class="reading">
    <a class="textlink" href="{{ route('home') }}">← Kembali ke beranda</a>
    <header class="reading-head"><span class="eyebrow accent">Artikel / Lensa</span>
      <h1>{{ $article->title }}</h1>
      <div class="meta">Oleh {{ $article->user->name }} · {{ $article->created_at->format('d M Y') }}</div>
    </header>@include('partials.article-image', ['class' => 'reading-cover'])<div class="prose">{!! nl2br(e($article->body)) !!}</div>@auth @if ($article->user_id === auth()->id())
      <a class="btn secondary" href="{{ route('articles.edit', $article) }}">Edit artikel</a>
    @endif @endauth
  </article>
@endsection
