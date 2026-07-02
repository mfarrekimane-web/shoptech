 
<x-app-layout>

<!-- HEADER -->
<div style="background:#f8f9fc;padding:28px 32px;border-bottom:1px solid #eee;">
    <div style="font-size:10px;color:#D4AF37;letter-spacing:3px;margin-bottom:4px;">MON ESPACE</div>
    <h1 style="color:#0a1628;font-size:22px;font-weight:600;">Mes Commandes</h1>
    <p style="color:#aaa;font-size:12px;margin-top:4px;">{{ $orders->count() }} commande(s) au total</p>
</div>

<div style="background:#f8f9fc;padding:32px;">

@if($orders->isEmpty())
<div style="background:#fff;border:1px solid #eee;border-radius:8px;padding:60px;text-align:center;">
    <i class="ti ti-shopping-bag" style="font-size:48px;color:#ddd;display:block;margin-bottom:16px;"></i>
    <div style="color:#0a1628;font-size:16px;font-weight:500;margin-bottom:8px;">Aucune commande pour le moment</div>
    <p style="color:#aaa;font-size:13px;margin-bottom:24px;">Commencez vos achats dès maintenant !</p>
    <a href="{{ route('products.index') }}" style="background:#0a1628;color:#D4AF37;padding:12px 28px;font-size:12px;font-weight:600;letter-spacing:1px;border-radius:4px;">
        DÉCOUVRIR NOS PRODUITS
    </a>
</div>
@else

<div style="display:flex;flex-direction:column;gap:14px;">
    @foreach($orders as $order)
    @php
        $statusColors = [
            'en_attente' => ['bg'=>'#fff8f0','color'=>'#FF9800'],
            'confirmée'  => ['bg'=>'#f0f7ff','color'=>'#2196F3'],
            'expédiée'   => ['bg'=>'#f0eeff','color'=>'#9C27B0'],
            'livrée'     => ['bg'=>'#eaf5ea','color'=>'#2d8a2d'],
            'annulée'    => ['bg'=>'#faeaea','color'=>'#cc4444'],
        ];
        $sc = $statusColors[$order->status] ?? ['bg'=>'#f5f5f5','color'=>'#aaa'];
    @endphp
    <div style="background:#fff;border:1px solid #eee;border-radius:8px;overflow:hidden;">
        
        <!-- HEADER COMMANDE -->
        <div style="padding:16px 20px;border-bottom:1px solid #f5f6fa;display:flex;justify-content:space-between;align-items:center;background:#fafbfc;">
            <div style="display:flex;align-items:center;gap:20px;">
                <div>
                    <div style="color:#0a1628;font-size:13px;font-weight:700;">#CMD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</div>
                    <div style="color:#aaa;font-size:11px;margin-top:2px;">{{ $order->created_at->format('d/m/Y à H:i') }}</div>
                </div>
                <span style="font-size:10px;padding:4px 12px;border-radius:20px;font-weight:600;letter-spacing:1px;background:{{ $sc['bg'] }};color:{{ $sc['color'] }};">
                    {{ strtoupper($order->status) }}
                </span>
                @if($order->payment_status == 'paid')
                <span style="background:#eaf5ea;color:#2d8a2d;font-size:10px;padding:4px 10px;border-radius:20px;font-weight:600;">✓ PAYÉ</span>
                @else
                <span style="background:#fff8f0;color:#FF9800;font-size:10px;padding:4px 10px;border-radius:20px;font-weight:600;">EN ATTENTE PAIEMENT</span>
                @endif
            </div>
            <div style="text-align:right;">
                <div style="color:#D4AF37;font-size:16px;font-weight:700;">{{ number_format($order->total, 2) }} MAD</div>
                <div style="color:#aaa;font-size:11px;">{{ $order->items->count() }} article(s)</div>
            </div>
        </div>

        <!-- PRODUITS -->
        <div style="padding:16px 20px;display:flex;gap:12px;flex-wrap:wrap;">
            @foreach($order->items->take(4) as $item)
            <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:44px;height:44px;background:#f8f9fc;border-radius:6px;overflow:hidden;border:1px solid #eee;flex-shrink:0;">
                    @if($item->product->image)
                    <img src="{{ Storage::url($item->product->image) }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                        <i class="ti ti-package" style="color:#ddd;font-size:18px;"></i>
                    </div>
                    @endif
                </div>
                <div>
                    <div style="color:#0a1628;font-size:11px;font-weight:500;">{{ $item->product->name }}</div>
                    <div style="color:#aaa;font-size:10px;">x{{ $item->quantity }} — {{ number_format($item->price, 2) }} MAD</div>
                </div>
            </div>
            @endforeach
            @if($order->items->count() > 4)
            <div style="display:flex;align-items:center;color:#aaa;font-size:11px;">
                +{{ $order->items->count() - 4 }} autre(s)
            </div>
            @endif
        </div>

        <!-- ACTIONS -->
        <div style="padding:12px 20px;border-top:1px solid #f5f6fa;display:flex;gap:10px;">
            <a href="{{ route('orders.client.show', $order) }}"
               style="background:#0a1628;color:#D4AF37;padding:8px 16px;border-radius:4px;font-size:11px;font-weight:600;letter-spacing:1px;">
                VOIR DÉTAILS
            </a>
            @if($order->payment_status != 'paid')
            <a href="{{ route('stripe.checkout', $order) }}"
               style="background:#635BFF;color:#fff;padding:8px 16px;border-radius:4px;font-size:11px;font-weight:600;letter-spacing:1px;">
                💳 PAYER
            </a>
            @endif
        </div>

    </div>
    @endforeach
</div>

@endif
</div>

</x-app-layout>