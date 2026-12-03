<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Client;
use App\Models\Commande;
use App\Models\LigneCommande;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Articles de démonstration
        $articles = [
            [
                'nom' => 'Robe Midi Satinée Éclat Corail',
                'categorie' => 'femmes',
                'prix' => 18500,
                'tailles' => ['S', 'M', 'L', 'XL'],
                'stock' => 14,
                'photo' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80',
                'description' => 'Une robe fluide et lumineuse taillée dans un tissu satiné respirant, idéale pour les sorties élégantes à Abidjan.',
                'meilleure_vente' => true
            ],
            [
                'nom' => 'Ensemble Chemise & Pantalon Lin Urbain',
                'categorie' => 'hommes',
                'prix' => 25000,
                'tailles' => ['M', 'L', 'XL', 'XXL'],
                'stock' => 9,
                'photo' => 'https://images.unsplash.com/photo-1516826957135-700dedea698c?auto=format&fit=crop&w=800&q=80',
                'description' => 'Ensemble deux pièces en coton et lin léger. Coupe moderne décontractée offrant un confort maximal toute la journée.',
                'meilleure_vente' => true
            ],
            [
                'nom' => 'Veste Denim Streetwear D-Edition',
                'categorie' => 'femmes',
                'prix' => 22000,
                'tailles' => ['S', 'M', 'L'],
                'stock' => 7,
                'photo' => 'https://images.unsplash.com/photo-1551537482-f2075a1d41f2?auto=format&fit=crop&w=800&q=80',
                'description' => 'Veste en jean coupe légèrement oversize avec finitions soignées et boutons métalliques robustes.',
                'meilleure_vente' => false
            ],
            [
                'nom' => 'T-Shirt Essentiel Coton Bio 240g',
                'categorie' => 'hommes',
                'prix' => 9500,
                'tailles' => ['S', 'M', 'L', 'XL'],
                'stock' => 28,
                'photo' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=80',
                'description' => 'T-shirt épais 100% coton peigné ultra-doux. Ne se déforme pas au lavage et garde son éclat au fil du temps.',
                'meilleure_vente' => false
            ],
            [
                'nom' => 'Ensemble Salopette & T-Shirt Junior',
                'categorie' => 'enfants',
                'prix' => 13500,
                'tailles' => ['4 ans', '6 ans', '8 ans', '10 ans'],
                'stock' => 16,
                'photo' => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=800&q=80',
                'description' => 'Tenue complète résistante et ultra-confortable pour les enfants actifs.',
                'meilleure_vente' => false
            ],
            [
                'nom' => 'Chemise Manches Courtes Imprimé Tropical',
                'categorie' => 'hommes',
                'prix' => 14000,
                'tailles' => ['S', 'M', 'L', 'XL'],
                'stock' => 19,
                'photo' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=800&q=80',
                'description' => 'Chemise casual chic à col cubain. Tissu léger anti-transpiration parfait pour le climat tropical.',
                'meilleure_vente' => true
            ],
            [
                'nom' => 'Ensemble Tailleur Chic Blazer & Pantalon',
                'categorie' => 'femmes',
                'prix' => 34000,
                'tailles' => ['S', 'M', 'L', 'XL'],
                'stock' => 6,
                'photo' => 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=800&q=80',
                'description' => 'Tailleur deux pièces coupe cintrée élégante pour le bureau ou événements.',
                'meilleure_vente' => true
            ],
            [
                'nom' => 'Robe Princesse Coton Brodé Enfant',
                'categorie' => 'enfants',
                'prix' => 12000,
                'tailles' => ['2 ans', '4 ans', '6 ans', '8 ans'],
                'stock' => 12,
                'photo' => 'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?auto=format&fit=crop&w=800&q=80',
                'description' => 'Jolie robe légère avec broderies fines et doublure en coton doux pour un confort absolu.',
                'meilleure_vente' => false
            ]
        ];

        $createdArticles = [];
        foreach ($articles as $art) {
            $createdArticles[] = Article::create($art);
        }

        // 2. Client de démonstration
        $client = Client::create([
            'nom_complet' => 'Awa Koné',
            'whatsapp' => '+225 07 48 92 10 34',
            'commune_quartier' => 'Cocody (Angré 8ème Tranche)'
        ]);

        // 3. Commande de démonstration
        $commande = Commande::create([
            'reference' => 'DS-2026-8492',
            'client_id' => $client->id,
            'montant_total' => 37000,
            'mode_paiement' => 'wave',
            'statut' => 'confirmee'
        ]);

        LigneCommande::create([
            'commande_id' => $commande->id,
            'article_id' => $createdArticles[0]->id,
            'taille' => 'M',
            'quantite' => 2,
            'prix_unitaire' => 18500
        ]);
    }
}
