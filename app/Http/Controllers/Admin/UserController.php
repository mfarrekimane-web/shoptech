<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(15);
        
        $stats = [
            'total'  => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'clients' => User::where('role', 'client')->orWhereNull('role')->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    public function destroy(User $user)
    {
        if($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte !');
        }

        $user->delete();
        return back()->with('success', 'Utilisateur supprimé avec succès !');
    }

    public function toggleRole(User $user)
    {
        if($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre rôle !');
        }

        $user->update([
            'role' => $user->role === 'admin' ? 'client' : 'admin'
        ]);

        return back()->with('success', 'Rôle mis à jour !');
    }
}