<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Mail\ResetUserPassword;
use App\Models\Ferme;
use App\Models\User;
use App\Models\UserLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class UserControlleur extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user || !$user->can('users.view')) {
            abort(403, "Vous n'avez pas la permission de voir les utilisateurs.");
        }

        $query = User::query()
            ->where('is_active', 1)
            ->with(['roles', 'assignedTechnicianFermes:id,nom']);

        $search = trim($request->input('search'));

        if (strlen($search) >= 2) {
            $search = strtolower($search);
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

        $users = $query->latest()->paginate(10)->withQueryString();
        $fermes = Ferme::query()
            ->with('user:id,nom,prenom')
            ->orderBy('nom')
            ->get(['id', 'nom', 'commune', 'ville', 'user_id']);

        return view('pages.users.index', compact('users', 'fermes'));
    }

    public function store(Request $request)
    {
        $currentUser = $request->user();
        if (!$currentUser || !$currentUser->can('users.create')) {
            abort(403, "Vous n'avez pas la permission de creer un utilisateur.");
        }
        $validator = $this->makeUserValidator($request);
        if ($validator->fails()) {
            return $this->validationErrorResponse(
                $request,
                $validator,
                'addUser',
                ['openAddUserModal' => true],
            );
        }

        $password = $this->generatePassword(10);
        $role = (string) $request->input('role');
        $fermeIds = $this->normalizeFermeIds($request);

        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($password),
            'is_active' => 1,
        ]);

        $user->assignRole($role);
        $this->syncTechnicianAssignments($user, $role, $fermeIds);

        UserLog::create([
            'user_id' => $currentUser->id,
            'action' => 'ajout_utilisateur',
        ]);

        Mail::to($user->email)->send(
            new \App\Mail\NewUserPassword($user, $password),
        );

        $message = $role === 'technicien'
            ? 'Technicien ajoute avec succes et fermes attribuees.'
            : 'Utilisateur ajoute avec succes';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('users.index')
            ->with('alert', [
                'type' => 'success',
                'message' => $message,
            ]);
    }

    public function destroy($id)
    {
        $currentUser = request()->user();

        if (!$currentUser || !$currentUser->can('users.delete')) {
            abort(
                403,
                "Vous n'avez pas la permission de supprimer un utilisateur.",
            );
        }

        $user = User::findOrFail($id);

        UserLog::create([
            'user_id' => $currentUser->id,
            'action' => 'suppression_utilisateur',
        ]);

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('alert', [
                'type' => 'success',
                'message' => 'Utilisateur supprime avec succes',
            ]);
    }

    public function update(Request $request, $id)
    {
        $currentUser = $request->user();

        if (!$currentUser || !$currentUser->can('users.update')) {
            abort(403, "Vous n'avez pas la permission de modifier un utilisateur.");
        }

        if ((int) $id === (int) $currentUser->id) {
            abort(
                403,
                'Vous ne pouvez pas modifier votre propre compte depuis cette interface.',
            );
        }

        $validator = $this->makeUserValidator($request, (int) $id);

        if ($validator->fails()) {
            return $this->validationErrorResponse(
                $request,
                $validator,
                'editUser',
                ['openEditUserModal' => $id],
            );
        }

        $user = User::findOrFail($id);
        $ancienRole = $user->roles->pluck('name')->first();
        $newRole = (string) $request->input('role');
        $roleChange = $ancienRole !== $newRole;
        $fermeIds = $this->normalizeFermeIds($request);

        $user->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
        ]);

        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->input('password')),
            ]);
        }

        $user->syncRoles([$newRole]);
        $this->syncTechnicianAssignments($user, $newRole, $fermeIds);

        if ($roleChange) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        UserLog::create([
            'user_id' => $currentUser->id,
            'action' => 'modification_utilisateur',
        ]);

        $message = $newRole === 'technicien'
            ? 'Technicien mis a jour avec succes et fermes synchronisees.'
            : 'Utilisateur mis a jour avec succes';

        if ($roleChange) {
            $message .= " Le changement de role a aussi force la deconnexion de l'utilisateur.";
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('users.index')
            ->with('alert', [
                'type' => 'success',
                'message' => $message,
            ]);
    }

    public function resetPassword(Request $request, $id)
    {
        $currentUser = $request->user();

        if (!$currentUser || !$currentUser->can('users.update')) {
            abort(
                403,
                "Vous n'avez pas la permission de reinitialiser un mot de passe.",
            );
        }

        if ((int) $id === (int) $currentUser->id) {
            abort(
                403,
                'Vous ne pouvez pas reinitialiser votre propre mot de passe depuis cette interface.',
            );
        }

        $user = User::findOrFail($id);

        $newPassword = $this->generatePassword(10);
        $user->update(['password' => Hash::make($newPassword)]);

        DB::table('sessions')->where('user_id', $user->id)->delete();

        Mail::to($user->email)->send(
            new ResetUserPassword($user, $newPassword),
        );

        UserLog::create([
            'user_id' => $currentUser->id,
            'action' => 'reinitialisation_mdp_utilisateur',
        ]);

        return redirect()
            ->route('users.index')
            ->with('alert', [
                'type' => 'success',
                'message' =>
                    "Nouveau mot de passe genere et envoye a {$user->email}.",
            ]);
    }

    public function export(Request $request)
    {
        $user = $request->user();

        if (!$user || !$user->can('users.export')) {
            abort(403);
        }

        $request->validate([
            'format' => 'required|in:excel,pdf',
        ]);

        $query = User::query()->where('is_active', 1);

        if (
            $request->filled('search') &&
            strlen($request->input('search')) >= 2
        ) {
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
                'utilisateurs.xlsx',
            );
        }

        if ($request->input('format') === 'pdf') {
            $pdf = Pdf::loadView('exports.users_pdf', [
                'users' => $users,
            ]);

            return $pdf->download('utilisateurs.pdf');
        }
    }

    private function makeUserValidator(Request $request, ?int $userId = null)
    {
        $emailRule = Rule::unique('users', 'email');

        if ($userId) {
            $emailRule = $emailRule->ignore($userId);
        }

        $validator = Validator::make(
            $request->all(),
            [
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'role' => 'required|string|exists:roles,name',
                'email' => ['required', 'email', 'max:255', $emailRule],
                'telephone' => 'required|string|max:20',
                'password' => 'nullable|string|min:6',
                'ferme_ids' => 'nullable|array',
                'ferme_ids.*' => 'integer|exists:fermes,id',
            ],
            [
                'nom.required' => 'Le nom est requis.',
                'prenom.required' => 'Le prenom est requis.',
                'role.required' => 'Le role est requis.',
                'role.exists' => 'Le role selectionne est invalide.',
                'email.required' => "L'email est requis.",
                'email.email' => "L'adresse email n'est pas valide.",
                'email.unique' => 'Cette adresse email est deja utilisee.',
                'telephone.required' => 'Le telephone est requis.',
                'password.min' =>
                    'Le mot de passe doit contenir au moins 6 caracteres.',
                'ferme_ids.array' =>
                    'Les fermes attribuees doivent etre transmises sous forme de liste.',
                'ferme_ids.*.exists' =>
                    'Une ferme selectionnee est introuvable.',
            ],
        );

        $validator->after(function ($validator) use ($request) {
            $role = (string) $request->input('role');
            $fermeIds = $this->normalizeFermeIds($request);

            if ($role === 'technicien' && count($fermeIds) === 0) {
                $validator->errors()->add(
                    'ferme_ids',
                    'Vous devez attribuer au moins une ferme a un technicien.',
                );
            }

            if (count($fermeIds) > 0) {
                $activeFermesCount = Ferme::query()
                    ->whereIn('id', $fermeIds)
                    ->count();

                if ($activeFermesCount !== count($fermeIds)) {
                    $validator->errors()->add(
                        'ferme_ids',
                        'Au moins une ferme selectionnee est inactive ou introuvable.',
                    );
                }
            }
        });

        return $validator;
    }

    private function normalizeFermeIds(Request $request): array
    {
        return collect($request->input('ferme_ids', []))
            ->filter(fn($id) => $id !== null && $id !== '')
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    private function syncTechnicianAssignments(
        User $user,
        string $role,
        array $fermeIds,
    ): void {
        if ($role === 'technicien') {
            $user->assignedTechnicianFermes()->sync($fermeIds);
            return;
        }

        $user->assignedTechnicianFermes()->sync([]);
    }

    private function validationErrorResponse(
        Request $request,
        $validator,
        string $bag,
        array $sessionData = [],
    ) {
        if ($request->expectsJson()) {
            return response()->json(
                [
                    'message' => 'Veuillez corriger les erreurs du formulaire.',
                    'errors' => $validator->errors(),
                ],
                422,
            );
        }

        $response = back()->withErrors($validator, $bag)->withInput();

        foreach ($sessionData as $key => $value) {
            $response->with($key, $value);
        }

        return $response;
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
}
