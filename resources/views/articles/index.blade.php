@extends('layouts.app')
@section('title', 'Kelola artikel')
@section('content')
  <div class="workspace-head">
    <div><span class="eyebrow accent">Ruang redaksi</span>
      <h1>Artikel</h1>
      <p>Telusuri semua tulisan dan kelola artikel milikmu.</p>
    </div><a class="btn" href="{{ route('articles.create') }}">+ Artikel baru</a>
  </div>
  <div class="panel list">
    <div class="section-head">
      <h2>Daftar artikel</h2><span class="meta">{{ $articles->total() }} artikel</span>
    </div>
    @forelse($articles as $article)
      <article class="list-row">@include('partials.article-image', ['class' => 'thumb'])<div class="grow">
          <h3><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
          <div class="meta">{{ $article->user->name }} · {{ $article->created_at->format('d M Y') }}</div>
        </div>
        <div class="actions">
          @if ($article->user_id === auth()->id())
            <a class="btn secondary" href="{{ route('articles.edit', $article) }}">Edit</a>
            <form action="{{ route('articles.destroy', $article) }}" method="POST"
              onsubmit="return confirm('Hapus artikel ini secara permanen?')">@csrf @method('DELETE')<button
              class="btn danger" type="submit">Hapus</button></form>@else<a class="textlink"
              href="{{ route('articles.show', $article) }}">Baca ↗</a>
          @endif
        </div>
    </article>@empty<div class="empty">
        <h2>Belum ada artikel.</h2><a class="btn" href="{{ route('articles.create') }}">Mulai menulis</a>
      </div>
    @endforelse
  </div>
  @if ($articles->hasPages())
    <nav class="pagination-wrap" aria-label="Halaman artikel">
      @if ($articles->onFirstPage())
      <span class="page-disabled">← Sebelumnya</span>@else<a class="btn secondary"
          href="{{ $articles->previousPageUrl() }}" rel="prev">← Sebelumnya</a>
      @endif
      <span class="meta">Halaman {{ $articles->currentPage() }} dari {{ $articles->lastPage() }}</span>
      @if ($articles->hasMorePages())
      <a class="btn secondary" href="{{ $articles->nextPageUrl() }}" rel="next">Selanjutnya →</a>@else<span
          class="page-disabled">Selanjutnya →</span>
      @endif
    </nav>
  @endif
@endsection
