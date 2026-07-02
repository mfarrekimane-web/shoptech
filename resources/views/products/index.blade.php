<x-app-layout>

    @if(session('success'))
    <div style="background:#eaf5ea; border-left:4px solid #2d8a2d; color:#2d8a2d; padding:12px 24px; font-size:13px; letter-spacing:1px;">
        ✓ {{ session('success') }}
    </div>
    @endif

    <!-- HERO -->
    <div style="background:#f8f9fc; padding:40px 32px; border-bottom:1px solid #eee;">
        <div style="font-size:10px; color:#0a1628; letter-spacing:4px; margin-bottom:10px;">NOUVELLE COLLECTION</div>
        <h1 style="color:#0a1628; font-size:28px; font-weight:500; margin-bottom:8px;">Bienvenue sur ShopTech</h1>
        <p style="color:#888; font-size:13px; margin-bottom:20px;">Découvrez nos produits premium au meilleur prix</p>
        <a href="#produits" style="background:#0a1628; color:#D4AF37; padding:10px 24px; font-size:12px; font-weight:500; letter-spacing:2px;">
            DÉCOUVRIR
        </a>
    </div>

    <!-- BARRE CATEGORIES -->
    <div style="background:#fff; border-bottom:1px solid #eee; padding:0 32px; display:flex; gap:4px; overflow-x:auto;">
        <a href="{{ route('products.index') }}" 
           style="display:flex; flex-direction:column; align-items:center; gap:6px; padding:14px 18px; text-decoration:none; border-bottom:2px solid {{ !request('category') ? '#0a1628' : 'transparent' }}; min-width:80px;">
            <div style="width:38px; height:38px; background:{{ !request('category') ? '#0a1628' : '#f5f5f5' }}; border:1px solid {{ !request('category') ? '#0a1628' : '#eee' }}; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                <i class="ti ti-layout-grid" style="font-size:16px; color:{{ !request('category') ? '#D4AF37' : '#bbb' }};"></i>
            </div>
            <span style="font-size:10px; color:{{ !request('category') ? '#0a1628' : '#bbb' }}; letter-spacing:1px; white-space:nowrap;">TOUS</span>
        </a>
        @foreach($categories as $category)
        <a href="{{ route('products.index', ['category' => $category->id]) }}" 
           style="display:flex; flex-direction:column; align-items:center; gap:6px; padding:14px 18px; text-decoration:none; border-bottom:2px solid {{ request('category') == $category->id ? '#0a1628' : 'transparent' }}; min-width:80px;">
            <div style="width:38px; height:38px; background:{{ request('category') == $category->id ? '#0a1628' : '#f5f5f5' }}; border:1px solid {{ request('category') == $category->id ? '#0a1628' : '#eee' }}; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                <i class="ti {{ $category->icon }}" style="font-size:16px; color:{{ request('category') == $category->id ? '#D4AF37' : '#bbb' }};"></i>
            </div>
            <span style="font-size:10px; color:{{ request('category') == $category->id ? '#0a1628' : '#bbb' }}; letter-spacing:1px; white-space:nowrap;">{{ strtoupper($category->name) }}</span>
        </a>
        @endforeach
    </div>

    <!-- SECTION PRODUITS -->
    <div style="background:#f8f9fc; padding:32px;" id="produits">
        
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
            <div>
                <div style="font-size:10px; color:#D4AF37; letter-spacing:3px; margin-bottom:4px;">CATALOGUE</div>
                <div style="color:#0a1628; font-size:18px; font-weight:500;">Nos Produits</div>
            </div>
            @auth
            <a href="{{ route('products.create') }}" 
               style="background:#0a1628; color:#D4AF37; padding:10px 20px; font-size:12px; font-weight:500; letter-spacing:1px;">
                + AJOUTER UN PRODUIT
            </a>
            @endauth
        </div>

        <!-- GRILLE PRODUITS -->
