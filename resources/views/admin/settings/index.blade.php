<x-admin-layout>

@if(session('success'))
<div style="background:#eaf5ea;border-left:4px solid #2d8a2d;color:#2d8a2d;padding:12px 20px;border-radius:8px;margin-bottom:24px;font-size:12px;display:flex;align-items:center;gap:8px;">
    <i class="ti ti-circle-check" style="font-size:16px;"></i> {{ session('success') }}
</div>
@endif

<!-- HERO PROFIL -->
<div style="background:#fff;border:1px solid #e8eaf0;border-radius:16px;padding:24px 28px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 12px rgba(10,22,40,0.04);">
    
    <div style="display:flex;align-items:center;gap:20px;">
        <!-- PHOTO -->
        <div style="position:relative;flex-shrink:0;">
            <div style="width:80px;height:80px;border-radius:50%;border:3px solid #e8eaf0;overflow:hidden;background:linear-gradient(135deg,#D4AF37,#f0cc60);">
                @if($admin->avatar)
                <img src="{{ Storage::url($admin->avatar) }}" style="width:100%;height:100%;object-fit:cover;">
                @else
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:700;color:#0a1628;">
                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                </div>
                @endif
            </div>
            <form method="POST" action="{{ route('admin.settings.avatar') }}" enctype="multipart/form-data" id="avatar-form">
                @csrf
                <label for="avatar-input" style="position:absolute;bottom:0;right:0;width:26px;height:26px;background:#0a1628;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;border:2px solid #fff;">
                    <i class="ti ti-camera" style="font-size:12px;color:#D4AF37;"></i>
                </label>
                <input type="file" id="avatar-input" name="avatar" accept="image/*" style="display:none;" onchange="document.getElementById('avatar-form').submit()">
            </form>
            <div style="position:absolute;top:2px;right:2px;width:14px;height:14px;background:#2d8a2d;border-radius:50%;border:2px solid #fff;"></div>
        </div>

        <!-- INFOS -->
        <div>
            <div style="color:#0a1628;font-size:20px;font-weight:700;margin-bottom:4px;">{{ $admin->name }}</div>
            <div style="color:#aaa;font-size:13px;margin-bottom:10px;">{{ $admin->email }}</div>
            <div style="display:flex;gap:8px;">
                <span style="background:#f0f2f7;color:#0a1628;font-size:10px;padding:4px 12px;border-radius:20px;font-weight:600;letter-spacing:1px;">👑 ADMINISTRATEUR</span>
                <span style="background:#eaf5ea;color:#2d8a2d;font-size:10px;padding:4px 12px;border-radius:20px;font-weight:600;letter-spacing:1px;border:1px solid #c0dfc0;">● EN LIGNE</span>
                <span style="background:#f8f9fc;color:#aaa;font-size:10px;padding:4px 12px;border-radius:20px;font-weight:600;letter-spacing:1px;border:1px solid #e8eaf0;">Depuis {{ $admin->created_at->format('M Y') }}</span>
            </div>
        </div>
    </div>

    <!-- STATS -->
    <div style="display:flex;gap:16px;">
        @foreach([
            ['val' => \App\Models\Product::count(), 'label' => 'PRODUITS', 'icon' => 'ti-package'],
            ['val' => \App\Models\Order::count(), 'label' => 'COMMANDES', 'icon' => 'ti-shopping-cart'],
            ['val' => \App\Models\User::where('role','client')->count(), 'label' => 'CLIENTS', 'icon' => 'ti-users'],
        ] as $stat)
        <div style="background:#f8f9fc;border:1px solid #e8eaf0;border-radius:12px;padding:16px 20px;text-align:center;min-width:90px;">
            <i class="ti {{ $stat['icon'] }}" style="font-size:20px;color:#D4AF37;display:block;margin-bottom:8px;"></i>
            <div style="color:#0a1628;font-size:20px;font-weight:700;">{{ $stat['val'] }}</div>
            <div style="color:#aaa;font-size:9px;letter-spacing:2px;margin-top:4px;">{{ $stat['label'] }}</div>
        </div>
        @endforeach
    </div>

</div>

