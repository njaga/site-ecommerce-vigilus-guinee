<footer class="store-footer">
    <div class="container-wide">
        <div class="store-footer-main">
            <div class="store-footer-brand-block">
                <a href="{{ route('home') }}" class="store-footer-brand-link">
                    <img src="{{ asset(config('site.brand_logo_url')) }}" width="80" height="68" loading="lazy" alt="">
                    <span>Vigilus Guinée</span>
                </a>
                <p>{{ config('group.dahua_statement') }} Équipements, conseil et formations à Conakry.</p>
                <div class="store-footer-certifications">
                    <img src="{{ asset('images/certifications/iso-certifications.png') }}" width="1024" height="304" loading="lazy"
                         alt="ISO 9001, ISO 14001, ISO 45001 et ISO 29001">
                </div>
                <small>Certifications du Groupe Vigilus</small>
            </div>
            <nav class="store-footer-nav" aria-label="Pages de la boutique">
                <h2>Explorer</h2>
                <a href="{{ route('catalog') }}">Notre catalogue</a>
                <a href="{{ route('sectors.index') }}">Secteurs d’activité</a>
                <a href="{{ route('training.index') }}">Formations</a>
                <a href="{{ route('solution.videosurveillance') }}">Journal & conseils</a>
                <a href="{{ route('about') }}">À propos</a>
            </nav>
            <nav class="store-footer-nav" aria-label="Liens utiles">
                <h2>Liens utiles</h2>
                <a href="{{ route('quote.create') }}">Demande de devis</a>
                <a href="{{ route('cart.index') }}">Mon panier</a>
                <a href="{{ route('contact') }}">Contact et localisation</a>
                <a href="{{ route('sitemap') }}">Plan du site</a>
            </nav>
            <div class="store-footer-contact">
                <h2>Nous joindre</h2>
                @include('store.partials.contact-details', ['compact' => true])
                <div class="store-footer-whatsapp">
                    @include('store.partials.whatsapp')
                </div>
                <div class="store-footer-project">
                    <p>Un projet à équiper ?</p>
                    <a href="{{ route('quote.create') }}">Demander un devis <x-store-icon name="arrow-right" :size="17"/></a>
                </div>
            </div>
        </div>
        <nav class="store-footer-network" aria-label="Réseau Vigilus">
            <h2>Réseau Vigilus</h2>
            <a href="https://groupevigilus.com/">Groupe Vigilus</a>
            @foreach(config('group.locations') as $location)
                @isset($location['url'])
                    <a href="{{ $location['url'] }}">{{ $location['name'] }}</a>
                @endisset
            @endforeach
        </nav>
        <div class="store-footer-bottom">
            <p>© {{ date('Y') }} Vigilus Groupe SA · Guinée</p>
            <nav aria-label="Informations légales">
                @if($vigCanonicalProduction ?? false)
                    <button type="button" data-vig-cookie-settings hidden>Préférences de cookies</button>
                @endif
                <a href="{{ route('legal.mentions') }}">Mentions légales</a>
                <a href="{{ route('legal.privacy') }}">Confidentialité</a>
                <a href="{{ route('legal.sales') }}">Conditions commerciales</a>
            </nav>
        </div>
    </div>
</footer>
