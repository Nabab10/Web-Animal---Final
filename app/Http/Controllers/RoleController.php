<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->can('roles.view')) {
            abort(403, 'Vous n\'avez pas la permission de voir les rôles.');
        }

        $search = $request->input('search');
        
        $query = Role::with('permissions')
            ->withCount('permissions')
            ->withCount('users');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $roles = $query->orderBy('name')->paginate(10)->withQueryString();
        $allPermissions = Permission::orderBy('name')->get();

        return view('pages.roles.index', compact('roles', 'allPermissions', 'search'));
    }

    public function updatePermissions(Request $request, Role $role)
    {
        $user = $request->user();
        if (!$user || !$user->can('roles.manage')) {
            abort(403, 'Vous n\'avez pas la permission de gérer les rôles.');
        }
        
        if ($role->name === 'admin') {
            return redirect()->route('roles.index')
                ->with('alert', [
                    'type' => 'error',
                    'message' => 'Les permissions du rôle administrateur ne peuvent pas être modifiées.'
                ]);
        }

        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $permissionIds = collect($request->input('permissions', []))
            ->map(static fn ($id) => (int) $id)
            ->unique()
            ->values();

        $permissions = Permission::query()
            ->whereIn('id', $permissionIds)
            ->get();

        $role->syncPermissions($permissions);
        return redirect()->route('roles.index')
            ->with('alert', [
                'type' => 'success',
                'message' => 'Permissions mises à jour avec succès pour le rôle ' . $role->name
            ]);
    }
}
