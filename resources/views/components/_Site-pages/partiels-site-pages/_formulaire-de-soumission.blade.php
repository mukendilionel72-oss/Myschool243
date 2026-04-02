{{-- resources/views/components/_Site-pages/partiels-site-pages/_formulaire-de-soumission.blade.php --}}

<!-- start Formulaire de soumission Area -->
<section class="formulaire-area section-gap" id="formulaire">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-white py-4 border-0">
                        <h3 class="text-center mb-0">
                            <i class="fas fa-paper-plane text-primary me-2"></i>
                            Soumettre une demande d'inscription
                        </h3>
                        <p class="text-center text-muted mt-2 mb-0">
                            Remplissez les informations ci-dessous pour soumettre votre demande au super admin
                        </p>
                        <div class="text-center mt-3">
                            <span class="badge bg-info p-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Votre demande sera examinée par notre équipe avant validation
                            </span>
                        </div>
                    </div>
                    
                    <div class="card-body p-4">
                        <!-- Messages -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-4">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mb-4">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Erreurs :</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Formulaire principal -->
                        <form id="multipleInscriptionsForm" method="POST" action="{{ route('offres.soumettre.multiple') }}" class="mt-3">
                            @csrf

                            <!-- Onglets horizontaux -->
                            <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="soumetteur-tab" data-bs-toggle="tab" data-bs-target="#soumetteur" type="button" role="tab" aria-controls="soumetteur" aria-selected="true">
                                        <i class="fas fa-user-circle me-2"></i>
                                        Vos informations
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="etablissements-tab" data-bs-toggle="tab" data-bs-target="#etablissements" type="button" role="tab" aria-controls="etablissements" aria-selected="false">
                                        <i class="fas fa-building me-2"></i>
                                        Établissements à soumettre
                                        <span class="badge bg-primary ms-2" id="etablissements-count">0</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="recap-tab" data-bs-toggle="tab" data-bs-target="#recap" type="button" role="tab" aria-controls="recap" aria-selected="false">
                                        <i class="fas fa-clipboard-list me-2"></i>
                                        Récapitulatif
                                    </button>
                                </li>
                            </ul>

                            <!-- Contenu des onglets -->
                            <div class="tab-content" id="myTabContent">
                                <!-- ONGLET 1: INFORMATIONS DU SOUMETTEUR -->
                                <div class="tab-pane fade show active" id="soumetteur" role="tabpanel" aria-labelledby="soumetteur-tab">
                                    <div class="p-3">
                                        <h5 class="mb-4">
                                            <i class="fas fa-user-circle text-primary me-2"></i>
                                            Qui soumet cette demande ?
                                        </h5>
                                        
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label required-field">Nom complet</label>
                                                <input type="text" class="form-control" name="nom_contact" required value="{{ old('nom_contact') }}" placeholder="Jean MBUYAMBA">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label required-field">Email</label>
                                                <input type="email" class="form-control" name="email_contact" required value="{{ old('email_contact') }}" placeholder="jean@email.com">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label required-field">Téléphone</label>
                                                <input type="text" class="form-control" name="telephone_contact" required value="{{ old('telephone_contact') }}" placeholder="+243 81 234 5678">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Fonction</label>
                                                <input type="text" class="form-control" name="fonction_contact" value="{{ old('fonction_contact') }}" placeholder="Directeur, Proviseur, etc.">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Lien avec l'établissement</label>
                                                <input type="text" class="form-control" name="lien_avec_ecole" value="{{ old('lien_avec_ecole') }}" placeholder="Fondateur, Directeur, etc.">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Code promo (si vous en avez un)</label>
                                                <input type="text" class="form-control" name="code_promo" value="{{ old('code_promo') }}" placeholder="SAVE20">
                                            </div>
                                        </div>
                                        
                                        <div class="alert alert-info mt-4 mb-0">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Ces informations permettront au super admin de vous identifier et de vous contacter pour le suivi de votre demande.
                                        </div>
                                    </div>
                                </div>

                                <!-- ONGLET 2: ÉTABLISSEMENTS À SOUMETTRE -->
                                <div class="tab-pane fade" id="etablissements" role="tabpanel" aria-labelledby="etablissements-tab">
                                    <div class="p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-4">
                                            <h5 class="mb-0">
                                                <i class="fas fa-building text-primary me-2"></i>
                                                Établissements à soumettre
                                            </h5>
                                            <button type="button" class="btn btn-success btn-sm" id="addEtablissementBtn">
                                                <i class="fas fa-plus me-2"></i> Ajouter un établissement
                                            </button>
                                        </div>

                                        <!-- Liste des établissements -->
                                        <div id="etablissements-container">
                                            <!-- Les établissements seront ajoutés ici dynamiquement -->
                                        </div>

                                        <!-- Message quand aucun établissement -->
                                        <div id="noEtablissementMessage" class="text-center py-5 bg-light rounded">
                                            <i class="fas fa-building fa-3x text-muted mb-3"></i>
                                            <h6 class="text-muted">Aucun établissement ajouté</h6>
                                            <p class="text-muted small">Cliquez sur "Ajouter un établissement" pour commencer</p>
                                        </div>

                                        <div class="alert alert-warning mt-4">
                                            <i class="fas fa-clock me-2"></i>
                                            <strong>Note :</strong> Le super admin examinera votre demande et pourra vous contacter pour finaliser l'inscription.
                                        </div>
                                    </div>
                                </div>

                                <!-- ONGLET 3: RÉCAPITULATIF -->
                                <div class="tab-pane fade" id="recap" role="tabpanel" aria-labelledby="recap-tab">
                                    <div class="p-3">
                                        <h5 class="mb-4">
                                            <i class="fas fa-clipboard-list text-primary me-2"></i>
                                            Récapitulatif de votre demande
                                        </h5>
                                        
                                        <div id="recap-content" class="bg-light p-4 rounded">
                                            <!-- Rempli dynamiquement -->
                                            <div class="text-center text-muted py-4">
                                                <i class="fas fa-arrow-left me-2"></i>
                                                Ajoutez des établissements pour voir le récapitulatif
                                            </div>
                                        </div>
                                        
                                        <div class="mt-4">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" name="conditions" id="conditions" required value="1">
                                                <label class="form-check-label required-field" for="conditions">
                                                    Je certifie que les informations fournies sont exactes et je comprends que ma demande sera examinée par le super admin avant validation.
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Boutons de navigation -->
                            <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                                <button type="button" class="btn btn-outline-secondary" id="prevBtn" onclick="changeTab(-1)" disabled>
                                    <i class="fas fa-arrow-left me-2"></i>Précédent
                                </button>
                                
                                <div>
                                    <button type="button" class="btn btn-outline-primary" id="nextBtn" onclick="changeTab(1)">
                                        Suivant<i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                    
                                    <button type="button" class="btn btn-success d-none" id="submitBtn" onclick="submitInscriptionsForm()">
                                        <i class="fas fa-paper-plane me-2"></i>SOUMETTRE MA DEMANDE
                                    </button>
                                </div>
                                
                                <button type="button" class="btn btn-secondary" onclick="window.location.href='{{ route('offres.plans') }}'">
                                    <i class="fas fa-times me-2"></i>Annuler
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Template pour un établissement -->
<template id="etablissement-template">
    <div class="etablissement-card card mb-3" id="etablissement-{id}">
        <div class="card-header bg-light py-2">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-building text-primary me-2"></i>
                    Établissement <span class="etablissement-numero">1</span>
                </h6>
                <button type="button" class="btn btn-sm btn-outline-danger remove-etablissement-btn">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <input type="hidden" class="etablissement-index" name="etablissements[{index}][temp_id]" value="{id}">
                
                <div class="col-md-6">
                    <label class="form-label required-field">Nom de l'établissement</label>
                    <input type="text" class="form-control form-control-sm etablissement-nom" name="etablissements[{index}][nom_ecole]" required placeholder="Collège La Sagesse">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Sigle</label>
                    <input type="text" class="form-control form-control-sm etablissement-sigle" name="etablissements[{index}][sigle]" placeholder="CLS">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Type d'école</label>
                    <select class="form-select form-select-sm etablissement-type" name="etablissements[{index}][type_ecole]">
                        <option value="prive">Privé</option>
                        <option value="etatique">Étatique</option>
                        <option value="conventionne">Conventionné</option>
                        <option value="confessionnel">Confessionnel</option>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label required-field">Email</label>
                    <input type="email" class="form-control form-control-sm etablissement-email" name="etablissements[{index}][email_ecole]" required placeholder="contact@ecole.cd">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label required-field">Téléphone</label>
                    <input type="text" class="form-control form-control-sm etablissement-telephone" name="etablissements[{index}][telephone_ecole]" required placeholder="+243 81 234 5678">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Commune</label>
                    <input type="text" class="form-control form-control-sm etablissement-commune" name="etablissements[{index}][commune]" placeholder="Gombe">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Adresse</label>
                    <input type="text" class="form-control form-control-sm etablissement-adresse" name="etablissements[{index}][adresse]" placeholder="N°123, Avenue de l'école">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Site web</label>
                    <input type="url" class="form-control form-control-sm etablissement-site" name="etablissements[{index}][site_web]" placeholder="https://www.ecole.cd">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label required-field">Plan choisi</label>
                    <select class="form-select form-select-sm etablissement-plan" name="etablissements[{index}][plan_id]" required onchange="updateRecap()">
                        <option value="">-- Sélectionner --</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" {{ isset($selectedPlanId) && $selectedPlanId == $plan->id ? 'selected' : '' }}>
                                {{ $plan->nom_plan }} ({{ number_format($plan->prix_mensuel, 0, ',', ' ') }} {{ $plan->devise?->code ?? 'CDF' }}/mois)
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Mode de paiement</label>
                    <select class="form-select form-select-sm etablissement-mode" name="etablissements[{index}][mode_paiement]">
                        <option value="mensuel">Mensuel</option>
                        <option value="annuel">Annuel</option>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">N° d'agrément</label>
                    <input type="text" class="form-control form-control-sm etablissement-agrement" name="etablissements[{index}][numero_agrement]" placeholder="MINESU/AGR/2024/123">
                </div>
            </div>
        </div>
    </div>
