@extends('layouts.index')
@section('title', 'Gestion des utilisateurs')

@section('toolbar')
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
        <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Gestion des utilisateurs</h1>
    </div>
@endsection

@section('content')
    <div class="card">
        <!-- Card Header: Search + Buttons -->
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <form id="userSearchForm" class="d-flex align-items-center position-relative my-1">
                    <input type="text" id="userSearchInput" class="form-control form-control-solid w-250px"
                        placeholder="Rechercher un utilisateur">
                </form>
            </div>
            <div class="card-toolbar">
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!-- Filter -->
                    <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="bi bi-funnel me-1"></i> Filtrer
                    </button>

                    <div class="menu menu-sub menu-sub-dropdown w-300px" data-kt-menu="true">
                        <form method="GET" action="{{ route('users.index') }}" class="px-7 py-5">
                            <input type="hidden" name="search" value="{{ request('search') }}">

                                                            <div class="mb-6">
                                    <label class="required fw-semibold mb-2">Rôle</label>
                                    <select 
                                        name="role" 
                                        class="form-select form-select-solid"
                                        data-control="select2"
                                       
                                        data-hide-search="false"
                                    >
                                        <option value="">Tous</option>

                                        <option value="technicien" {{ request('role') == 'technicien' ? 'selected' : '' }}>
                                            Technicien
                                        </option>

                                        <option value="chercheur" {{ request('role') == 'chercheur' ? 'selected' : '' }}>
                                            Chercheur
                                        </option>

                                        <option value="fermier" {{ request('role') == 'fermier' ? 'selected' : '' }}>
                                            Fermier
                                        </option>

                                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>
                                            Administrateur
                                        </option>
                                    </select>
                                </div>

                            <div class="d-flex justify-content-end">
                                <a href="{{ route('users.index') }}" class="btn btn-light me-3" data-kt-menu-dismiss="true">
                                    Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    Appliquer
                                </button>
                            </div>
                        </form>

                    </div>
                  
                    @can('users.export')
                        <button type="button" class="btn btn-light-primary me-3" data-bs-toggle="modal"
                            data-bs-target="#export_fermes">
                            <i class="bi bi-upload"></i> Exporter
                        </button>
                    @endcan
                
                    @can('users.create')
                        <button type="button" class="btn btn-primary ms-3" data-bs-toggle="modal"
                            data-bs-target="#addUserModal">
                            <i class="bi bi-plus"></i> Ajouter un utilisateur
                        </button>
                    @endcan
                    @include('pages.users.add')
                    @can('users.export')
                        <div class="modal fade" id="export_fermes" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
                            data-bs-keyboard="false">
                            <div class="modal-dialog modal-dialog-centered mw-500px">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h2 class="fw-bold">Exporter les utilisateurs</h2>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Fermer"></button>
                                    </div>
                                    <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                                        <form id="kt_modal_export_users_form" action="{{ route('users.export') }}"
                                            method="POST">
                                            @csrf
                                            <div class="mb-6">
                                                <label class="required fw-semibold mb-2">Format d’export</label>
                                                
                                                <select 
                                                    name="format" 
                                                    class="form-select form-select-solid"
                                                    data-control="select2"
                                                    data-placeholder="Choisir"
                                                    data-hide-search="true"
                                                    required
                                                >
                                                    <option></option>
                                                    <option value="excel">Excel</option>
                                                    <option value="pdf">PDF</option>
                                                </select>
                                            </div>
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary">
                                                    Exporter
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endcan

                </div>
            </div>
        </div>

        <!-- Card Body: Table -->
        <div class="card-body py-4">
            <div id="users-datapart">
                @include('pages.users.datapart', ['users' => $users, 'fermes' => $fermes])
            </div>

        </div>
    </div>
@endsection


@section('scripts')
    @include('pages.users.script')
@endsection
