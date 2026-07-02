<x-app-layout>

<div style="background:#f8f9fc;padding:32px;">
<div style="max-width:1000px;margin:0 auto;">

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;">

        <!-- IMAGE -->
        <div>
            @if($product->image)
            <img src="{{ Storage::url($product->image) }}" 
                 style="width:100%;border-radius:8px;border:1px solid #eee;object-fit:cover;max-height:450px;">
            @else
            <div style="width:100%;height:400px;background:#f0f2f5;border-radius:8px;border:1px solid #eee;display:flex;align-items:center;justify-content:center;">
                <i class="ti ti-package" style="font-size:64px;color:#ddd;"></i>
            </div>
            @endif
        </div>

        <!-- INFOS -->
        <div>
            @if($product->category)
            <div style="font-size:10px;color:#D4AF37;letter-spacing:3px;margin-bottom:8px;">{{ strtoupper($product->category->name) }}</div>
            @endif

            <h1 style="color:#0a1628;font-size:26px;font-weight:700;margin-bottom:16px;">{{ $product->name }}</h1>
            <p style="color:#666;font-size:13px;line-height:1.8;margin-bottom:24px;">{{ $product->description }}</p>

            <div style="font-size:32px;font-weight:700;color:#D4AF37;margin-bottom:16px;">
                {{ number_format($product->price, 2) }} MAD
            </div>

            @if($product->stock > 0)
            <div style="display:inline-flex;align-items:center;gap:6px;background:#eaf5ea;color:#2d8a2d;font-size:12px;padding:6px 14px;border-radius:20px;border:1px solid #c0dfc0;margin-bottom:24px;">
                <i class="ti ti-circle-check"></i> En stock ({{ $product->stock }} disponibles)
            </div>
            @else
            <div style="display:inline-flex;align-items:center;gap:6px;background:#faeaea;color:#cc4444;font-size:12px;padding:6px 14px;border-radius:20px;border:1px solid #f0c0c0;margin-bottom:24px;">
                <i class="ti ti-circle-x"></i> Rupture de stock
            </div>
            @endif

            @if($product->stock > 0)
            <form method="POST" action="{{ route('cart.add', $product) }}" style="margin-bottom:12px;">
                @csrf
                <button type="submit" style="width:100%;background:#0a1628;color:#D4AF37;border:none;padding:14px;font-size:13px;font-weight:700;letter-spacing:2px;cursor:pointer;border-radius:6px;display:flex;align-items:center;justify-content:center;gap:8px;">
                    <i class="ti ti-shopping-cart"></i> AJOUTER AU PANIER
                </button>
            </form>
            @endif

            @auth
            <form method="POST" action="{{ route('wishlist.toggle', $product) }}" style="margin-bottom:20px;">
                @csrf
                @php $inWishlist = auth()->user()->wishlist->contains('product_id', $product->id); @endphp
                <button type="submit" style="width:100%;background:{{ $inWishlist ? '#faeaea' : '#f8f9fc' }};color:{{ $inWishlist ? '#cc4444' : '#0a1628' }};border:1px solid {{ $inWishlist ? '#f0c0c0' : '#e8eaf0' }};padding:12px;font-size:12px;font-weight:600;letter-spacing:1px;cursor:pointer;border-radius:6px;display:flex;align-items:center;justify-content:center;gap:8px;">
                    <i class="ti ti-heart{{ $inWishlist ? '-filled' : '' }}"></i>
                    {{ $inWishlist ? 'DANS LA WISHLIST' : 'AJOUTER À LA WISHLIST' }}
                </button>
            </form>
            @endauth

            <div style="display:flex;gap:12px;">
                <a href="{{ route('products.index') }}" style="flex:1;text-align:center;background:#f8f9fc;color:#0a1628;border:1px solid #e8eaf0;padding:10px;font-size:12px;font-weight:600;letter-spacing:1px;border-radius:6px;">
                    ← RETOUR
                </a>
                <a href="{{ route('cart') }}" style="flex:1;text-align:center;background:#f8f9fc;color:#0a1628;border:1px solid #e8eaf0;padding:10px;font-size:12px;font-weight:600;letter-spacing:1px;border-radius:6px;">
                    <i class="ti ti-shopping-cart"></i> MON PANIER
                </a>
            </div>
        </div>
    </div>

