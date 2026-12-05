@extends('layouts.admin')

@section('title', 'Tableau de bord D-shop Admin')

@section('content')
@php
    // Stock bas : fourni par le contrôleur, vide par défaut pour ne rien casser
    $stockBas = $articlesStockBas ?? collect();
@endphp

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
    <div>
        <h1 class="font-display font-black text-2xl sm:text-3xl lg:text-4xl text-gray-900 tracking-tight">Tableau de bord D-shop</h1>
        <p class="text-sm sm:text-base text-gray-600 mt-1">Suivez de votre activité commerciale</p>
    </div>
    <a href="{{ route('admin.articles.index') }}"
        class="inline-flex items-center gap-2.5 bg-orange-600 hover:bg-orange-700 text-white font-extrabold text-base px-6 py-3.5 rounded-full shadow-lg shadow-orange-600/25 transition-all self-start focus:outline-none focus-visible:ring-4 focus-visible:ring-orange-500/40">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        <span>Ajouter un habit</span>
    </a>
</div>

<!-- Alerte stock bas -->
@if($stockBas->isNotEmpty())
    <div id="stock-bas-alert" class="p-5 rounded-3xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all duration-500" role="alert">
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-amber-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            <div>
                <p class="font-display font-black text-amber-900">Stock bas sur {{ $stockBas->count() }} article{{ $stockBas->count() > 1 ? 's' : '' }}</p>
                <p class="text-sm text-amber-900 mt-1">
                    {{-- Adaptez "nom" et "stock" aux colonnes de votre table articles --}}
                    {{ $stockBas->take(4)->map(fn ($a) => $a->nom . ' (' . $a->stock . ')')->implode(', ') }}{{ $stockBas->count() > 4 ? '…' : '' }}
                </p>
            </div>
        </div>
        <a href="{{ route('admin.articles.index') }}" class="text-sm font-extrabold text-amber-900 underline hover:text-amber-950 whitespace-nowrap">Réapprovisionner &rarr;</a>
    </div>
@endif

<!-- 4 Cartes Statistiques Clés -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6">
    <!-- Ventes du jour -->
    <div class="bg-white rounded-2xl sm:rounded-[2rem] p-5 sm:p-7 border border-gray-100 shadow-soft">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-bold text-gray-700">Ventes du jour</span>
            <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-700 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>
        <p class="font-price font-extrabold text-3xl text-gray-900">{{ number_format($ventesAujourdhui, 0, ',', ' ') }} <span class="text-lg font-bold text-gray-600">FCFA</span></p>
        <p class="text-xs text-gray-600 font-semibold mt-2">Actualisé à {{ now()->format('H:i') }}</p>
    </div>

    <!-- Commandes du jour -->
    <div class="bg-white rounded-[2rem] p-7 border border-gray-100 shadow-soft">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-bold text-gray-700">Commandes du jour</span>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
        </div>
        <p class="font-display font-black text-3xl text-gray-900">{{ $commandesAujourdhui }}</p>
        <p class="text-xs text-gray-600 font-semibold mt-2">Commandes enregistrées</p>
    </div>

    <!-- Commandes en attente -->
    <div class="bg-white rounded-[2rem] p-7 border border-gray-100 shadow-soft">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-bold text-gray-700">En attente</span>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <p class="font-display font-black text-3xl text-amber-700">{{ $commandesEnAttente }}</p>
        <p class="text-xs text-gray-600 font-semibold mt-2">À appeler pour confirmation</p>
    </div>

    <!-- Articles & Stock -->
    <div class="bg-white rounded-[2rem] p-7 border border-gray-100 shadow-soft">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-bold text-gray-700">Articles en stock</span>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>
        <p class="font-display font-black text-3xl text-gray-900">{{ $totalStock }} <span class="text-base font-normal text-gray-600">pièces</span></p>
        <p class="text-xs text-gray-600 font-semibold mt-2">Sur {{ $totalArticles }} modèles au catalogue</p>
    </div>
</div>

