<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Str;

use App\Exports\UsersExport;
use Illuminate\Http\Request;
use App\Mail\ResetUserPassword;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class UserControlleur extends Controller
{
    // Liste + recherche + filtre
    public function index(Request $request)
    {
        $user = $request->user();

        // Vérifier les permissions
        if (!$user || !$user->can('users.view')) {
            abort(403, 'Vous n\'avez pas la permission de voir les utilisateurs.');
        }

        $query = User::where('is_active', 1);
        $search = trim($request->input('search'));
        if (strlen($search) >= 2) {
            $search = strtolower($search); // mettre la valeur recherchée en minuscules
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(prenom) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(email) LIKE ?', ["%{$search}%"]);
            });
        }



        // Filtre par rôle
        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->input('role'));
            });
        }

        $users = $query->latest()->get();

        return view('pages.users.index', compact('users'));
    }

    // Ajouter utilisateur
    public function store(Request $request)
    {
        $user = $request->user();
        // Vérifier les permissions
        if (!$user || !$user->can('users.create')) {
            abort(403, 'Vous n\'avez pas la permission de créer un utilisateur.');
        }

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'role' => 'required|string',
            'email' => 'required|email',
            'telephone' => 'required|string|max:20',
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

        if (!Role::where('name', $request->input('role'))->exists()) {
            return back()->withErrors(['role' => 'Rôle invalide']);
        }

        // ✅ Génération du mot de passe
        $password = $this->generatePassword(10);

        // Création de l'utilisateur
        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($password),
            'is_active' => 1,
        ]);

        $user->assignRole($request->input('role'));

        // ✅ Envoi de l'email avec le mot de passe
        Mail::to($user->email)->send(new \App\Mail\NewUserPassword($user, $password));

        return redirect()
            ->route('users.index')
            ->with('alert', [
                'type' => 'success',
                'message' => 'Utilisateur ajouté avec succès'
            ]);


    }

    public function destroy($id)
    {
        $currentUser = request()->user();
        if (!$currentUser || !$currentUser->can('users.delete')) {
            abort(403, 'Vous n\'avez pas la permission de supprimer un utilisateur.');
        }

        $user = User::findOrFail($id);
        $user->delete();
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
        $currentUser = $request->user();
        if (!$currentUser || !$currentUser->can('users.update')) {
            abort(403, 'Vous n\'avez pas la permission de modifier un utilisateur.');
        }

        if ((int) $id === (int) $currentUser->id) {
            abort(403, 'Vous ne pouvez pas modifier votre propre compte depuis cette interface.');
        }

        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email',
            'telephone' => 'required',
            'role' => 'required',
            'password' => 'nullable|min:6'
        ]);
        $user = User::findOrFail($id);
        $ancienRole = $user->roles->pluck('name')->first();
        $roleChange = $ancienRole !== $request->input('role');

        $user->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->input('password'))]);
        }

        $user->syncRoles([$request->input('role')]);
        if ($roleChange) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        return redirect()
            ->route('users.index')
            ->with('alert', [
                'type' => 'success',
                'message' => $roleChange
                    ? "Utilisateur mis à jour et déconnecté (changement de rôle : {$ancienRole} → {$request->input('role')})"
                    : 'Utilisateur mis à jour avec succès'
            ]);

    }

    public function resetPassword(Request $request, $id)
    {
        $currentUser = $request->user();

        if (!$currentUser || !$currentUser->can('users.update')) {
            abort(403, 'Vous n\'avez pas la permission de réinitialiser un mot de passe.');
        }
      
        if ((int) $id === (int) $currentUser->id) {
            abort(403, 'Vous ne pouvez pas réinitialiser votre propre mot de passe depuis cette interface.');
        }

        $user = User::findOrFail($id);

        $newPassword = $this->generatePassword(10);
        $user->update(['password' => Hash::make($newPassword)]);

        DB::table('sessions')->where('user_id', $user->id)->delete();

        Mail::to($user->email)->send(new ResetUserPassword($user, $newPassword));

        return redirect()
            ->route('users.index')
            ->with('alert', [
                'type'    => 'success',
                'message' => "Nouveau mot de passe généré et envoyé à {$user->email}.",
            ]);
    }

    private function generatePassword($length = 10)
    {
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $special = '@#$%&*!';
        $all = $upper . $lower . $numbers . $special;

        $password = '';
        $password .= $upper[random_int(0, strlen($upper) - 1)];
        $password .= $lower[random_int(0, strlen($lower) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $special[random_int(0, strlen($special) - 1)];

        for ($i = 4; $i < $length; $i++) {
            $password .= $all[random_int(0, strlen($all) - 1)];
        }
      
        return str_shuffle($password);
    }

    public function export(Request $request)
    {
        $user = $request->user();

        if (!$user || !$user->can('users.export')) {
            abort(403);
        }

        $request->validate([
            'format' => 'required|in:excel,pdf'
        ]);
        $query = User::where('is_active', 1);
        if ($request->filled('search') && strlen($request->input('search')) >= 2) {
            $search = strtolower($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(prenom) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(email) LIKE ?', ["%{$search}%"]);
            });
        }
        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->input('role'));
            });
        }
        $users = $query->latest()->get();
        if ($request->input('format') === 'excel') {
            return Excel::download(
                new UsersExport($users),
                'utilisateurs.xlsx'
            );
        }
        if ($request->input('format') === 'pdf') {
            $pdf = Pdf::loadView('exports.users_pdf', [
                'users' => $users
            ]);
            return $pdf->download('utilisateurs.pdf');
        }
    }

}