<!-- GRILLE PRINCIPALE -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">

    <!-- MODIFIER PROFIL -->
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(10,22,40,0.04);">
        <div style="padding:20px 24px;border-bottom:1px solid #f0f2f5;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;background:linear-gradient(135deg,#0a1628,#1a3050);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <i class="ti ti-user-edit" style="font-size:18px;color:#D4AF37;"></i>
            </div>
            <div>
                <div style="color:#0a1628;font-size:13px;font-weight:700;letter-spacing:1px;">MODIFIER LE PROFIL</div>
                <div style="color:#aaa;font-size:11px;margin-top:2px;">Mettez à jour vos informations</div>
            </div>
        </div>
        <div style="padding:24px;">
            <form method="POST" action="{{ route('admin.settings.profile') }}">
                @csrf
                @foreach([
                    ['name'=>'name','label'=>'NOM COMPLET','type'=>'text','value'=>$admin->name,'icon'=>'ti-user','placeholder'=>'Votre nom'],
                    ['name'=>'email','label'=>'ADRESSE EMAIL','type'=>'email','value'=>$admin->email,'icon'=>'ti-mail','placeholder'=>'votre@email.com'],
                ] as $field)
                <div style="margin-bottom:18px;">
                    <label style="font-size:10px;color:#888;letter-spacing:2px;display:block;margin-bottom:8px;font-weight:600;">{{ $field['label'] }}</label>
                    <div style="position:relative;">
                        <i class="ti {{ $field['icon'] }}" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:16px;color:#ccc;pointer-events:none;"></i>
                        <input type="{{ $field['type'] }}" name="{{ $field['name'] }}" value="{{ $field['value'] }}" placeholder="{{ $field['placeholder'] }}" required
                               style="width:100%;padding:12px 14px 12px 42px;border:1.5px solid #e8eaf0;border-radius:10px;font-size:13px;color:#0a1628;outline:none;background:#f8f9fc;transition:all 0.2s;"
                               onfocus="this.style.borderColor='#0a1628';this.style.background='#fff';this.style.boxShadow='0 0 0 3px rgba(10,22,40,0.06)'"
                               onblur="this.style.borderColor='#e8eaf0';this.style.background='#f8f9fc';this.style.boxShadow='none'">
                    </div>
                </div>
                @endforeach

                <div style="height:1px;background:linear-gradient(to right,transparent,#e8eaf0,transparent);margin:20px 0;"></div>

                @foreach([
                    ['name'=>'password','label'=>'NOUVEAU MOT DE PASSE','placeholder'=>'Laisser vide pour ne pas changer','icon'=>'ti-lock'],
                    ['name'=>'password_confirmation','label'=>'CONFIRMER MOT DE PASSE','placeholder'=>'Confirmer le mot de passe','icon'=>'ti-lock-check'],
                ] as $field)
                <div style="margin-bottom:18px;">
                    <label style="font-size:10px;color:#888;letter-spacing:2px;display:block;margin-bottom:8px;font-weight:600;">{{ $field['label'] }}</label>
                    <div style="position:relative;">
                        <i class="ti {{ $field['icon'] }}" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:16px;color:#ccc;pointer-events:none;"></i>
                        <input type="password" name="{{ $field['name'] }}" placeholder="{{ $field['placeholder'] }}"
                               style="width:100%;padding:12px 14px 12px 42px;border:1.5px solid #e8eaf0;border-radius:10px;font-size:13px;color:#0a1628;outline:none;background:#f8f9fc;transition:all 0.2s;"
                               onfocus="this.style.borderColor='#0a1628';this.style.background='#fff';this.style.boxShadow='0 0 0 3px rgba(10,22,40,0.06)'"
                               onblur="this.style.borderColor='#e8eaf0';this.style.background='#f8f9fc';this.style.boxShadow='none'">
                    </div>
                </div>
                @endforeach

                <button type="submit" style="width:100%;background:linear-gradient(135deg,#0a1628,#1a3050);color:#D4AF37;border:none;padding:14px;border-radius:10px;font-size:11px;font-weight:700;letter-spacing:2px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:8px;box-shadow:0 4px 16px rgba(10,22,40,0.2);">
                    <i class="ti ti-device-floppy" style="font-size:16px;"></i> SAUVEGARDER LE PROFIL
                </button>
            </form>
        </div>
    </div>

    <!-- INFORMATIONS BOUTIQUE -->
    <div style="background:#fff;border:1px solid #e8eaf0;border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(10,22,40,0.04);">
        <div style="padding:20px 24px;border-bottom:1px solid #f0f2f5;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;background:linear-gradient(135deg,#0a1628,#1a3050);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <i class="ti ti-building-store" style="font-size:18px;color:#D4AF37;"></i>
            </div>
            <div>
                <div style="color:#0a1628;font-size:13px;font-weight:700;letter-spacing:1px;">INFORMATIONS BOUTIQUE</div>
                <div style="color:#aaa;font-size:11px;margin-top:2px;">Configuration de votre boutique</div>
            </div>
        </div>
        <div style="padding:20px;">
            @foreach([
                ['icon'=>'ti-building-store','label'=>'NOM DE LA BOUTIQUE','value'=>'ShopTech','color'=>'#D4AF37'],
                ['icon'=>'ti-mail','label'=>'EMAIL SUPPORT','value'=>'support@shoptech.ma','color'=>'#D4AF37'],
                ['icon'=>'ti-phone','label'=>'TÉLÉPHONE','value'=>'+212 6XX XXX XXX','color'=>'#D4AF37'],
                ['icon'=>'ti-map-pin','label'=>'ADRESSE','value'=>'Marrakech, Maroc','color'=>'#D4AF37'],
            ] as $info)
            <div style="display:flex;align-items:center;gap:14px;padding:14px 16px;background:#f8f9fc;border-radius:12px;margin-bottom:10px;border:1px solid #f0f2f5;transition:all 0.2s;"
                 onmouseover="this.style.borderColor='#e0e4f0';this.style.background='#f0f2f7'"
                 onmouseout="this.style.borderColor='#f0f2f5';this.style.background='#f8f9fc'">
                <div style="width:40px;height:40px;background:#fff;border:1px solid #e8eaf0;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="ti {{ $info['icon'] }}" style="font-size:18px;color:{{ $info['color'] }};"></i>
                </div>
                <div style="flex:1;">
                    <div style="color:#aaa;font-size:9px;letter-spacing:2px;margin-bottom:3px;">{{ $info['label'] }}</div>
                    <div style="color:#0a1628;font-size:13px;font-weight:600;">{{ $info['value'] }}</div>
                </div>
            </div>
            @endforeach

            <div style="display:flex;align-items:center;gap:14px;padding:14px 16px;background:linear-gradient(135deg,#eaf5ea,#f0fff0);border-radius:12px;border:1px solid #b8ddb8;">
                <div style="width:40px;height:40px;background:#fff;border:1px solid #c0dfc0;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="ti ti-credit-card" style="font-size:18px;color:#2d8a2d;"></i>
                </div>
                <div style="flex:1;">
                    <div style="color:#2d8a2d;font-size:9px;letter-spacing:2px;margin-bottom:3px;">PAIEMENT STRIPE</div>
                    <div style="color:#0a1628;font-size:13px;font-weight:600;">Mode Test Activé</div>
                </div>
                <div style="display:flex;align-items:center;gap:6px;background:#2d8a2d;color:#fff;font-size:10px;padding:6px 14px;border-radius:20px;font-weight:600;letter-spacing:1px;">
                    <div style="width:7px;height:7px;background:#fff;border-radius:50%;animation:pulse 2s infinite;"></div>
                    ACTIF
                </div>
            </div>
        </div>
    </div>

