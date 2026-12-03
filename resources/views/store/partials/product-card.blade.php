@php $photo = $product->images->first(); @endphp
<article class="product-card">
    <div class="product-card-media">
        @if($photo)
            <img src="{{ asset('storage/'.$photo->path) }}" alt="{{ $photo->alt ?: $product->name }}"
                 width="460" height="410" loading="lazy" decoding="async">
        @else
            <div class="product-card-placeholder">
                <x-store-icon name="package" :size="30"/>
                <span>Visuel à venir</span>
            </div>
        @endif
    </div>
    <div class="product-card-body">
        <p id="card-reference-{{ $product->id }}" class="product-card-meta">{{ $product->sku }}</p>
        <h3 class="product-card-name">
            <a class="product-card-link" aria-describedby="card-reference-{{ $product->id }}" href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
        </h3>
        @if($showSpecifications ?? true)
            <x-product-spec-summary :specifications="$product->specifications" />
        @endif
        <div class="product-card-footer">
            <div>
                <strong class="product-card-price"><x-store-price :amount="$product->display_price_gnf"/></strong>
                @if($product->display_price_gnf !== null || $product->can_order)
                    <p class="product-card-availability {{ $product->can_order ? 'is-available' : '' }}">
                        {{ $product->can_order ? 'Disponible sur demande' : 'Disponibilité à confirmer' }}
                    </p>
                @endif
            </div>
            <span class="product-card-arrow"><x-store-icon name="arrow-right" :size="17"/></span>
        </div>
    </div>
</article>
