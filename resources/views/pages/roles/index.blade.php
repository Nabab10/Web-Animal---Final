@extends('layouts.index')
@section('title', 'Gestion des rôles et permissions')

@section('toolbar')
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
        <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">Gestion des rôles et permissions</h1>
    </div>
@endsection

@section('content')
    <div class="card">
        <!-- Card Header: Search + Buttons -->
        <div class="card-header border-0 pt-6">
            {{-- <div class="card-title">
                <form method="GET" action="{{ route('roles.index') }}"
                    class="d-flex align-items-center position-relative my-1">
                    <span class="position-absolute ms-3">
                        <i class="ki-outline ki-magnifier fs-3"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-control form-control-solid ps-5 w-250px" placeholder="Rechercher un rôle">
                </form>
            </div> --}}
            <div class="card-toolbar">
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!-- Bouton Export -->
                    <button type="button" class="btn btn-light-primary me-3" data-bs-toggle="modal"
                        data-bs-target="#export_roles">
                        <i class="bi bi-download fs-2 me-2"></i>Exporter
                    </button>
                </div>
            </div>
        </div>

        <!-- Card Body: Table -->
        <div class="card-body py-4">
            <div id="roles-datapart">
                @include('pages.roles.datapart', ['roles' => $roles, 'allPermissions' => $allPermissions])
            </div>
        </div>
    </div>

  @include('pages.roles.export')
@endsection

@if(session('alert'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: "{{ session('alert.type') }}",
                title: "{{ session('alert.type') === 'success' ? 'Succès' : 'Erreur' }}",
                text: "{{ session('alert.message') }}",
                confirmButtonText: 'OK'
            });
        });
    </script>
@endif