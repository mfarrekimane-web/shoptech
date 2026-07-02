<x-app-layout>

@if(session('success'))
<div style="background:#eaf5ea;border-left:4px solid #2d8a2d;color:#2d8a2d;padding:12px 24px;font-size:13px;">
    ✓ {{ session('success') }}
</div>
@endif

<!-- HEADER -->
<div style="background:#f8f9fc;padding:28px 32px;border-bottom:1px solid #eee;">
    <div style="font-size:10px;color:#D4AF37;letter-spacing:3px;margin-bottom:4px;">MON ESPACE</div>
    <h1 style="color:#0a1628;font-size:22px;font-weight:600;">Mon Panier</h1>
</div>

<div style="background:#f8f9fc;padding:32px;">

@if(empty($cart))
<div style="background:#fff;border:1px solid #eee;border-radius:8px;padding:60px;text-align:center;">
    <i class="ti ti-shopping-cart" style="font-size:48px;color:#ddd;display:block;margin-bottom:16px;"></i>
    <div style="color:#0a1628;font-size:16px;font-weight:500;margin-bottom:8px;">Votre panier est vide</div>
    <p style="color:#aaa;font-size:13px;margin-bottom:24px;">Ajoutez des produits pour commencer vos achats</p>
    <a href="{{ route('products.index') }}" style="background:#0a1628;color:#D4AF37;padding:12px 28px;font-size:12px;font-weight:600;letter-spacing:1px;border-radius:4px;">
        DÉCOUVRIR NOS PRODUITS
    </a>
</div>

@else

@php
    $total = 0;
    foreach($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
@endphp

<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;">

    <!-- LISTE PRODUITS -->
    <div>
        <div style="background:#fff;border:1px solid #eee;border-radius:8px;overflow:hidden;">
            <div style="padding:16px 20px;border-bottom:1px solid #f5f6fa;">
                <span style="color:#0a1628;font-size:12px;font-weight:700;letter-spacing:1px;">ARTICLES ({{ count($cart) }})</span>
            </div>

            @foreach($cart as $id => $item)
            <div style="display:flex;align-items:center;gap:16px;padding:16px 20px;border-bottom:1px solid #f5f6fa;">
                
                <!-- IMAGE -->
                <div style="width:70px;height:70px;background:#f8f9fc;border-radius:6px;overflow:hidden;flex-shrink:0;border:1px solid #eee;">
                    @if(isset($item['image']) && $item['image'])
                    <img src="{{ Storage::url($item['image']) }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                        <i class="ti ti-package" style="font-size:24px;color:#ddd;"></i>
                    </div>
                    @endif
                </div>

                <!-- INFO -->
                <div style="flex:1;">
                    <div style="color:#0a1628;font-size:13px;font-weight:600;margin-bottom:4px;">{{ $item['name'] }}</div>
                    <div style="color:#D4AF37;font-size:14px;font-weight:600;">{{ number_format($item['price'], 2) }} MAD</div>
                </div>

                <!-- QUANTITÉ -->
                <form method="POST" action="{{ route('cart.update', $id) }}" style="display:flex;align-items:center;gap:8px;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}"
                            style="width:28px;height:28px;background:#f8f9fc;border:1px solid #eee;border-radius:4px;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;">−</button>
                    <span style="color:#0a1628;font-size:14px;font-weight:600;min-width:24px;text-align:center;">{{ $item['quantity'] }}</span>
                    <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}"
                            style="width:28px;height:28px;background:#f8f9fc;border:1px solid #eee;border-radius:4px;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;">+</button>
                </form>

                <!-- SOUS-TOTAL -->
                <div style="text-align:right;min-width:100px;">
                    <div style="color:#0a1628;font-size:14px;font-weight:700;">{{ number_format($item['price'] * $item['quantity'], 2) }} MAD</div>
                </div>

                <!-- SUPPRIMER -->
                <form method="POST" action="{{ route('cart.remove', $id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="width:32px;height:32px;background:#faeaea;border:1px solid #f0c0c0;border-radius:4px;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                        <i class="ti ti-trash" style="font-size:15px;color:#cc4444;"></i>
                    </button>
                </form>

            </div>
            @endforeach

        </div>

        <!-- VIDER LE PANIER -->
        <form method="POST" action="{{ route('cart.clear') }}" style="margin-top:12px;">
            @csrf
            <button type="submit" onclick="return confirm('Vider le panier ?')"
                    style="background:#faeaea;color:#cc4444;border:1px solid #f0c0c0;padding:8px 16px;border-radius:4px;font-size:11px;font-weight:600;cursor:pointer;letter-spacing:1px;">
                <i class="ti ti-trash"></i> VIDER LE PANIER
            </button>
        </form>
    </div>

    <!-- RÉSUMÉ COMMANDE -->
    <div>
        <div style="background:#fff;border:1px solid #eee;border-radius:8px;overflow:hidden;position:sticky;top:80px;">
            <div style="padding:16px 20px;border-bottom:1px solid #f5f6fa;">
                <span style="color:#0a1628;font-size:12px;font-weight:700;letter-spacing:1px;">RÉSUMÉ DE LA COMMANDE</span>
            </div>
            <div style="padding:20px;">
                
                <div style="display:flex;justify-content:space-between;margin-bottom:12px;">
                    <span style="color:#aaa;font-size:12px;">Sous-total</span>
                    <span style="color:#0a1628;font-size:12px;font-weight:500;">{{ number_format($total, 2) }} MAD</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:12px;">
                    <span style="color:#aaa;font-size:12px;">Livraison</span>
                    <span style="color:#2d8a2d;font-size:12px;font-weight:500;">GRATUITE</span>
                </div>
                <div style="border-top:1px solid #f5f6fa;padding-top:12px;margin-top:4px;display:flex;justify-content:space-between;margin-bottom:20px;">
                    <span style="color:#0a1628;font-size:14px;font-weight:700;">TOTAL</span>
                    <span style="color:#D4AF37;font-size:18px;font-weight:700;">{{ number_format($total, 2) }} MAD</span>
                </div>

                @auth
                <a href="{{ route('checkout') }}" style="display:block;text-align:center;background:#0a1628;color:#D4AF37;padding:14px;font-size:12px;font-weight:700;letter-spacing:2px;border-radius:4px;margin-bottom:10px;">
                    PASSER LA COMMANDE →
                </a>
                @else
                <a href="{{ route('login') }}" style="display:block;text-align:center;background:#0a1628;color:#D4AF37;padding:14px;font-size:12px;font-weight:700;letter-spacing:2px;border-radius:4px;margin-bottom:10px;">
                    CONNECTEZ-VOUS POUR COMMANDER
                </a>
                @endauth

                <a href="{{ route('products.index') }}" style="display:block;text-align:center;background:#f8f9fc;color:#0a1628;border:1px solid #eee;padding:10px;font-size:11px;font-weight:500;letter-spacing:1px;border-radius:4px;">
                    ← CONTINUER LES ACHATS
                </a>

            </div>
        </div>
    </div>

</div>
@endif

</div>
</x-app-layout>