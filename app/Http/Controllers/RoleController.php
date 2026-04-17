<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RolesExport;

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

    public function export(Request $request)
{
    $roles = Role::with('permissions', 'users')->get();
    $format = $request->input('format');

    if ($format === 'pdf') {
        return $this->exportPdf($roles);
    }

    if ($format === 'excel') {
        return $this->exportExcel($roles);
    }

    return back()->with('alert', [
        'type' => 'error',
        'message' => 'Format invalide sélectionné'
    ]);
}

// Méthode PDF
protected function exportPdf($roles)
{
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.roles', [
        'roles' => $roles
    ]);

    return $pdf->download('roles_export_' . now()->format('Y_m_d_His') . '.pdf');
}

// Méthode Excel
protected function exportExcel($roles)
{
    return \Maatwebsite\Excel\Facades\Excel::download(
        new \App\Exports\RolesExport($roles),
        'roles_export_' . now()->format('Y_m_d_His') . '.xlsx'
    );
}
}
