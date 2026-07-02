<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        // Vérifier si déjà noté
        $existing = Review::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if($existing) {
            return back()->with('error', 'Vous avez déjà noté ce produit !');
        }

        Review::create([
            'user_id'    => auth()->id(),
            'product_id' => $product->id,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
        ]);

        return back()->with('success', 'Merci pour votre avis !');
    }

    public function destroy(Review $review)
    {
        if($review->user_id !== auth()->id()) {
            abort(403);
        }
        $review->delete();
        return back()->with('success', 'Avis supprimé !');
    }
}