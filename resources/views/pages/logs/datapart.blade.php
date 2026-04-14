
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
            {{-- @dump($log) --}}
            @php $action = $log->getActionData(); @endphp
            <tr>
                <td>{{ $log->user?->nom }} {{ $log->user?->prenom }}</td>
                <td>
                    <span class="badge {{ $action['class'] }}">
                        <i class="bi {{ $action['icon'] }} me-1"></i>
                        {{ $action['label'] }}
                    </span>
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
    <div id="pagination-container" class="d-flex justify-content-end mt-4">
        {{ $logs->links('pagination.custom')}}
    </div>
</div>
