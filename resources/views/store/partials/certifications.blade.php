<section id="certifications" class="container-wide storefront-section">
    <div class="section-topline"><h2 class="section-heading">Certifications du Groupe</h2></div>
    <p class="certifications-intro">Les certifications de Vigilus Groupe SA encadrent ses systèmes de management. Elles soutiennent une démarche d’amélioration continue de la qualité, de la sécurité au travail et de la performance environnementale.</p>
    <div class="certifications-grid">
        @foreach(config('group.certifications') as $certification)
            <article class="certification-card"><img src="{{ asset('images/certifications/'.$certification['image']) }}" alt="Badge de certification {{ $certification['name'] }} de Vigilus Groupe SA" width="160" height="190" loading="lazy"><div><p class="certification-code">{{ $certification['name'] }}</p><h3>{{ $certification['title'] }}</h3><p>{{ $certification['description'] }}</p><a href="{{ $certification['source'] }}" target="_blank" rel="noopener noreferrer">Consulter la norme ISO <x-store-icon name="arrow-right" :size="15"/></a></div></article>
        @endforeach
    </div>
</section>
