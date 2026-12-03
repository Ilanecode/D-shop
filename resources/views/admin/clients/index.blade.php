@extends('layouts.admin')

@section('title', 'Gestion des Clients D-shop Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
    <div>
        <h1 class="font-display font-black text-2xl sm:text-3xl lg:text-4xl text-gray-900 tracking-tight">Clients D-shop</h1>
        <p class="text-sm sm:text-base text-gray-500 mt-1">Historique des clients ayant commandé sur la boutique avec leur total d'achat</p>
    </div>
    
    <form method="GET" action="{{ route('admin.clients.index') }}" class="w-full sm:w-auto">
        <div class="relative">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nom, WhatsApp..." class="bg-white border border-gray-200 text-sm font-bold text-gray-800 rounded-full pl-11 pr-5 py-2.5 sm:py-3 shadow-xs focus:outline-none focus:ring-2 focus:ring-orange-500 w-full sm:w-64">
            <svg class="w-5 h-5 text-gray-400 absolute left-3.5 top-2.5 sm:top-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl sm:rounded-[2.5rem] p-4 sm:p-8 border border-gray-100 shadow-soft overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="text-xs font-black uppercase tracking-wider text-gray-400 border-b border-gray-100">
                <tr>
                    <th class="py-4 px-5">Client</th>
                    <th class="py-4 px-5">WhatsApp</th>
                    <th class="py-4 px-5">Commune habituelle</th>
                    <th class="py-4 px-5">Commandes</th>
                    <th class="py-4 px-5">Total Acheté</th>
                    <th class="py-4 px-5 text-right">Contacter</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($clients as $c)
                    <tr class="hover:bg-gray-50/70 transition-colors">
                        <td class="py-4.5 px-5">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-700 font-black text-sm flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($c->nom_complet, 0, 2)) }}
                                </div>
                                <span class="font-extrabold text-gray-900 text-base">{{ $c->nom_complet }}</span>
                            </div>
                        </td>
                        <td class="py-4.5 px-5 font-mono text-sm font-bold text-gray-700">{{ $c->whatsapp }}</td>
                        <td class="py-4.5 px-5 text-sm font-semibold text-gray-600">{{ $c->commune_quartier }}</td>
                        <td class="py-4.5 px-5">
                            <span class="px-3 py-1.5 rounded-full text-xs font-black bg-gray-100 text-gray-800">
                                {{ $c->commandes_count ?? $c->commandes->count() }} commande(s)
                            </span>
                        </td>
                        <td class="py-4.5 px-5 font-price font-extrabold text-orange-600 text-base">
                            {{ number_format($c->commandes->sum('montant_total'), 0, ',', ' ') }} FCFA
                        </td>
                        <td class="py-4.5 px-5 text-right">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $c->whatsapp) }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-extrabold bg-green-50 text-green-700 hover:bg-green-100 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                <span>WhatsApp</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-gray-400 text-base">Aucun client trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pt-6">
        {{ $clients->links() }}
    </div>
</div>
@endsection