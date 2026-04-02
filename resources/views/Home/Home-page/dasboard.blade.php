@extends('base')

@section('title')
    Tableau de bord - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Tableau de bord</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Tableau de bord</li>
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
                    <!-- [Élèves inscrits] start -->
                    <div class="col-xxl-3 col-md-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-4">
                                    <div class="d-flex gap-4 align-items-center">
                                        <div class="avatar-text avatar-lg bg-gray-200">
                                            <i class="feather-users"></i>
                                        </div>
                                        <div>
                                            <div class="fs-4 fw-bold text-dark">{{ number_format($stats['total_eleves']) }}</div>
                                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Élèves inscrits</h3>
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.eleves.index') }}" class="">
                                        <i class="feather-arrow-right"></i>
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="{{ route('admin.inscription.multiple') }}"
                                            class="fs-12 fw-medium text-muted text-truncate-1-line">Inscriptions année courante</a>
                                        <div class="w-100 text-end">
                                            <span class="fs-12 text-dark">{{ number_format($stats['total_eleves']) }} élèves</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Élèves inscrits] end -->

                    <!-- [Enseignants actifs] start -->
                    <div class="col-xxl-3 col-md-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-4">
                                    <div class="d-flex gap-4 align-items-center">
                                        <div class="avatar-text avatar-lg bg-gray-200">
                                            <i class="feather-book"></i>
                                        </div>
                                        <div>
                                            <div class="fs-4 fw-bold text-dark">{{ number_format($stats['total_enseignants']) }}</div>
                                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Enseignants</h3>
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.enseignants.index') }}" class="">
                                        <i class="feather-arrow-right"></i>
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="{{ route('admin.enseignants.index') }}"
                                            class="fs-12 fw-medium text-muted text-truncate-1-line">Personnel enseignant</a>
                                        <div class="w-100 text-end">
                                            <span class="fs-12 text-dark">{{ number_format($stats['total_enseignants']) }} enseignants</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Enseignants actifs] end -->

                    <!-- [Classes actives] start -->
                    <div class="col-xxl-3 col-md-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-4">
                                    <div class="d-flex gap-4 align-items-center">
                                        <div class="avatar-text avatar-lg bg-gray-200">
                                            <i class="feather-grid"></i>
                                        </div>
                                        <div>
                                            <div class="fs-4 fw-bold text-dark">{{ number_format($stats['total_classes']) }}</div>
                                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Classes actives</h3>
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.classes.index') }}" class="">
                                        <i class="feather-arrow-right"></i>
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="{{ route('admin.classes.index') }}"
                                            class="fs-12 fw-medium text-muted text-truncate-1-line">Classes en activité</a>
                                        <div class="w-100 text-end">
                                            <span class="fs-12 text-dark">{{ number_format($stats['total_classes']) }} classes</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Classes actives] end -->

                    <!-- [Taux de présence] start -->
                    <div class="col-xxl-3 col-md-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-4">
                                    <div class="d-flex gap-4 align-items-center">
                                        <div class="avatar-text avatar-lg bg-gray-200">
                                            <i class="feather-calendar"></i>
                                        </div>
                                        <div>
                                            <div class="fs-4 fw-bold text-dark">{{ $stats['taux_presence'] }}%</div>
                                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Taux de présence</h3>
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.presences.index') }}" class="">
                                        <i class="feather-arrow-right"></i>
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="{{ route('admin.presences.index') }}"
                                            class="fs-12 fw-medium text-muted text-truncate-1-line">Présences aujourd'hui</a>
                                        <div class="w-100 text-end">
                                            <span class="fs-12 text-dark">{{ $stats['taux_presence'] }}%</span>
                                        </div>
                                    </div>
                                    <div class="progress mt-2 ht-3">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $stats['taux_presence'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Taux de présence] end -->
                </div>

                <!-- Alertes -->
                @if(count($alertes) > 0)
                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title"><i class="feather-bell me-2"></i>Alertes</h5>
                            </div>
                            <div class="card-body">
                                @foreach($alertes as $alerte)
                                <div class="alert alert-{{ $alerte['type'] }} alert-dismissible fade show mb-2" role="alert">
                                    <i class="{{ $alerte['icon'] }} me-2"></i>
                                    {{ $alerte['message'] }}
                                    @if(isset($alerte['lien']))
                                    <a href="{{ $alerte['lien'] }}" class="alert-link ms-2">Voir détails</a>
                                    @endif
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="row">
                    <!-- [Top classes] start -->
                    <div class="col-xxl-4">
                        <div class="card stretch stretch-full overflow-hidden">
                            <div class="bg-primary text-white">
                                <div class="p-4">
                                    <div class="text-start">
                                        <h4 class="text-reset">{{ number_format($stats['total_classes']) }}</h4>
                                        <p class="text-reset m-0">Classes actives</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                @forelse($topClasses as $classe)
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="hstack gap-3">
                                        <div class="avatar-text avatar-lg bg-{{ $loop->iteration == 1 ? 'success' : ($loop->iteration == 2 ? 'info' : 'warning') }} text-white p-2 rounded">
                                            <i class="feather-book-open"></i>
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.classes.show', $classe->id) }}" class="d-block">{{ $classe->classe_nom }}</a>
                                            <span class="fs-12 text-muted">Effectif: {{ $classe->total_eleves }} élèves</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $classe->moyenne_classe }}%</div>
                                        <div class="fs-12 text-end">Moyenne</div>
                                    </div>
                                </div>
                                @if(!$loop->last)
                                <hr class="border-dashed my-3" />
                                @endif
                                @empty
                                <div class="text-center text-muted py-4">
                                    <i class="feather-inbox fs-40 mb-2 d-block"></i>
                                    <p>Aucune donnée de classement disponible</p>
                                </div>
                                @endforelse
                            </div>
                            <a href="{{ route('admin.classes.index') }}"
                                class="card-footer fs-11 fw-bold text-uppercase text-center py-4">Voir toutes les classes</a>
                        </div>
                    </div>
                    <!-- [Top classes] end -->

                    <!-- [Répartition par niveau] start -->
                    <div class="col-xxl-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">Répartition par niveau</h5>
                            </div>
                            <div class="card-body custom-card-action">
                                <div class="row g-2">
                                    @foreach($repartitionNiveaux ?? [] as $niveau)
                                    <div class="col-4">
                                        <a href="{{ route('admin.classes.index', ['niveau' => $niveau['id']]) }}"
                                            class="p-2 hstack gap-2 rounded border border-dashed border-gray-5">
                                            <span class="wd-7 ht-7 rounded-circle d-inline-block"
                                                style="background-color: {{ $niveau['couleur'] }}"></span>
                                            <span>{{ $niveau['nom'] }}<span class="fs-10 text-muted ms-1">({{ $niveau['total'] }})</span></span>
                                        </a>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Répartition par niveau] end -->

                    <!-- [Statistiques rapides] start -->
                    <div class="col-xxl-4">
                        <div class="row">
                            <div class="col-lg-12 mb-4">
                                <div class="card stretch stretch-full">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <div class="d-flex gap-3 align-items-center">
                                            <div class="avatar-text">
                                                <i class="feather-check-circle"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">Année scolaire</div>
                                                <div class="fs-12 text-muted">{{ $stats['annee_scolaire'] }}</div>
                                            </div>
                                        </div>
                                        <div class="fs-4 fw-bold text-dark">{{ $stats['annee_scolaire'] }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 mb-4">
                                <div class="card stretch stretch-full">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <div class="d-flex gap-3 align-items-center">
                                            <div class="avatar-text">
                                                <i class="feather-users"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">Parents</div>
                                                <div class="fs-12 text-muted">Responsables légaux</div>
                                            </div>
                                        </div>
                                        <div class="fs-4 fw-bold text-dark">{{ number_format($stats['total_parents']) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Statistiques rapides] end -->
                </div>

                <div class="row">
                    <!-- [Derniers paiements] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">Derniers paiements</h5>
                            </div>
                            <div class="card-body custom-card-action p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr class="border-b">
                                                <th scope="row">Élève</th>
                                                <th>Montant</th>
                                                <th>Date</th>
                                                <th>Statut</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($derniersPaiements ?? [] as $paiement)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="avatar-image">
                                                            <img src="{{ $paiement['avatar'] ?? asset('assets/images/avatar/default.png') }}" alt=""
                                                                class="img-fluid" />
                                                        </div>
                                                        <a href="{{ route('admin.eleves.show', $paiement['eleve_id']) }}">
                                                            <span class="d-block">{{ $paiement['eleve_nom'] }}</span>
                                                            <span class="fs-12 d-block fw-normal text-muted">{{ $paiement['matricule'] }}</span>
                                                        </a>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="fw-bold">{{ number_format($paiement['montant'], 0, ',', ' ') }} FC</span>
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($paiement['date'])->format('d/m/Y H:i') }}</td>
                                                <td>
                                                    @php
                                                        $badgeClass = match($paiement['statut']) {
                                                            'complet' => 'bg-soft-success text-success',
                                                            'partiel' => 'bg-soft-primary text-primary',
                                                            'en_attente' => 'bg-soft-warning text-warning',
                                                            'en_retard' => 'bg-soft-danger text-danger',
                                                            default => 'bg-soft-secondary text-secondary'
                                                        };
                                                        $badgeText = match($paiement['statut']) {
                                                            'complet' => 'Complet',
                                                            'partiel' => 'Partiel',
                                                            'en_attente' => 'En attente',
                                                            'en_retard' => 'En retard',
                                                            default => ucfirst($paiement['statut'])
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $badgeClass }}">{{ $badgeText }}</span>
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('admin.paiements.show', $paiement['id']) }}"><i class="feather-eye"></i></a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    <i class="feather-inbox fs-40 mb-2 d-block"></i>
                                                    <p>Aucun paiement enregistré</p>
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                          
                        </div>
                    </div>
                    <!-- [Derniers paiements] end -->
                </div>

                <div class="row">
                    <!-- [Activités récentes] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">Activités récentes</h5>
                            </div>
                            <div class="card-body">
                                <div class="timeline">
                                    @forelse($activitesRecentes ?? [] as $activite)
                                    <div class="timeline-item pb-3">
                                        <div class="timeline-icon bg-soft-{{ $activite['type'] == 'inscription' ? 'success' : ($activite['type'] == 'paiement' ? 'primary' : 'info') }} rounded-circle">
                                            <i class="{{ $activite['icon'] }}"></i>
                                        </div>
                                        <div class="timeline-content ms-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ $activite['title'] }}</strong>
                                                    <p class="mb-0 text-muted small">{{ $activite['description'] }}</p>
                                                </div>
                                                <small class="text-muted">{{ $activite['date'] }}</small>
                                            </div>
                                            @if(isset($activite['lien']))
                                            <a href="{{ $activite['lien'] }}" class="small">Voir détails</a>
                                            @endif
                                        </div>
                                    </div>
                                    @empty
                                    <div class="text-center text-muted py-4">
                                        <i class="feather-inbox fs-40 mb-2 d-block"></i>
                                        <p>Aucune activité récente</p>
                                    </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Activités récentes] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>

        <!-- [ Footer ] start -->
        @include('Home/container/Footer-page')
        <!-- [ Footer ] end -->

        <!-- Theme Customizer -->
        @include('Home/container/Theme-Customizer')
    </main>
@endsection

@push('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    .timeline-item {
        position: relative;
        display: flex;
        align-items: flex-start;
    }
    .timeline-icon {
        position: absolute;
        left: -30px;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .timeline-content {
        flex: 1;
        padding-left: 15px;
        border-left: 2px solid #e9ecef;
    }
    .timeline-item:last-child .timeline-content {
        border-left: 2px solid transparent;
    }
    .bg-soft-success { background: rgba(40, 167, 69, 0.1); }
    .bg-soft-primary { background: rgba(52, 84, 209, 0.1); }
    .bg-soft-info { background: rgba(23, 162, 184, 0.1); }
    .bg-soft-warning { background: rgba(255, 193, 7, 0.1); }
    .bg-soft-danger { background: rgba(220, 53, 69, 0.1); }
</style>
@endpush