<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administration D-shop</title>

    <!-- Google Fonts: Inter (textes) & Poppins (titres, prix, boutons) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800;900&display=swap" rel="stylesheet">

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
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; font-weight: 400; }
        h1, h2, h3, h4, h5, h6, .font-heading, .font-display { font-family: 'Poppins', sans-serif; font-weight: 800; }
        button, .font-button { font-family: 'Poppins', sans-serif; }

        /* Piste coulissante */
        #auth-viewport { transition: height .45s cubic-bezier(.4, 0, .2, 1); }
        #auth-track { transition: transform .5s cubic-bezier(.65, 0, .35, 1); }
        .auth-panel { transition: opacity .35s ease; }
        .auth-panel[aria-hidden="true"] { opacity: 0; pointer-events: none; }

        @media (prefers-reduced-motion: reduce) {
            #auth-viewport, #auth-track, .auth-panel, #tab-pill { transition: none !important; }
        }
    </style>
</head>

@php
    // Onglet affiché au chargement : Inscription si on arrive de /register ou après une erreur d'inscription
    $firstAdmin = $firstAdmin ?? false;
    $initial = (old('form_type') === 'register' || request()->routeIs('admin.register')) ? 'register' : 'login';
@endphp

<body class="h-full antialiased text-gray-800 flex flex-col justify-center items-center p-4 sm:p-6">

    <div class="max-w-md w-full bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-xl">

        <!-- Logo + titre (change selon l'onglet) -->
        <div class="text-center mb-6">
            <a href="{{ route('boutique.index') }}" class="inline-flex items-center gap-2 mb-3">
                <img src="{{ asset('images/dshop-logo.jpg') }}" alt="D-shop" class="h-10 w-auto object-contain mx-auto mix-blend-multiply">
            </a>
            <h1 id="auth-title" class="font-display font-bold text-xl sm:text-2xl text-gray-900 tracking-tight">Espace Administrateur</h1>
            <p id="auth-subtitle" class="text-xs sm:text-sm text-gray-600 mt-1">Connectez-vous pour gérer les commandes et le stock</p>
        </div>

        <!-- Bascule Connexion / Inscription -->
        <div class="relative grid grid-cols-2 p-1 mb-6 rounded-full bg-slate-100" role="tablist" aria-label="Connexion ou inscription">
            <span id="tab-pill" aria-hidden="true"
                  class="absolute top-1 bottom-1 left-1 w-[calc(50%-0.25rem)] rounded-full bg-white shadow-xs transition-transform duration-500 ease-[cubic-bezier(.65,0,.35,1)]"></span>

            <button type="button" id="tab-login" role="tab" aria-controls="panel-login" data-target="login"
                    class="relative z-10 py-2.5 rounded-full text-xs sm:text-sm font-bold text-gray-900 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500">
                Connexion
            </button>
            <button type="button" id="tab-register" role="tab" aria-controls="panel-register" data-target="register"
                    class="relative z-10 py-2.5 rounded-full text-xs sm:text-sm font-bold text-gray-500 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500">
                Inscription
            </button>
        </div>

        <!-- Fenêtre coulissante -->
        <div id="auth-viewport" class="overflow-hidden -mx-1.5">
            <div id="auth-track" class="flex items-start w-[200%]">

                <!-- ============ PANNEAU CONNEXION ============ -->
                <section id="panel-login" class="auth-panel w-1/2 shrink-0 px-1.5 py-1" role="tabpanel" aria-labelledby="tab-login" aria-hidden="{{ $initial === 'login' ? 'false' : 'true' }}">

                    @if(session('success'))
                        <div class="mb-4 p-3 rounded-xl bg-green-50 border border-green-200 text-green-800 text-xs font-bold flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if($errors->any() && $initial === 'login')
                        <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-bold" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="login" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">Nom ou identifiant *</label>
                            <input type="text" id="login" name="login" value="{{ $initial === 'login' ? old('login') : '' }}" required
                                   autocomplete="username" placeholder="Votre nom d'administrateur"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">Mot de passe *</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" required
                                       autocomplete="current-password" placeholder="••••••••"
                                       class="w-full px-3.5 py-2.5 pr-11 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                                <button type="button" data-toggle-password="password"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-orange-600 focus:outline-none focus-visible:text-orange-600"
                                        aria-label="Afficher ou masquer le mot de passe" title="Afficher / Masquer le mot de passe">
                                    <svg class="eye w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"></svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-0.5">
                            <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-gray-700">
                                <input type="checkbox" name="remember" class="w-3.5 h-3.5 rounded accent-orange-600">
                                <span>Se souvenir de moi</span>
                            </label>
                        </div>

                        <button type="submit"
                                class="w-full py-2.5 sm:py-3 rounded-full bg-orange-600 hover:bg-orange-700 text-white font-bold text-sm shadow-md shadow-orange-600/20 flex items-center justify-center gap-2 transition-all hover:-translate-y-0.5 focus:outline-none focus-visible:ring-4 focus-visible:ring-orange-500/40">
                            <span>Se connecter</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </form>

                    <p class="mt-6 pt-4 border-t border-gray-100 text-center text-xs text-gray-600">
                        Pas encore de compte administrateur ?
                        <button type="button" data-target="register" class="font-display font-bold text-orange-600 hover:underline focus:outline-none focus-visible:underline">Créer un compte</button>
                    </p>
                </section>

                <!-- ============ PANNEAU INSCRIPTION ============ -->
                <section id="panel-register" class="auth-panel w-1/2 shrink-0 px-1.5 py-1" role="tabpanel" aria-labelledby="tab-register" aria-hidden="{{ $initial === 'register' ? 'false' : 'true' }}">

                    @if(session('info'))
                        <div class="mb-4 p-3 rounded-xl bg-orange-50 border border-orange-200 text-orange-900 text-xs font-bold flex items-center gap-2">
                            <svg class="w-4 h-4 text-orange-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('info') }}</span>
                        </div>
                    @endif

                    @if($errors->any() && $initial === 'register')
                        <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-bold" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form id="register-form" action="{{ route('admin.register.submit') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="form_type" value="register">
                        <div>
                            <label for="reg-name" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">Nom de l'administrateur *</label>
                            <input type="text" id="reg-name" name="name" value="{{ $initial === 'register' ? old('name') : '' }}" required
                                   autocomplete="username" placeholder="Ex : Cyril ou Admin D-shop"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                        </div>

                        <div>
                            <label for="reg-password" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">Mot de passe *</label>
                            <div class="relative">
                                <input type="password" id="reg-password" name="password" required minlength="8"
                                       autocomplete="new-password" placeholder="Minimum 8 caractères"
                                       class="w-full px-3.5 py-2.5 pr-11 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                                <button type="button" data-toggle-password="reg-password"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-orange-600 focus:outline-none focus-visible:text-orange-600"
                                        aria-label="Afficher ou masquer le mot de passe" title="Afficher / Masquer le mot de passe">
                                    <svg class="eye w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"></svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="reg-password-confirm" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">Confirmer le mot de passe *</label>
                            <div class="relative">
                                <input type="password" id="reg-password-confirm" name="password_confirmation" required
                                       autocomplete="new-password" placeholder="Répétez votre mot de passe"
                                       class="w-full px-3.5 py-2.5 pr-11 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                                <button type="button" data-toggle-password="reg-password-confirm"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-orange-600 focus:outline-none focus-visible:text-orange-600"
                                        aria-label="Afficher ou masquer le mot de passe" title="Afficher / Masquer le mot de passe">
                                    <svg class="eye w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"></svg>
                                </button>
                            </div>
                            <p id="match-hint" class="hidden mt-1 text-xs font-semibold text-red-600">Les deux mots de passe ne correspondent pas.</p>
                        </div>

                        <!-- Code d'invitation : vérifié côté serveur, non demandé pour le tout premier admin -->
                        @unless($firstAdmin)
                        <div>
                            <label for="reg-code" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">Code d'invitation *</label>
                            <input type="password" id="reg-code" name="invitation_code" required
                                   autocomplete="off" placeholder="Fourni par l'administrateur principal"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                        </div>
                        @endunless

                        <button type="submit"
                                class="w-full py-2.5 sm:py-3 rounded-full bg-orange-600 hover:bg-orange-700 text-white font-bold text-sm shadow-md shadow-orange-600/20 flex items-center justify-center gap-2 transition-all mt-2 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-4 focus-visible:ring-orange-500/40">
                            <span>Créer mon compte et me connecter</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </button>
                    </form>

                    <p class="mt-6 pt-4 border-t border-gray-100 text-center text-xs text-gray-600">
                        Vous avez déjà un compte ?
                        <button type="button" data-target="login" class="font-display font-bold text-orange-600 hover:underline focus:outline-none focus-visible:underline">Se connecter</button>
                    </p>
                </section>

            </div>
        </div>
    </div>

    <!-- Retour Boutique -->
    <a href="{{ route('boutique.index') }}" class="mt-8 text-sm font-bold text-gray-600 hover:text-gray-900 inline-flex items-center gap-2 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span>Retourner sur la Boutique</span>
    </a>

    <script>
        (function () {
            const COPY = {
                login:    { title: 'Espace Administrateur', sub: 'Connectez-vous pour gérer les commandes et le stock', hash: '#connexion' },
                register: { title: 'Créer un compte Admin',  sub: 'Renseignez vos informations et votre code d\'invitation', hash: '#inscription' }
            };
            const ICON_SHOW = '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            const ICON_HIDE = '<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>';

            const viewport = document.getElementById('auth-viewport');
            const track    = document.getElementById('auth-track');
            const pill     = document.getElementById('tab-pill');
            const title    = document.getElementById('auth-title');
            const subtitle = document.getElementById('auth-subtitle');
            const panels   = { login: document.getElementById('panel-login'), register: document.getElementById('panel-register') };
            const tabs     = { login: document.getElementById('tab-login'),   register: document.getElementById('tab-register') };
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            let current = '{{ $initial }}';

            function fitHeight() {
                viewport.style.height = panels[current].offsetHeight + 'px';
            }

            function show(mode, opts) {
                opts = opts || {};
                current = mode;
                const isRegister = mode === 'register';

                track.style.transform = 'translateX(' + (isRegister ? '-50%' : '0') + ')';
                pill.style.transform  = 'translateX(' + (isRegister ? '100%' : '0') + ')';

                Object.keys(panels).forEach(function (key) {
                    const active = key === mode;
                    panels[key].setAttribute('aria-hidden', active ? 'false' : 'true');
                    panels[key].toggleAttribute('inert', !active);
                    tabs[key].setAttribute('aria-selected', active ? 'true' : 'false');
                    tabs[key].classList.toggle('text-gray-900', active);
                    tabs[key].classList.toggle('text-gray-500', !active);
                });

                title.textContent    = COPY[mode].title;
                subtitle.textContent = COPY[mode].sub;
                fitHeight();

                if (opts.updateHash !== false) history.replaceState(null, '', COPY[mode].hash);

                if (opts.focus) {
                    const field = panels[mode].querySelector('input');
                    setTimeout(function () { field && field.focus({ preventScroll: true }); }, reduceMotion ? 0 : 450);
                }
            }

            // Boutons de bascule (onglets + liens du bas)
            document.querySelectorAll('[data-target]').forEach(function (el) {
                el.addEventListener('click', function () { show(el.dataset.target, { focus: true }); });
            });

            // Flèches gauche/droite sur les onglets
            Object.keys(tabs).forEach(function (key) {
                tabs[key].addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                        const next = key === 'login' ? 'register' : 'login';
                        show(next); tabs[next].focus();
                    }
                });
            });

            // Afficher / masquer les mots de passe
            document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
                const input = document.getElementById(btn.dataset.togglePassword);
                const icon  = btn.querySelector('.eye');
                icon.innerHTML = ICON_SHOW;
                btn.addEventListener('click', function () {
                    const hidden = input.type === 'password';
                    input.type = hidden ? 'text' : 'password';
                    icon.innerHTML = hidden ? ICON_HIDE : ICON_SHOW;
                    btn.classList.toggle('text-orange-700', hidden);
                });
            });

            // Vérification de la confirmation du mot de passe
            const pwd  = document.getElementById('reg-password');
            const conf = document.getElementById('reg-password-confirm');
            const hint = document.getElementById('match-hint');
            function checkMatch() {
                const mismatch = conf.value.length > 0 && pwd.value !== conf.value;
                hint.classList.toggle('hidden', !mismatch);
                conf.setCustomValidity(mismatch ? 'Les mots de passe ne correspondent pas.' : '');
                fitHeight();
            }
            pwd.addEventListener('input', checkMatch);
            conf.addEventListener('input', checkMatch);

            // État initial : le hash de l'URL est prioritaire sur le PHP
            if (location.hash === '#inscription') current = 'register';
            else if (location.hash === '#connexion') current = 'login';

            // Placer sans animation au chargement
            track.style.transition = 'none'; pill.style.transition = 'none'; viewport.style.transition = 'none';
            show(current, { updateHash: false });
            requestAnimationFrame(function () {
                track.style.transition = ''; pill.style.transition = ''; viewport.style.transition = '';
                const field = panels[current].querySelector('input');
                field && field.focus({ preventScroll: true });
            });

            window.addEventListener('resize', fitHeight);
            window.addEventListener('load', fitHeight);
            if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitHeight);
        })();
    </script>
</body>
</html>