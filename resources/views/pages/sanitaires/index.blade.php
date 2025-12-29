@extends('layouts.index')

@section('title', 'Suivi Sanitaire')

@section('toolbar')
<div data-kt-swapper="true"
     data-kt-swapper-mode="prepend"
     data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
     class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Espace - Suivi Sanitaire
    </h1>
</div>
@endsection

@section('content')
<div class="card">

    <!-- 🔍 HEADER -->
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            <form id="searchForm">
                <input type="text"
                       name="search"
                       id="searchInput"
                       class="form-control form-control-solid w-250px"
                       placeholder="Rechercher un bovin">
            </form>
        </div>
    </div>

    <!-- 📋 TABLE -->
    <div class="card-body pt-0">
        <div id="datapart-container">
    @include('pages.sanitaires.datapart', ['bovins' => $bovins])
</div>
<div id="pagination-container" class="row mt-3">
    <div class="col-sm-12 col-md-7 d-flex justify-content-end">
        {{ $bovins->links('pagination.custom') }}
    </div>
</div>

    </div>
</div>
@endsection

@section('scripts')
    @include('pages.sanitaires.script')
@endsection
