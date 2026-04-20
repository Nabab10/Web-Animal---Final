<div class="modal fade" id="deleteFermeModal{{ $ferme->id }}" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Confirmation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Voulez-vous vraiment supprimer la ferme <strong>{{ $ferme->nom }}</strong> ?
                <br>
                Cette action est irréversible.
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Annuler
                </button>

                <form method="POST" action="{{ route('fermes.destroy', $ferme) }}">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Oui, supprimer
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>