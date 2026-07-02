<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ShopTech — Inscription</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family:'Inter',sans-serif; box-sizing:border-box; margin:0; padding:0; }
        body { background:#f0f2f5; min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .container { display:grid; grid-template-columns:1fr 1fr; min-height:100vh; width:100%; }
        .left {
            background:linear-gradient(135deg, #0a1628 0%, #0d1f3a 60%, #162844 100%);
            display:flex; flex-direction:column; justify-content:center; align-items:center;
            padding:60px; position:relative; overflow:hidden;
        }
        .left::before { content:''; position:absolute; top:-100px; right:-100px; width:400px; height:400px; background:rgba(212,175,55,0.05); border-radius:50%; }
        .left::after { content:''; position:absolute; bottom:-150px; left:-100px; width:500px; height:500px; background:rgba(212,175,55,0.03); border-radius:50%; }
        .right { background:#fff; display:flex; flex-direction:column; justify-content:center; align-items:center; padding:60px; }
        .input-wrap { position:relative; }
        .input-icon { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#aaa; font-size:18px; }
        .input-field {
            width:100%; padding:12px 16px 12px 44px;
            border:1.5px solid #e8eaf0; border-radius:10px;
            font-size:13px; color:#0a1628; outline:none;
            transition:all 0.2s; background:#f8f9fc;
        }
        .input-field:focus { border-color:#D4AF37; background:#fff; box-shadow:0 0 0 3px rgba(212,175,55,0.1); }
        .btn-register {
            width:100%; padding:13px;
            background:linear-gradient(135deg,#0a1628,#162844);
            color:#D4AF37; border:none; border-radius:10px;
            font-size:13px; font-weight:700; letter-spacing:1px;
            cursor:pointer; transition:all 0.2s;
        }
        .btn-register:hover { transform:translateY(-1px); box-shadow:0 4px 15px rgba(10,22,40,0.3); }
    </style>
</head>
<body>

<div class="container">

    <!-- GAUCHE -->
    <div class="left">
        <div style="position:relative;z-index:1;text-align:center;max-width:400px;">

            <!-- LOGO -->
            <div style="display:flex;align-items:center;justify-content:center;gap:12px;margin-bottom:48px;">
                <div style="width:48px;height:48px;background:linear-gradient(135deg,#D4AF37,#f0cc60);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                    <i class="ti ti-shopping-bag" style="font-size:24px;color:#0a1628;"></i>
                </div>
                <div style="text-align:left;">
                    <div style="color:#fff;font-size:24px;font-weight:700;letter-spacing:2px;">Shop<span style="color:#D4AF37;">Tech</span></div>
                    <div style="color:#2a4060;font-size:10px;letter-spacing:3px;">BOUTIQUE PREMIUM</div>
                </div>
            </div>

            <h1 style="color:#fff;font-size:30px;font-weight:700;margin-bottom:16px;line-height:1.3;">
                Rejoignez<br><span style="color:#D4AF37;">ShopTech</span>
            </h1>
            <p style="color:#4a6080;font-size:14px;line-height:1.7;margin-bottom:48px;">
                Créez votre compte et profitez<br>
                d'une expérience shopping premium<br>
                avec des milliers de produits.
            </p>

            <!-- AVANTAGES -->
            <div style="display:flex;flex-direction:column;gap:14px;">
                @foreach([
                    ['ti-heart', '#cc4444', 'Wishlist personnalisée', 'Sauvegardez vos produits favoris'],
                    ['ti-truck-delivery', '#4CAF50', 'Suivi de commandes', 'Suivez vos livraisons en temps réel'],
                    ['ti-star', '#D4AF37', 'Avis & Notations', 'Partagez votre expérience'],
                    ['ti-credit-card', '#2196F3', 'Paiement sécurisé', 'Stripe SSL certifié'],
                ] as $f)
                <div style="display:flex;align-items:center;gap:14px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.06);border-radius:12px;padding:12px 16px;">
                    <i class="ti {{ $f[0] }}" style="font-size:20px;color:{{ $f[1] }};flex-shrink:0;"></i>
                    <div style="text-align:left;">
                        <div style="color:#fff;font-size:12px;font-weight:600;">{{ $f[2] }}</div>
                        <div style="color:#4a6080;font-size:11px;margin-top:1px;">{{ $f[3] }}</div>
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </div>

    <!-- DROITE -->
    <div class="right">
        <div style="width:100%;max-width:400px;">

            <div style="margin-bottom:32px;">
                <h2 style="color:#0a1628;font-size:24px;font-weight:700;margin-bottom:8px;">Créer un compte</h2>
                <p style="color:#94a3b8;font-size:13px;">Rejoignez notre communauté ShopTech</p>
            </div>

            @if($errors->any())
            <div style="background:#faeaea;border-left:4px solid #cc4444;color:#cc4444;padding:10px 14px;border-radius:8px;margin-bottom:20px;font-size:12px;">
                @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- NOM -->
                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;color:#0a1628;font-weight:600;letter-spacing:1px;display:block;margin-bottom:8px;">NOM COMPLET</label>
                    <div class="input-wrap">
                        <i class="ti ti-user input-icon"></i>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus
                               class="input-field" placeholder="Votre nom complet">
                    </div>
                </div>

                <!-- EMAIL -->
                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;color:#0a1628;font-weight:600;letter-spacing:1px;display:block;margin-bottom:8px;">ADRESSE EMAIL</label>
                    <div class="input-wrap">
                        <i class="ti ti-mail input-icon"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="input-field" placeholder="votre@email.com">
                    </div>
                </div>

                <!-- PASSWORD -->
                <div style="margin-bottom:14px;">
                    <label style="font-size:11px;color:#0a1628;font-weight:600;letter-spacing:1px;display:block;margin-bottom:8px;">MOT DE PASSE</label>
                    <div class="input-wrap">
                        <i class="ti ti-lock input-icon"></i>
                        <input type="password" name="password" required
                               class="input-field" placeholder="Minimum 8 caractères">
                    </div>
                </div>

                <!-- CONFIRM PASSWORD -->
                <div style="margin-bottom:24px;">
                    <label style="font-size:11px;color:#0a1628;font-weight:600;letter-spacing:1px;display:block;margin-bottom:8px;">CONFIRMER LE MOT DE PASSE</label>
                    <div class="input-wrap">
                        <i class="ti ti-lock-check input-icon"></i>
                        <input type="password" name="password_confirmation" required
                               class="input-field" placeholder="Répétez votre mot de passe">
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    CRÉER MON COMPTE →
                </button>

            </form>

            <!-- LOGIN -->
            <div style="text-align:center;margin-top:20px;">
                <span style="font-size:13px;color:#94a3b8;">Déjà un compte ?</span>
                <a href="{{ route('login') }}" style="font-size:13px;color:#D4AF37;font-weight:600;margin-left:4px;">Se connecter</a>
            </div>

            <!-- BACK -->
            <div style="text-align:center;margin-top:12px;">
                <a href="{{ route('products.index') }}" style="font-size:12px;color:#aaa;display:flex;align-items:center;justify-content:center;gap:4px;">
                    <i class="ti ti-arrow-left" style="font-size:14px;"></i> Retour à la boutique
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>