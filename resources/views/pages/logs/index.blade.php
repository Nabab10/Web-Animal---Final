@extends('layouts.index')

@section('title', 'Logs')

@section('toolbar')
<div data-kt-swapper="true"
     data-kt-swapper-mode="prepend"
     data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
     class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Espace - Gestion des Logs
    </h1>
</div>
@endsection

@section('content')
<div class="post d-flex flex-column-fluid">
    <div class="container-xxl">
        <div class="card">

            <!--begin::Card header-->
            <div class="card-header border-0 pt-6 d-flex justify-content-between align-items-center">

                <!-- Search -->
                <form action="{{ route('pages.logs.index') }}" method="GET"
                      class="d-flex align-items-center position-relative">
                    <span class="svg-icon svg-icon-1 position-absolute ms-4">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text"
                           name="search"
                           class="form-control form-control-solid w-250px ps-14"
                           placeholder="Search user"
                           value="{{ request('search') }}" />
                    <button type="submit" class="btn btn-danger ms-2">
                        <i class="bi bi-search me-1"></i> Rechercher
                    </button>
                </form>

                <!-- Filter -->
                <div>
                    <button type="button"
                            class="btn btn-primary"
                            data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>

                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                         data-kt-menu="true">

                        <div class="px-7 py-5">
                            <div class="fs-5 fw-bold text-dark">Filter Options</div>
                        </div>

                        <div class="separator border-gray-200"></div>

                        <form action="{{ route('pages.logs.index') }}" method="GET" class="px-7 py-5">
                            <input type="hidden" name="search" value="{{ request('search') }}">

                            <div class="mb-5">
                                <label class="form-label fw-semibold">Statut :</label>
                                <select name="filter" class="form-select form-select-solid">
                                    <option value="">Tous</option>
                                    <option value="Connecté" {{ request('filter') == 'Connecté' ? 'selected' : '' }}>
                                        Connecté
                                    </option>
                                    <option value="Déconnecté" {{ request('filter') == 'Déconnecté' ? 'selected' : '' }}>
                                        Déconnecté
                                    </option>
                                    <option value="Ajouter une ferme" {{ request('filter') == 'Ajouter une ferme' ? 'selected' : '' }}>
                                        Ajouter une ferme
                                    </option>
                                    <option value="Ajouter un boeuf" {{ request('filter') == 'Ajouter un boeuf' ? 'selected' : '' }}>
                                        Ajouter un bœuf
                                    </option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="button"
                                        class="btn btn-light me-3"
                                        data-kt-menu-dismiss="true">
                                    Annuler
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    Appliquer
                                </button>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
            <!--end::Card header-->

            <!--begin::Card body-->
            <div class="card-body">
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

                        {{-- Connexion / Déconnexion --}}
                        @foreach($userLogs as $log)
                            <tr>
                                <td>{{ $log->user->nom }} {{ $log->user->prenom }}</td>
                                <td>
                                    @if($log->action === 'Connecté')
                                        <span class="badge badge-light-success">
                                            <i class="bi bi-check-circle me-1"></i> S'est connecté
                                        </span>
                                    @elseif($log->action === 'Déconnecté')
                                        <span class="badge badge-light-danger">
                                            <i class="bi bi-x-circle me-1"></i> S'est déconnecté
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-light-info">
                                        <i class="bi bi-clock me-1"></i>
                                        le {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y \à H:i:s') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach

                        {{-- Ajout ferme --}}
                        @foreach($fermeLogs as $log)
                            <tr>
                                <td>{{ $log->nom }} {{ $log->prenom }}</td>
                                <td>
                                    <span class="badge badge-light-primary">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        A ajouté une ferme
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-light-info">
                                        <i class="bi bi-clock me-1"></i>
                                        le {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y \à H:i:s') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach

                        {{-- Ajout boeuf --}}
                        @foreach($boeufLogs as $log)
                            <tr>
                                <td>{{ $log->nom }} {{ $log->prenom }}</td>
                                <td>
                                    <span class="badge badge-light-warning">
                                        <i class="bi bi-plus-square me-1"></i>
                                        A ajouté un bœuf
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-light-info">
                                        <i class="bi bi-clock me-1"></i>
                                        le {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y \à H:i:s') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
            <!--end::Card body-->

        </div>
    </div>
</div>
@endsection
