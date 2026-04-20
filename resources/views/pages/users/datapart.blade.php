<table class="table align-middle table-row-dashed fs-6 gy-5">
    <thead>
        <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
            <th>Nom</th>
            <th>Prénoms</th>
            <th>Rôle</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th class="text-end">Actions</th>
        </tr>
    </thead>
    <tbody class="fw-semibold text-gray-600">
        @forelse($users as $user)
            <tr>
                <td>{{ $user->nom }}</td>
                <td>{{ $user->prenom }}</td>
                <td>{{ $user->getRoleNames()->first() ?? '-' }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->telephone }}</td>
                <td class="text-end">
                    @php($isSelf = auth()->id() === $user->id)
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light" type="button" id="actionMenu{{ $user->id }}"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Action
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionMenu{{ $user->id }}">
                            <!-- Modifier : masqué si c'est soi-même -->
                            @can('users.update')
                                @if(!$isSelf)
                                    <li>
                                        <button class="dropdown-item" data-bs-toggle="modal"
                                            data-bs-target="#editUserModal{{ $user->id }}">
                                            <i class="bi bi-pencil me-2"></i> Modifier
                                        </button>
                                    </li>
                                @else
                                    <li>
                                        <span class="dropdown-item text-muted" title="Vous ne pouvez pas modifier votre propre compte">
                                            <i class="bi bi-lock me-2"></i> Modifier (vous-même)
                                        </span>
                                    </li>
                                @endif
                            @endcan
                            <!-- Générer un mot de passe : masqué si c'est soi-même -->
                            @can('users.update')
                                @if(!$isSelf)
                                    <li>
                                        <form id="resetPasswordForm{{ $user->id }}"
                                            method="POST"
                                            action="{{ route('users.reset-password', $user->id) }}">
                                            @csrf
                                            <button type="button"
                                                class="dropdown-item text-warning"
                                                onclick="confirmResetPassword(
                                                    '{{ $user->id }}',
                                                    '{{ addslashes($user->prenom . ' ' . $user->nom) }}',
                                                    '{{ addslashes($user->email) }}'
                                                )">
                                                <i class="bi bi-key me-2"></i> Générer un mot de passe
                                            </button>
                                        </form>
                                    </li>
                                @endif
                            @endcan
                            <!-- Supprimer : masqué si c'est soi-même -->
                            @can('users.delete')
                                @if(!$isSelf)
                                    <li>
                                        <form id="deleteUserForm{{ $user->id }}" method="POST" action="{{ route('users.destroy', $user->id) }}">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button"
                                                class="dropdown-item text-danger js-delete-user"
                                                data-id="{{ $user->id }}"
                                                data-name="{{ $user->prenom . ' ' . $user->nom }}">
                                                <i class="bi bi-trash me-2"></i> Supprimer
                                            </button>
                                        </form>
                                    </li>
                                @endif
                            @endcan
                        </ul>
                    </div>

                    @can('users.update')
                        @if(!$isSelf)
                        <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1"
                            aria-labelledby="editUserModalLabel{{ $user->id }}" aria-hidden="true" data-bs-backdrop="static">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('users.update', $user->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editUserModalLabel{{ $user->id }}">Modifier
                                                l'utilisateur</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Fermer"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Nom</label>
                                                <input type="text" name="nom" class="form-control" value="{{ $user->nom }}"
                                                    required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Prénom</label>
                                                <input type="text" name="prenom" class="form-control"
                                                    value="{{ $user->prenom }}" required>
                                            </div>
                                            {{-- <div class="mb-3">
                                                <label class="form-label">Rôle</label>
                                                <select name="role" class="form-select" required>
                                                    @foreach(['admin', 'technicien', 'chercheur', 'fermier'] as $role)
                                                        <option value="{{ $role }}" {{ $user->getRoleNames()->first() == $role ? 'selected' : '' }}>
                                                            {{ ucfirst($role) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div> --}}
                                            <div class="mb-6">
                                                <label class="required fw-semibold mb-2">Rôle</label>

                                                <select 
                                                    name="role"
                                                    class="form-select"
                                                    data-control="select2"
                                                    data-placeholder="Choisir un rôle"
                                                    data-hide-search="true"
                                                    required
                                                >
                                                    @foreach(['admin', 'technicien', 'chercheur', 'fermier'] as $role)
                                                        <option value="{{ $role }}" {{ $user->getRoleNames()->first() == $role ? 'selected' : '' }}>
                                                            {{ ucfirst($role) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" name="email" class="form-control" value="{{ $user->email }}"
                                                    required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Téléphone</label>
                                                <input type="text" name="telephone" class="form-control"
                                                    value="{{ $user->telephone }}" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-primary">Modifier</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endcan

                </td>

            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center text-muted">
                    Aucun utilisateur trouvé
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<script>
function confirmResetPassword(userId, userName, userEmail) {
    Swal.fire({
        title: 'Générer un nouveau mot de passe ?',
        html: `Un nouveau mot de passe sera généré et envoyé par mail à :<br><strong>${userName}</strong><br><span class="text-muted">${userEmail}</span>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f6c000',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-key me-1"></i> Oui, générer',
        cancelButtonText: 'Annuler',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('resetPasswordForm' + userId).submit();
        }
    });
}
</script>