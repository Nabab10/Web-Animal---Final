<table class="table align-middle table-row-dashed fs-6 gy-5">
    <thead>
        <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
            <th>Nom du rôle</th>
            <th>Permissions</th>
            <th class="text-end">Nombre d'utilisateurs</th>
            <th class="text-end">Actions</th>
        </tr>
    </thead>
    <tbody class="fw-semibold text-gray-600">
        @forelse($roles as $role)
            <tr>
                <td>
                    <span class="badge badge-light-primary fw-bold fs-6">
                        {{ ucfirst($role->name) }}
                        @if($role->name === 'admin')
                            <i class="bi bi-shield-lock ms-1" title="Rôle protégé"></i>
                        @endif
                    </span>
                </td>
                <td>
                    @if($role->permissions_count > 0)
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($role->permissions->take(3) as $permission)
                                <span class="badge badge-light-info">{{ $permission->name }}</span>
                            @endforeach
                            @if($role->permissions_count > 3)
                                <span class="badge badge-light-warning">+{{ $role->permissions_count - 3 }} autres</span>
                            @endif
                        </div>
                    @else
                        <span class="text-muted">Aucune permission</span>
                    @endif
                </td>
                <td class="text-end">
                    <span class="badge badge-light-success">{{ $role->users_count ?? 0 }}</span>
                </td>
                <td class="text-end">
                    @if($role->name === 'admin')
                        <button class="btn btn-sm btn-light-secondary" disabled title="Les permissions de l'administrateur ne peuvent pas être modifiées">
                            <i class="bi bi-gear me-1"></i>Gérer les permissions
                        </button>
                    @else
                        <button class="btn btn-sm btn-light-primary" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editPermissionsModal{{ $role->id }}">
                            <i class="bi bi-gear me-1"></i>Gérer les permissions
                        </button>
                    @endif
                </td>
            </tr>

            <!-- Modal pour gérer les permissions (uniquement si ce n'est pas admin) -->
            @if($role->name !== 'admin')
            <div class="modal fade" id="editPermissionsModal{{ $role->id }}" tabindex="-1" aria-labelledby="editPermissionsModalLabel{{ $role->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form method="POST" action="{{ route('roles.update-permissions', $role->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title" id="editPermissionsModalLabel{{ $role->id }}">
                                    Gérer les permissions - {{ ucfirst($role->name) }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Sélectionner les permissions :</label>
                                    <div class="border rounded p-3" style="max-height: 400px; overflow-y: auto;">
                                        @forelse($allPermissions as $permission)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       name="permissions[]" 
                                                       value="{{ $permission->id }}"
                                                       id="permission_{{ $role->id }}_{{ $permission->id }}"
                                                       {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="permission_{{ $role->id }}_{{ $permission->id }}">
                                                    {{ $permission->name }}
                                                </label>
                                            </div>
                                        @empty
                                            <p class="text-muted">Aucune permission disponible. Créez d'abord des permissions.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        @empty
            <tr>
                <td colspan="4" class="text-center text-muted">Aucun rôle trouvé.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@if($roles->hasPages())
    <div class="d-flex justify-content-end mt-4">
        {{ $roles->links('pagination.custom') }}
    </div>
@endif

