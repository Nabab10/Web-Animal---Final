@extends('layouts.index')

@section('title', 'Performances zootechniques')

@section('toolbar')
<div data-kt-swapper="true"
     data-kt-swapper-mode="prepend"
     data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
     class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Espace - Performances Zootechniques
    </h1>
</div>
@endsection

@section('content')

<div class="card card-flush">
    <!-- Header -->
    <div class="card-header align-items-center py-5 gap-2 gap-md-5">
        <div class="card-title">
            <div class="d-flex align-items-center position-relative my-1">
                <span class="svg-icon svg-icon-1 position-absolute ms-4">
                    <i class="bi bi-search fs-3"></i>
                </span>
               <input type="text"
       name="search"
       value="{{ request('search') }}"
       class="form-control form-control-solid w-250px ps-14"
       placeholder="Rechercher une ferme" />

            </div>
        </div>

        <div class="card-toolbar">
            <a href="#" class="btn btn-light-primary">
                <i class="bi bi-download"></i> Exporter
            </a>
        </div>
    </div>

    <!-- Body -->
    <div class="card-body pt-0">
        <div id="performances_datapart">
    @include('pages.performances.datapart', ['fermes' => $fermes])
</div>

<div id="pagination-container" class="mt-5">
    {{ $fermes->links('pagination.custom') }}
</div>

@push('scripts')
<script>
(function($){
    $(document).ready(function(){
        let xhr = null;
        let searchTimeout = null;
        const $input = $('input[name="search"]');
        const $dataContainer = $('#performances_datapart');
        const $paginationContainer = $('#pagination-container');

        function fetchData(search = '', url = '{{ route("pages.performances.index") }}') {
            if(xhr) xhr.abort();
            xhr = $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                data: { search: search },
                beforeSend: function(){
                    $dataContainer.html('<div class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Chargement...</div>');
                },
                success: function(res){
                    $dataContainer.html(res.datapart);
                    $paginationContainer.html(res.pagination);
                },
                error: function(){
                    $dataContainer.html('<div class="text-center p-5 text-danger">Erreur lors de la recherche.</div>');
                }
            });
        }

        $input.on('input', function(){
            const val = $(this).val().trim();
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => fetchData(val.length < 2 ? '' : val), 300);
        });

        $(document).on('click', '#pagination-container .pagination a', function(e){
            e.preventDefault();
            const url = $(this).attr('href');
            if(!url) return;
            const searchVal = $input.val().trim();
            fetchData(searchVal.length < 2 ? '' : searchVal, url);
        });

    });
})(jQuery);
</script>
@endpush

@endsection

