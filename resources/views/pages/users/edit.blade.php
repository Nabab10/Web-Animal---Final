   @can('users.update')
                        @if(!$isSelf)
                            <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1"
                                aria-labelledby="editUserModalLabel{{ $user->id }}" aria-hidden="true"
                                data-bs-backdrop="static">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form id="editUserForm{{ $user->id }}" class="js-edit-user-form"
                                            method="POST" action="{{ route('users.update', $user->id) }}"
                                            data-modal-id="editUserModal{{ $user->id }}"
                                            data-user-id="{{ $user->id }}" novalidate>
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editUserModalLabel{{ $user->id }}">
                                                    Modifier l'utilisateur
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Fermer"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Nom</label>
                                                    <input type="text" name="nom" class="form-control"
                                                        value="{{ $user->nom }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label required">Prénom</label>
                                                    <input type="text" name="prenom" class="form-control"
                                                        value="{{ $user->prenom }}" required>
                                                </div>
                                                <div class="mb-6">
                                                    <label class="required fw-semibold mb-2 required">Rôle</label>
                                                    <select
                                                        name="role"
                                                        class="form-select js-user-role-select"
                                                        data-control="select2"
                                                        data-placeholder="Choisir un role"
                                                        data-hide-search="true"
                                                        onchange="window.syncTechnicienFermesVisibility && window.syncTechnicienFermesVisibility(this)"
                                                        required>
                                                        @foreach(['admin', 'technicien', 'chercheur', 'fermier'] as $role)
                                                            <option value="{{ $role }}"
                                                                {{ $user->getRoleNames()->first() == $role ? 'selected' : '' }}>
                                                                {{ ucfirst($role) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-6 {{ $user->hasRole('technicien') ? '' : 'd-none' }} js-technicien-fermes-wrapper">
                                                    <label class="required fw-semibold mb-2">Fermes attribuees</label>
                                                    <select
                                                        name="ferme_ids[]"
                                                        class="form-select js-technicien-fermes-select"
                                                        data-control="select2"
                                                        data-placeholder="Choisir une ou plusieurs fermes"
                                                        data-hide-search="false"
                                                        multiple>
                                                        @foreach ($fermes as $ferme)
                                                            <option value="{{ $ferme->id }}"
                                                                {{ $user->assignedTechnicianFermes->contains('id', $ferme->id) ? 'selected' : '' }}>
                                                                {{ $ferme->nom }}
                                                                @if ($ferme->commune)
                                                                    - {{ $ferme->commune }}
                                                                @elseif ($ferme->ville)
                                                                    - {{ $ferme->ville }}
                                                                @endif
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="form-text">
                                                        Le technicien ne pourra voir et modifier que ces fermes.
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label required">Email</label>
                                                    <input type="email" name="email" class="form-control"
                                                        value="{{ $user->email }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label required">Télephone</label>
                                                    <input type="text" name="telephone" class="form-control"
                                                        value="{{ $user->telephone }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light"
                                                    data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-primary">Modifier</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endcan
