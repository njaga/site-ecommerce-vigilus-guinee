@props(['specifications'])

@php
    $summary = collect($specifications)->filter(fn ($value, $label) =>
        is_string($label) && is_scalar($value) && trim((string) $value) !== ''
    )->take(3);
@endphp

@if($summary->isNotEmpty())
    <dl class="product-spec-summary">
        @foreach($summary as $label => $value)
            <div>
                <dt>{{ $label }}</dt>
                <dd>{{ $value }}</dd>
            </div>
        @endforeach
    </dl>
@endif
