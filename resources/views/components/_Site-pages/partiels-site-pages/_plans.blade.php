<!-- Start feature Area -->
<section class="feature-area pb-4">
    <div class="container-fluid px-3 px-md-4 px-lg-5">
        @if (isset($plans) && $plans->count() > 0)

            <!-- En-tête avec titre et navigation -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="h4 mb-0"></h2>
                <div class="d-none d-sm-block">
                    <button class="btn btn-sm btn-outline-primary scroll-left me-2">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-primary scroll-right">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <!-- Conteneur avec scroll horizontal -->
            <div class="plans-scroll-container">
                <div class="plans-scroll-wrapper justify-content-start justify-content-lg-center">
                    @foreach ($plans as $plan)
                        @php
                            $modules = is_string($plan->modules_inclus)
                                ? json_decode($plan->modules_inclus, true)
                                : $plan->modules_inclus ?? [];
                            $moduleCount = is_array($modules) ? count($modules) : 0;
                        @endphp
                        <!-- Carte avec largeur fixe -->
                        <div class="plan-card" style="border-top: 4px solid {{ $plan->couleur_hex ?? '#007bff' }};">
                            <div class="single-feature h-100 d-flex flex-column">
                                <!-- En-tête avec icône et couleur -->
                                <div class="title d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <i class="fas {{ $plan->icone ?? 'fa-crown' }} me-2"
                                            style="color: {{ $plan->couleur_hex ?? '#007bff' }};"></i>
                                        <h5 class="mb-0">{{ $plan->nom_plan }}</h5>
                                    </div>

                                    <!-- BADGES -->
                                    <div class="d-flex gap-1">
                                        @if ($plan->badge_texte)
                                            <span class="badge bg-warning">{{ $plan->badge_texte }}</span>
                                        @elseif($plan->est_populaire)
                                            <span class="badge badge-primary">Populaire</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Prix - Version améliorée -->
                                <div class="price mt-2 mb-2">
                                    @if ($plan->prix_mensuel > 0)
                                        <div class="d-flex align-items-baseline">
                                            <span class="price-amount">{{ number_format($plan->prix_mensuel, 0, ',', ' ') }}</span>
                                            <span class="price-period ms-1">{{ $plan->devise?->code ?? 'CDF' }}/mois</span>
                                        </div>
                                        @if ($plan->prix_annuel)
                                            <div class="price-annual">
                                                <i class="fas fa-tag me-1"></i>
                                                <span>ou {{ number_format($plan->prix_annuel, 0, ',', ' ') }} {{ $plan->devise?->code ?? 'CDF' }}/an</span>
                                            </div>
                                        @endif
                                    @else
                                        <div class="price-free">
                                            <i class="fas fa-gift me-1"></i>
                                            <span class="price-amount">Gratuit</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Nombre de fonctionnalités -->
                                @if ($moduleCount > 0)
                                    <div class="feature-count mb-2">
                                        <i class="fas fa-cubes me-1"></i>
                                        <span class="fw-semibold">{{ $moduleCount }}</span>
                                        <span class="text-muted">fonctionnalités incluses</span>
                                    </div>
                                @endif

                                <!-- Support technique -->
                                <div class="support-info mb-2">
                                    <div class="support-badge">
                                        <i class="fas fa-headset me-1"></i>
                                        <span class="support-text">{{ $plan->support_description }}</span>
                                    </div>
                                </div>

                                <!-- Informations compactes -->
                                <div class="stats-grid mb-2">
                                    <div class="stat-item">
                                        <i class="fas fa-users"></i>
                                        <span class="stat-value">{{ $plan->max_eleves ?? '∞' }}</span>
                                        <span class="stat-label">élèves</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                        <span class="stat-value">{{ $plan->max_enseignants ?? '∞' }}</span>
                                        <span class="stat-label">enseignants</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-door-open"></i>
                                        <span class="stat-value">{{ $plan->max_classes ?? '∞' }}</span>
                                        <span class="stat-label">classes</span>
                                    </div>
                                </div>

                                <!-- Boutons -->
                                <div class="mt-auto pt-2">
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <button type="button" class="btn-view" onclick="loadPlanDetails({{ $plan->id }})">
                                            <span>Voir détails</span>
                                            <i class="fas fa-arrow-right"></i>
                                        </button>
                                        <button type="button" class="btn-submit" onclick="openSoumissionModal({{ $plan->id }}, '{{ $plan->nom_plan }}', '{{ $plan->prix_mensuel }}', '{{ $plan->devise?->code ?? 'CDF' }}')">
                                            <i class="fas fa-paper-plane me-1"></i>Soumettre
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="text-center mt-3 d-sm-none">
                <small class="text-muted">
                    <i class="fas fa-arrow-left me-1"></i> Faites défiler <i class="fas fa-arrow-right ms-1"></i>
                </small>
            </div>
        @endif
    </div>
</section>

