@extends('layouts.store')
@section('title', $product->seo_title ?: $product->name.' — '.$product->sku.' | Vigilus Guinée')
@section('meta_description', $product->seo_description ?: ($product->short_description ?: 'Référence '.$product->sku.' : caractéristiques, prix confirmé et demande de devis chez Vigilus Guinée.'))
@section('canonical', route('product.show', $product->slug))
@push('jsonld')
    @php
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'sku' => $product->sku,
            'brand' => ['@type' => 'Brand', 'name' => $product->brand],
            'description' => $product->short_description ?: $product->name,
            'url' => route('product.show', $product->slug),
        ];
        if ($product->images->isNotEmpty()) {
            $data['image'] = $product->images->map(fn ($image) => asset('storage/'.$image->path))->all();
        }
        if (! \App\Support\CatalogPreview::enabled() && $product->price_gnf !== null && ! $product->price_on_request) {
            $data['offers'] = [
                '@type' => 'Offer',
                'url' => route('product.show', $product->slug),
                'priceCurrency' => 'GNF',
                'price' => $product->price_gnf,
                'availability' => $product->stock_qty > 0
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
            ];
        }
    @endphp
    <script type="application/ld+json">@json($data)</script>
    @php
        $breadcrumb = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Boutique', 'item' => route('catalog')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $product->category->name, 'item' => route('category.show', $product->category)],
                ['@type' => 'ListItem', 'position' => 4, 'name' => $product->name, 'item' => route('product.show', $product->slug)],
            ],
        ];
    @endphp
    <script type="application/ld+json">@json($breadcrumb)</script>
