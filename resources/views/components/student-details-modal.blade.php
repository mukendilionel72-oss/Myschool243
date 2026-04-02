<div class="container-fluid">
    <!-- En-tête avec photo à gauche, infos rapides et statut à droite -->
    <div class="row mb-4">
        <!-- Partie gauche: Photo + infos de base depuis inscription -->
        <div class="col-md-8">
            <div class="d-flex align-items-center">
                <div class="avatar-image me-3">
                    @php
                        $photoPath = $eleve->inscription->photo_path_eleve ?? null;
                    @endphp
                    
                    @if ($photoPath)
                        <img src="{{ asset('storage/' . $photoPath) }}" 
                             alt="{{ $eleve->inscription->nom_complet_eleve ?? '' }}" 
                             class="img-fluid rounded-circle" 
                             style="width: 80px; height: 80px; object-fit: cover;">
                    @else
                        <div class="avatar-text bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px; font-size: 32px;">
                            {{ strtoupper(substr($eleve->inscription->nom_complet_eleve ?? 'E', 0, 1)) }}
                        </div>
                    @endif
                </div>
                <div>
                    <h4 class="mb-1">
                        {{ $eleve->inscription->nom_complet_eleve ?? 'Non spécifié' }}
                    </h4>
                    <p class="text-muted mb-0">
                        <strong>Matricule:</strong> {{ $eleve->matricule ?? 'N/A' }}
                    </p>
                    <p class="text-muted mb-0">
                        <strong>Sexe:</strong> 
                        @if($eleve->inscription && $eleve->inscription->sexe_eleve == 'M')
                            Masculin
                        @elseif($eleve->inscription && $eleve->inscription->sexe_eleve == 'F')
                            Féminin
                        @else
                            Non spécifié
                        @endif
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Partie droite: Statut de l'élève -->
        <div class="col-md-4 text-end">
            @php
                $statutColors = [
                    'actif' => 'success',
                    'abandon' => 'danger',
                    'transfere' => 'warning',
                    'exclu' => 'danger',
                    'diplome' => 'primary',
                    'redouble' => 'warning',
                    'passe' => 'info',
                ];
                $statut = $eleve->statut ?? 'actif';
                $color = $statutColors[$statut] ?? 'secondary';
                $statutText = [
                    'actif' => 'Actif',
                    'abandon' => 'Abandon',
                    'transfere' => 'Transféré',
                    'exclu' => 'Exclu',
                    'diplome' => 'Diplômé',
                    'redouble' => 'Redouble',
                    'passe' => 'Passé',
                ];
            @endphp
            <span class="badge bg-{{ $color }} fs-6 p-2">
                {{ $statutText[$statut] ?? ucfirst($statut) }}
            </span>
        </div>
    </div>

    <!-- Onglets principaux -->
    <ul class="nav nav-tabs mb-3" id="studentTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab">
                <i class="feather-user me-2"></i>Informations personnelles
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="school-tab" data-bs-toggle="tab" data-bs-target="#school" type="button" role="tab">
                <i class="feather-book me-2"></i>Informations scolaires
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="inscription-tab" data-bs-toggle="tab" data-bs-target="#inscription" type="button" role="tab">
                <i class="feather-file-text me-2"></i>Détails de l'inscription
            </button>
        </li>
    </ul>
    
    <!-- Contenu des onglets principaux -->
    <div class="tab-content" id="studentTabContent">
        <!-- Onglet 1: Informations personnelles avec Élève à gauche et Parent à droite -->
        <div class="tab-pane fade show active" id="personal" role="tabpanel">
            <div class="card border-0">
                <div class="card-body">
                    <div class="row">
                        <!-- Colonne ÉLÈVE - gauche avec son titre intégré -->
                        <div class="col-md-6 border-end">
                            <h5 class="card-title mb-3">
                                <i class="feather-user me-2 text-primary"></i>Élève
                            </h5>
                            <div class="row">
                                <div class="col-md-12">
                                    <p class="mb-3">
                                        <strong class="d-block text-muted mb-1">Date de naissance</strong>
                                        {{ $eleve->inscription && $eleve->inscription->date_naissance_eleve ? \Carbon\Carbon::parse($eleve->inscription->date_naissance_eleve)->format('d/m/Y') : 'Non spécifiée' }}
                                    </p>
                                    <p class="mb-3">
                                        <strong class="d-block text-muted mb-1">Lieu de naissance</strong>
                                        {{ $eleve->inscription->lieu_naissance_eleve ?? 'Non spécifié' }}
                                    </p>
                                    <p class="mb-3">
                                        <strong class="d-block text-muted mb-1">Nationalité</strong>
                                        {{ $eleve->inscription->nationalite_eleve ?? 'Non spécifiée' }}
                                    </p>
                                    <p class="mb-3">
                                        <strong class="d-block text-muted mb-1">Téléphone (urgence)</strong>
                                        {{ $eleve->inscription->telephone_urgence ?? 'Non spécifié' }}
                                    </p>
                                    <p class="mb-3">
                                        <strong class="d-block text-muted mb-1">Adresse</strong>
                                        {{ $eleve->inscription->adresse_eleve ?? 'Non spécifiée' }}
                                    </p>
                                    @if($eleve->inscription && $eleve->inscription->informations_sante)
                                    <p class="mb-3">
                                        <strong class="d-block text-muted mb-1">Informations santé</strong>
                                        <span class="text-danger">{{ $eleve->inscription->informations_sante }}</span>
                                    </p>
                                    @endif
                                    @if($eleve->inscription && $eleve->inscription->informations_alimentation)
                                    <p class="mb-3">
                                        <strong class="d-block text-muted mb-1">Informations alimentation</strong>
                                        <span class="text-warning">{{ $eleve->inscription->informations_alimentation }}</span>
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Colonne PARENT - droite avec son titre en haut à droite -->
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end mb-3">
                                <h5 class="card-title mb-0">
                                    Parent / Tuteur <i class="feather-users ms-2 text-primary"></i>
                                </h5>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <p class="mb-3">
                                        <strong class="d-block text-muted mb-1">Nom complet</strong>
                                        {{ $eleve->inscription->nom_complet_parent ?? 'Non spécifié' }}
                                    </p>
                                    <p class="mb-3">
                                        <strong class="d-block text-muted mb-1">Lien légal</strong>
                                        @if($eleve->inscription && $eleve->inscription->lien_legal)
                                            @if($eleve->inscription->lien_legal == 'pere')
                                                Père
                                            @elseif($eleve->inscription->lien_legal == 'mere')
                                                Mère
                                            @elseif($eleve->inscription->lien_legal == 'tuteur')
                                                Tuteur
                                            @else
                                                {{ ucfirst($eleve->inscription->lien_legal) }}
                                            @endif
                                        @else
                                            Non spécifié
                                        @endif
                                    </p>
                                    <p class="mb-3">
                                        <strong class="d-block text-muted mb-1">Profession</strong>
                                        {{ $eleve->inscription->profession_parent ?? 'Non spécifiée' }}
                                    </p>
                                    <p class="mb-3">
                                        <strong class="d-block text-muted mb-1">Téléphone</strong>
                                        {{ $eleve->inscription->telephone_parent ?? 'Non spécifié' }}
                                    </p>
                                    <p class="mb-3">
                                        <strong class="d-block text-muted mb-1">Email</strong>
                                        {{ $eleve->inscription->email_parent ?? 'Non spécifié' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Onglet 2: Informations scolaires -->
        <div class="tab-pane fade" id="school" role="tabpanel">
            <div class="card border-0">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="feather-book me-2 text-primary"></i>Informations scolaires
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-3">
                                <strong class="d-block text-muted mb-1">Classe actuelle</strong>
                                @if ($eleve->class)
                                    @php
                                        $parts = [];
                                        
                                        if ($eleve->class->nom) {
                                            $parts[] = $eleve->class->nom;
                                        }
                                        
                                        if ($eleve->class->section_lettre) {
                                            $parts[] = $eleve->class->section_lettre;
                                        }
                                        
                                        if ($eleve->class->section && $eleve->class->section->nom_section) {
                                            $nomSection = $eleve->class->section->nom_section;
                                            if (!str_contains(strtolower($eleve->class->nom), strtolower($nomSection))) {
                                                $parts[] = $nomSection;
                                            }
                                        }
                                        
                                        $classeText = implode(' ', $parts);
                                        
                                        if ($eleve->class->salle) {
                                            $classeText .= ' (Salle ' . $eleve->class->salle . ')';
                                        }
                                    @endphp
                                    <span class="fw-bold">{{ $classeText ?: $eleve->class->nom }}</span>
                                @else
                                    <span class="text-muted">Non assigné</span>
                                @endif
                            </p>
                            <p class="mb-3">
                                <strong class="d-block text-muted mb-1">Date d'inscription</strong>
                                {{ $eleve->date_inscription ? \Carbon\Carbon::parse($eleve->date_inscription)->format('d/m/Y') : 'Non spécifiée' }}
                            </p>
                            <p class="mb-3">
                                <strong class="d-block text-muted mb-1">Date d'entrée</strong>
                                {{ $eleve->date_entree ? \Carbon\Carbon::parse($eleve->date_entree)->format('d/m/Y') : 'Non spécifiée' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-3">
                                <strong class="d-block text-muted mb-1">Régime</strong>
                                @php
                                    $regimeText = [
                                        'interne' => 'Interne',
                                        'demi_pension' => 'Demi-pension',
                                        'externe' => 'Externe',
                                    ];
                                @endphp
                                <span class="badge bg-soft-info text-info fs-6">
                                    {{ $regimeText[$eleve->regime] ?? ucfirst($eleve->regime ?? 'Non spécifié') }}
                                </span>
                            </p>
                            <p class="mb-3">
                                <strong class="d-block text-muted mb-1">Statut</strong>
                                <span class="badge bg-soft-{{ $color }} text-{{ $color }} fs-6">
                                    {{ $statutText[$eleve->statut] ?? ucfirst($eleve->statut ?? 'Non spécifié') }}
                                </span>
                            </p>
                            @if($eleve->classe_actuelle_id && $eleve->class && $eleve->class->effectif_max)
                            <p class="mb-3">
                                <strong class="d-block text-muted mb-1">Effectif de la classe</strong>
                                {{ $eleve->class->effectif_max ?? 'Non spécifié' }} élèves max
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Onglet 3: Détails de l'inscription -->
        <div class="tab-pane fade" id="inscription" role="tabpanel">
            <div class="card border-0">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="feather-file-text me-2 text-primary"></i>Détails de l'inscription
                    </h5>
                    @if($eleve->inscription)
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-3">
                                    <strong class="d-block text-muted mb-1">École de provenance</strong>
                                    {{ $eleve->inscription->ecole_provenance ?? 'Non spécifiée' }}
                                </p>
                                <p class="mb-3">
                                    <strong class="d-block text-muted mb-1">Classe d'origine</strong>
                                    {{ $eleve->inscription->classe_provenance ?? 'Non spécifiée' }}
                                </p>
                                @if($eleve->inscription->pourcentage_provenance)
                                <p class="mb-3">
                                    <strong class="d-block text-muted mb-1">Pourcentage obtenu</strong>
                                    {{ $eleve->inscription->pourcentage_provenance }}%
                                </p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <p class="mb-3">
                                    <strong class="d-block text-muted mb-1">Classe sollicitée</strong>
                                    @if($eleve->inscription->class)
                                        {{ $eleve->inscription->class->nom ?? 'Non spécifiée' }}
                                    @else
                                        Non spécifiée
                                    @endif
                                </p>
                                <p class="mb-3">
                                    <strong class="d-block text-muted mb-1">Année scolaire</strong>
                                    {{ $eleve->inscription->annees_scolaire->annee ?? 'Non spécifiée' }}
                                </p>
                                <p class="mb-3">
                                    <strong class="d-block text-muted mb-1">Statut de l'inscription</strong>
                                    <span class="badge bg-soft-primary text-primary">
                                        @php
                                            $statutInscription = [
                                                'nouvelle' => 'Nouvelle',
                                                'en_traitement' => 'En traitement',
                                                'test_programme' => 'Test programmé',
                                                'test_passe' => 'Test passé',
                                                'admis' => 'Admis',
                                                'non_admis' => 'Non admis',
                                                'frais_payes' => 'Frais payés',
                                                'inscription_validee' => 'Validée',
                                                'desistee' => 'Désistée',
                                                'abandonnee' => 'Abandonnée',
                                                'refusee' => 'Refusée',
                                                'annulee' => 'Annulée'
                                            ];
                                        @endphp
                                        {{ $statutInscription[$eleve->inscription->statut_inscription] ?? ucfirst(str_replace('_', ' ', $eleve->inscription->statut_inscription)) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="feather-alert-circle fs-24 text-muted mb-2"></i>
                            <p class="text-muted">Aucune information d'inscription disponible</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Style pour la hauteur du modal */
.modal-content {
    max-height: 80vh;
    overflow-y: auto;
}

.modal-body {
    max-height: 70vh;
    overflow-y: auto;
    padding-right: 15px;
}

/* Personnalisation de la scrollbar */
.modal-body::-webkit-scrollbar {
    width: 6px;
}

.modal-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb:hover {
    background: #a1a1a1;
}

.nav-tabs .nav-link {
    color: #6c757d;
    font-weight: 500;
    border: none;
    border-bottom: 2px solid transparent;
    padding: 0.75rem 1rem;
    transition: all 0.2s ease;
}

.nav-tabs .nav-link:hover {
    border-color: transparent;
    color: #3454d1;
}

.nav-tabs .nav-link.active {
    color: #3454d1;
    background-color: transparent;
    border-bottom: 2px solid #3454d1;
}

.card {
    border-radius: 0.5rem;
}

.card.border-0 {
    box-shadow: none;
}

.text-muted.mb-1 {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.border-end {
    border-right: 1px solid #dee2e6 !important;
}

/* Style pour le titre Parent aligné à droite */
.d-flex.justify-content-end {
    width: 100%;
}

.card-title i {
    font-size: 1.1rem;
}
</style>