<!-- MODAL DÉTAILS PLAN AVEC ONGLETS HORIZONTAUX (SANS ONGLET SUPPORT) -->
<div class="modal fade" id="planDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title fs-5" id="planDetailModalTitle">
                    <i class="fas fa-crown me-2 text-primary"></i>Détails du plan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Navigation par onglets horizontaux (3 onglets) -->
                <ul class="nav nav-tabs px-3 pt-2" id="planDetailTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="overview-tab" data-bs-toggle="tab"
                            data-bs-target="#overview" type="button" role="tab">
                            <i class="fas fa-info-circle me-1"></i>Aperçu
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="features-tab" data-bs-toggle="tab" data-bs-target="#features"
                            type="button" role="tab">
                            <i class="fas fa-list-ul me-1"></i>Fonctionnalités
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="limits-tab" data-bs-toggle="tab" data-bs-target="#limits"
                            type="button" role="tab">
                            <i class="fas fa-chart-line me-1"></i>Limites
                        </button>
                    </li>
                </ul>

                <!-- Contenu des onglets -->
                <div class="tab-content p-3" id="planDetailTabContent" style="max-height: 500px; overflow-y: auto;">
                    <!-- Onglet Aperçu -->
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <div id="overviewContent"></div>
                    </div>

                    <!-- Onglet Fonctionnalités -->
                    <div class="tab-pane fade" id="features" role="tabpanel">
                        <div id="featuresContent"></div>
                    </div>

                    <!-- Onglet Limites (3 par ligne) -->
                    <div class="tab-pane fade" id="limits" role="tabpanel">
                        <div id="limitsContent"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE SOUMISSION AVEC SOUS-ONGLETS ET PLACEHOLDERS -->
