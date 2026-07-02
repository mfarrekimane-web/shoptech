<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ShopTech — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family:'Inter',sans-serif; box-sizing:border-box; margin:0; padding:0; }
        body { background:#f4f6f9; display:flex; min-height:100vh; }
        a { text-decoration:none; }
        ::-webkit-scrollbar { width:3px; }
        ::-webkit-scrollbar-thumb { background:#D4AF37; border-radius:4px; }

        /* ========== SIDEBAR ========== */
        .sidebar {
            width:260px;
            min-height:100vh;
            background:#0a1628;
            position:fixed; top:0; left:0;
            display:flex; flex-direction:column;
            z-index:100;
        }

        /* LOGO */
        .s-logo {
            padding:24px 24px 20px;
            display:flex; align-items:center; justify-content:space-between;
            border-bottom:1px solid rgba(255,255,255,0.05);
        }
        .s-logo-text { display:flex; align-items:center; gap:10px; }
        .s-logo-icon {
            width:34px; height:34px;
            background:linear-gradient(135deg,#D4AF37,#f0cc60);
            border-radius:8px;
            display:flex; align-items:center; justify-content:center;
        }
        .s-logo-icon i { font-size:18px; color:#0a1628; }

        /* ADMIN CARD */
        .s-admin {
            margin:16px;
            background:rgba(212,175,55,0.08);
            border:1px solid rgba(212,175,55,0.15);
            border-radius:12px;
            padding:14px;
            display:flex; align-items:center; gap:12px;
        }
        .s-avatar {
            width:40px; height:40px;
            background:linear-gradient(135deg,#D4AF37,#f0cc60);
            border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            color:#0a1628; font-size:16px; font-weight:700;
            flex-shrink:0;
        }
        .s-admin-info { flex:1; min-width:0; }
        .s-admin-name { color:#fff; font-size:13px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .s-admin-role { color:#D4AF37; font-size:10px; letter-spacing:1px; margin-top:2px; }
        .s-admin-dot { width:8px; height:8px; background:#4CAF50; border-radius:50%; border:2px solid #0a1628; flex-shrink:0; }

        /* NAV */
        .s-nav { flex:1; overflow-y:auto; padding:8px 0 16px; }
        .s-section {
            font-size:9px; color:#2a3f5f;
            letter-spacing:2px; font-weight:600;
            padding:16px 24px 6px;
            text-transform:uppercase;
        }

        .s-item {
            display:flex; align-items:center; gap:12px;
            padding:10px 16px 10px 24px;
            color:#4a6080; font-size:12.5px; font-weight:400;
            border-left:3px solid transparent;
            transition:all 0.15s ease;
            cursor:pointer; position:relative;
            margin:1px 0;
        }
        .s-item:hover {
            color:#cbd5e1;
            background:rgba(255,255,255,0.04);
            border-left-color:rgba(212,175,55,0.5);
        }
        .s-item.active {
            color:#D4AF37;
            background:linear-gradient(90deg, rgba(212,175,55,0.12), rgba(212,175,55,0.03));
            border-left-color:#D4AF37;
            font-weight:500;
        }
        .s-item i { font-size:17px; flex-shrink:0; }
        .s-item-text { flex:1; }

        .s-badge {
            padding:2px 7px;
            border-radius:20px;
            font-size:10px; font-weight:700;
            flex-shrink:0;
        }
        .s-badge-red { background:rgba(204,68,68,0.2); color:#ff6b6b; border:1px solid rgba(204,68,68,0.3); }
        .s-badge-orange { background:rgba(255,152,0,0.2); color:#FF9800; border:1px solid rgba(255,152,0,0.3); }
        .s-badge-green { background:rgba(76,175,80,0.2); color:#4CAF50; border:1px solid rgba(76,175,80,0.3); }

        .s-divider { height:1px; background:rgba(255,255,255,0.04); margin:8px 24px; }

        /* LOGOUT */
        .s-logout {
            margin:0 16px 16px;
            display:flex; align-items:center; gap:10px;
            padding:11px 14px;
            background:rgba(204,68,68,0.08);
            border:1px solid rgba(204,68,68,0.15);
            border-radius:10px;
            color:#cc4444; font-size:12px; font-weight:500;
            cursor:pointer; transition:all 0.15s;
            width:calc(100% - 32px);
        }
        .s-logout:hover { background:rgba(204,68,68,0.15); color:#ff6b6b; }
        .s-logout i { font-size:16px; }

        /* ========== MAIN ========== */
        .main { margin-left:260px; flex:1; min-width:0; }

        .topbar {
            background:#fff;
            border-bottom:1px solid #e8eaf0;
            padding:0 28px; height:62px;
            display:flex; align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:99;
            box-shadow:0 1px 3px rgba(0,0,0,0.04);
        }

        .topbar-left { display:flex; flex-direction:column; gap:2px; }
        .topbar-title { font-size:15px; color:#0a1628; font-weight:700; }
        .topbar-date { font-size:11px; color:#94a3b8; }

        .topbar-right { display:flex; align-items:center; gap:10px; }

        .t-alert {
            display:flex; align-items:center; gap:6px;
            padding:6px 12px; border-radius:8px;
            font-size:11px; font-weight:600;
            cursor:pointer; transition:all 0.15s;
        }
        .t-alert-red { background:#fef2f2; border:1px solid #fecaca; color:#ef4444; }
        .t-alert-red:hover { background:#fee2e2; }
        .t-alert-orange { background:#fff7ed; border:1px solid #fed7aa; color:#f97316; }

        .t-btn-add {
            display:flex; align-items:center; gap:6px;
            background:#0a1628; color:#D4AF37;
            padding:8px 16px; border-radius:8px;
            font-size:11px; font-weight:600; letter-spacing:0.5px;
            transition:all 0.15s;
        }
        .t-btn-add:hover { background:#0f1f3d; }

        .t-avatar {
            width:36px; height:36px;
            background:linear-gradient(135deg,#D4AF37,#f0cc60);
            border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            color:#0a1628; font-size:14px; font-weight:700;
            cursor:pointer;
        }

        .page { padding:28px; }
        .card { background:#fff; border:1px solid #e8eaf0; border-radius:10px; box-shadow:0 1px 3px rgba(0,0,0,0.04); }
    </style>
</head>
<body>

@php
    $newComplaints = \App\Models\Complaint::where('status', 'nouveau')->count();
    $lowStock = \App\Models\Product::where('stock', '<=', 5)->count();
@endphp

<!-- ========== SIDEBAR ========== -->
<aside class="sidebar">

    <!-- LOGO -->
    <div class="s-logo">
        <div class="s-logo-text">
            <div class="s-logo-icon">
                <i class="ti ti-shopping-bag"></i>
            </div>
            <div>
                <div style="color:#fff;font-size:15px;font-weight:700;letter-spacing:1px;">Shop<span style="color:#D4AF37;">Tech</span></div>
                <div style="color:#2a3f5f;font-size:9px;letter-spacing:2px;">ADMIN PANEL</div>
            </div>
        </div>
    </div>

    <!-- ADMIN CARD -->
    <div class="s-admin">
        <div class="s-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
        <div class="s-admin-info">
            <div class="s-admin-name">{{ Auth::user()->name }}</div>
            <div class="s-admin-role">● ADMINISTRATEUR</div>
        </div>
        <div class="s-admin-dot"></div>
    </div>

    <!-- NAV -->
    <nav class="s-nav">

        <div class="s-section">Principal</div>

        <a href="{{ route('admin.dashboard') }}" class="s-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="ti ti-layout-dashboard"></i>
            <span class="s-item-text">Dashboard</span>
        </a>

        <a href="{{ route('products.index') }}" class="s-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="ti ti-package"></i>
            <span class="s-item-text">Produits</span>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="s-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="ti ti-shopping-bag"></i>
            <span class="s-item-text">Commandes</span>
        </a>

        <a href="{{ route('admin.users.index') }}" class="s-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="ti ti-users"></i>
            <span class="s-item-text">Clients</span>
        </a>

        <div class="s-divider"></div>
        <div class="s-section">Gestion</div>

        <a href="{{ route('admin.stock.index') }}" class="s-item {{ request()->routeIs('admin.stock.*') ? 'active' : '' }}">
            <i class="ti ti-arrows-exchange"></i>
            <span class="s-item-text">Stock</span>
            @if($lowStock > 0)
            <span class="s-badge s-badge-orange">{{ $lowStock }}</span>
            @endif
        </a>

        <a href="{{ route('admin.complaints.index') }}" class="s-item {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}">
            <i class="ti ti-alert-circle"></i>
            <span class="s-item-text">Réclamations</span>
            @if($newComplaints > 0)
            <span class="s-badge s-badge-red">{{ $newComplaints }}</span>
            @endif
        </a>

       <a href="{{ route('admin.payments.index') }}" class="s-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
    <i class="ti ti-credit-card"></i>
    <span class="s-item-text">Paiements</span>
</a>

        <div class="s-divider"></div>
        <div class="s-section">Compte</div>

        <a href="{{ route('admin.settings.index') }}" class="s-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
    <i class="ti ti-settings"></i>
    <span class="s-item-text">Paramètres</span>
</a>

        <a href="{{ route('products.index') }}" class="s-item">
            <i class="ti ti-eye"></i>
            <span class="s-item-text">Voir la boutique</span>
        </a>

    </nav>

    <!-- LOGOUT -->
    <form method="POST" action="{{ route('logout') }}" style="padding:0 0 0 0;">
        @csrf
        <button type="submit" class="s-logout">
            <i class="ti ti-logout"></i> Déconnexion
        </button>
    </form>

</aside>

<!-- ========== MAIN ========== -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-left">
            <div class="topbar-title">{{ $title ?? 'Dashboard' }}</div>
            <div class="topbar-date">{{ now()->isoFormat('dddd D MMMM YYYY') }}</div>
        </div>
        <div class="topbar-right">

            @if($newComplaints > 0)
            <a href="{{ route('admin.complaints.index') }}" class="t-alert t-alert-red">
                <i class="ti ti-alert-circle" style="font-size:14px;"></i>
                {{ $newComplaints }} réclamation(s)
            </a>
            @endif

            @if($lowStock > 0)
            <a href="{{ route('admin.stock.index') }}" class="t-alert t-alert-orange">
                <i class="ti ti-package" style="font-size:14px;"></i>
                {{ $lowStock }} stock(s) faible(s)
            </a>
            @endif

            @if(isset($alertsCount) && $alertsCount > 0)
            <div class="t-alert t-alert-orange">
                <i class="ti ti-bell" style="font-size:14px;"></i>
                {{ $alertsCount }} alerte(s)
            </div>
            @endif

            <a href="{{ route('products.create') }}" class="t-btn-add">
                <i class="ti ti-plus" style="font-size:14px;"></i> AJOUTER
            </a>

            <div class="t-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>

        </div>
    </div>

    <!-- PAGE CONTENT -->
    <div class="page">
        {{ $slot }}
    </div>

</div>

</body>
</html>