</div>

<!-- FOURNISSEURS -->
<div style="background:#fff;border:1px solid #e8eaf0;border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(10,22,40,0.04);">
    <div style="padding:20px 24px;border-bottom:1px solid #f0f2f5;display:flex;justify-content:space-between;align-items:center;">
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;background:linear-gradient(135deg,#0a1628,#1a3050);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <i class="ti ti-truck" style="font-size:18px;color:#D4AF37;"></i>
            </div>
            <div>
                <div style="color:#0a1628;font-size:13px;font-weight:700;letter-spacing:1px;">FOURNISSEURS</div>
                <div style="color:#aaa;font-size:11px;margin-top:2px;">{{ $suppliers->count() }} fournisseur(s) enregistré(s)</div>
            </div>
        </div>
        <button onclick="document.getElementById('modal-supplier').style.display='flex'"
                style="background:linear-gradient(135deg,#0a1628,#1a3050);color:#D4AF37;border:none;padding:11px 20px;border-radius:10px;font-size:11px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:8px;letter-spacing:1px;box-shadow:0 4px 16px rgba(10,22,40,0.2);">
            <i class="ti ti-plus" style="font-size:15px;"></i> AJOUTER
        </button>
    </div>

    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f8f9fc;">
                <th style="padding:12px 20px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;border-bottom:1px solid #f0f2f5;">FOURNISSEUR</th>
                <th style="padding:12px 20px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;border-bottom:1px solid #f0f2f5;">CONTACT</th>
                <th style="padding:12px 20px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;border-bottom:1px solid #f0f2f5;">PAYS</th>
                <th style="padding:12px 20px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;border-bottom:1px solid #f0f2f5;">PRODUITS FOURNIS</th>
                <th style="padding:12px 20px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;border-bottom:1px solid #f0f2f5;">STATUT</th>
                <th style="padding:12px 20px;font-size:9px;color:#aaa;letter-spacing:2px;text-align:left;font-weight:600;border-bottom:1px solid #f0f2f5;">ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
            <tr style="border-bottom:1px solid #f5f6fa;transition:background 0.15s;"
                onmouseover="this.style.background='#fafbfc'"
                onmouseout="this.style.background='transparent'">
                <td style="padding:16px 20px;">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:44px;height:44px;background:linear-gradient(135deg,#0a1628,#1a3050);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#D4AF37;font-size:17px;font-weight:700;flex-shrink:0;box-shadow:0 2px 8px rgba(10,22,40,0.15);">
                            {{ strtoupper(substr($supplier->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="color:#0a1628;font-size:13px;font-weight:700;">{{ $supplier->name }}</div>
                            @if($supplier->address)
                            <div style="color:#aaa;font-size:10px;margin-top:2px;display:flex;align-items:center;gap:4px;">
                                <i class="ti ti-map-pin" style="font-size:11px;color:#D4AF37;"></i>
                                {{ $supplier->address }}
                            </div>
                            @endif
                        </div>
                    </div>
                </td>
                <td style="padding:16px 20px;">
                    <div style="color:#0a1628;font-size:12px;font-weight:500;">{{ $supplier->email ?? '—' }}</div>
                    <div style="color:#aaa;font-size:11px;margin-top:3px;display:flex;align-items:center;gap:4px;">
                        @if($supplier->phone)
                        <i class="ti ti-phone" style="font-size:11px;color:#D4AF37;"></i>
                        {{ $supplier->phone }}
                        @endif
                    </div>
                </td>
                <td style="padding:16px 20px;">
                    <div style="display:flex;align-items:center;gap:6px;background:#f8f9fc;border:1px solid #e8eaf0;padding:6px 12px;border-radius:20px;width:fit-content;">
                        <i class="ti ti-map-pin" style="font-size:12px;color:#D4AF37;"></i>
                        <span style="color:#0a1628;font-size:11px;font-weight:500;">{{ $supplier->country }}</span>
                    </div>
                </td>
                <td style="padding:16px 20px;">
                    <div style="color:#666;font-size:11px;max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $supplier->products_supplied ?? '—' }}
                    </div>
                </td>
                <td style="padding:16px 20px;">
                    @if($supplier->status == 'actif')
                    <div style="display:flex;align-items:center;gap:6px;background:#eaf5ea;border:1px solid #c0dfc0;padding:6px 14px;border-radius:20px;width:fit-content;">
                        <div style="width:7px;height:7px;background:#2d8a2d;border-radius:50%;"></div>
                        <span style="color:#2d8a2d;font-size:10px;font-weight:700;letter-spacing:1px;">ACTIF</span>
                    </div>
                    @else
                    <div style="display:flex;align-items:center;gap:6px;background:#f5f5f5;border:1px solid #e0e0e0;padding:6px 14px;border-radius:20px;width:fit-content;">
                        <div style="width:7px;height:7px;background:#aaa;border-radius:50%;"></div>
                        <span style="color:#aaa;font-size:10px;font-weight:700;letter-spacing:1px;">INACTIF</span>
                    </div>
                    @endif
                </td>
                <td style="padding:16px 20px;">
                    <div style="display:flex;gap:8px;align-items:center;">
                        <form method="POST" action="{{ route('admin.settings.suppliers.status', $supplier) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                style="background:{{ $supplier->status == 'actif' ? '#faeaea' : '#eaf5ea' }};
                                       color:{{ $supplier->status == 'actif' ? '#cc4444' : '#2d8a2d' }};
                                       border:1px solid {{ $supplier->status == 'actif' ? '#f0c0c0' : '#c0dfc0' }};
                                       padding:7px 14px;border-radius:8px;font-size:10px;font-weight:700;cursor:pointer;letter-spacing:1px;display:flex;align-items:center;gap:5px;">
                                <i class="ti {{ $supplier->status == 'actif' ? 'ti-player-pause' : 'ti-player-play' }}" style="font-size:12px;"></i>
                                {{ $supplier->status == 'actif' ? 'DÉSACTIVER' : 'ACTIVER' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.settings.suppliers.destroy', $supplier) }}" onsubmit="return confirm('Supprimer ce fournisseur ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                style="background:#f8f9fc;color:#aaa;border:1px solid #e8eaf0;padding:7px 12px;border-radius:8px;font-size:12px;cursor:pointer;display:flex;align-items:center;gap:5px;"
                                onmouseover="this.style.background='#faeaea';this.style.color='#cc4444';this.style.borderColor='#f0c0c0'"
                                onmouseout="this.style.background='#f8f9fc';this.style.color='#aaa';this.style.borderColor='#e8eaf0'">
                                <i class="ti ti-trash" style="font-size:14px;"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding:60px;text-align:center;">
                    <div style="width:60px;height:60px;background:#f0f2f7;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                        <i class="ti ti-truck" style="font-size:28px;color:#ddd;"></i>
                    </div>
                    <div style="color:#0a1628;font-size:14px;font-weight:600;margin-bottom:6px;">Aucun fournisseur</div>
                    <div style="color:#aaa;font-size:12px;">Cliquez sur "Ajouter" pour enregistrer votre premier fournisseur</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- MODAL FOURNISSEUR -->
<div id="modal-supplier" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(10,22,40,0.7);z-index:999;align-items:center;justify-content:center;backdrop-filter:blur(6px);">
    <div style="background:#fff;border-radius:20px;padding:36px;width:520px;box-shadow:0 32px 100px rgba(10,22,40,0.4);">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:28px;">
            <div>
                <div style="color:#0a1628;font-size:16px;font-weight:700;letter-spacing:1px;margin-bottom:4px;">AJOUTER UN FOURNISSEUR</div>
                <div style="color:#aaa;font-size:12px;">Remplissez les informations du nouveau fournisseur</div>
            </div>
            <button onclick="document.getElementById('modal-supplier').style.display='none'"
                    style="background:#f0f2f7;border:none;width:36px;height:36px;border-radius:10px;font-size:18px;color:#888;cursor:pointer;display:flex;align-items:center;justify-content:center;">✕</button>
        </div>
        <form method="POST" action="{{ route('admin.settings.suppliers.store') }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px;">
                @foreach([
                    ['name'=>'name','label'=>'NOM *','placeholder'=>'Ex: Nike International','required'=>true],
                    ['name'=>'email','label'=>'EMAIL','placeholder'=>'contact@fournisseur.com','required'=>false],
                    ['name'=>'phone','label'=>'TÉLÉPHONE','placeholder'=>'+212 6XX XXX XXX','required'=>false],
                    ['name'=>'country','label'=>'PAYS','placeholder'=>'Maroc','required'=>false,'value'=>'Maroc'],
                ] as $f)
                <div>
                    <label style="font-size:10px;color:#888;letter-spacing:1px;display:block;margin-bottom:7px;font-weight:600;">{{ $f['label'] }}</label>
                    <input type="text" name="{{ $f['name'] }}" placeholder="{{ $f['placeholder'] }}"
                           value="{{ $f['value'] ?? '' }}" {{ $f['required'] ? 'required' : '' }}
                           style="width:100%;padding:11px 14px;border:1.5px solid #e8eaf0;border-radius:10px;font-size:12px;color:#0a1628;outline:none;background:#f8f9fc;"
                           onfocus="this.style.borderColor='#0a1628';this.style.background='#fff'"
                           onblur="this.style.borderColor='#e8eaf0';this.style.background='#f8f9fc'">
                </div>
                @endforeach
            </div>
            @foreach([
                ['name'=>'address','label'=>'ADRESSE','placeholder'=>'Adresse complète du fournisseur'],
                ['name'=>'products_supplied','label'=>'PRODUITS FOURNIS','placeholder'=>'Ex: Chaussures, Vêtements sport...'],
            ] as $f)
            <div style="margin-bottom:14px;">
                <label style="font-size:10px;color:#888;letter-spacing:1px;display:block;margin-bottom:7px;font-weight:600;">{{ $f['label'] }}</label>
                <input type="text" name="{{ $f['name'] }}" placeholder="{{ $f['placeholder'] }}"
                       style="width:100%;padding:11px 14px;border:1.5px solid #e8eaf0;border-radius:10px;font-size:12px;color:#0a1628;outline:none;background:#f8f9fc;"
                       onfocus="this.style.borderColor='#0a1628';this.style.background='#fff'"
                       onblur="this.style.borderColor='#e8eaf0';this.style.background='#f8f9fc'">
            </div>
            @endforeach
            <button type="submit" style="width:100%;background:linear-gradient(135deg,#0a1628,#1a3050);color:#D4AF37;border:none;padding:14px;border-radius:12px;font-size:12px;font-weight:700;letter-spacing:2px;cursor:pointer;margin-top:10px;box-shadow:0 4px 16px rgba(10,22,40,0.2);">
                <i class="ti ti-plus"></i> AJOUTER LE FOURNISSEUR
            </button>
        </form>
    </div>
</div>

<style>
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.4} }
</style>

</x-admin-layout>