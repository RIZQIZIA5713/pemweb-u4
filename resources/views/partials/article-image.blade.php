<img class="{{ $class ?? 'cover' }}" src="{{ $article->image ?: asset('lensa-placeholder.svg') }}"
  alt="Ilustrasi artikel: {{ $article->title }}"
  onerror="this.onerror=null;this.src='{{ asset('lensa-placeholder.svg') }}'" loading="lazy">
