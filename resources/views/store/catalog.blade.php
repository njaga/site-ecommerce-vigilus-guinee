@extends('layouts.store')
@section('title', $category?->seo_title ?: (($category ? $category->name : 'Catalogue Dahua').' à Conakry | Vigilus Guinée'))
@section('meta_description', $category?->seo_description ?: 'Explorez les caméras, enregistreurs, kits, contrôle d’accès et accessoires chez Vigilus Guinée. Recherche par modèle, prix vérifiés et devis à Conakry.')
@section('canonical', ($category ? route('category.show', $category) : route('catalog')).(request()->integer('page') > 1 ? '?page='.request()->integer('page') : ''))
@section('robots', (request()->hasAny(['q', 'tri', 'en_stock', 'categorie']) || ($category && $products->total() === 0)) ? 'noindex,follow' : 'index,follow')
@if($category)
@push('jsonld')
    @php
        $breadcrumbs = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Boutique', 'item' => route('catalog')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $category->name, 'item' => route('category.show', $category)],
            ],
        ];
    @endphp
    <script type="application/ld+json">@json($breadcrumbs)</script>
@endpush
@endif
@section('content')
@php
    $listingRoute = $category ? route('category.show', $category) : route('catalog');
    $legacyCategory = $category ? null : request('categorie');
    $listingContext = array_filter(['categorie' => $legacyCategory]);
    $sortOptions = [
        '' => 'Les plus récents',
        'nom' => 'Nom A–Z',
        'prix-croissant' => 'Prix croissant',
        'prix-decroissant' => 'Prix décroissant',
    ];
    $sort = request('tri');
    $sort = is_string($sort) && array_key_exists($sort, $sortOptions) ? $sort : '';
    $inStock = request()->boolean('en_stock');
    $activeFilters = array_filter([
        'q' => $search !== '' ? '« '.$search.' »' : null,
        'tri' => $sort !== '' ? $sortOptions[$sort] : null,
        'en_stock' => $inStock ? 'En stock' : null,
    ]);
    $filterQuery = array_filter(['q' => $search, 'tri' => $sort, 'en_stock' => $inStock ? '1' : null], fn ($value) => $value !== '' && $value !== null);
    $clearUrl = $listingRoute.($listingContext ? '?'.http_build_query($listingContext) : '');
@endphp
<section class="catalog-heading">
    <div class="container-wide catalog-heading-inner">
        <nav class="text-xs text-quiet flex flex-wrap items-center gap-2 mb-4" aria-label="Fil d'Ariane">
            <a href="{{ route('home') }}" class="hover:text-rouge">Accueil</a>
            <x-store-icon name="chevron-right" :size="13"/>
            @if($category)<a href="{{ route('catalog') }}" class="hover:text-rouge">Catalogue</a>
                <x-store-icon name="chevron-right" :size="13"/><span>{{ $category->name }}</span>
            @else<span>Catalogue Dahua</span>@endif
        </nav>

        <div class="flex flex-wrap justify-between items-end gap-4">
            <div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">{{ $category ? $category->name : 'Nos équipements' }}</h1>
                <p class="text-quiet max-w-3xl mt-4 leading-relaxed">{{ $category?->description ?: 'Caméras, enregistreurs, contrôle d’accès et alarmes Dahua.' }}</p>
            </div>
            <a href="{{ route('quote.create') }}" class="btn-light text-sm">Demander un devis <x-store-icon name="arrow-right" :size="17"/></a>
        </div>
    </div>
