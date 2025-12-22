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
    <div class="dropdown">
        <button class="btn btn-sm btn-light " type="button" id="actionMenu{{ $user->id }}" data-bs-toggle="dropdown" aria-expanded="false">
            Action
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionMenu{{ $user->id }}">
            <!-- Modifier -->
            @can('users.update')
            <li>
                <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                    Modifier
                </button>
            </li>
            @endcan
            <!-- Supprimer -->
            @can('users.delete')
            <li>
                <form method="POST" action="{{ route('users.destroy', $user->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item text-danger">Supprimer</button>
                </form>
            </li>
            @endcan
        </ul>
    </div>

    <!-- Modal Modifier -->
    @can('users.update')
    <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="editUserModalLabel{{ $user->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('users.update', $user->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editUserModalLabel{{ $user->id }}">Modifier l'utilisateur</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" name="nom" class="form-control" value="{{ $user->nom }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="prenom" class="form-control" value="{{ $user->prenom }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rôle</label>
                            <select name="role" class="form-select" required>
                                @foreach(['admin', 'technicien', 'chercheur', 'fermier'] as $role)
                                    <option value="{{ $role }}" {{ $user->getRoleNames()->first() == $role ? 'selected' : '' }}>
                                        {{ ucfirst($role) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control" value="{{ $user->telephone }}" required>
                        </div>
                        <div class="mb-3 position-relative">
                            <label class="form-label">Mot de passe (laisser vide pour ne pas changer)</label>
                            <input type="password" class="form-control pe-5" name="password" id="editPassword{{ $user->id }}">
                            <span
                                class="position-absolute top-50 end-0 translate-middle-y pe-3"
                                style="cursor: pointer; font-size: 1.2rem;"
                                onclick="toggleEditPassword({{ $user->id }})"
                                title="Afficher / masquer le mot de passe"
                            >
                                <i class="bi bi-eye" id="toggleEditPasswordIcon{{ $user->id }}"></i>
                            </span>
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








