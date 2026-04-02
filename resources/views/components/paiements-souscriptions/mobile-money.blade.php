@extends('base')

@section('title')
    Confirmation Mobile Money - SchoolApp RDC
@endsection

@section('styles')
    <style>
        .timer-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem auto;
        }
        
        .timer-number {
            font-size: 2rem;
            font-weight: bold;
            color: white;
        }
        
        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #3454d1;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .payment-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 2rem;
            color: white;
        }
        
        .operator-logo {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem auto;
        }
        
        .operator-logo i {
            font-size: 2rem;
        }
        
        .operator-mpesa { color: #4caf50; }
        .operator-airtel { color: #ff9800; }
        .operator-orange { color: #f44336; }
        
        .fs-32 { font-size: 32px; }
        .fs-60 { font-size: 60px; }
    </style>
@endsection

@section('content')
    @php
        // ✅ S'assurer que les variables existent avec des valeurs par défaut
        $operateur = $operateur ?? 'mpesa';
        $telephone = $telephone ?? '';
        $montant = $montant ?? 0;
        $reference = $reference ?? '';
    @endphp
    
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Confirmation du paiement Mobile Money</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.paiement-abonnement.index') }}">Mes souscriptions</a></li>
                        <li class="breadcrumb-item active">Confirmation</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <a href="{{ route('admin.paiement-abonnement.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="feather-arrow-left me-1"></i> Retour
                    </a>
                </div>
            </div>
            <!-- [ page-header ] end -->

            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card stretch stretch-full">
                            <div class="card-body p-4">
                                
                                <!-- Statut de paiement -->
                                <div class="text-center mb-4" id="statusContainer">
                                    <div class="spinner" id="spinner"></div>
                                    <div id="statusIcon" style="display: none;">
                                        <i class="feather-check-circle fs-60 text-success"></i>
                                    </div>
                                    <h4 class="mt-3" id="statusTitle">En attente de confirmation</h4>
                                    <p class="text-muted" id="statusMessage">
                                        Veuillez vérifier votre téléphone et confirmer le paiement
                                    </p>
                                </div>

                                <!-- Timer -->
                                <div class="text-center mb-4">
                                    <div class="timer-circle">
                                        <span class="timer-number" id="timer">05:00</span>
                                    </div>
                                    <p class="text-muted small">Temps restant pour confirmer le paiement</p>
                                </div>

                                <!-- Informations de paiement -->
                                <div class="payment-card mb-4">
                                    <div class="row text-center">
                                        <div class="col-4">
                                            <div class="operator-logo mx-auto">
                                                @php
                                                    $operatorIcon = match($operateur) {
                                                        'mpesa' => 'fa fa-mobile-alt',
                                                        'airtel' => 'fa fa-wifi',
                                                        'orange' => 'fa fa-phone',
                                                        default => 'feather-smartphone'
                                                    };
                                                    $operatorColor = match($operateur) {
                                                        'mpesa' => 'operator-mpesa',
                                                        'airtel' => 'operator-airtel',
                                                        'orange' => 'operator-orange',
                                                        default => ''
                                                    };
                                                @endphp
                                                <i class="{{ $operatorIcon }} {{ $operatorColor }}" style="font-size: 2rem;"></i>
                                            </div>
                                            <p class="small mb-0">Opérateur</p>
                                            <strong>{{ strtoupper($operateur) }}</strong>
                                        </div>
                                        <div class="col-4">
                                            <i class="feather-phone-call fs-32 mb-2"></i>
                                            <p class="small mb-0">Numéro</p>
                                            <strong>{{ $telephone }}</strong>
                                        </div>
                                        <div class="col-4">
                                            <i class="feather-dollar-sign fs-32 mb-2"></i>
                                            <p class="small mb-0">Montant</p>
                                            <strong>{{ number_format($montant, 0, ',', ' ') }} CDF</strong>
                                        </div>
                                    </div>
                                </div>

                                <!-- Instructions -->
                                <div class="alert alert-info">
                                    <i class="feather-info me-2"></i>
                                    <strong>Instructions :</strong>
                                    <ol class="mb-0 mt-2">
                                        <li>Ouvrez l'application Mobile Money sur votre téléphone</li>
                                        <li>Confirmez le paiement de <strong>{{ number_format($montant, 0, ',', ' ') }} CDF</strong></li>
                                        <li>Attendez la confirmation automatique</li>
                                        <li>Vous serez redirigé automatiquement après confirmation</li>
                                    </ol>
                                </div>

                                <!-- Boutons d'action -->
                                <div class="d-flex gap-3 justify-content-center mt-4">
                                    <a href="{{ route('admin.paiement-abonnement.index') }}" class="btn btn-outline-secondary">
                                        <i class="feather-x me-2"></i> Annuler
                                    </a>
                                    <button type="button" id="checkStatusBtn" class="btn btn-primary">
                                        <i class="feather-refresh-cw me-2"></i> Vérifier le statut
                                    </button>
                                </div>

                                <!-- Message d'erreur -->
                                <div id="errorMessage" class="alert alert-danger mt-3" style="display: none;">
                                    <i class="feather-alert-triangle me-2"></i>
                                    <span id="errorText"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->

            @include('Home/container/Footer-page')
        </div>
    </main>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let timerInterval;
    let timeLeft = 300; // 5 minutes en secondes
    let checkInterval;
    const reference = '{{ $reference }}';
    const operateur = '{{ $operateur }}';
    const telephone = '{{ $telephone }}';
    const montant = {{ $montant }};
    
    function formatTime(seconds) {
        const minutes = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return `${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    }
    
    function updateTimer() {
        const timerElement = document.getElementById('timer');
        if (timerElement) {
            timerElement.textContent = formatTime(timeLeft);
        }
        
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            clearInterval(checkInterval);
            document.getElementById('statusTitle').textContent = 'Temps écoulé';
            document.getElementById('statusMessage').textContent = 'Le délai de paiement a expiré. Veuillez recommencer.';
            document.getElementById('spinner').style.display = 'none';
            document.getElementById('errorMessage').style.display = 'block';
            document.getElementById('errorText').textContent = 'Le paiement a expiré. Veuillez effectuer une nouvelle demande.';
            
            Swal.fire({
                icon: 'error',
                title: 'Temps écoulé',
                text: 'Le délai de paiement a expiré. Veuillez recommencer.',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '{{ route('admin.paiement-abonnement.index') }}';
            });
        }
        timeLeft--;
    }
    
    function checkPaymentStatus() {
        fetch(`/pawapay/status/${reference}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const status = data.data?.status || data.status;
                    
                    if (status === 'success' || status === 'SUCCESS' || status === 'COMPLETED') {
                        // Paiement réussi
                        clearInterval(timerInterval);
                        clearInterval(checkInterval);
                        
                        document.getElementById('spinner').style.display = 'none';
                        document.getElementById('statusIcon').style.display = 'block';
                        document.getElementById('statusTitle').textContent = 'Paiement confirmé !';
                        document.getElementById('statusMessage').textContent = 'Votre abonnement a été prolongé avec succès.';
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Paiement confirmé !',
                            text: 'Votre abonnement a été prolongé avec succès.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = '{{ route('admin.paiement-abonnement.historique') }}';
                        });
                        
                    } else if (status === 'failed' || status === 'FAILED' || status === 'EXPIRED' || status === 'CANCELLED') {
                        // Paiement échoué
                        clearInterval(timerInterval);
                        clearInterval(checkInterval);
                        
                        document.getElementById('spinner').style.display = 'none';
                        document.getElementById('statusTitle').textContent = 'Paiement échoué';
                        document.getElementById('statusMessage').textContent = 'Le paiement n\'a pas abouti. Veuillez recommencer.';
                        document.getElementById('errorMessage').style.display = 'block';
                        document.getElementById('errorText').textContent = 'Le paiement a échoué. Veuillez réessayer.';
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Paiement échoué',
                            text: 'Le paiement n\'a pas abouti. Veuillez recommencer.',
                            confirmButtonText: 'OK'
                        });
                    }
                }
            })
            .catch(error => {
                console.error('Erreur vérification statut:', error);
            });
    }
    
    // Démarrer le timer
    timerInterval = setInterval(updateTimer, 1000);
    
    // Vérifier le statut toutes les 3 secondes
    checkInterval = setInterval(checkPaymentStatus, 3000);
    
    // Bouton de vérification manuelle
    document.getElementById('checkStatusBtn').addEventListener('click', function() {
        Swal.fire({
            icon: 'info',
            title: 'Vérification',
            text: 'Vérification du statut du paiement...',
            showConfirmButton: false,
            timer: 1500
        });
        checkPaymentStatus();
    });
    
    // Empêcher la fermeture accidentelle
    window.onbeforeunload = function() {
        return 'Le paiement est en cours. Êtes-vous sûr de vouloir quitter cette page ?';
    };
    
    // Nettoyer l'intervalle si la page est fermée
    window.addEventListener('beforeunload', function() {
        if (timerInterval) clearInterval(timerInterval);
        if (checkInterval) clearInterval(checkInterval);
    });
</script>
@endpush