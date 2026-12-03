<?php

$publicProduction = env('APP_ENV', 'production') === 'production'
    && rtrim((string) env('APP_URL', ''), '/') === 'https://vigilus-guinee.com';

return [
    // Publication institutionnelle : l'indexation commerciale reste désactivée.
    'quote_catalog_indexing' => $publicProduction,
    'institutional_routes' => $publicProduction ? [
        'home' => '/',
        'about' => '/a-propos',
        'training.index' => '/formations',
        'contact' => '/contact',
        'sectors.index' => '/secteurs',
    ] : [],
    // L'URL canonique de destination est APP_URL ; les domaines historiques
    // doivent être explicitement approuvés, sans jamais les deviner.
    'approved_legacy_hosts' => array_values(array_filter(array_map(
        'trim',
        explode(',', strtolower((string) env('SEO_APPROVED_LEGACY_HOSTS', ''))),
    ))),
    // Ne jamais activer un ancien domaine ivoirien pour la boutique de Guinée
    // sans une décision explicite et une cartographie inter-pays vérifiée.
    'default_indexable' => ($publicProduction || env('APP_ENV') === 'testing') && (bool) env('SEO_INDEXING_ENABLED', false),
];
