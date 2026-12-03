@extends('layouts.shop')

@section('title', 'Catalogue Vêtements D-shop')

@section('content')
<main class="flex-1 w-full max-w-[1200px] mx-auto px-4 sm:px-6 py-6 sm:py-8 fade-in">
    <!-- En-tête catalogue -->
    <div class="flex flex-col items-center text-center gap-2 mb-6 sm:mb-8">
        <div data-animate="fade-down" class="flex items-center justify-center gap-2 text-xs sm:text-sm font-medium text-gray-400 mb-1">
            <a href="{{ route('boutique.index') }}" class="hover:text-orange-500 transition-colors">Accueil</a>
            <span>/</span>
            <span class="text-gray-800">Catalogue Boutique</span>
        </div>
        <h1 class="font-poppins font-bold text-2xl sm:text-3xl text-gray-900 tracking-tight">
            @if(request('categorie'))
                <span data-split>Rayon</span> <span class="text-gradient-animate">{{ ucfirst(request('categorie')) }}</span>
            @elseif(request('meilleures_ventes'))
                <span data-split>Nos Meilleures</span> <span class="text-gradient-animate">Ventes</span>
            @else
                <span data-split>Tous les</span> <span class="text-gradient-animate">Vêtements</span>
            @endif
        </h1>
        <p data-animate="fade-up" data-delay="120" class="text-sm sm:text-base text-gray-500 font-normal max-w-xl">Découvrez l'ensemble de nos collections soigneusement sélectionnées</p>

        <!-- Recherche mobile -->
        <form action="{{ route('boutique.catalogue') }}" method="GET" class="sm:hidden flex items-center bg-white border border-gray-200 rounded-2xl px-4 py-2.5 shadow-xs w-full max-w-sm mt-2">
            <svg class="w-4 h-4 text-gray-400 mr-2.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" placeholder="Rechercher un habit..." value="{{ request('q') }}" class="bg-transparent text-sm text-gray-800 focus:outline-none w-full">
        </form>
    </div>

    <!-- Barre de Filtres -->
    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-100 shadow-soft mb-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <!-- Onglets Catégories -->
        <div class="flex flex-wrap items-center gap-2.5">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mr-1">Rayon :</span>
            <a href="{{ route('boutique.catalogue') }}" class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all {{ !request('categorie') ? 'bg-gray-900 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Tout
            </a>
            <a href="{{ route('boutique.catalogue', array_merge(request()->except('categorie'), ['categorie' => 'femmes'])) }}" class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all {{ request('categorie') === 'femmes' ? 'bg-gray-900 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Femmes
            </a>
            <a href="{{ route('boutique.catalogue', array_merge(request()->except('categorie'), ['categorie' => 'hommes'])) }}" class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all {{ request('categorie') === 'hommes' ? 'bg-gray-900 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Hommes
            </a>
            <a href="{{ route('boutique.catalogue', array_merge(request()->except('categorie'), ['categorie' => 'enfants'])) }}" class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all {{ request('categorie') === 'enfants' ? 'bg-gray-900 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Enfants
            </a>
        </div>

        <!-- Filtre Budget & Tri -->
        <form id="filter-form" action="{{ route('boutique.catalogue') }}" method="GET" class="flex flex-wrap items-center gap-3.5">
            @if(request('categorie'))
                <input type="hidden" name="categorie" value="{{ request('categorie') }}">
            @endif
            @if(request('q'))
                <input type="hidden" name="q" value="{{ request('q') }}">
            @endif

            <div class="flex items-center gap-2">
                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Budget :</label>
                <select name="prix_max" onchange="document.getElementById('filter-form').submit()" class="bg-gray-100 text-gray-800 text-xs sm:text-sm font-medium rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500 cursor-pointer">
                    <option value="">Tous les budgets</option>
                    <option value="15000" {{ request('prix_max') == '15000' ? 'selected' : '' }}>Moins de 15 000 FCFA</option>
                    <option value="25000" {{ request('prix_max') == '25000' ? 'selected' : '' }}>Moins de 25 000 FCFA</option>
                    <option value="40000" {{ request('prix_max') == '40000' ? 'selected' : '' }}>Moins de 40 000 FCFA</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Trier :</label>
                <select name="sort" onchange="document.getElementById('filter-form').submit()" class="bg-gray-100 text-gray-800 text-xs sm:text-sm font-medium rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500 cursor-pointer">
                    <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Nouveautés d'abord</option>
                    <option value="prix_asc" {{ request('sort') == 'prix_asc' ? 'selected' : '' }}>Prix croissant</option>
                    <option value="prix_desc" {{ request('sort') == 'prix_desc' ? 'selected' : '' }}>Prix décroissant</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Grille des Produits Allégée -->
    @if($articles->count() > 0)
        <p class="text-xs sm:text-sm font-medium text-gray-500 mb-5">{{ $articles->total() }} article(s) trouvé(s)</p>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6 mb-10">
            @foreach($articles as $article)
                @php $tailles = is_array($article->tailles) ? $article->tailles : json_decode($article->tailles, true) ?? ['M']; @endphp
                <div data-animate="fade-up" data-delay="{{ ($loop->index % 4) * 80 }}" class="group bg-white rounded-2xl p-2.5 sm:p-4 border border-gray-100 shadow-soft hover:shadow-card hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <!-- Photo Produit -->
                        <a href="{{ route('boutique.article', $article) }}" class="relative aspect-[4/4.8] w-full rounded-xl overflow-hidden bg-gray-100 cursor-pointer mb-3.5 block">
                            <img src="{{ $article->photo }}" alt="{{ $article->nom }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                            
                            @if($article->meilleure_vente)
                                <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-medium tracking-wide shadow-sm bg-gray-900 text-white">
                                    Best Seller
                                </span>
                            @else
                                <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-medium tracking-wide shadow-sm bg-orange-500 text-white">
                                    Nouveau
                                </span>
                            @endif

                            @if($article->stock <= 5 && $article->stock > 0)
                                <span class="absolute bottom-3 left-3 px-2 py-0.5 rounded-full text-[11px] font-normal bg-white/95 text-orange-600 backdrop-blur-xs shadow-sm">
                                    Plus que {{ $article->stock }} en stock
                                </span>
                            @endif
                        </a>

                        <!-- Catégorie & Titre bien visibles & contrastés -->
                        <div class="px-0.5 space-y-1">
                            <p class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-orange-600">{{ ucfirst($article->categorie) }}</p>
                            <a href="{{ route('boutique.article', $article) }}" class="font-poppins font-bold text-gray-900 text-sm sm:text-base leading-snug group-hover:text-orange-600 transition-colors block line-clamp-2 min-h-[2.5rem]">
                                {{ $article->nom }}
                            </a>

                            <!-- Étoiles & Tailles nettes & lisibles -->
                            <div class="flex flex-wrap items-center justify-between gap-1.5 pt-1">
                                <div class="flex items-center gap-1 text-xs text-gray-500">
                                    <svg class="w-3.5 h-3.5 fill-amber-400 text-amber-400" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span class="font-bold text-gray-700">4.9</span>
                                    <span class="text-gray-400">(42)</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    @foreach(array_slice($tailles, 0, 3) as $s)
                                        <span class="text-xs font-bold px-2 py-0.5 rounded-md bg-gray-100 text-gray-900 border border-gray-200/80">{{ $s }}</span>
                                    @endforeach
                                    @if(count($tailles) > 3)
                                        <span class="text-xs font-bold text-gray-500 bg-gray-50 px-1 py-0.5 rounded-md">+{{ count($tailles) - 3 }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Prix & Bouton Choisir la taille pour commander -->
                    <div class="px-0.5 pt-3 mt-2.5 flex items-center justify-between border-t border-gray-100">
                        <div>
                            <span class="font-price font-bold text-gray-900 text-base sm:text-lg">{{ number_format($article->prix, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <a href="{{ route('boutique.article', $article) }}"
                            title="Choisir la taille et commander"
                            class="h-9 w-9 rounded-full bg-orange-50 hover:bg-orange-500 text-orange-600 hover:text-white flex items-center justify-center transition-all duration-200 shadow-xs hover:shadow-md hover:scale-105">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $articles->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl p-16 text-center border border-gray-100 shadow-soft">
            <div class="w-16 h-16 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center mx-auto mb-4 shadow-xs">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-poppins font-bold text-xl text-gray-900">Aucun vêtement ne correspond à vos filtres</h3>
            <p class="text-sm text-gray-500 mt-1 mb-5 font-normal">Essayez de modifier la catégorie ou la tranche de budget.</p>
            <a href="{{ route('boutique.catalogue') }}" class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm px-7 py-3 rounded-full shadow-md shadow-orange-500/25 transition-all">
                Réinitialiser les filtres
            </a>
        </div>
    @endif
</main>
@endsection