<x-admin-layout>

@if(session('success'))
<div style="background:#eaf5ea;border-left:4px solid #2d8a2d;color:#2d8a2d;padding:10px 16px;border-radius:4px;margin-bottom:16px;font-size:12px;">
    ✓ {{ session('success') }}
</div>
@endif
@if(session('error'))
<div style="background:#faeaea;border-left:4px solid #cc4444;color:#cc4444;padding:10px 16px;border-radius:4px;margin-bottom:16px;font-size:12px;">
    ✗ {{ session('error') }}
</div>
@endif

<!-- HEADER -->
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <div>
        <span style="color:#0a1628;font-size:14px;font-weight:700;letter-spacing:1px;">GESTION DES UTILISATEURS</span>
        <span style="color:#aaa;font-size:11px;margin-left:8px;">/ Liste & Rôles</span>
    </div>
</div>

<!-- STATS -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:16px;">
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #D4AF37;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">TOTAL UTILISATEURS</div>
        <div style="color:#0a1628;font-size:22px;font-weight:700;">{{ $stats['total'] }}</div>
    </div>
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #cc4444;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">ADMINISTRATEURS</div>
        <div style="color:#cc4444;font-size:22px;font-weight:700;">{{ $stats['admins'] }}</div>
    </div>
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #2196F3;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">CLIENTS</div>
        <div style="color:#2196F3;font-size:22px;font-weight:700;">{{ $stats['clients'] }}</div>
    </div>
</div>

<!-- TABLEAU -->
<div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;overflow:hidden;">
    <div style="padding:12px 16px;border-bottom:1px solid #f5f6fa;display:flex;justify-content:space-between;align-items:center;">
        <span style="color:#0a1628;font-size:11px;font-weight:700;letter-spacing:1px;">LISTE DES UTILISATEURS</span>
        <span style="font-size:11px;color:#aaa;">{{ $users->total() }} utilisateurs</span>
    </div>
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f8f9fc;">
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">UTILISATEUR</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">EMAIL</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">RÔLE</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">INSCRIT LE</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr style="border-bottom:1px solid #f5f6fa;" onmouseover="this.style.background='#fafbfc'" onmouseout="this.style.background='#fff'">
                <td style="padding:12px 16px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;background:#0a1628;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#D4AF37;font-size:13px;font-weight:700;flex-shrink:0;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="color:#0a1628;font-size:12px;font-weight:600;">{{ $user->name }}</div>
                            @if($user->id === auth()->id())
                            <div style="color:#D4AF37;font-size:9px;letter-spacing:1px;">VOUS</div>
                            @endif
                        </div>
                    </div>
                </td>
                <td style="padding:12px 16px;color:#666;font-size:12px;">{{ $user->email }}</td>
                <td style="padding:12px 16px;">
                    @if($user->role === 'admin')
                    <span style="background:#faeaea;color:#cc4444;font-size:9px;padding:3px 10px;border-radius:3px;font-weight:600;letter-spacing:1px;">ADMIN</span>
                    @else
                    <span style="background:#f0f7ff;color:#2196F3;font-size:9px;padding:3px 10px;border-radius:3px;font-weight:600;letter-spacing:1px;">CLIENT</span>
                    @endif
                </td>
                <td style="padding:12px 16px;color:#aaa;font-size:11px;">{{ $user->created_at->format('d/m/Y') }}</td>
                <td style="padding:12px 16px;">
                    <div style="display:flex;gap:6px;">
                        @if($user->id !== auth()->id())
                        <!-- TOGGLE ROLE -->
                        <form method="POST" action="{{ route('admin.users.toggleRole', $user) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    style="background:{{ $user->role === 'admin' ? '#fff8f0' : '#eaf5ea' }};color:{{ $user->role === 'admin' ? '#FF9800' : '#2d8a2d' }};border:1px solid {{ $user->role === 'admin' ? '#FF9800' : '#2d8a2d' }};padding:5px 10px;border-radius:3px;font-size:10px;font-weight:600;cursor:pointer;letter-spacing:1px;">
                                {{ $user->role === 'admin' ? '→ CLIENT' : '→ ADMIN' }}
                            </button>
                        </form>
                        <!-- SUPPRIMER -->
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('Supprimer cet utilisateur ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    style="background:#faeaea;color:#cc4444;border:1px solid #f0c0c0;padding:5px 10px;border-radius:3px;font-size:10px;font-weight:600;cursor:pointer;letter-spacing:1px;">
                                SUPPRIMER
                            </button>
                        </form>
                        @else
                        <span style="color:#aaa;font-size:11px;padding:5px 0;">—</span>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding:40px;text-align:center;color:#aaa;font-size:13px;">
                    <i class="ti ti-users" style="font-size:32px;display:block;margin-bottom:8px;color:#ddd;"></i>
                    Aucun utilisateur trouvé
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($users->hasPages())
    <div style="padding:16px;border-top:1px solid #f0f2f5;">
        {{ $users->links() }}
    </div>
    @endif
</div>

</x-admin-layout>