@extends('layouts.store')
@section('title', $sector['name'].' | Solutions de sécurité | Vigilus Guinée')
@section('meta_description', $sector['summary'])
@section('canonical', route('sectors.show', $slug))
@section('content')
<header class="sector-detail-hero">
    <img class="sector-detail-photo" src="{{ asset($sector['image']) }}" alt="" width="760" height="500" fetchpriority="high">
    <div class="container-wide sector-detail-hero-copy">
        <a class="sector-back" href="{{ route('sectors.index') }}"><x-store-icon name="arrow-left" :size="18"/> Tous les secteurs</a>
        <h1>{{ $sector['name'] }}</h1>
        <p>{{ $sector['summary'] }}</p>
        <a href="{{ route('quote.create') }}" class="btn-red">Demander un devis <x-store-icon name="arrow-right" :size="18"/></a>
    </div>
</header>
<div class="container-wide sector-detail-content">
    <section aria-labelledby="sector-priorities">
        <h2 class="section-heading" id="sector-priorities">Points à prévoir</h2>
        <ul class="sector-priorities">
            @foreach($sector['priorities'] as $priority)
                <li><x-store-icon name="check" :size="21"/><span>{{ $priority }}</span></li>
            @endforeach
        </ul>
    </section>
    <section aria-labelledby="sector-equipment">
        <h2 class="section-heading" id="sector-equipment">Équipements à explorer</h2>
        @if($categories->isNotEmpty())
            <ul class="sector-equipment">
                @foreach($categories as $category)
                    @php $visual = app(\App\Support\CategoryVisuals::class)->for($category); @endphp
                    <li>
                        <a href="{{ route('category.show', $category) }}">
                            <img src="{{ $visual['url'] }}" alt="" width="60" height="60" loading="lazy">
                            <span>{{ $category->name }}</span><x-store-icon name="arrow-right" :size="19"/>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
        <a class="section-link" href="{{ route('catalog') }}">Voir le catalogue <x-store-icon name="arrow-right" :size="17"/></a>
    </section>
</div>
@endsection
