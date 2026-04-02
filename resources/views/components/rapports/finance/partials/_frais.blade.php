<div class="card stretch stretch-full">
    <div class="card-header">
        <h5 class="card-title">
            <i class="feather-book me-2"></i>
            Liste des frais scolaires
        </h5>
    </div>

    <!-- Filtres spécifiques aux frais -->
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('admin.rapports-finance.index') }}" id="fraisFiltersForm"
            class="d-flex align-items-end gap-3 flex-wrap">
            <input type="hidden" name="tab" value="frais">

            <!-- FILTRE TRANCHES -->
            <div style="min-width: 180px; flex: 1 1 auto;">
                <label class="form-label fw-semibold small mb-1">Tranche</label>
                <select class="form-select form-select-sm" name="type_tranche" id="fraisTrancheFilter">
                    <option value="">Toutes les tranches</option>
                    <option value="unique" {{ request('type_tranche') == 'unique' ? 'selected' : '' }}>Unique</option>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="tranche{{ $i }}" {{ request('type_tranche') == 'tranche'.$i ? 'selected' : '' }}>Tranche {{ $i }}</option>
                    @endfor
                </select>
            </div>

            <!-- FILTRE CLASSE -->
            <div style="min-width: 180px; flex: 1 1 auto;">
                <label class="form-label fw-semibold small mb-1">Classe</label>
                <select class="form-select form-select-sm" name="classe_id" id="fraisClasseFilter">
                    <option value="">Toutes les classes</option>
                    @foreach ($classes ?? [] as $classe)
                        @php
                            $classeNom = $classe->nom ?? '';
                            $sectionNom = $classe->section->nom_section ?? '';
                            $classeComplete = $classeNom && $sectionNom ? $classeNom . ' ' . $sectionNom : $classeNom;
                        @endphp
                        <option value="{{ $classe->id }}"
                            {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                            {{ $classeComplete }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- FILTRE OBLIGATOIRE -->
            <div style="min-width: 140px; flex: 0 1 auto;">
                <label class="form-label fw-semibold small mb-1">Obligatoire</label>
                <select class="form-select form-select-sm" name="obligatoire" id="fraisObligatoireFilter">
                    <option value="">Tous</option>
                    <option value="1" {{ request('obligatoire') === '1' ? 'selected' : '' }}>Oui</option>
                    <option value="0" {{ request('obligatoire') === '0' ? 'selected' : '' }}>Non</option>
                </select>
            </div>

            <!-- FILTRE DEVISE -->
            <div style="min-width: 100px; flex: 0 1 auto;">
                <label class="form-label fw-semibold small mb-1">Devise</label>
                <select class="form-select form-select-sm" name="devise_id" id="deviseFilter">
                    <option value="">Toutes</option>
                    @foreach ($devises ?? [] as $devise)
                        <option value="{{ $devise->id }}"
                            {{ request('devise_id') == $devise->id ? 'selected' : '' }}>{{ $devise->code }}</option>
                    @endforeach
                </select>
            </div>

            <!-- BOUTONS D'ACTION -->
            <div class="d-flex gap-2 ms-auto" style="padding-bottom: 2px;">
                <a href="{{ route('admin.rapports-finance.index', ['tab' => 'frais']) }}"
                    class="btn btn-sm btn-secondary" data-bs-toggle="tooltip" title="Réinitialiser">
                    <i class="feather-refresh-cw"></i>
                </a>
                <button type="submit" class="btn btn-sm btn-primary" data-bs-toggle="tooltip"
                    title="Appliquer les filtres">
                    <i class="feather-filter"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Statistiques des frais -->
    <div class="card-body bg-light border-bottom">
        <div class="row align-items-center">
            <div class="col-md-2">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                        <i class="feather-book"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block">Total frais</span>
                        <span class="fw-bold">{{ number_format($statsFrais['total_frais'] ?? 0, 0, ',', ' ') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="d-flex gap-3 flex-wrap">
                    @foreach ($statsFrais['par_devise'] ?? [] as $devise => $montant)
                        <div class="d-flex align-items-center">
                            <span
                                class="badge bg-soft-{{ $devise == 'USD' ? 'primary' : 'success' }} text-{{ $devise == 'USD' ? 'primary' : 'success' }} me-2">
                                {{ $devise }}
                            </span>
                            <span class="fw-bold">{{ number_format($montant, 0, ',', ' ') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-md-2 text-end">
                <!-- CASE À COCHER POUR ACTIVER LE MODE IMPRESSION/EXPORT -->
                <div class="form-check form-switch d-inline-block">
                    <input class="form-check-input" type="checkbox" id="activateFraisMode" role="switch"
                        style="transform: scale(1.3); cursor: pointer;">
                    <label class="form-check-label ms-2 fw-semibold" for="activateFraisMode">
                        Mode impression
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des frais -->
    <div class="card-body custom-card-action p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Désignation</th>
                        <th>Montant</th>
                        <th>Devise</th>
                        <th>Type</th>
                        <th>Tranche</th>
                        <th>Période</th>
                        <th>Classe</th>
                        <th>Obligatoire</th>
                        <th>Taux recouvrement</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fraisListe ?? [] as $frais)
                        @php
                            // ✅ UTILISATION DU SERVICE POUR DES STATISTIQUES FIABLES
                            $service = app(\App\Services\PaiementService::class);
                            $statsFraisItem = $service->getStatistiquesFrais($frais->id, request()->all());
                            
                            $taux = $statsFraisItem['taux_recouvrement'] ?? 0;
                            $totalPaye = $statsFraisItem['total_paye'] ?? 0;
                            $totalAttendu = $statsFraisItem['total_attendu'] ?? 0;
                            $elevesPayeurs = $statsFraisItem['eleves_payeurs'] ?? 0;
                            $elevesConcernes = $statsFraisItem['total_eleves'] ?? 0;
                            $nbPaiements = $statsFraisItem['nb_paiements'] ?? 0;

                            // Définir la couleur selon le taux
                            $color = 'secondary';
                            if ($taux >= 75) {
                                $color = 'success';
                            } elseif ($taux >= 50) {
                                $color = 'warning';
                            } elseif ($taux > 0) {
                                $color = 'danger';
                            }

                            // Nom de la classe pour le tooltip
                            $nomClasse = $frais->classe->nom ?? 'Toutes classes';
                            $sectionNom = $frais->classe->section->nom_section ?? '';
                            $classeComplete = $nomClasse . ($sectionNom ? ' ' . $sectionNom : '');
                            
                            // Effectif de la classe
                            $effectifClasse = 0;
                            if ($frais->classe_id) {
                                $classe = \App\Models\Classe::withCount('eleves')->find($frais->classe_id);
                                $effectifClasse = $classe->eleves_count ?? 0;
                            } else {
                                $effectifClasse = \App\Models\Eleve::where('statut', 'actif')->count();
                            }

                            // Construction du message tooltip
                            $tooltipMessage = "📊 Classe: {$classeComplete}\n";
                            $tooltipMessage .= "👥 Effectif total: {$effectifClasse} " . ($effectifClasse > 1 ? 'élèves' : 'élève') . "\n";
                            
                            if ($elevesPayeurs > 0) {
                                $payeurTexte = $elevesPayeurs > 1 ? 'ont payé' : 'a payé';
                                $eleveTexte = $elevesPayeurs > 1 ? 'élèves' : 'élève';
                                $concernesTexte = $elevesConcernes > 1 ? 'concernés' : 'concerné';
                                
                                $tooltipMessage .= "💰 {$elevesPayeurs} {$eleveTexte} {$payeurTexte} sur {$elevesConcernes} {$concernesTexte}\n";
                                if ($nbPaiements > $elevesPayeurs) {
                                    $tooltipMessage .= "🔄 {$nbPaiements} paiements au total\n";
                                }
                                $tooltipMessage .= '💵 Montant: ' .
                                    number_format($totalPaye, 0, ',', ' ') .
                                    ' / ' .
                                    number_format($totalAttendu, 0, ',', ' ');
                            } else {
                                $tooltipMessage .= '❌ Aucun paiement pour ce frais';
                            }
                        @endphp
                        <tr>
                            <td>
                                <span class="fw-bold">{{ $frais->designation }}</span>
                                @if ($frais->description)
                                    <small class="text-muted d-block">{{ Str::limit($frais->description, 50) }}</small>
                                @endif
                            </td>
                            <td class="fw-bold text-success">{{ number_format($frais->montant, 0, ',', ' ') }}</td>
                            <td>
                                <span class="badge bg-{{ $frais->devise->code == 'USD' ? 'primary' : 'success' }}">
                                    {{ $frais->devise->code ?? 'CDF' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-soft-primary text-primary">
                                    {{ ucfirst($frais->type) }}
                                </span>
                            </td>
                            <td>
                                @if ($frais->type_tranche)
                                    <span class="badge bg-soft-info text-info">
                                        {{ ucfirst(str_replace('tranche', 'Tranche ', $frais->type_tranche)) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($frais->date_debut_tranche && $frais->date_fin_tranche)
                                    <small>
                                        {{ \Carbon\Carbon::parse($frais->date_debut_tranche)->format('d/m') }} -
                                        {{ \Carbon\Carbon::parse($frais->date_fin_tranche)->format('d/m/Y') }}
                                    </small>
                                    @php
                                        $dateFin = \Carbon\Carbon::parse($frais->date_fin_tranche);
                                        $now = now();
                                        $joursRestants = $dateFin->isFuture() ? (int) $now->diffInDays($dateFin) : 0;
                                    @endphp
                                    @if ($joursRestants > 0)
                                        <br>
                                        <span
                                            class="badge bg-soft-{{ $joursRestants <= 7 ? 'warning' : 'secondary' }} text-{{ $joursRestants <= 7 ? 'warning' : 'secondary' }} fs-10">
                                            {{ $joursRestants }} jour(s) restant(s)
                                        </span>
                                    @elseif($dateFin->isPast())
                                        <br>
                                        <span class="badge bg-soft-danger text-danger fs-10">
                                            Expiré
                                        </span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $classeNom = $frais->classe->nom ?? '';
                                    $sectionNom = $frais->classe->section->nom_section ?? '';
                                    $classeComplete = $classeNom && $sectionNom ? $classeNom . ' ' . $sectionNom : ($classeNom ?: 'Toutes classes');
                                @endphp
                                {{ $classeComplete }}
                            </td>
                            <td>
                                @if ($frais->obligatoire)
                                    <span class="badge bg-soft-success text-success">Oui</span>
                                @else
                                    <span class="badge bg-soft-secondary text-secondary">Non</span>
                                @endif
                            </td>
                            <td>
                                <!-- Taux avec tooltip -->
                                <div class="d-flex align-items-center" title="{{ $tooltipMessage }}"
                                    data-bs-toggle="tooltip" data-bs-placement="top" data-bs-trigger="hover"
                                    data-bs-html="true" data-bs-animation="true" data-bs-container="body">
                                    <span class="fw-bold me-2">{{ $taux }}%</span>
                                    <div class="progress" style="width: 60px; height: 6px;">
                                        <div class="progress-bar bg-{{ $color }}"
                                            style="width: {{ $taux }}%"></div>
                                    </div>
                                </div>

                                <!-- Détails du recouvrement -->
                                <small class="text-muted d-block" title="{{ $tooltipMessage }}"
                                    data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-trigger="hover"
                                    data-bs-html="true" data-bs-animation="true" data-bs-container="body">
                                    {{ $elevesPayeurs }} / {{ $elevesConcernes }} élève(s) ·
                                    {{ number_format($totalPaye, 0, ',', ' ') }} /
                                    {{ number_format($totalAttendu, 0, ',', ' ') }}
                                    {{ $frais->devise->code ?? 'CDF' }}
                                    @if ($nbPaiements > $elevesPayeurs && $nbPaiements > 0)
                                        <span class="badge bg-info ms-1">({{ $nbPaiements }} paiements)</span>
                                    @endif
                                </small>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="feather-book fs-40 mb-3 d-block"></i>
                                    <p class="mb-2 fw-semibold">Aucun frais trouvé</p>
                                    <p class="fs-13">Aucun frais ne correspond à vos critères.</p>
                                    <a href="{{ route('admin.frais-scolaires.create') }}"
                                        class="btn btn-primary btn-sm mt-2">
                                        <i class="feather-plus me-1"></i>Créer un frais
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if (isset($fraisListe) && $fraisListe instanceof \Illuminate\Pagination\LengthAwarePaginator && $fraisListe->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Affichage de {{ $fraisListe->firstItem() }} à {{ $fraisListe->lastItem() }} sur
                    {{ $fraisListe->total() }} frais
                </div>
                <div>
                    {{ $fraisListe->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    @endif
</div>

<!-- BOUTON FLOTTANT POUR LES FRAIS -->
<div id="massFraisActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
    <div class="card shadow-lg border-0"
        style="border-radius: 16px; background: white; min-width: 380px; animation: slideIn 0.3s ease;">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <span class="fw-bold fs-6" id="fraisModeTitle">Mode impression</span>
                    <span class="badge bg-primary ms-2" id="fraisModeBadge">Activé</span>
                </div>
                <button type="button" class="btn-close" id="closeFraisMassActionsFab"></button>
            </div>

            <!-- STATISTIQUES RAPIDES -->
            <div class="mb-3 p-2 bg-light rounded">
                <div class="d-flex justify-content-between mb-1">
                    <small class="text-muted">Total frais:</small>
                    <span class="fw-bold">{{ number_format($statsFrais['total_frais'] ?? 0, 0, ',', ' ') }}</span>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @foreach ($statsFrais['par_devise'] ?? [] as $devise => $montant)
                        <span class="badge bg-{{ $devise == 'USD' ? 'primary' : 'success' }}">{{ $devise }}</span>
                        <small class="fw-bold">{{ number_format($montant, 0, ',', ' ') }}</small>
                    @endforeach
                </div>
            </div>

            <!-- BOUTON EXPORT EXCEL -->
            <div class="d-grid gap-2">
                <button type="button" id="massFraisExcelBtn" class="btn btn-success btn-lg">
                    <i class="feather-file-text me-2"></i>
                    Exporter en Excel
                </button>
            </div>

            <div class="mt-2 text-center">
                <small class="text-muted">
                    <i class="feather-info me-1"></i>
                    Le rapport inclut tous les frais affichés avec leurs statistiques
                </small>
            </div>

            <!-- FILTRES APPLIQUÉS (cachés) -->
            <div id="fraisFiltersContainer" style="display: none;">
                @foreach (request()->all() as $key => $value)
                    @if (!in_array($key, ['tab', 'page']))
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Formulaire caché pour l'export Excel des frais -->
<form id="fraisExcelForm" method="POST" action="{{ route('admin.rapports-finance.frais.exporter-excel') }}"
    style="display: none;">
    @csrf
    @foreach (request()->all() as $key => $value)
        @if (!in_array($key, ['tab', 'page']))
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endif
    @endforeach
</form>

@push('scripts')
    <script>
        $(document).ready(function() {
            // Détruire tous les tooltips existants
            if ($.fn.tooltip) {
                $('[data-bs-toggle="tooltip"]').tooltip('dispose');
            }

            // Initialisation des tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl, {
                    trigger: 'hover',
                    delay: { show: 100, hide: 50 },
                    html: true,
                    animation: true,
                    container: 'body'
                });
            });

            // Cacher les tooltips au clic
            $(document).on('click', function() {
                $('[data-bs-toggle="tooltip"]').each(function() {
                    if ($(this).data('bs.tooltip')) {
                        $(this).tooltip('hide');
                    }
                });
            });

            // GESTION DE LA CASE À COCHER
            const massFraisActionsFab = $('#massFraisActionsFab');
            const activateFraisMode = $('#activateFraisMode');
            const closeFraisMassActionsFab = $('#closeFraisMassActionsFab');
            const massFraisExcelBtn = $('#massFraisExcelBtn');
            const fraisExcelForm = $('#fraisExcelForm');

            activateFraisMode.on('change', function() {
                if ($(this).prop('checked')) {
                    massFraisActionsFab.fadeIn(300);
                } else {
                    massFraisActionsFab.fadeOut(300);
                }
            });

            closeFraisMassActionsFab.on('click', function() {
                activateFraisMode.prop('checked', false);
                massFraisActionsFab.fadeOut(300);
            });

            massFraisExcelBtn.on('click', function() {
                fraisExcelForm.submit();
                setTimeout(function() {
                    activateFraisMode.prop('checked', false);
                    massFraisActionsFab.fadeOut(300);
                }, 500);
            });

            // Fermer avec Echap
            $(document).on('keydown', function(e) {
                if (e.key === "Escape") {
                    $('[data-bs-toggle="tooltip"]').each(function() {
                        if ($(this).data('bs.tooltip')) {
                            $(this).tooltip('hide');
                        }
                    });
                    if (massFraisActionsFab.is(':visible')) {
                        activateFraisMode.prop('checked', false);
                        massFraisActionsFab.fadeOut(300);
                    }
                }
            });

            // Désactiver le mode si on change d'onglet
            $(document).on('shown.bs.tab', 'a[data-bs-toggle="tab"]', function(e) {
                const target = $(e.target).attr('href');
                if (target !== '#frais') {
                    activateFraisMode.prop('checked', false);
                    massFraisActionsFab.fadeOut(300);
                }
            });
        });
    </script>
@endpush

<style>
    @keyframes slideIn {
        from { transform: translateY(100%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .form-switch .form-check-input {
        width: 3em;
        height: 1.5em;
        margin-left: 0;
        cursor: pointer;
    }

    .form-switch .form-check-input:checked {
        background-color: #3454d1;
        border-color: #3454d1;
    }

    #massFraisActionsFab {
        z-index: 1050;
    }

    .bg-light .d-flex.align-items-center {
        transition: all 0.2s ease;
    }

    .bg-light .d-flex.align-items-center:hover {
        background-color: rgba(52, 84, 209, 0.05);
        border-radius: 8px;
        padding: 4px 8px;
    }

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
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    @media print {
        .no-print,
        #massFraisActionsFab,
        .btn,
        .dropdown,
        .card-header-action,
        .form-switch {
            display: none !important;
        }

        body { padding: 0; margin: 0; }
        .table { width: 100%; border-collapse: collapse; }
        .table th { background-color: #28A745 !important; color: white !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .badge { border: 1px solid #000; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>