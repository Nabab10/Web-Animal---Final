<table class="table align-middle table-row-dashed fs-6 gy-5">
    <thead>
        <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
            <th>Nom</th>
            <th>Prenoms</th>
            <th>Role</th>
            <th>Fermes attribuees</th>
            <th>Email</th>
            <th>Telephone</th>
            <th class="text-end">Actions</th>
        </tr>
    </thead>
    <tbody class="fw-semibold text-gray-600">
        @forelse($users as $user)
            <tr>
                <td>{{ $user->nom }}</td>
                <td>{{ $user->prenom }}</td>
                <td>{{ $user->getRoleNames()->first() ?? '-' }}</td>
                <td>
                    @if ($user->hasRole('technicien'))
                        @php($assignedFermes = $user->assignedTechnicianFermes)
                        @if ($assignedFermes->isNotEmpty())
                            <div class="d-flex flex-wrap gap-1">
                                @foreach ($assignedFermes->take(2) as $ferme)
                                    <span class="badge badge-light-info">{{ $ferme->nom }}</span>
                                @endforeach
                                @if ($assignedFermes->count() > 2)
                                    <span class="badge badge-light-warning">
                                        +{{ $assignedFermes->count() - 2 }} autres
                                    </span>
                                @endif
                            </div>
                        @else
                            <span class="badge badge-light-danger">Aucune ferme</span>
                        @endif
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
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
                                        <span class="dropdown-item text-muted"
                                            title="Vous ne pouvez pas modifier votre propre compte">
                                            <i class="bi bi-lock me-2"></i> Modifier (vous-meme)
                                        </span>
                                    </li>
                                @endif
                            @endcan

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
                                                <i class="bi bi-key me-2"></i> Generer un mot de passe
                                            </button>
                                        </form>
                                    </li>
                                @endif
                            @endcan

                            @can('users.delete')
                                @if(!$isSelf)
                                    <li>
                                        <form id="deleteUserForm{{ $user->id }}" method="POST"
                                            action="{{ route('users.destroy', $user->id) }}">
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
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center text-muted">
                    Aucun utilisateur trouve
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@foreach($users as $user)
    @php($isSelf = auth()->id() === $user->id)
    @can('users.update')
        @if(!$isSelf)
            @include('pages.users.edit')
        @endif
    @endcan
@endforeach

<div class="d-flex justify-content-between align-items-center mt-4 px-2">
    <div class="text-muted fs-7">
        @if ($users->total() > 0)
            Affichage de <strong>{{ $users->firstItem() }}</strong>
            a <strong>{{ $users->lastItem() }}</strong>
            sur <strong>{{ $users->total() }}</strong> utilisateurs
        @else
            Aucun utilisateur trouve
        @endif
    </div>
    <x-pagination :paginator="$users" />
</div>
