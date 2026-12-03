@extends('layouts.admin')

@section('title', 'Gestion des Habits D-shop Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
    <div>
        <h1 class="font-display font-black text-2xl sm:text-3xl lg:text-4xl text-gray-900 tracking-tight">Gestion des Habits</h1>
        <p class="text-sm sm:text-base text-gray-500 mt-1">Ajoutez de nouveaux vêtements, ajustez les prix ou gérez le stock disponible</p>
    </div>
    <button onclick="document.getElementById('modal-add-prod').classList.remove('hidden')"
        class="inline-flex items-center gap-2.5 bg-orange-500 hover:bg-orange-600 text-white font-extrabold text-base px-6 py-3.5 rounded-full shadow-lg shadow-orange-500/25 transition-all self-start">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        <span>Ajouter un nouvel habit</span>
    </button>
</div>

<!-- Grille des articles Responsive -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
    @forelse($articles as $prod)
        @php $tailles = is_array($prod->tailles) ? $prod->tailles : json_decode($prod->tailles, true) ?? ['M']; @endphp
        <div class="bg-white rounded-2xl sm:rounded-[2rem] p-4 sm:p-6 border border-gray-100 shadow-soft flex gap-3.5 sm:gap-5 items-center">
            <img src="{{ $prod->photo }}" alt="{{ $prod->nom }}" class="w-20 h-28 sm:w-28 sm:h-36 rounded-xl sm:rounded-2xl object-cover bg-gray-100 shrink-0 shadow-xs">
            <div class="flex-1 min-w-0 space-y-1.5">
                <div class="flex items-center gap-2.5 mb-1">
                    <span class="text-xs font-black uppercase text-orange-600 bg-orange-50 px-2.5 py-0.5 rounded-full border border-orange-100">{{ ucfirst($prod->categorie) }}</span>
                    <span class="text-xs font-bold {{ $prod->stock > 5 ? 'text-green-600' : 'text-red-500' }}">Stock : {{ $prod->stock }} pièces</span>
                </div>
                <h3 class="font-display font-extrabold text-base sm:text-lg text-gray-900 truncate">{{ $prod->nom }}</h3>
                <p class="font-price font-extrabold text-orange-600 text-base sm:text-lg">{{ number_format($prod->prix, 0, ',', ' ') }} FCFA</p>
                
                <div class="flex flex-wrap gap-1.5 pt-1">
                    @foreach($tailles as $t)
                        <span class="text-xs font-bold bg-gray-100 text-gray-700 px-2 py-0.5 rounded-md">{{ $t }}</span>
                    @endforeach
                </div>
                
                <div class="flex items-center gap-2.5 pt-3 border-t border-gray-100">
                    <button onclick='editProduct(@json($prod))' class="text-xs font-extrabold text-gray-700 hover:text-gray-900 px-3.5 py-1.5 rounded-xl bg-gray-100 hover:bg-gray-200 transition-colors">
                        Modifier
                    </button>
                    <form action="{{ route('admin.articles.destroy', $prod) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cet habit du catalogue ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-extrabold text-red-600 hover:text-red-700 px-3.5 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 transition-colors">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-2 bg-white rounded-[2.5rem] p-16 text-center text-gray-400 text-lg">
            Aucun habit enregistré. Cliquez sur "Ajouter un nouvel habit" pour enrichir le catalogue.
        </div>
    @endforelse
</div>

<div class="pt-6">
    {{ $articles->links() }}
</div>

<!-- Modal Ajout Article Compacte & Équilibrée -->
<div id="modal-add-prod" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs hidden flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-5 sm:p-6 shadow-2xl overflow-y-auto max-h-[90vh]">
        <div class="flex items-center justify-between pb-3.5 border-b border-gray-100 mb-4">
            <h3 class="font-display font-bold text-lg sm:text-xl text-gray-900">Ajouter un habit au catalogue</h3>
            <button onclick="document.getElementById('modal-add-prod').classList.add('hidden')" class="p-1.5 rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs font-bold text-gray-700">
            @csrf
            <div>
                <label class="block uppercase tracking-wider mb-1">Nom de l'habit *</label>
                <input type="text" name="nom" required placeholder="Ex: Robe satinée élégante" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-normal focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block uppercase tracking-wider mb-1">Catégorie *</label>
                    <select name="categorie" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-normal bg-white focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                        <option value="femmes">Femmes</option>
                        <option value="hommes">Hommes</option>
                        <option value="enfants">Enfants</option>
                    </select>
                </div>
                <div>
                    <label class="block uppercase tracking-wider mb-1">Prix (FCFA) *</label>
                    <input type="number" name="prix" required placeholder="18500" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-normal focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block uppercase tracking-wider mb-1">Stock disponible *</label>
                    <input type="number" name="stock" required value="10" min="0" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-normal focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                </div>
                <div>
                    <label class="block uppercase tracking-wider mb-1">Tailles disponibles (séparées par virgule) *</label>
                    <input type="text" name="tailles" required value="S, M, L, XL" placeholder="Ex: S, M, L ou 38, 40, 42" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-normal focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                </div>
            </div>

            <div class="space-y-2">
                <label class="block uppercase tracking-wider mb-0.5">Photo de l'article (Fichier OU URL)</label>
                <input type="file" name="photo_file" accept="image/*" class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-xs font-normal bg-gray-50 file:mr-2.5 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-orange-500 file:text-white hover:file:bg-orange-600">
                <input type="url" name="photo" placeholder="Ou coller une URL d'image (ex: https://images.unsplash.com/...)" class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-xs font-normal focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
            </div>

            <div>
                <label class="block uppercase tracking-wider mb-1">Description du vêtement</label>
                <textarea name="description" rows="2.5" placeholder="Matière, coupe, occasion..." class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-normal focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20"></textarea>
            </div>

            <div class="flex items-center gap-2.5 pt-1">
                <input type="checkbox" name="meilleure_vente" id="mv" value="1" class="w-4 h-4 rounded text-orange-500 focus:ring-orange-500 accent-orange-500">
                <label for="mv" class="font-bold text-xs text-gray-800 cursor-pointer">Mettre en avant dans "Meilleures Ventes"</label>
            </div>

            <div class="pt-3 flex gap-2.5">
                <button type="button" onclick="document.getElementById('modal-add-prod').classList.add('hidden')" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-full font-bold text-xs sm:text-sm transition-all">Annuler</button>
                <button type="submit" class="flex-1 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-full font-bold text-xs sm:text-sm shadow-md shadow-orange-500/25 transition-all">Enregistrer l'habit</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Modification Article Compacte & Équilibrée -->
<div id="modal-edit-prod" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs hidden flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-5 sm:p-6 shadow-2xl overflow-y-auto max-h-[90vh]">
        <div class="flex items-center justify-between pb-3.5 border-b border-gray-100 mb-4">
            <h3 class="font-display font-bold text-lg sm:text-xl text-gray-900">Modifier l'habit</h3>
            <button onclick="document.getElementById('modal-edit-prod').classList.add('hidden')" class="p-1.5 rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="form-edit-prod" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs font-bold text-gray-700">
            @csrf
            @method('PUT')
            <div>
                <label class="block uppercase tracking-wider mb-1">Nom de l'habit *</label>
                <input type="text" id="edit-nom" name="nom" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-normal focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block uppercase tracking-wider mb-1">Catégorie *</label>
                    <select id="edit-cat" name="categorie" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-normal bg-white focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                        <option value="femmes">Femmes</option>
                        <option value="hommes">Hommes</option>
                        <option value="enfants">Enfants</option>
                    </select>
                </div>
                <div>
                    <label class="block uppercase tracking-wider mb-1">Prix (FCFA) *</label>
                    <input type="number" id="edit-prix" name="prix" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-normal focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block uppercase tracking-wider mb-1">Stock disponible *</label>
                    <input type="number" id="edit-stock" name="stock" required min="0" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-normal focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                </div>
                <div>
                    <label class="block uppercase tracking-wider mb-1">Tailles (séparées par virgule) *</label>
                    <input type="text" id="edit-tailles" name="tailles" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-normal focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
                </div>
            </div>

            <div class="space-y-2">
                <label class="block uppercase tracking-wider mb-0.5">Modifier la photo (Importer nouveau fichier OU changer l'URL)</label>
                <input type="file" name="photo_file" accept="image/*" class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-xs font-normal bg-gray-50 file:mr-2.5 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-orange-500 file:text-white hover:file:bg-orange-600">
                <input type="url" id="edit-photo" name="photo" placeholder="Ou URL d'image" class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-xs font-normal focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20">
            </div>

            <div>
                <label class="block uppercase tracking-wider mb-1">Description</label>
                <textarea id="edit-desc" name="description" rows="2.5" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm font-normal focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20"></textarea>
            </div>

            <div class="flex items-center gap-2.5 pt-1">
                <input type="checkbox" name="meilleure_vente" id="edit-mv" value="1" class="w-4 h-4 rounded text-orange-500 focus:ring-orange-500 accent-orange-500">
                <label for="edit-mv" class="font-bold text-xs text-gray-800 cursor-pointer">Mettre en avant dans "Meilleures Ventes"</label>
            </div>

            <div class="pt-3 flex gap-2.5">
                <button type="button" onclick="document.getElementById('modal-edit-prod').classList.add('hidden')" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-full font-bold text-xs sm:text-sm transition-all">Annuler</button>
                <button type="submit" class="flex-1 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-full font-bold text-xs sm:text-sm shadow-md shadow-orange-500/25 transition-all">Mettre à jour l'habit</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editProduct(prod) {
        document.getElementById('form-edit-prod').action = '/admin/articles/' + prod.id;
        document.getElementById('edit-nom').value = prod.nom;
        document.getElementById('edit-cat').value = prod.categorie;
        document.getElementById('edit-prix').value = prod.prix;
        document.getElementById('edit-stock').value = prod.stock;
        
        let tailles = prod.tailles;
        if (typeof tailles === 'string') {
            try { tailles = JSON.parse(tailles); } catch(e) {}
        }
        document.getElementById('edit-tailles').value = Array.isArray(tailles) ? tailles.join(', ') : tailles;
        document.getElementById('edit-photo').value = prod.photo;
        document.getElementById('edit-desc').value = prod.description || '';
        document.getElementById('edit-mv').checked = !!prod.meilleure_vente;

        document.getElementById('modal-edit-prod').classList.remove('hidden');
    }
</script>
@endsection