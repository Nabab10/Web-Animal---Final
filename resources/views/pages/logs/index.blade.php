@extends('layouts.index')

@section('title', 'Logs de connexion')

@section('toolbar')
    <!--begin::Page title-->
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
        <!--begin::Title-->
        <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1"> Espace - Gestion des Logs
        </h1>
        <!--end::Title-->
    </div>
    <!--end::Page title-->
@endsection

@section('content')
<div class="post d-flex flex-column-fluid">
    <div class="container-xxl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Historique des logs</h3>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed gy-5">
                        <thead>
                            <tr class="text-gray-400 fw-bold text-uppercase">
                                <th>Utilisateur</th>
                                <th>Statut</th>
                                <th>Date & Heure</th>
                            </tr>
                        </thead>

                        <tbody class="fw-semibold text-gray-700">
                            @forelse($logs as $log)
                            <tr>
                                <td>
                                    {{ $log->user->nom }} {{ $log->user->prenom }}
                                </td>

                                <td>
                                    @if($log->action === 'Connecté')
                                        <span class="badge badge-light-success">
                                            <i class="bi bi-check-circle me-1"></i> S'est Connecté
                                        </span>
                                    @else
                                        <span class="badge badge-light-danger">
                                            <i class="bi bi-x-circle me-1"></i> S'est Déconnecté
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge badge-light-info">
                                        <i class="bi bi-clock me-1"></i>
                                        le&nbsp;{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y') }} à&nbsp;{{ \Carbon\Carbon::parse($log->created_at)->format('H:i:s') }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    Aucun log trouvé
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
