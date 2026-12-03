<section id="certifications" class="container-wide storefront-section" aria-labelledby="about-certifications-title">
    <div class="section-topline"><h2 class="section-heading" id="about-certifications-title">Certifications du Groupe</h2></div>
    <p class="certifications-intro">Ces certifications couvrent les systèmes de management de Vigilus Groupe SA, notamment la qualité, l’environnement et la sécurité au travail.</p>
    <div class="certifications-grid">
        @foreach(config('group.certifications') as $certification)
            <article class="certification-card">
                <div class="certification-card-heading">
                    <img src="{{ asset('images/certifications/'.$certification['image']) }}" alt="" width="58" height="70" loading="lazy">
                    <div><p class="certification-code">{{ $certification['name'] }}</p><h3>{{ $certification['title'] }}</h3></div>
                </div>
                <p>{{ $certification['description'] }}</p>
                <a href="{{ $certification['source'] }}" target="_blank" rel="noopener noreferrer" aria-label="Consulter la norme {{ $certification['name'] }} (nouvel onglet)">Consulter la norme <x-store-icon name="arrow-right" :size="15"/></a>
            </article>
        @endforeach
    </div>
</section>
