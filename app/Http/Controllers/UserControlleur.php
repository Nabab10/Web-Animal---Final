<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserControlleur extends Controller
{
    // Liste + recherche + filtre
    public function index(Request $request)
    {
        $query = User::where('is_active', 1);

        // 🔎 Recherche (nom, prénom, email)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%$search%")
                  ->orWhere('prenom', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        // Filtre par rôle
        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        $users = $query->latest()->get();

        return view('pages.users.index', compact('users'));
    }

    // Ajouter utilisateur
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'role' => 'required|string',
            'email' => 'required|email',
            'telephone' => 'required|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        $existingUser = User::where('email', $request->email)
            ->where('is_active', '!=', 0)
            ->first();

        if ($existingUser) {
            return redirect()
    ->back()
    ->with('alert', [
        'type' => 'error',
        'message' => 'Cet utilisateur existe déjà'
    ]);

        }

        if (!Role::where('name', $request->role)->exists()) {
            return back()->withErrors(['role' => 'Rôle invalide']);
        }

        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password),
            'is_active' => 1,
        ]);

        $user->assignRole($request->role);

        return redirect()
    ->route('users.index')
    ->with('alert', [
        'type' => 'success',
        'message' => 'Utilisateur ajouté avec succès'
    ]);
    }

    // Désactiver
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => 0]);

        return redirect()
    ->route('users.index')
    ->with('alert', [
        'type' => 'success',
        'message' => 'Utilisateur supprimé avec succès'
    ]);

    }

    // Mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email',
            'telephone' => 'required',
            'role' => 'required',
            'password' => 'nullable|min:6'
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $user->syncRoles([$request->role]);

        return redirect()
    ->route('users.index')
    ->with('alert', [
        'type' => 'success',
        'message' => 'Utilisateur mis à jour avec succès'
    ]);

    }
}
