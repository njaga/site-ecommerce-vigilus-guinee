@extends('layouts.store')
@section('title', 'Demande reçue | Vigilus Guinée')
@section('robots', 'noindex,nofollow')
@section('content')
<div class="container-wide public-status">
    <div class="public-panel public-status-card">
        <span class="public-status-icon"><x-store-icon name="check" :size="25"/></span>
        <h1 class="commerce-title">Demande reçue</h1>
        <p class="text-quiet mt-5">Notre équipe prendra contact avec vous pour la suite.</p>
        <div class="public-reference mt-6">
            <div class="text-xs text-quiet">Référence de suivi</div>
            <strong class="font-extrabold text-2xl tracking-wide">{{ $reference }}</strong>
        </div>
        <p class="text-sm text-quiet mt-5">Aucun paiement n’a été effectué.</p>
        <div class="mt-6 flex gap-3 flex-wrap">
            <a class="btn-red" href="{{ $trackingUrl }}">Suivre ma demande</a>
            <a class="btn-light" href="{{ route('home') }}">Retour à l’accueil</a>
        </div>
        <p class="text-xs text-quiet mt-5">Conservez ce lien privé pour suivre votre demande. Il expire au bout de {{ config('commerce.tracking_link_days') }} jours.</p>
    </div>
</div>
@endsection
