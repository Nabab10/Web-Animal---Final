<table class="table align-middle table-row-dashed fs-6 gy-5">
    <thead>
        <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
            <th>Nom</th>
            <th>Sexe</th>
            <th>Numéro d’identification</th>
            <th class="text-end">Actions</th>
        </tr>
    </thead>
    <tbody class="fw-semibold text-gray-600">
        @forelse($boeufs as $boeuf)
            <tr>
                <td>{{ $boeuf->nom }}</td>
                <td>{{ $boeuf->sexe }}</td>
                <td>{{ $boeuf->numero_identification }}</td>
                <td class="text-end">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                            Actions
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('pages.sanitaires.vaccinations', $boeuf->id) }}">
                                    <i class="bi bi-shield-check me-2"></i> Vaccinations
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('pages.sanitaires.traitements', $boeuf->id) }}">
                                    <i class="bi bi-bandaid me-2"></i> Traitements
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('pages.sanitaires.maladies', $boeuf->id) }}">
                                    <i class="bi bi-heart-pulse me-2"></i> Maladies
                                </a>
                            </li>
                        </ul>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Aucun bovin trouvé
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
