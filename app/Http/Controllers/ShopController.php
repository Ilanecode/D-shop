<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Client;
use App\Models\Commande;
use App\Models\LigneCommande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    // Page d'accueil avec bannières, catégories, nouveautés et meilleures ventes
    public function index(Request $request)
    {
        $nouveautes = Article::where('meilleure_vente', false)->latest()->take(8)->get();
        if ($nouveautes->isEmpty()) {
            $nouveautes = Article::latest()->take(8)->get();
        }

        $meilleuresVentes = Article::where('meilleure_vente', true)->take(8)->get();
        if ($meilleuresVentes->isEmpty()) {
            $meilleuresVentes = Article::take(8)->get();
        }

        return view('shop.index', compact('nouveautes', 'meilleuresVentes'));
    }

    // Boutique / Catalogue complet avec filtres
    public function catalogue(Request $request)
    {
        $query = Article::query();

        // Filtre Catégorie
        if ($request->filled('categorie') && strtolower($request->categorie) !== 'tout') {
            $query->where('categorie', strtolower($request->categorie));
        }

        // Filtre Nouveautés / Meilleures Ventes
        if ($request->has('meilleures_ventes')) {
            $query->where('meilleure_vente', true);
        }

        // Filtre Prix / Budget
        if ($request->filled('prix_max')) {
            $query->where('prix', '<=', (int) $request->prix_max);
        } elseif ($request->filled('prix')) {
            if ($request->prix === 'under15k') {
                $query->where('prix', '<', 15000);
            } elseif ($request->prix === '15kto30k') {
                $query->whereBetween('prix', [15000, 30000]);
            } elseif ($request->prix === 'over30k') {
                $query->where('prix', '>', 30000);
            }
        }

        // Recherche (nom, description, catégorie)
        $search = $request->q ?? $request->search;
        if (is_string($search) && trim($search) !== '') {
            $escaped = addcslashes(Str::limit(trim($search), 100, ''), '%_\\');
            $query->where(function ($q) use ($escaped) {
                $q->where('nom', 'like', "%{$escaped}%")
                  ->orWhere('description', 'like', "%{$escaped}%")
                  ->orWhere('categorie', 'like', "%{$escaped}%");
            });
        }

        // Tri
        if ($request->sort === 'prix_asc' || $request->sort === 'price-asc') {
            $query->orderBy('prix', 'asc');
        } elseif ($request->sort === 'prix_desc' || $request->sort === 'price-desc') {
            $query->orderBy('prix', 'desc');
        } else {
            $query->latest();
        }

        $articles = $query->paginate(12)->withQueryString();

        return view('shop.catalogue', compact('articles'));
    }

    // Détail d'un article
    public function show(Article $article)
    {
        $similaires = Article::where('categorie', $article->categorie)
            ->where('id', '!=', $article->id)
            ->take(4)
            ->get();

        return view('shop.show', compact('article', 'similaires'));
    }

    // Traitement de la commande : tout est enregistré, ou rien du tout
    public function commander(Request $request)
    {
        $data = $request->validate([
            'nom_complet'      => 'required|string|max:255',
            'whatsapp'         => ['required', 'string', 'max:30', 'regex:/^[0-9+\s().-]{8,25}$/'],
            'commune_quartier' => 'required|string|max:255',
            'mode_paiement'    => 'required|in:livraison,wave',
            'panier'           => 'required|json',
        ]);

        $panierItems = json_decode($data['panier'], true);

        if (! is_array($panierItems) || empty($panierItems)) {
            return back()->with('error', 'Votre panier est vide.');
        }

        if (count($panierItems) > 30) {
            return back()->with('error', 'Votre panier contient trop de lignes différentes (maximum 30).');
        }

        try {
            $commande = DB::transaction(function () use ($data, $panierItems) {

                // 1. Client (trouvé par son numéro WhatsApp, sinon créé)
                $client = Client::firstOrCreate(
                    ['whatsapp' => $data['whatsapp']],
                    [
                        'nom_complet'      => $data['nom_complet'],
                        'commune_quartier' => $data['commune_quartier'],
                    ]
                );
                $client->update([
                    'nom_complet'      => $data['nom_complet'],
                    'commune_quartier' => $data['commune_quartier'],
                ]);

                // 2. Lignes : stock vérifié et verrouillé article par article
                $montantTotal = 0;
                $lignes = [];

                foreach ($panierItems as $item) {
                    if (! is_array($item)) {
                        throw new \RuntimeException("Format du panier invalide.");
                    }

                    $articleId = filter_var($item['article_id'] ?? null, FILTER_VALIDATE_INT);
                    $article = $articleId ? Article::lockForUpdate()->find($articleId) : null;

                    if (! $article) {
                        throw new \RuntimeException("Un article de votre panier n'est plus disponible.");
                    }

                    $taille = isset($item['taille']) && is_string($item['taille'])
                        ? trim($item['taille'])
                        : 'Standard';

                    if ($taille === '' || mb_strlen($taille) > 30) {
                        throw new \RuntimeException("La taille indiquée pour « {$article->nom} » est invalide.");
                    }

                    if (is_array($article->tailles) && ! empty($article->tailles) && ! in_array($taille, $article->tailles, true)) {
                        throw new \RuntimeException("La taille « {$taille} » n'est pas disponible pour « {$article->nom} ».");
                    }

                    $qty = min(20, max(1, (int) ($item['quantite'] ?? 1)));

                    if ($article->stock < $qty) {
                        throw new \RuntimeException(
                            "Stock insuffisant pour « {$article->nom} » (reste {$article->stock})."
                        );
                    }

                    $article->decrement('stock', $qty);
                    $montantTotal += $article->prix * $qty;

                    $lignes[] = [
                        'article_id'    => $article->id,
                        'taille'        => $taille,
                        'quantite'      => $qty,
                        'prix_unitaire' => $article->prix,
                    ];
                }

                // 3. Référence unique
                do {
                    $reference = 'DS-' . date('Y') . '-' . strtoupper(Str::random(5));
                } while (Commande::where('reference', $reference)->exists());

                // 4. Commande + lignes
                $commande = Commande::create([
                    'reference'     => $reference,
                    'client_id'     => $client->id,
                    'montant_total' => $montantTotal,
                    'mode_paiement' => $data['mode_paiement'],
                    'statut'        => 'en_attente',
                ]);

                foreach ($lignes as $ligne) {
                    LigneCommande::create($ligne + ['commande_id' => $commande->id]);
                }

                return $commande;
            });
        } catch (\RuntimeException $e) {
            // Tout est annulé (stock compris) et le client voit le message
            return back()->withInput()->with('error', $e->getMessage());
        }

        $authorizedOrders = session('authorized_orders', []);
        $authorizedOrders[] = $commande->id;
        session(['authorized_orders' => array_slice($authorizedOrders, -20)]);

        return redirect()->to(URL::signedRoute('shop.confirmation', ['commande' => $commande->id]));
    }

    // Page de confirmation client (protégée par signature ou session)
    public function confirmation(Request $request, Commande $commande)
    {
        if (! $request->hasValidSignature() && ! in_array($commande->id, session('authorized_orders', []), true)) {
            abort(403, 'Accès non autorisé à cette commande.');
        }

        $commande->load(['client', 'lignes.article']);
        return view('shop.confirmation', compact('commande'));
    }
}