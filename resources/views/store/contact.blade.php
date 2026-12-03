@extends('layouts.store')
@section('title', 'Contact | Vigilus Guinée — Conakry')
@section('meta_description', 'Contactez Vigilus Guinée à Conakry pour vos équipements Dahua, un devis ou une formation professionnelle.')
@section('canonical', route('contact'))
@section('content')
@php
    $channels = app(\App\Support\ContactChannels::class);
    $whatsappUrl = $channels->whatsappUrl();
    $mapEmbedUrl = $channels->mapEmbedUrl();
    $mapQuery = $channels->mapQuery();
    $cityOnly = in_array($mapQuery, ['Conakry', 'Conakry, Guinée'], true);
@endphp
<header class="public-page-heading">
    <div class="container-wide">
        <h1>Contact</h1>
        <p>Joignez l’équipe de Conakry pour un équipement Dahua, un devis ou une formation.</p>
    </div>
</header>
<section class="container-wide contact-layout" aria-label="Coordonnées et localisation">
    <div class="contact-information public-panel">
        <h2>Coordonnées</h2>
        @include('store.partials.contact-details')
        @if($whatsappUrl)
            <div class="contact-information-actions">
                <a class="whatsapp-action" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                    <x-store-icon name="whatsapp" :size="18"/> Écrire sur WhatsApp<span class="sr-only"> (nouvel onglet)</span>
                </a>
            </div>
        @endif
    </div>
    <div class="contact-aside">
        <div class="contact-location public-panel">
            <div class="contact-location-copy">
                <x-store-icon name="pin" :size="23"/>
                <div>
                    <h2>Localisation</h2>
                    <p>{{ $mapQuery }}</p>
                    @if($cityOnly)
                        <p class="contact-map-note">Localisation indicative. L’adresse du bureau reste à confirmer.</p>
                    @endif
                </div>
            </div>
            @if($mapEmbedUrl)
                <iframe class="contact-map" title="Localisation : {{ $mapQuery }}" src="{{ $mapEmbedUrl }}" width="800" height="430" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
            @endif
            <a class="btn-light" href="{{ $channels->mapUrl() }}" target="_blank" rel="noopener noreferrer">Ouvrir dans Google Maps <x-store-icon name="arrow-right" :size="17"/><span class="sr-only"> (nouvel onglet)</span></a>
        </div>
        <nav class="contact-needs" aria-label="Devis et formations">
            <a class="contact-need public-panel" href="{{ route('quote.create') }}">
                <x-store-icon name="file" :size="24"/>
                <div><strong>Demander un devis</strong><p>Indiquez les références et les quantités souhaitées.</p></div>
                <x-store-icon name="arrow-right" :size="19"/>
            </a>
            <a class="contact-need public-panel" href="{{ route('training.index') }}#demande">
                <x-store-icon name="calendar" :size="24"/>
                <div><strong>Préparer une formation</strong><p>Consultez les sessions ou contactez-nous pour votre équipe.</p></div>
                <x-store-icon name="arrow-right" :size="19"/>
            </a>
        </nav>
    </div>
</section>
@endsection
