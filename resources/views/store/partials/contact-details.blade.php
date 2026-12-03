@php
    $compact = $compact ?? false;
    $phones = array_filter([config('site.phone'), config('site.phone_secondary')]);
    $email = config('site.email');
@endphp
<dl @class(['contact-details', 'contact-details-compact' => $compact])>
    @if($phones || ! $compact)
        <div>
            <dt class="contact-label"><x-store-icon name="phone" :size="18"/>{{ count($phones) > 1 ? 'Téléphones' : 'Téléphone' }}</dt>
            @if($phones)
                <dd>
                    <ul class="contact-phone-list">
                        @foreach($phones as $phone)
                            @php
                                $dial = preg_replace('/[^+0-9]/', '', $phone);
                                $label = preg_replace('/^(\+224)(\d{3})(\d{2})(\d{2})(\d{2})$/', '$1 $2 $3 $4 $5', $dial, 1, $formatted);
                            @endphp
                            <li><a href="tel:{{ $dial }}">{{ $formatted ? $label : $phone }}</a></li>
                        @endforeach
                    </ul>
                </dd>
            @else
                <dd class="contact-placeholder">Numéro à confirmer</dd>
            @endif
        </div>
    @endif
    @if($email || ! $compact)
        <div>
            <dt class="contact-label"><x-store-icon name="mail" :size="18"/>E-mail</dt>
            @if($email)
                <dd><a href="mailto:{{ $email }}">{{ $email }}</a></dd>
            @else
                <dd class="contact-placeholder">Adresse e-mail à confirmer</dd>
            @endif
        </div>
    @endif
    <div>
        <dt class="contact-label"><x-store-icon name="pin" :size="18"/>Adresse</dt>
        <dd>{{ app(\App\Support\ContactChannels::class)->addressLine() }}</dd>
    </div>
</dl>
