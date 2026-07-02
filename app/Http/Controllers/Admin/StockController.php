<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockController extends Controller
{
    // Liste des mouvements
    public function index()
    {
        $movements = StockMovement::with('product', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $products = Product::orderBy('name')->get();
        $lowStock = Product::where('stock', '<=', 5)->get();

        return view('admin.stock.index', compact('movements', 'products', 'lowStock'));
    }

    // Ajouter un arrivage (entrée)
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'supplier'   => 'nullable|string|max:255',
            'reason'     => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Créer le mouvement
        StockMovement::create([
            'product_id' => $product->id,
            'type'       => 'entrée',
            'quantity'   => $request->quantity,
            'supplier'   => $request->supplier,
            'reason'     => $request->reason ?? 'Arrivage fournisseur',
            'user_id'    => auth()->id(),
        ]);

        // Mettre à jour le stock du produit
        $product->increment('stock', $request->quantity);

        return redirect()->route('admin.stock.index')
            ->with('success', 'Arrivage de ' . $request->quantity . ' unités ajouté pour ' . $product->name);
    }

    // Sortie manuelle de stock
    public function sortie(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);

        if($request->quantity > $product->stock) {
            return back()->with('error', 'Stock insuffisant ! Stock actuel : ' . $product->stock);
        }

        StockMovement::create([
            'product_id' => $product->id,
            'type'       => 'sortie',
            'quantity'   => $request->quantity,
            'reason'     => $request->reason ?? 'Sortie manuelle',
            'user_id'    => auth()->id(),
        ]);

        $product->decrement('stock', $request->quantity);

        return redirect()->route('admin.stock.index')
            ->with('success', 'Sortie de ' . $request->quantity . ' unités enregistrée pour ' . $product->name);
    }
}