<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ShopTech — Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family:'Inter',sans-serif; box-sizing:border-box; margin:0; padding:0; }
        body { background:#f0f2f5; min-height:100vh; display:flex; align-items:center; justify-content:center; }
        
        .login-container {
            display:grid;
            grid-template-columns:1fr 1fr;
            min-height:100vh;
            width:100%;
        }

        /* CÔTÉ GAUCHE */
        .login-left {
            background:linear-gradient(135deg, #0a1628 0%, #0d1f3a 60%, #162844 100%);
            display:flex; flex-direction:column;
            justify-content:center; align-items:center;
            padding:60px; position:relative; overflow:hidden;
        }
        .login-left::before {
            content:'';
            position:absolute; top:-100px; right:-100px;
            width:400px; height:400px;
            background:rgba(212,175,55,0.05);
            border-radius:50%;
        }
        .login-left::after {
            content:'';
            position:absolute; bottom:-150px; left:-100px;
            width:500px; height:500px;
            background:rgba(212,175,55,0.03);
            border-radius:50%;
        }

        /* CÔTÉ DROIT */
        .login-right {
            background:#fff;
            display:flex; flex-direction:column;
            justify-content:center; align-items:center;
            padding:60px;
        }

        .input-field {
            width:100%; padding:12px 16px 12px 44px;
            border:1.5px solid #e8eaf0; border-radius:10px;
            font-size:13px; color:#0a1628; outline:none;
            transition:all 0.2s; background:#f8f9fc;
        }
        .input-field:focus { border-color:#D4AF37; background:#fff; box-shadow:0 0 0 3px rgba(212,175,55,0.1); }

        .input-wrap { position:relative; }
        .input-icon { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#aaa; font-size:18px; }

        .btn-login {
            width:100%; padding:13px;
            background:linear-gradient(135deg,#0a1628,#162844);
            color:#D4AF37; border:none; border-radius:10px;
            font-size:13px; font-weight:700; letter-spacing:1px;
            cursor:pointer; transition:all 0.2s;
        }
        .btn-login:hover { background:linear-gradient(135deg,#0f1f3d,#1a3050); transform:translateY(-1px); box-shadow:0 4px 15px rgba(10,22,40,0.3); }
    </style>
</head>
<body>

<div class="login-container">

    <!-- GAUCHE — BRANDING -->
    <div class="login-left">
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

            <!-- TITRE -->
            <h1 style="color:#fff;font-size:32px;font-weight:700;margin-bottom:16px;line-height:1.3;">
                Bienvenue sur<br><span style="color:#D4AF37;">ShopTech</span>
            </h1>
            <p style="color:#4a6080;font-size:14px;line-height:1.7;margin-bottom:48px;">
                Votre plateforme e-commerce premium.<br>
                Gérez votre boutique et découvrez<br>nos produits de qualité.
            </p>

            <!-- FEATURES -->
            <div style="display:flex;flex-direction:column;gap:16px;">
                @foreach([
                    ['ti-shield-check', '#D4AF37', 'Paiement 100% sécurisé', 'Intégration Stripe SSL'],
                    ['ti-truck-delivery', '#4CAF50', 'Livraison rapide', 'Partout au Maroc'],
                    ['ti-headset', '#2196F3', 'Support 24/7', 'Équipe disponible'],
                ] as $f)
                <div style="display:flex;align-items:center;gap:14px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.06);border-radius:12px;padding:14px 18px;">
                    <div style="width:38px;height:38px;background:rgba({{ $f[1] == '#D4AF37' ? '212,175,55' : ($f[1] == '#4CAF50' ? '76,175,80' : '33,150,243') }},0.15);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="ti {{ $f[0] }}" style="font-size:18px;color:{{ $f[1] }};"></i>
                    </div>
                    <div style="text-align:left;">
                        <div style="color:#fff;font-size:13px;font-weight:600;">{{ $f[2] }}</div>
                        <div style="color:#4a6080;font-size:11px;margin-top:2px;">{{ $f[3] }}</div>
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </div>

    <!-- DROITE — FORMULAIRE -->
    <div class="login-right">
        <div style="width:100%;max-width:380px;">

            <!-- HEADER -->
            <div style="margin-bottom:36px;">
                <h2 style="color:#0a1628;font-size:26px;font-weight:700;margin-bottom:8px;">Connexion</h2>
                <p style="color:#94a3b8;font-size:13px;">Entrez vos identifiants pour accéder à votre espace</p>
            </div>

            <!-- SESSION STATUS -->
            @if(session('status'))
            <div style="background:#eaf5ea;border-left:4px solid #2d8a2d;color:#2d8a2d;padding:10px 14px;border-radius:8px;margin-bottom:20px;font-size:12px;">
                {{ session('status') }}
            </div>
            @endif

            <!-- ERREURS -->
            @if($errors->any())
            <div style="background:#faeaea;border-left:4px solid #cc4444;color:#cc4444;padding:10px 14px;border-radius:8px;margin-bottom:20px;font-size:12px;">
                Email ou mot de passe incorrect.
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- EMAIL -->
                <div style="margin-bottom:16px;">
                    <label style="font-size:11px;color:#0a1628;font-weight:600;letter-spacing:1px;display:block;margin-bottom:8px;">ADRESSE EMAIL</label>
                    <div class="input-wrap">
                        <i class="ti ti-mail input-icon"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="input-field" placeholder="votre@email.com">
                    </div>
                </div>

                <!-- PASSWORD -->
                <div style="margin-bottom:20px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <label style="font-size:11px;color:#0a1628;font-weight:600;letter-spacing:1px;">MOT DE PASSE</label>
                        @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" style="font-size:11px;color:#D4AF37;font-weight:500;">Mot de passe oublié ?</a>
                        @endif
                    </div>
                    <div class="input-wrap">
                        <i class="ti ti-lock input-icon"></i>
                        <input type="password" name="password" required
                               class="input-field" placeholder="••••••••">
                    </div>
                </div>

                <!-- REMEMBER ME -->
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:24px;">
                    <input type="checkbox" name="remember" id="remember"
                           style="width:16px;height:16px;accent-color:#D4AF37;cursor:pointer;">
                    <label for="remember" style="font-size:12px;color:#666;cursor:pointer;">Se souvenir de moi</label>
                </div>

                <!-- BOUTON -->
                <button type="submit" class="btn-login">
                    SE CONNECTER →
                </button>

            </form>

            <!-- INSCRIPTION -->
            <div style="text-align:center;margin-top:24px;">
                <span style="font-size:13px;color:#94a3b8;">Pas encore de compte ?</span>
                <a href="{{ route('register') }}" style="font-size:13px;color:#D4AF37;font-weight:600;margin-left:4px;">Créer un compte</a>
            </div>

            <!-- BACK -->
            <div style="text-align:center;margin-top:16px;">
                <a href="{{ route('products.index') }}" style="font-size:12px;color:#aaa;display:flex;align-items:center;justify-content:center;gap:4px;">
                    <i class="ti ti-arrow-left" style="font-size:14px;"></i> Retour à la boutique
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>