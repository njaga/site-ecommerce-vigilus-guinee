<section id="certifications" class="container-wide storefront-section certifications-summary">
    <div><h2 class="section-heading">Certifications du Groupe</h2><p>Qualité, environnement, santé et sécurité au travail.</p><a class="section-link" href="{{ route('about') }}#certifications">Comprendre nos certifications <x-store-icon name="arrow-right" :size="17"/></a></div>
    <div class="certifications-badges">@foreach(config('group.certifications') as $certification)<img src="{{ asset('images/certifications/'.$certification['image']) }}" alt="Certification {{ $certification['name'] }}" width="130" height="160" loading="lazy">@endforeach</div>
</section>
