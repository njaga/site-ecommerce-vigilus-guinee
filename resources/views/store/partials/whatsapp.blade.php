@php $whatsappUrl = app(\App\Support\ContactChannels::class)->whatsappUrl(); @endphp
<details class="whatsapp-widget" data-dismissable-details>
    <summary aria-label="Contacter Vigilus sur WhatsApp">
        <x-store-icon name="whatsapp" :size="18"/>
        <span>WhatsApp</span>
    </summary>
    <div class="whatsapp-panel">
        <button type="button" class="whatsapp-close" data-close-details aria-label="Fermer le panneau WhatsApp"><x-store-icon name="close" :size="18"/></button>
        <h2>Vigilus sur WhatsApp</h2>
        @if($whatsappUrl)
            <a class="whatsapp-action" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Ouvrir WhatsApp <x-store-icon name="arrow-right" :size="17"/><span class="sr-only"> (nouvel onglet)</span></a>
        @else
            <p>Le numéro WhatsApp est en cours de confirmation.</p>
            <a class="btn-red" href="{{ route('quote.create') }}">Nous transmettre votre besoin <x-store-icon name="arrow-right" :size="16"/></a>
        @endif
        <a class="whatsapp-contact-link" href="{{ route('contact') }}">Toutes nos coordonnées</a>
    </div>
</details>
