@extends('base')

@section('title')
    Gestion des pourcentages - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des pourcentages</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Pourcentages</li>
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
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <!-- [Section Pourcentages par matière] start -->
                    <div class="col-xxl-6">
                        <div class="card stretch stretch-full mb-4">
                            <div class="card-header">
                                <h5 class="card-title">Pourcentages par matière</h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="{{ route('admin.pourcentages.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown" data-bs-offset="25, 25">
                                            <div data-bs-toggle="tooltip" title="Options">
                                                <i class="feather-more-vertical"></i>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('admin.pourcentages.matieres') }}" class="dropdown-item">
                                                <i class="feather-list me-2"></i>Voir tous
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.pourcentages.export') }}?type=matieres" class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body custom-card-action p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr class="border-b">
                                                <th scope="col">Élève</th>
                                                <th scope="col">Classe</th>
                                                <th scope="col">Matière</th>
                                                <th scope="col">... % ...</th>
                                                <th scope="col">Rang</th>
                                                <th scope="col">Coeff</th>
                                                <th scope="col">Période</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(isset($stats['derniers_calculs']) && $stats['derniers_calculs']->count() > 0)
                                                @php
                                                    // Récupérer les pourcentages matière des derniers calculs
                                                    $derniersPourcentages = [];
                                                    foreach($stats['derniers_calculs'] as $calcul) {
                                                        $matieres = App\Models\PourcentagesMatiere::with(['elefe.personne', 'elefe.classe_actuelle', 'matiere', 'periodes_scolaire'])
                                                            ->where('eleve_id', $calcul->eleve_id)
                                                            ->where('periode_id', $calcul->periode_id)
                                                            ->orderBy('pourcentage', 'desc')
                                                            ->take(5)
                                                            ->get();
                                                        $derniersPourcentages = array_merge($derniersPourcentages, $matieres->toArray());
                                                    }
                                                    $derniersPourcentages = collect(array_slice($derniersPourcentages, 0, 10));
                                                @endphp
                                                
                                                @forelse($derniersPourcentages as $pourcentage)
                                                    @php
                                                        $pourcentageObj = is_array($pourcentage) ? (object)$pourcentage : $pourcentage;
                                                        $eleve = $pourcentageObj->elefe ?? null;
                                                        $personne = $eleve->personne ?? null;
                                                        $classe = $eleve->classe_actuelle ?? null;
                                                        $matiere = $pourcentageObj->matiere ?? null;
                                                        $periode = $pourcentageObj->periodes_scolaire ?? null;
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            @if($personne)
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <div class="avatar-text avatar-xs bg-primary rounded-circle d-flex align-items-center justify-content-center">
                                                                        <i class="feather-user fs-10 text-white"></i>
                                                                    </div>
                                                                    <div>
                                                                        <span class="fw-bold d-block">{{ $eleve->matricule ?? 'N/A' }}</span>
                                                                        <span class="fs-12 d-block fw-normal text-muted">
                                                                            {{ $personne->prenom ?? '' }} {{ $personne->nom ?? '' }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            @else
                                                                <span class="text-muted">N/A</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($classe)
                                                                <span class="badge bg-soft-primary text-primary">
                                                                    {{ $classe->nom ?? 'N/A' }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">N/A</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($matiere)
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <div class="avatar-text avatar-xs bg-info rounded-circle d-flex align-items-center justify-content-center">
                                                                        <i class="feather-book fs-10 text-white"></i>
                                                                    </div>
                                                                    <div>
                                                                        <span class="fw-bold d-block">{{ $matiere->nom ?? 'N/A' }}</span>
                                                                        <span class="fs-12 d-block fw-normal text-muted">
                                                                            {{ $matiere->code ?? '' }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            @else
                                                                <span class="text-muted">N/A</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div class="text-center">
                                                                @php
                                                                    $pourcentageValue = is_array($pourcentageObj) ? $pourcentageObj['pourcentage'] : $pourcentageObj->pourcentage;
                                                                    $color = 'primary';
                                                                    if ($pourcentageValue >= 80) $color = 'success';
                                                                    elseif ($pourcentageValue >= 50) $color = 'warning';
                                                                    else $color = 'danger';
                                                                @endphp
                                                                <span class="badge bg-{{ $color }} text-white p-1" style="min-width: 70px">
                                                                    {{ number_format($pourcentageValue, 1) }}%
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @php
                                                                $rang = is_array($pourcentageObj) ? $pourcentageObj['rang_matiere'] : $pourcentageObj->rang_matiere;
                                                            @endphp
                                                            @if($rang)
                                                                <span class="badge bg-soft-info text-info">
                                                                    {{ $rang }}<sup>ème</sup>
                                                                </span>
                                                            @else
                                                                <span class="text-muted">N/A</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @php
                                                                $coeff = is_array($pourcentageObj) ? $pourcentageObj['coefficient_matiere'] : $pourcentageObj->coefficient_matiere;
                                                            @endphp
                                                            <span class="badge bg-soft-secondary text-secondary">
                                                                {{ number_format($coeff ?? 1.00, 2) }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @if($periode)
                                                                <span class="badge bg-soft-secondary text-secondary">
                                                                    {{ $periode->periode ?? 'N/A' }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">N/A</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-end">
                                                            <div class="dropdown">
                                                                <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                    data-bs-toggle="dropdown">
                                                                    <i class="feather-more-vertical"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-menu-end">
                                                                    @php
                                                                        $id = is_array($pourcentageObj) ? $pourcentageObj['id'] : $pourcentageObj->id;
                                                                    @endphp
                                                                    <a href="{{ route('admin.pourcentages.show.matiere', $id) }}"
                                                                        class="dropdown-item">
                                                                        <i class="feather-eye me-2"></i>Voir détails
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="8" class="text-center py-4">
                                                            <div class="text-muted">
                                                                <i class="feather-book fs-24 mb-2"></i>
                                                                <p>Aucun pourcentage matière récent</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            @else
                                                <tr>
                                                    <td colspan="8" class="text-center py-4">
                                                        <div class="text-muted">
                                                            <i class="feather-book fs-24 mb-2"></i>
                                                            <p>Aucun pourcentage matière trouvé</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted">
                                        @if(isset($derniersPourcentages) && $derniersPourcentages->count() > 0)
                                            Derniers pourcentages
                                        @endif
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Section Pourcentages par matière] end -->

                    <!-- [Section Pourcentages généraux] start -->
                    <div class="col-xxl-6">
                        <div class="card stretch stretch-full mb-4">
                            <div class="card-header">
                                <h5 class="card-title">Pourcentages généraux</h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="{{ route('admin.pourcentages.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown" data-bs-offset="25, 25">
                                            <div data-bs-toggle="tooltip" title="Options">
                                                <i class="feather-more-vertical"></i>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('admin.pourcentages.generaux') }}" class="dropdown-item">
                                                <i class="feather-list me-2"></i>Voir tous
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.pourcentages.export') }}?type=generaux" class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body custom-card-action p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr class="border-b">
                                                <th scope="col">Élève</th>
                                                <th scope="col">Classe</th>
                                                <th scope="col">Pourcentage</th>
                                                <th scope="col">Rang</th>
                                                <th scope="col">Mention</th>
                                                <th scope="col">Décision</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(isset($stats['derniers_calculs']) && $stats['derniers_calculs']->count() > 0)
                                                @foreach($stats['derniers_calculs'] as $pourcentage)
                                                    @php
                                                        $eleve = $pourcentage->elefe ?? null;
                                                        $personne = $eleve->personne ?? null;
                                                        $classe = $eleve->classe_actuelle ?? null;
                                                        $periode = $pourcentage->periodes_scolaire ?? null;
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            @if($personne)
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <div class="avatar-text avatar-xs bg-primary rounded-circle d-flex align-items-center justify-content-center">
                                                                        <i class="feather-user fs-10 text-white"></i>
                                                                    </div>
                                                                    <div>
                                                                        <span class="fw-bold d-block">{{ $eleve->matricule ?? 'N/A' }}</span>
                                                                        <span class="fs-12 d-block fw-normal text-muted">
                                                                            {{ $personne->prenom ?? '' }} {{ $personne->nom ?? '' }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            @else
                                                                <span class="text-muted">N/A</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($classe)
                                                                <span class="badge bg-soft-primary text-primary">
                                                                    {{ $classe->nom ?? 'N/A' }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">N/A</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div class="text-center">
                                                                @php
                                                                    $color = 'primary';
                                                                    if ($pourcentage->pourcentage_general >= 80) $color = 'success';
                                                                    elseif ($pourcentage->pourcentage_general >= 50) $color = 'warning';
                                                                    else $color = 'danger';
                                                                @endphp
                                                                <span class="badge bg-{{ $color }} text-white p-1" style="min-width: 70px">
                                                                    {{ number_format($pourcentage->pourcentage_general, 1) }}%
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($pourcentage->rang_classe)
                                                                <span class="badge bg-soft-info text-info">
                                                                    {{ $pourcentage->rang_classe }}<sup>ème</sup>
                                                                </span>
                                                            @else
                                                                <span class="text-muted">N/A</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($pourcentage->mention)
                                                                <span class="badge bg-soft-light text-dark border">
                                                                    {{ $pourcentage->mention }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($pourcentage->decision)
                                                                @php
                                                                    $decisionColors = [
                                                                        'Admis' => 'success',
                                                                        'Ajourné' => 'danger',
                                                                        'Redouble' => 'warning',
                                                                        'Congé' => 'info',
                                                                        'En délibération' => 'secondary'
                                                                    ];
                                                                    $color = $decisionColors[$pourcentage->decision] ?? 'secondary';
                                                                @endphp
                                                                <span class="badge bg-soft-{{ $color }} text-{{ $color }}">
                                                                    {{ $pourcentage->decision }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-end">
                                                            <div class="dropdown">
                                                                <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                    data-bs-toggle="dropdown">
                                                                    <i class="feather-more-vertical"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-menu-end">
                                                                    <a href="{{ route('admin.pourcentages.show.general', $pourcentage->id) }}"
                                                                        class="dropdown-item">
                                                                        <i class="feather-eye me-2"></i>Voir détails
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="7" class="text-center py-4">
                                                        <div class="text-muted">
                                                            <i class="feather-percent fs-24 mb-2"></i>
                                                            <p>Aucun pourcentage général trouvé</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted">
                                        @if(isset($stats['derniers_calculs']) && $stats['derniers_calculs']->count() > 0)
                                            Derniers calculs
                                        @endif
                                    </div>
                                  
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Section Pourcentages généraux] end -->
                </div>

                <!-- [Résumé et statistiques] start -->
                <div class="row">
                    <div class="col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Résumé des pourcentages</h5>
                                <div class="row">
                                    <div class="col-md-3 col-6">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-text avatar-md bg-soft-primary rounded me-3">
                                                <i class="feather-percent text-primary fs-24"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 text-muted">Pourcentages généraux</p>
                                                <h4 class="mb-0 stats-generaux">{{ $stats['total_generaux'] ?? 0 }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-text avatar-md bg-soft-success rounded me-3">
                                                <i class="feather-book text-success fs-24"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 text-muted">Pourcentages matière</p>
                                                <h4 class="mb-0 stats-matieres">{{ $stats['total_matieres'] ?? 0 }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-text avatar-md bg-soft-warning rounded me-3">
                                                <i class="feather-check-circle text-warning fs-24"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 text-muted">Moyenne ≥ 50%</p>
                                                <h4 class="mb-0">
                                                    @php
                                                        $pourcentagesReussite = \App\Models\PourcentagesGeneral::where('pourcentage_general', '>=', 50)->count();
                                                    @endphp
                                                    {{ $pourcentagesReussite }}
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-text avatar-md bg-soft-info rounded me-3">
                                                <i class="feather-edit-2 text-info fs-24"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 text-muted">Dernière mise à jour</p>
                                                <h6 class="mb-0">
                                                    @if(isset($stats['derniers_calculs']) && $stats['derniers_calculs']->count() > 0)
                                                        {{ $stats['derniers_calculs']->first()->date_calcul->format('d/m H:i') ?? 'N/A' }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">Filtres rapides</h6>
                                                <div class="row g-2">
                                                    <div class="col-12">
                                                        <label class="form-label">Période scolaire</label>
                                                        <select class="form-select form-select-sm" onchange="window.location.href='{{ route('admin.pourcentages.generaux') }}?periode_id=' + this.value">
                                                            <option value="">Toutes les périodes</option>
                                                            @foreach($periodes as $periode)
                                                            <option value="{{ $periode->id }}">{{ $periode->periode }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Classe</label>
                                                        <select class="form-select form-select-sm" onchange="window.location.href='{{ route('admin.pourcentages.generaux') }}?classe_id=' + this.value">
                                                            <option value="">Toutes les classes</option>
                                                            @foreach($classes as $classe)
                                                            <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Décision</label>
                                                        <select class="form-select form-select-sm" onchange="window.location.href='{{ route('admin.pourcentages.generaux') }}?decision=' + this.value">
                                                            <option value="">Toutes les décisions</option>
                                                            <option value="Admis">Admis</option>
                                                            <option value="Ajourné">Ajourné</option>
                                                            <option value="Redouble">Redouble</option>
                                                            <option value="En délibération">En délibération</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">Répartition par mention</h6>
                                                <div class="d-flex justify-content-center">
                                                    <div id="mentionsChart" style="height: 200px; width: 100%;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.pourcentages.matieres') }}" class="btn btn-info">
                                        <i class="feather-book me-2"></i>Pourcentages matière
                                    </a>
                                    <a href="{{ route('admin.pourcentages.export') }}?type=generaux" class="btn btn-success">
                                        <i class="feather-download me-2"></i>Exporter tous
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [Résumé et statistiques] end -->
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

@push('styles')
    <style>
        .avatar-image img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 84, 209, 0.05);
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
        }

        .card-footer {
            background-color: transparent;
            border-top: 1px solid #e9ecef;
        }

        .btn-primary {
            background-color: #3454d1;
            border-color: #3454d1;
        }
        
        .fw-bold {
            font-weight: 600;
        }
        
        .text-muted {
            color: #6c757d !important;
        }
        
        .fs-10 {
            font-size: 10px;
        }
        
        .fs-12 {
            font-size: 12px;
        }
        
        .fs-24 {
            font-size: 24px;
        }
        
        .avatar-text.avatar-xs {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .avatar-text.avatar-md {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        td {
            vertical-align: middle;
        }
        
        .gap-2 {
            gap: 0.5rem;
        }
        
        .text-primary {
            color: #3454d1 !important;
        }
        
        .bg-soft-primary {
            background-color: rgba(52, 84, 209, 0.1) !important;
        }
        
        .bg-soft-success {
            background-color: rgba(40, 199, 111, 0.1) !important;
        }
        
        .bg-soft-warning {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }
        
        .bg-soft-info {
            background-color: rgba(23, 162, 184, 0.1) !important;
        }
        
        .bg-soft-danger {
            background-color: rgba(220, 53, 69, 0.1) !important;
        }
        
        .bg-soft-secondary {
            background-color: rgba(108, 117, 125, 0.1) !important;
        }
        
        .bg-soft-light {
            background-color: rgba(248, 249, 250, 0.1) !important;
        }
        
        .text-danger {
            color: #dc3545 !important;
        }
        
        .text-success {
            color: #28a745 !important;
        }
        
        .text-warning {
            color: #ffc107 !important;
        }
        
        .text-info {
            color: #17a2b8 !important;
        }
        
        .text-secondary {
            color: #6c757d !important;
        }
        
        #mentionsChart {
            height: 200px;
        }
        
        .card.bg-light {
            background-color: #f8f9fa !important;
        }
        
        .form-select-sm {
            font-size: 0.875rem;
            padding: 0.25rem 0.5rem;
        }
        
        .border-b {
            border-bottom: 2px solid #dee2e6;
        }
        
        /* Couleurs pour les badges de pourcentage */
        .badge.bg-primary { background-color: #3454d1 !important; }
        .badge.bg-success { background-color: #28a745 !important; }
        .badge.bg-warning { background-color: #ffc107 !important; color: #000 !important; }
        .badge.bg-danger { background-color: #dc3545 !important; }
        
        /* Ajustement des colonnes */
        .table td, .table th {
            padding: 0.75rem;
        }
        
        /* Pour que le tableau reste lisible */
        .table-responsive {
            overflow-x: auto;
        }
        
        /* Style pour les entêtes de colonne */
        thead.border-b th {
            white-space: nowrap;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            // Tooltip initialization
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Toggle expand card
            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // Charts
            initCharts();

            function initCharts() {
                // Chart pour les mentions
                const mentionsCtx = document.getElementById('mentionsChart').getContext('2d');
                new Chart(mentionsCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Excellent', 'Très Bien', 'Bien', 'Assez Bien', 'Passable'],
                        datasets: [{
                            data: [15, 25, 30, 20, 10],
                            backgroundColor: [
                                '#28a745', // Excellent - Vert
                                '#17a2b8', // Très Bien - Cyan
                                '#3454d1', // Bien - Bleu
                                '#ffc107', // Assez Bien - Jaune
                                '#6c757d'  // Passable - Gris
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 12,
                                    padding: 15
                                }
                            }
                        }
                    }
                });
            }

            // Filtre rapide
            $('.filter-select').on('change', function() {
                const url = new URL(window.location.href);
                const params = new URLSearchParams(url.search);
                
                if ($(this).val()) {
                    params.set($(this).data('filter'), $(this).val());
                } else {
                    params.delete($(this).data('filter'));
                }
                
                window.location.href = `${url.pathname}?${params.toString()}`;
            });

            // Auto-refresh des données
            setInterval(function() {
                if (document.hasFocus()) {
                    // Recharger uniquement les données, pas toute la page
                    $.ajax({
                        url: window.location.href,
                        success: function(data) {
                            // Mettre à jour les compteurs
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(data, 'text/html');
                            const newStats = {
                                generaux: doc.querySelector('.stats-generaux')?.textContent || '0',
                                matieres: doc.querySelector('.stats-matieres')?.textContent || '0'
                            };
                            
                            // Mettre à jour les éléments UI
                            $('.stats-generaux').text(newStats.generaux);
                            $('.stats-matieres').text(newStats.matieres);
                        }
                    });
                }
            }, 60000); // Rafraîchir toutes les minutes
        });
    </script>
@endpush