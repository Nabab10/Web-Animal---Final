<div class="table-responsive">
    <table class="table align-middle table-row-dashed gy-5">
        <thead>
            <tr class="text-gray-400 fw-bold text-uppercase">
                <th>Utilisateur</th>
                <th>Action</th>
                <th>Date & Heure</th>
            </tr>
        </thead>
        <tbody class="fw-semibold text-gray-700">
            @forelse($logs as $log)
            <tr>
                <td>{{ $log->user?->nom }} {{ $log->user?->prenom }}</td>
                <td>
                    @switch($log->action)
                        @case('Connecté')
                            <span class="badge badge-light-success">
                                <i class="bi bi-check-circle me-1"></i> S'est connecté
                            </span>
                            @break
                        @case('Déconnecté')
                            <span class="badge badge-light-danger">
                                <i class="bi bi-x-circle me-1"></i> S'est déconnecté
                            </span>
                            @break
                        @case('Ajouter une ferme')
                            <span class="badge badge-light-primary">
                                <i class="bi bi-plus-circle me-1"></i> A ajouté une ferme
                            </span>
                            @break
                        @case('Ajouter un bovin')
                            <span class="badge badge-light-warning">
                                <i class="bi bi-plus-square me-1"></i> A ajouté un bovin
                            </span>
                            @break
                            @case('Modifier une ferme')
                            <span class="badge badge-light-primary">
                                <i class="bi bi-pencil-square me-1"></i> A modifié une ferme
                            </span>
                            @break
                        @case('Modifier un bovin')
                            <span class="badge badge-light-warning">
                                <i class="bi bi-pencil-square me-1"></i> A modifié un bovin
                            </span>
                            @break

                    @endswitch
                </td>
                <td>
                    <span class="badge badge-light-info">
                        <i class="bi bi-clock me-1"></i> {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y à H:i:s') }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center text-muted">Aucun log trouvé</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
