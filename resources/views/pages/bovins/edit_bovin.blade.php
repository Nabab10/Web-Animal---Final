<div class="modal fade" id="editBovinModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered mw-650px">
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

                    <!-- MORPHOLOGIE -->
                    <div class="separator separator-content my-8">
                        <span class="text-gray-500 fw-semibold">Morphologie</span>
                    </div>

                    <!-- COULEUR ROBE -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Couleur de la robe</span>
                        </label>
                        <input type="text" class="form-control form-control-solid" name="couleur_robe" id="couleur_robe" value="">
                    </div>

                    <!-- MOTIF ROBE -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Motif de la robe</span>
                        </label>
                        <input type="text" class="form-control form-control-solid" name="motif_robe" id="motif_robe" value="">
                    </div>

                    <!-- COULEUR PEAU -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Couleur de la peau</span>
                        </label>
                        <input type="text" class="form-control form-control-solid" name="couleur_peau" id="couleur_peau" value="">
                    </div>

                    <!-- TAILLE -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Taille (cm)</span>
                        </label>
                        <input type="number" step="0.1" class="form-control form-control-solid" name="taille_cm" id="taille_cm" value="">
                    </div>

                    <!-- LONGUEUR -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Longueur (cm)</span>
                        </label>
                        <input type="number" step="0.1" class="form-control form-control-solid" name="longueur_cm" id="longueur_cm" value="">
                    </div>

                    <!-- PRESENCE CORNES -->
                    <div class="mb-6">
                        <label class="fw-semibold mb-2">Présence de cornes</label>
                        <select 
                            name="presence_cornes" id="presence_cornes"
                            class="form-select form-select-solid"
                            data-control="select2"
                            data-hide-search="true"
                        >
                            <option value="">Non spécifié</option>
                            <option value="present">Présent</option>
                            <option value="absent">Absent</option>
                        </select>
                    </div>

                    <!-- TAILLE CORNES -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Taille des cornes (cm)</span>
                        </label>
                        <input type="number" step="0.1" class="form-control form-control-solid" name="taille_cornes_cm" id="taille_cornes_cm" value="">
                    </div>

                    <!-- FORME CORNES -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Forme des cornes</span>
                        </label>
                        <input type="text" class="form-control form-control-solid" name="forme_cornes" id="forme_cornes" value="">
                    </div>

                    <!-- PRESENCE BOSSE -->
                    <div class="mb-6">
                        <label class="fw-semibold mb-2">Présence de bosse</label>
                        <select 
                            name="presence_bosse" id="presence_bosse"
                            class="form-select form-select-solid"
                            data-control="select2"
                            data-hide-search="true"
                        >
                            <option value="">Non spécifié</option>
                            <option value="present">Présent</option>
                            <option value="absent">Absent</option>
                        </select>
                    </div>

                    <!-- TAILLE BOSSE -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Taille de la bosse</span>
                        </label>
                        <input type="text" class="form-control form-control-solid" name="taille_bosse" id="taille_bosse" value="">
                    </div>

                    <!-- FORME OREILLES -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Forme des oreilles</span>
                        </label>
                        <input type="text" class="form-control form-control-solid" name="forme_oreilles" id="forme_oreilles" value="">
                    </div>

                    <!-- ETAT GENERAL -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>État général</span>
                        </label>
                        <input type="text" class="form-control form-control-solid" name="etat_general" id="etat_general" value="">
                    </div>

                    <!-- SCORE CORPOREL -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Score corporel</span>
                        </label>
                        <input type="text" class="form-control form-control-solid" name="score_corporel" id="score_corporel" value="">
                    </div>

                    <!-- PARTICULARITES -->
                    <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span>Particularités</span>
                        </label>
                        <textarea class="form-control form-control-solid" name="particularites" id="particularites" rows="3"></textarea>
                    </div>

                    <!-- IMAGES (max 5, 5 Mo chacune) -->
                    <div class="separator separator-content my-8">
                        <span class="text-gray-500 fw-semibold">Images</span>
                    </div>
                    <div class="d-flex flex-column mb-7 fv-row">
                        <label class="form-label fw-semibold">Images du bovin</label>
                        <p class="text-muted fs-7 mb-3">Jusqu'à 5 images, 5 Mo maximum par fichier (jpg, jpeg, png, webp).</p>

                        <div id="existing_images_container" class="d-flex flex-wrap gap-3 mb-3"></div>
                        
                        <div id="new_images_preview" class="d-flex flex-wrap gap-3 mb-3"></div>

                        <input type="file"
                            class="form-control form-control-solid"
                            name="images[]"
                            accept="image/*"
                            id="images_input"
                            multiple
                            title="Vous pouvez sélectionner plusieurs images en maintenant la touche Ctrl (ou Cmd) enfoncée">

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