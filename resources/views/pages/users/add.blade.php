<!-- Modal Add User -->
@can('users.create')
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel"
        aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="addUserForm" class="js-add-user-form" method="POST" action="{{ route('users.store') }}"
                    novalidate>
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addUserModalLabel">Ajouter un utilisateur</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nom" class="form-label required">Nom</label>
                            <input type="text" class="form-control" name="nom">
                        </div>
                        <div class="mb-3">
                            <label for="prenom" class="form-label required">Prenom</label>
                            <input type="text" class="form-control" name="prenom">
                        </div>

                        <div class="mb-6">
                            <label class="required fw-semibold mb-2">Role</label>
                            <select
                                name="role"
                                class="form-select js-user-role-select"
                                data-control="select2"
                                data-placeholder="Choisir un role"
                                data-hide-search="false"
                                onchange="window.syncTechnicienFermesVisibility && window.syncTechnicienFermesVisibility(this)"
                                required>
                                <option></option>
                                <option value="admin">Administrateur</option>
                                <option value="technicien">Technicien</option>
                                <option value="chercheur">Chercheur</option>
                                <option value="fermier">Fermier</option>
                            </select>
                        </div>

                        <div class="mb-6 d-none js-technicien-fermes-wrapper">
                            <label class="required fw-semibold mb-2">Fermes attribuées</label>
                            <select
                                name="ferme_ids[]"
                                class="form-select js-technicien-fermes-select"
                                data-control="select2"
                                data-placeholder="Choisir une ou plusieurs fermes"
                                data-hide-search="false"
                                multiple>
                                @foreach ($fermes as $ferme)
                                    <option value="{{ $ferme->id }}">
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
                                Un technicien ne verra que les fermes qui lui sont attribuees.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label required">E-mail</label>
                            <input type="email" class="form-control" name="email">
                        </div>
                        <div class="mb-3">
                            <label for="telephone" class="form-label required">Telephone</label>
                            <input type="text" class="form-control" name="telephone">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan
