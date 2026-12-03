@extends('layouts.store')
@section('title', 'Solutions de sécurité par secteur | Vigilus Guinée')
@section('meta_description', 'Vidéosurveillance, contrôle d’accès, alarmes et détection incendie pour les commerces, entreprises et établissements en Guinée.')
@section('content')
<header class="public-page-heading">
    <div class="container-wide">
        <h1>Secteurs d’activité</h1>
        <p>Les équipements à prévoir selon les accès, les espaces à surveiller et les usages de votre site.</p>
    </div>
</header>
<section class="container-wide sector-grid sector-directory" aria-label="Tous les secteurs">
    @foreach($sectors as $slug => $sector)
        @include('store.partials.sector-card')
    @endforeach
</section>
@endsection
