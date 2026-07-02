<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Afficher tous les produits
public function index(Request $request)
{
    $categories = \App\Models\Category::all();
    
    $query = Product::query();
    
    if($request->has('category') && $request->category != 'all') {
        $query->where('category_id', $request->category);
    }
    
    $products = $query->get();
    
    return view('products.index', compact('products', 'categories'));
}

    // Afficher un seul produit
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
    // Afficher le panier
public function cart()
{
    $cart = session()->get('cart', []);
    return view('products.cart', compact('cart'));
}

// Ajouter au panier
public function addToCart(Request $request, Product $product)
{
    $cart = session()->get('cart', []);
    $quantity = $request->quantity ?? 1;

    if(isset($cart[$product->id])) {
        $cart[$product->id]['quantity'] += $quantity;
    } else {
        $cart[$product->id] = [
            'name'     => $product->name,
            'price'    => $product->price,
            'image'    => $product->image,
            'quantity' => $quantity,
            'stock'    => $product->stock,
        ];
    }

    session()->put('cart', $cart);
    return redirect()->back()->with('success', 'Produit ajouté au panier !');
}

public function updateCart(Request $request, $id)
{
    $cart = session()->get('cart', []);
    if(isset($cart[$id])) {
        if($request->quantity > 0) {
            $cart[$id]['quantity'] = $request->quantity;
        } else {
            unset($cart[$id]);
        }
        session()->put('cart', $cart);
    }
    return redirect()->route('cart')->with('success', 'Panier mis à jour !');
}

public function removeFromCart($id)
{
    $cart = session()->get('cart', []);
    unset($cart[$id]);
    session()->put('cart', $cart);
    return redirect()->route('cart')->with('success', 'Produit retiré du panier !');
}

public function clearCart()
{
    session()->forget('cart');
    return redirect()->route('cart')->with('success', 'Panier vidé !');
}
// Afficher le formulaire d'ajout
public function create()
{
    $categories = \App\Models\Category::all();
    return view('products.create', compact('categories'));
}
// Sauvegarder le nouveau produit
public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $imagePath = null;
    if($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');
    }
Product::create([
    'category_id' => $request->category_id,
    'name' => $request->name,
    'description' => $request->description,
    'price' => $request->price,
    'stock' => $request->stock,
    'image' => $imagePath,
]);

    return redirect()->route('products.index')->with('success', 'Produit ajouté avec succès !');
}
// Afficher le formulaire de modification
public function edit(Product $product)
{
    return view('products.edit', compact('product'));
}

// Supprimer un produit
public function destroy(Product $product)
{
    if($product->image) {
        Storage::disk('public')->delete($product->image);
    }
    
    $product->delete();
    
    return redirect()->route('products.index')->with('success', 'Produit supprimé avec succès !');
}

// Sauvegarder les modifications
public function update(Request $request, Product $product)
{
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if($request->hasFile('image')) {
        if($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->image = $request->file('image')->store('products', 'public');
    }

    $product->update([
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
        'stock' => $request->stock,
        'image' => $product->image,
    ]);

    return redirect()->route('products.index')->with('success', 'Produit modifié avec succès !');
}
public function checkout()
{
    $cart = session()->get('cart', []);
    if(empty($cart)) {
        return redirect()->route('cart')->with('error', 'Votre panier est vide !');
    }
    $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    return view('products.checkout', compact('cart', 'total'));
}

public function placeOrder(Request $request)
{
    $cart = session()->get('cart', []);
    if(empty($cart)) {
        return redirect()->route('cart');
    }

    $request->validate([
        'shipping_address' => 'required|string|min:10',
    ]);

    $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

    $order = \App\Models\Order::create([
        'user_id'          => auth()->id(),
        'total'            => $total,
        'status'           => 'en_attente',
        'payment_method'   => 'stripe',
        'payment_status'   => 'unpaid',
        'shipping_address' => $request->shipping_address,
    ]);

    foreach($cart as $productId => $item) {
        $order->items()->create([
            'product_id' => $productId,
            'quantity'   => $item['quantity'],
            'price'      => $item['price'],
        ]);

        // Déduire le stock
        \App\Models\Product::find($productId)?->decrement('stock', $item['quantity']);
        
        // Enregistrer le mouvement de stock
        \App\Models\StockMovement::create([
            'product_id' => $productId,
            'type'       => 'sortie',
            'quantity'   => $item['quantity'],
            'reason'     => 'Commande #' . $order->id,
            'user_id'    => auth()->id(),
        ]);
    }

    session()->forget('cart');

    return redirect()->route('order.confirmation', $order)->with('success', 'Commande passée avec succès !');
}
public function confirmation(\App\Models\Order $order)
{
    $order->load('items.product');
    return view('products.confirmation', compact('order'));
}
public function addMultipleToCart(Request $request)
{
    $cart = session()->get('cart', []);
    $products = $request->input('products', []);

    foreach($products as $productId) {
        $product = Product::find($productId);
        if($product && $product->stock > 0) {
            if(isset($cart[$productId])) {
                $cart[$productId]['quantity']++;
            } else {
                $cart[$productId] = [
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image,
                    'quantity' => 1,
                    'stock' => $product->stock,
                ];
            }
        }
    }

    session()->put('cart', $cart);
    return redirect()->route('cart')->with('success', 'Tenue ajoutée au panier !');
}
}
