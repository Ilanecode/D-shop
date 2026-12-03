@extends('layouts.shop')

@section('title', $article->nom . ' D-shop')

@section('content')
@php
    // Tailles : tableau, JSON ou valeur par défaut
    $tailles = is_array($article->tailles) ? $article->tailles : (json_decode($article->tailles, true) ?: ['Standard']);
    if (empty($tailles)) { $tailles = ['Standard']; }
    $uneSeuleTaille = count($tailles) === 1;

    $stock = max(0, (int) $article->stock);
    $prixTxt = number_format($article->prix, 0, ',', ' ') . ' FCFA';

    // WhatsApp de la boutique (SHOP_WHATSAPP dans .env)
    $waShop = preg_replace('/\D+/', '', (string) config('app.shop_whatsapp'));
    $waTaille = $waShop !== ''
        ? 'https://wa.me/' . $waShop . '?text=' . rawurlencode('Bonjour D-shop, j\'hésite sur la taille de : ' . $article->nom)
        : null;
@endphp

<main class="flex-1 w-full max-w-[1200px] mx-auto px-4 sm:px-6 py-6 sm:py-8 pb-28 md:pb-8 fade-in">
    <!-- Fil d'Ariane -->
    <!--<nav aria-label="Fil d'Ariane" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm font-medium text-gray-600 mb-5 sm:mb-6">
        <a href="{{ route('boutique.index') }}" class="hover:text-orange-700 transition-colors">Accueil</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('boutique.catalogue') }}" class="hover:text-orange-700 transition-colors">Catalogue</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('boutique.catalogue', ['categorie' => $article->categorie]) }}" class="hover:text-orange-700 transition-colors">{{ ucfirst($article->categorie) }}</a>
        <span aria-hidden="true">/</span>
        <span class="text-gray-900 truncate max-w-[60vw]">{{ $article->nom }}</span>
    </nav>-->

    <!-- Détail article -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5 sm:p-8 mb-12">
        <div class="grid grid-cols-1 md:grid-cols-[5fr_6fr] gap-6 lg:gap-12 items-start">

            <!-- Photo : image entière visible, adaptée mobile/tablette/PC -->
            <div data-animate="zoom-in" class="h-[320px] sm:h-[420px] md:h-[min(70vh,520px)] w-full rounded-2xl sm:rounded-3xl overflow-hidden bg-gray-50 border border-gray-100 relative">
                <img id="main-image" src="{{ $article->photo }}" alt="{{ $article->nom }}" fetchpriority="high" class="w-full h-full object-cover">

                @if($article->meilleure_vente)
                    <span class="absolute top-4 left-4 px-3.5 py-1.5 rounded-full text-xs font-medium tracking-wide shadow-sm bg-gray-900 text-white">Best Seller</span>
                @else
                    <span class="absolute top-4 left-4 px-3.5 py-1.5 rounded-full text-xs font-medium tracking-wide shadow-sm bg-orange-600 text-white">Nouveau</span>
                @endif

                @if($stock === 0)
                    <span class="absolute bottom-4 left-4 px-3 py-1 rounded-full text-xs font-semibold bg-red-700 text-white shadow-sm">Rupture de stock</span>
                @elseif($stock <= 5)
                    <span class="absolute bottom-4 left-4 px-3 py-1 rounded-full text-xs font-semibold bg-white/95 text-orange-800 shadow-sm">Plus que {{ $stock }} en stock</span>
                @endif
            </div>

            <!-- Infos -->
            <div class="space-y-4">
                <div>
                    <div class="flex items-center gap-2.5 mb-2.5">
                        <span class="text-xs font-medium uppercase tracking-wider text-orange-800 bg-orange-50 px-3 py-1 rounded-full border border-orange-100/60">
                            {{ ucfirst($article->categorie) }}
                        </span>
                        {{-- Avis retirés : la note 4.9 (48 avis) était écrite en dur dans le code.
                             À remettre seulement quand de vrais avis seront enregistrés en base.
                        <div class="flex items-center gap-1.5 text-sm text-gray-500">★ 4.9 (48 avis vérifiés)</div>
                        --}}
                    </div>

                    <h1 data-split class="font-poppins font-semibold text-2xl sm:text-3xl text-gray-900 leading-tight mb-3">{{ $article->nom }}</h1>

                    <div data-animate="fade-up" data-delay="120" class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                        <span class="font-price font-bold text-3xl sm:text-4xl text-orange-700">{{ $prixTxt }}</span>
                        <span class="text-sm text-gray-600">TTC • Livraison partout à Abidjan</span>
                    </div>
                </div>

                <p data-animate="fade-up" data-delay="180" class="text-gray-700 text-sm sm:text-base leading-relaxed">
                    {{ $article->description ?: 'Une pièce coupée dans un tissu respirant et élégant, offrant un confort absolu pour vos sorties, le bureau ou vos cérémonies à Abidjan.' }}
                </p>

                <!-- Tailles : aucune présélection si plusieurs choix -->
                <div id="size-box" class="p-1 -m-1 transition-shadow">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-xs font-semibold text-gray-700 uppercase tracking-wider" id="size-title">Choisissez une taille :</span>
                        <span id="selected-size-label" class="text-xs font-semibold {{ $uneSeuleTaille ? 'text-orange-800' : 'text-gray-600' }}">
                            {{ $uneSeuleTaille ? 'Taille : ' . $tailles[0] : 'Aucune taille choisie' }}
                        </span>
                    </div>
                    <div class="flex flex-wrap gap-2.5" id="size-options" role="group" aria-labelledby="size-title">
                        @foreach($tailles as $t)
                            <button type="button" data-size="{{ $t }}" aria-pressed="{{ $uneSeuleTaille ? 'true' : 'false' }}" @if($stock === 0) disabled @endif
                                class="size-btn px-5 py-2.5 text-sm font-medium rounded-2xl border-2 transition-all disabled:opacity-50 disabled:cursor-not-allowed {{ $uneSeuleTaille ? 'border-orange-600 bg-orange-50 text-orange-800' : 'border-gray-200 bg-white text-gray-800 hover:border-gray-400' }}">
                                {{ $t }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Aide taille -->
                    <details class="mt-3 text-sm text-gray-700 group">
                        <summary class="cursor-pointer font-semibold text-orange-800 hover:underline select-none">Guide des tailles</summary>
                        <div class="mt-2 p-4 rounded-2xl bg-gray-50 border border-gray-100 space-y-2">
                            @if($article->categorie === 'enfants')
                                <table class="w-full text-left text-sm">
                                    <thead><tr class="text-xs uppercase tracking-wider text-gray-600"><th class="py-1 pr-4">Taille</th><th class="py-1">Hauteur de l'enfant (approx.)</th></tr></thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <tr><td class="py-1.5 pr-4 font-semibold">2 ans</td><td>86 – 92 cm</td></tr>
                                        <tr><td class="py-1.5 pr-4 font-semibold">4 ans</td><td>98 – 104 cm</td></tr>
                                        <tr><td class="py-1.5 pr-4 font-semibold">6 ans</td><td>110 – 116 cm</td></tr>
                                        <tr><td class="py-1.5 pr-4 font-semibold">8 ans</td><td>122 – 128 cm</td></tr>
                                    </tbody>
                                </table>
                                <p class="text-xs text-gray-600">Mesures indicatives. Entre deux tailles, prenez la plus grande.</p>
                            @else
                                <p>Un doute sur votre taille ? Dites-nous votre taille habituelle, nous vous conseillons.</p>
                            @endif
                            @if($waTaille)
                                <a href="{{ $waTaille }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-semibold text-green-800 hover:underline">
                                    Demander conseil sur WhatsApp &rarr;
                                </a>
                            @endif
                        </div>
                    </details>
                </div>

                <!-- Quantité -->
                <div>
                    <label for="detail-qty" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Quantité :</label>
                    <div class="inline-flex items-center bg-gray-100 rounded-full p-1 border border-gray-200">
                        <button type="button" onclick="changeQty(-1)" aria-label="Diminuer la quantité" @if($stock === 0) disabled @endif class="w-9 h-9 rounded-full bg-white flex items-center justify-center font-bold text-gray-800 hover:bg-gray-50 shadow-xs disabled:opacity-50">-</button>
                        <input type="number" id="detail-qty" value="{{ $stock === 0 ? 0 : 1 }}" min="1" max="{{ $stock }}" class="w-12 text-center bg-transparent text-sm font-bold text-gray-900 focus:outline-none" readonly>
                        <button type="button" onclick="changeQty(1)" aria-label="Augmenter la quantité" @if($stock === 0) disabled @endif class="w-9 h-9 rounded-full bg-white flex items-center justify-center font-bold text-gray-800 hover:bg-gray-50 shadow-xs disabled:opacity-50">+</button>
                    </div>
                </div>

                <!-- Boutons d'action : juste sous la quantité, donc visibles sans défiler -->
                <div class="md:sticky md:bottom-0 z-10 bg-white pt-4 pb-2 border-t border-gray-100 flex flex-col sm:flex-row gap-3">
                    @if($stock > 0)
                        <button type="button" onclick="addToCartFromDetail()" class="flex-1 py-3 rounded-full bg-gray-900 hover:bg-gray-800 text-white font-bold text-sm flex items-center justify-center gap-2 transition-all shadow-xs hover:-translate-y-0.5">
                            <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span>Ajouter au panier</span>
                        </button>
                        <button type="button" onclick="buyNowFromDetail()" class="flex-1 py-3 rounded-full bg-orange-600 hover:bg-orange-700 text-white font-bold text-sm shadow-md shadow-orange-600/25 flex items-center justify-center gap-2 transition-all hover:-translate-y-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            <span>Commander directement</span>
                        </button>
                    @else
                        <p class="flex-1 py-3 rounded-full bg-gray-200 text-gray-700 font-bold text-sm text-center">Cet article est en rupture de stock</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Similaires -->
    @if($similaires->count() > 0)
    <section class="mt-12 mb-10">
        <div data-animate="fade-up" class="flex flex-col items-center text-center gap-2 mb-6 sm:mb-8 w-full">
            <span class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-orange-800 block mb-0.5">Vous pourriez aussi aimer</span>
            <h2 class="font-poppins font-bold text-2xl sm:text-3xl text-gray-900 tracking-tight">
                Articles similaires dans la <span class="text-gradient-animate">collection</span>
            </h2>
            <p class="text-sm text-gray-600 font-normal">D'autres pièces sélectionnées pour compléter votre style</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5">
            @foreach($similaires as $sim)
                <div data-animate="fade-up" data-delay="{{ ($loop->index % 4) * 80 }}" class="group bg-white rounded-2xl p-2.5 sm:p-4 border border-gray-100 shadow-soft hover:shadow-card hover:-translate-y-1 transition-all flex flex-col justify-between">
                    <div>
                        <a href="{{ route('boutique.article', $sim) }}" class="relative aspect-[4/4.8] w-full rounded-xl overflow-hidden bg-gray-100 block mb-3.5">
                            <img src="{{ $sim->photo }}" alt="{{ $sim->nom }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </a>
                        <p class="text-xs font-bold uppercase tracking-wider text-orange-800 mb-1">{{ ucfirst($sim->categorie) }}</p>
                        <a href="{{ route('boutique.article', $sim) }}" class="font-poppins font-bold text-gray-900 text-sm sm:text-base leading-snug line-clamp-1 hover:text-orange-700 transition-colors">
                            {{ $sim->nom }}
                        </a>
                    </div>
                    <div class="pt-3 mt-2 flex items-center justify-between border-t border-gray-100">
                        <span class="font-price font-bold text-gray-900 text-sm sm:text-base">{{ number_format($sim->prix, 0, ',', ' ') }} FCFA</span>
                        <a href="{{ route('boutique.article', $sim) }}" class="text-xs sm:text-sm font-medium text-orange-800 hover:underline">Voir &rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif
</main>

<!-- Barre d'achat fixe sur téléphone -->
@if($stock > 0)
    <div id="mobile-buy-bar" class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur border-t border-gray-200 px-4 py-3 flex items-center gap-3 transition-transform duration-300">
        <div class="leading-tight">
            <p class="text-xs text-gray-600">Prix</p>
            <p class="font-price font-bold text-lg text-orange-700 whitespace-nowrap">{{ $prixTxt }}</p>
        </div>
        <button type="button" onclick="addToCartFromDetail()" class="flex-1 py-3 rounded-full bg-orange-600 hover:bg-orange-700 text-white font-bold text-sm flex items-center justify-center gap-2 shadow-md shadow-orange-600/25">
            <span>Ajouter au panier</span>
        </button>
    </div>
@endif

<script>
    // Données de l'article (échappées correctement pour JavaScript)
    const ARTICLE = {
        id: @json($article->id),
        nom: @json($article->nom),
        prix: @json((float) $article->prix),
        photo: @json($article->photo),
        stock: @json($stock)
    };

    let currentSelectedSize = @json($uneSeuleTaille ? $tailles[0] : null);

    const SIZE_ON  = 'size-btn px-5 py-2.5 text-sm font-bold rounded-2xl border-2 border-orange-600 bg-orange-50 text-orange-800 shadow-xs transition-all disabled:opacity-50';
    const SIZE_OFF = 'size-btn px-5 py-2.5 text-sm font-medium rounded-2xl border-2 border-gray-200 bg-white text-gray-800 hover:border-gray-400 transition-all disabled:opacity-50';

    function selectSize(size, btn) {
        currentSelectedSize = size;
        const label = document.getElementById('selected-size-label');
        label.textContent = 'Taille choisie : ' + size;
        label.className = 'text-xs font-semibold text-orange-800';
        document.querySelectorAll('.size-btn').forEach(b => {
            b.className = SIZE_OFF;
            b.setAttribute('aria-pressed', 'false');
        });
        btn.className = SIZE_ON;
        btn.setAttribute('aria-pressed', 'true');
    }

    document.querySelectorAll('.size-btn').forEach(btn => {
        btn.addEventListener('click', () => selectSize(btn.dataset.size, btn));
    });

    function changeQty(delta) {
        if (ARTICLE.stock <= 0) return;
        const input = document.getElementById('detail-qty');
        let val = (parseInt(input.value, 10) || 1) + delta;
        if (val < 1) val = 1;
        if (val > ARTICLE.stock) {
            val = ARTICLE.stock;
            showToast('Stock maximum atteint : ' + ARTICLE.stock + ' pièce(s).', 'error');
        }
        input.value = val;
    }

    // Vérifie taille, stock et panier ; renvoie la quantité à ajouter, ou null
    function readSelection() {
        if (ARTICLE.stock <= 0) {
            showToast('Cet article est en rupture de stock.', 'error');
            return null;
        }

        if (!currentSelectedSize) {
            showToast('Choisissez une taille avant de continuer.', 'error');
            const box = document.getElementById('size-box');
            box.classList.add('ring-2', 'ring-red-600', 'ring-offset-4', 'rounded-2xl');
            box.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => box.classList.remove('ring-2', 'ring-red-600', 'ring-offset-4', 'rounded-2xl'), 2500);
            return null;
        }

        const qty = parseInt(document.getElementById('detail-qty').value, 10) || 1;
        const dejaAuPanier = getCart()
            .filter(i => i.article_id == ARTICLE.id)
            .reduce((s, i) => s + i.quantite, 0);
        const reste = ARTICLE.stock - dejaAuPanier;

        if (qty > reste) {
            showToast(reste <= 0
                ? 'Tout le stock disponible est déjà dans votre panier.'
                : 'Il ne reste que ' + reste + ' pièce(s) disponible(s) pour vous.', 'error');
            return null;
        }
        return qty;
    }

    function addToCartFromDetail() {
        const qty = readSelection();
        if (qty === null) return;
        quickAddToCart(ARTICLE.id, ARTICLE.nom, ARTICLE.prix, ARTICLE.photo, currentSelectedSize, qty, true);
    }

    function buyNowFromDetail() {
        const qty = readSelection();
        if (qty === null) return;
        quickAddToCart(ARTICLE.id, ARTICLE.nom, ARTICLE.prix, ARTICLE.photo, currentSelectedSize, qty, false);
        openCheckoutModal();
    }

    // La barre d'achat mobile se range quand le pied de page apparaît
    (function () {
        const bar = document.getElementById('mobile-buy-bar');
        const footer = document.querySelector('footer');
        if (bar && footer && 'IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                bar.classList.toggle('translate-y-full', entries[0].isIntersecting);
            }).observe(footer);
        }
    })();
</script>
@endsection