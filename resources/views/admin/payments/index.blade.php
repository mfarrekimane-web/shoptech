<x-admin-layout>

<!-- HEADER -->
<div style="margin-bottom:24px;">
    <div style="font-size:10px;color:#D4AF37;letter-spacing:3px;margin-bottom:4px;">ADMINISTRATION</div>
    <h1 style="color:#0a1628;font-size:20px;font-weight:700;">Paiements</h1>
</div>

<!-- STATS -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
    <div class="card" style="padding:20px;border-top:3px solid #D4AF37;">
        <div style="font-size:10px;color:#aaa;letter-spacing:2px;margin-bottom:8px;">REVENUS TOTAUX</div>
        <div style="font-size:22px;color:#0a1628;font-weight:700;">{{ number_format($stats['total_revenue'], 2) }}</div>
        <div style="font-size:11px;color:#D4AF37;margin-top:2px;">MAD</div>
    </div>
    <div class="card" style="padding:20px;border-top:3px solid #4CAF50;">
        <div style="font-size:10px;color:#aaa;letter-spacing:2px;margin-bottom:8px;">PAIEMENTS REÇUS</div>
        <div style="font-size:22px;color:#0a1628;font-weight:700;">{{ $stats['total_paid'] }}</div>
        <div style="font-size:11px;color:#4CAF50;margin-top:2px;">Commandes payées</div>
    </div>
    <div class="card" style="padding:20px;border-top:3px solid #FF9800;">
        <div style="font-size:10px;color:#aaa;letter-spacing:2px;margin-bottom:8px;">EN ATTENTE</div>
        <div style="font-size:22px;color:#0a1628;font-weight:700;">{{ $stats['total_pending'] }}</div>
        <div style="font-size:11px;color:#FF9800;margin-top:2px;">Non payées</div>
    </div>
    <div class="card" style="padding:20px;border-top:3px solid #2196F3;">
        <div style="font-size:10px;color:#aaa;letter-spacing:2px;margin-bottom:8px;">CE MOIS</div>
        <div style="font-size:22px;color:#0a1628;font-weight:700;">{{ number_format($stats['this_month'], 2) }}</div>
        <div style="font-size:11px;color:#2196F3;margin-top:2px;">MAD ce mois</div>
    </div>
</div>

<!-- TABLEAU -->
<div class="card" style="overflow:hidden;">
    <div style="padding:16px 20px;border-bottom:1px solid #f0f2f5;display:flex;justify-content:space-between;align-items:center;background:#fafbfc;">
        <span style="font-size:12px;font-weight:700;color:#0a1628;letter-spacing:1px;">HISTORIQUE DES PAIEMENTS</span>
        <span style="font-size:11px;color:#aaa;">{{ $paidOrders->total() }} paiement(s)</span>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f8f9fc;">
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">COMMANDE</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">CLIENT</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">PRODUITS</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">MONTANT</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">MÉTHODE</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">STATUT</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">DATE</th>
            </tr>
        </thead>
        <tbody>
            @forelse($paidOrders as $order)
            <tr style="border-bottom:1px solid #f5f6fa;" onmouseover="this.style.background='#fafbfc'" onmouseout="this.style.background='#fff'">
                <td style="padding:14px 16px;">
                    <div style="color:#0a1628;font-size:12px;font-weight:700;">#CMD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</div>
                </td>
                <td style="padding:14px 16px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:32px;height:32px;background:#0a1628;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#D4AF37;font-size:12px;font-weight:700;flex-shrink:0;">
                            {{ strtoupper(substr($order->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="color:#0a1628;font-size:12px;font-weight:500;">{{ $order->user->name }}</div>
                            <div style="color:#aaa;font-size:10px;">{{ $order->user->email }}</div>
                        </div>
                    </div>
                </td>
                <td style="padding:14px 16px;">
                    <div style="display:flex;gap:4px;">
                        @foreach($order->items->take(3) as $item)
                        <div style="width:30px;height:30px;background:#f0f2f5;border-radius:6px;overflow:hidden;border:1px solid #eee;">
                            @if($item->product->image)
                            <img src="{{ Storage::url($item->product->image) }}" style="width:100%;height:100%;object-fit:cover;">
                            @else
                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                                <i class="ti ti-package" style="font-size:12px;color:#ccc;"></i>
                            </div>
                            @endif
                        </div>
                        @endforeach
                        @if($order->items->count() > 3)
                        <div style="width:30px;height:30px;background:#f0f2f5;border-radius:6px;border:1px solid #eee;display:flex;align-items:center;justify-content:center;font-size:10px;color:#aaa;font-weight:600;">
                            +{{ $order->items->count() - 3 }}
                        </div>
                        @endif
                    </div>
                </td>
                <td style="padding:14px 16px;">
                    <div style="color:#D4AF37;font-size:14px;font-weight:700;">{{ number_format($order->total, 2) }} MAD</div>
                </td>
                <td style="padding:14px 16px;">
                    <span style="background:#635BFF;color:#fff;font-size:10px;padding:3px 10px;border-radius:20px;font-weight:600;">
                        {{ strtoupper($order->payment_method) }}
                    </span>
                </td>
                <td style="padding:14px 16px;">
                    <span style="background:#eaf5ea;color:#2d8a2d;font-size:10px;padding:3px 10px;border-radius:20px;font-weight:600;border:1px solid #c0dfc0;">
                        ✓ PAYÉ
                    </span>
                </td>
                <td style="padding:14px 16px;color:#aaa;font-size:11px;">
                    {{ $order->created_at->format('d/m/Y H:i') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding:40px;text-align:center;color:#aaa;font-size:13px;">
                    <i class="ti ti-credit-card" style="font-size:32px;display:block;margin-bottom:8px;color:#ddd;"></i>
                    Aucun paiement reçu pour le moment
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($paidOrders->hasPages())
    <div style="padding:16px;border-top:1px solid #f0f2f5;">
        {{ $paidOrders->links() }}
    </div>
    @endif
</div>

</x-admin-layout>