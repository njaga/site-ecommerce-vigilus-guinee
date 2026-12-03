<section id="pourquoi-nous-choisir" class="why-section py-16 lg:py-24">
    <div class="container-wide">
        <div class="section-topline"><h2 class="section-heading">Ce que fait notre équipe</h2></div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-5">
            @foreach([
                ['file', 'Conseil technique', 'Nous vérifions les caractéristiques des références et vous aidons à choisir un modèle adapté.'],
                ['package', 'Devis et disponibilité', 'Envoyez vos références et vos quantités. Nous vous confirmons le prix et la disponibilité.'],
                ['check', 'Livraison ou retrait', 'Nous convenons des modalités de livraison ou de retrait avant le règlement.'],
            ] as [$icon, $title, $description])
                <article class="why-card">
                    <x-store-icon name="{{ $icon }}" :size="23" class="editorial-card-icon"/>
                    <h3 class="text-lg font-bold mt-4 leading-snug">{{ $title }}</h3>
                    <p class="mt-2 text-sm text-quiet leading-relaxed">{{ $description }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
