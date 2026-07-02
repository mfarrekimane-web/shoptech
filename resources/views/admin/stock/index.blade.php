<x-admin-layout>

    <!-- HEADER -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <div>
            <div style="font-size:10px;color:#D4AF37;letter-spacing:3px;margin-bottom:4px;">ADMINISTRATION</div>
            <h1 style="color:#0d1b2e;font-size:22px;font-weight:700;">GESTION DU STOCK</h1>
        </div>
    </div>

    @if(session('success'))
    <div style="background:#f0faf0;border:1px solid #4CAF50;border-left:4px solid #4CAF50;color:#2d7a2d;padding:12px 20px;border-radius:6px;margin-bottom:20px;font-size:13px;">
        ✓ {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div style="background:#fff5f5;border:1px solid #cc4444;border-left:4px solid #cc4444;color:#cc4444;padding:12px 20px;border-radius:6px;margin-bottom:20px;font-size:13px;">
        ✗ {{ session('error') }}
    </div>
    @endif

    <!-- ALERTES STOCK FAIBLE -->
    @if($lowStock->count() > 0)
    <div style="background:#fff8f0;border:1px solid #FF9800;border-left:4px solid #FF9800;padding:16px 20px;border-radius:6px;margin-bottom:24px;">
        <div style="font-size:11px;color:#FF9800;font-weight:600;letter-spacing:2px;margin-bottom:10px;">⚠ ALERTES STOCK FAIBLE</div>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
            @foreach($lowStock as $p)
            <span style="background:#fff;border:1px solid #FF9800;color:#FF9800;font-size:11px;padding:4px 12px;border-radius:20px;">
                {{ $p->name }} — {{ $p->stock }} restants
            </span>
            @endforeach
        </div>
    </div>
    @endif

    <!-- FORMULAIRES ENTRÉE / SORTIE -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:28px;">

        <!-- ENTRÉE -->
        <div class="card" style="padding:24px;">
            <div style="font-size:11px;color:#4CAF50;letter-spacing:2px;font-weight:600;margin-bottom:20px;">
                📥 NOUVEL ARRIVAGE — ENTRÉE STOCK
            </div>
            <form method="POST" action="{{ route('admin.stock.store') }}">
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;color:#666;letter-spacing:1px;display:block;margin-bottom:6px;">PRODUIT</label>
                    <select name="product_id" required style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:13px;color:#0d1b2e;outline:none;background:#fff;">
                        <option value="">Sélectionner un produit...</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} (stock actuel: {{ $product->stock }})</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;color:#666;letter-spacing:1px;display:block;margin-bottom:6px;">QUANTITÉ</label>
                    <input type="number" name="quantity" min="1" required placeholder="Ex: 50"
                           style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:13px;color:#0d1b2e;outline:none;">
                </div>
                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;color:#666;letter-spacing:1px;display:block;margin-bottom:6px;">FOURNISSEUR</label>
                    <input type="text" name="supplier" placeholder="Ex: Nike, Apple, Samsung..."
                           style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:13px;color:#0d1b2e;outline:none;">
                </div>
                <div style="margin-bottom:20px;">
                    <label style="font-size:11px;color:#666;letter-spacing:1px;display:block;margin-bottom:6px;">RAISON</label>
                    <input type="text" name="reason" placeholder="Ex: Réapprovisionnement mensuel"
                           style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:13px;color:#0d1b2e;outline:none;">
                </div>
                <button type="submit" style="width:100%;background:#0d1b2e;color:#D4AF37;border:none;padding:12px;border-radius:6px;font-size:12px;font-weight:600;letter-spacing:2px;cursor:pointer;">
                    + ENREGISTRER L'ARRIVAGE
                </button>
            </form>
        </div>

        <!-- SORTIE -->
        <div class="card" style="padding:24px;">
            <div style="font-size:11px;color:#cc4444;letter-spacing:2px;font-weight:600;margin-bottom:20px;">
                📤 SORTIE MANUELLE DE STOCK
            </div>
            <form method="POST" action="{{ route('admin.stock.sortie') }}">
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;color:#666;letter-spacing:1px;display:block;margin-bottom:6px;">PRODUIT</label>
                    <select name="product_id" required style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:13px;color:#0d1b2e;outline:none;background:#fff;">
                        <option value="">Sélectionner un produit...</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} (stock actuel: {{ $product->stock }})</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;color:#666;letter-spacing:1px;display:block;margin-bottom:6px;">QUANTITÉ</label>
                    <input type="number" name="quantity" min="1" required placeholder="Ex: 10"
                           style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:13px;color:#0d1b2e;outline:none;">
                </div>
                <div style="margin-bottom:20px;">
                    <label style="font-size:11px;color:#666;letter-spacing:1px;display:block;margin-bottom:6px;">RAISON</label>
                    <input type="text" name="reason" placeholder="Ex: Produit endommagé, retour..."
                           style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:13px;color:#0d1b2e;outline:none;">
                </div>
                <button type="submit" style="width:100%;background:#cc4444;color:#fff;border:none;padding:12px;border-radius:6px;font-size:12px;font-weight:600;letter-spacing:2px;cursor:pointer;">
                    − ENREGISTRER LA SORTIE
                </button>
            </form>
        </div>

    </div>

    <!-- HISTORIQUE DES MOUVEMENTS -->
    <div class="card" style="overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid #f0f2f5;background:#fafbfc;display:flex;justify-content:space-between;align-items:center;">
            <div style="font-size:12px;font-weight:600;color:#0d1b2e;letter-spacing:1px;">HISTORIQUE DES MOUVEMENTS</div>
            <div style="font-size:11px;color:#aaa;">{{ $movements->total() }} mouvements au total</div>
        </div>

        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#fafbfc;">
                    <th style="padding:12px 20px;font-size:10px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">DATE</th>
                    <th style="padding:12px 20px;font-size:10px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">PRODUIT</th>
                    <th style="padding:12px 20px;font-size:10px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">TYPE</th>
                    <th style="padding:12px 20px;font-size:10px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">QUANTITÉ</th>
                    <th style="padding:12px 20px;font-size:10px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">FOURNISSEUR</th>
                    <th style="padding:12px 20px;font-size:10px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">RAISON</th>
                    <th style="padding:12px 20px;font-size:10px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">PAR</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $movement)
                <tr style="border-bottom:1px solid #f0f2f5;" onmouseover="this.style.background='#fafbfc'" onmouseout="this.style.background='#fff'">
                    <td style="padding:14px 20px;font-size:12px;color:#666;">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                    <td style="padding:14px 20px;font-size:12px;font-weight:500;color:#0d1b2e;">{{ $movement->product->name }}</td>
                    <td style="padding:14px 20px;">
                        <span style="font-size:11px;padding:3px 12px;border-radius:20px;font-weight:500;
                            background:{{ $movement->type == 'entrée' ? '#f0faf0' : '#fff5f5' }};
                            color:{{ $movement->type == 'entrée' ? '#4CAF50' : '#cc4444' }};
                            border:1px solid {{ $movement->type == 'entrée' ? '#4CAF50' : '#cc4444' }};">
                            {{ $movement->type == 'entrée' ? '📥 Entrée' : '📤 Sortie' }}
                        </span>
                    </td>
                    <td style="padding:14px 20px;font-size:13px;font-weight:700;color:{{ $movement->type == 'entrée' ? '#4CAF50' : '#cc4444' }};">
                        {{ $movement->type == 'entrée' ? '+' : '-' }}{{ $movement->quantity }}
                    </td>
                    <td style="padding:14px 20px;font-size:12px;color:#666;">{{ $movement->supplier ?? '—' }}</td>
                    <td style="padding:14px 20px;font-size:12px;color:#666;">{{ $movement->reason ?? '—' }}</td>
                    <td style="padding:14px 20px;font-size:12px;color:#666;">{{ $movement->user->name ?? 'Système' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding:40px;text-align:center;color:#aaa;font-size:13px;">
                        <i class="ti ti-inbox" style="font-size:32px;display:block;margin-bottom:8px;color:#ddd;"></i>
                        Aucun mouvement enregistré
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- PAGINATION -->
        @if($movements->hasPages())
        <div style="padding:16px 20px;border-top:1px solid #f0f2f5;">
            {{ $movements->links() }}
        </div>
        @endif
    </div>

</x-admin-layout>