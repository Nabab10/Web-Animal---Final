@extends('layouts.index')
@section('title', 'Accueil -  Gestion des bovins')

@section('toolbar')
    <!--begin::Page title-->
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
        <!--begin::Title-->
        <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1"> Accueil - Gestion des fermes
        </h1>
        <!--end::Title-->
    </div>
    <!--end::Page title-->
@endsection
@section('content')
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <div class="card">
                <!--begin::Card header-->
                <div class="card-header border-0 pt-6">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <!--begin::Search-->
                        <form method="GET" action="{{ route('home') }}" id="searchForm">
                            <div class="d-flex align-items-center position-relative my-1">
                                <span class="position-absolute ms-3">
                                    <i class="ki-outline ki-magnifier fs-3"></i>
                                </span>
                                <input type="text" name="search" id="searchInput" 
                                    class="form-control form-control-solid ps-5 w-250px"
                                    placeholder="Rechercher une ferme">
                            </div>
                        </form>
                        <!--end::Search-->
                    </div>
                    <div class="card-toolbar">
                        <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                            <button type="button" class="btn btn-light-primary me-3" data-bs-toggle="modal"
                                data-bs-target="#export_fermes">
                                <i class="bi bi-download fs-2 me-2"></i> Exporter
                            </button>
                        
                        </div>
                        <div class="d-flex justify-content-end align-items-center d-none"
                            data-kt-user-table-toolbar="selected">
                            <div class="fw-bold me-5">
                                <span class="me-2" data-kt-user-table-select="selected_count"></span> Selected
                            </div>

                            <button type="button" class="btn btn-danger" data-kt-user-table-select="delete_selected">
                                Delete Selected
                            </button>
                        </div>
                        <!--end::Group actions-->
                        @include('pages.fermes.export')

                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body py-4">

                    <!--begin::Table-->
                    <div id="kt_table_users_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">
                        <div id="datapart-container" class="table-responsive">
                            @include('pages.home.datapart')
                        </div>
                        <div id="pagination-container" class="row">
                            <div id=""
                                class="col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start dt-toolbar">
                            </div>
                            <div id=""
                                class="col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end">
                                {{ $fermes->links('pagination.custom') }}
                            </div>
                        </div>
                        <div class="dt-autosize" style="width: 100%; height: 0px;"></div>
                    </div>
                    <!--end::Table-->
                </div>
                <!--end::Card body-->
            </div>
        </div>
    </div>
@endsection

@section('scripts')
 @include('pages.home.script')
@endsection