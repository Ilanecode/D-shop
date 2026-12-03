<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Administration D-shop')</title>

    <!-- Google Fonts: Inter (textes) & Poppins (titres, prix, boutons) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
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
                    }
                }
            }
        }
    </script>
    <style>
        /* Échelle globale : 15px, et 16px sur grands écrans */
        html { font-size: 15px; }
        @media (min-width: 1536px) {
            html { font-size: 16px; }
        }
        body { font-family: 'Inter', sans-serif; font-weight: 400; }
        p, label, input, textarea, select { font-family: 'Inter', sans-serif; font-weight: 400; }
        h1, h2, h3, h4, h5, h6, .font-heading, .font-display { font-family: 'Poppins', sans-serif; letter-spacing: -0.01em; }
        button, a.btn, .btn, .font-button, [type="submit"], [type="button"] { font-family: 'Poppins', sans-serif; font-weight: 500; }
        .font-price, .price { font-family: 'Poppins', sans-serif; font-weight: 700; }
    </style>
</head>
<body class="h-full antialiased text-gray-800 flex flex-col text-base">

    @php
        // Menu de navigation : icône, route, motif de la route active
        $menu = [
            [
                'label' => 'Tableau de bord',
                'url'   => route('admin.dashboard'),
                'match' => 'admin.dashboard',
                'icon'  => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z',
            ],
            [
                'label' => 'Commandes',
                'url'   => route('admin.commandes.index'),
                'match' => 'admin.commandes*',
                // liste de suivi (clipboard)
                'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
            ],
            [
                'label' => 'Gestion des habits',
                'url'   => route('admin.articles.index'),
                'match' => 'admin.articles*',
                // étiquette de vêtement (tag)
                'icon'  => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
            ],
            [
                'label' => 'Clients',
                'url'   => route('admin.clients.index'),
                'match' => 'admin.clients*',
                'icon'  => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
            ],
        ];
    @endphp

    <!-- Barre du haut : un seul lien boutique, un seul bouton de déconnexion -->
    <div class="bg-gray-900 text-white text-sm py-2.5 border-b border-gray-800 sticky top-0 z-50">
        <div class="w-full max-w-[1200px] mx-auto px-4 sm:px-6 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 text-gray-300 min-w-0">
                <span class="inline-flex h-2.5 w-2.5 rounded-full bg-orange-500 shrink-0" aria-hidden="true"></span>
                <span class="truncate">Panneau de gestion <strong class="text-white">D-shop Abidjan</strong></span>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @auth
                    <span class="hidden md:inline text-gray-300">Connecté : <strong class="text-white">{{ auth()->user()->name }}</strong></span>
                @endauth

                <a href="{{ route('boutique.index') }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full font-medium text-gray-100 bg-gray-800 hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>Voir la boutique</span>
                </a>

                @auth
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-1.5 rounded-full text-sm font-medium bg-red-700 hover:bg-red-600 text-white transition-colors">
                            Déconnexion
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>

    <div class="flex-1 flex flex-col lg:flex-row w-full max-w-[1200px] mx-auto px-3 sm:px-6 py-4 sm:py-6 gap-4 sm:gap-6">
        <!-- Menu latéral -->
        <aside class="lg:w-72 shrink-0">
            <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-gray-100 shadow-soft lg:sticky lg:top-16 space-y-4 sm:space-y-6">
                <div class="pb-5 border-b border-gray-100 flex items-center justify-between">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center" aria-label="D-shop, tableau de bord">
                        <!-- Logo en texte : net sur tous les écrans. Pour remettre l'image :
                             <img src="{{ asset('images/dshop-logo.jpg') }}" alt="D-shop" class="h-10 w-auto object-contain"> -->
                        <span class="font-display font-black text-2xl tracking-tight text-gray-900">D<span class="text-orange-600">-</span>shop</span>
                    </a>
                    <span class="px-2.5 py-1 rounded-md bg-orange-100 text-orange-800 text-xs font-bold uppercase tracking-wider">Admin</span>
                </div>

                <nav class="flex lg:flex-col gap-2 overflow-x-auto pb-1 lg:pb-0" aria-label="Menu administration">
                    @foreach($menu as $item)
                        @php $actif = request()->routeIs($item['match']); @endphp
                        <a href="{{ $item['url'] }}" @if($actif) aria-current="page" @endif
                           class="flex items-center gap-3.5 px-4 py-3 rounded-2xl text-sm font-bold transition-all whitespace-nowrap {{ $actif ? 'bg-gray-900 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5 shrink-0 {{ $actif ? 'text-orange-400' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </aside>

        <!-- Contenu -->
        <main class="flex-1 min-w-0 space-y-8">
            @if(session('success'))
                <div data-flash="success" role="status" class="p-4 sm:p-5 rounded-2xl bg-green-50 border border-green-200 text-green-900 text-sm font-semibold flex items-center gap-3.5 shadow-xs">
                    <svg class="w-5 h-5 text-green-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span class="flex-1">{{ session('success') }}</span>
                    <button type="button" onclick="this.closest('[data-flash]').remove()" aria-label="Fermer le message" class="p-1 rounded-full hover:bg-green-100 text-green-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div data-flash="error" role="alert" class="p-4 sm:p-5 rounded-2xl bg-red-50 border border-red-200 text-red-900 text-sm font-semibold flex items-center gap-3.5 shadow-xs">
                    <svg class="w-5 h-5 text-red-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    <span class="flex-1">{{ session('error') }}</span>
                    <button type="button" onclick="this.closest('[data-flash]').remove()" aria-label="Fermer le message" class="p-1 rounded-full hover:bg-red-100 text-red-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            {{-- Erreurs de validation (ex. photo trop lourde, champ manquant) --}}
            @if($errors->any())
                <div role="alert" class="p-4 sm:p-5 rounded-2xl bg-red-50 border border-red-200 text-red-900 text-sm font-semibold shadow-xs">
                    <p class="mb-1">Le formulaire contient des erreurs :</p>
                    <ul class="list-disc pl-5 space-y-0.5 font-medium">
                        @foreach($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Les messages disparaissent seuls : 6 s pour un succès, 10 s pour une erreur
        document.querySelectorAll('[data-flash]').forEach(function (el) {
            var delay = el.dataset.flash === 'error' ? 10000 : 6000;
            setTimeout(function () {
                el.style.transition = 'opacity .4s';
                el.style.opacity = '0';
                setTimeout(function () { el.remove(); }, 400);
            }, delay);
        });
    </script>
</body>
</html>