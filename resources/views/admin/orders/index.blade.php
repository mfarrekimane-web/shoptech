<x-admin-layout>

@if(session('success'))
<div style="background:#eaf5ea;border-left:4px solid #2d8a2d;color:#2d8a2d;padding:10px 16px;border-radius:4px;margin-bottom:16px;font-size:12px;">
    ✓ {{ session('success') }}
</div>
@endif

<!-- HEADER -->
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <div>
        <span style="color:#0a1628;font-size:14px;font-weight:700;letter-spacing:1px;">GESTION DES COMMANDES</span>
        <span style="color:#aaa;font-size:11px;margin-left:8px;">/ Liste & Suivi</span>
    </div>
</div>

<!-- STATS -->
<div style="display:grid;grid-template-columns:repeat(6,1fr);gap:10px;margin-bottom:16px;">
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #D4AF37;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">TOTAL</div>
        <div style="color:#0a1628;font-size:18px;font-weight:700;">{{ $stats['total'] }}</div>
    </div>
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #FF9800;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">EN ATTENTE</div>
        <div style="color:#FF9800;font-size:18px;font-weight:700;">{{ $stats['en_attente'] }}</div>
    </div>
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #2196F3;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">CONFIRMÉES</div>
        <div style="color:#2196F3;font-size:18px;font-weight:700;">{{ $stats['confirmée'] }}</div>
    </div>
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #2d8a2d;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">LIVRÉES</div>
        <div style="color:#2d8a2d;font-size:18px;font-weight:700;">{{ $stats['livrée'] }}</div>
    </div>
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #cc4444;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">ANNULÉES</div>
        <div style="color:#cc4444;font-size:18px;font-weight:700;">{{ $stats['annulée'] }}</div>
    </div>
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #0a1628;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">REVENUS</div>
        <div style="color:#0a1628;font-size:16px;font-weight:700;">{{ number_format($stats['revenue'],0) }} <span style="font-size:10px;color:#D4AF37;">MAD</span></div>
    </div>
</div>

<!-- TABLEAU -->
<div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;overflow:hidden;">
    <div style="padding:12px 16px;border-bottom:1px solid #f5f6fa;display:flex;justify-content:space-between;align-items:center;">
        <span style="color:#0a1628;font-size:11px;font-weight:700;letter-spacing:1px;">LISTE DES COMMANDES</span>
        <span style="font-size:11px;color:#aaa;">{{ $orders->total() }} commandes</span>
    </div>
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f8f9fc;">
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">COMMANDE</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">CLIENT</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">PRODUITS</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">TOTAL</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">PAIEMENT</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">STATUT</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">DATE</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            @php
                $statusColors = [
                    'en_attente' => ['bg'=>'#fff8f0','color'=>'#FF9800','border'=>'#FF9800'],
                    'confirmée'  => ['bg'=>'#f0f7ff','color'=>'#2196F3','border'=>'#2196F3'],
                    'expédiée'   => ['bg'=>'#f0eeff','color'=>'#9C27B0','border'=>'#9C27B0'],
                    'livrée'     => ['bg'=>'#eaf5ea','color'=>'#2d8a2d','border'=>'#2d8a2d'],
                    'annulée'    => ['bg'=>'#faeaea','color'=>'#cc4444','border'=>'#cc4444'],
                ];
                $sc = $statusColors[$order->status] ?? ['bg'=>'#f5f5f5','color'=>'#aaa','border'=>'#aaa'];
            @endphp
            <tr style="border-bottom:1px solid #f5f6fa;" onmouseover="this.style.background='#fafbfc'" onmouseout="this.style.background='#fff'">
                <td style="padding:12px 16px;">
                    <div style="color:#0a1628;font-size:12px;font-weight:700;">#CMD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</div>
                </td>
                <td style="padding:12px 16px;">
                    <div style="color:#0a1628;font-size:12px;font-weight:500;">{{ $order->user->name }}</div>
                    <div style="color:#aaa;font-size:10px;">{{ $order->user->email }}</div>
                </td>
                <td style="padding:12px 16px;">
                    <div style="color:#666;font-size:11px;">{{ $order->items->count() }} article(s)</div>
                </td>
                <td style="padding:12px 16px;">
                    <div style="color:#D4AF37;font-size:13px;font-weight:700;">{{ number_format($order->total, 2) }} MAD</div>
                </td>
                <td style="padding:12px 16px;">
                    @if($order->payment_status == 'paid')
                    <span style="background:#eaf5ea;color:#2d8a2d;font-size:9px;padding:3px 8px;border-radius:3px;font-weight:600;">PAYÉ</span>
                    @else
                    <span style="background:#fff8f0;color:#FF9800;font-size:9px;padding:3px 8px;border-radius:3px;font-weight:600;">EN ATTENTE</span>
                    @endif
                </td>
                <td style="padding:12px 16px;">
                    <span style="font-size:9px;padding:3px 10px;border-radius:3px;font-weight:600;letter-spacing:1px;background:{{ $sc['bg'] }};color:{{ $sc['color'] }};">
                        {{ strtoupper($order->status) }}
                    </span>
                </td>
                <td style="padding:12px 16px;color:#aaa;font-size:11px;">
                    {{ $order->created_at->format('d/m/Y H:i') }}
                </td>
                <td style="padding:12px 16px;">
                    <a href="{{ route('admin.orders.show', $order) }}"
                       style="background:#0a1628;color:#D4AF37;padding:5px 12px;border-radius:3px;font-size:10px;font-weight:600;letter-spacing:1px;">
                        VOIR
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="padding:40px;text-align:center;color:#aaa;font-size:13px;">
                    <i class="ti ti-shopping-bag" style="font-size:32px;display:block;margin-bottom:8px;color:#ddd;"></i>
                    Aucune commande pour le moment
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($orders->hasPages())
    <div style="padding:16px;border-top:1px solid #f0f2f5;">
        {{ $orders->links() }}
    </div>
    @endif
</div>

</x-admin-layout>