<!-- Dernières Commandes Reçues -->
<div class="bg-white rounded-2xl sm:rounded-[2.5rem] p-4 sm:p-8 border border-gray-100 shadow-soft space-y-5 sm:space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h2 class="font-display font-black text-2xl text-gray-900">Dernières commandes reçues</h2>
            <p class="text-sm text-gray-600 mt-0.5">Commandes récentes nécessitant validation ou appel</p>
        </div>
        <a href="{{ route('admin.commandes.index') }}" class="text-sm font-extrabold text-orange-700 hover:text-orange-800 hover:underline whitespace-nowrap">
            Voir toutes les commandes &rarr;
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="text-xs font-black uppercase tracking-wider text-gray-600 border-b border-gray-100">
                <tr>
                    <th class="py-4 px-4">Réf &amp; Date</th>
                    <th class="py-4 px-4">Client</th>
                    <th class="py-4 px-4">Lieu</th>
                    <th class="py-4 px-4">Total</th>
                    <th class="py-4 px-4">Statut</th>
                    <th class="py-4 px-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($dernieresCommandes as $cmd)
                    @php
                        // Numéro nettoyé : chiffres uniquement, indicatif Côte d'Ivoire (225) ajouté si absent
                        $tel = preg_replace('/\D+/', '', (string) $cmd->client->whatsapp);
                        $telWa = \Illuminate\Support\Str::startsWith($tel, '225') ? $tel : '225' . ltrim($tel, '0');
                    @endphp
                    <tr class="hover:bg-gray-50/70 transition-colors">
                        <td class="py-4 px-4">
                            <span class="font-mono font-black text-sm text-gray-900 block">{{ $cmd->reference }}</span>
                            <span class="text-xs text-gray-600 whitespace-nowrap">{{ $cmd->created_at->format('d/m/Y H:i') }}</span>
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-extrabold text-gray-900 text-sm">{{ $cmd->client->nom_complet }}</p>
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1.5 mt-1">
                                <span class="text-xs text-gray-600 font-mono whitespace-nowrap">{{ $cmd->client->whatsapp }}</span>
                                @if($tel !== '')
                                    <a href="tel:+{{ $telWa }}" class="w-7 h-7 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-700 flex items-center justify-center transition-colors" aria-label="Appeler {{ $cmd->client->nom_complet }}" title="Appeler">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.5 4.49a1 1 0 01-.5 1.21l-2.26 1.13a11.04 11.04 0 005.52 5.52l1.13-2.26a1 1 0 011.21-.5l4.49 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z"/></svg>
                                    </a>
                                    <a href="https://wa.me/{{ $telWa }}?text={{ rawurlencode('Bonjour ' . $cmd->client->nom_complet . ', c\'est D-shop au sujet de votre commande ' . $cmd->reference . '.') }}"
                                       target="_blank" rel="noopener"
                                       class="w-7 h-7 rounded-full bg-green-100 hover:bg-green-200 text-green-800 flex items-center justify-center transition-colors" aria-label="Écrire sur WhatsApp à {{ $cmd->client->nom_complet }}" title="WhatsApp">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.42-4.03 8-9 8a9.86 9.86 0 01-4-.83L3 20l1.3-3.9A7.6 7.6 0 013 12c0-4.42 4.03-8 9-8s9 3.58 9 8z"/></svg>
                                    </a>
                                @endif
                            </div>
                        </td>
                        <td class="py-4 px-4 text-xs font-semibold text-gray-700 max-w-[220px] truncate" title="{{ $cmd->client->commune_quartier }}">
                            {{ $cmd->client->commune_quartier }}
                        </td>
                        <td class="py-4 px-4 font-price font-extrabold text-gray-900 text-base whitespace-nowrap">
                            {{ number_format($cmd->montant_total, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="py-4 px-4">
                            @if($cmd->statut === 'en_attente')
                                <span class="px-3 py-1.5 rounded-full text-xs font-black bg-amber-100 text-amber-900">En attente</span>
                            @elseif($cmd->statut === 'confirmee')
                                <span class="px-3 py-1.5 rounded-full text-xs font-black bg-blue-100 text-blue-900">Confirmée</span>
                            @elseif($cmd->statut === 'livree')
                                <span class="px-3 py-1.5 rounded-full text-xs font-black bg-green-100 text-green-900">Livrée</span>
                            @else
                                <span class="px-3 py-1.5 rounded-full text-xs font-black bg-gray-100 text-gray-800">{{ ucfirst($cmd->statut) }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                @if($cmd->statut === 'en_attente')
                                    <form action="{{ route('admin.commandes.statut', $cmd) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="statut" value="confirmee">
                                        <button type="submit" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3 py-1.5 rounded-full transition-colors">
                                            Confirmer
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.commandes.index') }}#cmd-{{ $cmd->id }}" class="inline-flex items-center gap-1 bg-orange-50 hover:bg-orange-100 text-orange-700 text-xs font-bold px-3 py-1.5 rounded-full transition-colors">
                                    Voir
                                </a>
                                <form action="{{ route('admin.commandes.destroy', $cmd) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Supprimer définitivement la commande {{ $cmd->reference }} ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Supprimer la commande" class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-red-50 hover:bg-red-100 text-red-700 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-gray-600 text-base">Aucune commande pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($stockBas->isNotEmpty())
<script>
    setTimeout(function () {
        const alertBox = document.getElementById('stock-bas-alert');
        if (!alertBox) return;
        alertBox.style.opacity = '0';
        alertBox.style.transform = 'translateY(-6px)';
        setTimeout(() => alertBox.remove(), 500);
    }, 5000);
</script>
@endif
@endsection