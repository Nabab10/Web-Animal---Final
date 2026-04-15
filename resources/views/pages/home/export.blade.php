<div class="modal fade" id="export_fermes"  tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered mw-400px">
        <div class="modal-content">

            <div class="modal-header">
                <h2 class="fw-bold">Exporter les fermes</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('fermes.export') }}" id="exportFermesForm">
                @csrf
                <input type="hidden" name="search" id="exportSearch">
                <div class="modal-body">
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
                </div>
            </form>

        </div>
    </div>
</div>
