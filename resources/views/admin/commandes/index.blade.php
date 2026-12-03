@extends('layouts.admin')

@section('title', 'Gestion des Commandes D-shop Admin')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-2">
    <div>
        <h1 class="font-display font-black text-2xl sm:text-3xl lg:text-4xl text-gray-900 tracking-tight">Gestion des Commandes</h1>
        <p class="text-sm sm:text-base text-gray-600 mt-1">Validez les commandes, contactez les clients sur WhatsApp et suivez les livraisons</p>
    </div>

    <!-- Filtre par statut + recherche -->
    <form method="GET" action="{{ route('admin.commandes.index') }}" class="flex flex-col sm:flex-row gap-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Référence, nom ou numéro…"
               aria-label="Rechercher une commande"
               class="bg-white border border-gray-200 text-sm font-semibold text-gray-800 rounded-full px-5 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500 w-full sm:w-64">
        <select name="statut" onchange="this.form.submit()" aria-label="Filtrer par statut"
                class="bg-white border border-gray-200 text-sm font-bold text-gray-700 rounded-full px-5 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500 cursor-pointer">
            <option value="">Tous les statuts</option>
            <option value="en_attente" {{ request('statut') === 'en_attente' ? 'selected' : '' }}>En attente</option>
            <option value="confirmee" {{ request('statut') === 'confirmee' ? 'selected' : '' }}>Confirmée</option>
            <option value="en_livraison" {{ request('statut') === 'en_livraison' ? 'selected' : '' }}>En livraison</option>
            <option value="livree" {{ request('statut') === 'livree' ? 'selected' : '' }}>Livrée</option>
            <option value="annulee" {{ request('statut') === 'annulee' ? 'selected' : '' }}>Annulée</option>
        </select>
        <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold rounded-full px-6 py-3 transition-colors">Rechercher</button>
    </form>
</div>

