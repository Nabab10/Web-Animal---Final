<div class="row g-5 mb-5 ">
    @forelse ($fermes as $ferme)
        @php
            $c = (int) ($ferme->bovins_count ?? 0);
            // Remplace le rouge par du bleu pour les faibles volumes
            $color = $c < 25 ? 'primary' : ($c < 40 ? 'warning' : 'success');
        @endphp
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card card-flush h-100 border-start border-4 border-{{ $color }}  card-hover">
                <!-- Header -->
                <div class="card-header pt-4 pb-2 bg-light-{{ $color }}">
                    <div class="card-title d-flex align-items-center">

                        <div class="symbol symbol-40px me-3">
                            <span class="symbol-label bg-{{ $color }} text-white">
                                <i class="bi bi-house-door-fill fs-5"></i>
                            </span>
                        </div>
                        <span class="fs-5 fw-bold text-dark">
                            {{ $ferme->nom }}
                        </span>
                    </div>

                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-light" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots fs-4"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a href="{{ route('fermes.show', $ferme) }}" class="dropdown-item">
                                    <i class="bi bi-eye me-2"></i>
                                    Détails
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Body -->
                <div class="card-body pt-4">
                    <!-- Propriétaire -->
                    <div class="d-flex align-items-center mb-4">
                        <i class="bi bi-person-circle text-primary me-2 fs-5"></i>
                        <div class="flex-grow-1">
                            <div class="text-muted fs-8">Propriétaire</div>
                            <div class="fw-bold text-dark">
                                {{ $ferme->user?->prenom }} {{ $ferme->user?->nom }}
                                </div> </div>
                            </div>

                            <!-- Ville -->
                            <div class="d-flex align-items-center mb-4">
                                <i class="bi bi-geo-alt text-info me-2 fs-5"></i>
                                <div class="flex-grow-1">
                                    <div class="text-muted fs-8">Ville</div>
                                    <div class="fw-bold text-dark">
                                        {{ $ferme->ville ?? '-' }}
                                        </div> </div>
                                    </div>

                                    <!-- Commune -->
                                    <div class="d-flex align-items-center mb-4">
                                        <i class="bi bi-building text-warning me-2 fs-5"></i>
                                        <div class="flex-grow-1">
                                            <div class="text-muted fs-8">Commune</div>
                                            <div class="fw-bold text-dark">
                                                {{ $ferme->commune ?? '-' }}
                                                </div> </div>
                                            </div>

                                            <!-- Département -->
                                            <div class="d-flex align-items-center mb-4">
                                                <i class="bi bi-bank text-dark me-2 fs-5"></i>
                                                <div class="flex-grow-1">
                                                    <div class="text-muted fs-8">Département</div>
                                                    <div class="fw-bold text-dark">
                                                        {{ $ferme->departement ?? '-' }}
                                                        </div> </div>
                                                    </div>

                                                    <!-- Bovins -->
                                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                                        <span class="text-muted fs-7">
                                                            Nombre de bovins
                                                        </span>

                                                        <span class="badge badge-light-{{ $color }} fw-bold fs-7 px-4 py-2">
                                                            {{ $c }}
                                                            </span> </div>

                                                    </div>
                                                </div>
                                            </div>

    @empty
                                            <div class="col-12">
                                                <div class="card shadow-sm">
                                                    <div class="card-body d-flex flex-center flex-column py-15">
                                                        <i class="bi bi-inbox fs-2x text-muted mb-3"></i>
                                                        <h3 class="text-gray-800 fw-bold mb-2">
                                                            Aucune ferme disponible
                                                        </h3>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforelse
                                        </div>