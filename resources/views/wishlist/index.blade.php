<x-app-layout>

@if(session('success'))
<div style="background:#eaf5ea;border-left:4px solid #2d8a2d;color:#2d8a2d;padding:12px 24px;font-size:13px;">
    ✓ {{ session('success') }}
</div>
@endif

<!-- HEADER -->
<div style="background:#f8f9fc;padding:32px;border-bottom:1px solid #eee;">
    <div style="font-size:10px;color:#D4AF37;letter-spacing:3px;margin-bottom:4px;">MON ESPACE</div>
    <h1 style="color:#0a1628;font-size:22px;font-weight:600;">Ma Wishlist</h1>
    <p style="color:#aaa;font-size:12px;margin-top:4px;">{{ $wishlist->count() }} produit(s) dans votre liste de favoris</p>
</div>

<div style="background:#f8f9fc;padding:32px;">

    @if($wishlist->isEmpty())
    <div style="background:#fff;border:1px solid #eee;border-radius:8px;padding:60px;text-align:center;">
        <i class="ti ti-heart" style="font-size:48px;color:#ddd;display:block;margin-bottom:16px;"></i>
        <div style="color:#0a1628;font-size:16px;font-weight:500;margin-bottom:8px;">Votre wishlist est vide</div>
        <p style="color:#aaa;font-size:13px;margin-bottom:24px;">Ajoutez des produits que vous aimez pour les retrouver facilement</p>
        <a href="{{ route('products.index') }}" style="background:#0a1628;color:#D4AF37;padding:12px 28px;font-size:12px;font-weight:600;letter-spacing:1px;border-radius:4px;">
            DÉCOUVRIR NOS PRODUITS
        </a>
    </div>
    @else

    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;">
        @foreach($wishlist as $item)
        <div style="background:#fff;border:1px solid #eee;border-radius:6px;overflow:hidden;transition:all 0.2s;"
             onmouseover="this.style.borderColor='#0a1628';this.style.boxShadow='0 4px 20px rgba(10,22,40,0.1)'"
             onmouseout="this.style.borderColor='#eee';this.style.boxShadow='none'">

            <!-- IMAGE -->
            <div style="position:relative;">
                @if($item->product->image)
                <img src="{{ Storage::url($item->product->image) }}" style="width:100%;height:180px;object-fit:cover;">
                @else
                <div style="width:100%;height:180px;background:#f8f9fc;display:flex;align-items:center;justify-content:center;">
                    <i class="ti ti-package" style="font-size:48px;color:#ddd;"></i>
                </div>
                @endif
                <!-- REMOVE BUTTON -->
                <form method="POST" action="{{ route('wishlist.destroy', $item) }}" style="position:absolute;top:8px;right:8px;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="width:32px;height:32px;background:#fff;border:1px solid #eee;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                        <i class="ti ti-heart-filled" style="font-size:16px;color:#cc4444;"></i>
                    </button>
                </form>
            </div>

            <!-- CONTENU -->
            <div style="padding:14px;">
                @if($item->product->category)
                <div style="font-size:9px;color:#D4AF37;letter-spacing:2px;margin-bottom:6px;">{{ strtoupper($item->product->category->name) }}</div>
                @endif
                <div style="color:#0a1628;font-size:13px;font-weight:500;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $item->product->name }}</div>
                <div style="color:#999;font-size:11px;margin-bottom:10px;height:32px;overflow:hidden;">{{ $item->product->description }}</div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                    <span style="color:#D4AF37;font-size:16px;font-weight:600;">{{ number_format($item->product->price, 2) }} MAD</span>
                    @if($item->product->stock > 0)
                    <span style="background:#eaf5ea;color:#2d8a2d;font-size:9px;padding:3px 8px;border:1px solid #c0dfc0;">EN STOCK</span>
                    @else
                    <span style="background:#faeaea;color:#cc4444;font-size:9px;padding:3px 8px;border:1px solid #f0c0c0;">RUPTURE</span>
                    @endif
                </div>

                <a href="{{ route('products.show', $item->product) }}"
                   style="display:block;text-align:center;background:#0a1628;color:#D4AF37;padding:8px;font-size:11px;font-weight:500;letter-spacing:1px;margin-bottom:6px;border-radius:3px;">
                    VOIR LE PRODUIT
                </a>

                @if($item->product->stock > 0)
                <form method="POST" action="{{ route('cart.add', $item->product) }}">
                    @csrf
                    <button type="submit" style="width:100%;background:#D4AF37;color:#0a1628;border:none;padding:7px;font-size:11px;font-weight:500;letter-spacing:1px;cursor:pointer;border-radius:3px;">
                        AJOUTER AU PANIER
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    @endif
</div>

</x-app-layout>