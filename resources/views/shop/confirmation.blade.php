@extends('layouts.shop')

@section('title', 'Commande Reçue D-shop')

@section('content')
<main class="flex-1 w-full max-w-[800px] mx-auto px-4 sm:px-6 py-8 sm:py-10 fade-in">
    <div class="bg-white rounded-2xl p-6 sm:p-10 border border-gray-100 shadow-card text-center">
        <!-- Badge Vert de succès Agrandi -->
        <div data-animate="zoom-in" class="w-24 h-24 rounded-full bg-green-100 text-green-600 flex items-center justify-center mx-auto mb-8 shadow-sm">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>

        <span data-animate="fade-up" data-delay="80" class="inline-block px-4 py-1.5 rounded-full bg-orange-50 text-orange-600 text-xs sm:text-sm font-black mb-4 border border-orange-100">
            Commande N° {{ $commande->reference }}
        </span>

        <!-- Titre exact requis, adapté mobile/tablette/PC -->
        <h1 data-split class="font-display font-black text-xl sm:text-3xl lg:text-4xl text-gray-900 leading-tight">
            Merci {{ $commande->client->nom_complet }}, ta commande est bien reçue, nous allons vous appeler pour confirmer !
        </h1>

        <p data-animate="fade-up" data-delay="220" class="text-gray-500 text-sm sm:text-base mt-3 sm:mt-4 max-w-2xl mx-auto leading-relaxed">
            Notre équipe commerciale a reçu votre commande instantanément et prépare votre colis pour la livraison à <strong>{{ $commande->client->commune_quartier }}</strong>.
        </p>

        <!-- Récapitulatif de la commande validée -->
        <div data-animate="fade-up" data-delay="300" class="mt-7 sm:mt-10 bg-gray-50/80 rounded-2xl sm:rounded-[2rem] p-4 sm:p-7 text-left border border-gray-100">
            <div class="flex flex-wrap justify-between gap-3 pb-4 mb-4 border-b border-gray-200 text-sm font-bold">
                <span class="text-gray-500">Numéro WhatsApp : <strong class="text-gray-900">{{ $commande->client->whatsapp }}</strong></span>
                <span class="text-gray-500">Mode de paiement : <strong class="text-orange-600">{{ $commande->mode_paiement === 'wave' ? 'Wave' : 'Paiement à la livraison' }}</strong></span>
            </div>
            
            <div class="space-y-3">
                @foreach($commande->lignes as $ligne)
                    <div class="flex justify-between items-center text-sm sm:text-base">
                        <span class="text-gray-800 font-semibold">
                            <strong class="text-gray-900">{{ $ligne->quantite }}x</strong> {{ $ligne->article->nom }} 
                            <span class="text-xs font-bold bg-white px-2.5 py-1 rounded-lg border border-gray-200 text-gray-600 ml-1">Taille {{ $ligne->taille }}</span>
                        </span>
                        <span class="font-black text-gray-900">{{ number_format($ligne->prix_unitaire * $ligne->quantite, 0, ',', ' ') }} FCFA</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200 flex justify-between items-center">
                <span class="font-extrabold text-base text-gray-700">Total à régler</span>
                <span class="font-price font-extrabold text-2xl sm:text-3xl text-orange-600">{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</span>
            </div>
        </div>

        <!-- Boutons d'action Agrandis -->
        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
            @php
                $msgAdmin = "🛍️ NOUVELLE COMMANDE D-SHOP (" . $commande->reference . ")\n\n"
                          . "👤 Client : " . $commande->client->nom_complet . "\n"
                          . "📱 WhatsApp : " . $commande->client->whatsapp . "\n"
                          . "📍 Livraison : " . $commande->client->commune_quartier . "\n"
                          . "💳 Paiement : " . ($commande->mode_paiement === 'wave' ? 'Wave' : 'Paiement à la livraison') . "\n\n"
                          . "👗 Articles commandés :\n";
                foreach($commande->lignes as $l) {
                    $msgAdmin .= "• " . $l->quantite . "x " . $l->article->nom . " (Taille: " . $l->taille . ") - " . number_format($l->prix_unitaire * $l->quantite, 0, ',', ' ') . " FCFA\n";
                }
                $msgAdmin .= "\n💰 TOTAL : " . number_format($commande->montant_total, 0, ',', ' ') . " FCFA";
            @endphp
            @php $shopWa = preg_replace('/\D+/', '', (string) config('app.shop_whatsapp', '2250700000000')); @endphp
            <a href="https://wa.me/{{ $shopWa ?: '2250554508330' }}?text={{ urlencode($msgAdmin) }}" target="_blank" rel="noopener noreferrer"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-3 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-black px-8 py-4.5 rounded-full shadow-lg shadow-green-500/25 transition-all text-base hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <span>Envoyer ma commande sur WhatsApp</span>
            </a>

            <a href="{{ route('boutique.index') }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-800 font-extrabold px-8 py-4.5 rounded-full transition-all text-base">
                <span>Continuer mes achats</span>
            </a>
        </div>
    </div>
</main>

<script>
    try {
        localStorage.removeItem('dshop_cart');
    } catch(e) {}
</script>
@endsection