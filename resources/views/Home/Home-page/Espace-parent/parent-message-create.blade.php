@extends('base-parent')

@section('title')
    Nouveau message - SchoolApp RDC
@endsection

@php
    // ✅ Désactiver ApexCharts sur cette page
    $disableCharts = true;
@endphp

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Nouveau message</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.dashboard') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.messages.index') }}">Mes messages</a></li>
                    <li class="breadcrumb-item active">Nouveau message</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex gap-2">
                        <a href="{{ route('dashboard.parent.messages.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="feather-arrow-left me-1"></i> Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ page-header ] end -->

        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <!-- [ Zone de saisie du message ] start -->
                <div class="col-xxl-8 col-xl-10 mx-auto">
                    <div class="card stretch stretch-full">
                        <div class="card-header bg-white border-bottom-0 pt-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle">
                                    <i class="feather-edit fs-24"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Écrire un nouveau message</h5>
                                    <p class="text-muted small mb-0">Envoyez un message à la direction de l'école</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('dashboard.parent.messages.store') }}" enctype="multipart/form-data" id="messageForm">
                                @csrf
                                
                                <!-- Direction destinataire -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="feather-building me-1 text-primary"></i>
                                        Direction destinataire <span class="text-danger">*</span>
                                    </label>
                                    <select name="direction_id" class="form-select @error('direction_id') is-invalid @enderror" required>
                                        <option value="">Sélectionner une direction</option>
                                        @foreach($directions as $direction)
                                            <option value="{{ $direction->id }}" {{ old('direction_id') == $direction->id ? 'selected' : '' }}>
                                                {{ $direction->nom_direction }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('direction_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Priorité avec badges -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="feather-flag me-1 text-primary"></i>
                                        Priorité
                                    </label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="priorite" id="prioriteNormale" value="normale" {{ old('priorite', 'normale') == 'normale' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="prioriteNormale">
                                                <span class="badge bg-soft-secondary text-secondary">Normale</span>
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="priorite" id="prioriteHaute" value="haute" {{ old('priorite') == 'haute' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="prioriteHaute">
                                                <span class="badge bg-soft-warning text-warning">Haute</span>
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="priorite" id="prioriteUrgente" value="urgente" {{ old('priorite') == 'urgente' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="prioriteUrgente">
                                                <span class="badge bg-soft-danger text-danger">Urgente</span>
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="priorite" id="prioriteBasse" value="basse" {{ old('priorite') == 'basse' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="prioriteBasse">
                                                <span class="badge bg-soft-info text-info">Basse</span>
                                            </label>
                                        </div>
                                    </div>
                                    @error('priorite')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Objet -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="feather-book me-1 text-primary"></i>
                                        Objet <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="objet" class="form-control @error('objet') is-invalid @enderror" 
                                           required placeholder="Ex: Demande d'information sur les frais scolaires" 
                                           value="{{ old('objet') }}">
                                    @error('objet')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Message -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="feather-message-square me-1 text-primary"></i>
                                        Message <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="contenu" class="form-control @error('contenu') is-invalid @enderror" 
                                              rows="8" required placeholder="Écrivez votre message ici...">{{ old('contenu') }}</textarea>
                                    <small class="text-muted mt-1 d-block">
                                        <i class="feather-info me-1"></i>
                                        Soyez clair et précis dans votre message pour une meilleure compréhension
                                    </small>
                                    @error('contenu')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Boutons d'action -->
                                <div class="d-flex gap-2 pt-3 border-top">
                                    <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                        <i class="feather-send me-2"></i>Envoyer
                                    </button>
                                    <a href="{{ route('dashboard.parent.messages.index') }}" class="btn btn-outline-secondary px-4">
                                        <i class="feather-x me-2"></i>Annuler
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- [ Zone de saisie du message ] end -->
            </div>
        </div>
        <!-- [ Main Content ] end -->

        <!-- [ Footer ] start -->
        @include('Home/container/Footer-page')
        <!-- [ Footer ] end -->
    </div>
</main>
@endsection

@push('styles')
<style>
    .card {
        border: none;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        border-radius: 1rem;
        overflow: hidden;
    }
    
    .card-header {
        border-bottom: none;
    }
    
    .form-control, .form-select {
        border-radius: 0.75rem;
        border: 1px solid #e9ecef;
        padding: 0.75rem 1rem;
        transition: all 0.2s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #3454d1;
        box-shadow: 0 0 0 0.2rem rgba(52, 84, 209, 0.15);
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 200px;
    }
    
    .avatar-text.avatar-lg {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        border-radius: 50%;
    }
    
    .bg-soft-primary {
        background-color: rgba(52, 84, 209, 0.1);
        color: #3454d1;
    }
    
    .bg-soft-secondary {
        background-color: rgba(108, 117, 125, 0.1);
        color: #6c757d;
    }
    
    .bg-soft-warning {
        background-color: rgba(255, 193, 7, 0.1);
        color: #ffc107;
    }
    
    .bg-soft-danger {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }
    
    .bg-soft-info {
        background-color: rgba(23, 162, 184, 0.1);
        color: #17a2b8;
    }
    
    .form-check-input:checked {
        background-color: #3454d1;
        border-color: #3454d1;
    }
    
    .form-check-input:focus {
        box-shadow: 0 0 0 0.2rem rgba(52, 84, 209, 0.25);
        border-color: #3454d1;
    }
    
    .badge {
        padding: 0.35rem 0.85rem;
        font-weight: 500;
    }
</style>
@endpush

@push('scripts')
<script>
    // ✅ Désactiver complètement ApexCharts pour éviter les erreurs
    if (typeof window.ApexCharts !== 'undefined') {
        const originalApexCharts = window.ApexCharts;
        window.ApexCharts = function(el, options) {
            if (!el || !document.body.contains(el)) {
                console.log('📊 ApexCharts ignoré - élément non trouvé');
                return {
                    render: function() { return Promise.resolve(); },
                    updateOptions: function() { return Promise.resolve(); },
                    destroy: function() {},
                    updateSeries: function() {}
                };
            }
            return new originalApexCharts(el, options);
        };
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ Page chargée, formulaire prêt');
        
        // ✅ Afficher l'URL du formulaire
        const messageForm = document.getElementById('messageForm');
        if (messageForm) {
            console.log('📝 Formulaire action:', messageForm.action);
            console.log('📝 Formulaire method:', messageForm.method);
            
            // ✅ Envoi du formulaire
            messageForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const direction = document.querySelector('select[name="direction_id"]')?.value;
                const objet = document.querySelector('input[name="objet"]')?.value.trim();
                const contenu = document.querySelector('textarea[name="contenu"]')?.value.trim();
                const priorite = document.querySelector('input[name="priorite"]:checked')?.value || 'normale';
                const submitBtn = document.getElementById('submitBtn');
                
                if (!direction) {
                    alert('Veuillez sélectionner une direction');
                    return false;
                }
                
                if (!objet) {
                    alert('Veuillez saisir un objet');
                    return false;
                }
                
                if (!contenu) {
                    alert('Veuillez saisir un message');
                    return false;
                }
                
                // Afficher le loader
                if (submitBtn) {
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Envoi en cours...';
                    submitBtn.disabled = true;
                }
                
                // Créer et soumettre le formulaire caché
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/dashboard/parent/messages';
                
                function addInput(name, value) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = name;
                    input.value = value;
                    form.appendChild(input);
                }
                
                addInput('_token', document.querySelector('meta[name="csrf-token"]').content);
                addInput('direction_id', direction);
                addInput('objet', objet);
                addInput('contenu', contenu);
                addInput('priorite', priorite);
                
                document.body.appendChild(form);
                console.log('📡 Soumission du formulaire caché vers:', form.action);
                form.submit();
            });
        }
    });
</script>
@endpush