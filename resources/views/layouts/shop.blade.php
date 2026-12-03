<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'D-shop Boutique de Mode en Ligne')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter (textes) & Poppins (titres, prix, boutons) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        inter: ['Inter', 'sans-serif'],
                        poppins: ['Poppins', 'sans-serif'],
                        display: ['Poppins', 'sans-serif'],
                        heading: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        dshop: {
                            orange: '#F96316',
                            orangeHover: '#EA580C',
                            orangeLight: '#FFF7ED',
                            black: '#111827',
                            grayBg: '#F8FAFC',
                        }
                    },
                    boxShadow: {
                        'soft': '0 6px 30px -4px rgba(17, 24, 39, 0.06)',
                        'card': '0 16px 40px -8px rgba(17, 24, 39, 0.08)',
                        'hover': '0 20px 45px -10px rgba(249, 99, 22, 0.18)',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; font-weight: 400; background-color: #F8FAFC; color: #1e293b; overflow-x: hidden; }
        p, label, input, textarea, select { font-family: 'Inter', sans-serif; font-weight: 400; }
        h1, h2, h3, h4, h5, h6, .font-heading, .font-display { font-family: 'Poppins', sans-serif; letter-spacing: -0.01em; }
        button, a.btn, .btn, .font-button, [type="submit"], [type="button"] { font-family: 'Poppins', sans-serif; font-weight: 500; }
        .font-price, .price { font-family: 'Poppins', sans-serif; font-weight: 700; }
        .fade-in { animation: fadeIn 0.35s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .slide-in-right { animation: slideRight 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes slideRight { from { transform: translateX(100%); } to { transform: translateX(0); } }

        @keyframes wordIn {
            from { opacity: 0; transform: translateY(0.55em); filter: blur(5px); }
            to   { opacity: 1; transform: none; filter: blur(0); }
        }
        [data-split] .word {
            display: inline-block;
            animation: wordIn 0.65s cubic-bezier(0.2, 0.7, 0.2, 1) backwards;
            animation-delay: calc(var(--i, 0) * 75ms);
        }

        /* Animations de texte et d'apparition au défilement */
        [data-animate] {
            opacity: 0;
            will-change: transform, opacity;
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1), transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }
        [data-animate="fade-up"] { transform: translateY(26px); }
        [data-animate="fade-down"] { transform: translateY(-20px); }
        [data-animate="fade-left"] { transform: translateX(28px); }
        [data-animate="fade-right"] { transform: translateX(-28px); }
        [data-animate="zoom-in"] { transform: scale(0.94); }

        [data-animate].is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Dégradé animé sur les mots clés */
        .text-gradient-animate {
            background: linear-gradient(90deg, #F96316, #F59E0B, #EA580C, #F96316);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: gradientFlow 4s linear infinite;
        }
        @keyframes gradientFlow {
            0% { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        /* Flottement doux pour les badges promo */
        .float-badge {
            animation: floatBadge 3.5s ease-in-out infinite;
        }
        @keyframes floatBadge {
            0%, 100% { transform: translateY(0) rotate(-6deg); }
            50% { transform: translateY(-8px) rotate(-3deg); }
        }

        @media (prefers-reduced-motion: reduce) {
            [data-animate] { opacity: 1 !important; transform: none !important; transition: none !important; }
            [data-split] .word, .text-gradient-animate, .float-badge, .fade-in { animation: none !important; }
        }

        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #F1F5F9; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 9999px; }
    </style>
</head>
<body class="antialiased selection:bg-orange-100 selection:text-orange-700 min-h-screen flex flex-col justify-between bg-slate-50 text-gray-900 text-base">

    <!-- HEADER / NAVIGATION PRINCIPALE CLIENT (RESPONSIVE MOBILE, TABLETTE & PC) -->
    <header class="bg-white/95 backdrop-blur-md border-b border-gray-100 sticky top-0 z-40 shadow-xs">
        <div class="w-full max-w-[1200px] mx-auto px-3 sm:px-6 h-16 sm:h-20 flex items-center justify-between gap-3 sm:gap-6">
            
            <!-- Logo officiel D-shop recadré, net & sans fond gris -->
            <a href="{{ route('boutique.index') }}" class="inline-flex items-center select-none group shrink-0">
                <img src="{{ asset('images/dshop-logo.jpg') }}?v={{ time() }}" alt="D-shop" class="h-10 sm:h-12 w-auto object-contain mix-blend-multiply transition-transform duration-200 group-hover:scale-105">
            </a>

            <!-- Liens de navigation Desktop spacieux & légers -->
            <nav class="hidden md:flex items-center gap-6 lg:gap-8 text-[15px] font-medium">
                <a href="{{ route('boutique.index') }}" class="{{ request()->routeIs('boutique.index') ? 'text-orange-500' : 'text-gray-700 hover:text-orange-500' }} transition-colors relative py-2">
                    Accueil
                    @if(request()->routeIs('boutique.index'))
                        <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-orange-500 rounded-full"></span>
                    @endif
                </a>
                <a href="{{ route('boutique.catalogue') }}" class="{{ request()->routeIs('boutique.catalogue') && !request('categorie') && !request('meilleures_ventes') ? 'text-orange-500' : 'text-gray-700 hover:text-orange-500' }} transition-colors relative py-2">
                    Boutique
                    @if(request()->routeIs('boutique.catalogue') && !request('categorie') && !request('meilleures_ventes'))
                        <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-orange-500 rounded-full"></span>
                    @endif
                </a>
                <a href="{{ route('boutique.catalogue', ['categorie' => 'femmes']) }}" class="{{ request('categorie') === 'femmes' ? 'text-orange-500' : 'text-gray-700 hover:text-orange-500' }} transition-colors relative py-2">
                    Femmes
                    @if(request('categorie') === 'femmes')
                        <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-orange-500 rounded-full"></span>
                    @endif
                </a>
                <a href="{{ route('boutique.catalogue', ['categorie' => 'hommes']) }}" class="{{ request('categorie') === 'hommes' ? 'text-orange-500' : 'text-gray-700 hover:text-orange-500' }} transition-colors relative py-2">
                    Hommes
                    @if(request('categorie') === 'hommes')
                        <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-orange-500 rounded-full"></span>
                    @endif
                </a>
                <a href="{{ route('boutique.catalogue', ['categorie' => 'enfants']) }}" class="{{ request('categorie') === 'enfants' ? 'text-orange-500' : 'text-gray-700 hover:text-orange-500' }} transition-colors relative py-2">
                    Enfants
                    @if(request('categorie') === 'enfants')
                        <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-orange-500 rounded-full"></span>
                    @endif
                </a>
            </nav>

            <!-- Recherche & Actions agrandies -->
            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <form action="{{ route('boutique.catalogue') }}" method="GET" class="hidden sm:flex items-center bg-gray-100/90 focus-within:bg-white focus-within:ring-2 focus-within:ring-orange-500/20 border border-transparent focus-within:border-orange-500 rounded-full px-4 py-2.5 transition-all w-52 lg:w-72">
                    <svg class="w-4 h-4 text-gray-400 mr-2.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="q" placeholder="Rechercher un habit..." value="{{ request('q') }}" class="bg-transparent text-sm text-gray-800 placeholder-gray-400 focus:outline-none w-full">
                </form>

                <!-- Bouton Panier avec compteur -->
                <button onclick="toggleCartDrawer(true)" class="relative p-3 sm:p-3.5 rounded-full bg-gray-100 hover:bg-orange-50 text-gray-900 hover:text-orange-600 transition-colors shadow-xs" aria-label="Panier">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span id="cart-badge" class="hidden absolute -top-1 -right-1 h-6 min-w-[24px] px-1.5 rounded-full bg-orange-500 text-white text-xs font-black flex items-center justify-center shadow-md">
                        0
                    </span>
                </button>


            </div>
        </div>

        <!-- Menu Mobile & Tablette (défilement fluide sans débordement) -->
        <div class="md:hidden flex items-center justify-start sm:justify-center gap-1.5 overflow-x-auto border-t border-gray-100 py-2.5 px-3 bg-white text-xs sm:text-sm font-semibold">
            <a href="{{ route('boutique.index') }}" class="px-3 py-1.5 rounded-xl whitespace-nowrap shrink-0 {{ request()->routeIs('boutique.index') ? 'text-orange-600 bg-orange-50' : 'text-gray-600 hover:bg-gray-50' }}">Accueil</a>
            <a href="{{ route('boutique.catalogue') }}" class="px-3 py-1.5 rounded-xl whitespace-nowrap shrink-0 {{ request()->routeIs('boutique.catalogue') && !request('categorie') ? 'text-orange-600 bg-orange-50' : 'text-gray-600 hover:bg-gray-50' }}">Boutique</a>
            <a href="{{ route('boutique.catalogue', ['categorie' => 'femmes']) }}" class="px-3 py-1.5 rounded-xl whitespace-nowrap shrink-0 {{ request('categorie') === 'femmes' ? 'text-orange-600 bg-orange-50' : 'text-gray-600 hover:bg-gray-50' }}">Femmes</a>
            <a href="{{ route('boutique.catalogue', ['categorie' => 'hommes']) }}" class="px-3 py-1.5 rounded-xl whitespace-nowrap shrink-0 {{ request('categorie') === 'hommes' ? 'text-orange-600 bg-orange-50' : 'text-gray-600 hover:bg-gray-50' }}">Hommes</a>
            <a href="{{ route('boutique.catalogue', ['categorie' => 'enfants']) }}" class="px-3 py-1.5 rounded-xl whitespace-nowrap shrink-0 {{ request('categorie') === 'enfants' ? 'text-orange-600 bg-orange-50' : 'text-gray-600 hover:bg-gray-50' }}">Enfants</a>
        </div>
    </header>

    <!-- CONTENU PRINCIPAL -->
    @yield('content')

    <!-- FOOTER ÉLARGI & AÉRÉ -->
    
    <footer class="bg-[#111827] mt-16 text-white">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 pt-10 pb-6">

            <!-- Partie principale -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-14 pb-12">

                <!-- Logo et présentation -->
                <div class="space-y-5">
                    <a href="{{ route('boutique.index') }}"
                    class="inline-flex items-center bg-white rounded-xl px-3 py-1">
                        <img src="{{ asset('images/dshop-logo.jpg') }}"
                            alt="D-shop"
                            class="h-12 w-auto object-contain">
                    </a>

                    <p class="text-base text-gray-400 leading-7 max-w-xs">
                        Votre boutique de mode en ligne de référence à Abidjan.
                        Découvrez les dernières tendances pour toute la famille.
                    </p>
                </div>

                <!-- Navigation -->
                <div>
                    <h3 class="text-lg font-semibold uppercase tracking-wider mb-6">
                        Explorer
                    </h3>

                    <ul class="space-y-4 text-base text-gray-400">
                        <li>
                            <a href="{{ route('boutique.index') }}"
                            class="hover:text-orange-400 transition-colors">
                                Accueil
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('boutique.catalogue') }}"
                            class="hover:text-orange-400 transition-colors">
                                Boutique
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('boutique.catalogue', ['categorie' => 'femmes']) }}"
                            class="hover:text-orange-400 transition-colors">
                                Collection Femmes
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('boutique.catalogue', ['categorie' => 'hommes']) }}"
                            class="hover:text-orange-400 transition-colors">
                                Collection Hommes
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Services -->
                <div>
                    <h3 class="text-lg font-semibold uppercase tracking-wider mb-6">
                        Nos services
                    </h3>

                    <ul class="space-y-5 text-lg text-gray-400">
                        <li class="flex items-start gap-3">
                            <span class="text-orange-400">✓</span>
                            <span>
                                <strong class="block text-gray-200 font-medium">
                                    Livraison express
                                </strong>
                                <span class="text-sm">À domicile ou au bureau à Abidjan</span>
                            </span>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="text-orange-400">✓</span>
                            <span>
                                <strong class="block text-gray-200 font-medium">
                                    Paiement flexible
                                </strong>
                                <span class="text-sm">Wave ou espèces à la livraison</span>
                            </span>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="text-orange-400">✓</span>
                            <span>
                                <strong class="block text-gray-200 font-medium">
                                    Assistance client
                                </strong>
                                <span class="text-sm">Accompagnement et suivi de commande</span>
                            </span>
                        </li>
                    </ul>
                </div>

                <!-- Localisation -->
                <div>
                    <h3 class="text-lg font-semibold uppercase tracking-wider mb-6">
                        Notre boutique
                    </h3>

                    <div class="space-y-4 text-base text-gray-400">
                        <p class="leading-6">
                            D-shop vous accompagne pour trouver
                            les vêtements qui correspondent à votre style.
                        </p>

                        <span class="inline-flex items-center gap-2 text-orange-400 text-sm">
                            Mode & Élégance
                        </span>
                    </div>
                </div>

            </div>

            <!-- Séparateur -->
            <div class="border-t border-gray-700"></div>

            <!-- Bas du footer -->
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 pt-7">

                <p class="text-xs text-gray-500 text-center">
                    © {{ date('Y') }} D-shop Côte d'Ivoire.
                    Tous droits réservés.
                </p>

                <p class="text-xs text-gray-500">
                    Pensé pour votre style. Conçu pour vous.
                </p>

            </div>

        </div>
    </footer>

    <!-- TIROIR LATÉRAL PANIER (DRAWER PLUS GRAND & AÉRÉ) -->
    <div id="cart-drawer-backdrop" class="fixed inset-0 bg-black/50 backdrop-blur-xs z-50 hidden transition-opacity">
        <div class="absolute inset-y-0 right-0 max-w-lg w-full bg-white shadow-2xl flex flex-col slide-in-right">
            <!-- Header Tiroir -->
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-display font-extrabold text-xl text-gray-900">Mon Panier</h3>
                        <p class="text-xs text-gray-500" id="cart-count-txt">0 article(s)</p>
                    </div>
                </div>
                <button onclick="toggleCartDrawer(false)" class="p-2.5 rounded-full hover:bg-gray-100 text-gray-500 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Liste des articles dans le panier -->
            <div id="cart-items-container" class="flex-1 overflow-y-auto p-6 space-y-4">
                <!-- Rempli dynamiquement en JS -->
            </div>

            <!-- Footer Tiroir avec Total & Bouton Commander -->
            <div class="p-6 border-t border-gray-100 bg-gray-50/70 space-y-4">
                <div class="flex justify-between items-center text-base">
                    <span class="text-gray-500 font-normal">Sous-total</span>
                    <span class="font-price font-extrabold text-2xl text-gray-900" id="cart-total-txt">0 FCFA</span>
                </div>
                <button onclick="openCheckoutModal()" class="w-full py-3 rounded-full bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md shadow-orange-500/25 flex items-center justify-center gap-2 transition-all">
                    <span>Commander maintenant</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL DE COMMANDE EXPRESS COMPACTE & ADAPTÉE -->
    <div id="checkout-modal" class="fixed inset-0 bg-black/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-3 sm:p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full max-h-[90vh] flex flex-col shadow-2xl overflow-hidden fade-in">
            <!-- Header Modal -->
            <div class="p-4 sm:p-5 border-b border-gray-100 flex items-center justify-between bg-orange-50/50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-500 text-white flex items-center justify-center shadow-md shadow-orange-500/25 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h2 class="font-display font-bold text-lg sm:text-xl text-gray-900">Commander en 1 Clic</h2>
                        <p class="text-xs text-gray-500">Vos articles et tailles sont déjà mémorisés</p>
                    </div>
                </div>
                <button onclick="toggleCheckoutModal(false)" class="p-2 rounded-full bg-white hover:bg-gray-100 text-gray-600 shadow-xs border border-gray-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Formulaire vers le backend Laravel -->
            <form action="{{ route('boutique.commander') }}" method="POST" class="p-4 sm:p-5 overflow-y-auto space-y-4">
                @csrf
                <input type="hidden" name="panier" id="checkout-panier-input">

                <!-- 1. BLOC ARTICLES SELECTIONNES -->
                <div class="bg-orange-50/70 border border-orange-200/80 rounded-xl p-3 sm:p-3.5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-orange-800 uppercase tracking-wider flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Articles sélectionnés
                        </span>
                        <span class="text-[11px] font-medium text-gray-500">Taille & Quantité</span>
                    </div>
                    <div class="space-y-2 max-h-36 overflow-y-auto pr-1" id="checkout-items-list">
                        <!-- Rempli en JS depuis le panier -->
                    </div>
                    <div class="mt-3 pt-2.5 border-t border-orange-200/60 flex justify-between items-center">
                        <span class="text-xs sm:text-sm font-bold text-gray-700">Total à payer :</span>
                        <span class="font-price font-extrabold text-xl text-orange-600" id="checkout-total-txt">0 FCFA</span>
                    </div>
                </div>

                <!-- 2. COORDONNEES CLIENT -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Nom complet *</label>
                        <input type="text" name="nom_complet" required value="{{ old('nom_complet')}}" placeholder="Ex: Dagrou ilane" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Numéro WhatsApp *</label>
                        <input type="tel" name="whatsapp" required value=" {{old('whatsapp')}}" placeholder="Ex: 07 48 92 10 34" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Commune / Quartier de livraison *</label>
                    @php
                        $communes = [
                            'Cocody (Angré, Riviera, II Plateaux...)',
                            'Yopougon (Maroc, Niangon, Sideci...)',
                            'Marcory (Zone 4, Biétry, Résidentiel...)',
                            'Plateau', 'Koumassi', 'Treichville', 'Abobo',
                            'Adjamé', 'Port-Bouët', 'Bingerville', 'Songon / Anyama',
                        ];
                    @endphp
                    <select name="commune_quartier" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm bg-white focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                        @foreach($communes as $c)
                            <option value="{{ $c }}" {{ old('commune_quartier') === $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- 3. MODE DE PAIEMENT -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Mode de paiement *</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="relative flex items-center gap-3 p-3 rounded-xl border-2 border-gray-200 cursor-pointer has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50/50 transition-all">
                            <input type="radio" name="mode_paiement" value="livraison" {{ old('mode_paiement', 'livraison') === 'livraison' ? 'checked' : '' }} class="w-4 h-4 accent-orange-500">
                            <div>
                                <p class="font-bold text-xs sm:text-sm text-gray-900">Paiement à la livraison</p>
                                <p class="text-[11px] text-gray-500">En espèces à la réception</p>
                            </div>
                        </label>
                        <label class="relative flex items-center gap-3 p-3 rounded-xl border-2 border-gray-200 cursor-pointer has-[:checked]:border-[#1DC4FF] has-[:checked]:bg-sky-50/50 transition-all">
                            <input type="radio" name="mode_paiement" value="wave" class="w-4 h-4 accent-[#1DC4FF]">
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-full bg-[#1DC4FF] text-white font-black text-xs flex items-center justify-center shrink-0">W</span>
                                <div>
                                    <p class="font-bold text-xs sm:text-sm text-gray-900">Paiement par Wave</p>
                                    <p class="text-[11px] text-gray-500">Transfert direct sécurisé</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- BOUTON DE VALIDATION DE COMMANDE -->
                <button type="submit" class="w-full py-3 rounded-full bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm sm:text-base shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2.5 transition-all hover:-translate-y-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Valider ma commande</span>
                </button>
            </form>
        </div>
    </div>

    @php $waShop = preg_replace('/\D+/', '', (string) config('app.shop_whatsapp')); @endphp
    @if($waShop !== '')
        <a href="https://wa.me/{{ $waShop }}?text={{ rawurlencode('Bonjour D-shop, j\'ai une question.') }}"
        target="_blank" rel="noopener" aria-label="Nous écrire sur WhatsApp"
        class="fixed bottom-6 left-6 z-40 inline-flex items-center gap-2 bg-green-700 hover:bg-green-800 text-white font-bold text-sm px-5 py-3 rounded-full shadow-xl transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            <span class="hidden sm:inline">Nous écrire</span>
        </a>
    @endif

    <!-- NOTIFICATION FLOTTANTE TOAST -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-50 flex flex-col gap-3 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

    <!-- SCRIPT GESTION DU PANIER SYNCHRONISÉ -->
    <script>
        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }
        function safeImageUrl(url) {
            const val = String(url ?? '').trim();
            if (val.startsWith('/uploads/') || val.startsWith('https://') || val.startsWith('http://')) {
                return escapeHtml(val);
            }
            return '';
        }
        function getCart() {
            try {
                const parsed = JSON.parse(localStorage.getItem('dshop_cart') || '[]');
                return Array.isArray(parsed) ? parsed : [];
            } catch (e) {
                return [];
            }
        }
        function saveCart(cart) {
            localStorage.setItem('dshop_cart', JSON.stringify(cart));
            updateCartUI();
        }
        function quickAddToCart(articleId, name, price, photo, size, qty = 1, openDrawer = true) {
            const cart = getCart();
            const existing = cart.find(i => i.article_id == articleId && i.taille == size);
            if (existing) {
                existing.quantite += qty;
            } else {
                cart.push({ article_id: articleId, nom: name, prix: price, photo: photo, taille: size, quantite: qty });
            }
            saveCart(cart);
            showToast(`"${name}" (Taille ${size}) ajouté au panier !`);
            if (openDrawer) {
                toggleCartDrawer(true);
            }
        }
        function updateQty(idx, delta) {
            const cart = getCart();
            if (!cart[idx]) return;
            cart[idx].quantite += delta;
            if (cart[idx].quantite <= 0) cart.splice(idx, 1);
            saveCart(cart);
        }
        function removeFromCart(idx) {
            const cart = getCart();
            cart.splice(idx, 1);
            saveCart(cart);
        }
        function formatFCFA(val) {
            return Number(val).toLocaleString('fr-FR') + ' FCFA';
        }
        function updateCartUI() {
            const cart = getCart();
            const badge = document.getElementById('cart-badge');
            const totalCount = cart.reduce((s, i) => s + i.quantite, 0);
            const totalPrice = cart.reduce((s, i) => s + (i.prix * i.quantite), 0);

            if (badge) {
                if (totalCount > 0) {
                    badge.innerText = totalCount;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            }

            const countTxt = document.getElementById('cart-count-txt');
            if (countTxt) countTxt.innerText = totalCount + ' article(s)';
            
            const totalTxt = document.getElementById('cart-total-txt');
            if (totalTxt) totalTxt.innerText = formatFCFA(totalPrice);

            const container = document.getElementById('cart-items-container');
            if (container) {
                if (cart.length === 0) {
                    container.innerHTML = `<div class="text-center py-16 text-gray-400"><p class="text-base font-semibold">Votre panier est vide</p></div>`;
                } else {
                    container.innerHTML = cart.map((item, idx) => `
                        <div class="flex gap-4 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <img src="${safeImageUrl(item.photo)}" alt="${escapeHtml(item.nom)}" class="w-20 h-24 rounded-xl object-cover">
                            <div class="flex-1 flex flex-col justify-between">
                                <div class="flex justify-between items-start">
                                    <h4 class="font-bold text-sm text-gray-900 leading-tight">${escapeHtml(item.nom)}</h4>
                                    <button onclick="removeFromCart(${Number(idx)})" class="text-gray-400 hover:text-red-500 text-xs font-semibold">Supprimer</button>
                                </div>
                                <span class="text-xs text-gray-500">Taille : <strong>${escapeHtml(item.taille)}</strong></span>
                                <div class="flex justify-between items-center mt-2">
                                    <div class="inline-flex items-center bg-white border border-gray-200 rounded-lg">
                                        <button onclick="updateQty(${Number(idx)}, -1)" class="px-2.5 py-1 text-xs font-bold">-</button>
                                        <span class="px-2 text-xs font-bold">${Number(item.quantite) || 1}</span>
                                        <button onclick="updateQty(${Number(idx)}, 1)" class="px-2.5 py-1 text-xs font-bold">+</button>
                                    </div>
                                    <span class="font-black text-sm text-gray-900">${formatFCFA((Number(item.prix) || 0) * (Number(item.quantite) || 1))}</span>
                                </div>
                            </div>
                        </div>
                    `).join('');
                }
            }
        }
        function toggleCartDrawer(open) {
            const drawer = document.getElementById('cart-drawer-backdrop');
            if (drawer) drawer.classList.toggle('hidden', !open);
        }
        function toggleCheckoutModal(open) {
            const modal = document.getElementById('checkout-modal');
            if (modal) modal.classList.toggle('hidden', !open);
        }
        function openCheckoutModal() {
            const cart = getCart();
            if (cart.length === 0) {
                alert("Votre panier est vide. Veuillez ajouter un habit.");
                return;
            }
            toggleCartDrawer(false);
            
            document.getElementById('checkout-panier-input').value = JSON.stringify(cart);
            const totalPrice = cart.reduce((s, i) => s + (i.prix * i.quantite), 0);
            document.getElementById('checkout-total-txt').innerText = formatFCFA(totalPrice);

            document.getElementById('checkout-items-list').innerHTML = cart.map(item => `
                <div class="flex justify-between items-center bg-white px-4 py-3 rounded-2xl text-xs sm:text-sm border border-orange-100">
                    <div class="flex items-center gap-3">
                        <img src="${safeImageUrl(item.photo)}" alt="${escapeHtml(item.nom)}" class="w-10 h-10 rounded-xl object-cover">
                        <div>
                            <p class="font-extrabold text-gray-900">${escapeHtml(item.nom)}</p>
                            <p class="text-gray-500">Taille : <strong>${escapeHtml(item.taille)}</strong> • Qté : <strong>${Number(item.quantite) || 1}</strong></p>
                        </div>
                    </div>
                    <span class="font-black text-gray-900">${formatFCFA((Number(item.prix) || 0) * (Number(item.quantite) || 1))}</span>
                </div>
            `).join('');

            toggleCheckoutModal(true);
        }
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const isError = type === 'error';
            toast.className = 'pointer-events-auto flex items-center gap-3.5 px-5 py-4 rounded-2xl shadow-2xl text-white fade-in '
                + (isError ? 'bg-red-700 border border-red-800' : 'bg-gray-900 border border-gray-800');
            toast.setAttribute('role', isError ? 'alert' : 'status');

            toast.innerHTML = isError
                ? '<svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>'
                : '<svg class="w-5 h-5 text-orange-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';

            const p = document.createElement('p');
            p.className = 'text-sm font-bold leading-snug';
            p.textContent = message;   // textContent : le nom d'un article ne peut pas injecter du HTML
            toast.appendChild(p);

            container.appendChild(toast);
            setTimeout(() => toast.remove(), isError ? 7000 : 3200);
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateCartUI();

            // Découpe les titres marqués [data-split] pour une animation mot par mot
            document.querySelectorAll('[data-split]').forEach(el => {
                if (el.dataset.splitDone) return;
                el.dataset.splitDone = '1';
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

            // Animation d'apparition au défilement (IntersectionObserver)
            const animatedEls = document.querySelectorAll('[data-animate]');
            if ('IntersectionObserver' in window && animatedEls.length > 0) {
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        const delay = parseInt(el.dataset.delay || '0', 10);
                        if (delay > 0) {
                            el.style.transitionDelay = delay + 'ms';
                        }
                        el.classList.add('is-visible');
                        obs.unobserve(el);
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

                animatedEls.forEach(el => observer.observe(el));
            } else {
                animatedEls.forEach(el => el.classList.add('is-visible'));
            }

            @if(session('error'))
                showToast(@json(session('error')), 'error');
                toggleCartDrawer(true);
            @endif
            @if($errors->any())
                showToast(@json($errors->first()), 'error');
                openCheckoutModal();
            @endif
        });
    </script>
</body>
</html>