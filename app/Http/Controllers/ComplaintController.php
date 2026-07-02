<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Product;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    // Client envoie une réclamation
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        Complaint::create([
            'user_id'    => auth()->id(),
            'product_id' => $product->id,
            'subject'    => $request->subject,
            'message'    => $request->message,
            'priority'   => 'moyenne',
            'from_review'=> false,
        ]);

        return back()->with('success', 'Votre réclamation a été envoyée à l\'équipe !');
    }

    // Admin — liste des réclamations
    public function index()
    {
        $complaints = Complaint::with('user', 'product')
            ->orderByRaw("CASE status 
                WHEN 'nouveau' THEN 1 
                WHEN 'en_traitement' THEN 2 
                WHEN 'résolu' THEN 3 END")
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'nouveau'       => Complaint::where('status', 'nouveau')->count(),
            'en_traitement' => Complaint::where('status', 'en_traitement')->count(),
            'résolu'        => Complaint::where('status', 'résolu')->count(),
            'total'         => Complaint::count(),
        ];

        return view('admin.complaints.index', compact('complaints', 'stats'));
    }

    // Admin — changer statut
    public function updateStatus(Request $request, Complaint $complaint)
    {
        $request->validate([
            'status' => 'required|in:nouveau,en_traitement,résolu'
        ]);

        $complaint->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis à jour !');
    }
}