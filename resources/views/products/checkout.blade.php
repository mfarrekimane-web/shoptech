 
<x-app-layout>

<!-- HEADER -->
<div style="background:#f8f9fc;padding:28px 32px;border-bottom:1px solid #eee;">
    <div style="font-size:10px;color:#D4AF37;letter-spacing:3px;margin-bottom:4px;">MON ESPACE</div>
    <h1 style="color:#0a1628;font-size:22px;font-weight:600;">Finaliser la commande</h1>
</div>

<div style="background:#f8f9fc;padding:32px;">
<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;">

    <!-- FORMULAIRE -->
    <div>
        <form method="POST" action="{{ route('checkout.store') }}">
            @csrf

            <!-- ADRESSE LIVRAISON -->
            <div style="background:#fff;border:1px solid #eee;border-radius:8px;padding:24px;margin-bottom:16px;">
                <div style="font-size:12px;font-weight:700;color:#0a1628;letter-spacing:1px;margin-bottom:20px;">📍 ADRESSE DE LIVRAISON</div>
                
                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;color:#666;letter-spacing:1px;display:block;margin-bottom:6px;">NOM COMPLET</label>
                    <input type="text" value="{{ Auth::user()->name }}" disabled
                           style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:13px;color:#0a1628;background:#f8f9fc;">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;color:#666;letter-spacing:1px;display:block;margin-bottom:6px;">EMAIL</label>
                    <input type="text" value="{{ Auth::user()->email }}" disabled
                           style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:13px;color:#0a1628;background:#f8f9fc;">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;color:#666;letter-spacing:1px;display:block;margin-bottom:6px;">ADRESSE COMPLÈTE *</label>
                    <textarea name="shipping_address" rows="3" required placeholder="Ex: 123 Rue Mohammed V, Guéliz, Marrakech 40000"
                              style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:13px;color:#0a1628;outline:none;resize:none;">{{ old('shipping_address') }}</textarea>
                    @error('shipping_address')
                    <div style="color:#cc4444;font-size:11px;margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- MÉTHODE DE PAIEMENT -->
            <div style="background:#fff;border:1px solid #eee;border-radius:8px;padding:24px;margin-bottom:16px;">
                <div style="font-size:12px;font-weight:700;color:#0a1628;letter-spacing:1px;margin-bottom:20px;">💳 MÉTHODE DE PAIEMENT</div>
                
                <div style="border:2px solid #0a1628;border-radius:6px;padding:14px;display:flex;align-items:center;gap:12px;cursor:pointer;">
                    <div style="width:20px;height:20px;border-radius:50%;background:#0a1628;display:flex;align-items:center;justify-content:center;">
                        <div style="width:8px;height:8px;border-radius:50%;background:#D4AF37;"></div>
                    </div>
                    <div>
                        <div style="color:#0a1628;font-size:13px;font-weight:600;">Stripe — Carte bancaire</div>
                        <div style="color:#aaa;font-size:11px;">Paiement sécurisé SSL</div>
                    </div>
                    <div style="margin-left:auto;display:flex;gap:6px;">
                        <span style="background:#635BFF;color:#fff;font-size:10px;padding:3px 8px;border-radius:3px;font-weight:700;">STRIPE</span>
                    </div>
                </div>
            </div>

            <button type="submit" style="width:100%;background:#0a1628;color:#D4AF37;border:none;padding:16px;font-size:13px;font-weight:700;letter-spacing:2px;cursor:pointer;border-radius:6px;">
                CONFIRMER LA COMMANDE →
            </button>
        </form>
    </div>

    <!-- RÉSUMÉ -->
    <div>
        <div style="background:#fff;border:1px solid #eee;border-radius:8px;overflow:hidden;position:sticky;top:80px;">
            <div style="padding:16px 20px;border-bottom:1px solid #f5f6fa;">
                <span style="color:#0a1628;font-size:12px;font-weight:700;letter-spacing:1px;">RÉSUMÉ ({{ count($cart) }} articles)</span>
            </div>
            <div style="padding:16px 20px;">
                @foreach($cart as $id => $item)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #f5f6fa;">
                    <div>
                        <div style="color:#0a1628;font-size:12px;font-weight:500;">{{ $item['name'] }}</div>
                        <div style="color:#aaa;font-size:11px;">x{{ $item['quantity'] }}</div>
                    </div>
                    <div style="color:#D4AF37;font-size:12px;font-weight:600;">{{ number_format($item['price'] * $item['quantity'], 2) }} MAD</div>
                </div>
                @endforeach

                <div style="padding-top:12px;display:flex;justify-content:space-between;margin-bottom:8px;">
                    <span style="color:#aaa;font-size:12px;">Sous-total</span>
                    <span style="color:#0a1628;font-size:12px;">{{ number_format($total, 2) }} MAD</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:12px;">
                    <span style="color:#aaa;font-size:12px;">Livraison</span>
                    <span style="color:#2d8a2d;font-size:12px;font-weight:500;">GRATUITE</span>
                </div>
                <div style="border-top:1px solid #eee;padding-top:12px;display:flex;justify-content:space-between;">
                    <span style="color:#0a1628;font-size:14px;font-weight:700;">TOTAL</span>
                    <span style="color:#D4AF37;font-size:18px;font-weight:700;">{{ number_format($total, 2) }} MAD</span>
                </div>
            </div>
        </div>
    </div>

</div>
</div>

</x-app-layout>