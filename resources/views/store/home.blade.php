@extends('layouts.store')
@section('title', 'Caméras Dahua et équipements de sécurité à Conakry | Vigilus Guinée')
@section('meta_description', 'Caméras, enregistreurs et contrôle d’accès : trouvez vos équipements Dahua et demandez votre devis auprès de Vigilus Guinée à Conakry.')
@section('content')
<section class="guinee-hero" aria-label="Équipements Dahua à Conakry">
    <div class="container-wide">
        <div class="guinee-hero-frame" data-store-intro>
            <div class="storefront-hero-copy">
                <p class="guinee-hero-location">Sécurité électronique</p>
                <h1>Équipements Dahua <span>à Conakry</span></h1>
                <p class="guinee-hero-description">Caméras, enregistreurs, contrôle d’accès et détection incendie. Notre équipe vous aide à choisir le matériel adapté à votre site.</p>
                <div class="guinee-hero-actions">
                    <a href="{{ route('catalog') }}" class="btn-red">Voir le catalogue <x-store-icon name="arrow-right" :size="18"/></a>
                    <a href="{{ route('quote.create') }}" class="guinee-hero-quote">Demander un devis</a>
                </div>
            </div>
            <div class="guinee-hero-media">
                <img src="{{ asset(config('site.hero_illustration_url')) }}" alt=""
                     width="768" height="513" fetchpriority="high" decoding="async">
            </div>
        </div>
    </div>
</section>
@foreach([
    ['id' => 'home-bestsellers-title', 'title' => 'Nos meilleures ventes', 'products' => $bestSellers],
    ['id' => 'home-selection-title', 'title' => 'Notre sélection', 'products' => $featured],
] as $shelf)
    @if($shelf['products']->isNotEmpty())
        <section class="home-selection storefront-section" aria-labelledby="{{ $shelf['id'] }}">
            <div class="container-wide">
                <div class="section-topline">
                    <h2 class="section-heading" id="{{ $shelf['id'] }}">{{ $shelf['title'] }}</h2>
                    <a class="section-link" href="{{ route('catalog') }}">Tous les équipements <x-store-icon name="arrow-right" :size="17"/></a>
                </div>
                <div class="featured-product-grid" data-store-reveal>
                    @foreach($shelf['products'] as $product)
                        @include('store.partials.product-card')
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endforeach
<section class="container-wide storefront-section home-categories" aria-labelledby="home-category-title">
    <div class="section-topline">
        <h2 class="section-heading" id="home-category-title">Équipements par catégorie</h2>
        <a class="section-link" href="{{ route('catalog') }}">Tout le catalogue <x-store-icon name="arrow-right" :size="17"/></a>
    </div>
    @if($categories->isNotEmpty())
        <div class="home-category-grid" data-store-reveal>
            @foreach($categories as $category)
                @php $illustration = app(\App\Support\CategoryVisuals::class)->for($category); @endphp
                <x-store-image-tile :href="route('category.show', $category)" :image="$illustration['url']" :label="$category->name" />
            @endforeach
        </div>
    @else
        <div class="storefront-empty"><h3>Catalogue en préparation</h3><p>Indiquez-nous les équipements recherchés pour recevoir un devis.</p><a href="{{ route('quote.create') }}" class="btn-red">Demander un devis</a></div>
    @endif
</section>
@if($aisles->isNotEmpty())
    <div class="container-wide home-aisles">
        @foreach($aisles as $slug => $aisle)
            @php $category = $aisle['category']; @endphp
            <section class="home-aisle home-aisle--{{ $aisle['tone'] }}" aria-labelledby="rayon-{{ $slug }}">
                <header class="home-aisle-heading">
                    <p class="home-aisle-category">{{ $category->name }}</p>
                    <h2 id="rayon-{{ $slug }}">{{ $aisle['title'] }}</h2>
                    <a class="home-aisle-link" href="{{ route('category.show', $category) }}" aria-label="Voir le rayon {{ $category->name }}">
                        Voir le rayon <x-store-icon name="arrow-right" :size="17"/>
                    </a>
                </header>
                <div class="home-aisle-products" tabindex="0" role="region" aria-label="Produits du rayon {{ $category->name }}">
                    @foreach($category->products as $product)
                        @include('store.partials.product-card', ['showSpecifications' => false])
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
@endif
<section class="container-wide home-project" aria-labelledby="home-quote-title">
    <div>
        <h2 id="home-quote-title" class="section-heading">Devis matériel</h2>
        <p>Précisez les références et les quantités. L’équipe vous confirme le prix, le stock et les délais.</p>
    </div>
    <a href="{{ route('quote.create') }}" class="btn-red">Demander un devis <x-store-icon name="arrow-right" :size="18"/></a>
</section>
<section class="home-sectors storefront-section" aria-labelledby="home-sectors-title">
    <div class="container-wide">
        <div class="section-topline">
            <h2 class="section-heading" id="home-sectors-title">Solutions par secteur</h2>
            <a href="{{ route('sectors.index') }}" class="section-link">Tous les secteurs <x-store-icon name="arrow-right" :size="17"/></a>
        </div>
        <div class="home-category-grid" data-store-reveal>
            @foreach(array_slice(config('sectors'), 0, 4, true) as $slug => $sector)
                <x-store-image-tile :href="route('sectors.show', $slug)" :image="asset($sector['image'])" :label="$sector['name']" />
            @endforeach
        </div>
    </div>
</section>
@include('store.partials.clients', ['compact' => true])
@include('store.partials.training')
@include('store.partials.group-network')
@include('store.partials.certifications-summary')
@endsection
