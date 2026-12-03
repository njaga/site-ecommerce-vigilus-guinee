@php
    $featured = ($variant ?? '') === 'featured';
    $heading = ($heading ?? 'h2') === 'h3' ? 'h3' : 'h2';
@endphp
<article @class(['journal-card', 'journal-card-featured' => $featured])>
    @if($post->cover_url)
        <div class="journal-card-image">
            <img src="{{ $post->cover_url }}" alt="{{ $post->cover_alt }}"
                 width="{{ $featured ? 900 : 550 }}" height="{{ $featured ? 650 : 400 }}"
                 loading="{{ $featured ? 'eager' : 'lazy' }}" decoding="async">
        </div>
    @endif
    <div class="journal-card-content">
        <div class="journal-card-meta">
            <span>{{ $post->category }}</span>
            <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->locale('fr')->translatedFormat('d M Y') }}</time>
        </div>
        <{{ $heading }} class="journal-card-title">
            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
        </{{ $heading }}>
        <p class="journal-card-excerpt">{{ $post->excerpt }}</p>
        <span class="journal-card-read" aria-hidden="true"><x-store-icon name="arrow-right" :size="19"/></span>
    </div>
</article>
