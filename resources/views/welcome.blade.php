<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>D-shop Boutique de Mode en Ligne & Administration</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            display: ['Plus Jakarta Sans', 'sans-serif'],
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
            'soft': '0 4px 20px -2px rgba(17, 24, 39, 0.05)',
            'card': '0 10px 30px -5px rgba(17, 24, 39, 0.07)',
          }
        }
      }
    }
  </script>
  <style>
    body {
      background-color: #F8FAFC;
      color: #111827;
      overflow-x: hidden;
    }
    .fade-in {
      animation: fadeIn 0.28s ease-out forwards;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(8px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .slide-in-right {
      animation: slideRight 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    @keyframes slideRight {
      from { transform: translateX(100%); }
      to { transform: translateX(0); }
    }
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #F1F5F9;
    }
    ::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>
</head>
<body class="antialiased selection:bg-orange-100 selection:text-orange-700">

  <div id="app" class="min-h-screen flex flex-col"></div>
  <div id="modal-container"></div>
  <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-3 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    // =========================================================================
    // VRAIES ICÔNES SVG INLINE (PAS D'ÉMOJIS, AUCUNE DÉPENDANCE EXTERNE BLOQUÉE)
    // =========================================================================
    const ICONS = {
      bag: (cls = 'w-5 h-5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>`,
      cart: (cls = 'w-4 h-4') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>`,
      search: (cls = 'w-4 h-4') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>`,
      store: (cls = 'w-3.5 h-3.5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>`,
      dashboard: (cls = 'w-3.5 h-3.5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>`,
      admin: (cls = 'w-4 h-4') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>`,
      star: (cls = 'w-3.5 h-3.5') => `<svg class="${cls}" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>`,
      arrowRight: (cls = 'w-4 h-4') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>`,
      truck: (cls = 'w-4 h-4') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>`,
      phone: (cls = 'w-4 h-4') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>`,
      refresh: (cls = 'w-4 h-4') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>`,
      sparkles: (cls = 'w-5 h-5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>`,
      shirt: (cls = 'w-5 h-5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M4 7l3-3 5 3 5-3 3 3v12a2 2 0 01-2 2H6a2 2 0 01-2-2V7z"/></svg>`,
      smile: (cls = 'w-5 h-5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
      zap: (cls = 'w-8 h-8') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>`,
      chevronRight: (cls = 'w-4 h-4') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>`,
      checkCircle: (cls = 'w-5 h-5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
      trash: (cls = 'w-4 h-4') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>`,
      edit: (cls = 'w-3.5 h-3.5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>`,
      plus: (cls = 'w-4 h-4') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>`,
      users: (cls = 'w-4 h-4') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>`,
      wallet: (cls = 'w-5 h-5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>`,
      clock: (cls = 'w-5 h-5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
      package: (cls = 'w-5 h-5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>`,
      trendingUp: (cls = 'w-3.5 h-3.5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>`,
      close: (cls = 'w-5 h-5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>`,
      mapPin: (cls = 'w-3.5 h-3.5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>`,
      lock: (cls = 'w-3.5 h-3.5') => `<svg class="${cls}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>`,
      whatsapp: (cls = 'w-4 h-4') => `<svg class="${cls}" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2C6.5 2 2 6.5 2 12.03c0 1.97.57 3.81 1.56 5.37L2.1 22.06l4.82-1.42c1.49.88 3.23 1.39 5.11 1.39 5.53 0 10.03-4.5 10.03-10.03 0-5.53-4.5-10-10.03-10zm5.83 14.24c-.24.68-1.2 1.25-1.95 1.41-.51.11-1.18.2-3.43-.74-2.87-1.19-4.73-4.11-4.87-4.3-.14-.19-1.17-1.56-1.17-2.98 0-1.41.74-2.11 1-2.4.26-.3.58-.37.77-.37.19 0 .39 0 .56.01.18.01.42-.07.65.49.24.58.82 2 .89 2.15.07.15.12.33.02.53-.1.19-.15.31-.3.49-.15.17-.31.39-.44.52-.15.15-.31.31-.13.62.18.3.79 1.3 1.7 2.11 1.17 1.04 2.15 1.37 2.46 1.52.3.15.48.13.66-.08.18-.21.77-.9 1-.21.22-.31.45-.26.75-.15.3.11 1.91.9 2.24 1.06.33.17.55.25.63.39.08.13.08.77-.16 1.45z"/></svg>`
    };

    // =========================================================================
    // 1. DONNÉES INITIALES & ÉTAT GLOBAL DE L'APPLICATION D-SHOP
    // =========================================================================
    const PRESET_IMAGES = [
      { label: "Robe d'été élégante", url: "https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80" },
      { label: "Ensemble Urbain Homme", url: "https://images.unsplash.com/photo-1516826957135-700dedea698c?auto=format&fit=crop&w=800&q=80" },
      { label: "Veste Jean Oversize", url: "https://images.unsplash.com/photo-1551537482-f2075a1d41f2?auto=format&fit=crop&w=800&q=80" },
      { label: "T-shirt Coton Premium", url: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=80" },
      { label: "Tenue Enfant Colorée", url: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=800&q=80" },
      { label: "Chemise Lin Homme", url: "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=800&q=80" }
    ];

    const COMMUNES_ABIDJAN = [
      "Cocody (Angré, Riviera, II Plateaux...)",
      "Yopougon (Maroc, Niangon, Sideci...)",
      "Marcory (Zone 4, Biétry, Résidentiel...)",
      "Plateau",
      "Koumassi",
      "Treichville",
      "Abobo",
      "Adjamé",
      "Port-Bouët",
      "Bingerville",
      "Songon / Anyama"
    ];

    const state = {
      mode: 'client',
      clientPage: 'home',
      adminTab: 'dashboard',
      searchQuery: '',
      filterCategory: 'Tout',
      filterPrice: 'all',
      sortBy: 'featured',
      selectedProduct: null,
      selectedSize: '',
      selectedQty: 1,
      isCartOpen: false,
      isCheckoutOpen: false,
      editingProduct: null,
      whatsappPreviewOrder: null,
      lastSubmittedOrder: null,
      products: [
        {
          id: 'PRD-101',
          name: 'Robe Midi Satinée Éclat Corail',
          category: 'Femmes',
          price: 18500,
          sizes: ['S', 'M', 'L', 'XL'],
          stock: 14,
          badge: 'Nouveau',
          rating: 4.9,
          reviews: 42,
          image: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80',
          description: 'Une robe fluide et lumineuse taillée dans un tissu satiné respirant, idéale pour les sorties élégantes à Abidjan ou les cérémonies.'
        },
        {
          id: 'PRD-102',
          name: 'Ensemble Chemise & Pantalon Lin Urbain',
          category: 'Hommes',
          price: 25000,
          sizes: ['M', 'L', 'XL', 'XXL'],
          stock: 9,
          badge: 'Meilleure vente',
          rating: 4.8,
          reviews: 87,
          image: 'https://images.unsplash.com/photo-1516826957135-700dedea698c?auto=format&fit=crop&w=800&q=80',
          description: 'Ensemble deux pièces en coton et lin léger. Coupe moderne décontractée offrant un confort maximal toute la journée.'
        },
        {
          id: 'PRD-103',
          name: 'Veste Denim Streetwear D-Edition',
          category: 'Femmes',
          price: 22000,
          sizes: ['S', 'M', 'L'],
          stock: 7,
          badge: 'Meilleure vente',
          rating: 4.9,
          reviews: 64,
          image: 'https://images.unsplash.com/photo-1551537482-f2075a1d41f2?auto=format&fit=crop&w=800&q=80',
          description: 'Veste en jean coupe légèrement oversize avec finitions soignées et boutons métalliques robustes. S’accorde avec toutes vos tenues.'
        },
        {
          id: 'PRD-104',
          name: 'T-Shirt Essentiel Coton Bio 240g',
          category: 'Hommes',
          price: 9500,
          sizes: ['S', 'M', 'L', 'XL'],
          stock: 28,
          badge: 'Nouveau',
          rating: 4.7,
          reviews: 112,
          image: 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=80',
          description: 'T-shirt épais 100% coton peigné ultra-doux. Ne se déforme pas au lavage et garde son éclat au fil du temps.'
        },
        {
          id: 'PRD-105',
          name: 'Ensemble Salopette & T-Shirt Junior',
          category: 'Enfants',
          price: 13500,
          sizes: ['4 ans', '6 ans', '8 ans', '10 ans'],
          stock: 16,
          badge: 'Nouveau',
          rating: 5.0,
          reviews: 31,
          image: 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=800&q=80',
          description: 'Tenue complète résistante et ultra-confortable pour les enfants actifs. Matière douce respectueuse des peaux sensibles.'
        },
        {
          id: 'PRD-106',
          name: 'Chemise Manches Courtes Imprimé Tropical',
          category: 'Hommes',
          price: 14000,
          sizes: ['S', 'M', 'L', 'XL'],
          stock: 19,
          badge: 'Meilleure vente',
          rating: 4.8,
          reviews: 53,
          image: 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=800&q=80',
          description: 'Chemise casual chic à col cubain. Tissu léger anti-transpiration parfait pour le climat tropical.'
        },
        {
          id: 'PRD-107',
          name: 'Ensemble Tailleur Chic Blazer & Pantalon',
          category: 'Femmes',
          price: 34000,
          sizes: ['S', 'M', 'L', 'XL'],
          stock: 6,
          badge: 'Meilleure vente',
          rating: 4.9,
          reviews: 49,
          image: 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=800&q=80',
          description: 'Tailleur deux pièces coupe cintrée élégante pour le bureau, les rendez-vous d’affaires ou les événements spéciaux.'
        },
        {
          id: 'PRD-108',
          name: 'Robe Princesse Coton Brodé Enfant',
          category: 'Enfants',
          price: 12000,
          sizes: ['2 ans', '4 ans', '6 ans', '8 ans'],
          stock: 12,
          badge: 'Nouveau',
          rating: 4.8,
          reviews: 24,
          image: 'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?auto=format&fit=crop&w=800&q=80',
          description: 'Jolie robe légère avec broderies fines et doublure en coton doux pour un confort absolu.'
        }
      ],
      cart: [
        {
          productId: 'PRD-101',
          name: 'Robe Midi Satinée Éclat Corail',
          price: 18500,
          size: 'M',
          qty: 1,
          image: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80'
        }
      ],
      orders: [
        {
          id: 'CMD-8492',
          date: "Aujourd'hui, 14:20",
          isToday: true,
          customerName: 'Awa Koné',
          whatsapp: '+225 07 48 92 10 34',
          commune: 'Cocody (Angré 8ème Tranche)',
          paymentMethod: 'Wave',
          status: 'Confirmée',
          total: 37000,
          items: [
            { name: 'Robe Midi Satinée Éclat Corail', size: 'M', qty: 2, price: 18500 }
          ]
        },
        {
          id: 'CMD-8491',
          date: "Aujourd'hui, 11:05",
          isToday: true,
          customerName: 'Jean-Marc Kouassi',
          whatsapp: '+225 05 64 19 88 21',
          commune: 'Marcory (Zone 4)',
          paymentMethod: 'Paiement à la livraison',
          status: 'En attente',
          total: 34500,
          items: [
            { name: 'Ensemble Chemise & Pantalon Lin Urbain', size: 'L', qty: 1, price: 25000 },
            { name: 'T-Shirt Essentiel Coton Bio 240g', size: 'L', qty: 1, price: 9500 }
          ]
        },
        {
          id: 'CMD-8490',
          date: "Aujourd'hui, 09:42",
          isToday: true,
          customerName: 'Fatou Bamba',
          whatsapp: '+225 01 42 77 50 19',
          commune: 'Yopougon (Maroc)',
          paymentMethod: 'Wave',
          status: 'Livrée',
          total: 25500,
          items: [
            { name: 'Ensemble Salopette & T-Shirt Junior', size: '6 ans', qty: 1, price: 13500 },
            { name: 'Robe Princesse Coton Brodé Enfant', size: '4 ans', qty: 1, price: 12000 }
          ]
        }
      ]
    };

    // =========================================================================
    // 2. LOGO D-SHOP SVG EXACT DE L'IMAGE
    // =========================================================================
    function formatFCFA(amount) {
      return Number(amount).toLocaleString('fr-FR') + ' FCFA';
    }

    function getDshopLogoSVG(size = 'md') {
      const dims = size === 'sm' ? 'h-8' : size === 'lg' ? 'h-12' : 'h-10';
      return `
        <div class="inline-flex items-center gap-2 select-none group cursor-pointer" onclick="navigateClient('home')">
          <svg class="${dims} w-auto transition-transform duration-200 group-hover:scale-105" viewBox="0 0 185 68" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M22 20V15C22 8.92487 26.9249 4 33 4C39.0751 4 44 8.92487 44 15V20" stroke="#111827" stroke-width="4.5" stroke-linecap="round"/>
            <path d="M53 31L51.2 22.8C50.7 20.6 48.7 19 46.4 19H19.6C17.3 19 15.3 20.6 14.8 22.8L9.2 52.8C8.4 56.9 11.5 60.7 15.7 60.7H48.5C51.2 60.7 53.6 59.1 54.6 56.6" stroke="#111827" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M22 28.5H31.5C38.4036 28.5 43.5 33.4 43.5 40C43.5 46.6 38.4036 51.5 31.5 51.5H22V28.5Z" fill="#F96316"/>
            <path d="M27.5 33.8V46.2H31.2C35.2 46.2 37.8 43.7 37.8 40C37.8 36.3 35.2 33.8 31.2 33.8H27.5Z" fill="#FFFFFF"/>
            <text x="61" y="54" fill="#111827" font-family="'Plus Jakarta Sans', 'Inter', sans-serif" font-weight="800" font-size="37" letter-spacing="-1.2">Dshop</text>
          </svg>
        </div>
      `;
    }

    function showToast(message, type = 'success') {
      const container = document.getElementById('toast-container');
      const id = 'toast-' + Date.now();
      const bgClass = type === 'success' ? 'bg-gray-900 text-white border-gray-800' :
                      type === 'orange' ? 'bg-orange-600 text-white border-orange-500' :
                      'bg-red-600 text-white border-red-500';
      const icon = type === 'success' ? ICONS.checkCircle('w-5 h-5 text-orange-400 shrink-0') :
                   type === 'orange' ? ICONS.bag('w-5 h-5 text-white shrink-0') :
                   ICONS.close('w-5 h-5 text-white shrink-0');

      const toast = document.createElement('div');
      toast.id = id;
      toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3.5 rounded-2xl shadow-xl border ${bgClass} fade-in`;
      toast.innerHTML = `
        ${icon}
        <p class="text-sm font-medium leading-snug">${message}</p>
      `;
      container.appendChild(toast);

      setTimeout(() => {
        const el = document.getElementById(id);
        if (el) {
          el.style.opacity = '0';
          el.style.transform = 'translateY(10px)';
          el.style.transition = 'all 0.25s ease';
          setTimeout(() => el.remove(), 250);
        }
      }, 3400);
    }

    // =========================================================================
    // 3. LOGIQUE MÉTIER
    // =========================================================================
    function switchAppMode(newMode) {
      state.mode = newMode;
      state.isCartOpen = false;
      state.isCheckoutOpen = false;
      state.selectedProduct = null;
      window.scrollTo({ top: 0, behavior: 'smooth' });
      render();
    }

    function navigateClient(page, category = null) {
      state.mode = 'client';
      state.clientPage = page;
      if (category) {
        state.filterCategory = category;
      } else if (page === 'home') {
        state.filterCategory = 'Tout';
      }
      window.scrollTo({ top: 0, behavior: 'smooth' });
      render();
    }

    function openProductModal(productId) {
      const prod = state.products.find(p => p.id === productId);
      if (!prod) return;
      state.selectedProduct = prod;
      state.selectedSize = prod.sizes && prod.sizes.length > 0 ? prod.sizes[0] : 'Unique';
      state.selectedQty = 1;
      renderModals();
    }

    function closeProductModal() {
      state.selectedProduct = null;
      renderModals();
    }

    function addToCart(productId, size = null, qty = 1, openDrawerAfter = false) {
      const prod = state.products.find(p => p.id === productId);
      if (!prod) return;
      if (prod.stock <= 0) {
        showToast("Désolé, cet article est en rupture de stock.", "error");
        return;
      }

      const chosenSize = size || (prod.sizes && prod.sizes[0]) || 'M';
      const existingIndex = state.cart.findIndex(item => item.productId === productId && item.size === chosenSize);

      if (existingIndex > -1) {
        state.cart[existingIndex].qty += qty;
      } else {
        state.cart.push({
          productId: prod.id,
          name: prod.name,
          price: prod.price,
          size: chosenSize,
          qty: qty,
          image: prod.image
        });
      }

      state.selectedProduct = null;
      if (openDrawerAfter) {
        state.isCartOpen = true;
      }
      showToast(`"${prod.name}" (Taille ${chosenSize}) ajouté au panier !`, "success");
      render();
    }

    function updateCartQty(index, delta) {
      if (!state.cart[index]) return;
      state.cart[index].qty += delta;
      if (state.cart[index].qty <= 0) {
        state.cart.splice(index, 1);
      }
      render();
    }

    function removeFromCart(index) {
      state.cart.splice(index, 1);
      render();
    }

    function getCartTotal() {
      return state.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    }

    function getCartCount() {
      return state.cart.reduce((sum, item) => sum + item.qty, 0);
    }

    function openCheckoutModal() {
      if (state.cart.length === 0) {
        showToast("Votre panier est vide. Ajoutez d'abord un vêtement !", "error");
        return;
      }
      state.isCartOpen = false;
      state.isCheckoutOpen = true;
      renderModals();
    }

    function handleOrderSubmit(event) {
      event.preventDefault();
      const form = event.target;
      const customerName = form.customerName.value.trim();
      const whatsapp = form.whatsapp.value.trim();
      const commune = form.commune.value;
      const paymentMethod = form.paymentMethod.value;

      if (!customerName || !whatsapp || !commune) {
        showToast("Veuillez remplir tous les champs obligatoires.", "error");
        return;
      }

      const orderItems = state.cart.map(item => ({
        name: item.name,
        size: item.size,
        qty: item.qty,
        price: item.price
      }));

      state.cart.forEach(cartItem => {
        const prod = state.products.find(p => p.id === cartItem.productId);
        if (prod) {
          prod.stock = Math.max(0, prod.stock - cartItem.qty);
        }
      });

      const newOrder = {
        id: 'CMD-' + Math.floor(1000 + Math.random() * 9000),
        date: "Aujourd'hui, à l'instant",
        isToday: true,
        customerName,
        whatsapp,
        commune,
        paymentMethod,
        status: 'En attente',
        total: getCartTotal(),
        items: orderItems
      };

      state.orders.unshift(newOrder);
      state.lastSubmittedOrder = newOrder;
      state.whatsappPreviewOrder = newOrder;
      state.cart = [];
      state.isCheckoutOpen = false;
      state.clientPage = 'order-success';

      window.scrollTo({ top: 0, behavior: 'smooth' });
      render();
    }

    function buildWhatsAppMessageText(order) {
      const itemsText = order.items.map(i => `• ${i.qty}x ${i.name} (Taille: ${i.size}) - ${formatFCFA(i.price * i.qty)}`).join('\n');
      return `🛍️ *NOUVELLE COMMANDE D-SHOP (${order.id})*\n\n` +
             `👤 *Client :* ${order.customerName}\n` +
             `📱 *WhatsApp :* ${order.whatsapp}\n` +
             `📍 *Livraison :* ${order.commune}\n` +
             `💳 *Paiement :* ${order.paymentMethod}\n\n` +
             `👗 *Articles commandés :*\n${itemsText}\n\n` +
             `💰 *TOTAL À PAYER : ${formatFCFA(order.total)}*`;
    }

    function updateOrderStatus(orderId, newStatus) {
      const order = state.orders.find(o => o.id === orderId);
      if (order) {
        order.status = newStatus;
        showToast(`Commande ${orderId} passée au statut : ${newStatus}`, "success");
        render();
      }
    }

    function openProductForm(product = null) {
      state.editingProduct = product ? { ...product } : {
        name: '',
        category: 'Femmes',
        price: 15000,
        sizes: ['S', 'M', 'L', 'XL'],
        stock: 10,
        badge: 'Nouveau',
        image: PRESET_IMAGES[0].url,
        description: ''
      };
      renderModals();
    }

    function saveProductForm(event) {
      event.preventDefault();
      const form = event.target;
      const name = form.name.value.trim();
      const category = form.category.value;
      const price = parseInt(form.price.value, 10) || 10000;
      const stock = parseInt(form.stock.value, 10) || 0;
      const badge = form.badge.value;
      const image = form.image.value.trim() || PRESET_IMAGES[0].url;
      const description = form.description.value.trim() || "Article de mode D-shop haute qualité.";

      const checkedSizes = Array.from(form.querySelectorAll('input[name="sizes"]:checked')).map(cb => cb.value);
      const sizes = checkedSizes.length > 0 ? checkedSizes : ['M', 'L'];

      if (state.editingProduct && state.editingProduct.id) {
        const idx = state.products.findIndex(p => p.id === state.editingProduct.id);
        if (idx > -1) {
          state.products[idx] = {
            ...state.products[idx],
            name, category, price, stock, badge, image, description, sizes
          };
          showToast(`Article "${name}" mis à jour avec succès !`, "success");
        }
      } else {
        const newProd = {
          id: 'PRD-' + Math.floor(200 + Math.random() * 799),
          name,
          category,
          price,
          sizes,
          stock,
          badge,
          rating: 5.0,
          reviews: 1,
          image,
          description
        };
        state.products.unshift(newProd);
        showToast(`Nouvel article "${name}" publié sur la boutique !`, "success");
      }

      state.editingProduct = null;
      render();
    }

    function deleteProduct(productId) {
      const prod = state.products.find(p => p.id === productId);
      if (!prod) return;
      state.products = state.products.filter(p => p.id !== productId);
      showToast(`Article "${prod.name}" supprimé du catalogue.`, "error");
      render();
    }

    // =========================================================================
    // 4. RENDU BARRE SUPÉRIEURE (CLIENT / ADMIN)
    // =========================================================================
    function renderTopSwitcherBar() {
      const pendingCount = state.orders.filter(o => o.status === 'En attente').length;
      return `
        <div class="bg-gray-900 text-white text-xs sm:text-sm py-2 px-4 border-b border-gray-800 sticky top-0 z-40">
          <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2 text-gray-300">
              <span class="inline-flex h-2 w-2 rounded-full bg-orange-500 animate-pulse"></span>
              <span class="hidden sm:inline">Maquette Interactive <strong>D-shop</strong> • Mode démo temps réel</span>
              <span class="sm:hidden font-semibold text-white">D-shop Démo</span>
            </div>
            
            <div class="flex items-center bg-gray-800 p-1 rounded-full border border-gray-700">
              <button onclick="switchAppMode('client')"
                class="flex items-center gap-1.5 px-3.5 py-1 rounded-full font-semibold transition-all ${state.mode === 'client' ? 'bg-orange-500 text-white shadow-sm' : 'text-gray-300 hover:text-white'}">
                ${ICONS.store('w-3.5 h-3.5')}
                <span>Vue Client (Boutique)</span>
              </button>
              <button onclick="switchAppMode('admin')"
                class="flex items-center gap-1.5 px-3.5 py-1 rounded-full font-semibold transition-all ${state.mode === 'admin' ? 'bg-orange-500 text-white shadow-sm' : 'text-gray-300 hover:text-white'}">
                ${ICONS.dashboard('w-3.5 h-3.5')}
                <span>Vue Admin</span>
                ${pendingCount > 0 ? `<span class="ml-1 px-1.5 py-0.2 bg-white text-gray-900 rounded-full text-[11px] font-bold">${pendingCount}</span>` : ''}
              </button>
            </div>
          </div>
        </div>
      `;
    }

    // =========================================================================
    // 5. VUE CLIENT
    // =========================================================================
    function renderClientNavbar() {
      const cartCount = getCartCount();
      return `
        <header class="bg-white/95 backdrop-blur-md border-b border-gray-100 sticky top-[41px] sm:top-[45px] z-30 shadow-soft">
          <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-4">
            
            <div class="shrink-0">
              ${getDshopLogoSVG('md')}
            </div>

            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold">
              <button onclick="navigateClient('home')" class="${state.clientPage === 'home' ? 'text-orange-500' : 'text-gray-700 hover:text-orange-500'} transition-colors">Accueil</button>
              <button onclick="navigateClient('shop')" class="${state.clientPage === 'shop' ? 'text-orange-500' : 'text-gray-700 hover:text-orange-500'} transition-colors">Boutique</button>
              <button onclick="navigateClient('new')" class="${state.clientPage === 'new' ? 'text-orange-500' : 'text-gray-700 hover:text-orange-500'} transition-colors">Nouveautés</button>
              <button onclick="navigateClient('bestsellers')" class="${state.clientPage === 'bestsellers' ? 'text-orange-500' : 'text-gray-700 hover:text-orange-500'} transition-colors">Meilleures ventes</button>
            </nav>

            <div class="flex items-center gap-2.5 sm:gap-4">
              <div class="hidden sm:flex items-center bg-gray-100 focus-within:bg-white focus-within:ring-2 focus-within:ring-orange-500/20 border border-transparent focus-within:border-orange-500 rounded-full px-3.5 py-2 transition-all w-48 lg:w-64">
                <span class="text-gray-400 mr-2">${ICONS.search('w-4 h-4')}</span>
                <input type="text" placeholder="Rechercher un habit..." value="${state.searchQuery}"
                  oninput="state.searchQuery = this.value; if(state.clientPage !== 'shop') state.clientPage = 'shop'; render();"
                  class="bg-transparent text-sm text-gray-800 placeholder-gray-400 focus:outline-none w-full">
              </div>

              <button onclick="state.isCartOpen = true; renderModals();"
                class="relative p-2.5 rounded-full bg-gray-100 hover:bg-orange-50 text-gray-900 hover:text-orange-600 transition-colors" aria-label="Panier">
                ${ICONS.bag('w-5 h-5')}
                ${cartCount > 0 ? `
                  <span class="absolute -top-1 -right-1 h-5 min-w-[20px] px-1 rounded-full bg-orange-500 text-white text-[11px] font-bold flex items-center justify-center shadow">
                    ${cartCount}
                  </span>
                ` : ''}
              </button>

              <button onclick="switchAppMode('admin')"
                class="hidden lg:inline-flex items-center gap-1.5 text-xs font-semibold text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 px-3.5 py-2.5 rounded-full transition-colors">
                <span class="text-orange-500">${ICONS.admin('w-4 h-4')}</span>
                <span>Espace Admin</span>
              </button>
            </div>
          </div>

          <div class="md:hidden flex items-center justify-around border-t border-gray-100 py-2 px-2 bg-white text-xs font-semibold">
            <button onclick="navigateClient('home')" class="px-2 py-1 rounded-lg ${state.clientPage === 'home' ? 'text-orange-600 bg-orange-50' : 'text-gray-600'}">Accueil</button>
            <button onclick="navigateClient('shop')" class="px-2 py-1 rounded-lg ${state.clientPage === 'shop' ? 'text-orange-600 bg-orange-50' : 'text-gray-600'}">Boutique</button>
            <button onclick="navigateClient('new')" class="px-2 py-1 rounded-lg ${state.clientPage === 'new' ? 'text-orange-600 bg-orange-50' : 'text-gray-600'}">Nouveautés</button>
            <button onclick="navigateClient('bestsellers')" class="px-2 py-1 rounded-lg ${state.clientPage === 'bestsellers' ? 'text-orange-600 bg-orange-50' : 'text-gray-600'}">Top Ventes</button>
          </div>
        </header>
      `;
    }

    function renderProductCard(product) {
      const badgeColor = product.badge === 'Nouveau'
        ? 'bg-orange-500 text-white'
        : product.badge === 'Meilleure vente'
          ? 'bg-gray-900 text-white'
          : 'bg-amber-500 text-white';

      return `
        <div class="group bg-white rounded-3xl p-3.5 sm:p-4 border border-gray-100 shadow-soft hover:shadow-card transition-all duration-300 flex flex-col justify-between">
          <div>
            <div onclick="openProductModal('${product.id}')" class="relative aspect-[4/4.3] w-full rounded-2xl overflow-hidden bg-gray-100 cursor-pointer mb-4">
              <img src="${product.image}" alt="${product.name}"
                onerror="this.src='https://placehold.co/600x650/F3F4F6/111827?text=D-shop'"
                class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
              
              ${product.badge ? `
                <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold tracking-wide shadow-sm ${badgeColor}">
                  ${product.badge}
                </span>
              ` : ''}

              ${product.stock <= 5 && product.stock > 0 ? `
                <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/90 text-orange-600 backdrop-blur-sm">
                  Plus que ${product.stock} en stock
                </span>
              ` : ''}
            </div>

            <div class="px-1">
              <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">${product.category}</p>
              <h3 onclick="openProductModal('${product.id}')" class="font-display font-bold text-gray-900 text-base sm:text-[17px] leading-snug line-clamp-1 group-hover:text-orange-600 transition-colors cursor-pointer">
                ${product.name}
              </h3>

              <div class="flex items-center justify-between mt-1.5">
                <div class="flex items-center gap-1 text-xs text-gray-500">
                  <span class="text-amber-400">${ICONS.star('w-3.5 h-3.5')}</span>
                  <span class="font-semibold text-gray-700">${product.rating}</span>
                  <span>(${product.reviews})</span>
                </div>
                <div class="flex items-center gap-1">
                  ${product.sizes.slice(0, 3).map(s => `<span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-gray-100 text-gray-600">${s}</span>`).join('')}
                  ${product.sizes.length > 3 ? `<span class="text-[10px] text-gray-400">+</span>` : ''}
                </div>
              </div>
            </div>
          </div>

          <div class="px-1 pt-4 mt-2 flex items-center justify-between border-t border-gray-50">
            <div>
              <span class="font-display font-extrabold text-gray-900 text-base sm:text-lg">${formatFCFA(product.price)}</span>
            </div>
            <button onclick="openProductModal('${product.id}')"
              title="Choisir la taille et ajouter"
              class="h-10 w-10 rounded-2xl bg-orange-50 hover:bg-orange-500 text-orange-600 hover:text-white flex items-center justify-center transition-all duration-200 shadow-sm">
              ${ICONS.cart('w-4 h-4')}
            </button>
          </div>
        </div>
      `;
    }

    function renderClientHome() {
      const newArrivals = state.products.filter(p => p.badge === 'Nouveau').slice(0, 4);
      const bestSellers = state.products.filter(p => p.badge === 'Meilleure vente').slice(0, 4);

      return `
        <main class="flex-1 fade-in">
          <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-10">
            <div class="relative rounded-[2rem] overflow-hidden bg-gradient-to-br from-orange-50 via-white to-orange-100/70 border border-orange-100/80 shadow-card">
              <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-8 p-6 sm:p-10 lg:p-14">
                
                <div class="lg:col-span-7 space-y-6 z-10">
                  <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white shadow-sm border border-orange-100 text-xs font-bold text-orange-600">
                    <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                    <span>Nouvelle Collection 2026 • Abidjan</span>
                  </div>

                  <h1 class="font-display font-extrabold text-3xl sm:text-5xl lg:text-[54px] text-gray-900 leading-[1.1] tracking-tight">
                    Découvrez le style. <br/>
                    <span class="text-orange-500">Vivez la tendance.</span>
                  </h1>

                  <p class="text-gray-600 text-base sm:text-lg max-w-xl leading-relaxed">
                    Des vêtements élégants, confortables et accessibles pour Hommes, Femmes et Enfants. Commandez en 30 secondes et payez par <strong>Wave</strong> ou à la <strong>livraison</strong>.
                  </p>

                  <div class="flex flex-wrap items-center gap-3.5 pt-1">
                    <button onclick="navigateClient('shop')"
                      class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-bold px-7 py-3.5 rounded-full shadow-lg shadow-orange-500/25 transition-all hover:-translate-y-0.5">
                      <span>Explorer la boutique</span>
                      ${ICONS.arrowRight('w-4 h-4')}
                    </button>
                    <button onclick="navigateClient('new')"
                      class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-900 font-bold px-6 py-3.5 rounded-full border border-gray-200 transition-all">
                      <span>Voir les nouveautés</span>
                    </button>
                  </div>

                  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-4 border-t border-gray-200/70">
                    <div class="flex items-center gap-2.5">
                      <div class="w-9 h-9 rounded-xl bg-white shadow-sm flex items-center justify-center text-orange-500 shrink-0">
                        ${ICONS.truck('w-4 h-4')}
                      </div>
                      <div>
                        <p class="text-xs font-bold text-gray-900">Livraison Express</p>
                        <p class="text-[11px] text-gray-500">Partout à Abidjan</p>
                      </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                      <div class="w-9 h-9 rounded-xl bg-white shadow-sm flex items-center justify-center text-orange-500 shrink-0">
                        ${ICONS.phone('w-4 h-4')}
                      </div>
                      <div>
                        <p class="text-xs font-bold text-gray-900">Paiement Flexible</p>
                        <p class="text-[11px] text-gray-500">Wave ou Cash livraison</p>
                      </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                      <div class="w-9 h-9 rounded-xl bg-white shadow-sm flex items-center justify-center text-orange-500 shrink-0">
                        ${ICONS.refresh('w-4 h-4')}
                      </div>
                      <div>
                        <p class="text-xs font-bold text-gray-900">Échange Facile</p>
                        <p class="text-[11px] text-gray-500">Si la taille ne va pas</p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="lg:col-span-5 relative">
                  <div class="relative rounded-3xl overflow-hidden shadow-2xl aspect-[4/4.2] bg-gray-900">
                    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=900&q=80"
                      alt="Mode D-shop"
                      class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                  </div>
                  <div class="absolute -bottom-4 -left-4 sm:left-4 bg-orange-500 text-white rounded-full w-24 h-24 sm:w-28 sm:h-28 flex flex-col items-center justify-center text-center shadow-xl border-4 border-white transform -rotate-6">
                    <span class="text-[10px] uppercase font-bold tracking-wider opacity-90">Jusqu'à</span>
                    <span class="font-display font-extrabold text-xl sm:text-2xl leading-none">-30%</span>
                    <span class="text-[10px] font-semibold">Cette semaine</span>
                  </div>
                </div>

              </div>
            </div>
          </section>

          <!-- 2. SECTION CATÉGORIES -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-gray-900">Acheter par Catégorie</h2>
                <p class="text-sm text-gray-500 mt-1">Trouvez le style parfait pour toute la famille</p>
              </div>
              <button onclick="navigateClient('shop', 'Tout')" class="text-sm font-bold text-orange-600 hover:text-orange-700 inline-flex items-center gap-1">
                <span>Tout voir</span>
                ${ICONS.chevronRight('w-4 h-4')}
              </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
              <div onclick="navigateClient('shop', 'Femmes')"
                class="group relative rounded-3xl overflow-hidden bg-orange-50 border border-orange-100 p-6 flex items-center justify-between cursor-pointer hover:shadow-card transition-all">
                <div class="space-y-2 z-10 max-w-[55%]">
                  <span class="inline-flex p-2.5 rounded-2xl bg-white text-orange-500 shadow-sm">
                    ${ICONS.sparkles('w-5 h-5')}
                  </span>
                  <h3 class="font-display font-extrabold text-xl text-gray-900">Femmes</h3>
                  <p class="text-xs text-gray-600">Robes, tailleurs, vestes & ensembles tendance</p>
                  <span class="inline-flex items-center gap-1 text-xs font-bold text-orange-600 pt-2 group-hover:translate-x-1 transition-transform">
                    Découvrir ${ICONS.arrowRight('w-3.5 h-3.5')}
                  </span>
                </div>
                <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=400&q=80"
                  alt="Femmes" class="w-28 h-36 object-cover rounded-2xl shadow-md group-hover:scale-105 transition-transform">
              </div>

              <div onclick="navigateClient('shop', 'Hommes')"
                class="group relative rounded-3xl overflow-hidden bg-slate-100 border border-slate-200/70 p-6 flex items-center justify-between cursor-pointer hover:shadow-card transition-all">
                <div class="space-y-2 z-10 max-w-[55%]">
                  <span class="inline-flex p-2.5 rounded-2xl bg-white text-gray-900 shadow-sm">
                    ${ICONS.shirt('w-5 h-5')}
                  </span>
                  <h3 class="font-display font-extrabold text-xl text-gray-900">Hommes</h3>
                  <p class="text-xs text-gray-600">Chemises en lin, ensembles urbains & t-shirts</p>
                  <span class="inline-flex items-center gap-1 text-xs font-bold text-gray-900 pt-2 group-hover:translate-x-1 transition-transform">
                    Découvrir ${ICONS.arrowRight('w-3.5 h-3.5')}
                  </span>
                </div>
                <img src="https://images.unsplash.com/photo-1516826957135-700dedea698c?auto=format&fit=crop&w=400&q=80"
                  alt="Hommes" class="w-28 h-36 object-cover rounded-2xl shadow-md group-hover:scale-105 transition-transform">
              </div>

              <div onclick="navigateClient('shop', 'Enfants')"
                class="group relative rounded-3xl overflow-hidden bg-amber-50 border border-amber-100 p-6 flex items-center justify-between cursor-pointer hover:shadow-card transition-all">
                <div class="space-y-2 z-10 max-w-[55%]">
                  <span class="inline-flex p-2.5 rounded-2xl bg-white text-amber-600 shadow-sm">
                    ${ICONS.smile('w-5 h-5')}
                  </span>
                  <h3 class="font-display font-extrabold text-xl text-gray-900">Enfants</h3>
                  <p class="text-xs text-gray-600">Tenues confortables, robes & ensembles junior</p>
                  <span class="inline-flex items-center gap-1 text-xs font-bold text-amber-700 pt-2 group-hover:translate-x-1 transition-transform">
                    Découvrir ${ICONS.arrowRight('w-3.5 h-3.5')}
                  </span>
                </div>
                <img src="https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=400&q=80"
                  alt="Enfants" class="w-28 h-36 object-cover rounded-2xl shadow-md group-hover:scale-105 transition-transform">
              </div>
            </div>
          </section>

          <!-- 3. SECTION NOUVEAUTÉS -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-gray-900">Nouveautés D-shop</h2>
                <p class="text-sm text-gray-500 mt-1">Les derniers arrivages fraîchement ajoutés en boutique</p>
              </div>
              <button onclick="navigateClient('new')" class="text-sm font-bold text-orange-600 hover:text-orange-700 inline-flex items-center gap-1">
                <span>Voir tout</span>
                ${ICONS.chevronRight('w-4 h-4')}
              </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              ${newArrivals.map(renderProductCard).join('')}
            </div>
          </section>

          <!-- 4. BANNIÈRE PROMOTIONNELLE INTERMÉDIAIRE -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="rounded-3xl bg-gray-900 text-white p-6 sm:p-10 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl">
              <div class="flex items-center gap-4">
                <div class="hidden sm:flex w-16 h-16 rounded-2xl bg-orange-500/20 border border-orange-500/40 items-center justify-center text-orange-400 shrink-0">
                  ${ICONS.zap('w-8 h-8')}
                </div>
                <div>
                  <span class="inline-block px-3 py-1 rounded-full bg-orange-500 text-white text-xs font-bold mb-2">Commande Express WhatsApp</span>
                  <h3 class="font-display font-extrabold text-xl sm:text-2xl">Commandez en 1 clic, payez par Wave ou à la livraison !</h3>
                  <p class="text-gray-400 text-sm mt-1">Aucune création de compte requise. Confirmation téléphonique immédiate.</p>
                </div>
              </div>
              <button onclick="navigateClient('shop')" class="w-full md:w-auto bg-white hover:bg-orange-50 text-gray-900 font-bold px-6 py-3.5 rounded-full transition-colors shrink-0">
                Commencer mon shopping
              </button>
            </div>
          </section>

          <!-- 5. SECTION MEILLEURES VENTES -->
          <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-gray-900">Meilleures Ventes</h2>
                <p class="text-sm text-gray-500 mt-1">Les pièces préférées de nos clients cette semaine</p>
              </div>
              <button onclick="navigateClient('bestsellers')" class="text-sm font-bold text-orange-600 hover:text-orange-700 inline-flex items-center gap-1">
                <span>Voir tout</span>
                ${ICONS.chevronRight('w-4 h-4')}
              </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              ${bestSellers.map(renderProductCard).join('')}
            </div>
          </section>
        </main>
      `;
    }

    function renderClientCatalog() {
      let filtered = [...state.products];

      if (state.clientPage === 'new') {
        filtered = filtered.filter(p => p.badge === 'Nouveau');
      } else if (state.clientPage === 'bestsellers') {
        filtered = filtered.filter(p => p.badge === 'Meilleure vente');
      }

      if (state.filterCategory !== 'Tout') {
        filtered = filtered.filter(p => p.category === state.filterCategory);
      }

      if (state.filterPrice === 'under15k') {
        filtered = filtered.filter(p => p.price < 15000);
      } else if (state.filterPrice === '15kto30k') {
        filtered = filtered.filter(p => p.price >= 15000 && p.price <= 30000);
      } else if (state.filterPrice === 'over30k') {
        filtered = filtered.filter(p => p.price > 30000);
      }

      if (state.searchQuery.trim() !== '') {
        const q = state.searchQuery.toLowerCase();
        filtered = filtered.filter(p =>
          p.name.toLowerCase().includes(q) ||
          p.category.toLowerCase().includes(q) ||
          p.description.toLowerCase().includes(q)
        );
      }

      if (state.sortBy === 'price-asc') {
        filtered.sort((a, b) => a.price - b.price);
      } else if (state.sortBy === 'price-desc') {
        filtered.sort((a, b) => b.price - a.price);
      }

      const pageTitle = state.clientPage === 'new' ? 'Nouveautés' :
                        state.clientPage === 'bestsellers' ? 'Meilleures Ventes' :
                        'Catalogue Boutique';

      return `
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 fade-in">
          <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
              <div class="flex items-center gap-2 text-xs font-semibold text-gray-400 mb-1">
                <span class="cursor-pointer hover:text-orange-500" onclick="navigateClient('home')">Accueil</span>
                <span>/</span>
                <span class="text-gray-700">${pageTitle}</span>
              </div>
              <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-gray-900">${pageTitle}</h1>
            </div>

            <div class="sm:hidden flex items-center bg-white border border-gray-200 rounded-2xl px-3.5 py-2.5">
              <span class="text-gray-400 mr-2">${ICONS.search('w-4 h-4')}</span>
              <input type="text" placeholder="Rechercher un article..." value="${state.searchQuery}"
                oninput="state.searchQuery = this.value; render();"
                class="bg-transparent text-sm text-gray-800 focus:outline-none w-full">
            </div>
          </div>

          <div class="bg-white rounded-3xl p-4 sm:p-5 border border-gray-100 shadow-soft mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
              <span class="text-xs font-bold text-gray-400 uppercase mr-1">Catégorie :</span>
              ${['Tout', 'Femmes', 'Hommes', 'Enfants'].map(cat => `
                <button onclick="state.filterCategory = '${cat}'; render();"
                  class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold transition-all ${state.filterCategory === cat ? 'bg-gray-900 text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'}">
                  ${cat}
                </button>
              `).join('')}
            </div>

            <div class="flex flex-wrap items-center gap-3">
              <div class="flex items-center gap-2">
                <label class="text-xs font-bold text-gray-400 uppercase">Budget :</label>
                <select onchange="state.filterPrice = this.value; render();"
                  class="bg-gray-100 text-gray-800 text-xs sm:text-sm font-semibold rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                  <option value="all" ${state.filterPrice === 'all' ? 'selected' : ''}>Tous les prix</option>
                  <option value="under15k" ${state.filterPrice === 'under15k' ? 'selected' : ''}>Moins de 15 000 FCFA</option>
                  <option value="15kto30k" ${state.filterPrice === '15kto30k' ? 'selected' : ''}>15 000 - 30 000 FCFA</option>
                  <option value="over30k" ${state.filterPrice === 'over30k' ? 'selected' : ''}>Plus de 30 000 FCFA</option>
                </select>
              </div>

              <div class="flex items-center gap-2">
                <label class="text-xs font-bold text-gray-400 uppercase">Trier :</label>
                <select onchange="state.sortBy = this.value; render();"
                  class="bg-gray-100 text-gray-800 text-xs sm:text-sm font-semibold rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                  <option value="featured" ${state.sortBy === 'featured' ? 'selected' : ''}>Pertinence</option>
                  <option value="price-asc" ${state.sortBy === 'price-asc' ? 'selected' : ''}>Prix croissant</option>
                  <option value="price-desc" ${state.sortBy === 'price-desc' ? 'selected' : ''}>Prix décroissant</option>
                </select>
              </div>
            </div>
          </div>

          ${filtered.length > 0 ? `
            <p class="text-xs font-semibold text-gray-500 mb-4">${filtered.length} article(s) trouvé(s)</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              ${filtered.map(renderProductCard).join('')}
            </div>
          ` : `
            <div class="bg-white rounded-3xl p-12 text-center border border-gray-100">
              <div class="w-16 h-16 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center mx-auto mb-4">
                ${ICONS.search('w-8 h-8')}
              </div>
              <h3 class="font-display font-bold text-lg text-gray-900">Aucun vêtement ne correspond à vos filtres</h3>
              <p class="text-sm text-gray-500 mt-1 mb-5">Essayez de modifier la catégorie ou la tranche de prix.</p>
              <button onclick="state.filterCategory='Tout'; state.filterPrice='all'; state.searchQuery=''; render();"
                class="bg-orange-500 text-white font-bold text-sm px-6 py-2.5 rounded-full">
                Réinitialiser les filtres
              </button>
            </div>
          `}
        </main>
      `;
    }

    function renderClientOrderSuccess() {
      const order = state.lastSubmittedOrder;
      if (!order) return renderClientHome();

      return `
        <main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-6 py-12 fade-in">
          <div class="bg-white rounded-[2rem] p-6 sm:p-10 border border-gray-100 shadow-card text-center">
            <div class="w-20 h-20 rounded-full bg-green-100 text-green-600 flex items-center justify-center mx-auto mb-6 shadow-sm">
              ${ICONS.checkCircle('w-10 h-10')}
            </div>

            <span class="inline-block px-3.5 py-1 rounded-full bg-orange-50 text-orange-600 text-xs font-bold mb-3">
              Commande N° ${order.id}
            </span>

            <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-gray-900 leading-tight">
              Merci <span class="text-orange-500">${order.customerName}</span>, ta commande est bien reçue, nous allons vous appeler pour confirmer !
            </h1>

            <p class="text-gray-500 text-sm sm:text-base mt-3 max-w-lg mx-auto">
              Notre équipe commerciale a reçu votre commande instantanément sur WhatsApp et prépare votre colis pour la livraison à <strong>${order.commune}</strong>.
            </p>

            <div class="mt-8 bg-gray-50 rounded-2xl p-5 text-left border border-gray-100">
              <div class="flex flex-wrap justify-between gap-2 pb-3 mb-3 border-b border-gray-200 text-xs">
                <span class="text-gray-500">WhatsApp : <strong class="text-gray-900">${order.whatsapp}</strong></span>
                <span class="text-gray-500">Paiement : <strong class="text-orange-600">${order.paymentMethod}</strong></span>
              </div>
              <div class="space-y-2.5">
                ${order.items.map(item => `
                  <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-700"><strong>${item.qty}x</strong> ${item.name} <span class="text-xs bg-white px-2 py-0.5 rounded border text-gray-500">Taille ${item.size}</span></span>
                    <span class="font-bold text-gray-900">${formatFCFA(item.price * item.qty)}</span>
                  </div>
                `).join('')}
              </div>
              <div class="mt-4 pt-3 border-t border-gray-200 flex justify-between items-center">
                <span class="font-bold text-gray-700">Total à régler</span>
                <span class="font-display font-extrabold text-xl text-orange-600">${formatFCFA(order.total)}</span>
              </div>
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
              <button onclick="state.whatsappPreviewOrder = state.lastSubmittedOrder; renderModals();"
                class="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold px-5 py-3 rounded-full shadow-md transition-all text-sm">
                ${ICONS.whatsapp('w-4 h-4')}
                <span>Voir la notification WhatsApp reçue par l'Admin</span>
              </button>

              <button onclick="switchAppMode('admin')"
                class="inline-flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white font-bold px-5 py-3 rounded-full transition-all text-sm">
                <span class="text-orange-400">${ICONS.dashboard('w-4 h-4')}</span>
                <span>Ouvrir le Tableau de bord Admin</span>
              </button>

              <button onclick="navigateClient('home')"
                class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold px-5 py-3 rounded-full transition-all text-sm">
                <span>Continuer mes achats</span>
              </button>
            </div>
          </div>
        </main>
      `;
    }

    function renderClientFooter() {
      return `
        <footer class="bg-white border-t border-gray-200 mt-16">
          <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex flex-col items-center md:items-start gap-2">
              ${getDshopLogoSVG('sm')}
              <p class="text-xs text-gray-500">Votre boutique de mode en ligne à Abidjan. Livraison rapide & paiement Wave / Cash.</p>
            </div>
            <div class="flex flex-wrap justify-center gap-6 text-xs font-semibold text-gray-600">
              <button onclick="navigateClient('home')" class="hover:text-orange-500">Accueil</button>
              <button onclick="navigateClient('shop')" class="hover:text-orange-500">Boutique</button>
              <button onclick="navigateClient('new')" class="hover:text-orange-500">Nouveautés</button>
              <button onclick="switchAppMode('admin')" class="text-orange-600 hover:underline">Accès Administrateur</button>
            </div>
            <p class="text-xs text-gray-400">© 2026 D-shop Côte d'Ivoire. Tous droits réservés.</p>
          </div>
        </footer>
      `;
    }

    // =========================================================================
    // 6. VUE ADMIN
    // =========================================================================
    function renderAdminView() {
      const todayOrders = state.orders.filter(o => o.isToday && o.status !== 'Annulée');
      const todaySales = todayOrders.reduce((sum, o) => sum + o.total, 0);
      const pendingOrdersCount = state.orders.filter(o => o.status === 'En attente').length;
      const totalStockCount = state.products.reduce((sum, p) => sum + p.stock, 0);

      const customersMap = {};
      state.orders.forEach(order => {
        const key = order.whatsapp.replace(/\s+/g, '');
        if (!customersMap[key]) {
          customersMap[key] = {
            name: order.customerName,
            whatsapp: order.whatsapp,
            commune: order.commune,
            ordersCount: 0,
            totalSpent: 0,
            lastOrderDate: order.date
          };
        }
        customersMap[key].ordersCount += 1;
        if (order.status !== 'Annulée') {
          customersMap[key].totalSpent += order.total;
        }
      });
      const customersList = Object.values(customersMap);

      return `
        <div class="flex-1 flex flex-col lg:flex-row max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 gap-6 fade-in">
          
          <aside class="lg:w-64 shrink-0">
            <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-soft sticky top-20">
              <div class="pb-4 mb-4 border-b border-gray-100 flex items-center justify-between">
                ${getDshopLogoSVG('sm')}
                <span class="px-2 py-0.5 rounded-md bg-orange-100 text-orange-700 text-[10px] font-extrabold uppercase">Admin</span>
              </div>

              <nav class="flex lg:flex-col gap-1.5 overflow-x-auto pb-1 lg:pb-0">
                <button onclick="state.adminTab = 'dashboard'; render();"
                  class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold transition-all whitespace-nowrap ${state.adminTab === 'dashboard' ? 'bg-gray-900 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100'}">
                  <span class="${state.adminTab === 'dashboard' ? 'text-orange-400' : ''}">${ICONS.dashboard('w-4 h-4')}</span>
                  <span>Tableau de bord</span>
                </button>

                <button onclick="state.adminTab = 'orders'; render();"
                  class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold transition-all whitespace-nowrap ${state.adminTab === 'orders' ? 'bg-gray-900 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100'}">
                  <div class="flex items-center gap-3">
                    <span class="${state.adminTab === 'orders' ? 'text-orange-400' : ''}">${ICONS.bag('w-4 h-4')}</span>
                    <span>Commandes</span>
                  </div>
                  ${pendingOrdersCount > 0 ? `<span class="px-2 py-0.5 rounded-full text-xs font-extrabold ${state.adminTab === 'orders' ? 'bg-orange-500 text-white' : 'bg-orange-100 text-orange-700'}">${pendingOrdersCount}</span>` : ''}
                </button>

                <button onclick="state.adminTab = 'products'; render();"
                  class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold transition-all whitespace-nowrap ${state.adminTab === 'products' ? 'bg-gray-900 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100'}">
                  <span class="${state.adminTab === 'products' ? 'text-orange-400' : ''}">${ICONS.shirt('w-4 h-4')}</span>
                  <span>Gestion des articles</span>
                </button>

                <button onclick="state.adminTab = 'customers'; render();"
                  class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-bold transition-all whitespace-nowrap ${state.adminTab === 'customers' ? 'bg-gray-900 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100'}">
                  <span class="${state.adminTab === 'customers' ? 'text-orange-400' : ''}">${ICONS.users('w-4 h-4')}</span>
                  <span>Clients (${customersList.length})</span>
                </button>
              </nav>

              <div class="hidden lg:block mt-6 pt-5 border-t border-gray-100">
                <button onclick="switchAppMode('client')"
                  class="w-full flex items-center justify-center gap-2 bg-orange-50 hover:bg-orange-100 text-orange-700 font-bold text-xs py-3 rounded-2xl transition-colors">
                  ${ICONS.store('w-4 h-4')}
                  <span>Retourner sur la boutique</span>
                </button>
              </div>
            </div>
          </aside>

          <main class="flex-1 min-w-0 space-y-6">
            
            ${state.adminTab === 'dashboard' ? `
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                  <h1 class="font-display font-extrabold text-2xl text-gray-900">Tableau de bord D-shop</h1>
                  <p class="text-sm text-gray-500">Suivi en temps réel de votre activité commerciale aujourd'hui</p>
                </div>
                <button onclick="openProductForm()"
                  class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm px-5 py-2.5 rounded-full shadow-sm transition-all self-start">
                  ${ICONS.plus('w-4 h-4')}
                  <span>Ajouter un habit</span>
                </button>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-soft">
                  <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-gray-400 uppercase">Ventes du jour</span>
                    <div class="w-10 h-10 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center">
                      ${ICONS.wallet('w-5 h-5')}
                    </div>
                  </div>
                  <p class="font-display font-extrabold text-2xl text-gray-900">${formatFCFA(todaySales)}</p>
                  <p class="text-xs text-green-600 font-semibold mt-1 flex items-center gap-1">
                    ${ICONS.trendingUp('w-3.5 h-3.5')} Mise à jour en direct
                  </p>
                </div>

                <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-soft">
                  <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-gray-400 uppercase">Commandes du jour</span>
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                      ${ICONS.cart('w-5 h-5')}
                    </div>
                  </div>
                  <p class="font-display font-extrabold text-2xl text-gray-900">${todayOrders.length}</p>
                  <p class="text-xs text-gray-500 mt-1">Commandes enregistrées</p>
                </div>

                <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-soft">
                  <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-gray-400 uppercase">En attente</span>
                    <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                      ${ICONS.clock('w-5 h-5')}
                    </div>
                  </div>
                  <p class="font-display font-extrabold text-2xl text-amber-600">${pendingOrdersCount}</p>
                  <p class="text-xs text-gray-500 mt-1">À appeler pour confirmer</p>
                </div>

                <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-soft">
                  <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-gray-400 uppercase">Articles en stock</span>
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                      ${ICONS.package('w-5 h-5')}
                    </div>
                  </div>
                  <p class="font-display font-extrabold text-2xl text-gray-900">${totalStockCount} <span class="text-sm font-normal text-gray-400">pièces</span></p>
                  <p class="text-xs text-gray-500 mt-1">Sur ${state.products.length} modèles actifs</p>
                </div>
              </div>

              <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-soft">
                <div class="flex items-center justify-between mb-4">
                  <h2 class="font-display font-bold text-lg text-gray-900">Dernières commandes reçues</h2>
                  <button onclick="state.adminTab = 'orders'; render();" class="text-xs font-bold text-orange-600 hover:underline">Voir toutes les commandes →</button>
                </div>
                ${renderOrdersTable(state.orders.slice(0, 5))}
              </div>
            ` : ''}

            ${state.adminTab === 'orders' ? `
              <div>
                <h1 class="font-display font-extrabold text-2xl text-gray-900">Gestion des Commandes</h1>
                <p class="text-sm text-gray-500">Validez les commandes clients, contactez-les sur WhatsApp et suivez les livraisons</p>
              </div>
              <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-soft">
                ${renderOrdersTable(state.orders)}
              </div>
            ` : ''}

            ${state.adminTab === 'products' ? `
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                  <h1 class="font-display font-extrabold text-2xl text-gray-900">Gestion des Articles</h1>
                  <p class="text-sm text-gray-500">Ajoutez de nouveaux habits, modifiez les prix ou gérez le stock</p>
                </div>
                <button onclick="openProductForm()"
                  class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm px-5 py-3 rounded-full shadow-md transition-all self-start">
                  ${ICONS.plus('w-4 h-4')}
                  <span>Ajouter un nouvel habit</span>
                </button>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                ${state.products.map(prod => `
                  <div class="bg-white rounded-3xl p-4 border border-gray-100 shadow-soft flex gap-4 items-center">
                    <img src="${prod.image}" alt="${prod.name}"
                      onerror="this.src='https://placehold.co/200x200/F3F4F6/111827?text=D-shop'"
                      class="w-24 h-28 rounded-2xl object-cover bg-gray-100 shrink-0">
                    <div class="flex-1 min-w-0">
                      <div class="flex items-center gap-2 mb-1">
                        <span class="text-[11px] font-bold uppercase text-orange-600 bg-orange-50 px-2 py-0.5 rounded-full">${prod.category}</span>
                        <span class="text-xs font-semibold ${prod.stock > 5 ? 'text-green-600' : 'text-red-500'}">Stock : ${prod.stock}</span>
                      </div>
                      <h3 class="font-display font-bold text-gray-900 text-base truncate">${prod.name}</h3>
                      <p class="font-extrabold text-gray-900 text-sm mt-0.5">${formatFCFA(prod.price)}</p>
                      <div class="flex flex-wrap gap-1 mt-1.5">
                        ${prod.sizes.map(s => `<span class="text-[10px] font-bold bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded">${s}</span>`).join('')}
                      </div>

                      <div class="flex items-center gap-2 mt-3 pt-2 border-t border-gray-50">
                        <button onclick='openProductForm(${JSON.stringify(prod).replace(/'/g, "&#39;")})'
                          class="inline-flex items-center gap-1.5 text-xs font-bold text-gray-700 hover:text-orange-600 bg-gray-100 hover:bg-orange-50 px-3 py-1.5 rounded-full transition-colors">
                          ${ICONS.edit('w-3.5 h-3.5')} Modifier
                        </button>
                        <button onclick="deleteProduct('${prod.id}')"
                          class="inline-flex items-center gap-1.5 text-xs font-bold text-red-600 hover:bg-red-50 px-3 py-1.5 rounded-full transition-colors">
                          ${ICONS.trash('w-3.5 h-3.5')} Supprimer
                        </button>
                      </div>
                    </div>
                  </div>
                `).join('')}
              </div>
            ` : ''}

            ${state.adminTab === 'customers' ? `
              <div>
                <h1 class="font-display font-extrabold text-2xl text-gray-900">Base Clients D-shop</h1>
                <p class="text-sm text-gray-500">Liste automatique des clients ayant passé commande sur votre boutique</p>
              </div>

              <div class="bg-white rounded-3xl border border-gray-100 shadow-soft overflow-hidden">
                <div class="overflow-x-auto">
                  <table class="w-full text-left border-collapse">
                    <thead>
                      <tr class="bg-gray-50 border-b border-gray-100 text-[11px] font-bold uppercase text-gray-400">
                        <th class="py-3.5 px-5">Client</th>
                        <th class="py-3.5 px-5">Numéro WhatsApp</th>
                        <th class="py-3.5 px-5">Commune / Quartier</th>
                        <th class="py-3.5 px-5">Commandes</th>
                        <th class="py-3.5 px-5">Total Dépensé</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                      ${customersList.map(c => `
                        <tr class="hover:bg-gray-50/70 transition-colors">
                          <td class="py-4 px-5 font-bold text-gray-900">${c.name}</td>
                          <td class="py-4 px-5">
                            <span class="inline-flex items-center gap-1.5 text-green-700 bg-green-50 px-2.5 py-1 rounded-full text-xs font-bold">
                              ${ICONS.whatsapp('w-3.5 h-3.5 text-green-600')} ${c.whatsapp}
                            </span>
                          </td>
                          <td class="py-4 px-5 text-gray-600">${c.commune}</td>
                          <td class="py-4 px-5 font-semibold text-gray-800">${c.ordersCount} commande(s)</td>
                          <td class="py-4 px-5 font-display font-extrabold text-orange-600">${formatFCFA(c.totalSpent)}</td>
                        </tr>
                      `).join('')}
                    </tbody>
                  </table>
                </div>
              </div>
            ` : ''}

          </main>
        </div>
      `;
    }

    function renderOrdersTable(ordersList) {
      if (ordersList.length === 0) {
        return `<p class="text-sm text-gray-500 py-6 text-center">Aucune commande enregistrée pour le moment.</p>`;
      }

      const statusBadge = (status) => {
        if (status === 'En attente') return 'bg-amber-100 text-amber-800 border-amber-200';
        if (status === 'Confirmée') return 'bg-blue-100 text-blue-800 border-blue-200';
        if (status === 'En cours de livraison') return 'bg-purple-100 text-purple-800 border-purple-200';
        if (status === 'Livrée') return 'bg-green-100 text-green-800 border-green-200';
        return 'bg-red-100 text-red-800 border-red-200';
      };

      return `
        <div class="space-y-4">
          ${ordersList.map(order => `
            <div class="rounded-2xl border border-gray-200/80 p-4 sm:p-5 hover:border-orange-200 transition-all bg-gray-50/40">
              <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-3 border-b border-gray-100">
                <div class="flex flex-wrap items-center gap-2.5">
                  <span class="font-display font-extrabold text-sm text-gray-900 bg-white px-3 py-1 rounded-full border border-gray-200">${order.id}</span>
                  <span class="text-xs text-gray-500">${order.date}</span>
                  <span class="px-3 py-1 rounded-full text-xs font-bold border ${statusBadge(order.status)}">${order.status}</span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                  ${order.status === 'En attente' ? `
                    <button onclick="updateOrderStatus('${order.id}', 'Confirmée')"
                      class="inline-flex items-center gap-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-bold px-3.5 py-2 rounded-full shadow-sm transition-colors">
                      ${ICONS.checkCircle('w-3.5 h-3.5')} Valider la commande
                    </button>
                  ` : ''}

                  <select onchange="updateOrderStatus('${order.id}', this.value)"
                    class="bg-white border border-gray-200 text-gray-700 text-xs font-bold rounded-full px-3 py-2 focus:outline-none focus:border-orange-500">
                    ${['En attente', 'Confirmée', 'En cours de livraison', 'Livrée', 'Annulée'].map(st => `
                      <option value="${st}" ${order.status === st ? 'selected' : ''}>Statut : ${st}</option>
                    `).join('')}
                  </select>

                  <button onclick='state.whatsappPreviewOrder = ${JSON.stringify(order).replace(/'/g, "&#39;")}; renderModals();'
                    title="Voir la fiche WhatsApp"
                    class="inline-flex items-center gap-1.5 bg-[#25D366]/15 hover:bg-[#25D366]/25 text-[#128C7E] text-xs font-bold px-3 py-2 rounded-full transition-colors">
                    ${ICONS.whatsapp('w-3.5 h-3.5')} Fiche WhatsApp
                  </button>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-12 gap-4 pt-3 text-sm">
                <div class="md:col-span-5 space-y-1">
                  <p class="font-bold text-gray-900">${order.customerName}</p>
                  <p class="text-xs text-gray-600 flex items-center gap-1.5">
                    <span class="text-green-600">${ICONS.phone('w-3.5 h-3.5')}</span> ${order.whatsapp}
                  </p>
                  <p class="text-xs text-gray-600 flex items-center gap-1.5">
                    <span class="text-orange-500">${ICONS.mapPin('w-3.5 h-3.5')}</span> ${order.commune}
                  </p>
                  <p class="text-xs font-semibold text-gray-700 pt-1">
                    Mode : <span class="text-orange-600">${order.paymentMethod}</span>
                  </p>
                </div>

                <div class="md:col-span-5 space-y-1.5">
                  <p class="text-[11px] font-bold uppercase text-gray-400">Articles commandés :</p>
                  ${order.items.map(i => `
                    <div class="text-xs text-gray-700 flex justify-between bg-white px-2.5 py-1.5 rounded-lg border border-gray-100">
                      <span><strong>${i.qty}x</strong> ${i.name} (Taille <strong>${i.size}</strong>)</span>
                      <span class="font-semibold">${formatFCFA(i.price * i.qty)}</span>
                    </div>
                  `).join('')}
                </div>

                <div class="md:col-span-2 flex flex-col justify-center md:items-end border-t md:border-t-0 pt-2 md:pt-0">
                  <span class="text-[11px] text-gray-400 uppercase font-bold">Total</span>
                  <span class="font-display font-extrabold text-lg text-gray-900">${formatFCFA(order.total)}</span>
                </div>
              </div>
            </div>
          `).join('')}
        </div>
      `;
    }

    // =========================================================================
    // 7. MODALES & TIROIRS
    // =========================================================================
    function renderModals() {
      const container = document.getElementById('modal-container');
      let html = '';

      // A. MODALE DÉTAIL D'UN ARTICLE
      if (state.selectedProduct) {
        const p = state.selectedProduct;
        html += `
          <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm fade-in" onclick="if(event.target===this) closeProductModal()">
            <div class="bg-white rounded-[2rem] max-w-3xl w-full overflow-hidden shadow-2xl grid grid-cols-1 md:grid-cols-2 relative max-h-[92vh] overflow-y-auto">
              <button onclick="closeProductModal()" class="absolute top-4 right-4 z-10 w-10 h-10 rounded-full bg-white/90 hover:bg-gray-100 text-gray-900 flex items-center justify-center shadow">
                ${ICONS.close('w-5 h-5')}
              </button>

              <div class="bg-gray-100 aspect-square md:aspect-auto md:h-full relative">
                <img src="${p.image}" alt="${p.name}"
                  onerror="this.src='https://placehold.co/600x700/F3F4F6/111827?text=D-shop'"
                  class="w-full h-full object-cover">
                ${p.badge ? `<span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold bg-orange-500 text-white shadow">${p.badge}</span>` : ''}
              </div>

              <div class="p-6 sm:p-8 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                  <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-orange-500">${p.category}</span>
                    <h2 class="font-display font-extrabold text-2xl text-gray-900 mt-1">${p.name}</h2>
                    <div class="flex items-center gap-3 mt-2">
                      <span class="font-display font-extrabold text-2xl text-gray-900">${formatFCFA(p.price)}</span>
                      <span class="text-xs font-semibold px-2.5 py-1 rounded-full ${p.stock > 0 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600'}">
                        ${p.stock > 0 ? `En stock (${p.stock} dispo)` : 'Rupture de stock'}
                      </span>
                    </div>
                  </div>

                  <p class="text-sm text-gray-600 leading-relaxed">${p.description}</p>

                  <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-2">Choisir votre taille :</label>
                    <div class="flex flex-wrap gap-2">
                      ${p.sizes.map(size => `
                        <button type="button" onclick="state.selectedSize = '${size}'; renderModals();"
                          class="min-w-[46px] px-3.5 py-2 rounded-xl text-sm font-bold border transition-all ${state.selectedSize === size ? 'border-orange-500 bg-orange-500 text-white shadow-sm' : 'border-gray-200 bg-white text-gray-800 hover:border-gray-400'}">
                          ${size}
                        </button>
                      `).join('')}
                    </div>
                  </div>

                  <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-2">Quantité :</label>
                    <div class="inline-flex items-center bg-gray-100 rounded-2xl p-1">
                      <button type="button" onclick="if(state.selectedQty > 1){ state.selectedQty--; renderModals(); }"
                        class="w-9 h-9 rounded-xl bg-white text-gray-800 font-bold flex items-center justify-center shadow-sm hover:bg-gray-50">-</button>
                      <span class="w-12 text-center font-bold text-gray-900">${state.selectedQty}</span>
                      <button type="button" onclick="if(state.selectedQty < ${p.stock}){ state.selectedQty++; renderModals(); }"
                        class="w-9 h-9 rounded-xl bg-white text-gray-800 font-bold flex items-center justify-center shadow-sm hover:bg-gray-50">+</button>
                    </div>
                  </div>
                </div>

                <div class="pt-4 border-t border-gray-100 space-y-2.5">
                  <button onclick="addToCart('${p.id}', state.selectedSize, state.selectedQty, true)"
                    ${p.stock <= 0 ? 'disabled' : ''}
                    class="w-full py-4 rounded-full bg-orange-500 hover:bg-orange-600 disabled:bg-gray-300 text-white font-bold text-sm sm:text-base shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2 transition-all">
                    ${ICONS.bag('w-5 h-5')}
                    <span>Ajouter au panier • ${formatFCFA(p.price * state.selectedQty)}</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        `;
      }

      // B. TIROIR PANIER LATÉRAL
      if (state.isCartOpen) {
        const total = getCartTotal();
        html += `
          <div class="fixed inset-0 z-50 flex justify-end bg-black/50 backdrop-blur-xs" onclick="if(event.target===this){ state.isCartOpen = false; renderModals(); }">
            <div class="bg-white w-full max-w-md h-full flex flex-col justify-between shadow-2xl slide-in-right">
              <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                  <div class="w-10 h-10 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center">
                    ${ICONS.bag('w-5 h-5')}
                  </div>
                  <div>
                    <h2 class="font-display font-extrabold text-lg text-gray-900">Mon Panier D-shop</h2>
                    <p class="text-xs text-gray-500">${getCartCount()} article(s) sélectionné(s)</p>
                  </div>
                </div>
                <button onclick="state.isCartOpen = false; renderModals();" class="p-2 rounded-full hover:bg-gray-100 text-gray-500">
                  ${ICONS.close('w-5 h-5')}
                </button>
              </div>

              <div class="flex-1 overflow-y-auto p-6 space-y-4">
                ${state.cart.length === 0 ? `
                  <div class="text-center py-16">
                    <div class="w-16 h-16 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-4">
                      ${ICONS.cart('w-8 h-8')}
                    </div>
                    <h3 class="font-display font-bold text-gray-900">Votre panier est vide</h3>
                    <p class="text-xs text-gray-500 mt-1 mb-6">Ajoutez des vêtements pour passer votre commande.</p>
                    <button onclick="state.isCartOpen = false; navigateClient('shop');"
                      class="bg-orange-500 text-white font-bold text-xs px-6 py-3 rounded-full">
                      Découvrir la boutique
                    </button>
                  </div>
                ` : state.cart.map((item, idx) => `
                  <div class="flex gap-3.5 bg-gray-50 p-3 rounded-2xl border border-gray-100">
                    <img src="${item.image}" alt="${item.name}" class="w-20 h-24 rounded-xl object-cover bg-white shrink-0">
                    <div class="flex-1 min-w-0 flex flex-col justify-between">
                      <div>
                        <div class="flex justify-between items-start gap-2">
                          <h4 class="font-bold text-sm text-gray-900 line-clamp-1">${item.name}</h4>
                          <button onclick="removeFromCart(${idx})" class="text-gray-400 hover:text-red-500">
                            ${ICONS.trash('w-4 h-4')}
                          </button>
                        </div>
                        <span class="inline-block mt-1 text-[11px] font-bold bg-white border border-gray-200 text-gray-700 px-2 py-0.5 rounded-md">
                          Taille : ${item.size}
                        </span>
                      </div>

                      <div class="flex items-center justify-between mt-2">
                        <div class="inline-flex items-center bg-white border border-gray-200 rounded-lg">
                          <button onclick="updateCartQty(${idx}, -1)" class="px-2.5 py-1 text-xs font-bold text-gray-700 hover:bg-gray-100">-</button>
                          <span class="px-2 text-xs font-bold text-gray-900">${item.qty}</span>
                          <button onclick="updateCartQty(${idx}, 1)" class="px-2.5 py-1 text-xs font-bold text-gray-700 hover:bg-gray-100">+</button>
                        </div>
                        <span class="font-display font-extrabold text-sm text-gray-900">${formatFCFA(item.price * item.qty)}</span>
                      </div>
                    </div>
                  </div>
                `).join('')}
              </div>

              ${state.cart.length > 0 ? `
                <div class="p-6 border-t border-gray-100 bg-gray-50/70 space-y-4">
                  <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-gray-600">Total estimé</span>
                    <span class="font-display font-extrabold text-2xl text-gray-900">${formatFCFA(total)}</span>
                  </div>
                  <button onclick="openCheckoutModal()"
                    class="w-full py-4 rounded-full bg-orange-500 hover:bg-orange-600 text-white font-bold text-base shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2 transition-all">
                    <span>Commander maintenant</span>
                    ${ICONS.arrowRight('w-5 h-5')}
                  </button>
                </div>
              ` : ''}
            </div>
          </div>
        `;
      }

      // C. TUNNEL DE COMMANDE AUTOMATIQUE
      if (state.isCheckoutOpen) {
        const total = getCartTotal();
        html += `
          <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm fade-in" onclick="if(event.target===this){ state.isCheckoutOpen = false; renderModals(); }">
            <div class="bg-white rounded-[2rem] max-w-2xl w-full overflow-hidden shadow-2xl max-h-[92vh] flex flex-col">
              
              <div class="p-6 border-b border-gray-100 flex items-center justify-between bg-gray-50/70">
                <div>
                  <span class="text-[11px] font-bold uppercase tracking-wider text-orange-600">Finalisation rapide</span>
                  <h2 class="font-display font-extrabold text-xl text-gray-900">Valider ma commande D-shop</h2>
                </div>
                <button onclick="state.isCheckoutOpen = false; renderModals();" class="p-2 rounded-full bg-white hover:bg-gray-100 text-gray-600 shadow-xs">
                  ${ICONS.close('w-5 h-5')}
                </button>
              </div>

              <form onsubmit="handleOrderSubmit(event)" class="p-6 overflow-y-auto space-y-6">
                
                <div class="bg-orange-50/70 border border-orange-200/80 rounded-2xl p-4">
                  <div class="flex items-center justify-between mb-2.5">
                    <span class="text-xs font-extrabold text-orange-800 uppercase flex items-center gap-1.5">
                      ${ICONS.lock('w-3.5 h-3.5')} Articles sélectionnés automatiquement
                    </span>
                    <span class="text-xs font-bold text-gray-500">Déjà rempli pour vous</span>
                  </div>
                  <div class="space-y-2">
                    ${state.cart.map(item => `
                      <div class="flex items-center justify-between bg-white px-3 py-2 rounded-xl text-xs sm:text-sm border border-orange-100">
                        <div class="flex items-center gap-2.5">
                          <img src="${item.image}" class="w-9 h-9 rounded-lg object-cover">
                          <div>
                            <p class="font-bold text-gray-900">${item.name}</p>
                            <p class="text-xs text-gray-500">Taille : <strong class="text-gray-800">${item.size}</strong> • Quantité : <strong class="text-gray-800">${item.qty}</strong></p>
                          </div>
                        </div>
                        <span class="font-extrabold text-gray-900">${formatFCFA(item.price * item.qty)}</span>
                      </div>
                    `).join('')}
                  </div>
                  <div class="mt-3 pt-2.5 border-t border-orange-200/60 flex justify-between items-center">
                    <span class="text-xs font-bold text-gray-700">Total à payer :</span>
                    <span class="font-display font-extrabold text-lg text-orange-600">${formatFCFA(total)}</span>
                  </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Nom complet *</label>
                    <input type="text" name="customerName" required placeholder="Ex: Koffi Kouadio"
                      class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                  </div>

                  <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Numéro WhatsApp *</label>
                    <input type="tel" name="whatsapp" required placeholder="Ex: 07 08 09 10 11"
                      class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-bold text-gray-700 mb-1.5">Commune / Quartier de livraison *</label>
                  <select name="commune" required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm bg-white focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                    ${COMMUNES_ABIDJAN.map(c => `<option value="${c}">${c}</option>`).join('')}
                  </select>
                </div>

                <div>
                  <label class="block text-xs font-bold text-gray-700 mb-2">Mode de paiement *</label>
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="relative flex items-center gap-3 p-4 rounded-2xl border-2 border-gray-200 cursor-pointer hover:border-orange-400 has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50/40 transition-all">
                      <input type="radio" name="paymentMethod" value="Je paie à la livraison" checked class="w-4 h-4 accent-orange-500">
                      <div>
                        <p class="font-bold text-sm text-gray-900">Je paie à la livraison</p>
                        <p class="text-[11px] text-gray-500">En espèces à la réception du colis</p>
                      </div>
                    </label>

                    <label class="relative flex items-center gap-3 p-4 rounded-2xl border-2 border-gray-200 cursor-pointer hover:border-sky-400 has-[:checked]:border-[#1DC4FF] has-[:checked]:bg-sky-50/40 transition-all">
                      <input type="radio" name="paymentMethod" value="Je paie par Wave" class="w-4 h-4 accent-[#1DC4FF]">
                      <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-[#1DC4FF] text-white font-extrabold text-xs flex items-center justify-center shrink-0">W</span>
                        <div>
                          <p class="font-bold text-sm text-gray-900">Je paie par Wave</p>
                          <p class="text-[11px] text-gray-500">Transfert mobile instantané</p>
                        </div>
                      </div>
                    </label>
                  </div>
                </div>

                <button type="submit"
                  class="w-full py-4 rounded-full bg-orange-500 hover:bg-orange-600 text-white font-extrabold text-base shadow-lg shadow-orange-500/30 flex items-center justify-center gap-2 transition-all">
                  ${ICONS.checkCircle('w-5 h-5')}
                  <span>Valider la commande (${formatFCFA(total)})</span>
                </button>
              </form>
            </div>
          </div>
        `;
      }

      // D. MODALE WHATSAPP
      if (state.whatsappPreviewOrder) {
        const order = state.whatsappPreviewOrder;
        const waText = buildWhatsAppMessageText(order);
        const encodedWa = encodeURIComponent(waText);

        html += `
          <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm fade-in" onclick="if(event.target===this){ state.whatsappPreviewOrder = null; renderModals(); }">
            <div class="bg-white rounded-[2rem] max-w-md w-full overflow-hidden shadow-2xl">
              <div class="bg-[#075E54] text-white p-5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full bg-[#25D366] flex items-center justify-center text-white">
                    ${ICONS.whatsapp('w-6 h-6')}
                  </div>
                  <div>
                    <h3 class="font-bold text-sm">Notification WhatsApp Admin</h3>
                    <p class="text-[11px] text-emerald-200">Reçue instantanément par D-shop</p>
                  </div>
                </div>
                <button onclick="state.whatsappPreviewOrder = null; renderModals();" class="p-1.5 rounded-full hover:bg-white/10 text-white">
                  ${ICONS.close('w-5 h-5')}
                </button>
              </div>

              <div class="p-5 bg-[#ECE5DD]">
                <div class="bg-white rounded-2xl rounded-tl-none p-4 shadow-sm text-xs sm:text-sm text-gray-800 whitespace-pre-line font-sans leading-relaxed border border-gray-200/60">
${waText}
                </div>
                <p class="text-[10px] text-gray-500 text-right mt-1.5">Reçu à l'instant ✓✓</p>
              </div>

              <div class="p-4 bg-white flex flex-col sm:flex-row gap-2.5">
                <a href="https://wa.me/?text=${encodedWa}" target="_blank" rel="noopener"
                  class="flex-1 py-2.5 px-4 rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-xs text-center flex items-center justify-center gap-1.5">
                  ${ICONS.whatsapp('w-4 h-4')} Ouvrir dans WhatsApp
                </a>
                <button onclick="state.whatsappPreviewOrder = null; renderModals();"
                  class="py-2.5 px-5 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-xs">
                  Fermer
                </button>
              </div>
            </div>
          </div>
        `;
      }

      // E. MODALE ADMIN : AJOUTER / MODIFIER UN ARTICLE
      if (state.editingProduct) {
        const ep = state.editingProduct;
        const isEdit = Boolean(ep.id);
        const allSizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '4 ans', '6 ans', '8 ans', '10 ans'];

        html += `
          <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm fade-in" onclick="if(event.target===this){ state.editingProduct = null; renderModals(); }">
            <div class="bg-white rounded-[2rem] max-w-xl w-full overflow-hidden shadow-2xl max-h-[92vh] flex flex-col">
              <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-display font-extrabold text-xl text-gray-900">
                  ${isEdit ? 'Modifier l’article' : 'Ajouter un nouvel habit'}
                </h2>
                <button onclick="state.editingProduct = null; renderModals();" class="p-2 rounded-full hover:bg-gray-100">
                  ${ICONS.close('w-5 h-5')}
                </button>
              </div>

              <form onsubmit="saveProductForm(event)" class="p-6 overflow-y-auto space-y-4">
                <div>
                  <label class="block text-xs font-bold text-gray-700 mb-1">Nom du vêtement *</label>
                  <input type="text" name="name" required value="${ep.name || ''}" placeholder="Ex: Robe Wax Moderne Chic"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-orange-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                  <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Catégorie *</label>
                    <select name="category" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm bg-white">
                      ${['Femmes', 'Hommes', 'Enfants'].map(c => `<option value="${c}" ${ep.category === c ? 'selected' : ''}>${c}</option>`).join('')}
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Prix (FCFA) *</label>
                    <input type="number" name="price" required min="500" step="500" value="${ep.price || 15000}"
                      class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm">
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Stock disponible *</label>
                    <input type="number" name="stock" required min="0" value="${ep.stock ?? 10}"
                      class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm">
                  </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Badge marketing</label>
                    <select name="badge" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm bg-white">
                      <option value="Nouveau" ${ep.badge === 'Nouveau' ? 'selected' : ''}>Nouveau</option>
                      <option value="Meilleure vente" ${ep.badge === 'Meilleure vente' ? 'selected' : ''}>Meilleure vente</option>
                      <option value="" ${!ep.badge ? 'selected' : ''}>Aucun badge</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Image rapide</label>
                    <select onchange="this.form.image.value = this.value" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm bg-white">
                      ${PRESET_IMAGES.map(img => `<option value="${img.url}" ${ep.image === img.url ? 'selected' : ''}>${img.label}</option>`).join('')}
                    </select>
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-bold text-gray-700 mb-1">URL de la photo *</label>
                  <input type="url" name="image" required value="${ep.image || PRESET_IMAGES[0].url}"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>

                <div>
                  <label class="block text-xs font-bold text-gray-700 mb-1.5">Tailles disponibles</label>
                  <div class="flex flex-wrap gap-2">
                    ${allSizes.map(sz => `
                      <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-gray-200 text-xs font-bold cursor-pointer has-[:checked]:bg-orange-500 has-[:checked]:text-white has-[:checked]:border-orange-500">
                        <input type="checkbox" name="sizes" value="${sz}" ${(ep.sizes || []).includes(sz) ? 'checked' : ''} class="hidden">
                        <span>${sz}</span>
                      </label>
                    `).join('')}
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-bold text-gray-700 mb-1">Description</label>
                  <textarea name="description" rows="2" placeholder="Décrivez la coupe, la matière..."
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">${ep.description || ''}</textarea>
                </div>

                <div class="pt-3 flex justify-end gap-2">
                  <button type="button" onclick="state.editingProduct = null; renderModals();"
                    class="px-5 py-2.5 rounded-full bg-gray-100 text-gray-700 font-bold text-sm">Annuler</button>
                  <button type="submit"
                    class="px-6 py-2.5 rounded-full bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md">
                    ${isEdit ? 'Enregistrer les modifications' : 'Publier l’article'}
                  </button>
                </div>
              </form>
            </div>
          </div>
        `;
      }

      container.innerHTML = html;
    }

    // =========================================================================
    // 8. RENDU GLOBAL
    // =========================================================================
    function render() {
      const app = document.getElementById('app');
      let content = renderTopSwitcherBar();

      if (state.mode === 'client') {
        content += renderClientNavbar();
        if (state.clientPage === 'home') {
          content += renderClientHome();
        } else if (state.clientPage === 'order-success') {
          content += renderClientOrderSuccess();
        } else {
          content += renderClientCatalog();
        }
        content += renderClientFooter();
      } else {
        content += renderAdminView();
      }

      app.innerHTML = content;
      renderModals();
    }

    window.addEventListener('DOMContentLoaded', render);
  </script>
</body>
</html>
