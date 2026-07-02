<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AIController extends Controller
{
    public function generateFromImage(Request $request)
{
    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Convertir l'image en base64
    $image = $request->file('image');
    $imageData = base64_encode(file_get_contents($image->getRealPath()));
    $mimeType = $image->getMimeType();

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(30)->withHeaders([
            'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
            'model'   => 'meta-llama/llama-4-scout-17b-16e-instruct',
            'messages' => [
                [
                    'role'    => 'system',
                    'content' => 'Tu es un expert en e-commerce marocain. Analyse les images de produits et génère des informations commerciales. Réponds UNIQUEMENT avec du JSON valide.'
                ],
                [
                    'role'    => 'user',
                    'content' => [
                        [
                            'type' => 'image_url',
                            'image_url' => [
                                'url' => "data:{$mimeType};base64,{$imageData}"
                            ]
                        ],
                        [
                            'type' => 'text',
                            'text' => 'Analyse cette image de produit et génère les informations suivantes en JSON :
{
  "nom": "nom du produit",
  "description": "description attractive 60-80 mots",
  "prix_suggere": 150,
  "categorie": "parmi: Vêtements, Électronique, Chaussures, Sport, Maison, Beauté",
  "mots_cles": "mot1, mot2, mot3"
}'
                        ]
                    ]
                ],
            ],
            'max_tokens'  => 400,
            'temperature' => 0.7,
        ]);

        if($response->successful()) {
            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? null;
            $content = trim(preg_replace('/```json|```/', '', $content));
            $parsed = json_decode($content, true);

            if($parsed) {
                return response()->json(['success' => true, 'data' => $parsed]);
            }
            return response()->json(['success' => false, 'message' => 'Format invalide']);
        }

        return response()->json(['success' => false, 'message' => 'Erreur API : ' . $response->body()]);

    } catch(\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}}