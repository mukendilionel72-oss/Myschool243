<!-- Graphique d'évolution avec Livewire -->
<div class="row">
    <div class="col-xxl-12 mb-4">
        @livewire('evolution-paiements-chart')
    </div>
</div>

<!-- ACCORDÉON POUR AFFICHER/CACHER LES TABLEAUX -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-semibold">Détails des tableaux</span>
                        <span class="text-muted ms-2 small">Afficher les données détaillées</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="text-muted me-3 small d-none d-sm-inline">Masquer / Afficher</span>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="showTablesToggle" role="switch"
                                style="transform: scale(1.2); cursor: pointer;">
                            <label class="form-check-label fw-semibold ms-2" for="showTablesToggle"
                                style="cursor: pointer;">
                                Afficher les tableaux
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TABLEAUX (CACHÉS PAR DÉFAUT) -->
<div id="tablesContainer" style="display: none;">
    <div class="row">
        <!-- Top 10 des élèves avec répartition par devise -->
        <div class="col-xxl-6 mb-4">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="feather-star me-2"></i>
                        Top 10 des plus gros payeurs
                    </h5>
                    <div class="card-header-action">
                        <button class="btn btn-sm btn-soft-primary" onclick="window.showEleveDetail()">
                            Voir détail
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                32
                                    <th>Élève</th>
                                    <th>Classe</th>
                                    @foreach ($devises as $devise)
                                        <th class="text-end">Total {{ $devise->code }}</th>
                                    @endforeach
                                    <th class="text-end">Paiements</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topEleves->unique('id') as $eleve)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($eleve->photo_url)
                                                    <div class="avatar avatar-sm me-2">
                                                        <img src="{{ $eleve->photo_url }}"
                                                            alt="{{ $eleve->nom_complet }}" class="rounded-circle"
                                                            style="width: 32px; height: 32px; object-fit: cover;">
                                                    </div>
                                                @else
                                                    <div
                                                        class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                                                        {{ $eleve->initiale }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <span class="fw-bold d-block">{{ $eleve->nom_complet }}</span>
                                                    <small class="text-muted">{{ $eleve->matricule }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $eleve->classe_complete }}</td>
                                        @foreach ($devises as $devise)
                                            @php
                                                $total = $eleve->totaux_par_devise[$devise->code] ?? 0;
                                                $couleurDevise = $paiementService->getCouleurDevise($devise->code);
                                            @endphp
                                            <td class="text-end fw-bold text-{{ $couleurDevise }}">
                                                {{ number_format($total, 0, ',', ' ') }}
                                            </td>
                                        @endforeach
                                        <td class="text-end">
                                            <span class="badge bg-soft-info text-info">
                                                {{ $eleve->paiements_count ?? 0 }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ 3 + $devises->count() }}" class="text-center py-4">
                                            <p class="text-muted mb-0">Aucune donnée disponible</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top 10 des frais avec devise -->
        <div class="col-xxl-6 mb-4">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="feather-book me-2"></i>
                        Top 10 des frais les plus payés
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Désignation</th>
                                    <th>Classe</th>
                                    <th class="text-end">Montant</th>
                                    <th class="text-end">Devise</th>
                                    <th class="text-end">Total encaissé</th>
                                    <th class="text-end">Paiements</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topFrais as $frais)
                                    @php
                                        $deviseCode = $frais->devise->code ?? 'CDF';
                                        $couleurDevise = $paiementService->getCouleurDevise($deviseCode);
                                    @endphp
                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ $frais->designation }}</span>
                                        </td>
                                        <td>{{ $frais->classe->nom ?? 'Toutes' }}</td>
                                        <td class="text-end">
                                            {{ number_format($frais->montant, 0, ',', ' ') }}
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-{{ $couleurDevise }}">
                                                {{ $deviseCode }}
                                            </span>
                                        </td>
                                        <td class="text-end fw-bold text-success">
                                            {{ number_format($frais->paiements_sum_montant_paye ?? 0, 0, ',', ' ') }}
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-soft-info text-info">
                                                {{ $frais->paiements_count ?? 0 }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <p class="text-muted mb-0">Aucune donnée disponible</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Derniers paiements avec regroupement par frais -->
    <div class="row">
        <div class="col-xxl-12 mb-4">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="feather-clock me-2"></i>
                        Derniers paiements enregistrés
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Élève</th>
                                    <th>Classe</th>
                                    <th>Frais</th>
                                    <th class="text-end">Montant</th>
                                    <th>Devise</th>
                                    <th>Statut</th>
                                    <th class="text-center">Paiements</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $paiementsGroupes = $paiementsGroupes ?? collect([]);
                                @endphp

                                @forelse($paiementsGroupes as $paiement)
                                    @php
                                        $deviseCode = $paiement->devise->code ?? 'CDF';
                                        $couleurDevise = $paiementService->getCouleurDevise($deviseCode);
                                        $couleurStatut = $paiementService->getCouleurStatut($paiement->statut);
                                        $nombrePaiements = $paiement->nombre_paiements ?? 1;
                                    @endphp
                                    <tr>
                                        <td>{{ $paiement->date_paiement instanceof \Carbon\Carbon ? $paiement->date_paiement->format('d/m/Y H:i') : $paiement->date_paiement }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($paiement->eleve->photo_url ?? false)
                                                    <div class="avatar avatar-xs me-2">
                                                        <img src="{{ $paiement->eleve->photo_url }}"
                                                            alt="{{ $paiement->eleve->nom_complet }}"
                                                            class="rounded-circle"
                                                            style="width: 24px; height: 24px; object-fit: cover;">
                                                    </div>
                                                @else
                                                    <div class="avatar-text avatar-xs bg-soft-primary text-primary rounded-circle me-2"
                                                        style="width: 24px; height: 24px; font-size: 12px;">
                                                        {{ $paiement->eleve->initiale ?? '?' }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <span class="fw-bold">{{ $paiement->eleve->nom_complet ?? 'N/A' }}</span>
                                                    <small class="text-muted d-block">{{ $paiement->eleve->matricule ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $paiement->eleve->classe_complete ?? 'N/A' }}</td>
                                        <td>{{ $paiement->motif ?? ($paiement->frscolaire->designation ?? '-') }}</td>
                                        <td class="text-end fw-bold text-success">
                                            {{ number_format($paiement->montant_paye, 0, ',', ' ') }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $couleurDevise }}">
                                                {{ $deviseCode }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-soft-{{ $couleurStatut }} text-{{ $couleurStatut }}">
                                                {{ ucfirst($paiement->statut) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if ($nombrePaiements > 1)
                                                <span class="badge bg-soft-info text-info"
                                                    title="{{ $nombrePaiements }} paiements">
                                                    <i class="feather-layers me-1"></i>
                                                    {{ $nombrePaiements }}
                                                </span>
                                            @else
                                                <span class="badge bg-soft-secondary text-secondary">1</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <p class="text-muted mb-0">Aucun paiement récent</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('📊 Page chargée avec Livewire');
        
        // ✅ Accordéon pour afficher/masquer les tableaux
        const showTablesToggle = document.getElementById('showTablesToggle');
        const tablesContainer = document.getElementById('tablesContainer');

        if (showTablesToggle && tablesContainer) {
            tablesContainer.style.display = 'none';
            showTablesToggle.addEventListener('change', function() {
                if (this.checked) {
                    tablesContainer.style.display = 'block';
                    tablesContainer.style.opacity = '0';
                    setTimeout(() => {
                        tablesContainer.style.transition = 'opacity 0.3s ease';
                        tablesContainer.style.opacity = '1';
                    }, 10);
                } else {
                    tablesContainer.style.transition = 'opacity 0.3s ease';
                    tablesContainer.style.opacity = '0';
                    setTimeout(() => {
                        tablesContainer.style.display = 'none';
                        tablesContainer.style.transition = '';
                    }, 300);
                }
            });
        }

        // ✅ Initialisation des tooltips Bootstrap
        if (typeof bootstrap !== 'undefined') {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl, {
                    html: true
                });
            });
        }
        
        // ✅ Fonction pour voir le détail d'un élève (à implémenter selon vos besoins)
        window.showEleveDetail = function(eleveId) {
            console.log('Voir détail élève:', eleveId);
            // Rediriger vers la page de détail ou ouvrir un modal
           
        };
    });
</script>

<style>
    #tablesContainer { transition: opacity 0.3s ease; }
    .form-switch .form-check-input:checked { background-color: #3454d1; border-color: #3454d1; }
    
    .badge.bg-soft-primary { background-color: rgba(13, 110, 253, 0.1); }
    .badge.bg-soft-success { background-color: rgba(25, 135, 84, 0.1); }
    .badge.bg-soft-warning { background-color: rgba(255, 193, 7, 0.1); }
    .badge.bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); }
    .badge.bg-soft-info { background-color: rgba(13, 202, 240, 0.1); }
    .badge.bg-soft-secondary { background-color: rgba(108, 117, 125, 0.1); }
    
    /* Animation pour le chargement Livewire */
    [wire\:loading] {
        opacity: 0.7;
        pointer-events: none;
    }
    
    .spinner-border {
        width: 2rem;
        height: 2rem;
    }
</style>