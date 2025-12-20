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
    <div id="kt_content_container" class="container-xxl">
        <div class="card">

            <!-- Card header -->
            <div class="card-header border-0 pt-6 d-flex justify-content-between align-items-center">

                <!-- Search -->
                <form method="GET" id="logSearchForm" class="d-flex align-items-center position-relative">
                    <span class="position-absolute ms-4">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text"
                           name="search"
                           id="logSearchInput"
                           class="form-control form-control-solid w-250px ps-14"
                           placeholder="Rechercher un log">
                </form>

                <!-- Filter -->
                <button type="button"
                        class="btn btn-primary"
                        data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                    <i class="bi bi-funnel me-1"></i> Filtrer
                </button>

                <div class="menu menu-sub menu-sub-dropdown w-300px"
                     data-kt-menu="true">
                    <form id="logFilterForm" class="px-7 py-5">
                        <div class="mb-5">
                            <label class="form-label fw-semibold">Statut :</label>
                            <select name="filter" id="logFilter" class="form-select form-select-solid">
                                <option value="">Tous</option>
                                <option value="Connecté">Connecté</option>
                                <option value="Déconnecté">Déconnecté</option>
                                <option value="Ajouter une ferme">Ajouter une ferme</option>
                                <option value="Ajouter un boeuf">Ajouter un bœuf</option>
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

            <!-- Card body -->
            <div class="card-body">
                <div id="datapart-container">
                    @include('pages.logs.datapart')
                </div>

                <div id="pagination-container" class="d-flex justify-content-end mt-4">
                    {{ $logs->links('pagination.custom') }}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
    @include('pages.logs.script')
@endsection
