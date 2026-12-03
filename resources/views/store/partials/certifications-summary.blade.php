<section class="container-wide storefront-section certifications-summary" aria-labelledby="home-certifications-title">
    <div class="certifications-summary-copy">
        <h2 class="section-heading" id="home-certifications-title">Certifications du Groupe</h2>
        <p>Les normes qui encadrent le management de Vigilus Groupe SA.</p>
        <a class="section-link certifications-summary-link" href="{{ route('about') }}#certifications">
            Voir les certifications <x-store-icon name="arrow-right" :size="17"/>
        </a>
    </div>
    <ul class="certifications-summary-list" role="list">
        @foreach(config('group.certifications') as $certification)
            <li>
                <img src="{{ asset('images/certifications/'.$certification['image']) }}"
                     alt="{{ $certification['name'] }}" width="233" height="276" loading="lazy" decoding="async">
                <div><strong aria-hidden="true">{{ $certification['name'] }}</strong><span>{{ $certification['label'] }}</span></div>
            </li>
        @endforeach
    </ul>
</section>