@endpush
@section('content')
<div class="container-wide pt-7 lg:pt-10">
    <nav class="flex flex-wrap items-center gap-2 text-xs text-quiet mb-6" aria-label="Fil d'Ariane">
        <a class="hover:text-rouge" href="{{ route('home') }}">Accueil</a><x-store-icon name="chevron-right" :size="13"/>
        <a class="hover:text-rouge" href="{{ route('catalog') }}">Catalogue</a><x-store-icon name="chevron-right" :size="13"/>
        <a class="hover:text-rouge" href="{{ route('category.show', $product->category) }}">{{ $product->category->name }}</a>
    </nav>
    <div class="product-overview">
        <div class="product-intro">
            <p class="product-reference">{{ $product->brand }} <span aria-hidden="true">·</span> <span>{{ $product->sku }}</span></p>
            <h1>{{ $product->name }}</h1>
            @if($product->short_description && $product->short_description !== $product->name)
                <p class="product-intro-description">{{ $product->short_description }}</p>
            @endif
        </div>
        <section class="product-media" data-product-gallery aria-label="Visuels du produit">
            @php $mainImage = $product->images->first(); @endphp
            <div class="gallery-main">
                @if($mainImage)
                    <a id="gallery-large-link" href="{{ asset('storage/'.$mainImage->path) }}" target="_blank" rel="noopener noreferrer"
                       class="block w-full h-full" aria-label="Ouvrir cette photographie en grand">
                        <img id="gallery-main-image" src="{{ asset('storage/'.$mainImage->path) }}"
                             alt="{{ $mainImage->alt ?: $product->name }}" width="780" height="740">
                    </a>
                @else
                    @php $visual = app(\App\Support\CategoryVisuals::class)->for($product->category); @endphp
                    <div class="relative w-full h-full">
                        <img src="{{ $visual['url'] }}" class="preview-detail-category-image"
                             width="780" height="740" alt="Illustration : {{ $visual['label'] }}">
                        <span class="absolute left-4 bottom-4 text-xs font-bold bg-white/95 text-ink px-3 py-2">
                            Illustration de la catégorie
                        </span>
                    </div>
                @endif
            </div>
            @if($product->images->count() > 1)
                <div class="grid grid-cols-5 sm:grid-cols-6 gap-2.5 mt-3" role="group" aria-label="Choisir une photographie">
                    @foreach($product->images->take(6) as $photo)
                        <button type="button" class="gallery-thumbnail"
                                data-gallery-thumb
                                data-gallery-src="{{ asset('storage/'.$photo->path) }}"
                                data-gallery-alt="{{ $photo->alt ?: $product->name }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                aria-label="Afficher la photographie {{ $loop->iteration }} sur {{ min(6, $product->images->count()) }}">
                            <img src="{{ asset('storage/'.$photo->path) }}"
                                 alt="" width="120" height="120" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                        </button>
                    @endforeach
                </div>
                <p class="sr-only" id="gallery-status" aria-live="polite">Photographie 1 affichée</p>
            @endif
        </section>
        <div class="product-order">
            <div class="product-purchase" aria-label="Prix et commande">
                @if($product->display_price_gnf !== null)
                    <p class="product-purchase-price"><x-store-price :amount="$product->display_price_gnf"/></p>
                @else
                    <p class="product-purchase-price text-rouge">Prix sur devis</p>
                @endif
                @if($product->can_order)
                    <p class="product-card-availability is-available mt-2">Disponible sur demande</p>
                @else
                    <p class="text-sm text-quiet mt-2">Notre équipe vous confirme la disponibilité et les délais.</p>
                @endif
                @if($errors->has('cart'))<div class="bg-red-50 text-red-900 text-sm p-3 mt-5" role="alert">{{ $errors->first('cart') }}</div>@endif
                @if($product->can_order)
                    <form action="{{ route('cart.add') }}" method="POST" class="mt-5">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <label for="product-quantity" class="input-label">Quantité</label>
                        <div class="purchase-quantity">
                            <input id="product-quantity" name="quantity" type="number" min="1"
                                   max="{{ \App\Support\CatalogPreview::enabled() ? 100 : min(100, $product->stock_qty) }}" value="1" required inputmode="numeric"
                                   class="field text-center font-bold">
                            <button class="btn-red flex-1" type="submit"><x-store-icon name="cart" :size="19"/> Ajouter au panier</button>
                        </div>
                    </form>
                @endif
                <a class="{{ $product->can_order ? 'btn-light' : 'btn-red' }} w-full mt-3"
                   href="{{ route('quote.create', ['produit' => $product->id]) }}">
                    Demander un devis <x-store-icon name="arrow-right" :size="18"/>
                </a>
            </div>
            @if($product->datasheet_url)
                <a href="{{ $product->datasheet_url }}" target="_blank" rel="noopener noreferrer"
                   class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-rouge hover:underline">
                    <x-store-icon name="file" :size="19"/> Consulter la fiche technique fabricant <x-store-icon name="arrow-right" :size="15"/>
                </a>
            @endif
        </div>
    </div>
    <section class="product-information">
        <div>
            <h2 class="text-2xl font-bold mb-4">Description du produit</h2>
            <div class="prose-vigilus">{{ $product->description ?: 'Contactez notre équipe pour les informations complémentaires.' }}</div>
        </div>
        <div>
            <h2 class="text-2xl font-bold mb-4">Caractéristiques</h2>
            @if($product->specifications)
                <dl class="product-specs border-t border-slate-200">
                    @foreach($product->specifications as $label => $value)
                        <div class="grid grid-cols-[minmax(0,.9fr)_minmax(0,1.1fr)] gap-5 border-b border-slate-200 py-4 text-sm">
                            <dt>{{ $label }}</dt><dd class="font-semibold">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            @else
                <p class="text-sm text-quiet">Caractéristiques complémentaires sur demande.</p>
            @endif
        </div>
    </section>
    @if($related->isNotEmpty())
        <section class="mt-20">
            <div class="flex flex-wrap items-end justify-between gap-5 mb-7">
                <h2 class="section-heading">Dans la même catégorie</h2>
                <a class="section-link" href="{{ route('category.show', $product->category) }}">Toutes les références <x-store-icon name="arrow-right" :size="17"/></a>
            </div>
            <div class="featured-product-grid">
                @foreach($related as $suggestion)
                    @include('store.partials.product-card', ['product' => $suggestion])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
