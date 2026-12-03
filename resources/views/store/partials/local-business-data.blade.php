@php
    $channels = app(\App\Support\ContactChannels::class);
    $siteUrl = route('home');
    $street = $channels->streetAddress();
    $address = array_filter([
        '@type' => 'PostalAddress',
        'streetAddress' => $street,
        'addressLocality' => config('site.city'),
        'addressCountry' => config('site.country'),
    ]);
    $business = array_filter([
        '@type' => $street ? 'Store' : 'Organization',
        '@id' => $siteUrl.'/#vigilus-guinee',
        'name' => 'Vigilus Guinée',
        'url' => $siteUrl,
        'logo' => asset(config('site.brand_logo_url')),
        'telephone' => config('site.phone'),
        'email' => config('site.email'),
        'address' => $address,
        'areaServed' => ['@type' => 'Country', 'name' => 'Guinée'],
    ]);
    $graph = [$business];

    if (request()->routeIs('about', 'contact')) {
        $page = request()->routeIs('about') ? 'about' : 'contact';
        $pageUrl = route($page);
        $graph[] = [
            '@type' => $page === 'about' ? 'AboutPage' : 'ContactPage',
            '@id' => $pageUrl.'#page',
            'url' => $pageUrl,
            'mainEntity' => ['@id' => $business['@id']],
        ];
    }
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>
