<div class="modal fade" id="editBovinModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered mw-450px">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Modifier un bovin</h2>
                <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg fs-2"></i>
                </button>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <form id="kt_modal_new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                    action="{{ route('bovins.update', 0) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="bovin_id" name="id">
                    <!-- NUMERO -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span class="required">Numéro d'identification</span>
                        </label>
                        <input type="text" 
                        class="form-control form-control-solid"
                        name="numero_identification"
                        id="numero"
                        readonly 
                        style="background-color: #e1e0e0; color: #3b3b3b; border-color: #f1f0f0;">
                    </div>

                    <!-- NOM -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span class="required">Nom</span>
                            <span class="ms-1" data-bs-toggle="tooltip">
                                <i class="ki-outline ki-information-5 text-gray-500 fs-6"></i>
                            </span>
                        </label>

                        <input type="text" class="form-control form-control-solid" name="nom" id="nom" value="">

                        <div class="fv-plugins-message-container invalid-feedback"></div>
                    </div>

                    <!-- PARENT -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Parent</span>
                        </label>

                        <select class="form-control form-control-solid" name="parent_id" id="parent_id">
                            <option value="">Aucun</option>
                            @foreach($bovins as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span class="required">Sexe</span>
                        </label>
                        <select class="form-control form-control-solid" name="sexe" id="sexe">
                            <option value="M">M</option>
                            <option value="F">F</option>
                        </select>
                    </div> --}}
                    <div class="mb-6">
    <label class="required fw-semibold mb-2">Sexe</label>

    <select 
        name="sexe" id="sexe"
        class="form-select form-select-solid"
        data-control="select2"
        data-hide-search="true"
    >
        <option value="M">M</option>
        <option value="F">F</option>
    </select>
</div>

                    <!-- RACE -->
                    <div class="mb-6">
                        <label class="required fw-semibold mb-2">Race</label>

                        <select 
                            name="race_id" id="race_id"
                            class="form-select form-select-solid"
                            data-control="select2"
                            data-hide-search="true"
                        >
                            @foreach($races as $race)
                                <option value="{{ $race->id }}">{{ $race->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    

                    

                    <!-- DATE NAISSANCE -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Date de naissance</span>
                        </label>

                        <input type="date" class="form-control form-control-solid" name="date_naissance"
                            id="date_naissance">
                    </div>

                    <!-- IMAGE -->
                <div class="d-flex flex-column mb-7 fv-row">
                    <label class="form-label fw-semibold">Image du bovin</label>

                    <div class="position-relative d-inline-block mb-3">

                        <!-- IMAGE -->
                        <img id="preview_image"
                            src=""
                            class="rounded-circle"
                            style="width:80px; height:80px; object-fit:cover; display:none;">

                        <!-- BOUTON SUPPRIMER -->
                        <button type="button"
                                id="remove_image_btn"
                                class="btn btn-sm btn-icon btn-danger position-absolute top-0 start-100 translate-middle"
                                style="display:none;">
                            ✕
                        </button>

                    </div>

                    <input type="file"
                        class="form-control form-control-solid"
                        name="image"
                        accept="image/*"
                        id="image_input">

                    <!-- FLAG SUPPRESSION -->
                    <input type="hidden" name="remove_image" id="remove_image" value="0">
                </div>

                    <!-- ACTIONS -->
                    <div class="text-center pt-15">

                        <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">
                            Annuler
                        </button>

                        <button type="submit" id="kt_modal_new_card_submit" class="btn btn-primary">

                            <span class="indicator-label">Modifier</span>

                            <span class="indicator-progress">
                                Please wait...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>

                        </button>

                    </div>

                </form>
                <!--end::Form-->

            </div>
            <!--end::Modal body-->
        </div>
    </div>
</div>
@include('pages.bovins.script')