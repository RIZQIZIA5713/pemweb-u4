@extends('layouts.app')
@section('title', 'Edit artikel')
@section('content')
  <div class="editor">
    <a class="textlink" href="{{ route('articles.index') }}">← Daftar artikel</a>
    <div class="workspace-head">
      <div><span class="eyebrow accent">Ruang redaksi / Editor</span>
        <h1>Edit artikel</h1>
        <p>Susun cerita yang ingin kamu bagikan.</p>
      </div>
    </div>
    <form class="panel form-stack" data-editor method="POST" action="{{ route('articles.update', $article) }}">@csrf
      @method('PUT')<div>
        <div class="field-head"><label for="title">Judul artikel</label><span class="meta" id="title-count"></span>
        </div><input id="title" name="title" required maxlength="255" value="{{ old('title', $article->title) }}"
          placeholder="Judul yang menarik">
        @error('title')
          <p class="error">{{ $message }}</p>
        @enderror
      </div>
      <div><label for="image">URL gambar <span class="meta">(opsional)</span></label><input id="image"
          name="image" type="url" maxlength="255" value="{{ old('image', $article->image) }}"
          placeholder="https://...">
        <p class="hint">Jika kosong, ilustrasi bawaan akan ditampilkan.</p>
        @error('image')
          <p class="error">{{ $message }}</p>
        @enderror
      </div>
      <figure class="editor-preview"><img id="image-preview" src="{{ asset('lensa-placeholder.svg') }}"
          data-fallback="{{ asset('lensa-placeholder.svg') }}" alt="Pratinjau gambar artikel">
        <figcaption class="meta" id="image-status">Pratinjau gambar</figcaption>
      </figure>
      <div>
        <div class="field-head"><label for="body">Isi artikel</label><span class="meta" id="word-count"></span>
        </div>
        <textarea id="body" name="body" rows="12" required placeholder="Mulai menulis di sini...">{{ old('body', $article->body) }}</textarea>
        @error('body')
          <p class="error">{{ $message }}</p>
        @enderror
      </div>
      <div class="actions"><button class="btn" type="submit">Simpan perubahan</button><a class="btn secondary"
          href="{{ route('articles.index') }}">Batal</a></div>
    </form>
  </div>
@endsection