</template>

@push('styles')
<style>
    .required-field::after {
        content: " *";
        color: #dc3545;
    }
    
    .nav-tabs .nav-link {
        color: #6c757d;
        font-weight: 500;
        padding: 0.75rem 1.5rem;
    }
    
    .nav-tabs .nav-link.active {
        color: #007bff;
        font-weight: 600;
    }
    
    .etablissement-card {
        transition: all 0.3s ease;
    }
    
    .etablissement-card:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .badge-info {
        background-color: #17a2b8;
        color: white;
    }
    
    .border-danger {
        border: 2px solid #dc3545 !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // ===== INITIALISATION =====
    let etablissementCount = 0;
    let currentTab = 0;
    const tabs = ['soumetteur', 'etablissements', 'recap'];
    
    document.addEventListener('DOMContentLoaded', function() {
        updateEtablissementCount();
        
        // Bouton d'ajout d'établissement
        document.getElementById('addEtablissementBtn')?.addEventListener('click', addEtablissement);
        
        // Délégation d'événement pour les boutons de suppression
        document.getElementById('etablissements-container').addEventListener('click', function(e) {
            if (e.target.closest('.remove-etablissement-btn')) {
                const card = e.target.closest('.etablissement-card');
                removeEtablissement(card);
            }
        });
        
        // Si un plan est pré-sélectionné dans l'URL, on peut ajouter une ligne par défaut
        @if(isset($selectedPlanId) && $selectedPlanId)
            // Optionnel: Ajouter une ligne automatiquement avec le plan pré-sélectionné
            // addEtablissement();
        @endif
    });

    // ===== GESTION DES ÉTABLISSEMENTS =====
    function addEtablissement() {
        const container = document.getElementById('etablissements-container');
        const template = document.getElementById('etablissement-template');
        const clone = template.content.cloneNode(true);
        
        const id = Date.now() + Math.floor(Math.random() * 1000);
        const index = etablissementCount;
        
        // Remplacer les placeholders
        const card = clone.querySelector('.etablissement-card');
        card.id = `etablissement-${id}`;
        card.querySelector('.etablissement-numero').textContent = index + 1;
        
        // Remplacer les attributs name
        clone.querySelectorAll('[name*="{index}"]').forEach(el => {
            el.name = el.name.replace('{index}', index);
        });
        
        clone.querySelector('.etablissement-index').value = id;
        
        container.appendChild(clone);
        etablissementCount++;
        
        document.getElementById('noEtablissementMessage').style.display = 'none';
        updateEtablissementCount();
        updateRecap();
    }

    function removeEtablissement(card) {
        Swal.fire({
            title: 'Supprimer ?',
            text: 'Cet établissement sera retiré de votre demande',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Supprimer'
        }).then(result => {
            if (result.isConfirmed) {
                card.remove();
                etablissementCount--;
                
                // Réindexer les établissements restants
                document.querySelectorAll('.etablissement-card').forEach((card, idx) => {
                    card.querySelector('.etablissement-numero').textContent = idx + 1;
                });
                
                updateEtablissementCount();
                updateRecap();
                
                if (etablissementCount === 0) {
                    document.getElementById('noEtablissementMessage').style.display = 'block';
                }
            }
        });
    }

    // ===== NAVIGATION ENTRE ONGLETS =====
    function changeTab(direction) {
        const newTab = currentTab + direction;
        if (newTab < 0 || newTab >= tabs.length) return;
        
        // Activer le nouvel onglet avec jQuery (Bootstrap 4)
        const tabId = tabs[newTab];
        $(`#myTab a[href="#${tabId}"]`).tab('show');
        
        currentTab = newTab;
        updateNavButtons();
    }

    function updateNavButtons() {
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');
        
        prevBtn.disabled = currentTab === 0;
        
        if (currentTab === tabs.length - 1) {
            nextBtn.classList.add('d-none');
            submitBtn.classList.remove('d-none');
        } else {
            nextBtn.classList.remove('d-none');
            submitBtn.classList.add('d-none');
        }
    }

    // ===== RÉCAPITULATIF =====
    function updateRecap() {
        const recap = document.getElementById('recap-content');
        const etablissements = document.querySelectorAll('.etablissement-card');
        
        if (etablissements.length === 0) {
            recap.innerHTML = `
                <div class="text-center text-muted py-4">
                    <i class="fas fa-arrow-left me-2"></i>
                    Ajoutez des établissements pour voir le récapitulatif
                </div>
            `;
            return;
        }
        
        let html = '<div class="table-responsive"><table class="table table-sm">';
        html += '<thead><tr><th>Établissement</th><th>Plan</th><th>Prix</th></tr></thead><tbody>';
        
        let totalMensuel = 0;
        
        etablissements.forEach(card => {
            const nom = card.querySelector('.etablissement-nom').value || 'Non renseigné';
            const planSelect = card.querySelector('.etablissement-plan');
            const planText = planSelect.options[planSelect.selectedIndex]?.text || 'Non sélectionné';
            
            // Extraire le prix du texte du plan
            const prixMatch = planText.match(/([\d\s]+)\s+(CDF|FC)/);
            const prix = prixMatch ? parseInt(prixMatch[1].replace(/\s/g, '')) : 0;
            totalMensuel += prix;
            
            html += `<tr>
                <td>${nom}</td>
                <td>${planText}</td>
                <td>${prix.toLocaleString()} FC</td>
            </tr>`;
        });
        
        html += `</tbody></table></div>`;
        html += `<div class="alert alert-info mt-3">
            <strong>Total mensuel estimé :</strong> ${totalMensuel.toLocaleString()} FC
        </div>`;
        
        recap.innerHTML = html;
    }

    // ===== METTRE À JOUR LE COMPTEUR =====
    function updateEtablissementCount() {
        document.getElementById('etablissements-count').textContent = etablissementCount;
    }

    // ===== VALIDATION DU FORMULAIRE =====
    function validateForm() {
        // Vérifier les infos du soumetteur
        const nomContact = document.querySelector('input[name="nom_contact"]');
        const emailContact = document.querySelector('input[name="email_contact"]');
        const telContact = document.querySelector('input[name="telephone_contact"]');
        
        if (!nomContact.value.trim()) {
            Swal.fire({ icon: 'warning', title: 'Champ requis', text: 'Votre nom est requis' });
            $('#soumetteur-tab').tab('show');
            currentTab = 0;
            updateNavButtons();
            nomContact.focus();
            return false;
        }
        
        if (!emailContact.value.trim()) {
            Swal.fire({ icon: 'warning', title: 'Champ requis', text: 'Votre email est requis' });
            $('#soumetteur-tab').tab('show');
            currentTab = 0;
            updateNavButtons();
            emailContact.focus();
            return false;
        }
        
        if (!telContact.value.trim()) {
            Swal.fire({ icon: 'warning', title: 'Champ requis', text: 'Votre téléphone est requis' });
            $('#soumetteur-tab').tab('show');
            currentTab = 0;
            updateNavButtons();
            telContact.focus();
            return false;
        }
        
        // Vérifier les établissements
        if (etablissementCount === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Aucun établissement',
                text: 'Ajoutez au moins un établissement à votre demande'
            });
            $('#etablissements-tab').tab('show');
            currentTab = 1;
            updateNavButtons();
            return false;
        }
        
        let validEtablissements = true;
        document.querySelectorAll('.etablissement-card').forEach(card => {
            const nom = card.querySelector('.etablissement-nom').value.trim();
            const email = card.querySelector('.etablissement-email').value.trim();
            const tel = card.querySelector('.etablissement-telephone').value.trim();
            const plan = card.querySelector('.etablissement-plan').value;
            
            if (!nom || !email || !tel || !plan) {
                validEtablissements = false;
                card.classList.add('border-danger');
            } else {
                card.classList.remove('border-danger');
            }
        });
        
        if (!validEtablissements) {
            Swal.fire({
                icon: 'warning',
                title: 'Informations incomplètes',
                text: 'Vérifiez que tous les établissements ont un nom, email, téléphone et plan sélectionné'
            });
            $('#etablissements-tab').tab('show');
            currentTab = 1;
            updateNavButtons();
            return false;
        }
        
        // Vérifier les conditions
        if (!document.getElementById('conditions').checked) {
            Swal.fire({
                icon: 'warning',
                title: 'Conditions requises',
                text: 'Veuillez accepter les conditions'
            });
            $('#recap-tab').tab('show');
            currentTab = 2;
            updateNavButtons();
            return false;
        }
        
        return true;
    }

    // ===== SOUMISSION =====
    function submitInscriptionsForm() {
        if (!validateForm()) return;
        
        Swal.fire({
            title: 'Soumission en cours...',
            text: 'Veuillez patienter',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });
        
        const form = document.getElementById('multipleInscriptionsForm');
        const formData = new FormData(form);
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Demande soumise !',
                    text: data.message || 'Votre demande a été soumise avec succès',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = data.redirect_url;
                });
            } else {
                let errorMessage = data.message || 'Une erreur est survenue';
                if (data.errors) {
                    errorMessage = '<ul>' + Object.values(data.errors).flat().map(e => `<li>${e}</li>`).join('') + '</ul>';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    html: errorMessage
                });
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            Swal.fire({
                icon: 'error',
                title: 'Erreur technique',
                text: 'Une erreur est survenue. Veuillez réessayer.'
            });
        });
    }

    // Initialiser la navigation
    $('#myTab a').on('click', function(e) {
        e.preventDefault();
        const target = $(this).attr('href').replace('#', '');
        currentTab = tabs.indexOf(target);
        updateNavButtons();
    });
</script>
@endpush