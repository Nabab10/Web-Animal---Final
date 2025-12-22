@extends('layouts.index')

@section('title', 'Accueil - Gestion des bovins')

@section('toolbar')
<div data-kt-swapper="true" data-kt-swapper-mode="prepend"
    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Accueil - Gestion des fermes
    </h1>
</div>
@endsection

@section('content')
<div class="post d-flex flex-column-fluid" id="kt_post">
    <div id="kt_content_container" class="container-xxl">
        <div class="card">
            <div class="card-header border-0 pt-6">
                <div class="card-title">
                    <form method="GET" id="searchForm">
                        <div class="d-flex align-items-center position-relative my-1">
                            <span class="position-absolute ms-3">
                                <i class="ki-outline ki-magnifier fs-3"></i>
                            </span>
                            <input type="text" name="search" id="searchInput" 
                                class="form-control form-control-solid ps-5 w-250px"
                                placeholder="Rechercher une ferme">
                        </div>
                    </form>
                </div>
                <div class="card-toolbar">
                    <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                        @can('fermes.export')
                        <button type="button" class="btn btn-light-primary me-3" data-bs-toggle="modal"
                            data-bs-target="#export_fermes">
                            <i class="bi bi-download fs-2 me-2"></i> Exporter
                        </button>
                        @endcan
                    </div>
                    @can('fermes.export')
                    @include('pages.fermes.export')
                    @endcan
                </div>
            </div>

            <div class="card-body py-4">
                <div id="kt_table_users_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">
                    <div id="datapart-container" class="table-responsive">
                        @include('pages.home.datapart')
                    </div>
                    <div id="pagination-container" class="row">
                        <div class="col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start dt-toolbar"></div>
                        <div class="col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end">
                            {{ $fermes->links('pagination.custom') }}
                        </div>
                    </div>
                    <div class="dt-autosize" style="width: 100%; height: 0px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    @include('pages.home.script')
@endsection
