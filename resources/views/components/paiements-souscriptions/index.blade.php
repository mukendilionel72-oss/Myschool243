@extends('base')

@section('title')
    Paiement de l'abonnement - {{ config('app.name') }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Paiement de l'abonnement</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.paiement-abonnement.index') }}">Mes souscriptions</a></li>
                        <li class="breadcrumb-item active">Paiement</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex d-md-none">
                            <a href="javascript:void(0)" class="page-header-right-close-toggle">
                                <i class="feather-arrow-left me-2"></i>
                                <span>Retour</span>
                            </a>
                        </div>
                    </div>
                    <div class="d-md-none d-flex align-items-center">
                        <a href="javascript:void(0)" class="page-header-right-open-toggle">
                            <i class="feather-align-right fs-20"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- [ page-header ] end -->

            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row">
                    <!-- Informations de la souscription -->
                    <div class="col-lg-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">Récapitulatif</h5>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-4">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle mx-auto mb-3">
                                        <i class="feather-credit-card fs-32"></i>
                                    </div>
                                    <h4 id="planActuelNom">{{ $souscription->plan->nom_plan ?? 'Plan' }}</h4>
                                    <p class="text-muted">
                                        @if($souscription->etablissement)
                                            {{ $souscription->etablissement->nom }}
                                        @else
                                            Établissement non trouvé
                                        @endif
                                    </p>
                                </div>

                                <div class="border-top pt-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>N° Souscription :</span>
                                        <span class="fw-bold">{{ $souscription->numero_souscription }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Date début :</span>
                                        <span>{{ \Carbon\Carbon::parse($souscription->date_debut)->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Date fin actuelle :</span>
                                        <span class="{{ $souscription->estExpiree() ? 'text-danger' : '' }}">
                                            {{ \Carbon\Carbon::parse($souscription->date_fin)->format('d/m/Y') }}
                                            @if($souscription->estExpiree())
                                                <span class="badge bg-danger ms-1">Expiré</span>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Prix mensuel :</span>
                                        <span class="fw-bold text-primary" id="prixMensuelActuel">
                                            {{ number_format($souscription->montant_souscrit, 0, ',', ' ') }}
                                            {{ $souscription->devise->code }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Statut :</span>
                                        <span class="badge bg-soft-{{ $souscription->getStatutColorAttribute() }} text-{{ $souscription->getStatutColorAttribute() }}">
                                            {{ $souscription->getStatutLibelleAttribute() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Options de paiement -->
                    <div class="col-lg-8 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">Choisissez votre formule</h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Aide">
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-info" id="helpBtn">
                                                <i class="feather-help-circle"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Alert pour les comptes expirés -->
                                @if($souscription->estExpiree())
                                    <div class="alert alert-danger mb-4">
                                        <i class="feather-alert-triangle me-2"></i>
                                        <strong>Votre abonnement a expiré !</strong> Effectuez un paiement pour réactiver immédiatement votre compte.
                                    </div>
                                @endif

                                <!-- Formulaires de paiement -->
                                <form id="paymentForm" method="POST" action="{{ route('admin.paiement-abonnement.initier') }}">
                                    @csrf
                                    <input type="hidden" name="souscription_id" value="{{ $souscription->id }}">
                                    <input type="hidden" name="montant" id="montantInput" value="{{ $optionsPaiement['mensuel']['montant'] }}">
                                    <input type="hidden" name="changer_plan" id="changerPlanInput" value="0">
                                    <input type="hidden" name="nouveau_plan_id" id="nouveauPlanIdInput" value="">
                                    <input type="hidden" name="mode_paiement" id="mode_paiement" value="mobile_money">
                                    <input type="hidden" name="operateur" id="operateurInput" value="">

                                    <div class="row g-4">
                                        @foreach($optionsPaiement as $key => $option)
                                            <div class="col-md-6">
                                                <div class="payment-option-card" data-duree="{{ $key }}" data-montant="{{ $option['montant'] }}" data-mois="{{ $option['mois'] }}">
                                                    <div class="card h-100 {{ $key == 'mensuel' ? 'border-primary' : '' }}">
                                                        <div class="card-body">
                                                            <div class="d-flex justify-content-between align-items-start">
                                                                <div>
                                                                    <h5 class="mb-1">{{ $option['label'] }}</h5>
                                                                    <div class="mb-2">
                                                                        <span class="fs-3 fw-bold text-primary formule-montant">
                                                                            {{ number_format($option['montant'], 0, ',', ' ') }}
                                                                        </span>
                                                                        <small class="text-muted">{{ $souscription->devise->code }}</small>
                                                                    </div>
                                                                    <small class="text-muted">{{ $option['mois'] }} mois d'abonnement</small>
                                                                </div>
                                                                <div class="text-end">
                                                                    @if(isset($option['badge']))
                                                                        <span class="badge bg-soft-success text-success">
                                                                            {{ $option['badge'] }}
                                                                        </span>
                                                                    @endif
                                                                    @if(isset($option['economie']) && $option['economie'] > 0)
                                                                        <div class="mt-1">
                                                                            <span class="badge bg-soft-warning text-warning">
                                                                                -{{ $option['economie'] }}%
                                                                            </span>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="mt-3">
                                                                <div class="form-check">
                                                                    <input class="form-check-input duree-radio" type="radio" 
                                                                           name="duree" value="{{ $key }}" 
                                                                           id="duree_{{ $key }}"
                                                                           {{ $key == 'mensuel' ? 'checked' : '' }}>
                                                                    <label class="form-check-label" for="duree_{{ $key }}">
                                                                        Choisir cette formule
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Option changement de plan -->
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <div class="card bg-light">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <div>
                                                            <i class="feather-refresh-cw text-primary me-2"></i>
                                                            <strong>Changer de plan ?</strong>
                                                            <p class="text-muted small mb-0">Passer à un plan supérieur ou inférieur</p>
                                                        </div>
                                                        <div>
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" id="changerPlanSwitch" style="width: 50px; height: 25px;">
                                                                <label class="form-check-label ms-2" for="changerPlanSwitch">Activer</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Sélection du nouveau plan (caché par défaut) -->
                                    <div id="changerPlanSection" style="display: none;">
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <label class="form-label fw-bold">Nouveau plan <span class="text-danger">*</span></label>
                                                <select id="nouveauPlanSelect" class="form-select">
                                                    <option value="">Sélectionnez un plan</option>
                                                    @foreach($plans ?? [] as $plan)
                                                        <option value="{{ $plan->id }}" 
                                                                data-nom="{{ $plan->nom_plan }}"
                                                                data-prix="{{ $plan->prix_mensuel }}"
                                                                data-devise="{{ $plan->devise->code ?? $souscription->devise->code }}">
                                                            {{ $plan->nom_plan }} - {{ number_format($plan->prix_mensuel, 0, ',', ' ') }} {{ $plan->devise->code ?? $souscription->devise->code }}/mois
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="text-muted mt-1 d-block">
                                                    <i class="feather-info me-1"></i>
                                                    Le changement de plan prendra effet immédiatement après paiement.
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <div class="alert alert-warning">
                                                    <i class="feather-alert-triangle me-2"></i>
                                                    <strong>Attention :</strong> En changeant de plan, votre prochaine facture sera basée sur le nouveau tarif.
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ========================================== -->
                                    <!-- OPÉRATEURS MOBILE MONEY - CARTES DYNAMIQUES -->
                                    <!-- ========================================== -->
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <label class="form-label fw-bold">Choisissez votre opérateur</label>
                                            <div id="operatorsContainer" class="row g-3 mt-2">
                                                <div class="col-12 text-center py-3">
                                                    <div class="spinner-border text-primary"></div>
                                                    <p class="text-muted mt-2">Chargement des opérateurs...</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Champs pour le numéro de téléphone -->
                                    <div class="row mt-4" id="phoneField" style="display: none;">
                                        <div class="col-12">
                                            <label class="form-label">Numéro de téléphone <span class="text-danger">*</span></label>
                                            <input type="tel" name="telephone" class="form-control" id="telephoneInput" placeholder="243 XX XXX XXXX">
                                            <small class="text-muted">Format: 243 82 11 22 333</small>
                                        </div>
                                    </div>

                                    <!-- Résumé du paiement -->
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <div class="card bg-light">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <h6 class="mb-0">Total à payer</h6>
                                                            <small class="text-muted">TTC</small>
                                                        </div>
                                                        <div>
                                                            <span class="fs-2 fw-bold text-primary" id="montantTotal">
                                                                {{ number_format($optionsPaiement['mensuel']['montant'], 0, ',', ' ') }}
                                                            </span>
                                                            <span class="text-muted" id="totalDevise">{{ $souscription->devise->code }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <button type="button" class="btn btn-primary btn-lg w-100" id="btnPayer" disabled>
                                                <i class="feather-credit-card me-2"></i>
                                                Procéder au paiement
                                            </button>
                                            <a href="{{ route('admin.paiement-abonnement.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                                                <i class="feather-arrow-left me-2"></i>
                                                Retour à la liste
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->

            <!-- [ Footer ] start -->
            @include('Home/container/Footer-page')
            <!-- [ Footer ] end -->

            <!-- [Theme Customizer] start -->
            @include('Home/container/Theme-Customizer')
            <!-- [Theme Customizer] end -->
        </div>
    </main>

    <!-- Modal Aide -->
    <div class="modal fade" id="helpModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Aide au paiement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>Comment effectuer le paiement ?</h6>
                    <ol>
                        <li>Sélectionnez la formule qui vous convient (1, 3, 6 ou 12 mois)</li>
                        <li>Optionnel : activez "Changer de plan" pour passer à un autre forfait</li>
                        <li>Sélectionnez votre opérateur Mobile Money</li>
                        <li>Entrez votre numéro de téléphone</li>
                        <li>Cliquez sur "Procéder au paiement"</li>
                        <li>Confirmez le paiement sur votre téléphone</li>
                        <li>Votre abonnement sera prolongé automatiquement</li>
                    </ol>
                    <hr>
                    <h6>En cas de problème</h6>
                    <p>Contactez notre support : <strong>{{ config('mail.from.address') }}</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation Mobile Money -->
    <div class="modal fade" id="mobileMoneyModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header bg-white border-bottom-0 pt-3 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-center" id="modalPaymentContent">
                    <div class="py-3">
                        <div class="spinner-border text-primary" style="width: 2rem; height: 2rem;"></div>
                        <h6 class="mt-2 mb-0">Initialisation...</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .payment-option-card {
        cursor: pointer;
        transition: transform 0.2s;
    }
    .payment-option-card:hover {
        transform: translateY(-5px);
    }
    .payment-option-card .card {
        transition: all 0.2s;
        cursor: pointer;
    }
    .payment-option-card.selected .card {
        border: 2px solid #3454d1;
        box-shadow: 0 5px 15px rgba(52, 84, 209, 0.2);
    }
    
    .operator-card {
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 1rem;
        text-align: center;
        background: white;
    }
    .operator-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-color: #3454d1;
    }
    .operator-card.selected {
        border: 2px solid #3454d1;
        background-color: rgba(52, 84, 209, 0.05);
    }
    .operator-logo {
        width: 60px;
        height: 60px;
        object-fit: contain;
        margin: 0 auto 0.5rem auto;
    }
    .operator-name {
        font-weight: 600;
        margin-bottom: 0;
    }
    
    .modal-sm {
        max-width: 320px;
    }
    .modal-content {
        border-radius: 20px;
        background-color: #f8f9fa;
    }
    .timer-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
    .timer-number {
        font-size: 1.2rem;
        font-weight: bold;
        color: #495057;
    }
    .info-box {
        background: #f1f3f5;
        border-radius: 12px;
        padding: 0.75rem;
        margin: 0.75rem 0;
    }
    .btn-outline-secondary {
        border-color: #dee2e6;
        color: #6c757d;
    }
    .btn-outline-secondary:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
        color: #495057;
    }
    .btn-primary {
        background-color: #3454d1;
        border-color: #3454d1;
    }
    
    @media (max-width: 768px) {
        .operator-logo {
            width: 45px;
            height: 45px;
        }
        .operator-name {
            font-size: 0.8rem;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('[data-bs-toggle="tooltip"]').tooltip();

    let operatorsList = [];
    let operatorsLoaded = false;
    let selectedOperatorId = null;
    let selectedOperatorName = null;
    let selectedOperatorLogo = null;

    // ============================================
    // CHARGEMENT DES OPÉRATEURS DEPUIS L'API PAWAPAY
    // ============================================
    function loadOperators() {
        const operatorsContainer = $('#operatorsContainer');
        
        operatorsContainer.html('<div class="col-12 text-center py-3"><div class="spinner-border text-primary"></div><p class="text-muted mt-2">Chargement des opérateurs...</p></div>');
        
        $.ajax({
            url: '/pawapay/operators',
            method: 'GET',
            data: { country: 'COD' },
            timeout: 15000,
            success: function(response) {
                console.log('Opérateurs reçus:', response);
                
                if (response.success && response.operators && response.operators.length > 0) {
                    operatorsList = response.operators;
                    operatorsLoaded = true;
                    
                    let html = '';
                    response.operators.forEach(function(op) {
                        html += `
                            <div class="col-md-4">
                                <div class="operator-card" data-id="${op.id}" data-name="${op.name}" data-logo="${op.logo || ''}">
                                    ${op.logo ? `<img src="${op.logo}" class="operator-logo" alt="${op.name}">` : '<i class="feather-smartphone fs-40 text-secondary mb-2 d-block"></i>'}
                                    <p class="operator-name">${op.name}</p>
                                </div>
                            </div>
                        `;
                    });
                    operatorsContainer.html(html);
                    
                    // Gestion du clic sur une carte opérateur
                    $('.operator-card').on('click', function() {
                        $('.operator-card').removeClass('selected');
                        $(this).addClass('selected');
                        
                        selectedOperatorId = $(this).data('id');
                        selectedOperatorName = $(this).data('name');
                        selectedOperatorLogo = $(this).data('logo');
                        
                        $('#operateurInput').val(selectedOperatorId);
                        $('#phoneField').slideDown();
                        $('#btnPayer').prop('disabled', false);
                    });
                } else {
                    operatorsContainer.html('<div class="col-12 text-center py-3 text-danger">Aucun opérateur disponible</div>');
                }
            },
            error: function(xhr) {
                console.error('Erreur chargement opérateurs:', xhr);
                operatorsContainer.html('<div class="col-12 text-center py-3 text-danger">Erreur de chargement des opérateurs</div>');
            }
        });
    }
    
    loadOperators();

    let prixMensuelActuel = {{ $souscription->montant_souscrit }};
    let deviseCode = '{{ $souscription->devise->code }}';
    let changerPlanActif = false;
    let nouveauPrixMensuel = prixMensuelActuel;
    let modalCheckInterval = null;
    let modalTimerInterval = null;
    let modalTimeLeft = 300;
    
    function calculerMontantTotal(duree, prixMensuel) {
        const mois = { 'mensuel': 1, 'trimestriel': 3, 'semestriel': 6, 'annuel': 12 };
        return prixMensuel * mois[duree];
    }
    
    function mettreAJourMontants() {
        const duree = $('input[name="duree"]:checked').val();
        const montantTotal = calculerMontantTotal(duree, nouveauPrixMensuel);
        
        $('#montantInput').val(montantTotal);
        $('#montantTotal').text(new Intl.NumberFormat('fr-FR').format(montantTotal));
        
        $('.payment-option-card').each(function() {
            const cardDuree = $(this).data('duree');
            const nouveauMontant = nouveauPrixMensuel * (mois[cardDuree] || 1);
            $(this).find('.formule-montant').text(new Intl.NumberFormat('fr-FR').format(nouveauMontant));
        });
        
        $('#prixMensuelActuel').html(new Intl.NumberFormat('fr-FR').format(nouveauPrixMensuel) + ' ' + deviseCode);
        
        if (changerPlanActif) {
            const nouveauPlanNom = $('#nouveauPlanSelect option:selected').data('nom');
            if (nouveauPlanNom) $('#planActuelNom').text(nouveauPlanNom);
        } else {
            $('#planActuelNom').text('{{ $souscription->plan->nom_plan ?? 'Plan' }}');
        }
    }
    
    function showPaymentModal(reference, montant, telephone, operateurId, operatorName, operatorLogo) {
        const modalContent = `
            <div class="text-center mb-2">
                <div class="spinner-border text-primary" style="width: 1.5rem; height: 1.5rem;"></div>
                <p class="small text-muted mt-2 mb-0">En attente de confirmation</p>
            </div>
            
            <div class="info-box">
                <div class="d-flex justify-content-around text-center align-items-center">
                    <div>
                        ${operatorLogo ? `<img src="${operatorLogo}" style="width: 40px; height: 40px; object-fit: contain; border-radius: 8px;" class="mb-1">` : '<i class="feather-smartphone fs-4 text-secondary mb-1"></i>'}
                        <p class="small mb-0 text-secondary fw-bold">${operatorName}</p>
                    </div>
                    <div>
                        <i class="feather-phone-call fs-4 text-secondary mb-1"></i>
                        <p class="small mb-0 text-secondary">${telephone}</p>
                    </div>
                    <div>
                        <i class="feather-dollar-sign fs-4 text-secondary mb-1"></i>
                        <p class="small mb-0 text-secondary">${new Intl.NumberFormat('fr-FR').format(montant)}</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-2">
                <div class="timer-circle mx-auto">
                    <span class="timer-number" id="modalTimer">05:00</span>
                </div>
                <p class="small text-muted mt-1 mb-0">Temps restant</p>
            </div>
            
            <div class="d-flex gap-2 justify-content-center mt-3">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="cancelPaymentBtn">
                    <i class="feather-x me-1"></i>Annuler
                </button>
                <button type="button" class="btn btn-sm btn-primary" id="checkStatusBtn">
                    <i class="feather-refresh-cw me-1"></i>Vérifier
                </button>
            </div>
            
            <div id="modalErrorMessage" class="alert alert-danger alert-sm mt-3" style="display: none;">
                <i class="feather-alert-triangle me-1"></i>
                <span id="modalErrorText"></span>
            </div>
        `;
        
        $('#modalPaymentContent').html(modalContent);
        $('#mobileMoneyModal').modal('show');
        
        modalTimeLeft = 300;
        if (modalTimerInterval) clearInterval(modalTimerInterval);
        modalTimerInterval = setInterval(updateModalTimer, 1000);
        
        if (modalCheckInterval) clearInterval(modalCheckInterval);
        modalCheckInterval = setInterval(() => checkPaymentStatus(reference), 3000);
        
        $(document).off('click', '#checkStatusBtn').on('click', '#checkStatusBtn', function() {
            checkPaymentStatus(reference);
        });
        
        $(document).off('click', '#cancelPaymentBtn').on('click', '#cancelPaymentBtn', function() {
            clearIntervals();
            $('#mobileMoneyModal').modal('hide');
            Swal.fire({ icon: 'info', title: 'Annulé', text: 'Paiement annulé', toast: true, timer: 2000 });
        });
        
        $('#mobileMoneyModal').off('hidden.bs.modal').on('hidden.bs.modal', function() {
            clearIntervals();
        });
        
        function updateModalTimer() {
            if (modalTimeLeft <= 0) {
                clearIntervals();
                $('#modalErrorMessage').show().find('#modalErrorText').text('Délai expiré. Veuillez recommencer.');
                Swal.fire({ icon: 'error', title: 'Temps écoulé', text: 'Le délai de paiement a expiré.' });
                setTimeout(() => $('#mobileMoneyModal').modal('hide'), 2000);
                return;
            }
            const minutes = Math.floor(modalTimeLeft / 60);
            const secs = modalTimeLeft % 60;
            $('#modalTimer').text(`${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`);
            modalTimeLeft--;
        }
        
        function checkPaymentStatus(reference) {
            fetch(`/pawapay/status/${reference}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const status = data.data?.status || data.status;
                        if (status === 'success' || status === 'SUCCESS' || status === 'COMPLETED') {
                            clearIntervals();
                            $('#modalPaymentContent').html(`
                                <div class="text-center py-2">
                                    <i class="feather-check-circle fs-3 text-success"></i>
                                    <h6 class="mt-2 mb-0 text-success">Paiement confirmé !</h6>
                                    <p class="small text-muted mt-1">Redirection...</p>
                                </div>
                            `);
                            setTimeout(() => {
                                $('#mobileMoneyModal').modal('hide');
                                window.location.href = '{{ route('admin.paiement-abonnement.historique') }}';
                            }, 1500);
                        } else if (status === 'failed' || status === 'FAILED' || status === 'EXPIRED' || status === 'CANCELLED') {
                            clearIntervals();
                            $('#modalErrorMessage').show().find('#modalErrorText').text('Le paiement a échoué. Veuillez réessayer.');
                        }
                    }
                })
                .catch(error => console.error('Erreur:', error));
        }
        
        function clearIntervals() {
            if (modalTimerInterval) clearInterval(modalTimerInterval);
            if (modalCheckInterval) clearInterval(modalCheckInterval);
        }
    }
    
    $('.payment-option-card').on('click', function() {
        $('.payment-option-card').removeClass('selected');
        $(this).addClass('selected');
        const duree = $(this).data('duree');
        $(`#duree_${duree}`).prop('checked', true);
        mettreAJourMontants();
    });
    
    $('#changerPlanSwitch').on('change', function() {
        if ($(this).is(':checked')) {
            changerPlanActif = true;
            $('#changerPlanSection').slideDown();
            $('#changerPlanInput').val('1');
        } else {
            changerPlanActif = false;
            $('#changerPlanSection').slideUp();
            $('#changerPlanInput').val('0');
            $('#nouveauPlanIdInput').val('');
            $('#nouveauPlanSelect').val('');
            nouveauPrixMensuel = prixMensuelActuel;
            mettreAJourMontants();
        }
    });
    
    $('#nouveauPlanSelect').on('change', function() {
        const selectedOption = $(this).find(':selected');
        const nouveauPrix = selectedOption.data('prix');
        const nouveauPlanId = $(this).val();
        
        if (nouveauPlanId && nouveauPrix) {
            nouveauPrixMensuel = nouveauPrix;
            $('#nouveauPlanIdInput').val(nouveauPlanId);
            mettreAJourMontants();
        } else {
            nouveauPrixMensuel = prixMensuelActuel;
            $('#nouveauPlanIdInput').val('');
            mettreAJourMontants();
        }
    });
    
    $('#btnPayer').on('click', function(e) {
        e.preventDefault();
        
        if (!selectedOperatorId) {
            Swal.fire({ icon: 'warning', title: 'Opérateur requis', text: 'Veuillez sélectionner un opérateur Mobile Money' });
            return;
        }
        
        const telephone = $('#telephoneInput').val();
        if (!telephone) {
            Swal.fire({ icon: 'warning', title: 'Numéro requis', text: 'Veuillez entrer votre numéro de téléphone' });
            return;
        }
        
        if (changerPlanActif && !$('#nouveauPlanSelect').val()) {
            Swal.fire({ icon: 'warning', title: 'Nouveau plan requis', text: 'Veuillez sélectionner un nouveau plan' });
            return;
        }
        
        const montant = $('#montantInput').val();
        const duree = $('input[name="duree"]:checked').val();
        const dureeLabel = $('input[name="duree"]:checked').closest('.payment-option-card').find('h5').text();
        
        let message = `Montant: ${new Intl.NumberFormat('fr-FR').format(montant)} ${deviseCode}<br>Durée: ${dureeLabel}<br>Opérateur: ${selectedOperatorName}<br>Téléphone: ${telephone}`;
        if (changerPlanActif) {
            const nouveauPlanNom = $('#nouveauPlanSelect option:selected').data('nom');
            message += `<br><span class="text-warning">Changement de plan vers: ${nouveauPlanNom}</span>`;
        }
        
        Swal.fire({
            icon: 'question',
            title: 'Confirmez-vous ce paiement ?',
            html: message,
            showCancelButton: true,
            confirmButtonText: 'Oui, payer',
            confirmButtonColor: '#28a745'
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = $('#paymentForm').serialize();
                $('#btnPayer').html('<i class="feather-loader me-2"></i> Traitement...').prop('disabled', true);
                
                $.ajax({
                    url: $('#paymentForm').attr('action'),
                    method: 'POST',
                    data: formData,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.redirect) {
                            const parts = response.redirect.split('/');
                            const reference = parts[parts.length - 4];
                            const montant = parts[parts.length - 3];
                            const telephone = parts[parts.length - 2];
                            const operateurId = parts[parts.length - 1];
                            showPaymentModal(reference, montant, telephone, operateurId, selectedOperatorName, selectedOperatorLogo);
                        } else if (response.reference) {
                            showPaymentModal(response.reference, $('#montantInput').val(), $('#telephoneInput').val(), selectedOperatorId, selectedOperatorName, selectedOperatorLogo);
                        }
                        $('#btnPayer').html('<i class="feather-credit-card me-2"></i> Procéder au paiement').prop('disabled', false);
                    },
                    error: function(xhr) {
                        let errorMsg = 'Erreur lors de l\'initialisation du paiement';
                        if (xhr.responseJSON && xhr.responseJSON.message) errorMsg = xhr.responseJSON.message;
                        Swal.fire({ icon: 'error', title: 'Erreur', text: errorMsg });
                        $('#btnPayer').html('<i class="feather-credit-card me-2"></i> Procéder au paiement').prop('disabled', false);
                    }
                });
            }
        });
    });
    
    $('#helpBtn').on('click', function() {
        new bootstrap.Modal(document.getElementById('helpModal')).show();
    });
    
    $('.payment-option-card:first').click();
    mettreAJourMontants();
});
</script>
@endpush