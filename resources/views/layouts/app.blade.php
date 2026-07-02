<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ShopTech — Boutique Premium</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Poppins', sans-serif; box-sizing: border-box; }
        body { background: #f8f9fc; margin: 0; padding: 0; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f0f0f0; }
        ::-webkit-scrollbar-thumb { background: #0a1628; border-radius: 3px; }
        a { text-decoration: none; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav style="background:#0a1628; padding:0 32px; position:sticky; top:0; z-index:100;">
        <div style="display:flex; justify-content:space-between; align-items:center; height:64px; max-width:1400px; margin:0 auto;">
            
            <a href="{{ route('products.index') }}" style="display:flex; align-items:center; gap:2px;">
                <span style="color:#fff; font-size:20px; font-weight:500; letter-spacing:3px;">SHOP</span>
                <span style="color:#D4AF37; font-size:20px; font-weight:500; letter-spacing:3px;">TECH</span>
            </a>

            <div style="display:flex; flex:1; max-width:500px; margin:0 32px;">
                <input type="text" placeholder="Rechercher un produit..." 
                       style="flex:1; background:#0f1f3d; border:1px solid #1a3050; border-right:none; color:#ccc; padding:8px 16px; font-size:13px; outline:none;">
                <button style="background:#D4AF37; color:#0a1628; border:none; padding:8px 16px; font-size:13px; font-weight:500; cursor:pointer;">
                    <i class="ti ti-search"></i>
                </button>
            </div>

            <div style="display:flex; align-items:center; gap:20px;">
                @auth
                <a href="{{ route('orders.history') }}" style="color:#ccc; font-size:13px; display:flex; align-items:center; gap:6px;">
                    <i class="ti ti-package" style="font-size:18px;"></i> Commandes
                </a>
                @endauth
                <a href="{{ route('cart') }}" style="color:#ccc; font-size:13px; display:flex; align-items:center; gap:6px;">
                    <i class="ti ti-shopping-cart" style="font-size:18px;"></i> Panier
                </a>
                @auth
                <a href="{{ route('wishlist.index') }}" style="color:#ccc; font-size:13px; display:flex; align-items:center; gap:6px;">
                    <i class="ti ti-heart" style="font-size:18px;"></i> Wishlist
                </a>
                <span style="color:#888; font-size:13px;">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button style="background:transparent; color:#ccc; border:1px solid #1a3050; padding:6px 14px; font-size:12px; cursor:pointer; letter-spacing:1px;">
                        DÉCONNEXION
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}" style="color:#ccc; font-size:13px;">Connexion</a>
                <a href="{{ route('register') }}" style="background:#D4AF37; color:#0a1628; padding:7px 16px; font-size:12px; font-weight:500; letter-spacing:1px;">
                    INSCRIPTION
                </a>
                @endauth
            </div>
        </div>
    </nav>

    <main style="max-width:1400px; margin:0 auto;">
        {{ $slot }}
    </main>

    <!-- FOOTER -->
    <footer style="background:#0a1628; margin-top:40px;">
        <div style="max-width:1400px; margin:0 auto; padding:40px 32px;">
            <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:32px; margin-bottom:32px;">
                <div>
                    <div style="margin-bottom:12px;">
                        <span style="color:#fff; font-size:18px; font-weight:500; letter-spacing:3px;">SHOP</span>
                        <span style="color:#D4AF37; font-size:18px; font-weight:500; letter-spacing:3px;">TECH</span>
                    </div>
                    <p style="color:#555; font-size:12px; line-height:1.8;">Votre boutique premium en ligne. Qualité et élégance garanties.</p>
                </div>
                <div>
                    <div style="color:#D4AF37; font-size:11px; letter-spacing:3px; margin-bottom:16px;">LIENS UTILES</div>
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        <a href="{{ route('products.index') }}" style="color:#555; font-size:12px; letter-spacing:1px;">Produits</a>
                        <a href="{{ route('cart') }}" style="color:#555; font-size:12px; letter-spacing:1px;">Panier</a>
                    </div>
                </div>
                <div>
                    <div style="color:#D4AF37; font-size:11px; letter-spacing:3px; margin-bottom:16px;">CONTACT</div>
                    <p style="color:#555; font-size:12px; line-height:1.8;">support@shoptech.ma<br>+212 6XX XXX XXX<br>Marrakech, Maroc</p>
                </div>
            </div>
            <div style="border-top:1px solid #1a3050; padding-top:20px; text-align:center;">
                <span style="color:#333; font-size:11px; letter-spacing:2px;">© 2026 SHOPTECH — TOUS DROITS RÉSERVÉS</span>
            </div>
        </div>
    </footer>

    <!-- CHATBOT WIDGET -->
    <div id="chatbot-btn" onclick="toggleChat()" 
         style="position:fixed; bottom:28px; right:28px; width:58px; height:58px; background:linear-gradient(135deg,#0a1628,#1a3050); border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; z-index:1000; box-shadow:0 8px 24px rgba(10,22,40,0.3); border:2px solid #D4AF37; transition:transform 0.2s;"
         onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
        <i class="ti ti-message-circle" style="font-size:24px; color:#D4AF37;"></i>
        <div style="position:absolute; top:-2px; right:-2px; width:16px; height:16px; background:#2d8a2d; border-radius:50%; border:2px solid #fff;">
        </div>
    </div>

    <div id="chatbot-window" style="display:none; position:fixed; bottom:100px; right:28px; width:360px; background:#fff; border-radius:20px; box-shadow:0 20px 60px rgba(10,22,40,0.15); z-index:1000; overflow:hidden; border:1px solid #e8eaf0;">
        <div style="background:linear-gradient(135deg,#0a1628,#1a3050); padding:16px 18px; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:44px; height:44px; background:linear-gradient(135deg,#D4AF37,#f0cc60); border-radius:50%; display:flex; align-items:center; justify-content:center;">
                    <i class="ti ti-robot" style="font-size:20px; color:#0a1628;"></i>
                </div>
                <div>
                    <div style="color:#fff; font-size:13px; font-weight:700; letter-spacing:1px;">SHOPTECH ASSISTANT</div>
                    <div style="display:flex; align-items:center; gap:5px; margin-top:2px;">
                        <div style="width:7px; height:7px; background:#2d8a2d; border-radius:50%;"></div>
                        <span style="color:#4a8060; font-size:10px; letter-spacing:1px;">EN LIGNE • PROPULSÉ PAR IA</span>
                    </div>
                </div>
            </div>
            <div onclick="toggleChat()" style="color:#4a6080; cursor:pointer; width:30px; height:30px; background:rgba(255,255,255,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:16px;">✕</div>
        </div>
        <div style="padding:10px 14px; background:#f8f9fc; border-bottom:1px solid #e8eaf0; display:flex; gap:6px; overflow-x:auto; scrollbar-width:none;">
            <div onclick="sendQuickMessage('Je cherche un cadeau')" style="background:#fff; border:1px solid #e8eaf0; color:#0a1628; font-size:10px; padding:5px 12px; border-radius:20px; white-space:nowrap; cursor:pointer;">🎁 Cadeau</div>
            <div onclick="sendQuickMessage('Produits de beauté')" style="background:#fff; border:1px solid #e8eaf0; color:#0a1628; font-size:10px; padding:5px 12px; border-radius:20px; white-space:nowrap; cursor:pointer;">💄 Beauté</div>
            <div onclick="sendQuickMessage('Produits électroniques')" style="background:#fff; border:1px solid #e8eaf0; color:#0a1628; font-size:10px; padding:5px 12px; border-radius:20px; white-space:nowrap; cursor:pointer;">📱 Électronique</div>
            <div onclick="sendQuickMessage('Moins de 500 MAD')" style="background:#fff; border:1px solid #e8eaf0; color:#0a1628; font-size:10px; padding:5px 12px; border-radius:20px; white-space:nowrap; cursor:pointer;">💰 -500 MAD</div>
        </div>
        <div id="chat-messages" style="height:280px; overflow-y:auto; padding:16px; background:#f8f9fc; display:flex; flex-direction:column; gap:12px;">
            <div style="display:flex; gap:10px; align-items:flex-start;">
                <div style="width:32px; height:32px; background:linear-gradient(135deg,#D4AF37,#f0cc60); border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <i class="ti ti-robot" style="font-size:15px; color:#0a1628;"></i>
                </div>
                <div style="background:#fff; border:1px solid #e8eaf0; border-radius:12px 12px 12px 0; padding:12px 14px; max-width:82%;">
                    <p style="font-size:12px; color:#0a1628; margin:0; line-height:1.7;">Bonjour ! 👋 Je suis votre assistant ShopTech. Décrivez-moi ce que vous cherchez et je vous propose les meilleurs produits !</p>
                </div>
            </div>
        </div>
        <div style="padding:12px 14px; background:#fff; border-top:1px solid #e8eaf0; display:flex; gap:8px; align-items:center;">
            <input id="chat-input" type="text" placeholder="Décrivez ce que vous cherchez..." 
                   style="flex:1; background:#f8f9fc; border:1.5px solid #e8eaf0; padding:10px 16px; font-size:12px; outline:none; border-radius:24px; color:#0a1628;"
                   onfocus="this.style.borderColor='#0a1628'" onblur="this.style.borderColor='#e8eaf0'"
                   onkeypress="if(event.key==='Enter') sendMessage()">
            <button onclick="sendMessage()" 
                    style="width:42px; height:42px; background:linear-gradient(135deg,#0a1628,#1a3050); color:#D4AF37; border:none; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <i class="ti ti-send" style="font-size:16px;"></i>
            </button>
        </div>
    </div>

    <!-- ASSISTANT STYLING -->
    <div id="styling-btn" onclick="toggleStyling()"
         style="position:fixed; bottom:100px; right:28px; width:58px; height:58px; background:linear-gradient(135deg,#D4AF37,#f0cc60); border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; z-index:1000; box-shadow:0 8px 24px rgba(212,175,55,0.4); border:2px solid #fff; transition:transform 0.2s;"
         onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
        <i class="ti ti-sparkles" style="font-size:24px; color:#0a1628;"></i>
    </div>

    <div id="styling-window" style="display:none; position:fixed; bottom:100px; right:100px; width:420px; background:#fff; border-radius:20px; box-shadow:0 20px 60px rgba(10,22,40,0.15); z-index:1000; overflow:hidden; border:1px solid #e8eaf0; max-height:85vh; overflow-y:auto;">

        <div style="background:linear-gradient(135deg,#D4AF37,#f0cc60); padding:18px 20px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:10;">
            <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:44px; height:44px; background:#0a1628; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                    <i class="ti ti-sparkles" style="font-size:20px; color:#D4AF37;"></i>
                </div>
                <div>
                    <div style="color:#0a1628; font-size:13px; font-weight:700; letter-spacing:1px;">ASSISTANT STYLING IA</div>
                    <div style="color:#8a6a00; font-size:10px; letter-spacing:1px;">Tenue personnalisée par IA</div>
                </div>
            </div>
            <div onclick="toggleStyling()" style="cursor:pointer; width:30px; height:30px; background:rgba(10,22,40,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:16px; color:#0a1628;">✕</div>
        </div>

        <div id="styling-form" style="padding:20px;">
            <div style="margin-bottom:16px;">
                <label style="font-size:10px; color:#888; letter-spacing:2px; display:block; margin-bottom:8px; font-weight:600;">POUR QUELLE OCCASION ?</label>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                    @foreach(['Mariage', 'Entretien', 'Soirée', 'Sport', 'Casual', 'Voyage'] as $occ)
                    <div onclick="selectOccasion('{{ $occ }}')" id="occ-{{ $occ }}"
                         style="padding:10px; border:1.5px solid #e8eaf0; border-radius:10px; text-align:center; cursor:pointer; font-size:12px; color:#0a1628; background:#f8f9fc;">
                        {{ $occ == 'Mariage' ? '💒' : ($occ == 'Entretien' ? '💼' : ($occ == 'Soirée' ? '🎉' : ($occ == 'Sport' ? '⚽' : ($occ == 'Casual' ? '😊' : '✈️')))) }} {{ $occ }}
                    </div>
                    @endforeach
                </div>
                <input type="hidden" id="occasion-input" value="">
            </div>

            <div style="margin-bottom:16px;">
                <label style="font-size:10px; color:#888; letter-spacing:2px; display:block; margin-bottom:8px; font-weight:600;">GENRE</label>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                    @foreach(['Femme', 'Homme'] as $g)
                    <div onclick="selectGenre('{{ $g }}')" id="genre-{{ $g }}"
                         style="padding:10px; border:1.5px solid #e8eaf0; border-radius:10px; text-align:center; cursor:pointer; font-size:12px; color:#0a1628; background:#f8f9fc;">
                        {{ $g == 'Femme' ? '👩 Femme' : '👨 Homme' }}
                    </div>
                    @endforeach
                </div>
                <input type="hidden" id="genre-input" value="">
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:10px; color:#888; letter-spacing:2px; display:block; margin-bottom:8px; font-weight:600;">BUDGET MAXIMUM (MAD)</label>
                <div style="position:relative;">
                    <i class="ti ti-currency-dirham" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); font-size:16px; color:#D4AF37;"></i>
                    <input type="number" id="budget-input" placeholder="Ex: 1000" min="0"
                           style="width:100%; padding:11px 14px 11px 40px; border:1.5px solid #e8eaf0; border-radius:10px; font-size:13px; color:#0a1628; outline:none; background:#f8f9fc;"
                           onfocus="this.style.borderColor='#D4AF37'" onblur="this.style.borderColor='#e8eaf0'">
                </div>
            </div>

            <button onclick="generateStyling()"
                    style="width:100%; background:linear-gradient(135deg,#0a1628,#1a3050); color:#D4AF37; border:none; padding:14px; border-radius:12px; font-size:12px; font-weight:700; letter-spacing:2px; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px;">
                <i class="ti ti-sparkles" style="font-size:16px;"></i> GÉNÉRER MA TENUE
            </button>
        </div>

        <div id="styling-result" style="display:none; padding:20px;">
            <div id="styling-content"></div>
            <button onclick="resetStyling()"
                    style="width:100%; background:#f8f9fc; color:#0a1628; border:1px solid #e8eaf0; padding:12px; border-radius:10px; font-size:11px; font-weight:600; letter-spacing:1px; cursor:pointer; margin-top:12px;">
                ← NOUVELLE RECHERCHE
            </button>
        </div>
    </div>

    <script>
    // CHATBOT
    function toggleChat() {
        const win = document.getElementById('chatbot-window');
        if(win.style.display === 'none') {
            win.style.display = 'block';
            win.style.animation = 'slideUp 0.3s ease';
        } else {
            win.style.display = 'none';
        }
    }

    function sendQuickMessage(text) {
        document.getElementById('chat-input').value = text;
        sendMessage();
    }

    function sendMessage() {
        const input = document.getElementById('chat-input');
        const messages = document.getElementById('chat-messages');
        const message = input.value.trim();
        if(!message) return;

        messages.innerHTML += `
            <div style="display:flex; justify-content:flex-end;">
                <div style="background:linear-gradient(135deg,#0a1628,#1a3050); border-radius:12px 12px 0 12px; padding:10px 14px; max-width:82%;">
                    <p style="font-size:12px; color:#D4AF37; margin:0; line-height:1.7;">${message}</p>
                </div>
            </div>`;
        input.value = '';
        messages.scrollTop = messages.scrollHeight;

        messages.innerHTML += `
            <div id="typing" style="display:flex; gap:10px; align-items:flex-start;">
                <div style="width:32px; height:32px; background:linear-gradient(135deg,#D4AF37,#f0cc60); border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <i class="ti ti-robot" style="font-size:15px; color:#0a1628;"></i>
                </div>
                <div style="background:#fff; border:1px solid #e8eaf0; border-radius:12px 12px 12px 0; padding:12px 16px;">
                    <div style="display:flex; gap:5px; align-items:center;">
                        <div style="width:7px; height:7px; background:#D4AF37; border-radius:50%; animation:bounce 1.2s infinite;"></div>
                        <div style="width:7px; height:7px; background:#D4AF37; border-radius:50%; animation:bounce 1.2s infinite 0.2s;"></div>
                        <div style="width:7px; height:7px; background:#D4AF37; border-radius:50%; animation:bounce 1.2s infinite 0.4s;"></div>
                    </div>
                </div>
            </div>`;
        messages.scrollTop = messages.scrollHeight;

        fetch('/chatbot', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ message: message })
        })
        .then(res => res.json())
        .then(data => {
            const typing = document.getElementById('typing');
            if(typing) typing.remove();
            messages.innerHTML += `
                <div style="display:flex; gap:10px; align-items:flex-start;">
                    <div style="width:32px; height:32px; background:linear-gradient(135deg,#D4AF37,#f0cc60); border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <i class="ti ti-robot" style="font-size:15px; color:#0a1628;"></i>
                    </div>
                    <div style="background:#fff; border:1px solid #e8eaf0; border-radius:12px 12px 12px 0; padding:12px 14px; max-width:82%;">
                        <p style="font-size:12px; color:#0a1628; margin:0; line-height:1.7;">${data.reply}</p>
                    </div>
                </div>`;
            messages.scrollTop = messages.scrollHeight;
        })
        .catch(() => {
            const typing = document.getElementById('typing');
            if(typing) typing.remove();
            messages.innerHTML += `
                <div style="display:flex; gap:10px; align-items:flex-start;">
                    <div style="width:32px; height:32px; background:linear-gradient(135deg,#D4AF37,#f0cc60); border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <i class="ti ti-robot" style="font-size:15px; color:#0a1628;"></i>
                    </div>
                    <div style="background:#faeaea; border:1px solid #f0c0c0; border-radius:12px 12px 12px 0; padding:12px 14px; max-width:82%;">
                        <p style="font-size:12px; color:#cc4444; margin:0;">Erreur de connexion. Réessayez.</p>
                    </div>
                </div>`;
        });
    }

    // STYLING
    function toggleStyling() {
        const win = document.getElementById('styling-window');
        win.style.display = win.style.display === 'none' ? 'block' : 'none';
    }

    function selectOccasion(occ) {
        document.querySelectorAll('[id^="occ-"]').forEach(el => {
            el.style.borderColor = '#e8eaf0';
            el.style.background = '#f8f9fc';
        });
        const el = document.getElementById('occ-' + occ);
        el.style.borderColor = '#D4AF37';
        el.style.background = '#fdf6e3';
        document.getElementById('occasion-input').value = occ;
    }

    function selectGenre(genre) {
        document.querySelectorAll('[id^="genre-"]').forEach(el => {
            el.style.borderColor = '#e8eaf0';
            el.style.background = '#f8f9fc';
        });
        const el = document.getElementById('genre-' + genre);
        el.style.borderColor = '#D4AF37';
        el.style.background = '#fdf6e3';
        document.getElementById('genre-input').value = genre;
    }

    function generateStyling() {
        const occasion = document.getElementById('occasion-input').value;
        const genre = document.getElementById('genre-input').value;
        const budget = document.getElementById('budget-input').value;

        if(!occasion || !genre || !budget) {
            alert('Veuillez remplir tous les champs !');
            return;
        }

        const btn = document.querySelector('#styling-form button');
        btn.innerHTML = '<i class="ti ti-loader" style="font-size:16px; animation:spin 1s linear infinite;"></i> GÉNÉRATION EN COURS...';
        btn.disabled = true;

        fetch('/styling/suggest', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ occasion, genre, budget })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                displayStylingResult(data);
            } else {
                alert('Erreur : ' + data.message);
                btn.innerHTML = '<i class="ti ti-sparkles"></i> GÉNÉRER MA TENUE';
                btn.disabled = false;
            }
        })
        .catch(() => {
            alert('Erreur de connexion.');
            btn.innerHTML = '<i class="ti ti-sparkles"></i> GÉNÉRER MA TENUE';
            btn.disabled = false;
        });
    }

    function displayStylingResult(data) {
        document.getElementById('styling-form').style.display = 'none';
        document.getElementById('styling-result').style.display = 'block';

        let productsHtml = '';
        let cartItems = [];

        data.produits.forEach(item => {
            const p = item.product;
            const imageUrl = p.image ? `/storage/${p.image}` : null;
            cartItems.push(p.id);
            productsHtml += `
            <div style="display:flex; gap:12px; align-items:center; padding:12px; background:#f8f9fc; border-radius:12px; margin-bottom:10px; border:1px solid #e8eaf0;">
                <div style="width:60px; height:60px; border-radius:10px; overflow:hidden; flex-shrink:0; background:#e8eaf0;">
                    ${imageUrl ? `<img src="${imageUrl}" style="width:100%; height:100%; object-fit:cover;">` : '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><i class="ti ti-package" style="font-size:24px;color:#ccc;"></i></div>'}
                </div>
                <div style="flex:1;">
                    <div style="color:#0a1628; font-size:12px; font-weight:700; margin-bottom:3px;">${p.name}</div>
                    <div style="color:#888; font-size:10px; margin-bottom:5px;">${item.raison}</div>
                    <div style="color:#D4AF37; font-size:13px; font-weight:700;">${parseFloat(p.price).toFixed(2)} MAD</div>
                </div>
            </div>`;
        });

        document.getElementById('styling-content').innerHTML = `
            <div style="background:linear-gradient(135deg,#fdf6e3,#fff8e8); border:1px solid #e8d5a0; border-radius:12px; padding:16px; margin-bottom:16px;">
                <div style="color:#D4AF37; font-size:10px; letter-spacing:2px; margin-bottom:6px;">✨ VOTRE TENUE PERSONNALISÉE</div>
                <div style="color:#0a1628; font-size:15px; font-weight:700; margin-bottom:6px;">${data.titre}</div>
                <div style="color:#666; font-size:12px; line-height:1.6; margin-bottom:10px;">${data.description}</div>
                <div style="background:#fff; border:1px solid #e8d5a0; border-radius:8px; padding:10px; font-size:11px; color:#8a6a00;">
                    💡 <strong>Conseil style :</strong> ${data.conseil_style}
                </div>
            </div>
            ${productsHtml}
            <div style="display:flex; justify-content:space-between; align-items:center; padding:14px; background:#0a1628; border-radius:12px; margin-bottom:12px;">
                <div style="color:#fff; font-size:12px; font-weight:600;">TOTAL DE LA TENUE</div>
                <div style="color:#D4AF37; font-size:18px; font-weight:700;">${parseFloat(data.total).toFixed(2)} MAD</div>
            </div>
            <form method="POST" action="/cart/add-multiple">
                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
                ${cartItems.map(id => `<input type="hidden" name="products[]" value="${id}">`).join('')}
                <button type="submit" style="width:100%; background:linear-gradient(135deg,#D4AF37,#f0cc60); color:#0a1628; border:none; padding:14px; border-radius:12px; font-size:12px; font-weight:700; letter-spacing:1px; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px;">
                    <i class="ti ti-shopping-cart" style="font-size:16px;"></i> AJOUTER TOUTE LA TENUE AU PANIER
                </button>
            </form>`;
    }

    function resetStyling() {
        document.getElementById('styling-form').style.display = 'block';
        document.getElementById('styling-result').style.display = 'none';
        document.getElementById('occasion-input').value = '';
        document.getElementById('genre-input').value = '';
        document.getElementById('budget-input').value = '';
        document.querySelectorAll('[id^="occ-"], [id^="genre-"]').forEach(el => {
            el.style.borderColor = '#e8eaf0';
            el.style.background = '#f8f9fc';
        });
        const btn = document.querySelector('#styling-form button');
        if(btn) {
            btn.innerHTML = '<i class="ti ti-sparkles" style="font-size:16px;"></i> GÉNÉRER MA TENUE';
            btn.disabled = false;
        }
    }
    </script>

    <style>
    @keyframes slideUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
    @keyframes bounce { 0%,60%,100%{transform:translateY(0)} 30%{transform:translateY(-8px)} }
    @keyframes spin { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
    </style>

</body>
</html>