</div>
</div>
<!-- AVIS PRODUITS -->
<div style="background:#f8f9fc;padding:0 32px 32px;">
<div style="max-width:1000px;margin:0 auto;">

    <div style="border-top:1px solid #eee;padding-top:32px;">
        
        <!-- HEADER AVIS -->
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
            <div>
                <div style="font-size:10px;color:#D4AF37;letter-spacing:3px;margin-bottom:4px;">AVIS CLIENTS</div>
                <h2 style="color:#0a1628;font-size:18px;font-weight:700;">
                    Notes & Commentaires
                    @if($product->reviews->count() > 0)
                    @php $avg = $product->reviews->avg('rating'); @endphp
                    <span style="color:#D4AF37;font-size:14px;margin-left:8px;">
                        ★ {{ number_format($avg, 1) }} / 5
                        <span style="color:#aaa;font-size:12px;">({{ $product->reviews->count() }} avis)</span>
                    </span>
                    @endif
                </h2>
            </div>
        </div>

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

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

            <!-- FORMULAIRE AVIS -->
            @auth
            @php
                $alreadyReviewed = $product->reviews->where('user_id', auth()->id())->count() > 0;
            @endphp
            @if(!$alreadyReviewed)
            <div style="background:#fff;border:1px solid #eee;border-radius:8px;padding:24px;">
                <div style="font-size:12px;font-weight:700;color:#0a1628;letter-spacing:1px;margin-bottom:20px;">LAISSER UN AVIS</div>
                <form method="POST" action="{{ route('reviews.store', $product) }}">
                    @csrf
                    
                    <!-- ÉTOILES -->
                    <div style="margin-bottom:16px;">
                        <label style="font-size:11px;color:#666;letter-spacing:1px;display:block;margin-bottom:8px;">NOTE</label>
                        <div style="display:flex;gap:8px;" id="stars">
                            @for($i = 1; $i <= 5; $i++)
                            <label style="cursor:pointer;">
                                <input type="radio" name="rating" value="{{ $i }}" style="display:none;" required>
                                <i class="ti ti-star" id="star-{{ $i }}" 
                                   style="font-size:28px;color:#ddd;transition:color 0.1s;"
                                   onmouseover="hoverStar({{ $i }})"
                                   onmouseout="resetStars()"
                                   onclick="selectStar({{ $i }})"></i>
                            </label>
                            @endfor
                        </div>
                    </div>

                    <!-- COMMENTAIRE -->
                    <div style="margin-bottom:16px;">
                        <label style="font-size:11px;color:#666;letter-spacing:1px;display:block;margin-bottom:8px;">COMMENTAIRE</label>
                        <textarea name="comment" rows="3" placeholder="Partagez votre expérience..."
                                  style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:12px;color:#0a1628;outline:none;resize:none;"></textarea>
                    </div>

                    <button type="submit" style="width:100%;background:#0a1628;color:#D4AF37;border:none;padding:12px;border-radius:6px;font-size:12px;font-weight:700;letter-spacing:1px;cursor:pointer;">
                        PUBLIER MON AVIS
                    </button>
                </form>
            </div>
            @else
            <div style="background:#f0faf0;border:1px solid #c0dfc0;border-radius:8px;padding:24px;display:flex;align-items:center;gap:12px;">
                <i class="ti ti-circle-check" style="font-size:24px;color:#2d8a2d;"></i>
                <div style="color:#2d8a2d;font-size:13px;font-weight:500;">Vous avez déjà noté ce produit !</div>
            </div>
            @endif
            @endauth

            <!-- LISTE AVIS -->
            <div>
                @forelse($product->reviews()->with('user')->latest()->get() as $review)
                <div style="background:#fff;border:1px solid #eee;border-radius:8px;padding:16px;margin-bottom:12px;">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;background:#0a1628;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#D4AF37;font-size:13px;font-weight:700;">
                                {{ strtoupper(substr($review->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="color:#0a1628;font-size:12px;font-weight:600;">{{ $review->user->name }}</div>
                                <div style="color:#aaa;font-size:10px;">{{ $review->created_at->format('d/m/Y') }}</div>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:4px;">
                            @for($i = 1; $i <= 5; $i++)
                            <i class="ti ti-star{{ $i <= $review->rating ? '-filled' : '' }}" 
                               style="font-size:14px;color:{{ $i <= $review->rating ? '#D4AF37' : '#ddd' }};"></i>
                            @endfor
                        </div>
                    </div>
                    @if($review->comment)
                    <p style="color:#666;font-size:12px;line-height:1.6;margin:0;">{{ $review->comment }}</p>
                    @endif
                    @auth
                    @if($review->user_id === auth()->id())
                    <form method="POST" action="{{ route('reviews.destroy', $review) }}" style="margin-top:8px;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:none;border:none;color:#cc4444;font-size:10px;cursor:pointer;letter-spacing:1px;">
                            SUPPRIMER
                        </button>
                    </form>
                    @endif
                    @endauth
                </div>
                @empty
                <div style="background:#fff;border:1px solid #eee;border-radius:8px;padding:32px;text-align:center;color:#aaa;font-size:12px;">
                    <i class="ti ti-star" style="font-size:32px;display:block;margin-bottom:8px;color:#ddd;"></i>
                    Aucun avis pour le moment. Soyez le premier !
                </div>
                @endforelse
            </div>

        </div>
    </div>
</div>
</div>

<script>
let selectedRating = 0;

function hoverStar(n) {
    for(let i = 1; i <= 5; i++) {
        const star = document.getElementById('star-' + i);
        star.className = i <= n ? 'ti ti-star-filled' : 'ti ti-star';
        star.style.color = i <= n ? '#D4AF37' : '#ddd';
    }
}

function resetStars() {
    for(let i = 1; i <= 5; i++) {
        const star = document.getElementById('star-' + i);
        star.className = i <= selectedRating ? 'ti ti-star-filled' : 'ti ti-star';
        star.style.color = i <= selectedRating ? '#D4AF37' : '#ddd';
    }
}

function selectStar(n) {
    selectedRating = n;
    document.querySelectorAll('input[name="rating"]').forEach((input, index) => {
        input.checked = (index + 1) === n;
    });
    resetStars();
}
</script>
<!-- RÉCLAMATION -->
@auth
<div style="background:#f8f9fc;padding:0 32px 32px;">
<div style="max-width:1000px;margin:0 auto;">
    <div style="background:#fff;border:1px solid #eee;border-radius:8px;padding:24px;">
        <div style="font-size:12px;font-weight:700;color:#0a1628;letter-spacing:1px;margin-bottom:6px;">📢 SIGNALER UN PROBLÈME</div>
        <div style="color:#aaa;font-size:11px;margin-bottom:16px;">Un problème avec ce produit ? Contactez notre équipe.</div>
        <form method="POST" action="{{ route('complaints.store', $product) }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                <div>
                    <label style="font-size:10px;color:#666;letter-spacing:1px;display:block;margin-bottom:6px;">SUJET</label>
                    <select name="subject" style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:12px;color:#0a1628;outline:none;">
                        <option value="Produit défectueux">Produit défectueux</option>
                        <option value="Produit non conforme">Produit non conforme</option>
                        <option value="Qualité insuffisante">Qualité insuffisante</option>
                        <option value="Problème de livraison">Problème de livraison</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:10px;color:#666;letter-spacing:1px;display:block;margin-bottom:6px;">MESSAGE</label>
                    <textarea name="message" rows="1" placeholder="Décrivez votre problème..."
                              style="width:100%;padding:10px 14px;border:1px solid #e8eaf0;border-radius:6px;font-size:12px;color:#0a1628;outline:none;resize:none;"></textarea>
                </div>
            </div>
            <button type="submit" style="background:#cc4444;color:#fff;border:none;padding:10px 20px;border-radius:6px;font-size:11px;font-weight:600;letter-spacing:1px;cursor:pointer;">
                📢 ENVOYER LA RÉCLAMATION
            </button>
        </form>
    </div>
</div>
</div>
@endauth
</x-app-layout>