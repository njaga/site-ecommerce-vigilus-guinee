@extends('layouts.store')
@section('title', 'Journal & conseils sécurité électronique | Vigilus Guinée')
@section('meta_description', 'Articles, conseils et actualités sur les caméras, la vidéosurveillance, les enregistreurs et les équipements de sécurité électronique en Guinée.')
@section('canonical', route('solution.videosurveillance'))
@section('content')
<section class="editorial-hero">
    <div class="container-wide editorial-heading">
        <h1 class="editorial-title">Journal et conseils</h1>
        <p class="editorial-intro">Guides et actualités sur la vidéosurveillance et les équipements de sécurité.</p>
    </div>
</section>
<section class="container-wide journal-page" aria-label="Articles">

    @if($primary)
        <div class="journal-feature-grid">
            @include('store.blog.partials.card', ['post' => $primary, 'variant' => 'featured'])
            @foreach($secondary as $post)
                @include('store.blog.partials.card', ['post' => $post])
            @endforeach
        </div>
        @if($remaining->isNotEmpty())
            <div class="journal-more-header">
                <h2>Autres articles</h2>
            </div>
            <div class="journal-more-grid">
                @foreach($remaining as $post)
                    @include('store.blog.partials.card', ['post' => $post, 'heading' => 'h3'])
                @endforeach
            </div>
        @endif
        <div class="journal-pagination">{{ $posts->links() }}</div>
    @else
        <div class="journal-empty">
            <h2>Aucun article publié</h2>
            <p>Le catalogue présente les équipements et leurs caractéristiques.</p>
            <a class="btn-light mt-5" href="{{ route('catalog') }}">Voir le catalogue <x-store-icon name="arrow-right" :size="16"/></a>
        </div>
    @endif
</section>
@endsection
