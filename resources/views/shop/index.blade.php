@extends('layouts.shop')

@section('title', 'D-shop Boutique de Mode')

@section('content')

{{-- Active le mode animation dès le départ (si le JS est coupé, tout reste visible) --}}
<script>document.documentElement.classList.add('js');</script>

<style>
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes wordIn {
    from { opacity: 0; transform: translateY(.6em); filter: blur(6px); }
    to   { opacity: 1; transform: none; filter: blur(0); }
}
@keyframes shimmer {
    to { background-position: 200% center; }
}

/* Titre du hero : apparition mot par mot */
[data-split] .word {
    display: inline-block;
    animation: wordIn .7s cubic-bezier(.2,.7,.2,1) backwards;
    animation-delay: calc(var(--i) * 90ms);
}

/* Ligne en dégradé animé */
.text-shimmer {
    display: inline-block;
    background-image: linear-gradient(90deg, #f97316, #d97706, #fb923c, #f97316);
    background-size: 200% auto;
    animation: wordIn .8s ease-out .5s backwards, shimmer 4s linear infinite;
}

/* Apparition au scroll (masqué seulement si le JS est actif) */
.js .reveal { opacity: 0; }
.js .reveal.is-visible {
    opacity: 1;
    animation: fadeUp .7s ease-out backwards;
    animation-delay: var(--d, 0ms);
}

/* Accessibilité : aucune animation si l'utilisateur les a désactivées */
@media (prefers-reduced-motion: reduce) {
    [data-split] .word,
    .text-shimmer,
    .js .reveal.is-visible { animation: none; }
    .js .reveal { opacity: 1; }
}
</style>

<main class="flex-1 fade-in">
    <!-- 1. HERO BANNER MAJESTUEUX (STYLE CRESCENDO ÉLÉGANT & COMPACT) -->
    <section class="w-full max-w-[1200px] mx-auto px-4 sm:px-6 pt-3 pb-8 sm:pb-10">
        <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden bg-gradient-to-br from-orange-50/80 via-white to-amber-50/60 border border-orange-100/90 shadow-card">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-6 sm:gap-8 p-6 sm:p-8 lg:p-10">
                
                <!-- Colonne Gauche : Titre, Slogan, CTA et Réassurance -->
                <div class="lg:col-span-7 space-y-5 z-10">
                    <div class="space-y-2">
                        <h1 class="text-2xl sm:text-3xl lg:text-[38px] font-bold text-gray-900 leading-[1.18] tracking-tight">
                            <span data-split>Découvre le style.</span><br/>
                            <span class="text-shimmer text-transparent bg-clip-text">Viens vivre la tendance.</span>
                        </h1>
                    </div>

                    <p data-animate="fade-up" data-delay="180" class="text-gray-600 text-sm sm:text-base max-w-lg leading-relaxed font-normal">
                        Des vêtements élégants pour Hommes, Femmes et Enfants, livrés en express partout à Abidjan.
                    </p>

                    <!-- Boutons CTA -->
                    <div data-animate="fade-up" data-delay="280" class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ route('boutique.catalogue') }}" class="inline-flex items-center gap-2.5 bg-orange-500 hover:bg-orange-600 text-white font-medium px-6 py-3 rounded-full shadow-md shadow-orange-500/25 transition-all hover:-translate-y-0.5 text-sm sm:text-base">
                            <span>Explorer la boutique</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="#nouveautes" class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-800 font-medium px-5 py-3 rounded-full border border-gray-200 shadow-xs transition-all text-sm sm:text-base">
                            <span>Voir les nouveautés</span>
                        </a>
                    </div>

                    <!-- 3 Puces de réassurance -->
                    <div data-animate="fade-up" data-delay="380" class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-5 border-t border-orange-100/80">
                        <div class="flex items-center gap-3 bg-white/70 p-2.5 sm:p-3 rounded-xl border border-orange-100/50">
                            <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center text-orange-500 shrink-0 border border-orange-100/60">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Livraison Express</p>
                                <p class="text-xs text-gray-500 font-normal">Partout à Abidjan</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 bg-white/70 p-2.5 sm:p-3 rounded-xl border border-orange-100/50">
                            <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center text-orange-500 shrink-0 border border-orange-100/60">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Paiement Flexible</p>
                                <p class="text-xs text-gray-500 font-normal">Wave ou Espèces</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 bg-white/70 p-2.5 sm:p-3 rounded-xl border border-orange-100/50">
                            <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center text-orange-500 shrink-0 border border-orange-100/60">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Échange Facile</p>
                                <p class="text-xs text-gray-500 font-normal">Si taille inadaptée</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Colonne Droite : Image Modèle Haute Définition avec Badge -30% -->
                <div data-animate="zoom-in" data-delay="180" class="lg:col-span-5 relative flex items-center justify-center">
                    <div class="absolute w-64 h-64 sm:w-72 sm:h-72 rounded-full bg-orange-200/50 -z-0 blur-2xl"></div>
                    
                    <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden shadow-xl h-[260px] sm:h-[340px] lg:h-[400px] w-full max-w-sm bg-gray-900 z-10">
                        <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1000&q=80" alt="Mode D-shop" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    </div>

                    <!-- Pastille Ronde Promo Flottante
                    <div class="absolute -bottom-3 -left-2 sm:left-1 bg-gradient-to-br from-orange-500 to-rose-500 text-white rounded-full w-24 h-24 sm:w-26 sm:h-26 flex flex-col items-center justify-center text-center shadow-lg border-4 border-white transform -rotate-6 z-20">
                        <span class="text-[10px] sm:text-[11px] uppercase font-medium tracking-wider opacity-90">Jusqu'à</span>
                        <span class="font-extrabold text-xl sm:text-2xl leading-none my-0.5">-30%</span>
                        <span class="text-[9px] sm:text-[10px] font-normal">Cette semaine</span>
                    </div>-->
                </div>

            </div>
        </div>
    </section>

    <!-- 2. SECTION NOUVEAUTÉS (TITRES ET CARTES ÉLÉGANTS & PROPORTIONNÉS) -->
    <section id="nouveautes" class="w-full max-w-[1200px] mx-auto px-4 sm:px-6 py-8 sm:py-10">
        
        <div class="flex flex-col items-center text-center gap-3 mb-6 sm:mb-8 w-full">
            <div class="reveal">
                <h2 class="font-poppins font-bold text-2xl sm:text-3xl text-gray-900 tracking-tight">
                    Nouveautés <span class="text-gradient-animate">D-shop</span>
                </h2>
                <p class="text-sm sm:text-base text-gray-500 mt-1 font-normal">
                    Les dernières pièces tendance fraîchement ajoutées en boutique
                </p>
            </div>

            <a href="{{ route('boutique.catalogue') }}"
            class="text-sm font-semibold text-orange-600 hover:text-orange-700 inline-flex items-center gap-1.5 transition-all duration-300 hover:gap-2.5">
                <span>Explorer tout le catalogue</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
            @forelse($nouveautes as $article)
                @php $tailles = is_array($article->tailles) ? $article->tailles : json_decode($article->tailles, true) ?? ['M']; @endphp
                <div class="reveal group bg-white rounded-2xl p-2.5 sm:p-4 border border-gray-100 shadow-soft hover:shadow-card hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between" style="--d: {{ ($loop->index % 4) * 100 }}ms">
                    <div>
                        <!-- Photo Produit -->
                        <a href="{{ route('boutique.article', $article) }}" class="relative aspect-[4/4.8] w-full rounded-xl overflow-hidden bg-gray-100 cursor-pointer mb-3.5 block">
                            <img src="{{ $article->photo }}" alt="{{ $article->nom }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                            
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-medium tracking-wide shadow-sm bg-orange-500 text-white">
                                Nouveau
                            </span>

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

                            <!-- Étoiles de notation & Tailles nettes & lisibles -->
                            <div class="flex flex-wrap items-center justify-between gap-1.5 pt-1">
                                <!--<div class="flex items-center gap-1 text-xs text-gray-500">
                                    <svg class="w-3.5 h-3.5 fill-amber-400 text-amber-400" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span class="font-bold text-gray-700">4.9</span>
                                    <span class="text-gray-400">(42)</span>
                                </div>-->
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
            @empty
                <p class="col-span-4 text-center py-12 text-gray-400 text-sm">Aucun article pour le moment.</p>
            @endforelse
        </div>
    </section>

    <!-- 3. SECTION CATÉGORIES EN GRANDES CARTES PASTEL (SHOP BY CATEGORY) -->
    <section class="w-full max-w-[1200px] mx-auto px-4 sm:px-6 py-8 sm:py-10">
        <div class="flex flex-col items-center text-center gap-3 mb-6 sm:mb-8 w-full">
            <div class="reveal">
                <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-orange-600 block mb-1">Pour toute la famille</span>
                <h2 class="font-poppins font-bold text-2xl sm:text-3xl text-gray-900 tracking-tight">
                    Acheter par <span class="text-gradient-animate">Catégorie</span>
                </h2>
                <p class="text-sm sm:text-base text-gray-500 mt-1 font-normal">
                    Explorez nos collections dédiées avec un style unique
                </p>
            </div>

            <a href="{{ route('boutique.catalogue') }}"
               class="text-sm font-semibold text-orange-600 hover:text-orange-700 inline-flex items-center gap-1.5 transition-all duration-300 hover:gap-2.5">
                <span>Voir toutes les catégories</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            <!-- Catégorie Femmes -->
            <a href="{{ route('boutique.catalogue', ['categorie' => 'femmes']) }}" class="reveal group relative rounded-2xl overflow-hidden bg-rose-50/70 border border-rose-100 p-5 sm:p-7 flex items-center justify-between hover:shadow-card hover:-translate-y-1 transition-all duration-300" style="--d: 0ms">
                <div class="space-y-1.5 z-10 max-w-[58%]">
                    <span class="inline-flex p-2.5 rounded-xl bg-white text-rose-500 shadow-xs border border-rose-100/60">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    </span>
                    <h3 class="font-poppins font-semibold text-lg sm:text-xl text-gray-900">Femmes</h3>
                    <p class="text-xs text-gray-500 leading-relaxed font-normal">Robes élégantes, tailleurs chic, vestes & ensembles tendance</p>
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-rose-600 pt-1 group-hover:translate-x-1.5 transition-transform">
                        <span>Découvrir la collection</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </span>
                </div>
                <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=500&q=80" alt="Femmes" class="w-28 h-36 sm:w-36 sm:h-44 object-cover rounded-xl shadow-md group-hover:scale-105 transition-transform duration-300">
            </a>

            <!-- Catégorie Hommes -->
            <a href="{{ route('boutique.catalogue', ['categorie' => 'hommes']) }}" class="reveal group relative rounded-2xl overflow-hidden bg-sky-50/70 border border-sky-100 p-5 sm:p-7 flex items-center justify-between hover:shadow-card hover:-translate-y-1 transition-all duration-300" style="--d: 100ms">
                <div class="space-y-1.5 z-10 max-w-[58%]">
                    <span class="inline-flex p-2.5 rounded-xl bg-white text-sky-600 shadow-xs border border-sky-100/60">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </span>
                    <h3 class="font-poppins font-semibold text-lg sm:text-xl text-gray-900">Hommes</h3>
                    <p class="text-xs text-gray-500 leading-relaxed font-normal">Chemises en lin, t-shirts premium & ensembles urbains</p>
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-sky-700 pt-1 group-hover:translate-x-1.5 transition-transform">
                        <span>Découvrir la collection</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </span>
                </div>
                <img src="https://images.unsplash.com/photo-1516826957135-700dedea698c?auto=format&fit=crop&w=500&q=80" alt="Hommes" class="w-28 h-36 sm:w-36 sm:h-44 object-cover rounded-xl shadow-md group-hover:scale-105 transition-transform duration-300">
            </a>

            <!-- Catégorie Enfants -->
            <a href="{{ route('boutique.catalogue', ['categorie' => 'enfants']) }}" class="reveal group relative rounded-2xl overflow-hidden bg-amber-50/70 border border-amber-100 p-5 sm:p-7 flex items-center justify-between hover:shadow-card hover:-translate-y-1 transition-all duration-300" style="--d: 200ms">
                <div class="space-y-1.5 z-10 max-w-[58%]">
                    <span class="inline-flex p-2.5 rounded-xl bg-white text-amber-600 shadow-xs border border-amber-100/60">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <h3 class="font-poppins font-semibold text-lg sm:text-xl text-gray-900">Enfants</h3>
                    <p class="text-xs text-gray-500 leading-relaxed font-normal">Tenues confortables, robes brodées & ensembles junior</p>
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-amber-700 pt-1 group-hover:translate-x-1.5 transition-transform">
                        <span>Découvrir la collection</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </span>
                </div>
                <img src="https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=500&q=80" alt="Enfants" class="w-28 h-36 sm:w-36 sm:h-44 object-cover rounded-xl shadow-md group-hover:scale-105 transition-transform duration-300">
            </a>
        </div>
    </section>

    <!-- 4. BANNIÈRE OFFRE EXCLUSIVE NOIRE -->
    <section class="w-full max-w-[1200px] mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <div class="reveal rounded-2xl bg-gradient-to-r from-gray-950 via-gray-900 to-gray-950 text-white p-6 sm:p-8 lg:p-10 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-80 h-80 rounded-full bg-orange-500/20 blur-3xl pointer-events-none"></div>

            <div class="flex items-center gap-5 z-10">
                <div class="hidden sm:flex w-16 h-16 rounded-full bg-white text-gray-900 flex-col items-center justify-center text-center shadow-lg shrink-0 border-3 border-orange-500">
                    <span class="text-[9px] uppercase font-bold text-orange-600 tracking-wider">Offre</span>
                    <span class="font-extrabold text-base text-gray-900 leading-none">Flash</span>
                </div>
                <div class="space-y-1">
                    <h3 class="font-poppins font-semibold text-xl sm:text-2xl text-white">Mode D-shop Commandez sans créer de compte !</h3>
                    <p class="text-gray-300 text-xs sm:text-sm max-w-xl leading-relaxed font-normal">
                        Passer votre commande en 1 clic. Paiement en espèces ou à la livraison partout.
                    </p>
                </div>
            </div>
            
            <a href="{{ route('boutique.catalogue') }}" class="w-full md:w-auto bg-white hover:bg-orange-50 text-gray-900 font-medium px-6 py-3 rounded-full transition-all shrink-0 text-center shadow-md hover:-translate-y-0.5 text-sm sm:text-base z-10">
                Commander maintenant
            </a>
        </div>
    </section>

    <!-- 5. SECTION MEILLEURES VENTES (TITRES ET CARTES ÉLÉGANTS & PROPORTIONNÉS) -->
    <section class="w-full max-w-[1200px] mx-auto px-4 sm:px-6 py-8 sm:py-10">
        <div class="flex flex-col items-center text-center gap-3 mb-6 sm:mb-8 w-full">
            <div class="reveal">
                <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-orange-600 block mb-1">Les plus demandés</span>
                <h2 class="font-poppins font-bold text-2xl sm:text-3xl text-gray-900 tracking-tight">
                    Meilleures Ventes <span class="text-gradient-animate">D-shop</span>
                </h2>
                <p class="text-sm sm:text-base text-gray-500 mt-1 font-normal">
                    Les vêtements plébiscités par nos clients cette semaine
                </p>
            </div>

            <a href="{{ route('boutique.catalogue', ['meilleures_ventes' => 1]) }}"
               class="text-sm font-semibold text-orange-600 hover:text-orange-700 inline-flex items-center gap-1.5 transition-all duration-300 hover:gap-2.5">
                <span>Voir toutes les meilleures ventes</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5 lg:gap-6">
            @forelse($meilleuresVentes as $article)
                @php $tailles = is_array($article->tailles) ? $article->tailles : json_decode($article->tailles, true) ?? ['M']; @endphp
                <div class="reveal group bg-white rounded-2xl p-2.5 sm:p-4 border border-gray-100 shadow-soft hover:shadow-card hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between" style="--d: {{ ($loop->index % 4) * 100 }}ms">
                    <div>
                        <!-- Photo Produit -->
                        <a href="{{ route('boutique.article', $article) }}" class="relative aspect-[4/4.8] w-full rounded-xl overflow-hidden bg-gray-100 cursor-pointer mb-3.5 block">
                            <img src="{{ $article->photo }}" alt="{{ $article->nom }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                            
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-medium tracking-wide shadow-sm bg-gray-900 text-white">
                                Best Seller
                            </span>
                        </a>

                        <!-- Catégorie & Titre bien visibles & contrastés -->
                        <div class="px-0.5 space-y-1">
                            <p class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-orange-600">{{ ucfirst($article->categorie) }}</p>
                            <a href="{{ route('boutique.article', $article) }}" class="font-poppins font-bold text-gray-900 text-sm sm:text-base leading-snug group-hover:text-orange-600 transition-colors block line-clamp-2 min-h-[2.5rem]">
                                {{ $article->nom }}
                            </a>

                            <!-- Étoiles de notation & Tailles nettes & lisibles -->
                            <div class="flex flex-wrap items-center justify-between gap-1.5 pt-1">
                                <!--<div class="flex items-center gap-1 text-xs text-gray-500">
                                    <svg class="w-3.5 h-3.5 fill-amber-400 text-amber-400" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span class="font-bold text-gray-700">4.8</span>
                                    <span class="text-gray-400">(68)</span>
                                </div>-->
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
            @empty
                <p class="col-span-4 text-center py-12 text-gray-400 text-sm">Aucune meilleure vente pour le moment.</p>
            @endforelse
        </div>
    </section>

    <!-- 6. BARRE DE CONFIANCE EN BAS DE PAGE -->
    <section class="w-full max-w-[1200px] mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            <div class="reveal bg-white rounded-2xl p-4 sm:p-5 border border-gray-100 shadow-soft flex items-center gap-4" style="--d: 0ms">
                <div class="w-11 h-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0 border border-orange-100/60">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                </div>
                <div>
                    <h4 class="font-poppins font-semibold text-sm sm:text-base text-gray-900">Livraison Express Abidjan</h4>
                    <p class="text-xs text-gray-500 mt-0.5 font-normal">Expédition rapide à domicile ou au bureau</p>
                </div>
            </div>

            <div class="reveal bg-white rounded-2xl p-4 sm:p-5 border border-gray-100 shadow-soft flex items-center gap-4" style="--d: 100ms">
                <div class="w-11 h-11 rounded-xl bg-sky-50 text-[#1DC4FF] flex items-center justify-center shrink-0 border border-sky-100/60">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h4 class="font-poppins font-semibold text-sm sm:text-base text-gray-900">Wave ou Espèces</h4>
                    <p class="text-xs text-gray-500 mt-0.5 font-normal">Paiement 100% sécurisé sans frais cachés</p>
                </div>
            </div>

            <div class="reveal bg-white rounded-2xl p-4 sm:p-5 border border-gray-100 shadow-soft flex items-center gap-4" style="--d: 200ms">
                <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0 border border-green-100/60">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <div>
                    <h4 class="font-poppins font-semibold text-sm sm:text-base text-gray-900">Assistance WhatsApp 7j/7</h4>
                    <p class="text-xs text-gray-500 mt-0.5 font-normal">Conseils personnalisés et suivi de commande</p>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Découpe le titre du hero en mots
    document.querySelectorAll('[data-split]').forEach(el => {
        const words = el.textContent.trim().split(/\s+/);
        el.textContent = '';
        words.forEach((w, i) => {
            const s = document.createElement('span');
            s.className = 'word';
            s.style.setProperty('--i', i);
            s.textContent = w;
            el.append(s);
            if (i < words.length - 1) el.append(' ');
        });
    });

    // 2. Apparition au scroll
    const items = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
        items.forEach(el => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('is-visible');
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.15 });
    items.forEach(el => io.observe(el));
});
</script>
@endsection