<div class="space-y-6">
    @forelse($commandes as $cmd)
        @php
            // Numéro nettoyé : chiffres uniquement, indicatif Côte d'Ivoire (225) ajouté si absent
            $tel = preg_replace('/\D+/', '', (string) $cmd->client->whatsapp);
            $telWa = \Illuminate\Support\Str::startsWith($tel, '225') ? $tel : '225' . ltrim($tel, '0');

            $total = number_format($cmd->montant_total, 0, ',', ' ') . ' FCFA';
            $nom = $cmd->client->nom_complet;

            // Liste des articles pour le message
            $lignesTxt = '';
            foreach ($cmd->lignes as $l) {
                $lignesTxt .= '• ' . $l->quantite . 'x ' . ($l->article?->nom ?? 'Article supprimé')
                           . ' (Taille : ' . $l->taille . ') - '
                           . number_format($l->prix_unitaire * $l->quantite, 0, ',', ' ') . " FCFA\n";
            }

            // Message adapté au statut de la commande
            $waMsg = match ($cmd->statut) {
                'confirmee' => "Bonjour $nom, votre commande {$cmd->reference} est confirmée ✅\n\n{$lignesTxt}\n💰 Total : $total\n📍 Livraison : {$cmd->client->commune_quartier}\n\nNous vous prévenons dès que le livreur est en route. Merci de votre confiance !",
                'en_livraison' => "Bonjour $nom, votre commande {$cmd->reference} est en cours de livraison 🚚\n\n💰 Montant à régler : $total\n\nMerci de rester joignable sur ce numéro.",
                'livree' => "Bonjour $nom, merci pour votre achat chez D-shop ! 🛍️\nVotre commande {$cmd->reference} a bien été livrée. N'hésitez pas à nous dire si tout vous convient.",
                'annulee' => "Bonjour $nom, votre commande {$cmd->reference} a été annulée. Si vous souhaitez la repasser ou si c'est une erreur, répondez simplement à ce message.",
                default => "Bonjour $nom, c'est D-shop 🛍️ Nous avons bien reçu votre commande {$cmd->reference} :\n\n{$lignesTxt}\n💰 Total : $total\n💳 Paiement : " . ($cmd->mode_paiement === 'wave' ? 'Wave' : 'à la livraison') . "\n📍 Livraison : {$cmd->client->commune_quartier}\n\nPouvez-vous nous confirmer que tout est correct ?",
            };
        @endphp

        <div id="cmd-{{ $cmd->id }}" class="bg-white rounded-[2.5rem] p-7 sm:p-8 border border-gray-100 shadow-soft space-y-6 scroll-mt-24">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-gray-100">
                <div class="flex flex-wrap items-center gap-3.5">
                    <span class="font-mono font-black text-sm bg-gray-900 text-white px-4 py-1.5 rounded-full">{{ $cmd->reference }}</span>
                    <span class="text-sm font-semibold text-gray-600">{{ $cmd->created_at->format('d/m/Y à H:i') }}</span>

                    @if($cmd->statut === 'en_attente')
                        <span class="px-3.5 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-900">En attente</span>
                    @elseif($cmd->statut === 'confirmee')
                        <span class="px-3.5 py-1 rounded-full text-xs font-black bg-blue-100 text-blue-900">Confirmée</span>
                    @elseif($cmd->statut === 'en_livraison')
                        <span class="px-3.5 py-1 rounded-full text-xs font-black bg-purple-100 text-purple-900">En livraison</span>
                    @elseif($cmd->statut === 'livree')
                        <span class="px-3.5 py-1 rounded-full text-xs font-black bg-green-100 text-green-900">Livrée</span>
                    @else
                        <span class="px-3.5 py-1 rounded-full text-xs font-black bg-gray-200 text-gray-800">Annulée</span>
                    @endif
                </div>

                <!-- Actions : Confirmer rapidement, Changer statut, Supprimer -->
                <div class="flex flex-wrap items-center gap-2">
                    @if($cmd->statut === 'en_attente')
                        <form action="{{ route('admin.commandes.statut', $cmd) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="statut" value="confirmee">
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-xs transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>Confirmer</span>
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('admin.commandes.statut', $cmd) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <label for="statut-{{ $cmd->id }}" class="text-xs font-bold text-gray-600">Statut :</label>
                        <select id="statut-{{ $cmd->id }}" name="statut"
                                @if($cmd->statut === 'annulee') disabled title="Une commande annulée ne peut plus être modifiée" @endif
                                onchange="if (this.value === 'annulee' && !confirm('Annuler cette commande ? Le stock sera remis en rayon et elle ne pourra plus être réactivée.')) { this.value = '{{ $cmd->statut }}'; return; } this.form.submit();"
                                class="bg-gray-100 border border-gray-200 text-xs font-bold rounded-xl px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                            <option value="en_attente" {{ $cmd->statut === 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="confirmee" {{ $cmd->statut === 'confirmee' ? 'selected' : '' }}>Confirmée</option>
                            <option value="en_livraison" {{ $cmd->statut === 'en_livraison' ? 'selected' : '' }}>En livraison</option>
                            <option value="livree" {{ $cmd->statut === 'livree' ? 'selected' : '' }}>Livrée</option>
                            <option value="annulee" {{ $cmd->statut === 'annulee' ? 'selected' : '' }}>Annulée</option>
                        </select>
                    </form>

                    <form action="{{ route('admin.commandes.destroy', $cmd) }}" method="POST" class="inline"
                          onsubmit="return confirm('Supprimer définitivement la commande {{ $cmd->reference }} ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Supprimer cette commande"
                                class="inline-flex items-center gap-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold px-3.5 py-2 rounded-xl transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>Supprimer</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Client & Détails Commande -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gray-50/80 p-5 rounded-2xl border border-gray-100 space-y-1.5">
                    <span class="text-xs font-bold text-gray-600 block mb-1">Informations client</span>
                    <h4 class="font-display font-black text-gray-900 text-base">{{ $cmd->client->nom_complet }}</h4>
                    <p class="text-sm text-gray-700">WhatsApp : <strong>{{ $cmd->client->whatsapp }}</strong></p>
                    <p class="text-sm text-gray-700">Commune : <strong>{{ $cmd->client->commune_quartier }}</strong></p>
                    @if($tel !== '')
                        <a href="tel:+{{ $telWa }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-gray-800 hover:text-orange-700 pt-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.5 4.49a1 1 0 01-.5 1.21l-2.26 1.13a11.04 11.04 0 005.52 5.52l1.13-2.26a1 1 0 011.21-.5l4.49 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z"/></svg>
                            Appeler
                        </a>
                    @endif
                </div>

                <div class="md:col-span-2 space-y-2.5">
                    <span class="text-xs font-bold text-gray-600 block mb-1">Articles commandés</span>
                    @foreach($cmd->lignes as $ligne)
                        <div class="flex items-center justify-between gap-3 text-sm p-3 rounded-2xl bg-gray-50/80 border border-gray-100">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($ligne->article?->photo)
                                    <img src="{{ $ligne->article->photo }}" alt="{{ $ligne->article->nom }}" loading="lazy" class="w-11 h-11 rounded-xl object-cover shrink-0">
                                @else
                                    <div class="w-11 h-11 rounded-xl bg-gray-200 shrink-0" aria-hidden="true"></div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-extrabold text-gray-900 truncate">{{ $ligne->article?->nom ?? 'Article supprimé' }}</p>
                                    <p class="text-xs text-gray-600">Taille : <strong>{{ $ligne->taille }}</strong> • Qté : <strong>{{ $ligne->quantite }}</strong></p>
                                </div>
                            </div>
                            <span class="font-price font-extrabold text-gray-900 text-base whitespace-nowrap">{{ number_format($ligne->prix_unitaire * $ligne->quantite, 0, ',', ' ') }} FCFA</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-5 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm font-semibold">
                    <span class="text-gray-600">Paiement : <strong class="text-gray-900">{{ $cmd->mode_paiement === 'wave' ? 'Wave' : 'Cash livraison' }}</strong></span>
                    <span class="text-gray-300" aria-hidden="true">•</span>
                    <span class="font-price font-extrabold text-lg sm:text-xl text-orange-700">Total : {{ $total }}</span>
                </div>

                @if($tel !== '')
                    <a href="https://wa.me/{{ $telWa }}?text={{ rawurlencode($waMsg) }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 bg-green-700 hover:bg-green-800 text-white font-extrabold px-5 py-2.5 rounded-full text-sm shadow-sm transition-all hover:-translate-y-0.5 focus:outline-none focus-visible:ring-4 focus-visible:ring-green-600/40">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <span>Écrire au client sur WhatsApp</span>
                    </a>
                @endif
            </div>
        </div>
    @empty
        <div class="bg-white rounded-[2.5rem] p-16 text-center text-gray-600 text-lg shadow-soft">
            @if(request()->hasAny(['statut', 'q']))
                Aucune commande ne correspond à votre recherche.
                <a href="{{ route('admin.commandes.index') }}" class="block mt-3 text-base font-bold text-orange-700 hover:underline">Afficher toutes les commandes</a>
            @else
                Aucune commande enregistrée pour le moment.
            @endif
        </div>
    @endforelse

    <div class="pt-6">
        {{ $commandes->links() }}
    </div>
</div>
@endsection