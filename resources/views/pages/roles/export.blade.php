    <!-- Modal Export -->
    <div class="modal fade" id="export_roles" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered mw-500px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold">Exporter les rôles</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                    <form id="kt_modal_export_roles_form" action="{{ route('roles.export') }}"method="POST">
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