 
<x-admin-layout>

@if(session('success'))
<div style="background:#eaf5ea;border-left:4px solid #2d8a2d;color:#2d8a2d;padding:10px 16px;border-radius:4px;margin-bottom:16px;font-size:12px;">
    ✓ {{ session('success') }}
</div>
@endif

<!-- HEADER -->
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <span style="color:#0a1628;font-size:14px;font-weight:700;letter-spacing:1px;">
            COMMANDE #CMD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}
        </span>
        <span style="color:#aaa;font-size:11px;margin-left:8px;">/ {{ $order->created_at->format('d/m/Y H:i') }}</span>
    </div>
    <a href="{{ route('admin.orders.index') }}"
       style="background:#f5f6fa;color:#0a1628;border:1px solid #e8eaf0;padding:7px 14px;border-radius:3px;font-size:11px;font-weight:500;letter-spacing:1px;">
        ← RETOUR
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:16px;">

    <!-- PRODUITS -->
    <div>
        <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;overflow:hidden;margin-bottom:16px;">
            <div style="padding:12px 16px;border-bottom:1px solid #f5f6fa;">
                <span style="color:#0a1628;font-size:11px;font-weight:700;letter-spacing:1px;">ARTICLES COMMANDÉS</span>
            </div>
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8f9fc;">
                        <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">PRODUIT</th>
                        <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">PRIX</th>
                        <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">QTÉ</th>
                        <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">SOUS-TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr style="border-bottom:1px solid #f5f6fa;">
                        <td style="padding:12px 16px;">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:40px;height:40px;background:#f0f2f7;border-radius:4px;overflow:hidden;flex-shrink:0;">
                                    @if($item->product->image)
                                    <img src="{{ Storage::url($item->product->image) }}" style="width:100%;height:100%;object-fit:cover;">
                                    @else
                                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                                        <i class="ti ti-package" style="color:#ccc;"></i>
                                    </div>
                                    @endif
                                </div>
                                <div style="color:#0a1628;font-size:12px;font-weight:500;">{{ $item->product->name }}</div>
                            </div>
                        </td>
                        <td style="padding:12px 16px;color:#666;font-size:12px;">{{ number_format($item->price, 2) }} MAD</td>
                        <td style="padding:12px 16px;color:#0a1628;font-size:12px;font-weight:600;">× {{ $item->quantity }}</td>
                        <td style="padding:12px 16px;color:#D4AF37;font-size:13px;font-weight:700;">{{ number_format($item->price * $item->quantity, 2) }} MAD</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:#fafbfc;">
                        <td colspan="3" style="padding:12px 16px;font-size:12px;font-weight:700;color:#0a1628;text-align:right;">TOTAL</td>
                        <td style="padding:12px 16px;color:#D4AF37;font-size:16px;font-weight:700;">{{ number_format($order->total, 2) }} MAD</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- PANNEAU DROIT -->
    <div style="display:flex;flex-direction:column;gap:14px;">

        <!-- INFO CLIENT -->
        <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:16px;">
            <div style="font-size:11px;font-weight:700;color:#0a1628;letter-spacing:1px;margin-bottom:14px;">CLIENT</div>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
                <div style="width:38px;height:38px;background:#0a1628;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#D4AF37;font-size:14px;font-weight:700;">
                    {{ strtoupper(substr($order->user->name, 0, 1)) }}
                </div>
                <div>
                    <div style="color:#0a1628;font-size:12px;font-weight:600;">{{ $order->user->name }}</div>
                    <div style="color:#aaa;font-size:11px;">{{ $order->user->email }}</div>
                </div>
            </div>
        </div>

        <!-- CHANGER STATUT -->
        <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:16px;">
            <div style="font-size:11px;font-weight:700;color:#0a1628;letter-spacing:1px;margin-bottom:14px;">CHANGER LE STATUT</div>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                @csrf
                @method('PATCH')
                <select name="status" style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:12px;color:#0a1628;outline:none;margin-bottom:12px;">
                    <option value="en_attente" {{ $order->status=='en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="confirmée" {{ $order->status=='confirmée' ? 'selected' : '' }}>Confirmée</option>
                    <option value="expédiée" {{ $order->status=='expédiée' ? 'selected' : '' }}>Expédiée</option>
                    <option value="livrée" {{ $order->status=='livrée' ? 'selected' : '' }}>Livrée</option>
                    <option value="annulée" {{ $order->status=='annulée' ? 'selected' : '' }}>Annulée</option>
                </select>
                <button type="submit" style="width:100%;background:#0a1628;color:#D4AF37;border:none;padding:10px;border-radius:6px;font-size:12px;font-weight:600;letter-spacing:1px;cursor:pointer;">
                    METTRE À JOUR
                </button>
            </form>
        </div>

        <!-- INFO PAIEMENT -->
        <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:16px;">
            <div style="font-size:11px;font-weight:700;color:#0a1628;letter-spacing:1px;margin-bottom:14px;">PAIEMENT</div>
            <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                <span style="font-size:11px;color:#aaa;">Méthode</span>
                <span style="font-size:11px;color:#0a1628;font-weight:500;">{{ strtoupper($order->payment_method) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;">
                <span style="font-size:11px;color:#aaa;">Statut</span>
                @if($order->payment_status == 'paid')
                <span style="background:#eaf5ea;color:#2d8a2d;font-size:9px;padding:3px 8px;border-radius:3px;font-weight:600;">PAYÉ</span>
                @else
                <span style="background:#fff8f0;color:#FF9800;font-size:9px;padding:3px 8px;border-radius:3px;font-weight:600;">EN ATTENTE</span>
                @endif
            </div>
        </div>

    </div>
</div>

</x-admin-layout>