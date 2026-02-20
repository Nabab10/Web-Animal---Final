@extends('layouts.index')

@section('title', 'Vaccinations du Bœuf')

@section('toolbar')
<div data-kt-swapper="true" data-kt-swapper-mode="prepend"
    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
    
    <!-- Bouton Retour -->
    <a href="{{ url()->previous() }}" class="btn btn-light-primary me-3">
            <i class="bi bi-arrow-left me-2"></i> Retour
        </a>

    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
        Vaccinations pour : {{ $bovin->nom }}
    </h1>
</div>
@endsection


@section('content')
<div class="card">
    <div class="card-body">
        

        <table class="table table-striped">
            <thead>
                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                    <th>Détail</th>
                    <th>Date & Heure</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @forelse($vaccinations as $v)
                    <tr>
                        <td>Vaccination enregistrée</td>
                        <td>{{ \Carbon\Carbon::parse($v->date_vaccination)->format('d/m/Y H:i:s') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center text-muted">Aucune vaccination</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $vaccinations->links() }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('#tableBody tr').forEach(tr => {
            tr.style.display = tr.textContent.toLowerCase().includes(query) ? '' : 'none';
        });
    });
});
</script>
@endsection
