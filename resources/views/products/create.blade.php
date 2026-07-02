<x-app-layout>

<div style="background:#f0f2f7; padding:32px;">
    <div style="max-width:700px; margin:0 auto;">
        
        <div style="margin-bottom:24px;">
            <div style="font-size:10px; color:#D4AF37; letter-spacing:4px; margin-bottom:6px;">ADMIN — PRODUITS</div>
            <h1 style="color:#0a1628; font-size:22px; font-weight:600; letter-spacing:1px;">AJOUTER UN PRODUIT</h1>
        </div>

        <!-- ZONE UPLOAD IMAGE + IA -->
        <div style="background:linear-gradient(135deg,#667eea,#764ba2); border-radius:8px; padding:24px; margin-bottom:24px; text-align:center;">
            <div style="color:#fff; font-size:11px; letter-spacing:2px; margin-bottom:8px;">🤖 INTELLIGENCE ARTIFICIELLE</div>
            <div style="color:rgba(255,255,255,0.8); font-size:13px; margin-bottom:20px;">Uploadez une photo du produit — l'IA génère automatiquement toutes les informations</div>
            
            <div style="background:rgba(255,255,255,0.15); border:2px dashed rgba(255,255,255,0.4); border-radius:6px; padding:24px; margin-bottom:16px;">
                <i class="ti ti-photo-ai" style="font-size:36px; color:#fff; display:block; margin-bottom:8px;"></i>
                <input type="file" id="ai-image-input" accept="image/*" onchange="previewAndGenerate(this)"
                       style="font-size:12px; color:#fff; cursor:pointer;">
                <p style="color:rgba(255,255,255,0.6); font-size:11px; margin-top:8px;">PNG, JPG — Max 2MB</p>
            </div>

            <div id="ai-preview" style="display:none; margin-bottom:16px;">
                <img id="preview-img" style="max-height:150px; border-radius:6px; border:2px solid rgba(255,255,255,0.4);">
            </div>

            <div id="ai-loading" style="display:none; color:#fff; font-size:13px;">
                <i class="ti ti-loader"></i> L'IA analyse votre image...
            </div>
            <div id="ai-success" style="display:none; background:rgba(255,255,255,0.2); border-radius:6px; padding:10px; color:#fff; font-size:12px;">
                ✓ Informations générées ! Vérifiez et complétez le formulaire ci-dessous.
            </div>
            <div id="ai-error" style="display:none; background:rgba(255,0,0,0.2); border-radius:6px; padding:10px; color:#fff; font-size:12px;"></div>
        </div>

        <div style="background:#fff; border:1px solid #e8eaf0; border-radius:6px; padding:32px;">
            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- NOM -->
                <div style="margin-bottom:20px;">
                    <label style="display:block; color:#0a1628; font-size:10px; font-weight:600; letter-spacing:2px; margin-bottom:8px;">NOM DU PRODUIT</label>
                    <input type="text" name="name" id="product-name" value="{{ old('name') }}"
                           style="width:100%; background:#f8f9fc; border:1px solid #e8eaf0; color:#0a1628; padding:10px 14px; font-size:13px; outline:none; border-radius:3px;"
                           placeholder="Ex: iPhone 15 Pro">
                    @error('name') <p style="color:#cc4444; font-size:11px; margin-top:4px;">{{ $message }}</p> @enderror
                </div>

                <!-- CATEGORIE -->
                <div style="margin-bottom:20px;">
                    <label style="display:block; color:#0a1628; font-size:10px; font-weight:600; letter-spacing:2px; margin-bottom:8px;">CATÉGORIE</label>
                    <select name="category_id" id="product-category"
                            style="width:100%; background:#f8f9fc; border:1px solid #e8eaf0; color:#0a1628; padding:10px 14px; font-size:13px; outline:none; border-radius:3px;">
                        <option value="">-- Choisir une catégorie --</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id') <p style="color:#cc4444; font-size:11px; margin-top:4px;">{{ $message }}</p> @enderror
                </div>

                <!-- DESCRIPTION -->
                <div style="margin-bottom:20px;">
                    <label style="display:block; color:#0a1628; font-size:10px; font-weight:600; letter-spacing:2px; margin-bottom:8px;">DESCRIPTION</label>
                    <textarea name="description" id="product-description" rows="4"
                              style="width:100%; background:#f8f9fc; border:1px solid #e8eaf0; color:#0a1628; padding:10px 14px; font-size:13px; outline:none; border-radius:3px; resize:vertical;"
                              placeholder="Décrivez le produit...">{{ old('description') }}</textarea>
                    @error('description') <p style="color:#cc4444; font-size:11px; margin-top:4px;">{{ $message }}</p> @enderror
                    
                    <!-- MOTS CLÉS -->
                    <div id="mots-cles" style="display:none; margin-top:8px; background:#f0eeff; border:1px solid #c4b5fd; border-radius:6px; padding:12px;">
                        <div style="font-size:10px; color:#667eea; font-weight:600; letter-spacing:1px; margin-bottom:6px;">🔖 MOTS CLÉS SUGGÉRÉS</div>
                        <div id="mots-cles-text" style="font-size:12px; color:#4c3d8f;"></div>
                    </div>
                </div>

                <!-- PRIX ET STOCK -->
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:20px;">
                    <div>
                        <label style="display:block; color:#0a1628; font-size:10px; font-weight:600; letter-spacing:2px; margin-bottom:8px;">PRIX SUGGÉRÉ (MAD)</label>
                        <input type="number" name="price" id="product-price" step="0.01" value="{{ old('price') }}"
                               style="width:100%; background:#f8f9fc; border:1px solid #e8eaf0; color:#0a1628; padding:10px 14px; font-size:13px; outline:none; border-radius:3px;"
                               placeholder="0.00">
                        @error('price') <p style="color:#cc4444; font-size:11px; margin-top:4px;">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label style="display:block; color:#0a1628; font-size:10px; font-weight:600; letter-spacing:2px; margin-bottom:8px;">STOCK</label>
                        <input type="number" name="stock" value="{{ old('stock') }}"
                               style="width:100%; background:#f8f9fc; border:1px solid #e8eaf0; color:#0a1628; padding:10px 14px; font-size:13px; outline:none; border-radius:3px;"
                               placeholder="0">
                        @error('stock') <p style="color:#cc4444; font-size:11px; margin-top:4px;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- IMAGE FINALE -->
                <div style="margin-bottom:28px;">
                    <label style="display:block; color:#0a1628; font-size:10px; font-weight:600; letter-spacing:2px; margin-bottom:8px;">IMAGE DU PRODUIT</label>
                    <div style="background:#f8f9fc; border:2px dashed #e8eaf0; border-radius:3px; padding:20px; text-align:center;">
                        <i class="ti ti-photo-up" style="font-size:28px; color:#ccc; display:block; margin-bottom:8px;"></i>
                        <input type="file" name="image" id="product-image" accept="image/*" style="font-size:12px; color:#888;">
                        <p style="color:#bbb; font-size:11px; margin-top:6px;">PNG, JPG — Max 2MB</p>
                    </div>
                    @error('image') <p style="color:#cc4444; font-size:11px; margin-top:4px;">{{ $message }}</p> @enderror
                </div>

                <!-- BOUTONS -->
                <div style="display:flex; gap:12px;">
                    <button type="submit"
                            style="background:#0a1628; color:#D4AF37; border:none; padding:12px 28px; font-size:11px; font-weight:600; letter-spacing:2px; cursor:pointer; border-radius:3px;">
                        + AJOUTER LE PRODUIT
                    </button>
                    <a href="{{ route('products.index') }}"
                       style="background:#f8f9fc; color:#0a1628; border:1px solid #e8eaf0; padding:12px 28px; font-size:11px; font-weight:600; letter-spacing:2px; border-radius:3px;">
                        ANNULER
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
function previewAndGenerate(input) {
    if(!input.files || !input.files[0]) return;

    const file = input.files[0];
    
    // Preview
    const reader = new FileReader();
    reader.onload = (e) => {
        document.getElementById('preview-img').src = e.target.result;
        document.getElementById('ai-preview').style.display = 'block';
    };
    reader.readAsDataURL(file);

    // Copier l'image vers le champ image du formulaire
    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('product-image').files = dt.files;

    // Appel IA
    document.getElementById('ai-loading').style.display = 'block';
    document.getElementById('ai-success').style.display = 'none';
    document.getElementById('ai-error').style.display = 'none';

    const formData = new FormData();
    formData.append('image', file);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

    fetch('{{ route('ai.from-image') }}', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('ai-loading').style.display = 'none';
        
        if(data.success) {
            const d = data.data;

            if(d.nom) document.getElementById('product-name').value = d.nom;
            if(d.description) document.getElementById('product-description').value = d.description;
            if(d.prix_suggere) document.getElementById('product-price').value = d.prix_suggere;

            // Catégorie
            if(d.categorie) {
                const select = document.getElementById('product-category');
                for(let i = 0; i < select.options.length; i++) {
                    if(select.options[i].text.toLowerCase().includes(d.categorie.toLowerCase())) {
                        select.selectedIndex = i;
                        break;
                    }
                }
            }

            // Mots clés
            if(d.mots_cles) {
                document.getElementById('mots-cles').style.display = 'block';
                document.getElementById('mots-cles-text').textContent = d.mots_cles;
            }

            document.getElementById('ai-success').style.display = 'block';
        } else {
            document.getElementById('ai-error').style.display = 'block';
            document.getElementById('ai-error').textContent = '✗ ' + (data.message || 'Erreur IA');
        }
    })
    .catch(() => {
        document.getElementById('ai-loading').style.display = 'none';
        document.getElementById('ai-error').style.display = 'block';
        document.getElementById('ai-error').textContent = '✗ Erreur de connexion';
    });
}
</script>

</x-app-layout>