<div class="modal fade" id="soumissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light border-bottom py-2">
                <h5 class="modal-title fs-6 fw-semibold text-dark">
                    <i class="fas fa-paper-plane me-2 text-secondary"></i>
                    Soumettre une demande d'inscription
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Formulaire avec AJAX -->
            <form id="soumissionForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="plan_id" id="modal_plan_id" value="">

                <div class="modal-body p-3">
                    <!-- Plan sélectionné -->
                    <div class="alert alert-light border small p-2 mb-3" id="selectedPlanDisplay">
                        <i class="fas fa-info-circle me-2 text-secondary"></i>
                        <span class="small">Plan : <strong id="planNameDisplay"></strong> (<span id="planPriceDisplay"></span>)</span>
                    </div>

                    <!-- Bouton télécharger formulaire -->
                    <div class="text-end mb-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="telechargerFormulaire()">
                            <i class="fas fa-download me-1"></i>Télécharger le formulaire PDF
                        </button>
                    </div>

                    <!-- ONGLETS PRINCIPAUX -->
                    <ul class="nav nav-tabs border-bottom mb-3" id="soumissionTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link small py-1 px-3 active" id="soumetteur-tab" data-bs-toggle="tab" data-bs-target="#soumetteur" type="button">
                                <i class="fas fa-user-circle me-1"></i>Infos
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link small py-1 px-3" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button">
                                <i class="fas fa-file-pdf me-1"></i>Docs
                                <span class="badge bg-secondary ms-1 small" id="documentsCount">0</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link small py-1 px-3" id="recap-tab" data-bs-toggle="tab" data-bs-target="#recap" type="button">
                                <i class="fas fa-clipboard-list me-1"></i>Récap
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link small py-1 px-3" id="paiement-tab" data-bs-toggle="tab" data-bs-target="#paiement" type="button" disabled>
                                <i class="fas fa-credit-card me-1"></i>Paie
                                <span class="badge bg-light text-dark ms-1 small">Bientôt</span>
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="soumissionTabContent">
                        <!-- ONGLET INFOS AVEC PLACEHOLDERS -->
                        <div class="tab-pane fade show active" id="soumetteur" role="tabpanel">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small mb-0 required-field">Nom complet</label>
                                    <input type="text" class="form-control form-control-sm" name="nom_contact" 
                                        placeholder="Ex: Jean-Pierre Mukendi" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small mb-0 required-field">Email</label>
                                    <input type="email" class="form-control form-control-sm" name="email_contact" 
                                        placeholder="Ex: jp.mukendi@email.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small mb-0 required-field">Téléphone</label>
                                    <input type="text" class="form-control form-control-sm" name="telephone_contact" 
                                        placeholder="Ex: +243 812 345 678" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small mb-0">Fonction</label>
                                    <input type="text" class="form-control form-control-sm" name="fonction_contact" 
                                        placeholder="Ex: Directeur, Proviseur, Gérant">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small mb-0">Lien avec l'établissement</label>
                                    <input type="text" class="form-control form-control-sm" name="lien_avec_ecole" 
                                        placeholder="Ex: Directeur général, Fondateur, Propriétaire">
                                </div>
                            </div>
                        </div>

                        <!-- ONGLET DOCUMENTS AVEC SOUS-ONGLETS -->
                        <div class="tab-pane fade" id="documents" role="tabpanel">
                            <ul class="nav nav-tabs border-bottom mb-3" id="docsSubTabs" role="tablist">
                                <li class="nav-item">
                                    <button class="nav-link small py-1 px-2 active" id="docs-options-tab" data-bs-toggle="tab" data-bs-target="#docs-options" type="button">
                                        <i class="fas fa-file-alt me-1"></i>Options
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link small py-1 px-2" id="docs-supp-tab" data-bs-toggle="tab" data-bs-target="#docs-supp" type="button">
                                        <i class="fas fa-paperclip me-1"></i>Supplémentaires
                                        <span class="badge bg-danger ms-1 small" id="suppDocsCount">0</span>
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <!-- SOUS-ONGLET OPTIONS -->
                                <div class="tab-pane fade show active" id="docs-options" role="tabpanel">
                                    <!-- Logo -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small mb-1">
                                            <i class="fas fa-image me-1 text-secondary"></i>
                                            Logo <span class="text-muted fw-normal">(optionnel)</span>
                                        </label>
                                        <div class="border rounded p-2 bg-white">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-cloud-upload-alt text-secondary me-2"></i>
                                                        <span class="small text-muted" id="logoFileName">Aucun fichier choisi</span>
                                                    </div>
                                                    <small class="text-muted d-block mt-1">JPG, PNG, SVG (2 Mo max)</small>
                                                </div>
                                                <div class="ms-2">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('logoInput').click()">
                                                        <i class="fas fa-upload"></i>
                                                    </button>
                                                    <input type="file" class="d-none" name="logo" id="logoInput" accept="image/jpeg,image/png,image/svg+xml" onchange="previewLogo(this)">
                                                </div>
                                            </div>
                                            <div class="logo-preview-container text-center mt-2 p-2 border rounded bg-light" id="logoPreviewContainer" style="display: none;">
                                                <img id="logoPreview" src="#" alt="Logo" style="max-height: 60px;">
                                                <button type="button" class="btn btn-sm btn-outline-danger mt-1 py-0 px-2" onclick="removeLogo()">
                                                    <i class="fas fa-times"></i> Supprimer
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Agrément -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small mb-1">
                                            <i class="fas fa-file-pdf me-1 text-secondary"></i>
                                            Agrément <span class="text-muted fw-normal">(optionnel)</span>
                                        </label>
                                        <div class="border rounded p-2 bg-white">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-file-pdf text-danger me-2"></i>
                                                        <span class="small text-muted" id="agrementFileName">Aucun fichier choisi</span>
                                                    </div>
                                                    <small class="text-muted d-block mt-1">PDF (2 Mo max)</small>
                                                </div>
                                                <div class="ms-2">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('agrementInput').click()">
                                                        <i class="fas fa-upload"></i>
                                                    </button>
                                                    <input type="file" class="d-none" name="agrement" id="agrementInput" accept=".pdf" onchange="showFileName(this, 'agrement')">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Statuts -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small mb-1">
                                            <i class="fas fa-file-pdf me-1 text-secondary"></i>
                                            Statuts <span class="text-muted fw-normal">(optionnel)</span>
                                        </label>
                                        <div class="border rounded p-2 bg-white">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-file-pdf text-success me-2"></i>
                                                        <span class="small text-muted" id="statutsFileName">Aucun fichier choisi</span>
                                                    </div>
                                                    <small class="text-muted d-block mt-1">PDF (2 Mo max)</small>
                                                </div>
                                                <div class="ms-2">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('statutsInput').click()">
                                                        <i class="fas fa-upload"></i>
                                                    </button>
                                                    <input type="file" class="d-none" name="statuts" id="statutsInput" accept=".pdf" onchange="showFileName(this, 'statuts')">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- SOUS-ONGLET SUPPLÉMENTAIRES -->
                                <div class="tab-pane fade" id="docs-supp" role="tabpanel">
                                    <div class="mt-2">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-paperclip text-primary me-2"></i>
                                            <label class="form-label fw-semibold small mb-0 required-field">
                                                Documents supplémentaires <span class="text-danger">*</span>
                                            </label>
                                            <span class="badge bg-primary ms-2 small">Obligatoire</span>
                                        </div>
                                        <p class="small text-muted mb-2">Veuillez ajouter au moins un document (formulaire d'inscription, etc.)</p>

                                        <div class="text-center mb-3">
                                            <button type="button" class="btn btn-sm btn-primary btn-pulse" onclick="ajouterDocument()">
                                                <i class="fas fa-plus me-1"></i> Ajouter un document
                                            </button>
                                        </div>

                                        <div id="documents-container" style="max-height: 200px; overflow-y: auto;"></div>

                                        <div id="noDocumentMessage" class="text-center py-3 bg-light rounded border border-warning" style="display: block;">
                                            <i class="fas fa-exclamation-triangle text-warning fa-2x mb-2"></i>
                                            <p class="small text-muted mb-2">Aucun document supplémentaire ajouté</p>
                                            <p class="small text-danger mb-2"><strong>Ce champ est obligatoire</strong></p>
                                            <button type="button" class="btn btn-sm btn-warning" onclick="ajouterDocument()">
                                                <i class="fas fa-plus me-1"></i> Ajouter un document
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ONGLET RÉCAPITULATIF -->
                        <div class="tab-pane fade" id="recap" role="tabpanel">
                            <div id="recapContent" class="bg-light p-2 rounded small" style="max-height: 250px; overflow-y: auto;">
                                <div class="text-center text-muted py-3">
                                    <i class="fas fa-arrow-left me-2"></i> Remplissez les informations
                                </div>
                            </div>
                            <div class="mt-2">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" name="conditions" id="conditions" required>
                                    <label class="form-check-label small required-field" for="conditions">
                                        Je certifie que les informations sont exactes
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- ONGLET PAIEMENT -->
                        <div class="tab-pane fade" id="paiement" role="tabpanel">
                            <div class="text-center py-3">
                                <i class="fas fa-credit-card fa-2x text-muted mb-2"></i>
                                <p class="small text-muted mb-0">Bientôt disponible</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-top py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Annuler
                    </button>
                    <button type="button" class="btn btn-sm btn-success btn-pulse" id="submitBtn" onclick="soumettreFormulaire()" disabled>
                        <i class="fas fa-paper-plane me-1"></i>Soumettre
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- TEMPLATE POUR DOCUMENT SUPPLÉMENTAIRE -->
<template id="document-template">
    <div class="document-card card mb-2 border" style="font-size:0.8rem">
        <div class="card-header bg-light py-1 px-2 d-flex justify-content-between align-items-center">
            <span>
                <i class="fas fa-file-pdf text-danger me-1"></i>
                Document <span class="document-numero">1</span>
            </span>
            <button type="button" class="btn btn-sm btn-outline-danger py-0" onclick="supprimerDocument(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        <div class="card-body p-2">
            <div class="row g-2">
                <div class="col-md-6">
                    <label class="form-label small mb-0">Nom établissement</label>
                    <input type="text" class="form-control form-control-sm document-etablissement" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small mb-0">Type</label>
                    <select class="form-select form-select-sm document-type">
                        <option value="formulaire">Formulaire</option>
                        <option value="agrement">Agrément</option>
                        <option value="statuts">Statuts</option>
                        <option value="identite">Identité</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small mb-0 required-field">Fichier PDF</label>
                    <input type="file" class="form-control form-control-sm document-fichier" accept=".pdf" required>
                </div>
            </div>
        </div>
    </div>
</template>

<!-- CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
    /* Styles */
    /* Styles pour les limites (3 par ligne) */
.limits-grid {
    margin-top: 0.5rem;
}

.limit-item {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: 1px solid #e9ecef;
}

.limit-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.limit-item i {
    font-size: 1.8rem;
    color: #007bff;
}

.limit-item .value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #007bff;
    margin: 0.5rem 0;
}

