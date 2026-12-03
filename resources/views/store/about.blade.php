@extends('layouts.store')
@section('title', 'À propos de Vigilus Guinée | Distribution d’équipements de sécurité à Conakry')
@section('meta_description', 'Découvrez Vigilus Guinée, implantation de Vigilus Groupe SA dédiée à la distribution d’équipements électroniques professionnels à Conakry, son approche et son réseau.')
@section('canonical', route('about'))
@section('content')
<section class="editorial-hero">
    <div class="container-wide editorial-hero-layout">
        <div>
            <h1 class="editorial-title">Vigilus Guinée</h1>
            <p class="editorial-intro">À Conakry, nous distribuons des équipements de sécurité électronique pour les installateurs, les entreprises et les sites professionnels.</p>
            <div class="editorial-actions">
                <a href="{{ route('catalog') }}" class="btn-red">Voir le catalogue <x-store-icon name="arrow-right" :size="18"/></a>
                <a href="{{ route('contact') }}" class="btn-light">Nous contacter</a>
            </div>
        </div>
        <figure class="editorial-media">
            <img src="{{ asset('images/groupe/videosurveillance.webp') }}" alt="Caméra de vidéosurveillance" width="980" height="760" fetchpriority="high">
        </figure>
    </div>
</section>
@include('store.partials.why-us')
@include('store.partials.clients')
@include('store.partials.partners')
@include('store.partials.training')
@include('store.partials.group-network')
@include('store.partials.certifications')
<section id="nos-filiales" class="container-wide storefront-section">
    <div class="section-topline"><h2 class="section-heading">Filiales du Groupe au Sénégal</h2></div>
    <div class="subsidiary-grid">
        @foreach(config('group.subsidiaries') as $subsidiary)
            <article class="subsidiary-card">
                @if($subsidiary['logo'])
                    <div class="subsidiary-logo-slot">
                        <img src="{{ $subsidiary['logo'] }}" alt="" width="180" height="80" loading="lazy">
                    </div>
                @endif
                <h3>{{ $subsidiary['name'] }}</h3>
                @if(isset($subsidiary['detail']))<p>{{ $subsidiary['detail'] }}</p>@endif
                @if(isset($subsidiary['url']))<a class="section-link mt-3" href="{{ $subsidiary['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Visiter le site de {{ $subsidiary['name'] }} (nouvel onglet)">Voir le site <x-store-icon name="arrow-right" :size="15"/></a>@endif
            </article>
        @endforeach
    </div>
</section>
@endsection
