 
<x-app-layout>

<div style="background:#f8f9fc;min-height:80vh;padding:60px 32px;display:flex;align-items:center;justify-content:center;">
<div style="max-width:600px;width:100%;">

    <!-- SUCCESS CARD -->
    <div style="background:#fff;border:1px solid #eee;border-radius:12px;overflow:hidden;text-align:center;">
        
        <!-- HEADER VERT -->
        <div style="background:#0a1628;padding:40px 32px;">
            <div style="width:70px;height:70px;background:#D4AF37;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="ti ti-check" style="font-size:36px;color:#0a1628;"></i>
            </div>
            <div style="color:#D4AF37;font-size:11px;letter-spacing:3px;margin-bottom:8px;">COMMANDE CONFIRMÉE</div>
            <div style="color:#fff;font-size:22px;font-weight:700;">Merci pour votre commande !</div>
            <div style="color:#667;font-size:13px;margin-top:8px;">#CMD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</div>
        </div>

        <!-- DÉTAILS -->
        <div style="padding:28px 32px;">

            <!-- ARTICLES -->
            <div style="margin-bottom:24px;">
                <div style="font-size:11px;font-weight:700;color:#0a1628;letter-spacing:1px;margin-bottom:14px;text-align:left;">ARTICLES COMMANDÉS</div>
                @foreach($order->items as $item)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #f5f6fa;text-align:left;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:40px;height:40px;background:#f8f9fc;border-radius:4px;overflow:hidden;border:1px solid #eee;">
                            @if($item->product->image)
                            <img src="{{ Storage::url($item->product->image) }}" style="width:100%;height:100%;object-fit:cover;">
                            @else
                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                                <i class="ti ti-package" style="color:#ddd;"></i>
                            </div>
                            @endif
                        </div>
                        <div>
                            <div style="color:#0a1628;font-size:12px;font-weight:500;">{{ $item->product->name }}</div>
                            <div style="color:#aaa;font-size:11px;">x{{ $item->quantity }}</div>
                        </div>
                    </div>
                    <div style="color:#D4AF37;font-size:13px;font-weight:600;">{{ number_format($item->price * $item->quantity, 2) }} MAD</div>
                </div>
                @endforeach
            </div>

            <!-- TOTAL -->
            <div style="background:#f8f9fc;border-radius:6px;padding:16px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#0a1628;font-size:14px;font-weight:700;">TOTAL PAYÉ</span>
                <span style="color:#D4AF37;font-size:20px;font-weight:700;">{{ number_format($order->total, 2) }} MAD</span>
            </div>

            <!-- ADRESSE -->
            <div style="background:#f8f9fc;border-radius:6px;padding:16px;margin-bottom:24px;text-align:left;">
                <div style="font-size:10px;color:#aaa;letter-spacing:2px;margin-bottom:6px;">ADRESSE DE LIVRAISON</div>
                <div style="color:#0a1628;font-size:12px;">{{ $order->shipping_address }}</div>
            </div>

            <!-- STATUT -->
            <div style="background:#fff8f0;border:1px solid #FF9800;border-radius:6px;padding:14px;margin-bottom:24px;">
                <div style="color:#FF9800;font-size:12px;font-weight:600;">
                    <i class="ti ti-clock"></i> Statut : EN ATTENTE DE CONFIRMATION
                </div>
                <div style="color:#aaa;font-size:11px;margin-top:4px;">Vous recevrez une confirmation par email sous 24h</div>
            </div>

            <!-- BOUTONS -->
            <div style="display:flex;gap:12px;">
               <a href="{{ route('orders.history') }}" style="flex:1;text-align:center;background:#f8f9fc;color:#0a1628;border:1px solid #eee;padding:12px;font-size:12px;font-weight:600;letter-spacing:1px;border-radius:4px;">
    MES COMMANDES
</a>
                <a href="{{ route('stripe.checkout', $order) }}" 
   style="flex:1;text-align:center;background:#635BFF;color:#fff;padding:12px;font-size:12px;font-weight:600;letter-spacing:1px;border-radius:4px;">
    💳 PAYER MAINTENANT
</a>
            </div>

        </div>
    </div>

</div>
</div>

</x-app-layout>