<div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(250px, 1fr)); gap:16px;">            @foreach($products as $product)
            <div style="background:#fff; border:1px solid #eee; overflow:hidden; transition:all 0.2s;"
                 onmouseover="this.style.borderColor='#0a1628'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(10,22,40,0.1)'"
                 onmouseout="this.style.borderColor='#eee'; this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                
                <!-- IMAGE -->
                @if($product->image)
                <img src="{{ Storage::url($product->image) }}" style="width:100%; height:220px; object-fit:cover; border-bottom:1px solid #eee;">
                @else
                <div style="width:100%; height:220px; background:#f8f9fc; border-bottom:1px solid #eee; display:flex; align-items:center; justify-content:center;">
                    <i class="ti ti-package" style="font-size:48px; color:#ddd;"></i>
                </div>
                @endif

                <!-- CONTENU -->
                <div style="padding:14px;">
                    
                    @if($product->category)
                    <div style="font-size:9px; color:#D4AF37; letter-spacing:2px; margin-bottom:6px;">{{ strtoupper($product->category->name) }}</div>
                    @endif
                    
                    <div style="color:#0a1628; font-size:13px; font-weight:500; margin-bottom:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $product->name }}</div>
                    <div style="color:#999; font-size:11px; margin-bottom:10px; height:32px; overflow:hidden;">{{ $product->description }}</div>
                    
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                        <span style="color:#D4AF37; font-size:16px; font-weight:500;">{{ number_format($product->price, 2) }} MAD</span>
                        @if($product->stock > 0)
                        <span style="background:#eaf5ea; color:#2d8a2d; font-size:9px; padding:3px 8px; border:1px solid #c0dfc0;">EN STOCK</span>
                        @else
                        <span style="background:#faeaea; color:#cc4444; font-size:9px; padding:3px 8px; border:1px solid #f0c0c0;">RUPTURE</span>
                        @endif
                    </div>

                    <a href="{{ route('products.show', $product) }}" 
                       style="display:block; text-align:center; background:#0a1628; color:#D4AF37; padding:8px; font-size:11px; font-weight:500; letter-spacing:1px; margin-bottom:6px;">
                        VOIR LE PRODUIT
                    </a>

                    @if($product->stock > 0)
                    <form method="POST" action="{{ route('cart.add', $product) }}">
                        @csrf
                        <button type="submit" style="width:100%; background:#D4AF37; color:#0a1628; border:none; padding:7px; font-size:11px; font-weight:500; letter-spacing:1px; cursor:pointer;">
                            AJOUTER AU PANIER
                        </button>
                    </form>
                    @endif
                    @auth
<form method="POST" action="{{ route('wishlist.toggle', $product) }}" style="margin-top:6px;">
    @csrf
    @php
        $inWishlist = auth()->user()->wishlist->contains('product_id', $product->id);
    @endphp
    <button type="submit" style="width:100%;background:{{ $inWishlist ? '#faeaea' : '#f8f9fc' }};color:{{ $inWishlist ? '#cc4444' : '#aaa' }};border:1px solid {{ $inWishlist ? '#f0c0c0' : '#eee' }};padding:7px;font-size:11px;letter-spacing:1px;cursor:pointer;border-radius:3px;display:flex;align-items:center;justify-content:center;gap:6px;">
        <i class="ti ti-heart{{ $inWishlist ? '-filled' : '' }}"></i>
        {{ $inWishlist ? 'DANS LA WISHLIST' : 'AJOUTER À LA WISHLIST' }}
    </button>
</form>
@endauth

                    @if(auth()->check() && auth()->user()->role === 'admin')
<div style="display:flex; gap:6px; margin-top:8px;">
    <a href="{{ route('products.edit', $product) }}" 
       style="flex:1; text-align:center; background:#f8f9fc; color:#0a1628; border:1px solid #eee; padding:5px; font-size:10px; letter-spacing:1px;">
        MODIFIER
    </a>
    <form method="POST" action="{{ route('products.destroy', $product) }}" style="flex:1;">
        @csrf
        @method('DELETE')
        <button type="submit" 
                onclick="return confirm('Supprimer ce produit ?')"
                style="width:100%; background:#faeaea; color:#cc4444; border:1px solid #f0c0c0; padding:5px; font-size:10px; letter-spacing:1px; cursor:pointer;">
            SUPPRIMER
        </button>
    </form>
</div>
@endif

                </div>
            </div>
            @endforeach
        </div>

    </div>

</x-app-layout>