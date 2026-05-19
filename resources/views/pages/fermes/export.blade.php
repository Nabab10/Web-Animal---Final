 <!-- Modal Export Bovins -->
    @can('bovins.export')
        <div class="modal fade" id="export_bovins" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
            data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered mw-500px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="fw-bold">Exporter les bovins</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                        <form id="kt_modal_export_bovins_form" action="{{ route('bovins.export') }}" method="POST">
                            @csrf
                            <input type="hidden" name="ferme_id" value="{{ $ferme->id }}">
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
                                <button type="submit" class="btn btn-primary">Exporter</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    @endcan