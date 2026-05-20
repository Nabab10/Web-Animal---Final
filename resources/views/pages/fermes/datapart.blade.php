<div class="table-responsive">
    <table class="table align-middle table-row-dashed fs-6 gy-5">
        <thead>
            <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                <th>Image</th>
                <th>Nom</th>
                <th>Nom du parent</th>
                <th>Sexe</th>
                <th>Race</th>
                <th>Provenance</th>
                <th>Age (en jours)</th>
                <th>Numéro d'identification</th>
                <th class="text-end">Enregistré le</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 fw-semibold">
            @forelse ($bovins as $bovin)
                <tr>
                    <td>
    <div class="symbol symbol-45px">
        @php $thumb = $bovin->images->first(); @endphp
        @if($thumb)
            <img src="{{ asset('storage/' . $thumb->chemin) }}"
                 class="rounded-circle"
                 style="object-fit: cover;">
        @else
            <div class="rounded-circle d-flex align-items-center justify-content-center bg-secondary text-dark fw-bold"
                 style="width:45px; height:45px;">
                {{ strtoupper(substr($bovin->nom, 0, 1)) }}
            </div>
        @endif
    </div>
</td>

<td class="fw-bold text-gray-800">
    {{ $bovin->nom }}
</td>
                    <td class="fw-bold text-gray-800">{{ $bovin->parent?->nom ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $bovin->sexe === 'M' ? 'badge-light-primary' : 'badge-light-danger' }}">
                            {{ $bovin->sexe }}
                        </span>
                    </td>
                    <td class="fw-bold text-gray-800">{{ optional($bovin->race)->nom ?? '-' }}</td>
                    <td class="fw-bold text-gray-800">{{ optional($bovin->provenance)->nom ?? '-' }}</td>
                    <td class="fw-bold text-gray-800">{{ $bovin->age_formated }}</td>
                    <td class="align-middle">
                        @if($bovin->numero_identification)
                            <span class="badge badge-light-info fw-bold">{{ $bovin->numero_identification }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-end align-middle">{{ optional($bovin->created_at)->format('d/m/Y H:i') }}</td>

                    <td class="text-end">

                        <a href="#"
                            class="btn btn-light btn-active-light-primary btn-flex btn-center btn-sm"
                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            Actions
                            <i class="ki-outline ki-down fs-5 ms-1"></i>
                        </a>

                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                            data-kt-menu="true">

                            <div class="menu-item px-3">
                                <a href="{{ route('bovins.show', $bovin->numero_identification) }}" class="menu-link px-3">
                                    <i class="fas fa-eye me-2"></i>
                                    Fiche signalétique
                                </a>
                            </div>
                            @can('bovins.update')
                            <div class="menu-item px-3">
                                <a href="#"
                                class="menu-link px-3"
                                data-bs-toggle="modal"
                                data-bs-target="#editBovinModal"
                                data-id="{{ $bovin->id }}"
                                data-images="{{ $bovin->images->map(fn ($img) => ['id' => $img->id, 'url' => asset('storage/' . $img->chemin)])->values()->toJson() }}"
                                data-nom="{{ $bovin->nom }}"
                                data-parent_id="{{ $bovin->parent_id }}"
                                data-sexe="{{ $bovin->sexe }}"
                                data-race-id="{{ $bovin->race_id }}"
                                data-age="{{ $bovin->age }}"
                                data-numero="{{ $bovin->numero_identification }}"
                                data-date_naissance="{{ $bovin->date_naissance }}"
                                data-couleur-robe="{{ $bovin->morphologie?->couleur_robe }}"
                                data-motif-robe="{{ $bovin->morphologie?->motif_robe }}"
                                data-couleur-peau="{{ $bovin->morphologie?->couleur_peau }}"
                                data-taille-cm="{{ $bovin->morphologie?->taille_cm }}"
                                data-longueur-cm="{{ $bovin->morphologie?->longueur_cm }}"
                                data-presence-cornes="{{ $bovin->morphologie?->presence_cornes }}"
                                data-taille-cornes-cm="{{ $bovin->morphologie?->taille_cornes_cm }}"
                                data-forme-cornes="{{ $bovin->morphologie?->forme_cornes }}"
                                data-presence-bosse="{{ $bovin->morphologie?->presence_bosse }}"
                                data-taille-bosse="{{ $bovin->morphologie?->taille_bosse }}"
                                data-forme-oreilles="{{ $bovin->morphologie?->forme_oreilles }}"
                                data-etat-general="{{ $bovin->morphologie?->etat_general }}"
                                data-score-corporel="{{ $bovin->morphologie?->score_corporel }}"
                                data-particularites="{{ $bovin->morphologie?->particularites }}"
                                >
                                    <i class="fas fa-edit me-2"></i>
                                    Modifier
                                </a>
                            </div>
                             @endcan

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">Aucun bovin trouvé pour cette ferme.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="d-flex justify-content-end">
    {{ $bovins->links('pagination.custom') }}
</div>

@include('pages.bovins.edit_bovin')
