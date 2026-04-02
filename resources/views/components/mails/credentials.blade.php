@extends('base')

@section('title')
    Identifiants Utilisateur - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Identifiants Utilisateur</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Identifiants</li>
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
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-user-check me-2"></i>
                                    Identifiants Créés avec Succès
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Imprimer">
                                            <a href="javascript:window.print()" 
                                               class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-printer"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <!-- Message de succès -->
                                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                    <i class="feather-check-circle me-2"></i>
                                    <strong>Succès :</strong> Les utilisateurs ont été créés avec succès.
                                </div>

                                <!-- Card pour le parent -->
                                <div class="card mb-4 border">
                                    <div class="card-header bg-soft-primary">
                                        <h6 class="mb-0">
                                            <i class="feather-user me-2"></i>
                                            Identifiants Parent
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold text-muted">Nom Complet</label>
                                                    <p class="fw-bold">{{ $parent->nom_complet ?? 'Non disponible' }}</p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold text-muted">Téléphone</label>
                                                    <p>{{ $parent_user->telephone ?? 'Non disponible' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold text-muted">Nom d'utilisateur</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" 
                                                               value="{{ $parent_user->username ?? 'N/A' }}" 
                                                               readonly id="parentUsername">
                                                        <button class="btn btn-outline-secondary" type="button"
                                                                onclick="copyToClipboard('parentUsername')">
                                                            <i class="feather-copy"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold text-muted">Mot de passe temporaire</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" 
                                                               value="{{ $default_password ?? '123456' }}" 
                                                               readonly id="parentPassword">
                                                        <button class="btn btn-outline-secondary" type="button"
                                                                onclick="copyToClipboard('parentPassword')">
                                                            <i class="feather-copy"></i>
                                                        </button>
                                                    </div>
                                                    <small class="text-muted">
                                                        <i class="feather-alert-circle me-1"></i>
                                                        Changez ce mot de passe à votre première connexion
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card pour l'élève -->
                                @if(isset($eleve) && isset($eleve_user))
                                <div class="card mb-4 border">
                                    <div class="card-header bg-soft-success">
                                        <h6 class="mb-0">
                                            <i class="feather-users me-2"></i>
                                            Identifiants Élève
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold text-muted">Nom Complet</label>
                                                    <p class="fw-bold">{{ $eleve->nom_complet ?? 'Non disponible' }}</p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold text-muted">Classe</label>
                                                    <span class="badge bg-soft-primary text-primary">
                                                        {{ $eleve->classe_sollicitee ?? 'Non assigné' }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold text-muted">Nom d'utilisateur</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" 
                                                               value="{{ $eleve_user->username ?? 'N/A' }}" 
                                                               readonly id="eleveUsername">
                                                        <button class="btn btn-outline-secondary" type="button"
                                                                onclick="copyToClipboard('eleveUsername')">
                                                            <i class="feather-copy"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold text-muted">Mot de passe temporaire</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" 
                                                               value="{{ $default_password ?? '123456' }}" 
                                                               readonly id="elevePassword">
                                                        <button class="btn btn-outline-secondary" type="button"
                                                                onclick="copyToClipboard('elevePassword')">
                                                            <i class="feather-copy"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Informations importantes -->
                                <div class="alert alert-info">
                                    <h6 class="mb-2">
                                        <i class="feather-info me-2"></i>
                                        Informations importantes
                                    </h6>
                                    <ul class="mb-0">
                                        <li>Utilisez ces identifiants pour vous connecter sur 
                                            <a href="{{ url('/login') }}" class="fw-bold">{{ config('app.url') }}/login</a>
                                        </li>
                                        <li>Le mot de passe par défaut doit être changé à la première connexion</li>
                                        <li>Conservez ces informations en lieu sûr</li>
                                        <li>En cas de problème, contactez l'administration au 
                                            <strong>{{ config('app.contact_phone', '+243 XX XXX XXXX') }}</strong>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Actions -->
                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('admin.inscription.index') }}" class="btn btn-secondary">
                                        <i class="feather-arrow-left me-2"></i>
                                        Retour aux inscriptions
                                    </a>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-outline-primary" onclick="printCredentials()">
                                            <i class="feather-printer me-2"></i>
                                            Imprimer
                                        </button>
                                        <button class="btn btn-success" onclick="sendCredentialsByEmail()">
                                            <i class="feather-send me-2"></i>
                                            Envoyer par Email
                                        </button>
                                    </div>
                                </div>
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
@endsection

@push('scripts')
    <script>
        function copyToClipboard(elementId) {
            const element = document.getElementById(elementId);
            element.select();
            element.setSelectionRange(0, 99999); // Pour mobile
            
            try {
                navigator.clipboard.writeText(element.value);
                showToast('Copié dans le presse-papier !', 'success');
            } catch (err) {
                console.error('Erreur de copie:', err);
                showToast('Erreur de copie', 'error');
            }
        }

        function printCredentials() {
            window.print();
        }

        function sendCredentialsByEmail() {
            Swal.fire({
                title: 'Envoyer par email ?',
                html: `
                    <div class="text-center">
                        <i class="feather-mail fa-3x text-primary mb-3"></i>
                        <p>Envoyer les identifiants à l'email :</p>
                        <p class="fw-bold">{{ $parent_user->email ?? 'Non disponible' }}</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '<i class="feather-send me-1"></i> Envoyer',
                cancelButtonText: '<i class="feather-x me-1"></i> Annuler',
                confirmButtonColor: '#10b981',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch('{{ route("admin.inscription.send-credentials", $inscription_id ?? 0) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Erreur réseau');
                        }
                        return response.json();
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Erreur: ${error}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Email envoyé !',
                        text: 'Les identifiants ont été envoyés avec succès.',
                        timer: 3000,
                        showConfirmButton: false
                    });
                }
            });
        }

        function showToast(message, type = 'info') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: type,
                title: message
            });
        }

        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush

@push('styles')
    <style>
        @media print {
            .page-header, .card-header-action, .btn, .alert {
                display: none !important;
            }
            
            .card {
                border: none !important;
                box-shadow: none !important;
            }
            
            .card-header {
                background-color: white !important;
                color: black !important;
                border-bottom: 2px solid #333 !important;
            }
        }

        .input-group .btn-outline-secondary {
            border-color: #dee2e6;
        }

        .input-group .btn-outline-secondary:hover {
            background-color: #f8f9fa;
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
        }

        .bg-soft-primary {
            background-color: rgba(52, 84, 209, 0.1) !important;
        }

        .text-primary {
            color: #3454d1 !important;
        }

        .bg-soft-success {
            background-color: rgba(16, 185, 129, 0.1) !important;
        }

        .text-success {
            color: #10b981 !important;
        }
    </style>
@endpush