@extends('layouts.store')
@section('title', 'Suivi sécurisé de demande | Vigilus Guinée')
@section('robots', 'noindex,nofollow')
@section('content')
<div class="container-wide public-status">
    <h1 class="commerce-title">Suivi de commande</h1>
    <p class="public-tracking-reference">Référence <strong>{{ $order->reference }}</strong></p>
    <div class="public-panel public-panel-muted mt-6">
        <h2 class="public-panel-title">{{ $order->statusLabel() }}</h2>
        <p class="mt-3 text-sm text-quiet">
            @if($order->status === \App\Models\Order::PENDING)
                Notre équipe étudie la disponibilité, les frais de livraison et les modalités de commande.
            @elseif($order->status === \App\Models\Order::RESERVED)
                Le matériel a été réservé ; l’équipe doit encore confirmer les conditions commerciales.
            @elseif($order->status === \App\Models\Order::CONFIRMED)
                Votre commande a été confirmée par l’équipe. Les modalités de règlement se conviennent directement avec Vigilus.
            @else
                Cette demande n’est plus active.
            @endif
        </p>
        <p class="text-xs text-quiet mt-4">Aucun paiement en ligne n'est proposé.</p>
    </div>
    <section class="public-panel mt-5">
        <h2 class="public-panel-title mb-2">Articles concernés</h2>
        <div class="divide-y divide-slate-200">
            @foreach($order->items as $item)
                <div class="py-4 flex flex-wrap items-start justify-between gap-2 text-sm">
                    <div><strong>{{ $item->name_snapshot }}</strong><p class="text-quiet">{{ $item->sku_snapshot }} · Qté {{ $item->quantity }}</p></div>
                    <span class="shrink-0 font-bold"><x-store-price :amount="$item->subtotal_gnf"/></span>
                </div>
            @endforeach
        </div>
        <div class="flex justify-between font-bold border-t border-slate-200 pt-5"><span>Sous-total matériel</span><span><x-store-price :amount="$order->subtotal_gnf"/></span></div>
        @if($order->total_gnf !== null)
            <div class="flex justify-between mt-3"><span>Frais livraison confirmés</span><span><x-store-price :amount="$order->shipping_gnf"/></span></div>
            <div class="flex justify-between mt-3 text-lg font-extrabold"><span>Total matériel + livraison</span><span><x-store-price :amount="$order->total_gnf"/></span></div>
        @else
            <p class="text-sm text-quiet mt-5">Frais de livraison et total à confirmer par Vigilus.</p>
        @endif
    </section>
    <p class="text-xs text-quiet mt-12">Ce lien temporaire permet de consulter uniquement l'état de votre demande. Il n'ouvre pas d'espace de paiement.</p>
</div>
@endsection
