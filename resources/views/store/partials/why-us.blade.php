<section id="pourquoi-nous-choisir" class="about-process storefront-section" aria-labelledby="about-process-title">
    <div class="container-wide about-process-layout">
        <div class="about-process-intro">
            <h2 class="section-heading" id="about-process-title">Ce que fait notre équipe</h2>
            <p>Vous avez déjà les références ou vous partez d’un plan de site ? Nous vous aidons à préparer la commande depuis Conakry.</p>
            <div class="editorial-actions">
                <a href="{{ route('quote.create') }}" class="btn-red">Préparer mon devis <x-store-icon name="arrow-right" :size="17"/></a>
                <a href="{{ route('contact') }}" class="section-link">Parler à l’équipe <x-store-icon name="arrow-right" :size="16"/></a>
            </div>
        </div>
        <ol class="about-steps">
            @foreach([
                ['file', 'Conseil technique', 'Décrivez le site, ses accès, le réseau existant et les équipements à remplacer. Nous vous aidons à vérifier les références et leur compatibilité.'],
                ['package', 'Devis et disponibilité', 'Transmettez les modèles et les quantités souhaités. L’équipe vous confirme le prix, le stock et le délai prévu.'],
                ['check', 'Livraison ou retrait', 'Précisez le lieu de livraison ou échangez avec l’équipe sur le retrait. Les modalités sont convenues avant le règlement.'],
            ] as [$icon, $title, $description])
                <li>
                    <span class="about-step-icon"><x-store-icon name="{{ $icon }}" :size="22"/></span>
                    <div><h3>{{ $title }}</h3><p>{{ $description }}</p></div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
