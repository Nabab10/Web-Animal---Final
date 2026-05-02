@extends('layouts.index')

@section('title', 'Bovins de la ferme')

@section('toolbar')
<div data-kt-swapper="true"
     data-kt-swapper-mode="prepend"
     data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
     class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
     <a href="{{ route('pages.performances.index') }}" class="btn btn-light-primary me-3">
    <i class="bi bi-arrow-left me-2"></i> Retour
</a>

    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Bovins de la ferme : {{ $ferme->nom ?? '-' }}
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
                       placeholder="Rechercher un bovin" />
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
        <table class="table align-middle table-row-dashed fs-6 gy-5">
            <thead>
                <tr class="text-start text-muted fw-bold fs-7 text-uppercase">
                    <th>Nom</th>
                    <th>Numéro d'identification</th>
                    <th>Sexe</th>
                    <th>Date naissance</th>
                    <th>Propriétaire</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="bovin_tbody" class="text-gray-600 fw-semibold">
                @include('pages.performances.databovin', ['bovins' => $bovins, 'ferme' => $ferme])
            </tbody>
        </table>

        <div class="mt-5">
            {{ $bovins->links('pagination.custom') }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function($){
    $(document).ready(function(){
        let xhr = null;
        const $input = $('input[name="search"]');
        const $tbody = $('#bovin_tbody');
        const $pagination = $('.pagination');

        function fetchData(search = '', url = '{{ route("pages.performances.bovin", $ferme) }}') {
            if(xhr) xhr.abort();
            xhr = $.ajax({
                url: url,
                method: 'GET',
                data: { search: search },
                beforeSend: function(){
                    $tbody.html('<tr><td colspan="6" class="text-center p-5"><i class="spinner-border spinner-border-sm"></i> Chargement...</td></tr>');
                },
                success: function(res){
                    $tbody.html(res.datapart);
                    $pagination.html(res.pagination);
                },
                error: function(){
                    $tbody.html('<tr><td colspan="6" class="text-center text-danger">Erreur lors de la recherche.</td></tr>');
                }
            });
        }

        $input.on('input', function(){
            const val = $(this).val().trim();
            fetchData(val.length < 2 ? '' : val);
        });

        $(document).on('click', '.pagination a', function(e){
            e.preventDefault();
            const url = $(this).attr('href');
            const searchVal = $input.val().trim();
            fetchData(searchVal.length < 2 ? '' : searchVal, url);
        });
    });
})(jQuery);
</script>
@endpush
