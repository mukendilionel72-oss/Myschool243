@extends('base')

@section('title')
    Gestion des absences des enseignants - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des absences</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Personnel</li>
                        <li class="breadcrumb-item">Absences enseignants</li>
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
                    <!-- [ Statistiques Cards ] start -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                        <i class="feather-calendar fs-24"></i>
                                    </div>
                                    <div>
                                        @php
                                            $totalAbsences = $stats['total'] ?? $absences->total();
                                        @endphp
                                        <h2 class="fw-bold mb-0">{{ $totalAbsences }}</h2>
                                        <span class="text-muted">Total absences</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    @php
                                        $variation = $stats['variation'] ?? 12;
                                    @endphp
                                    <span class="badge bg-soft-{{ $variation >= 0 ? 'danger' : 'success' }} text-{{ $variation >= 0 ? 'danger' : 'success' }}">
                                        <i class="feather-{{ $variation >= 0 ? 'trending-up' : 'trending-down' }} me-1"></i>{{ abs($variation) }}%
                                    </span>
                                    <span class="text-muted ms-2">vs mois dernier</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                        <i class="feather-check-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['justifiees'] ?? 0 }}</h2>
                                        <span class="text-muted">Absences justifiées</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ ($stats['total'] ?? 0) > 0 ? (($stats['justifiees'] ?? 0) / ($stats['total'] ?? 1)) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                    <span class="text-muted fs-12 mt-1 d-block">
                                        {{ ($stats['total'] ?? 0) > 0 ? round((($stats['justifiees'] ?? 0) / ($stats['total'] ?? 1)) * 100, 1) : 0 }}%
                                        du total
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CARTE ABSENCES NON JUSTIFIÉES -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-danger text-danger rounded-circle me-3">
                                        <i class="feather-alert-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['non_justifiees'] ?? 0 }}</h2>
                                        <span class="text-muted">Non justifiées</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-info me-1"></i>
                                        Avec retenues salariales
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-clock fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['en_attente'] ?? 0 }}</h2>
                                        <span class="text-muted">En attente</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        {{ $stats['a_valider'] ?? 0 }} à valider
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques Cards ] end -->

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="feather-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="feather-alert-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="feather-info me-2"></i>
                            {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="feather-alert-triangle me-2"></i>
                            {{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- [ Filtres et Recherche ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-search me-2"></i>
                                    Recherche et filtres
                                </h5>
                                <div class="card-header-action text-info">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="{{ route('admin.enseignantAbsences.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-4">
                                    <!-- Recherche avec autocomplétion -->
                                    <div class="col-lg-4">
                                        <div class="position-relative">
                                            <label class="form-label fw-semibold">Rechercher un enseignant</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Nom, matricule..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('admin.enseignantAbsences.index') }}"
                                                        class="btn btn-outline-secondary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                @endif
                                            </div>
                                            <div id="autocompleteResults"
                                                class="list-group position-absolute w-100 shadow"
                                                style="z-index: 1000; max-height: 400px; overflow-y: auto; display: none; border-radius: 8px;">
                                            </div>
                                            <small class="text-muted mt-1 d-block">
                                                <i class="feather-info me-1"></i>
                                                Tapez au moins 2 caractères
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Filtres rapides -->
                                    <div class="col-lg-8">
                                        <label class="form-label fw-semibold">Filtres rapides</label>
                                        <div class="d-flex gap-2 flex-nowrap overflow-auto pb-2">
                                            <!-- FILTRE ENSEIGNANT -->
                                            <select id="enseignantFilter" class="form-select" style="min-width: 120px; width: auto; flex: 1 1 0;">
                                                <option value="">Tous les enseignants</option>
                                                @foreach ($enseignants ?? [] as $ens)
                                                    <option value="{{ $ens->id }}" {{ request('enseignant_id') == $ens->id ? 'selected' : '' }}>
                                                        {{ $ens->nom_complet }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- FILTRE TYPE D'ABSENCE -->
                                            <select id="typeAbsenceFilter" class="form-select" style="min-width: 130px; width: auto; flex: 1 1 0;">
                                                <option value="">Type d'absence</option>
                                                @foreach ($typesAbsence ?? [] as $key => $label)
                                                    <option value="{{ $key }}" {{ request('type_absence') == $key ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- FILTRE STATUT -->
                                            <select id="statutFilter" class="form-select" style="min-width: 100px; width: auto; flex: 1 1 0;">
                                                <option value="">Statut</option>
                                                @foreach ($statuts ?? [] as $key => $label)
                                                    <option value="{{ $key }}" {{ request('statut') == $key ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- FILTRE JUSTIFIÉE -->
                                            <select id="justifieeFilter" class="form-select" style="min-width: 90px; width: auto; flex: 1 1 0;">
                                                <option value="">Justification</option>
                                                <option value="1" {{ request('justifiee') == '1' ? 'selected' : '' }}>Justifiée</option>
                                                <option value="0" {{ request('justifiee') == '0' ? 'selected' : '' }}>Non justifiée</option>
                                            </select>

                                            <!-- FILTRE RETENUE -->
                                            <select id="retenueFilter" class="form-select" style="min-width: 90px; width: auto; flex: 1 1 0;">
                                                <option value="">Retenue</option>
                                                <option value="1" {{ request('retenue_salaire') == '1' ? 'selected' : '' }}>Avec retenue</option>
                                                <option value="0" {{ request('retenue_salaire') == '0' ? 'selected' : '' }}>Sans retenue</option>
                                            </select>

                                            <!-- FILTRE ANNÉE SCOLAIRE -->
                                            <select id="anneeFilter" class="form-select" style="min-width: 100px; width: auto; flex: 1 1 0;">
                                                <option value="">Année scolaire</option>
                                                @foreach ($anneesScolaires ?? [] as $annee)
                                                    <option value="{{ $annee->id }}" {{ request('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                                                        {{ $annee->annee }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- FILTRE DATES -->
                                            <input type="date" id="dateDebutFilter" class="form-control" style="min-width: 130px; width: auto; flex: 1 1 0;" 
                                                   placeholder="Date début" value="{{ request('date_debut') }}">
                                            
                                            <input type="date" id="dateFinFilter" class="form-control" style="min-width: 130px; width: auto; flex: 1 1 0;" 
                                                   placeholder="Date fin" value="{{ request('date_fin') }}">

                                            <!-- BOUTONS -->
                                            <button id="applyFilters" class="btn btn-primary" style="min-width: 80px; flex: 0 0 auto;">
                                                <i class="feather-filter me-1"></i>OK
                                            </button>
                                            <a href="{{ route('admin.enseignantAbsences.index') }}" class="btn btn-soft-secondary text-dark" style="min-width: 80px; flex: 0 0 auto;">
                                                <i class="feather-rotate-ccw me-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request()->anyFilled(['search', 'enseignant_id', 'type_absence', 'statut', 'justifiee', 'retenue_salaire', 'annee_scolaire_id', 'date_debut', 'date_fin']))
                                    <div class="mt-3 pt-3 border-top">
                                        <span class="badge bg-primary me-2">Filtres actifs:</span>
                                        @foreach(request()->all() as $key => $value)
                                            @if($value && !in_array($key, ['page', 'sort_by', 'sort_dir']))
                                                <span class="badge bg-light text-dark me-1 mb-1">
                                                    {{ $key }}: {{ $value }}
                                                    <a href="{{ route('admin.enseignantAbsences.index', array_merge(request()->except([$key, 'page']))) }}" class="text-danger ms-1">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- [ Filtres et Recherche ] end -->

                    <!-- [ Tableau des absences ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-users me-2"></i>
                                    Liste des absences
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <!-- BOUTON NOUVELLE ABSENCE -->
                                        <div data-bs-toggle="tooltip" title="Nouvelle absence">
                                            <a href="{{ route('admin.enseignantAbsences.create') }}"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-plus"></i>
                                            </a>
                                        </div>
                                      
                                        <!-- BOUTON IMPRIMER -->
                                        <div data-bs-toggle="tooltip" title="Imprimer">
                                            <a href="javascript:void(0);" onclick="window.print()"
                                                class="avatar-text avatar-xs bg-info">
                                                <i class="feather-printer"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('admin.enseignantAbsences.create') }}"
                                                class="dropdown-item">
                                                <i class="feather-plus-circle me-2"></i>Nouvelle absence
                                            </a>
                                            <div class="dropdown-divider"></div>
                                           
                                            <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                                                <i class="feather-printer me-2"></i>Imprimer
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.enseignantAbsences.index') }}"
                                                class="dropdown-item text-warning">
                                                <i class="feather-refresh-cw me-2"></i>Actualiser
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
                                                <th scope="col" width="50">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                                    </div>
                                                </th>
                                                <th scope="col">Enseignant</th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.enseignantAbsences.index', array_merge(request()->query(), ['sort_by' => 'date_absence', 'sort_dir' => $sortBy == 'date_absence' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Date
                                                        @if ($sortBy == 'date_absence')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Type</th>
                                                <th scope="col">Heures</th>
                                                <th scope="col">Durée</th>
                                                <th scope="col">Justification</th>
                                                <th scope="col">Retenue</th>
                                                <th scope="col">Remplaçant</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($absences as $absence)
                                                <tr id="absence-row-{{ $absence->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input absence-checkbox"
                                                                type="checkbox" value="{{ $absence->id }}"
                                                                data-statut="{{ $absence->statut }}"
                                                                data-justifiee="{{ $absence->justifiee ? 'true' : 'false' }}"
                                                                data-retenue="{{ $absence->retenue_salaire ? 'true' : 'false' }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-2">
                                                            @if ($absence->enseignant && $absence->enseignant->photo_url)
                                                                <div class="avatar-image"
                                                                    style="width: 32px; height: 32px; border-radius: 50%; overflow: hidden;">
                                                                    <img src="{{ Storage::url($absence->enseignant->photo_url) }}"
                                                                        alt="{{ $absence->enseignant->nom_complet }}"
                                                                        style="width: 100%; height: 100%; object-fit: cover;">
                                                                </div>
                                                            @else
                                                                <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle">
                                                                    {{ $absence->enseignant ? substr($absence->enseignant->nom_complet, 0, 1) : '?' }}
                                                                </div>
                                                            @endif
                                                            <div>
                                                                <span class="fw-bold d-block">
                                                                    {{ $absence->enseignant->nom_complet ?? 'Enseignant inconnu' }}
                                                                </span>
                                                                <small class="text-muted">
                                                                    {{ $absence->enseignant->matricule ?? '' }}
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="fw-semibold">
                                                            {{ $absence->date_absence->format('d/m/Y') }}
                                                        </span>
                                                        @if($absence->periodeScolaire)
                                                            <small class="d-block text-muted">
                                                                {{ $absence->periodeScolaire->periode }}
                                                            </small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            $typeColors = [
                                                                'absence' => 'primary',
                                                                'retard' => 'warning',
                                                                'sortie_anticipee' => 'info',
                                                                'conge_maladie' => 'danger',
                                                                'conge_autorise' => 'success'
                                                            ];
                                                            $typeLabels = [
                                                                'absence' => 'Absence',
                                                                'retard' => 'Retard',
                                                                'sortie_anticipee' => 'Sortie anticipée',
                                                                'conge_maladie' => 'Congé maladie',
                                                                'conge_autorise' => 'Congé autorisé'
                                                            ];
                                                            $typeColor = $typeColors[$absence->type_absence] ?? 'secondary';
                                                            $typeLabel = $typeLabels[$absence->type_absence] ?? $absence->type_absence;
                                                        @endphp
                                                        <span class="badge bg-soft-{{ $typeColor }} text-{{ $typeColor }}">
                                                            {{ $typeLabel }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($absence->heure_debut && $absence->heure_fin)
                                                            <span class="d-block">{{ $absence->heure_debut->format('H:i') }}</span>
                                                            <span class="d-block text-muted">{{ $absence->heure_fin->format('H:i') }}</span>
                                                        @else
                                                            <span class="text-muted">Journée</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($absence->duree_heures)
                                                            <span class="badge bg-light text-dark">
                                                                {{ $absence->duree_heures }} h
                                                            </span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($absence->justifiee)
                                                            <span class="badge bg-soft-success text-success"
                                                                data-bs-toggle="tooltip"
                                                                title="Justifié le {{ $absence->date_justification ? $absence->date_justification->format('d/m/Y') : '' }}">
                                                                <i class="feather-check-circle me-1"></i>Oui
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-danger text-danger">
                                                                <i class="feather-x-circle me-1"></i>Non
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($absence->retenue_salaire)
                                                            <span class="badge bg-soft-warning text-warning"
                                                                data-bs-toggle="tooltip"
                                                                title="Montant: {{ number_format($absence->montant_retenu, 0, ',', ' ') }} {{ $absence->devise->code ?? '' }}">
                                                                <i class="feather-dollar-sign me-1"></i>
                                                                {{ $absence->pourcentage_retenu ?? '' }}%
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">
                                                                <i class="feather-minus-circle me-1"></i>Aucune
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($absence->remplacement_assure && $absence->remplacant)
                                                            <div class="d-flex align-items-center gap-1">
                                                                <span class="badge bg-soft-success text-success">
                                                                    <i class="feather-user-check me-1"></i>Oui
                                                                </span>
                                                                <small class="text-muted d-block">
                                                                    {{ $absence->remplacant->nom_complet }}
                                                                </small>
                                                            </div>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">
                                                                <i class="feather-user-x me-1"></i>Non
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            $statutColor = [
                                                                'brouillon' => 'secondary',
                                                                'valide' => 'success',
                                                                'annule' => 'danger'
                                                            ][$absence->statut] ?? 'secondary';
                                                            $statutLibelle = [
                                                                'brouillon' => 'Brouillon',
                                                                'valide' => 'Validé',
                                                                'annule' => 'Annulé'
                                                            ][$absence->statut] ?? $absence->statut;
                                                        @endphp
                                                        <span class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                                            {{ $statutLibelle }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <!-- VOIR DÉTAILS -->
                                                                <a href="{{ route('admin.enseignantAbsences.show', $absence->id) }}" class="dropdown-item">
                                                                    <i class="feather-eye me-2"></i>Détails
                                                                </a>

                                                                @if($absence->statut === 'brouillon')
                                                                    <div class="dropdown-divider"></div>

                                                                    <!-- MODIFIER -->
                                                                    <a href="{{ route('admin.enseignantAbsences.edit', $absence->id) }}" class="dropdown-item">
                                                                        <i class="feather-edit me-2"></i>Modifier
                                                                    </a>

                                                                    <!-- VALIDER -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-success valider-absence"
                                                                        data-id="{{ $absence->id }}"
                                                                        data-nom="{{ $absence->enseignant->nom_complet ?? '' }}"
                                                                        data-date="{{ $absence->date_absence->format('d/m/Y') }}">
                                                                        <i class="feather-check-circle me-2"></i>Valider
                                                                    </button>

                                                                    <div class="dropdown-divider"></div>

                                                                    <!-- JUSTIFIER (si non justifiée) -->
                                                                    @if(!$absence->justifiee)
                                                                        <button type="button"
                                                                            class="dropdown-item text-info justifier-absence"
                                                                            data-id="{{ $absence->id }}"
                                                                            data-nom="{{ $absence->enseignant->nom_complet ?? '' }}">
                                                                            <i class="feather-file-text me-2"></i>Justifier
                                                                        </button>
                                                                    @endif

                                                                    <!-- SUPPRIMER -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-danger delete-absence"
                                                                        data-id="{{ $absence->id }}"
                                                                        data-nom="{{ $absence->enseignant->nom_complet ?? '' }}">
                                                                        <i class="feather-trash-2 me-2"></i>Supprimer
                                                                    </button>
                                                                @elseif($absence->statut === 'valide')
                                                                    <div class="dropdown-divider"></div>

                                                                    <!-- REJETER/ANNULER -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-warning rejeter-absence"
                                                                        data-id="{{ $absence->id }}"
                                                                        data-nom="{{ $absence->enseignant->nom_complet ?? '' }}">
                                                                        <i class="feather-x-circle me-2"></i>Annuler
                                                                    </button>

                                                                    <!-- AJOUTER/RETIRER JUSTIFICATION -->
                                                                    @if(!$absence->justifiee)
                                                                        <button type="button"
                                                                            class="dropdown-item text-info justifier-absence"
                                                                            data-id="{{ $absence->id }}">
                                                                            <i class="feather-file-text me-2"></i>Justifier
                                                                        </button>
                                                                    @endif
                                                                @endif

                                                                @if($absence->statut === 'annule' && Auth::user()->can('modifier_absences_enseignants'))
                                                                    <div class="dropdown-divider"></div>
                                                                    <button type="button"
                                                                        class="dropdown-item text-success restaurer-absence"
                                                                        data-id="{{ $absence->id }}">
                                                                        <i class="feather-refresh-cw me-2"></i>Restaurer
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="11" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-calendar fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucune absence trouvée</p>
                                                            <p class="fs-13 mb-3">Aucune absence ne correspond à vos critères de recherche.</p>
                                                            <div class="d-flex justify-content-center gap-2">
                                                                <a href="{{ route('admin.enseignantAbsences.create') }}"
                                                                    class="btn btn-success btn-sm mt-2">
                                                                    <i class="feather-plus-circle me-1"></i>Nouvelle absence
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($absences->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $absences->firstItem() }} à {{ $absences->lastItem() }}
                                            sur {{ $absences->total() }} absences
                                        </div>
                                        <div>
                                            {{ $absences->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des absences ] end -->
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

    <!-- ============ BOUTON FLOTTANT D'ACTIONS DE MASSE ============ -->
    <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0"
            style="border-radius: 16px; background: white; min-width: 400px; animation: slideIn 0.3s ease;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 absence(s) sélectionnée(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;"></span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <!-- BOUTON VALIDATION DE MASSE -->
                    <button type="button" id="massValiderBtn" class="btn btn-success flex-fill" style="display: none;">
                        <i class="feather-check-circle me-2"></i>Valider (<span id="validerCount">0</span>)
                    </button>

                    <!-- BOUTON JUSTIFICATION DE MASSE -->
                    <button type="button" id="massJustifierBtn" class="btn btn-info flex-fill" style="display: none;">
                        <i class="feather-file-text me-2"></i>Justifier (<span id="justifierCount">0</span>)
                    </button>

                    <!-- BOUTON SUPPRESSION DE MASSE -->
                    <button type="button" id="massDeleteBtn" class="btn btn-danger flex-fill" style="display: none;">
                        <i class="feather-trash-2 me-2"></i>Supprimer (<span id="deleteCount">0</span>)
                    </button>

                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>

                <div class="mt-2 text-end">
                    <small class="text-muted">
                        <i class="feather-info me-1"></i>
                        <span id="massEditHint">Sélectionnez des absences pour des actions groupées</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION VALIDATION -->
    <div class="modal fade" id="validerAbsenceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la validation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir valider l'absence de <strong id="validerAbsenceName"></strong> du <strong id="validerAbsenceDate"></strong> ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="validerAbsenceForm" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success">
                            <i class="feather-check-circle me-2"></i>Valider
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION REJET -->
    <div class="modal fade" id="rejeterAbsenceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer l'annulation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir annuler l'absence de <strong id="rejeterAbsenceName"></strong> ?</p>
                    <div class="mb-3">
                        <label class="form-label">Motif d'annulation</label>
                        <textarea class="form-control" id="motifRejet" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="rejeterAbsenceForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="motif_rejet" id="motifRejetInput">
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-x-circle me-2"></i>Annuler
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION JUSTIFICATION -->
    <div class="modal fade" id="justifierAbsenceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-info">Justifier l'absence</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Fournir un justificatif pour l'absence de <strong id="justifierAbsenceName"></strong></p>
                    
                    <div class="mb-3">
                        <label class="form-label">Document justificatif (URL)</label>
                        <input type="url" class="form-control" id="documentJustificatif" placeholder="https://...">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Date de justification</label>
                        <input type="date" class="form-control" id="dateJustification" value="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="justifierAbsenceForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="document_justificatif_url" id="documentJustificatifInput">
                        <input type="hidden" name="date_justification" id="dateJustificationInput">
                        <button type="submit" class="btn btn-info">
                            <i class="feather-file-text me-2"></i>Justifier
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION SUPPRESSION -->
    <div class="modal fade" id="deleteAbsenceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer l'absence de <strong id="deleteAbsenceName"></strong> ?</p>
                    <p class="text-danger mb-0">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Cette action est irréversible.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deleteAbsenceForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="feather-trash-2 me-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL VALIDATION MULTIPLE -->
    <div class="modal fade" id="massValiderModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la validation multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir valider <strong id="massValiderCount">0</strong> absence(s) ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massValiderForm" method="POST" action="{{ route('admin.enseignantAbsences.mass.valider') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="absence_ids" id="massValiderIds">
                        <button type="submit" class="btn btn-success">
                            <i class="feather-check-circle me-2"></i>Valider
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL JUSTIFICATION MULTIPLE -->
    <div class="modal fade" id="massJustifierModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-info">Justification multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Justifier <strong id="massJustifierCount">0</strong> absence(s) ?</p>
                    
                    <div class="mb-3">
                        <label class="form-label">Document justificatif (URL)</label>
                        <input type="url" class="form-control" id="massDocumentJustificatif" placeholder="https://...">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Date de justification</label>
                        <input type="date" class="form-control" id="massDateJustification" value="{{ date('Y-m-d') }}">
                    </div>
                    
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Ce justificatif sera appliqué à toutes les absences sélectionnées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" id="confirmMassJustifier" class="btn btn-info">
                        <i class="feather-file-text me-2"></i>Justifier
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL SUPPRESSION MULTIPLE -->
    <div class="modal fade" id="massDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer la suppression multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer <strong id="massDeleteCount">0</strong> absence(s) ?</p>
                    <p class="text-danger mb-0">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Cette action est irréversible.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massDeleteForm" method="POST" action="{{ route('admin.enseignantAbsences.mass.destroy') }}">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="absence_ids" id="massDeleteIds">
                        <button type="submit" class="btn btn-danger">
                            <i class="feather-trash-2 me-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <style>
        .avatar-image img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .avatar-text.avatar-sm {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 84, 209, 0.05);
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
        }

        .fs-12 {
            font-size: 12px;
        }

        .fs-24 {
            font-size: 24px;
        }

        .fs-40 {
            font-size: 40px;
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

        .avatar-text.avatar-xs {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-text.avatar-md {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .avatar-text.avatar-lg {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        td {
            vertical-align: middle;
        }

        .card.expanded {
            position: fixed !important;
            top: 20px !important;
            left: 20px !important;
            right: 20px !important;
            bottom: 20px !important;
            width: auto !important;
            height: auto !important;
            max-width: none !important;
            z-index: 1050 !important;
            margin: 0 !important;
            overflow: auto !important;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.2) !important;
        }

        .card.expanded .table-responsive {
            height: calc(100vh - 200px) !important;
            overflow-y: auto !important;
        }

        .pagination {
            margin-bottom: 0;
            gap: 5px;
        }

        .page-item .page-link {
            color: #3454d1;
            border-radius: 6px !important;
            margin: 0 2px;
            border: 1px solid #dee2e6;
            padding: 0.5rem 0.85rem;
        }

        .page-item.active .page-link {
            background-color: #3454d1;
            border-color: #3454d1;
            color: white;
        }

        .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #fff;
            border-color: #dee2e6;
        }

        #autocompleteResults .list-group-item {
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            border-bottom: 1px solid #e9ecef;
            padding: 12px 16px;
        }

        #autocompleteResults .list-group-item:hover {
            background-color: #f8f9fc;
            transform: translateX(5px);
        }

        .progress {
            background-color: rgba(52, 84, 209, 0.1);
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }

        .dropdown-menu button.dropdown-item {
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            padding: 0.25rem 1rem;
            font-size: 0.875rem;
        }

        .dropdown-menu button.dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-menu button.dropdown-item.text-warning:hover {
            background-color: #ffc107 !important;
            color: white !important;
        }

        .dropdown-menu button.dropdown-item.text-success:hover {
            background-color: #198754 !important;
            color: white !important;
        }

        .dropdown-menu button.dropdown-item.text-info:hover {
            background-color: #0dcaf0 !important;
            color: white !important;
        }

        .dropdown-menu button.dropdown-item.text-danger:hover {
            background-color: #dc3545 !important;
            color: white !important;
        }

        tr.table-active {
            background-color: rgba(52, 84, 209, 0.05) !important;
        }

        @keyframes slideIn {
            from {
                transform: translateY(100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // ============ INITIALISATION ============
            $('[data-bs-toggle="tooltip"]').tooltip();

            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // ============ AUTOCOMPLÉTION ENSEIGNANTS ============
            let searchTimeout;
            const searchInput = $('#searchInput');
            const autocompleteResults = $('#autocompleteResults');

            searchInput.on('input', function() {
                const term = $(this).val().trim();
                clearTimeout(searchTimeout);

                if (term.length < 2) {
                    autocompleteResults.hide();
                    return;
                }

                searchTimeout = setTimeout(function() {
                    $.ajax({
                        url: '{{ route('admin.enseignants.search') }}',
                        method: 'GET',
                        data: { q: term },
                        success: function(data) {
                            if (data.length === 0) {
                                autocompleteResults.html(`
                                    <div class="list-group-item text-center text-muted">
                                        <i class="feather-search me-2"></i>Aucun résultat trouvé
                                    </div>
                                `).show();
                                return;
                            }

                            let html = '';
                            data.forEach(function(enseignant) {
                                html += `
                                    <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                                       data-id="${enseignant.id}" 
                                       data-nom="${enseignant.nom_complet}">
                                        <div class="flex-shrink-0">
                                            ${enseignant.photo_url ? 
                                                `<div class="avatar-image" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden;">
                                                    <img src="${enseignant.photo_url}" alt="${enseignant.nom_complet}" style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>` : 
                                                `<div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                                    ${enseignant.nom_complet ? enseignant.nom_complet.charAt(0).toUpperCase() : 'E'}
                                                </div>`
                                            }
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <strong>${enseignant.nom_complet}</strong>
                                                <small class="text-muted">
                                                    <span class="badge bg-soft-primary text-primary">${enseignant.matricule || 'N/A'}</span>
                                                </small>
                                            </div>
                                        </div>
                                    </a>
                                `;
                            });

                            autocompleteResults.html(html).show();
                        },
                        error: function() {
                            autocompleteResults.hide();
                        }
                    });
                }, 300);
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#searchInput, #autocompleteResults').length) {
                    autocompleteResults.hide();
                }
            });

            $(document).on('click', '.search-result', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $('#enseignantFilter').val($(this).data('id'));
                $('#applyFilters').click();
                autocompleteResults.hide();
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    $('#applyFilters').click();
                }
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.enseignantAbsences.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const enseignant = $('#enseignantFilter').val();
                if (enseignant) params.push('enseignant_id=' + enseignant);

                const typeAbsence = $('#typeAbsenceFilter').val();
                if (typeAbsence) params.push('type_absence=' + typeAbsence);

                const statut = $('#statutFilter').val();
                if (statut) params.push('statut=' + statut);

                const justifiee = $('#justifieeFilter').val();
                if (justifiee !== '') params.push('justifiee=' + justifiee);

                const retenue = $('#retenueFilter').val();
                if (retenue !== '') params.push('retenue_salaire=' + retenue);

                const annee = $('#anneeFilter').val();
                if (annee) params.push('annee_scolaire_id=' + annee);

                const dateDebut = $('#dateDebutFilter').val();
                if (dateDebut) params.push('date_debut=' + dateDebut);

                const dateFin = $('#dateFinFilter').val();
                if (dateFin) params.push('date_fin=' + dateFin);

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.enseignantAbsences.index') }}';
                }
            });

            // ============ SÉLECTION DE MASSE ============
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            const selectedCountBadge = $('#selectedCountBadge');
            const selectedStatsBadge = $('#selectedStatsBadge');
            const massValiderBtn = $('#massValiderBtn');
            const massJustifierBtn = $('#massJustifierBtn');
            const massDeleteBtn = $('#massDeleteBtn');
            const validerCount = $('#validerCount');
            const justifierCount = $('#justifierCount');
            const deleteCount = $('#deleteCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');
            const massEditHint = $('#massEditHint');

            function updateMassActions() {
                const checkedCheckboxes = $('.absence-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let brouillons = 0;
                    valides = 0;
                    annules = 0;
                    nonJustifiees = 0;

                    checkedCheckboxes.each(function() {
                        const statut = $(this).data('statut');
                        const justifiee = $(this).data('justifiee') === 'true';

                        if (statut === 'brouillon') brouillons++;
                        else if (statut === 'valide') valides++;
                        else if (statut === 'annule') annules++;

                        if (!justifiee) nonJustifiees++;
                    });

                    selectedCountBadge.text(`${count} absence(s) sélectionnée(s)`);

                    if (brouillons > 0 && valides > 0) {
                        selectedStatsBadge.text('Mixte (brouillon/validé)').show();
                        massValiderBtn.hide();
                        massJustifierBtn.hide();
                        massDeleteBtn.hide();
                        massEditHint.html('Sélectionnez des absences du même statut');
                    } else {
                        selectedStatsBadge.hide();

                        if (brouillons > 0) {
                            massValiderBtn.show();
                            validerCount.text(brouillons);
                            
                            if (nonJustifiees > 0) {
                                massJustifierBtn.show();
                                justifierCount.text(nonJustifiees);
                            } else {
                                massJustifierBtn.hide();
                            }
                            
                            massDeleteBtn.show();
                            deleteCount.text(brouillons);
                            
                            massEditHint.html('Validation: ' + brouillons + ' · Justification: ' + nonJustifiees + ' · Suppression: ' + brouillons);
                        } else if (valides > 0) {
                            massValiderBtn.hide();
                            
                            if (nonJustifiees > 0) {
                                massJustifierBtn.show();
                                justifierCount.text(nonJustifiees);
                                massEditHint.html('Justification: ' + nonJustifiees);
                            } else {
                                massJustifierBtn.hide();
                                massEditHint.html('Aucune action disponible');
                            }
                            
                            massDeleteBtn.hide();
                        } else {
                            massValiderBtn.hide();
                            massJustifierBtn.hide();
                            massDeleteBtn.hide();
                            massEditHint.html('Aucune action disponible');
                        }
                    }

                    massActionsFab.show();
                    $('tr').removeClass('table-active');
                    checkedCheckboxes.each(function() {
                        $(this).closest('tr').addClass('table-active');
                    });
                } else {
                    massActionsFab.hide();
                    $('tr').removeClass('table-active');
                }
            }

            selectAllCheckbox.on('change', function() {
                const isChecked = $(this).prop('checked');
                $('.absence-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            $(document).on('change', '.absence-checkbox', function() {
                const allChecked = $('.absence-checkbox:checked').length === $('.absence-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.absence-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ VALIDATION INDIVIDUELLE ============
            $(document).on('click', '.valider-absence', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const absenceId = $(this).data('id');
                const absenceName = $(this).data('nom');
                const absenceDate = $(this).data('date');

                $('#validerAbsenceName').text(absenceName);
                $('#validerAbsenceDate').text(absenceDate);
                $('#validerAbsenceForm').attr('action', '/admin/enseignant-absences/' + absenceId + '/valider');
                new bootstrap.Modal(document.getElementById('validerAbsenceModal')).show();
            });

            // ============ REJET INDIVIDUEL ============
            $(document).on('click', '.rejeter-absence', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const absenceId = $(this).data('id');
                const absenceName = $(this).data('nom');

                $('#rejeterAbsenceName').text(absenceName);
                $('#rejeterAbsenceForm').attr('action', '/admin/enseignant-absences/' + absenceId + '/rejeter');
                new bootstrap.Modal(document.getElementById('rejeterAbsenceModal')).show();
            });

            $('#motifRejet').on('input', function() {
                $('#motifRejetInput').val($(this).val());
            });

            // ============ JUSTIFICATION INDIVIDUELLE ============
            $(document).on('click', '.justifier-absence', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const absenceId = $(this).data('id');
                const absenceName = $(this).data('nom');

                $('#justifierAbsenceName').text(absenceName);
                $('#justifierAbsenceForm').attr('action', '/admin/enseignant-absences/' + absenceId + '/justifier');
                new bootstrap.Modal(document.getElementById('justifierAbsenceModal')).show();
            });

            $('#documentJustificatif, #dateJustification').on('input change', function() {
                $('#documentJustificatifInput').val($('#documentJustificatif').val());
                $('#dateJustificationInput').val($('#dateJustification').val());
            });

            // ============ SUPPRESSION INDIVIDUELLE ============
            $(document).on('click', '.delete-absence', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const absenceId = $(this).data('id');
                const absenceName = $(this).data('nom');

                $('#deleteAbsenceName').text(absenceName);
                $('#deleteAbsenceForm').attr('action', '/admin/enseignant-absences/' + absenceId);
                new bootstrap.Modal(document.getElementById('deleteAbsenceModal')).show();
            });

            // ============ ACTIONS DE MASSE ============
            massValiderBtn.on('click', function() {
                const selectedIds = [];
                $('.absence-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massValiderCount').text(selectedIds.length);
                $('#massValiderIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massValiderModal')).show();
            });

            massDeleteBtn.on('click', function() {
                const selectedIds = [];
                $('.absence-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massDeleteCount').text(selectedIds.length);
                $('#massDeleteIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massDeleteModal')).show();
            });

            massJustifierBtn.on('click', function() {
                const selectedIds = [];
                const nonJustifiees = [];

                $('.absence-checkbox:checked').each(function() {
                    const justifiee = $(this).data('justifiee') === 'true';
                    if (!justifiee) {
                        nonJustifiees.push($(this).val());
                    }
                });

                if (nonJustifiees.length === 0) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Information',
                        text: 'Toutes les absences sélectionnées sont déjà justifiées.'
                    });
                    return;
                }

                $('#massJustifierCount').text(nonJustifiees.length);
                $('#confirmMassJustifier').data('ids', nonJustifiees);
                new bootstrap.Modal(document.getElementById('massJustifierModal')).show();
            });

            $('#confirmMassJustifier').on('click', function() {
                const ids = $(this).data('ids');
                const documentUrl = $('#massDocumentJustificatif').val();
                const dateJustification = $('#massDateJustification').val();

                if (!documentUrl || !dateJustification) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez fournir l\'URL du document et la date de justification.'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Justification en cours...',
                    text: 'Veuillez patienter',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                let success = 0;
                let errors = 0;
                let promises = [];

                ids.forEach(function(id) {
                    promises.push(
                        $.ajax({
                            url: '/admin/enseignant-absences/' + id + '/justifier',
                            method: 'PUT',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            data: {
                                document_justificatif_url: documentUrl,
                                date_justification: dateJustification
                            }
                        }).then(function() {
                            success++;
                        }).catch(function() {
                            errors++;
                        })
                    );
                });

                Promise.all(promises).then(function() {
                    Swal.close();
                    bootstrap.Modal.getInstance(document.getElementById('massJustifierModal')).hide();

                    Swal.fire({
                        icon: 'success',
                        title: 'Justifications enregistrées',
                        html: `<strong>${success}</strong> absence(s) justifiée(s) avec succès.<br>
                               ${errors > 0 ? `<span class="text-warning">${errors} erreur(s)</span>` : ''}`,
                        confirmButtonColor: '#3454d1'
                    }).then(() => {
                        location.reload();
                    });
                });
            });

            // ============ RACCOURCIS CLAVIER ============
            $(document).on('keydown', function(e) {
                if (e.ctrlKey && e.key === 'f') {
                    e.preventDefault();
                    $('#searchInput').focus();
                }

                if (e.key === 'Escape') {
                    $('.modal').modal('hide');
                }
            });
        });
    </script>
@endpush