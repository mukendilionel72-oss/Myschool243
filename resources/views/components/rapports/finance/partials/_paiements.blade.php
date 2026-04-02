<div class="card stretch stretch-full">
    <div class="card-header">
        <h5 class="card-title">
            <i class="feather-dollar-sign me-2"></i>
            Liste des paiements
        </h5>
        <div class="card-header-action">
            <div class="card-header-btn">
                <div data-bs-toggle="tooltip" title="Exporter">
                    <a href="javascript:void(0);" class="avatar-text avatar-xs bg-primary" data-bs-toggle="modal" data-bs-target="#exportModal">
                        <i class="feather-download"></i>
                    </a>
                </div>
                <div data-bs-toggle="tooltip" title="Imprimer">
                    <a href="javascript:void(0);" onclick="window.print()" class="avatar-text avatar-xs bg-info">
                        <i class="feather-printer"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres spécifiques aux paiements -->
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('admin.rapports-finance.index') }}" id="paiementFiltersForm" class="d-flex align-items-end gap-3 flex-wrap">
            <input type="hidden" name="tab" value="paiements">
            
            <div style="min-width: 180px; flex: 1 1 auto;">
                <label class="form-label fw-semibold small mb-1">Statut</label>
                <select class="form-select form-select-sm" name="statut" id="paiementStatutFilter">
                    <option value="">Tous</option>
                    <option value="complet" {{ request('statut') == 'complet' ? 'selected' : '' }}>Complet</option>
                    <option value="partiel" {{ request('statut') == 'partiel' ? 'selected' : '' }}>Partiel</option>
                    <option value="annule" {{ request('statut') == 'annule' ? 'selected' : '' }}>Annulé</option>
                    <option value="en_retard" {{ request('statut') == 'en_retard' ? 'selected' : '' }}>En retard</option>
                </select>
            </div>
            
            <div style="min-width: 200px; flex: 2 1 auto;">
                <label class="form-label fw-semibold small mb-1">Frais</label>
                <select class="form-select form-select-sm" name="frais_id" id="paiementFraisFilter">
                    <option value="">Tous les frais</option>
                    @foreach($frais ?? [] as $f)
                        <option value="{{ $f->id }}" {{ request('frais_id') == $f->id ? 'selected' : '' }}>{{ $f->designation }}</option>
                    @endforeach
                </select>
            </div>
            
            <div style="min-width: 180px; flex: 1 1 auto;">
                <label class="form-label fw-semibold small mb-1">Classe</label>
                <select class="form-select form-select-sm" name="classe_id" id="paiementClasseFilter">
                    <option value="">Toutes</option>
                    @foreach($classes ?? [] as $classe)
                        @php
                            $classeNom = $classe->nom ?? '';
                            $sectionNom = $classe->section->nom_section ?? '';
                            $classeComplete = ($classeNom && $sectionNom) ? $classeNom . ' ' . $sectionNom : $classeNom;
                        @endphp
                        <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>{{ $classeComplete }}</option>
                    @endforeach
                </select>
            </div>
            
            <div style="min-width: 120px; flex: 0 1 auto;">
                <label class="form-label fw-semibold small mb-1">Devise</label>
                <select class="form-select form-select-sm" name="devise_id" id="deviseFilter">
                    <option value="">Toutes</option>
                    @foreach($devises ?? [] as $devise)
                        <option value="{{ $devise->id }}" {{ request('devise_id') == $devise->id ? 'selected' : '' }}>{{ $devise->code }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="d-flex gap-2 ms-auto" style="padding-bottom: 2px;">
                <a href="{{ route('admin.rapports-finance.index', ['tab' => 'paiements']) }}" class="btn btn-sm btn-secondary" data-bs-toggle="tooltip" title="Réinitialiser">
                    <i class="feather-refresh-cw"></i>
                </a>
                <button type="submit" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="Appliquer les filtres">
                    <i class="feather-filter"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Statistiques du rapport -->
    <div class="card-body bg-light border-bottom">
        <div class="row align-items-center">
            <div class="col-md-3">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                        <i class="feather-dollar-sign"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block">Transactions</span>
                        <span class="fw-bold">{{ number_format($paiementsStats['total'] ?? 0, 0, ',', ' ') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="d-flex gap-3 flex-wrap">
                    @foreach(($paiementsStats['par_devise'] ?? []) as $devise => $data)
                        <div class="d-flex align-items-center">
                            <span class="badge bg-soft-{{ $devise == 'USD' ? 'primary' : 'success' }} text-{{ $devise == 'USD' ? 'primary' : 'success' }} me-2">
                                {{ $devise }}
                            </span>
                            <span class="fw-bold">{{ number_format($data['montant'], 0, ',', ' ') }}</span>
                            <span class="text-muted ms-1">({{ $data['nombre'] }})</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-md-2 text-end">
                <!-- Switch de sélection retiré -->
            </div>
        </div>
    </div>

    <!-- Tableau des paiements -->
    <div class="card-body custom-card-action p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Élève</th>
                        <th>Matricule</th>
                        <th>Classe</th>
                        <th>Frais</th>
                        <th>Montant</th>
                        <th>Devise</th>
                        <th>Reste</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paiements ?? [] as $paiement)
                        <tr>
                            <td>{{ $paiement->date_paiement instanceof \Carbon\Carbon ? $paiement->date_paiement->format('d/m/Y H:i') : \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($paiement->eleve->photo_url ?? null)
                                        <div class="avatar avatar-xs me-2">
                                            <img src="{{ $paiement->eleve->photo_url }}" alt="" class="rounded-circle" style="width: 24px; height: 24px; object-fit: cover;">
                                        </div>
                                    @else
                                        <div class="avatar-text avatar-xs bg-soft-primary text-primary rounded-circle me-2">
                                            {{ $paiement->eleve->initiale ?? substr($paiement->eleve->nom_complet ?? 'E', 0, 1) }}
                                        </div>
                                    @endif
                                    <span class="fw-bold">{{ $paiement->eleve->nom_complet ?? $paiement->eleve->inscription->nom_complet_eleve ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td><span class="badge bg-primary">{{ $paiement->eleve->matricule ?? 'N/A' }}</span></td>
                            <td>{{ $paiement->eleve->classe_complete ?? ($paiement->eleve->classe->nom ?? 'N/A') }}</td>
                            <td>{{ $paiement->frscolaire->designation ?? 'Paiement libre' }}</td>
                            <td class="fw-bold text-success">{{ number_format($paiement->montant_paye, 0, ',', ' ') }}</td>
                            <td>
                                <span class="badge bg-{{ ($paiement->devise->code ?? 'CDF') == 'USD' ? 'primary' : 'success' }}">
                                    {{ $paiement->devise->code ?? 'CDF' }}
                                </span>
                            </td>
                            <td>
                                @if(($paiement->reste_a_payer ?? 0) > 0)
                                    <span class="text-warning">{{ number_format($paiement->reste_a_payer, 0, ',', ' ') }}</span>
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
                                <span class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                    {{ ucfirst($statut) }}
                                </span>
                                @if(($paiement->nombre_paiements_affiche ?? 1) > 1)
                                    <span class="badge bg-soft-info text-info ms-1" title="{{ $paiement->nombre_paiements_affiche }} paiements">
                                        <i class="feather-layers"></i> {{ $paiement->nombre_paiements_affiche }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="feather-dollar-sign fs-40 mb-3 d-block"></i>
                                    <p class="mb-2 fw-semibold">Aucun paiement trouvé</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if(($paiements ?? []) instanceof \Illuminate\Pagination\LengthAwarePaginator && $paiements->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Affichage de {{ $paiements->firstItem() }} à {{ $paiements->lastItem() }} sur {{ $paiements->total() }} paiements
                </div>
                <div>{{ $paiements->appends(request()->query())->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    @endif
</div>

@push('styles')
<style>
    /* Style pour les tooltips */
    .tooltip {
        font-size: 12px;
        white-space: pre-line;
        pointer-events: none;
    }
    
    .tooltip-inner {
        max-width: 300px;
        text-align: left;
        padding: 8px 12px;
        background-color: #333;
        color: #fff;
        border-radius: 6px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    
    /* Style pour l'impression */
    @media print {
        .no-print, .btn, .dropdown, .card-header-action {
            display: none !important;
        }
        body {
            padding: 0;
            margin: 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th {
            background-color: #3454d1 !important;
            color: white !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .badge {
            border: 1px solid #000;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>
@endpush