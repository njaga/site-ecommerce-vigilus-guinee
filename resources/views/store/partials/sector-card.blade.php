<a class="sector-card" href="{{ route('sectors.show', $slug) }}">
    <img src="{{ asset($sector['image']) }}" alt="" width="760" height="500" loading="lazy" decoding="async">
    <div class="sector-card-copy">
        <h3>{{ $sector['name'] }}</h3>
        <p>{{ $sector['summary'] }}</p>
        <span>Voir les solutions <x-store-icon name="arrow-right" :size="17"/></span>
    </div>
</a>
