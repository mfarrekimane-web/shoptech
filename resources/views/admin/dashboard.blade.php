<x-admin-layout :alertsCount="$lowStockProducts->count()">

    <!-- HEADER -->
    <div style="margin-bottom:24px;">
        <div style="font-size:11px;color:#D4AF37;letter-spacing:3px;margin-bottom:4px;">VUE GÉNÉRALE</div>
        <h1 style="color:#0d1b2e;font-size:22px;font-weight:700;">DASHBOARD</h1>
    </div>

    <!-- CARDS -->
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">

        <div class="card" style="padding:20px;">
            <div style="font-size:10px;color:#aaa;letter-spacing:2px;margin-bottom:8px;">CHIFFRE D'AFFAIRES</div>
            <div style="font-size:26px;font-weight:700;color:#0d1b2e;">{{ number_format($totalRevenue, 0) }}</div>
            <div style="font-size:12px;color:#D4AF37;font-weight:500;margin-bottom:8px;">MAD</div>
            <div style="font-size:11px;color:#4CAF50;">↑ +12% ce mois</div>
        </div>

        <div class="card" style="padding:20px;">
            <div style="font-size:10px;color:#aaa;letter-spacing:2px;margin-bottom:8px;">COMMANDES</div>
            <div style="font-size:26px;font-weight:700;color:#0d1b2e;">{{ $totalOrders }}</div>
            <div style="font-size:12px;color:#4CAF50;font-weight:500;margin-bottom:8px;">Total</div>
            <div style="font-size:11px;color:#4CAF50;">↑ +8% ce mois</div>
        </div>

        <div class="card" style="padding:20px;">
            <div style="font-size:10px;color:#aaa;letter-spacing:2px;margin-bottom:8px;">CLIENTS</div>
            <div style="font-size:26px;font-weight:700;color:#0d1b2e;">{{ $totalClients }}</div>
            <div style="font-size:12px;color:#2196F3;font-weight:500;margin-bottom:8px;">Inscrits</div>
            <div style="font-size:11px;color:#4CAF50;">↑ +5 nouveaux</div>
        </div>

        <div class="card" style="padding:20px;">
            <div style="font-size:10px;color:#aaa;letter-spacing:2px;margin-bottom:8px;">PRODUITS</div>
            <div style="font-size:26px;font-weight:700;color:#0d1b2e;">{{ $totalProducts }}</div>
            <div style="font-size:12px;color:#9C27B0;font-weight:500;margin-bottom:8px;">Actifs</div>
            @if($outOfStockProducts > 0)
            <div style="font-size:11px;color:#cc4444;">↓ {{ $outOfStockProducts }} en rupture</div>
            @endif
        </div>

    </div>

    <!-- GRAPHIQUE + COMMANDES -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">

        <!-- VENTES PAR MOIS -->
        <div class="card" style="padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <div style="font-size:12px;font-weight:600;color:#0d1b2e;letter-spacing:1px;">VENTES PAR MOIS</div>
                <a href="#" style="font-size:10px;color:#D4AF37;font-weight:500;letter-spacing:1px;">VOIR TOUT</a>
            </div>
            <div style="height:160px;display:flex;align-items:flex-end;gap:8px;padding-bottom:20px;border-bottom:1px solid #f0f2f5;">
                @php
                    $months = ['JAN','FÉV','MAR','AVR','MAI','JUN','JUI','AOÛ','SEP','OCT','NOV','DÉC'];
                    $maxVal = $salesByMonth->max('total') ?: 1;
                @endphp
                @foreach($months as $i => $month)
                @php
                    $sale = $salesByMonth->firstWhere('month', $i+1);
                    $height = $sale ? round(($sale->total / $maxVal) * 120) : 8;
                    $isActive = $sale && $sale->total > 0;
                @endphp
                <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;">
                    <div style="width:100%;height:{{ $height }}px;background:{{ $isActive ? '#D4AF37' : '#e8eaf0' }};border-radius:3px 3px 0 0;transition:height 0.3s;"></div>
                    <div style="font-size:8px;color:#aaa;letter-spacing:0.5px;">{{ $month }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- DERNIÈRES COMMANDES -->
        <div class="card" style="overflow:hidden;">
            <div style="padding:16px 20px;border-bottom:1px solid #f0f2f5;display:flex;justify-content:space-between;align-items:center;">
                <div style="font-size:12px;font-weight:600;color:#0d1b2e;letter-spacing:1px;">DERNIÈRES COMMANDES</div>
                <a href="#" style="font-size:10px;color:#D4AF37;font-weight:500;letter-spacing:1px;">VOIR TOUT</a>
            </div>
            @if($lastOrders->isEmpty())
            <div style="padding:24px;text-align:center;color:#aaa;font-size:12px;">Aucune commande</div>
            @else
            @foreach($lastOrders as $order)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 20px;border-bottom:1px solid #f8f9fa;">
                <div>
                    <div style="font-size:12px;font-weight:600;color:#0d1b2e;">#CMD-00{{ $order->id }}</div>
                    <div style="font-size:11px;color:#aaa;margin-top:1px;">{{ $order->user->name }}</div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:12px;font-weight:600;color:#D4AF37;">{{ number_format($order->total, 0) }} MAD</div>
                    @php
                        $statusColors = ['en_attente'=>'#FF9800','confirmée'=>'#2196F3','livrée'=>'#4CAF50','annulée'=>'#cc4444'];
                        $statusBg = ['en_attente'=>'#fff8f0','confirmée'=>'#f0f7ff','livrée'=>'#f0faf0','annulée'=>'#fff5f5'];
                        $color = $statusColors[$order->status] ?? '#aaa';
                        $bg = $statusBg[$order->status] ?? '#f5f5f5';
                    @endphp
                    <span style="font-size:10px;color:{{ $color }};background:{{ $bg }};padding:2px 8px;border-radius:4px;font-weight:500;">
                        {{ strtoupper($order->status) }}
                    </span>
                </div>
            </div>
            @endforeach
            @endif
        </div>

    </div>

    <!-- TOP PRODUITS + ALERTES STOCK -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

        <!-- TOP PRODUITS -->
        <div class="card" style="overflow:hidden;">
            <div style="padding:16px 20px;border-bottom:1px solid #f0f2f5;display:flex;justify-content:space-between;align-items:center;">
                <div style="font-size:12px;font-weight:600;color:#0d1b2e;letter-spacing:1px;">TOP PRODUITS</div>
                <a href="{{ route('products.index') }}" style="font-size:10px;color:#D4AF37;font-weight:500;letter-spacing:1px;">VOIR TOUT</a>
            </div>
            @forelse($topProducts ?? [] as $i => $product)
            <div style="display:flex;align-items:center;gap:14px;padding:12px 20px;border-bottom:1px solid #f8f9fa;">
                <div style="font-size:16px;font-weight:700;color:#D4AF37;width:20px;">{{ $i+1 }}</div>
                <div style="flex:1;">
                    <div style="font-size:12px;font-weight:600;color:#0d1b2e;">{{ $product->name }}</div>
                    <div style="font-size:10px;color:#aaa;">{{ strtoupper($product->category->name ?? '') }}</div>
                </div>
                <div style="font-size:12px;color:#666;">{{ $product->orders_count ?? 0 }} ventes</div>
            </div>
            @empty
            <div style="padding:24px;text-align:center;color:#aaa;font-size:12px;">Aucune vente enregistrée</div>
            @endforelse
        </div>

        <!-- ALERTES STOCK -->
        <div class="card" style="overflow:hidden;">
            <div style="padding:16px 20px;border-bottom:1px solid #f0f2f5;display:flex;justify-content:space-between;align-items:center;">
                <div style="font-size:12px;font-weight:600;color:#0d1b2e;letter-spacing:1px;">ALERTES STOCK</div>
                <a href="{{ route('products.index') }}" style="font-size:10px;color:#D4AF37;font-weight:500;letter-spacing:1px;">GÉRER</a>
            </div>
            @if($lowStockProducts->isEmpty())
            <div style="padding:24px;text-align:center;color:#4CAF50;font-size:12px;">
                <i class="ti ti-circle-check" style="font-size:24px;display:block;margin-bottom:6px;"></i>
                Tous les stocks sont suffisants
            </div>
            @else
            @foreach($lowStockProducts as $product)
            @php $pct = min(100, ($product->stock / 10) * 100); @endphp
            <div style="padding:12px 20px;border-bottom:1px solid #f8f9fa;">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                    <span style="font-size:12px;font-weight:500;color:#0d1b2e;">{{ $product->name }}</span>
                    <span style="font-size:12px;font-weight:600;color:{{ $product->stock <= 3 ? '#cc4444' : '#FF9800' }};">{{ $product->stock }} restants</span>
                </div>
                <div style="height:4px;background:#f0f2f5;border-radius:2px;">
                    <div style="height:4px;width:{{ $pct }}%;background:{{ $product->stock <= 3 ? '#cc4444' : '#FF9800' }};border-radius:2px;"></div>
                </div>
            </div>
            @endforeach
            @endif
        </div>

    </div>

</x-admin-layout>