<section id="notre-reseau" class="group-network storefront-section" aria-labelledby="network-title">
    <div class="container-wide">
        <div class="section-topline">
            <h2 class="section-heading" id="network-title">Filiales du Groupe Vigilus</h2>
            <a class="section-link" href="{{ route('about') }}#nos-filiales">Découvrir nos filiales <x-store-icon name="arrow-right" :size="16"/></a>
        </div>
        <ul class="group-locations">
            @foreach(config('group.locations') as $location)
                <li class="group-location">
                    <img src="{{ asset('images/flags/'.$location['code'].'.svg') }}" alt="" width="42" height="28" loading="lazy">
                    <strong>{{ $location['name'] }}</strong>
                    @if(isset($location['url']))
                        <a class="group-location-link" href="{{ $location['url'] }}" target="_blank" rel="noopener noreferrer"
                           aria-label="Site de Vigilus — {{ $location['name'] }} (nouvel onglet)">
                            <span>Voir le site</span><span aria-hidden="true">↗</span>
                        </a>
                    @elseif(strtoupper($location['code']) === config('site.country'))
                        <span class="group-location-current">Ce site</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</section>
