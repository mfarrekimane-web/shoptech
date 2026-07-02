<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $message = $request->input('message');

        // Récupérer tous les produits de la BDD
        $products = Product::with('category')->get();
        
        // Construire la liste des produits pour l'IA
        $productsList = $products->map(function($p) {
            return "- {$p->name} | Catégorie: {$p->category?->name} | Prix: {$p->price} MAD | Stock: {$p->stock}";
        })->join("\n");

        // Prompt système
        $systemPrompt = "Tu es un assistant commercial pour ShopTech, une boutique en ligne marocaine. 
Tu dois aider les clients à trouver les produits qui correspondent à leurs besoins.
Réponds toujours en français de manière chaleureuse et professionnelle.
Voici les produits disponibles dans notre boutique :

{$productsList}

Quand tu recommandes des produits, mentionne toujours le nom exact et le prix en MAD.
Si le client demande quelque chose qu'on n'a pas, dis-le poliment.
Limite ta réponse à 150 mots maximum.";

        // Appel API Groq
        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
'model' => 'llama-3.3-70b-versatile',
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $message],
            ],
            'max_tokens' => 300,
            'temperature' => 0.7,
        ]);

        $data = $response->json();
        $reply = $data['choices'][0]['message']['content'] ?? 'Désolé, je n\'ai pas pu traiter votre demande.';

        return response()->json(['reply' => $reply]);
    }
}