.limit-item .small {
    font-size: 0.7rem;
}

/* Responsive pour mobile */
@media (max-width: 768px) {
    .limit-item .value {
        font-size: 1.2rem;
    }
    .limit-item i {
        font-size: 1.5rem;
    }
}
    .plans-scroll-container {
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        padding-bottom: 15px;
        margin-bottom: -15px;
    }
    .plans-scroll-container::-webkit-scrollbar {
        height: 6px;
    }
    .plans-scroll-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    .plans-scroll-container::-webkit-scrollbar-thumb {
        background: #007bff;
        border-radius: 10px;
    }
    .plans-scroll-wrapper {
        display: flex;
        flex-direction: row;
        gap: 20px;
        padding: 5px 0 10px 0;
    }
    @media (min-width: 992px) {
        .plans-scroll-wrapper {
            justify-content: center !important;
        }
    }
    .plan-card {
        flex: 0 0 280px;
        max-width: 280px;
        transition: transform 0.3s ease;
    }
    .plan-card:hover {
        transform: translateY(-5px);
    }
    .single-feature {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 16px;
        padding: 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    .single-feature::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #007bff, #00d4ff);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }
    .single-feature:hover::before {
        transform: scaleX(1);
    }
    .single-feature:hover {
        border-color: transparent;
        box-shadow: 0 8px 24px rgba(0, 123, 255, 0.15);
    }
    .single-feature .title h5 {
        font-size: 1rem;
        font-weight: 600;
        color: #2c3e50;
    }
    .badge-primary {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
        padding: 0.2rem 0.5rem;
        border-radius: 20px;
        font-size: 0.6rem;
        font-weight: 500;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    .price-amount {
        font-size: 1.3rem;
        font-weight: 700;
        color: #007bff;
    }
    .price-period {
        font-size: 0.7rem;
        color: #6c757d;
    }
    .price-annual {
        font-size: 0.65rem;
        color: #28a745;
        margin-top: 2px;
    }
    .price-free {
        background: #e8f5e9;
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
    }
    .price-free .price-amount {
        color: #28a745;
        font-size: 1rem;
    }
    .feature-count {
        font-size: 0.7rem;
        color: #6c757d;
        background: #f8f9fa;
        padding: 4px 8px;
        border-radius: 20px;
        display: inline-block;
    }
    .support-info {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 6px 8px;
    }
    .support-badge {
        font-size: 0.7rem;
        color: #495057;
    }
    .support-text {
        font-size: 0.65rem;
    }
    .stats-grid {
        display: flex;
        justify-content: space-between;
        background: #f8f9fa;
        border-radius: 8px;
        padding: 6px 8px;
    }
    .stat-item {
        text-align: center;
        font-size: 0.65rem;
    }
    .stat-item i {
        font-size: 0.7rem;
        color: #6c757d;
        margin-right: 3px;
    }
    .stat-value {
        font-weight: 600;
        color: #2c3e50;
    }
    .stat-label {
        color: #6c757d;
        margin-left: 2px;
    }
    .btn-view {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border: none;
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 500;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
    }
    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border: none;
        background: linear-gradient(135deg, #28a745, #1e7e34);
        color: white;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 500;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }
    .btn-pulse {
        animation: buttonPulse 2s infinite;
    }
    @keyframes buttonPulse {
        0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7); }
        70% { box-shadow: 0 0 0 8px rgba(40, 167, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
    }
    .required-field::after {
        content: " *";
        color: #dc3545;
        font-size: 0.7rem;
    }
    .nav-tabs .nav-link {
        color: #6c757d;
        font-weight: 400;
        padding: 0.3rem 0.75rem;
        border: none;
        border-bottom: 2px solid transparent;
    }
    .nav-tabs .nav-link.active {
        color: #007bff;
        border-bottom: 2px solid #007bff;
        background: transparent;
    }
    .modal-content {
        border-radius: 12px;
        border: none;
    }
    .modal-header {
        border-radius: 12px 12px 0 0;
    }
    @media (max-width: 576px) {
        .plan-card { flex: 0 0 260px; max-width: 260px; }
        .btn-view, .btn-submit { padding: 4px 10px; font-size: 0.7rem; }
    }
</style>

<!-- SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // ===== VARIABLES GLOBALES =====
    let documentCount = 0;
    let selectedPlan = { id: null, nom: '', prix: 0, devise: 'CDF' };
    let currentDocIndex = 0;

    // ===== FONCTION DE TÉLÉCHARGEMENT =====
    window.telechargerFormulaire = function() {
        const lien = document.createElement('a');
        lien.href = '/forms/formulaire-inscription.pdf';
        lien.download = 'formulaire-inscription.pdf';
        document.body.appendChild(lien);
        lien.click();
        document.body.removeChild(lien);
    };

    // ===== FONCTIONS POUR LE MODAL DE DÉTAILS =====
    window.loadPlanDetails = function(planId) {
        const modalElement = document.getElementById('planDetailModal');
        document.getElementById('overviewContent').innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary"></div>
                <p class="mt-2 text-muted">Chargement...</p>
            </div>
        `;
        document.getElementById('featuresContent').innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary"></div>
            </div>
        `;
        document.getElementById('limitsContent').innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary"></div>
            </div>
        `;
        
        try { $('#planDetailModal').modal('show'); } catch(e) { new bootstrap.Modal(modalElement).show(); }
        
        fetch('/api/plan/' + planId, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(res => res.json())
            .then(data => {
                if (data.success) updateModalContent(data.data || data.plan);
                else showError(data.message || 'Erreur');
            })
            .catch(err => showError(err.message));
    };

 // ===== GÉNÉRATION DE L'APERÇU AVEC DEVISE =====
function generateOverviewHtml(plan) {
    // Utiliser la devise depuis les données du plan ou défaut CDF
    const deviseCode = plan.devise || plan.devise_code || 'CDF';
    
    const prixMensuel = plan.prix_mensuel ? parseFloat(plan.prix_mensuel).toLocaleString() : '0';
    const prixAnnuel = plan.prix_annuel ? parseFloat(plan.prix_annuel).toLocaleString() : null;
    
    let economie = '';
    if (prixAnnuel && plan.prix_mensuel && plan.prix_mensuel > 0) {
        const economiePourcent = Math.round((1 - (plan.prix_annuel / (plan.prix_mensuel * 12))) * 100);
        economie = `<small class="text-success d-block mt-1">💰 Économisez ${economiePourcent}% avec l'abonnement annuel</small>`;
    }
    
    return `
        <div class="price-tag mb-3 p-3 bg-light rounded">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h2 class="h2 mb-0 text-primary">
                        ${prixMensuel} 
                        <small class="text-muted fs-6">${deviseCode}/mois</small>
                    </h2>
                    ${prixAnnuel ? `
                        <small class="text-muted d-block">
                            <i class="fas fa-calendar-alt me-1"></i>
                            ou ${prixAnnuel} ${deviseCode}/an
                        </small>
                    ` : ''}
                    ${economie}
                </div>
                ${plan.periode_essai_jours > 0 ? `
                    <span class="badge bg-success fs-6 px-3 py-2">
                        <i class="fas fa-gift me-1"></i>${plan.periode_essai_jours} jours d'essai
                    </span>
                ` : ''}
            </div>
        </div>
        
        <div class="mb-3">
            <h6 class="fw-bold mb-2">
                <i class="fas fa-align-left me-1 text-primary"></i>Description
            </h6>
            <p class="text-muted small">${plan.description || 'Aucune description disponible pour ce plan.'}</p>
        </div>
        
        <div class="row g-2">
            <div class="col-6">
                <div class="bg-light rounded p-2 text-center">
                    <div class="small text-muted">
                        <i class="fas fa-building me-1"></i>Établissements
                    </div>
                    <div class="fw-bold fs-5 text-primary">${plan.nb_etablissements || 1}</div>
                </div>
            </div>
            <div class="col-6">
                <div class="bg-light rounded p-2 text-center">
                    <div class="small text-muted">
                        <i class="fas fa-headset me-1"></i>Support
                    </div>
                    <div class="fw-bold fs-5 text-primary">${plan.support_niveau_label || 'Standard'}</div>
                </div>
            </div>
        </div>
    `;
}
    // ===== GÉNÉRATION DES FONCTIONNALITÉS =====
    function generateFeaturesHtml(plan) {
        let modules = plan.modules_inclus || plan.modules || [];
        
        // Si modules est un objet, le convertir en tableau
        if (modules && typeof modules === 'object' && !Array.isArray(modules)) {
            const tempArray = [];
            for (const [key, value] of Object.entries(modules)) {
                if (Array.isArray(value)) {
                    tempArray.push(...value);
                } else if (typeof value === 'object') {
                    tempArray.push(...Object.values(value));
                } else {
                    tempArray.push(value);
                }
            }
            modules = tempArray;
        }
        
        if (!modules || modules.length === 0) {
            return `
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-cubes fa-3x mb-3 text-secondary"></i>
                    <p>Aucune fonctionnalité listée pour ce plan.</p>
                    <small class="text-muted">Contactez l'administrateur pour plus d'informations.</small>
                </div>
            `;
        }
        
        let html = `
            <div class="features-list">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-list-ul me-1 text-primary"></i>Modules et fonctionnalités inclus
                </h6>
                <div class="row g-2">
        `;
        
        modules.forEach(module => {
            if (typeof module === 'object' && module !== null) {
                const moduleName = module.nom || Object.keys(module)[0] || 'Module';
                const features = module.fonctionnalites || module[Object.keys(module)[0]];
                if (features && typeof features === 'object') {
                    html += `
                        <div class="col-12 mb-2">
                            <div class="border rounded-3 p-3 bg-light">
                                <div class="fw-semibold small mb-2">
                                    <i class="fas fa-layer-group me-2 text-primary"></i>${moduleName}
                                </div>
                                <div class="ps-3">
                                    ${Object.values(features).map(f => 
                                        `<div class="small text-muted mb-1">
                                            <i class="fas fa-check-circle text-success me-1" style="font-size:0.65rem;"></i> 
                                            ${f}
                                        </div>`
                                    ).join('')}
                                </div>
                            </div>
                        </div>
                    `;
                    return;
                }
            }
            
            const moduleName = typeof module === 'string' ? module : (module.nom || module.name || 'Module');
            html += `
                <div class="col-md-6">
                    <div class="d-flex align-items-center mb-2 p-2 border rounded-3 bg-white">
                        <i class="fas fa-check-circle text-success me-2" style="font-size:0.8rem;"></i>
                        <span class="small fw-medium">${moduleName.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase())}</span>
                    </div>
                </div>
            `;
        });
        
        html += `</div></div>`;
        return html;
    }

    // ===== GÉNÉRATION DES LIMITES (3 PAR LIGNE) =====
    function generateLimitsHtml(plan) {
        const limits = [
            { icon: 'fas fa-users', value: plan.max_eleves ? plan.max_eleves.toLocaleString() : '∞', label: 'Élèves maximum' },
            { icon: 'fas fa-chalkboard-teacher', value: plan.max_enseignants ? plan.max_enseignants.toLocaleString() : '∞', label: 'Enseignants maximum' },
            { icon: 'fas fa-door-open', value: plan.max_classes ? plan.max_classes.toLocaleString() : '∞', label: 'Classes maximum' },
            { icon: 'fas fa-building', value: plan.max_etablissements ? plan.max_etablissements.toLocaleString() : '1', label: 'Établissements' },
            { icon: 'fas fa-database', value: plan.stockage_max_mb ? plan.stockage_max_mb.toLocaleString() + ' Mo' : 'Illimité', label: 'Stockage' },
            { icon: 'fas fa-school', value: plan.nb_etablissements ? plan.nb_etablissements.toLocaleString() : '1', label: 'Établissements inclus' }
        ];
        
        return `
            <div class="limits-grid">
                <div class="row g-3">
                    ${limits.map(limit => `
                        <div class="col-md-4">
                            <div class="limit-item p-3 bg-light rounded text-center h-100">
                                <i class="${limit.icon} fs-3 text-primary mb-2 d-block"></i>
                                <div class="value fw-bold fs-4 text-primary">${limit.value}</div>
                                <div class="small text-muted">${limit.label}</div>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;
    }

    // ===== MISE À JOUR DU MODAL =====
    function updateModalContent(plan) {
        // Titre
        const titleElement = document.getElementById('planDetailModalTitle');
        if (titleElement) {
            titleElement.innerHTML = `
                <i class="fas ${plan.icone || 'fa-crown'} me-2" style="color: ${plan.couleur_hex || '#007bff'}"></i>
                ${plan.nom_plan}
                ${plan.est_populaire && !plan.badge_texte ? '<span class="badge bg-primary ms-2">Populaire</span>' : ''}
                ${plan.badge_texte ? '<span class="badge bg-warning ms-2">' + plan.badge_texte + '</span>' : ''}
            `;
        }
        
        // Contenu des onglets
        document.getElementById('overviewContent').innerHTML = generateOverviewHtml(plan);
        document.getElementById('featuresContent').innerHTML = generateFeaturesHtml(plan);
        document.getElementById('limitsContent').innerHTML = generateLimitsHtml(plan);
    }

    function showError(msg) {
        document.getElementById('overviewContent').innerHTML = `<div class="alert alert-danger m-4">Erreur: ${msg}</div>`;
    }

    // ===== FONCTIONS POUR LE MODAL DE SOUMISSION =====
    window.openSoumissionModal = function(planId, planNom, planPrix, planDevise) {
        selectedPlan = { id: planId, nom: planNom, prix: planPrix, devise: planDevise };
        document.getElementById('modal_plan_id').value = planId;
        document.getElementById('planNameDisplay').textContent = planNom;
        document.getElementById('planPriceDisplay').textContent = parseInt(planPrix).toLocaleString() + ' ' + planDevise + '/mois';
        resetFormulaire();
        try { $('#soumissionModal').modal('show'); } catch(e) { new bootstrap.Modal(document.getElementById('soumissionModal')).show(); }
    };

    window.previewLogo = function(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('logoPreview').src = e.target.result;
                document.getElementById('logoPreviewContainer').style.display = 'block';
                document.getElementById('logoFileName').textContent = input.files[0].name;
                if (input.files[0].size > 2 * 1024 * 1024) {
                    Swal.fire({ icon: 'warning', title: 'Fichier trop volumineux', text: 'Logo max 2 Mo' });
                    removeLogo();
                }
                updateRecap();
            };
            reader.readAsDataURL(input.files[0]);
        }
    };

    window.removeLogo = function() {
        document.getElementById('logoInput').value = '';
        document.getElementById('logoPreviewContainer').style.display = 'none';
        document.getElementById('logoFileName').textContent = 'Aucun fichier choisi';
        updateRecap();
    };

    window.showFileName = function(input, type) {
        const span = document.getElementById(type + 'FileName');
        if (input.files && input.files[0]) {
            span.textContent = input.files[0].name;
            if (input.files[0].size > 2 * 1024 * 1024) {
                Swal.fire({ icon: 'warning', title: 'Fichier trop volumineux', text: 'PDF max 2 Mo' });
                input.value = '';
                span.textContent = 'Aucun fichier choisi';
            }
        } else span.textContent = 'Aucun fichier choisi';
        updateRecap();
    };

    function updateSuppDocsCount() {
        const span = document.getElementById('suppDocsCount');
        if (span) {
            span.textContent = documentCount;
            if (documentCount > 0) {
                span.classList.remove('bg-secondary');
                span.classList.add('bg-danger');
            } else {
                span.classList.remove('bg-danger');
                span.classList.add('bg-secondary');
            }
        }
    }

    window.ajouterDocument = function() {
        const template = document.getElementById('document-template');
        if (!template) return;
        const clone = template.content.cloneNode(true);
        const index = currentDocIndex++;
        const card = clone.querySelector('.document-card');
        if (card) {
            const numSpan = card.querySelector('.document-numero');
            if (numSpan) numSpan.textContent = documentCount + 1;
            card.querySelectorAll('input, select').forEach(el => {
                const name = el.getAttribute('name') || (el.classList.contains('document-etablissement') ? 'documents[{index}][nom]' : 
                          (el.classList.contains('document-type') ? 'documents[{index}][type]' : 'documents[{index}][fichier]'));
                el.name = name.replace('{index}', index);
            });
        }
        document.getElementById('documents-container').appendChild(clone);
        documentCount++;
        document.getElementById('noDocumentMessage').style.display = 'none';
        document.getElementById('documentsCount').textContent = documentCount;
        updateSuppDocsCount();
        updateRecap();
    };

    window.supprimerDocument = function(btn) {
        Swal.fire({ title: 'Supprimer ?', text: 'Action irréversible', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc3545', confirmButtonText: 'Supprimer' }).then(res => {
            if (res.isConfirmed) {
                const card = btn.closest('.document-card');
                if (card) {
                    card.remove();
                    documentCount--;
                    document.querySelectorAll('.document-card .document-numero').forEach((el, i) => el.textContent = i + 1);
                    document.getElementById('documentsCount').textContent = documentCount;
                    updateSuppDocsCount();
                    document.getElementById('noDocumentMessage').style.display = documentCount === 0 ? 'block' : 'none';
                    updateRecap();
                }
            }
        });
    };

    function resetFormulaire() {
        document.getElementById('soumissionForm').reset();
        removeLogo();
        document.getElementById('agrementFileName').textContent = 'Aucun fichier choisi';
        document.getElementById('statutsFileName').textContent = 'Aucun fichier choisi';
        document.getElementById('documents-container').innerHTML = '';
        documentCount = 0;
        currentDocIndex = 0;
        document.getElementById('noDocumentMessage').style.display = 'block';
        document.getElementById('documentsCount').textContent = '0';
        updateSuppDocsCount();
        document.getElementById('recapContent').innerHTML = '<div class="text-center text-muted py-3">Remplissez les informations</div>';
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('conditions').checked = false;
    }

    function updateRecap() {
        const nom = document.querySelector('input[name="nom_contact"]')?.value?.trim() || 'Non renseigné';
        const email = document.querySelector('input[name="email_contact"]')?.value?.trim() || 'Non renseigné';
        const tel = document.querySelector('input[name="telephone_contact"]')?.value?.trim() || 'Non renseigné';
        const fonction = document.querySelector('input[name="fonction_contact"]')?.value?.trim() || '';
        const lien = document.querySelector('input[name="lien_avec_ecole"]')?.value?.trim() || '';
        const hasLogo = document.getElementById('logoInput')?.files?.length > 0;
        const hasAgrement = document.getElementById('agrementInput')?.files?.length > 0;
        const hasStatuts = document.getElementById('statutsInput')?.files?.length > 0;
        
        let html = `<h6 class="mb-2">Récapitulatif</h6><div class="small"><strong>Plan :</strong> ${selectedPlan.nom}</div>`;
        html += `<div class="small"><strong>Contact :</strong> ${nom}</div><div class="small"><strong>Email :</strong> ${email}</div><div class="small"><strong>Tél :</strong> ${tel}</div>`;
        if (fonction) html += `<div class="small"><strong>Fonction :</strong> ${fonction}</div>`;
        if (lien) html += `<div class="small"><strong>Lien :</strong> ${lien}</div>`;
        html += `<div class="mt-2 pt-1 border-top"><strong>Documents :</strong> `;
        let docs = [];
        if (hasLogo) docs.push('Logo');
        if (hasAgrement) docs.push('Agrément');
        if (hasStatuts) docs.push('Statuts');
        if (documentCount > 0) docs.push(documentCount + ' doc(s) supplémentaire(s)');
        html += (docs.length ? docs.join(', ') : 'Aucun') + '</div>';
        document.getElementById('recapContent').innerHTML = html;
    }

    function validerFormulaire() {
        const nom = document.querySelector('input[name="nom_contact"]')?.value?.trim();
        const email = document.querySelector('input[name="email_contact"]')?.value?.trim();
        const tel = document.querySelector('input[name="telephone_contact"]')?.value?.trim();
        if (!nom) { Swal.fire({ icon: 'warning', title: 'Champ requis', text: 'Veuillez saisir votre nom' }); return false; }
        if (!email) { Swal.fire({ icon: 'warning', title: 'Champ requis', text: 'Veuillez saisir votre email' }); return false; }
        if (!email.includes('@')) { Swal.fire({ icon: 'warning', title: 'Email invalide', text: 'Email valide requis' }); return false; }
        if (!tel) { Swal.fire({ icon: 'warning', title: 'Champ requis', text: 'Veuillez saisir votre téléphone' }); return false; }
        if (documentCount === 0) {
            Swal.fire({ icon: 'warning', title: 'Documents requis', text: 'Ajoutez au moins un document supplémentaire' });
            document.getElementById('noDocumentMessage')?.classList.add('border-danger');
            setTimeout(() => document.getElementById('noDocumentMessage')?.classList.remove('border-danger'), 1000);
            return false;
        }
        return true;
    }

    // ===== SOUMISSION AJAX AVEC SWEETALERT ET REACTUALISATION =====
    window.soumettreFormulaire = function() {
        if (!validerFormulaire()) return;
        
        const form = document.getElementById('soumissionForm');
        const formData = new FormData(form);
        
        Swal.fire({
            title: 'Soumission en cours...',
            text: 'Veuillez patienter',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });
        
        fetch('{{ route("offres.soumettre") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Demande envoyée !',
                    text: data.message || 'Votre demande a été soumise avec succès. Nous vous contacterons dans les plus brefs délais.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#28a745'
                }).then(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('soumissionModal'));
                    if (modal) modal.hide();
                    window.location.reload();
                });
            } else {
                let errorMsg = data.message || 'Une erreur est survenue';
                if (data.errors) {
                    errorMsg = Object.values(data.errors).flat().join('<br>');
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    html: errorMsg,
                    confirmButtonText: 'OK'
                });
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            Swal.fire({
                icon: 'error',
                title: 'Erreur technique',
                text: 'Une erreur est survenue lors de la soumission. Veuillez réessayer.',
                confirmButtonText: 'OK'
            });
        });
    };

    // ===== INITIALISATION =====
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = ['nom_contact', 'email_contact', 'telephone_contact', 'fonction_contact', 'lien_avec_ecole'];
        inputs.forEach(name => {
            document.querySelectorAll(`input[name="${name}"]`).forEach(input => {
                input.addEventListener('input', updateRecap);
                input.addEventListener('change', updateRecap);
            });
        });
        
        const container = document.querySelector('.plans-scroll-container');
        const leftBtn = document.querySelector('.scroll-left');
        const rightBtn = document.querySelector('.scroll-right');
        if (leftBtn && rightBtn && container) {
            leftBtn.addEventListener('click', () => container.scrollBy({ left: -280, behavior: 'smooth' }));
            rightBtn.addEventListener('click', () => container.scrollBy({ left: 280, behavior: 'smooth' }));
        }
        
        const conditions = document.getElementById('conditions');
        const submitBtn = document.getElementById('submitBtn');
        if (conditions && submitBtn) {
            conditions.addEventListener('change', function() { submitBtn.disabled = !this.checked; });
        }
        
        console.log('✅ Application initialisée');
    });
</script>