</section>
<div class="container-wide catalog-layout">
    <aside class="catalog-sidebar self-start">
        <details class="catalog-filters" id="catalog-filters" @if($activeFilters && $products->isEmpty()) open @endif>
            <summary class="catalog-filters-summary lg:hidden">
                <span class="flex items-center gap-2"><x-store-icon name="filter" :size="18"/> Filtres et tri</span>
                <x-store-icon name="chevron-down" :size="19"/>
            </summary>
            <form class="catalog-filters-body" action="{{ $listingRoute }}" method="GET">
                @if($legacyCategory)
                    <input type="hidden" name="categorie" value="{{ $legacyCategory }}">
                @endif
                <div class="hidden lg:block text-sm font-bold">Filtres et tri</div>
                <div><label class="input-label" for="product-query">Rechercher</label>
                    <input id="product-query" name="q" type="search" class="field text-sm" value="{{ $search }}" placeholder="Caméra, NVR, modèle…"></div>
                <div><label class="input-label" for="sort">Trier par</label>
                    <select name="tri" id="sort" class="field text-sm">
                        @foreach($sortOptions as $value => $label)
                            <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                        @endforeach
                    </select></div>
                <label class="catalog-filter-label"><input class="accent-rouge" type="checkbox" name="en_stock" value="1" @checked($inStock)> En stock uniquement</label>
                <button class="btn-red w-full text-sm" type="submit">Afficher les résultats</button>
            </form>
        </details>
        <nav class="catalog-category-links" aria-label="Familles d'équipements">
            <h2 id="catalog-categories-title" class="text-xs uppercase tracking-widest font-extrabold text-quiet mb-4">Catégories</h2>
            <div class="catalog-category-scroll" tabindex="0" role="region" aria-labelledby="catalog-categories-title">
            <a href="{{ route('catalog') }}" @class(['catalog-category-link', 'is-current' => ! $category && ! $legacyCategory]) @if(! $category && ! $legacyCategory) aria-current="page" @endif>
                <span class="catalog-category-all"><x-store-icon name="package" :size="20"/></span>
                <span>Tout le catalogue</span><x-store-icon name="chevron-right" :size="14"/></a>
            @foreach($categories as $item)
                @php $categoryVisual = app(\App\Support\CategoryVisuals::class)->for($item); @endphp
                <a href="{{ route('category.show', $item) }}" @class(['catalog-category-link', 'is-current' => ($category?->slug ?? $legacyCategory) === $item->slug]) @if(($category?->slug ?? $legacyCategory) === $item->slug) aria-current="page" @endif>
                    <img class="catalog-category-thumbnail" src="{{ $categoryVisual['url'] }}" alt="" width="40" height="40" loading="lazy">
                    <span>{{ $item->name }}</span><x-store-icon name="chevron-right" :size="14"/>
                </a>
            @endforeach
            </div>
        </nav>
    </aside>
    <div class="min-w-0">
        <div class="catalog-results-bar">
            <p><strong>{{ $products->total() }}</strong> {{ $products->total() > 1 ? 'références' : 'référence' }}</p>
            @if($activeFilters)
                <ul class="catalog-active-filters" aria-label="Filtres actifs">
                    @foreach($activeFilters as $key => $label)
                        @php $remainingFilters = $listingContext + array_diff_key($filterQuery, [$key => true]); @endphp
                        <li><a class="catalog-filter-chip" href="{{ $listingRoute.($remainingFilters ? '?'.http_build_query($remainingFilters) : '') }}" aria-label="Retirer le filtre {{ $label }}">
                            {{ $label }} <x-store-icon name="close" :size="13"/>
                        </a></li>
                    @endforeach
                    <li><a class="catalog-filter-reset" href="{{ $clearUrl }}">Tout effacer</a></li>
                </ul>
            @endif
        </div>
        @if($products->count())
            <div class="catalog-product-grid">
                @foreach($products as $product)
                    @include('store.partials.product-card', ['product' => $product])
                @endforeach
            </div>
            {{ $products->onEachSide(1)->links('pagination.vigilus') }}
                @if(config('seo.quote_catalog_indexing') && $category?->slug === 'detection-incendie' && request()->getQueryString() === null)
                    <aside class="storefront-empty mt-6" aria-label="Autre référence sur devis">
                        <p class="text-sm font-bold">Autre référence sur devis</p>
                        <h2 class="mt-2 text-lg font-extrabold">HY-FC-LP-2X1.5-P120-100</h2>
                        <p class="mt-2 text-sm text-quiet">Pour cette référence, demandez les informations techniques et un devis à notre équipe.</p>
                        <a href="{{ route('quote.create') }}" class="btn-red mt-4 text-sm">Demander un devis pour cette référence</a>
                    </aside>
                @endif
        @else
            <div class="storefront-empty catalog-empty">
                <x-store-icon name="search" :size="35" class="text-slate-400 mx-auto"/>
                <h2 class="text-xl font-extrabold mt-5">Aucune référence pour cette sélection</h2>
                <p class="text-sm text-quiet mt-3 max-w-md mx-auto">Vérifiez la référence ou retirez un filtre pour élargir la recherche.</p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ $activeFilters ? $clearUrl : route('catalog') }}" class="btn-light text-sm">{{ $activeFilters ? 'Effacer les filtres' : 'Tout le catalogue' }}</a>
                    <a href="{{ route('quote.create') }}" class="btn-red text-sm">Demander un devis</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
