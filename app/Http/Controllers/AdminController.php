<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Client;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // Tableau de bord
    public function dashboard()
    {
        $today = now()->today();

        $ventesAujourdhui = Commande::whereDate('created_at', $today)
            ->where('statut', '!=', 'annulee')
            ->sum('montant_total');

        // Même règle que les ventes : les commandes annulées ne comptent pas
        $commandesAujourdhui = Commande::whereDate('created_at', $today)
            ->where('statut', '!=', 'annulee')
            ->count();

        $commandesEnAttente = Commande::where('statut', 'en_attente')->count();
        $totalArticles = Article::count();
        $totalStock = Article::sum('stock') ?? 0;

        // Articles dont il reste moins de 5 pièces
        $articlesStockBas = Article::where('stock', '<', 5)->orderBy('stock')->get();

        $dernieresCommandes = Commande::with(['client', 'lignes.article'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'ventesAujourdhui',
            'commandesAujourdhui',
            'commandesEnAttente',
            'totalArticles',
            'totalStock',
            'articlesStockBas',
            'dernieresCommandes'
        ));
    }

    // Gestion des articles
    public function articles()
    {
        $articles = Article::latest()->paginate(16);
        return view('admin.articles.index', compact('articles'));
    }

    public function storeArticle(Request $request)
    {
        $this->validateArticleRequest($request);

        $tailles = $this->parseTailles($request->tailles);
        $photoUrl = $request->filled('photo') ? trim((string) $request->photo) : null;

        if ($request->hasFile('photo_file')) {
            $photoUrl = $this->storeUploadedPhoto($request->file('photo_file'));
        }

        if (empty($photoUrl)) {
            $photoUrl = 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80';
        }

        Article::create([
            'nom' => $request->nom,
            'categorie' => strtolower($request->categorie),
            'prix' => $request->prix,
            'stock' => $request->stock,
            'photo' => $photoUrl,
            'description' => $request->description,
            'tailles' => $tailles,
            'meilleure_vente' => $request->boolean('meilleure_vente')
        ]);

        return back()->with('success', 'Habit "' . $request->nom . '" ajouté avec succès au catalogue !');
    }

    public function updateArticle(Request $request, Article $article)
    {
        $this->validateArticleRequest($request);

        $tailles = $this->parseTailles($request->tailles);
        $photoUrl = $article->photo;

        if ($request->hasFile('photo_file')) {
            $this->deleteLocalPhoto($article->photo);
            $photoUrl = $this->storeUploadedPhoto($request->file('photo_file'));
        } elseif ($request->filled('photo')) {
            $newPhoto = trim((string) $request->photo);
            if ($newPhoto !== $article->photo) {
                $this->deleteLocalPhoto($article->photo);
            }
            $photoUrl = $newPhoto;
        }

        $article->update([
            'nom' => $request->nom,
            'categorie' => strtolower($request->categorie),
            'prix' => $request->prix,
            'stock' => $request->stock,
            'photo' => $photoUrl,
            'description' => $request->description,
            'tailles' => $tailles,
            'meilleure_vente' => $request->boolean('meilleure_vente')
        ]);

        return back()->with('success', 'Habit "' . $article->nom . '" mis à jour avec succès !');
    }

    public function deleteArticle(Article $article)
    {
        $this->deleteLocalPhoto($article->photo);
        $article->delete();
        return back()->with('success', 'Article supprimé avec succès !');
    }

    // Gestion des commandes
    public function commandes(Request $request)
    {
        $commandes = Commande::with(['client', 'lignes.article'])
            ->when($request->filled('statut'), fn ($q) => $q->where('statut', $request->statut))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = addcslashes(Str::limit(trim((string) $request->q), 100, ''), '%_\\');
                $q->where(function ($q) use ($s) {
                    $q->where('reference', 'like', "%{$s}%")
                      ->orWhereHas('client', function ($c) use ($s) {
                          $c->where('nom_complet', 'like', "%{$s}%")
                            ->orWhere('whatsapp', 'like', "%{$s}%");
                      });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.commandes.index', compact('commandes'));
    }

    public function updateCommandeStatut(Request $request, Commande $commande)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,confirmee,en_livraison,livree,annulee'
        ]);

        $updated = DB::transaction(function () use ($request, $commande) {
            $locked = Commande::lockForUpdate()->findOrFail($commande->id);

            // Une commande annulée a déjà rendu son stock : on ne la réactive pas
            if ($locked->statut === 'annulee' && $request->statut !== 'annulee') {
                return false;
            }

            // Annulation : les pièces retournent en stock
            if ($request->statut === 'annulee' && $locked->statut !== 'annulee') {
                $locked->load('lignes');
                foreach ($locked->lignes as $ligne) {
                    if ($ligne->article_id) {
                        Article::where('id', $ligne->article_id)
                            ->lockForUpdate()
                            ->increment('stock', $ligne->quantite);
                    }
                }
            }

            $locked->update(['statut' => $request->statut]);
            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Une commande annulée ne peut pas être réactivée.');
        }

        return back()->with('success', "Statut de la commande {$commande->reference} mis à jour !");
    }

    public function deleteCommande(Commande $commande)
    {
        $reference = $commande->reference;

        DB::transaction(function () use ($commande) {
            $locked = Commande::lockForUpdate()->findOrFail($commande->id);

            // Si la commande n'est ni annulée ni livrée, on remet les articles en stock avant suppression
            if (! in_array($locked->statut, ['annulee', 'livree'], true)) {
                $locked->load('lignes');
                foreach ($locked->lignes as $ligne) {
                    if ($ligne->article_id) {
                        Article::where('id', $ligne->article_id)
                            ->lockForUpdate()
                            ->increment('stock', $ligne->quantite);
                    }
                }
            }

            $locked->lignes()->delete();
            $locked->delete();
        });

        return back()->with('success', "Commande {$reference} supprimée avec succès !");
    }

    private function validateArticleRequest(Request $request): void
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'categorie' => 'required|in:femmes,hommes,enfants',
            'prix' => 'required|numeric|min:0|max:100000000',
            'stock' => 'required|integer|min:0|max:100000',
            'photo' => [
                'nullable',
                'string',
                'max:1000',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $url = trim((string) $value);
                    if ($url === '') {
                        return;
                    }
                    $isLocalUpload = str_starts_with($url, '/uploads/articles/') && ! str_contains($url, '..');
                    $parsed = filter_var($url, FILTER_VALIDATE_URL) ? parse_url($url) : false;
                    $isHttpUrl = is_array($parsed) && in_array(strtolower($parsed['scheme'] ?? ''), ['http', 'https'], true);

                    if (! $isLocalUpload && ! $isHttpUrl) {
                        $fail('L\'URL de la photo doit commencer par https://, http:// ou /uploads/articles/.');
                    }
                },
            ],
            'photo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'description' => 'nullable|string|max:5000',
            'tailles' => 'required|max:255',
        ]);
    }

    private function parseTailles(mixed $raw): array
    {
        $items = is_array($raw) ? $raw : explode(',', (string) $raw);
        $tailles = [];

        foreach ($items as $t) {
            $clean = trim((string) $t);
            if ($clean !== '') {
                $tailles[] = Str::limit($clean, 30, '');
            }
        }

        return empty($tailles) ? ['Standard'] : array_values(array_unique($tailles));
    }

    private function storeUploadedPhoto(\Illuminate\Http\UploadedFile $file): string
    {
        $filename = 'habit_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $file->extension();
        $file->move(public_path('uploads/articles'), $filename);
        return '/uploads/articles/' . $filename;
    }

    private function deleteLocalPhoto(?string $photoUrl): void
    {
        if (! $photoUrl || ! str_starts_with($photoUrl, '/uploads/articles/')) {
            return;
        }

        $baseDir = realpath(public_path('uploads/articles'));
        $target = realpath(public_path(ltrim($photoUrl, '/')));

        if ($baseDir && $target && str_starts_with($target, $baseDir . DIRECTORY_SEPARATOR) && is_file($target)) {
            @unlink($target);
        }
    }

    // Gestion des clients
    public function clients()
    {
        $clients = Client::withCount('commandes')
            ->with(['commandes' => function ($q) {
                $q->latest();
            }])
            ->latest()
            ->paginate(15);

        return view('admin.clients.index', compact('clients'));
    }
}