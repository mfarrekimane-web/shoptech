<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $admin = auth()->user();
        return view('admin.settings.index', compact('suppliers', 'admin'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
        ]);

        $data = ['name' => $request->name, 'email' => $request->email];

        if($request->filled('password')) {
            $request->validate(['password' => 'min:6|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        auth()->user()->update($data);
        return back()->with('success', 'Profil mis à jour avec succès !');
    }

    public function storeSupplier(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
        ]);

        Supplier::create($request->all());
        return back()->with('success', 'Fournisseur ajouté avec succès !');
    }

    public function destroySupplier(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('success', 'Fournisseur supprimé !');
    }

    public function updateSupplier(Request $request, Supplier $supplier)
    {
        $supplier->update($request->all());
        return back()->with('success', 'Fournisseur mis à jour !');
    }
    public function toggleStatus(Supplier $supplier)
{
    $supplier->update([
        'status' => $supplier->status === 'actif' ? 'inactif' : 'actif'
    ]);
    
    return back()->with('success', 'Statut du fournisseur mis à jour !');
}
public function uploadAvatar(Request $request)
{
    $request->validate([
        'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $user = auth()->user();

    if($user->avatar) {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
    }

    $path = $request->file('avatar')->store('avatars', 'public');
    $user->update(['avatar' => $path]);

    return back()->with('success', 'Photo de profil mise à jour !');
}
}