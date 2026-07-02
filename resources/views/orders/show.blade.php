<x-app-layout>

<!-- HEADER -->
<div style="background:#f8f9fc;padding:28px 32px;border-bottom:1px solid #eee;display:flex;justify-content:space-between;align-items:center;">
    <div>
        <div style="font-size:10px;color:#D4AF37;letter-spacing:3px;margin-bottom:4px;">MES COMMANDES</div>
        <h1 style="color:#0a1628;font-size:22px;font-weight:600;">#CMD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</h1>
        <p style="color:#aaa;font-size:12px;margin-top:4px;">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
    </div>
    <a href="{{ route('orders.history') }}" style="background:#f8f9fc;color:#0a1628;border:1px solid #eee;padding:8px 16px;border-radius:4px;font-size:12px;font-weight:500;">
        ← MES COMMANDES
    </a>
</div>

<div style="background:#f8f9fc;padding:32px;">
<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;">

    <!-- ARTICLES -->
    <div style="background:#fff;border:1px solid #eee;border-radius:8px;overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid #f5f6fa;">
            <span style="color:#0a1628;font-size:12px;font-weight:700;letter-spacing:1px;">ARTICLES COMMANDÉS</span>
        </div>
        @foreach($order->items as $item)
        <div style="display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1px solid #f5f6fa;">
            <div style="width:56px;height:56px;background:#f8f9fc;border-radius:6px;overflow:hidden;border:1px solid #eee;flex-shrink:0;">
                @if($item->product->image)
                <img src="{{ Storage::url($item->product->image) }}" style="width:100%;height:100%;object-fit:cover;">
                @else
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                    <i class="ti ti-package" style="color:#ddd;font-size:22px;"></i>
                </div>
                @endif
            </div>
            <div style="flex:1;">
                <div style="color:#0a1628;font-size:13px;font-weight:600;">{{ $item->product->name }}</div>
                <div style="color:#aaa;font-size:11px;margin-top:2px;">{{ number_format($item->price, 2) }} MAD × {{ $item->quantity }}</div>
            </div>
            <div style="color:#D4AF37;font-size:14px;font-weight:700;">{{ number_format($item->price * $item->quantity, 2) }} MAD</div>
        </div>
        @endforeach
        <div style="padding:16px 20px;display:flex;justify-content:space-between;">
            <span style="color:#0a1628;font-size:14px;font-weight:700;">TOTAL</span>
            <span style="color:#D4AF37;font-size:18px;font-weight:700;">{{ number_format($order->total, 2) }} MAD</span>
        </div>
    </div>

    <!-- INFOS -->
    <div style="display:flex;flex-direction:column;gap:14px;">

        <!-- STATUT -->
        <div style="background:#fff;border:1px solid #eee;border-radius:8px;padding:20px;">
            <div style="font-size:11px;font-weight:700;color:#0a1628;letter-spacing:1px;margin-bottom:14px;">STATUT</div>
            @php
                $steps = ['en_attente', 'confirmée', 'expédiée', 'livrée'];
                $currentIndex = array_search($order->status, $steps);
            @endphp
            @foreach($steps as $i => $step)
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                <div style="width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;
                    background:{{ $i <= $currentIndex ? '#0a1628' : '#f0f2f5' }};
                    border:2px solid {{ $i <= $currentIndex ? '#0a1628' : '#e8eaf0' }};">
                    @if($i <= $currentIndex)
                    <i class="ti ti-check" style="font-size:12px;color:#D4AF37;"></i>
                    @endif
                </div>
                <span style="font-size:12px;color:{{ $i <= $currentIndex ? '#0a1628' : '#aaa' }};font-weight:{{ $i == $currentIndex ? '700' : '400' }};">
                    {{ ucfirst($step) }}
                </span>
            </div>
            @endforeach
        </div>

        <!-- PAIEMENT -->
        <div style="background:#fff;border:1px solid #eee;border-radius:8px;padding:20px;">
            <div style="font-size:11px;font-weight:700;color:#0a1628;letter-spacing:1px;margin-bottom:14px;">PAIEMENT</div>
            <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                <span style="color:#aaa;font-size:12px;">Méthode</span>
                <span style="color:#0a1628;font-size:12px;font-weight:500;">{{ strtoupper($order->payment_method) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;">
                <span style="color:#aaa;font-size:12px;">Statut</span>
                @if($order->payment_status == 'paid')
                <span style="background:#eaf5ea;color:#2d8a2d;font-size:10px;padding:3px 10px;border-radius:20px;font-weight:600;">✓ PAYÉ</span>
                @else
                <span style="background:#fff8f0;color:#FF9800;font-size:10px;padding:3px 10px;border-radius:20px;font-weight:600;">EN ATTENTE</span>
                @endif
            </div>
            @if($order->payment_status != 'paid')
            <a href="{{ route('stripe.checkout', $order) }}"
               style="display:block;text-align:center;background:#635BFF;color:#fff;padding:10px;border-radius:4px;font-size:12px;font-weight:600;letter-spacing:1px;margin-top:14px;">
                💳 PAYER MAINTENANT
            </a>
            @endif
        </div>

        <!-- ADRESSE -->
        <div style="background:#fff;border:1px solid #eee;border-radius:8px;padding:20px;">
            <div style="font-size:11px;font-weight:700;color:#0a1628;letter-spacing:1px;margin-bottom:10px;">ADRESSE DE LIVRAISON</div>
            <div style="color:#666;font-size:12px;line-height:1.8;">{{ $order->shipping_address }}</div>
        </div>

    </div>
</div>
</div>

</x-app-layout>