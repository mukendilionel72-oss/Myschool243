<div class="container-fluid px-0">
    <!-- En-tête du rapport dans le modal -->
    <div class="rapport-header mb-4 pb-3" style="border-bottom: 2px solid #3454d1;">
        <h3 class="text-center fw-bold" style="color: #1e293b; font-size: 1.5rem;">RAPPORT FINANCIER DES PAIEMENTS FRAIS-SCOLAIRE</h3>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td width="120" class="fw-bold text-muted">N° RAPPORT :</td>
                        <td class="fw-semibold">{{ $numeroRapport ?? '....................................................' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted">ANNÉE SCOLAIRE :</td>
                        <td class="fw-semibold">{{ $anneeScolaire->annee ?? $filters['annee_scolaire'] ?? '....................' }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td width="120" class="fw-bold text-muted">RESPONSABLE :</td>
                        <td class="fw-semibold">{{ $responsable ?? ($user->name ?? Auth::user()->name ?? '....................................................') }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted">ÉTABLISSEMENT :</td>
                        <td class="fw-semibold">{{ $etablissement->nom ?? $filters['etablissement_nom'] ?? '....................................................' }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Date d'édition -->
        <div class="text-end mt-2">
            <small class="text-muted">Édité le {{ $date ?? now()->format('d/m/Y à H:i') }}</small>
        </div>
    </div>

    <!-- Informations sur les filtres -->
    @if(!empty($filters) && count(array_filter($filters)) > 0)
    <div class="alert alert-light bg-light border-start border-4 border-primary mb-4 py-2 px-3">
        <div class="d-flex flex-wrap gap-3">
            @if(!empty($filters['statut']))
                <div><span class="badge bg-primary me-1">Statut</span> {{ ucfirst($filters['statut']) }}</div>
            @endif
            
            @if(!empty($filters['classe_id']))
                <div><span class="badge bg-primary me-1">Classe</span> ID: {{ $filters['classe_id'] }}</div>
            @endif
            
            @if(!empty($filters['devise_id']))
                <div><span class="badge bg-primary me-1">Devise</span> ID: {{ $filters['devise_id'] }}</div>
            @endif
            
            @if(!empty($filters['frais_id']))
                <div><span class="badge bg-primary me-1">Frais</span> ID: {{ $filters['frais_id'] }}</div>
            @endif
            
            @if(!empty($filters['date_debut']) || !empty($filters['date_fin']))
                <div>
                    <span class="badge bg-primary me-1">Période</span>
                    @if(!empty($filters['date_debut'])) Du {{ \Carbon\Carbon::parse($filters['date_debut'])->format('d/m/Y') }} @endif
                    @if(!empty($filters['date_fin'])) Au {{ \Carbon\Carbon::parse($filters['date_fin'])->format('d/m/Y') }} @endif
                </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Récapitulatif global -->
    @if(!empty($stats))
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card bg-light border-0">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-sm bg-primary text-white rounded-circle me-3">
                            <i class="feather-list"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block small">Total transactions</span>
                            <span class="fw-bold fs-5">{{ $stats['total'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        @foreach(($stats['par_devise'] ?? []) as $devise => $data)
        <div class="col-md-4">
            <div class="card bg-light border-0">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-sm bg-{{ $devise == 'USD' ? 'primary' : 'success' }} text-white rounded-circle me-3">
                            <i class="feather-dollar-sign"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block small">Total {{ $devise }}</span>
                            <span class="fw-bold fs-5">{{ number_format($data['montant'], 0, ',', ' ') }}</span>
                            <span class="text-muted ms-1">({{ $data['nombre'] }})</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Tableau des paiements -->
    <div class="table-responsive" style="max-height: 400px; overflow-y: auto; border: 1px solid #e9ecef; border-radius: 8px;">
        <table class="table table-sm table-hover table-striped mb-0 preview-table">
            <thead class="sticky-top bg-white" style="z-index: 5;">
                <tr>
                    <th class="bg-light">Date</th>
                    <th class="bg-light">Élève</th>
                    <th class="bg-light">Matricule</th>
                    <th class="bg-light">Classe</th>
                    <th class="bg-light">Frais</th>
                    <th class="bg-light">Montant</th>
                    <th class="bg-light">Devise</th>
                    <th class="bg-light">Reste</th>
                    <th class="bg-light">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paiements ?? [] as $paiement)
                <tr>
                    <td>{{ $paiement->date_paiement instanceof \Carbon\Carbon ? $paiement->date_paiement->format('d/m/Y') : \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            @php
                                $nomEleve = $paiement->eleve->nom_complet ?? $paiement->eleve->inscription->nom_complet_eleve ?? 'N/A';
                                $initiale = strtoupper(substr($nomEleve, 0, 1));
                            @endphp
                            <span class="avatar-text avatar-xs bg-soft-primary text-primary rounded-circle me-2">
                                {{ $initiale }}
                            </span>
                            <span class="fw-semibold">{{ $nomEleve }}</span>
                        </div>
                    </td>
                    <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $paiement->eleve->matricule ?? 'N/A' }}</span></td>
                    <td>
                        @if($paiement->eleve && $paiement->eleve->classe)
                            {{ $paiement->eleve->classe->nom ?? '' }}
                            @if($paiement->eleve->classe->section)
                                ({{ $paiement->eleve->classe->section->nom_section ?? '' }})
                            @endif
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $paiement->frscolaire->designation ?? 'Paiement libre' }}</td>
                    <td class="fw-bold text-success">{{ number_format($paiement->montant_paye, 0, ',', ' ') }}</td>
                    <td>
                        <span class="badge bg-{{ ($paiement->devise->code ?? 'CDF') == 'USD' ? 'primary' : 'success' }} bg-opacity-10 text-{{ ($paiement->devise->code ?? 'CDF') == 'USD' ? 'primary' : 'success' }}">
                            {{ $paiement->devise->code ?? 'CDF' }}
                        </span>
                    </td>
                    <td>
                        @if(($paiement->reste_a_payer ?? 0) > 0)
                            <span class="text-warning fw-semibold">{{ number_format($paiement->reste_a_payer, 0, ',', ' ') }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $statut = $paiement->statut ?? 'inconnu';
                            $statutColor = match($statut) {
                                'complet' => 'success',
                                'partiel' => 'warning',
                                'annule' => 'danger',
                                'en_retard' => 'secondary',
                                default => 'info'
                            };
                        @endphp
                        <span class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }} px-2 py-1">
                            {{ ucfirst($statut) }}
                        </span>
                        @if(($paiement->nombre_paiements ?? 1) > 1)
                            <span class="badge bg-soft-info text-info ms-1" title="{{ $paiement->nombre_paiements }} paiements">
                                <i class="feather-layers"></i> {{ $paiement->nombre_paiements }}
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <div class="text-muted">
                            <i class="feather-dollar-sign fs-40 mb-3 d-block"></i>
                            <p class="mb-2 fw-semibold">Aucun paiement trouvé pour cette sélection</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pied de page du rapport -->
    <div class="row mt-4 pt-3" style="border-top: 1px dashed #dee2e6;">
        <div class="col-6">
            <div class="signature-box">
                <div class="border-top border-2 border-dark" style="width: 250px; margin-bottom: 5px;"></div>
                <small class="text-muted">SIGNATURE DU RESPONSABLE</small>
            </div>
        </div>
        <div class="col-6 text-end">
            <div class="signature-box">
                <div class="border-top border-2 border-dark" style="width: 250px; margin-bottom: 5px; margin-left: auto;"></div>
                <small class="text-muted">CACHET DE L'ÉTABLISSEMENT</small>
            </div>
        </div>
    </div>

    <!-- Note de bas de page -->
    <div class="text-center mt-3">
        <small class="text-muted">
            <i class="feather-info me-1"></i>
            Les paiements sont regroupés par élève et par type de frais (comme dans le tableau)
        </small>
    </div>
</div>

@push('styles')
<style>
    .preview-table th {
        background-color: #f8f9fa;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .preview-table td {
        font-size: 0.85rem;
        vertical-align: middle;
    }
    
    .signature-box {
        padding-top: 20px;
    }
    
    .bg-soft-primary {
        background-color: rgba(52, 84, 209, 0.1);
    }
    
    .bg-soft-success {
        background-color: rgba(40, 167, 69, 0.1);
    }
    
    .bg-soft-warning {
        background-color: rgba(255, 193, 7, 0.1);
    }
    
    .bg-soft-danger {
        background-color: rgba(220, 53, 69, 0.1);
    }
    
    .bg-soft-info {
        background-color: rgba(23, 162, 184, 0.1);
    }
    
    .bg-soft-secondary {
        background-color: rgba(108, 117, 125, 0.1);
    }
    
    .text-primary {
        color: #3454d1 !important;
    }
    
    .text-success {
        color: #28a745 !important;
    }
    
    .text-warning {
        color: #ffc107 !important;
    }
    
    .text-danger {
        color: #dc3545 !important;
    }
    
    .text-info {
        color: #17a2b8 !important;
    }
    
    .text-secondary {
        color: #6c757d !important;
    }
    
    /* Style pour l'impression */
    @media print {
        body { background: white; }
        .modal-content { box-shadow: none; }
        .btn-close, .modal-footer { display: none !important; }
    }
</style>
@endpush