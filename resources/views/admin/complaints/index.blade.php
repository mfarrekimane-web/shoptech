<x-admin-layout>

@if(session('success'))
<div style="background:#eaf5ea;border-left:4px solid #2d8a2d;color:#2d8a2d;padding:10px 16px;border-radius:4px;margin-bottom:16px;font-size:12px;">
    ✓ {{ session('success') }}
</div>
@endif

<!-- HEADER -->
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <div>
        <span style="color:#0a1628;font-size:14px;font-weight:700;letter-spacing:1px;">RÉCLAMATIONS</span>
        <span style="color:#aaa;font-size:11px;margin-left:8px;">/ Gestion & Suivi</span>
    </div>
</div>

<!-- STATS -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:16px;">
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #D4AF37;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">TOTAL</div>
        <div style="color:#0a1628;font-size:22px;font-weight:700;">{{ $stats['total'] }}</div>
    </div>
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #cc4444;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">NOUVEAUX</div>
        <div style="color:#cc4444;font-size:22px;font-weight:700;">{{ $stats['nouveau'] }}</div>
    </div>
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #FF9800;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">EN TRAITEMENT</div>
        <div style="color:#FF9800;font-size:22px;font-weight:700;">{{ $stats['en_traitement'] }}</div>
    </div>
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;padding:14px;border-left:3px solid #2d8a2d;">
        <div style="color:#999;font-size:9px;letter-spacing:2px;margin-bottom:6px;">RÉSOLUS</div>
        <div style="color:#2d8a2d;font-size:22px;font-weight:700;">{{ $stats['résolu'] }}</div>
    </div>
</div>

<!-- TABLEAU -->
<div style="background:#fff;border:1px solid #e8eaf0;border-radius:6px;overflow:hidden;">
    <div style="padding:12px 16px;border-bottom:1px solid #f5f6fa;display:flex;justify-content:space-between;align-items:center;">
        <span style="color:#0a1628;font-size:11px;font-weight:700;letter-spacing:1px;">LISTE DES RÉCLAMATIONS</span>
        <span style="font-size:11px;color:#aaa;">{{ $complaints->total() }} réclamations</span>
    </div>
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f8f9fc;">
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">CLIENT</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">PRODUIT</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">SUJET</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">MESSAGE</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">STATUT</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">DATE</th>
                <th style="padding:10px 16px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;">ACTION</th>
            </tr>
        </thead>
        <tbody>
            @forelse($complaints as $complaint)
            @php
                $statusColors = [
                    'nouveau'       => ['bg'=>'#faeaea','color'=>'#cc4444'],
                    'en_traitement' => ['bg'=>'#fff8f0','color'=>'#FF9800'],
                    'résolu'        => ['bg'=>'#eaf5ea','color'=>'#2d8a2d'],
                ];
                $sc = $statusColors[$complaint->status] ?? ['bg'=>'#f5f5f5','color'=>'#aaa'];
            @endphp
            <tr style="border-bottom:1px solid #f5f6fa;" onmouseover="this.style.background='#fafbfc'" onmouseout="this.style.background='#fff'">
                <td style="padding:12px 16px;">
                    <div style="color:#0a1628;font-size:12px;font-weight:600;">{{ $complaint->user->name }}</div>
                    <div style="color:#aaa;font-size:10px;">{{ $complaint->user->email }}</div>
                </td>
                <td style="padding:12px 16px;">
                    <div style="color:#0a1628;font-size:12px;font-weight:500;">{{ $complaint->product->name }}</div>
                    @if($complaint->from_review)
                    <div style="color:#D4AF37;font-size:10px;">⭐ Via avis ({{ $complaint->review_rating }}/5)</div>
                    @endif
                </td>
                <td style="padding:12px 16px;color:#666;font-size:12px;">{{ $complaint->subject }}</td>
                <td style="padding:12px 16px;color:#666;font-size:11px;max-width:200px;">
                    <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $complaint->message }}</div>
                </td>
                <td style="padding:12px 16px;">
                    <span style="font-size:10px;padding:3px 10px;border-radius:20px;font-weight:600;background:{{ $sc['bg'] }};color:{{ $sc['color'] }};">
                        {{ strtoupper($complaint->status) }}
                    </span>
                </td>
                <td style="padding:12px 16px;color:#aaa;font-size:11px;">{{ $complaint->created_at->format('d/m/Y') }}</td>
                <td style="padding:12px 16px;">
                    <form method="POST" action="{{ route('admin.complaints.status', $complaint) }}">
                        @csrf
                        @method('PATCH')
                        <select name="status" onchange="this.form.submit()"
                                style="background:#f8f9fc;border:1px solid #e8eaf0;padding:5px 8px;border-radius:4px;font-size:11px;color:#0a1628;outline:none;cursor:pointer;">
                            <option value="nouveau" {{ $complaint->status == 'nouveau' ? 'selected' : '' }}>Nouveau</option>
                            <option value="en_traitement" {{ $complaint->status == 'en_traitement' ? 'selected' : '' }}>En traitement</option>
                            <option value="résolu" {{ $complaint->status == 'résolu' ? 'selected' : '' }}>Résolu</option>
                        </select>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding:40px;text-align:center;color:#aaa;font-size:13px;">
                    <i class="ti ti-mood-happy" style="font-size:32px;display:block;margin-bottom:8px;color:#ddd;"></i>
                    Aucune réclamation — tout va bien !
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($complaints->hasPages())
    <div style="padding:16px;border-top:1px solid #f0f2f5;">
        {{ $complaints->links() }}
    </div>
    @endif
</div>

</x-admin-layout>