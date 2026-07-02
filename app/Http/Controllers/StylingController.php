<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Http;

class StylingController extends Controller
{
    public function suggest(Request $request)
    {
        $occasion = $request->input('occasion');
        $budget = $request->input('budget');
        $genre = $request->input('genre');

        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->get();

        $productsList = $products->map(function($p) {
            return "ID:{$p->id} | {$p->name} | Categorie: {$p->category?->name} | Prix: {$p->price} MAD";
        })->join("\n");

        $prompt = "Tu es un styliste personnel expert pour ShopTech.
Un client cherche une tenue pour : {$occasion}
Genre : {$genre}
Budget maximum : {$budget} MAD

Produits disponibles :
{$productsList}

IMPORTANT : 
- Choisis UNIQUEMENT des produits adaptés au genre {$genre}
- Pour une Femme : privilégie robes, vêtements féminins, accessoires féminins
- Pour un Homme : privilégie vêtements masculins, accessoires masculins
- Respecte le budget maximum de {$budget} MAD
- Compose 2 à 4 produits cohérents et complémentaires

Reponds UNIQUEMENT en JSON valide sans texte avant ou apres :
{\"titre\": \"Titre\", \"description\": \"Description\", \"conseil_style\": \"Conseil\", \"produits\": [{\"id\": 1, \"raison\": \"Raison\"}], \"total\": 100}";
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => 'llama-3.3-70b-versatile',
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
            'max_tokens' => 500,
            'temperature' => 0.7,
        ]);

        $data = $response->json();
        $content = $data['choices'][0]['message']['content'] ?? '{}';
        $content = preg_replace('/```json|```/', '', $content);
        $content = trim($content);

        try {
            $styling = json_decode($content, true);

            $recommendedProducts = [];
            foreach($styling['produits'] as $item) {
                $product = $products->firstWhere('id', $item['id']);
                if($product) {
                    $recommendedProducts[] = [
                        'product' => $product,
                        'raison' => $item['raison'],
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'titre' => $styling['titre'],
                'description' => $styling['description'],
                'conseil_style' => $styling['conseil_style'],
                'produits' => $recommendedProducts,
                'total' => $styling['total'],
            ]);

        } catch(\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la generation.',
            ]);
        }
    }
}