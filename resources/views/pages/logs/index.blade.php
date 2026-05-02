@extends('layouts.index')

@section('title', 'Logs')

@section('toolbar')
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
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
                        <input type="text" name="search" id="logSearchInput"
                            class="form-control form-control-solid w-250px ps-14" placeholder="Rechercher un log">
                    </form>

                    <button type="button" class="btn btn-primary" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="bi bi-funnel me-1"></i> Filtrer
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px"
                    data-kt-menu="true"
                    data-kt-menu-placement="bottom-end">
               
                   <div class="px-7 py-5">
                       <div class="fs-5 text-dark fw-bold">Filtrer les logs</div>
                   </div>
               
                   <div class="separator border-gray-200"></div>
               
                   <form id="logFilterForm" class="px-7 py-5">
                       <div class="mb-10">
                           <label class="form-label fw-semibold fs-6 mb-3">
                               Statut
                           </label>
               
                           <select name="filter" id="logFilter"
                               class="form-select form-select-solid"
                               data-control="select2"
                               data-hide-search="true">
                               <option value="">Tous</option>
                               <option value="connexion">Connecté</option>
                               <option value="deconnexion">Déconnecté</option>
                               <option value="connexion_mobile">Connecté mobile</option>
                               <option value="deconnexion_mobile">Déconnecté mobile</option>
                               <option value="ajout_ferme">Ajouté une ferme</option>
                               <option value="modification_ferme">Modifié une ferme</option>
                               <option value="suppression_ferme">Supprimé une ferme</option>
                               <option value="ajout_bovin">Ajouté un bovin</option>
                               <option value="modification_bovin">Modifié un bovin</option>
               
                           </select>
                       </div>
                       <!-- Actions -->
                       <div class="d-flex justify-content-end">
                           <button type="button"
                               class="btn btn-light btn-active-light-primary me-2"
                               data-kt-menu-dismiss="true">
                               Annuler
                           </button>
               
                           <button type="submit"
                               class="btn btn-primary"
                               data-kt-menu-dismiss="true">
                               Appliquer
                           </button>
                       </div>
               
                   </form>
               </div>
                </div>
                <div class="card-body">

                    <div id="datapart-container">
                        @include('pages.logs.datapart')
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @include('pages.logs.script')
@endsection