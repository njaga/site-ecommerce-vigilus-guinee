@extends('layouts.store')
@section('title', 'Fournisseur Dahua à Conakry | À propos de Vigilus Guinée')
@section('meta_description', 'Vigilus Guinée fournit à Conakry des équipements Dahua de vidéosurveillance, de contrôle d’accès et de détection incendie. Découvrez notre rôle et comment demander un devis.')
@section('canonical', route('about'))
@section('content')
<section class="editorial-hero about-intro">
    <div class="container-wide editorial-hero-layout">
        <div>
            <h1 class="editorial-title">Votre fournisseur Dahua à Conakry</h1>
            <p class="editorial-intro">Vigilus Guinée représente Dahua en Guinée au sein de Vigilus Groupe SA. Nous vous accompagnons du choix des équipements jusqu’à la préparation de votre commande.</p>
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
<section class="container-wide storefront-section about-offer" aria-labelledby="about-offer-title">
    <div class="section-topline">
        <h2 class="section-heading" id="about-offer-title">Équipements de sécurité à Conakry</h2>
        <a class="section-link" href="{{ route('catalog') }}">Tout le catalogue <x-store-icon name="arrow-right" :size="17"/></a>
    </div>
    <p class="about-lead">Nous fournissons du matériel aux installateurs, aux entreprises et aux établissements qui équipent leurs locaux. Un besoin courant peut combiner plusieurs familles de produits.</p>
    <div class="about-offer-grid">
        @foreach([
            ['cameras-ip', 'Vidéosurveillance', 'Caméras IP et enregistreurs pour couvrir les accès et conserver les images.', 'Caméra'],
            ['controle-dacces', 'Contrôle d’accès', 'Lecteurs, contrôleurs et accessoires pour gérer les droits d’entrée.', 'Contrôle d’accès'],
            ['detection-incendie', 'Détection incendie', 'Détecteurs, déclencheurs et centrales pour signaler un départ de feu.', 'Incendie'],
        ] as [$slug, $title, $description, $keyword])
            @php $category = $aboutCategories->get($slug); @endphp
            <a class="about-offer-card" href="{{ $category ? route('category.show', $category) : route('catalog', ['q' => $keyword]) }}">
                <img src="{{ asset('images/categories/'.$slug.'.webp') }}" alt="" width="660" height="500" loading="lazy" decoding="async">
                <div>
                    <h3>{{ $title }}</h3>
                    <p>{{ $description }}</p>
                    <span>Voir les équipements <x-store-icon name="arrow-right" :size="16"/></span>
                </div>
            </a>
        @endforeach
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
