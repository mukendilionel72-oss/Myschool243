{{-- ============================================
     CARTES DE STATISTIQUES FINANCIÈRES
     Fichier : _stats_cartes.blade.php
     Description : Cartes dynamiques pour :
                  - Totaux par devise
                  - Transactions
                  - Recouvrement par devise
                  - Statistiques élèves
     Responsive : S'adapte de mobile à desktop
     Dernière mise à jour : 13/03/2026
============================================ --}}

<div class="d-flex flex-wrap justify-content-between gap-3">
    
    {{-- ========================================
         CARTE 1 : TOTAUX PAR DEVISE
         Dynamique - Affiche toutes les devises
         avec montant et nombre de transactions
    ======================================== --}}
    @foreach(($stats['paiements']['par_devise'] ?? []) as $devise => $data)
    <div class="stat-card">
        <div class="card h-100 border-0 shadow-sm stat-card-inner">
            <div class="card-body p-3 p-xl-4">
                {{-- En-tête avec icône --}}
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold tracking-wide">{{ $devise }}</span>
                        <h3 class="fw-bold mb-0 mt-1 stat-value">{{ number_format($data['montant'], 0, ',', ' ') }}</h3>
                        <span class="text-muted small">Total {{ $devise }}</span>
                    </div>
                    <div class="avatar-text rounded-circle bg-{{ $devise == 'USD' ? 'primary' : ($devise == 'CDF' ? 'success' : 'info') }} text-white shadow-sm">
                        <i class="feather-dollar-sign fs-5"></i>
                    </div>
                </div>
                
                {{-- Pied de carte : nombre de transactions --}}
                <div class="mt-2 pt-2 border-top">
                    <span class="badge bg-soft-{{ $devise == 'USD' ? 'primary' : ($devise == 'CDF' ? 'success' : 'info') }} text-{{ $devise == 'USD' ? 'primary' : ($devise == 'CDF' ? 'success' : 'info') }} px-3 py-1 rounded-pill">
                        <i class="feather-activity me-1"></i>
                        {{ $data['nombre'] ?? 0 }} transaction(s)
                    </span>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    {{-- ========================================
         CARTE 2 : TRANSACTIONS
         Nombre total de transactions avec
         répartition complet/partiel
    ======================================== --}}
    <div class="stat-card">
        <div class="card h-100 border-0 shadow-sm stat-card-inner">
            <div class="card-body p-3 p-xl-4">
                {{-- En-tête avec icône --}}
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold tracking-wide">Transactions</span>
                        <h3 class="fw-bold mb-0 mt-1 stat-value">{{ number_format($stats['paiements']['total'] ?? 0, 0, ',', ' ') }}</h3>
                        <span class="text-muted small">Total</span>
                    </div>
                    <div class="avatar-text rounded-circle bg-soft-success text-success shadow-sm">
                        <i class="feather-check-circle fs-5"></i>
                    </div>
                </div>
                
                {{-- Calcul des statuts (complet/partiel) --}}
                @php
                    use App\Services\PaiementService;
                    $service = app(PaiementService::class);
                    
                    $paiements = $paiements ?? collect([]);
                    $fraisTraites = [];
                    $complets = 0;
                    $partiels = 0;
                    
                    foreach($paiements as $p) {
                        if($p->frais_id) {
                            $key = $p->eleve_id . '-' . $p->frais_id;
                            if(!in_array($key, $fraisTraites)) {
                                $fraisTraites[] = $key;
                                $statut = $service->getStatutPaiement($p->eleve_id, $p->frais_id);
                                if($statut == 'complet') $complets++;
                                else $partiels++;
                            }
                        } else {
                            if($p->statut == 'complet') $complets++;
                            elseif($p->statut == 'partiel') $partiels++;
                        }
                    }
                @endphp
                
                {{-- Pied de carte : répartition --}}
                <div class="mt-2 pt-2 border-top">
                    <div class="d-flex gap-3 small">
                        <span class="text-success fw-semibold">
                            <i class="feather-check-circle me-1"></i>{{ $complets }} compl.
                        </span>
                        <span class="text-warning fw-semibold">
                            <i class="feather-clock me-1"></i>{{ $partiels }} part.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================
         CARTE 3 : RECOUVREMENT PAR DEVISE
         Affiche le taux de recouvrement pour
         chaque devise (sans addition)
    ======================================== --}}
    <div class="stat-card">
        <div class="card h-100 border-0 shadow-sm stat-card-inner">
            <div class="card-body p-3 p-xl-4">
                {{-- En-tête avec icône --}}
                <div class="d-flex align-items-start justify-content-between mb-2">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold tracking-wide">Recouvrement</span>
                        <h6 class="fw-bold mb-0 mt-1">par devise</h6>
                    </div>
                    <div class="avatar-text rounded-circle bg-soft-warning text-warning shadow-sm">
                        <i class="feather-pie-chart fs-5"></i>
                    </div>
                </div>
                
                {{-- Liste des devises avec leur taux --}}
                @php
                    $devisesDisponibles = array_keys($stats['paiements']['par_devise'] ?? []);
                    $hasData = false;
                @endphp
                
                @foreach($devisesDisponibles as $devise)
                    @php
                        $totalPaye = $stats['paiements']['par_devise'][$devise]['montant'] ?? 0;
                        $totalAttendu = 0;
                        
                        // Récupération du total attendu depuis les stats de recouvrement
                        if(isset($statsRecouvrement)) {
                            foreach($statsRecouvrement as $stat) {
                                if(isset($stat['frais']) && isset($stat['frais']->devise)) {
                                    if(($stat['frais']->devise->code ?? 'CDF') == $devise) {
                                        $totalAttendu += $stat['total_attendu'] ?? 0;
                                    }
                                }
                            }
                        }
                        
                        if($totalAttendu > 0) {
                            $hasData = true;
                            $taux = round(($totalPaye / $totalAttendu) * 100, 2);
                            $couleur = $devise == 'USD' ? 'primary' : ($devise == 'CDF' ? 'success' : 'info');
                    @endphp
                    
                    {{-- Une ligne par devise --}}
                    <div class="mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1 small">
                            <span class="badge bg-{{ $couleur }} rounded-pill px-2 py-1">{{ $devise }}</span>
                            <span class="fw-bold">{{ $taux }}%</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-{{ $couleur }} rounded-pill" style="width: {{ $taux }}%"></div>
                        </div>
                        <small class="text-muted d-block mt-1 small">
                            {{ number_format($totalPaye, 0, ',', ' ') }} / {{ number_format($totalAttendu, 0, ',', ' ') }}
                        </small>
                    </div>
                    @php } @endphp
                @endforeach
                
                {{-- Message si aucune donnée --}}
                @if(!$hasData)
                    <div class="text-center py-2 text-muted small">
                        <i class="feather-pie-chart mb-1 d-block"></i>
                        Aucune donnée
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ========================================
         CARTE 4 : STATISTIQUES ÉLÈVES
         Nombre total d'élèves avec répartition
         payés / non payés
    ======================================== --}}
    <div class="stat-card">
        <div class="card h-100 border-0 shadow-sm stat-card-inner">
            <div class="card-body p-3 p-xl-4">
                {{-- En-tête avec icône --}}
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold tracking-wide">Élèves</span>
                        <h3 class="fw-bold mb-0 mt-1 stat-value">
                            @php
                                $totalEleves = $stats['eleves']['total'] ?? 0;
                                if ($totalEleves == 0 && isset($elevesListe)) {
                                    if (is_object($elevesListe) && method_exists($elevesListe, 'total')) {
                                        $totalEleves = $elevesListe->total();
                                    } else {
                                        $totalEleves = is_countable($elevesListe) ? count($elevesListe) : 0;
                                    }
                                }
                            @endphp
                            {{ number_format($totalEleves, 0, ',', ' ') }}
                        </h3>
                        <span class="text-muted small">Total</span>
                    </div>
                    <div class="avatar-text rounded-circle bg-soft-info text-info shadow-sm">
                        <i class="feather-users fs-5"></i>
                    </div>
                </div>
                
                {{-- Calcul des élèves avec/sans paiements --}}
                @php
                    $elevesAvecPaiements = 0;
                    
                    if(isset($elevesListe) && $totalEleves > 0) {
                        foreach($elevesListe as $eleve) {
                            $aPaye = \App\Models\Paiement::where('eleve_id', $eleve->id)
                                ->where('statut', '!=', 'annule')
                                ->exists();
                            
                            if($aPaye) $elevesAvecPaiements++;
                        }
                    } elseif(isset($stats['eleves']['avec_paiements'])) {
                        $elevesAvecPaiements = $stats['eleves']['avec_paiements'];
                    }
                    
                    $elevesSansPaiements = max(0, $totalEleves - $elevesAvecPaiements);
                @endphp
                
                {{-- Pied de carte : répartition --}}
                <div class="mt-2 pt-2 border-top">
                    <div class="d-flex justify-content-between small">
                        <span class="text-success">
                            <i class="feather-check-circle me-1"></i>{{ $elevesAvecPaiements }} payé(s)
                        </span>
                        @if($elevesSansPaiements > 0)
                        <span class="text-danger">
                            <i class="feather-x-circle me-1"></i>{{ $elevesSansPaiements }} sans
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ========================================
     STYLES SPÉCIFIQUES AUX CARTES
     - Hauteur réduite
     - Responsive design
     - Animations au survol
