<div class="row g-5 mb-5 ">
    @forelse ($fermes as $ferme)

        @php
            $c = (int) ($ferme->bovins_count ?? 0);
            $color = $c < 25 ? 'primary' : ($c < 40 ? 'warning' : 'success');
            $proprio = $ferme->user;
            $gestionnaire = $ferme->gestionnaire ?? $proprio;
        @endphp
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div
                class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden card-hover-modern border-top border-4 border-{{ $color }}">

                <!-- Image + overlay -->
                <div class="position-relative">
                    <div class="overflow-hidden position-relative" style="height: 160px;">
                        <img src="{{ $ferme->image ? asset('storage/' . $ferme->image) : asset('assets/Ferme.png') }}"
                            class="w-100 h-100" style="object-fit: cover;">
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.3);"></div>
                    </div>
                    <!-- Overlay simple Bootstrap -->

                    <!-- Nom ferme -->
                    <div class="position-absolute bottom-0 start-0 p-3">
                        <span class="bg-{{ $color }} bg-opacity-75 text-white px-3 py-1 rounded-pill fw-bold border-2">
                            {{ $ferme->nom }}
                        </span>
                    </div>

                    <!-- Menu -->
                    <div class="position-absolute top-0 end-0 p-2">
                        <button class="btn btn-sm" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots text-white"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li>
                                <a href="{{ route('fermes.show', $ferme) }}" class="dropdown-item">
                                    <i class="bi bi-eye me-2"></i> Détails
                                </a>
                            </li>
                            <li>
                                <a href="#" class="dropdown-item text-danger" data-bs-toggle="modal"
                                    data-bs-target="#deleteFermeModal{{ $ferme->id }}">
                                    <i class="bi bi-trash me-2"></i> Supprimer
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Body -->
                <div class="card-body">

                    <!-- Propriétaire -->
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-{{ $color }} bg-opacity-10 text-{{ $color }} d-flex align-items-center justify-content-center me-3"
                            style="width: 36px; height: 36px;">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <small class="text-muted">Propriétaire</small>
                            <div class="fw-semibold">
                                {{ $proprio?->prenom }} {{ $proprio?->nom }}
                            </div>
                        </div>
                    </div>
                    <!-- Gestionnaire -->
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-{{ $color }} bg-opacity-10 text-{{ $color }} d-flex align-items-center justify-content-center me-3"
                            style="width: 36px; height: 36px;">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <small class="text-muted">Gestionnaire</small>
                            <div class="fw-semibold">
                                {{ $gestionnaire?->prenom }} {{ $gestionnaire?->nom }}
                            </div>
                        </div>
                    </div>

                    <!-- Localisation -->
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-{{ $color }} bg-opacity-10 text-{{ $color }} d-flex align-items-center justify-content-center me-3"
                            style="width: 36px; height: 36px;">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div>
                            <small class="text-muted">Commune</small>
                            <div class="fw-semibold">
                                {{ $ferme->commune ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-{{ $color }} bg-opacity-10 text-{{ $color }} d-flex align-items-center justify-content-center me-3"
                            style="width: 36px; height: 36px;">
                            <i class="bi bi-house"></i>
                        </div>
                        <div>
                            <small class="text-muted">Village/Quartier</small>
                            <div class="fw-semibold">
                                {{ $ferme->ville ?? '-' }}
                            </div>
                        </div>
                    </div>


                    <!-- Département -->
                    <div class="d-flex align-items-center mb-4">
                        <div class="rounded-circle bg-{{ $color }} bg-opacity-10 text-{{ $color }} d-flex align-items-center justify-content-center me-3"
                            style="width: 36px; height: 36px;">
                            <i class="bi bi-bank"></i>
                        </div>
                        <div>
                            <small class="text-muted">Département</small>
                            <div class="fw-semibold">
                                {{ $ferme->departement ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <!-- Bovins -->
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Bovins</span>
                        <span class="badge bg-{{ $color }} rounded-pill px-3 py-2">
                            {{ $c }}
                        </span>
                    </div>

                </div>
            </div>
        </div>
        @include('pages.fermes.delete_ferme', ['ferme' => $ferme])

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
@if(session('alert'))
    <script>
        $(function () {
            const alert = @json(session('alert'));
            Swal.fire({
                icon: alert.type,
                title: alert.type === 'success' ? 'Succès' : 'Erreur',
                text: alert.message,
                confirmButtonText: 'OK'
            });
        });
    </script>
@endif