======================================== --}}
<style>
/* Conteneur principal des cartes */
.d-flex.flex-wrap {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

/* Style de base pour chaque carte */
.stat-card {
    flex: 1 1 200px;
    min-width: 180px;
    max-width: 300px;
}

/* Animation au survol */
.stat-card-inner {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    height: 100%;
    min-height: 160px; /* Hauteur réduite et fixe */
}

.stat-card-inner:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important;
}

/* Valeurs numériques */
.stat-value {
    font-size: 1.6rem;
    line-height: 1.2;
}

/* Avatar (icône) */
.avatar-text {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Typographie */
.tracking-wide { 
    letter-spacing: 0.5px; 
}

/* Barres de progression */
.progress { 
    background-color: #e9ecef; 
    border-radius: 10px; 
    overflow: hidden; 
}

.progress-bar { 
    transition: width 0.3s ease; 
}

/* Badges */
.badge { 
    font-weight: 500; 
    letter-spacing: 0.3px; 
    font-size: 0.7rem;
}

/* ========================================
   RESPONSIVE DESIGN
   Adaptation à tous les écrans
======================================== */

/* Très grands écrans (>=1400px) */
@media (min-width: 1400px) {
    .stat-card { max-width: 280px; }
    .stat-value { font-size: 1.8rem; }
}

/* Grands écrans (1200px - 1399px) */
@media (min-width: 1200px) and (max-width: 1399px) {
    .stat-card { max-width: 260px; }
    .stat-value { font-size: 1.7rem; }
}

/* Écrans moyens (992px - 1199px) */
@media (min-width: 992px) and (max-width: 1199px) {
    .stat-card { 
        flex: 1 1 180px;
        min-width: 160px;
    }
    .stat-value { font-size: 1.5rem; }
    .avatar-text { width: 38px; height: 38px; }
}

/* Tablettes (768px - 991px) */
@media (min-width: 768px) and (max-width: 991px) {
    .stat-card { 
        flex: 1 1 45%;
        max-width: 48%;
        min-width: 200px;
    }
    .stat-value { font-size: 1.6rem; }
}

/* Mobiles (576px - 767px) */
@media (min-width: 576px) and (max-width: 767px) {
    .stat-card { 
        flex: 1 1 100%;
        max-width: 100%;
    }
    .stat-value { font-size: 1.8rem; }
    .avatar-text { width: 45px; height: 45px; }
}

/* Petits mobiles (<576px) */
@media (max-width: 575px) {
    .stat-card { 
        flex: 1 1 100%;
        max-width: 100%;
    }
    .stat-value { font-size: 1.7rem; }
    .avatar-text { width: 42px; height: 42px; }
    .card-body { padding: 1rem !important; }
}
</style>