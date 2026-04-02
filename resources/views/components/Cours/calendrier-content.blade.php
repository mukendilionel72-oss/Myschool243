@php
    use Carbon\Carbon;
    
    // Définir les jours de la semaine
    $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
    
    // Calculer les dates de la semaine en fonction de l'offset
    $today = Carbon::now();
    $startOfWeek = $today->copy()->startOfWeek(Carbon::MONDAY)->addWeeks($offset ?? 0);
    
    $dates = [];
    foreach ($joursSemaine as $index => $jour) {
        $dates[$jour] = $startOfWeek->copy()->addDays($index)->format('d/m/Y');
    }
    
    // Récupérer tous les créneaux horaires uniques des cours filtrés
    $tousCours = collect($cours)->flatten();
    $heures = $tousCours->map(function($c) {
        return Carbon::parse($c->heure_debut)->format('H:i');
    })->unique()->sort()->values()->toArray();
    
    // Récupérer les informations de l'établissement
    $etablissement = App\Models\Etablissement::find(session('etablissement_id') ?? 1);
    $anneeScolaire = App\Models\AnneesScolaire::where('statut', 'en_cours')->first();
    
    // Vérifier si des filtres sont appliqués
    $filtresActifs = !empty(array_filter($filtres ?? []));
@endphp

<!-- Conteneur principal avec data-offset et données pour l'impression -->
<div id="calendrierContent" 
     data-offset="{{ $offset ?? 0 }}"
     data-filtres="{{ json_encode($filtres ?? []) }}"
     data-total-cours="{{ $tousCours->count() }}">
    
    <!-- Filtres du calendrier avec boutons réinitialiser et prévisualiser -->
    <div class="calendrier-filtres mb-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-3">
                <select class="form-select form-select-sm" id="calendrierClasseFilter" onchange="appliquerFiltresCalendrier()">
                    <option value="">Toutes les classes</option>
                    @foreach($classes as $classe)
                        @php
                            $sectionNom = $classe->section ? ($classe->section->nom_section ?? $classe->section->nom) : '';
                            $sectionLettre = $classe->section_lettre ? ' - ' . $classe->section_lettre : '';
                            $affichageClasse = $classe->nom . ($sectionNom ? ' (' . $sectionNom . $sectionLettre . ')' : '');
                        @endphp
                        <option value="{{ $classe->id }}" {{ ($filtres['classe_id'] ?? '') == $classe->id ? 'selected' : '' }}>
                            {{ $affichageClasse }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-3">
                <select class="form-select form-select-sm" id="calendrierEnseignantFilter" onchange="appliquerFiltresCalendrier()">
                    <option value="">Tous les enseignants</option>
                    @foreach($enseignants as $enseignant)
                        <option value="{{ $enseignant->id }}" {{ ($filtres['enseignant_id'] ?? '') == $enseignant->id ? 'selected' : '' }}>
                            {{ \Str::limit($enseignant->nom_complet, 25) }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-2">  <!-- Réduit à col-md-2 pour laisser plus d'espace -->
                <select class="form-select form-select-sm" id="calendrierSalleFilter" onchange="appliquerFiltresCalendrier()">
                    <option value="">Toutes les salles</option>
                    @foreach($salles as $salle)
                        <option value="{{ $salle }}" {{ ($filtres['salle'] ?? '') == $salle ? 'selected' : '' }}>
                            {{ $salle }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-4">  <!-- Augmenté à col-md-4 pour les boutons -->
                <div class="d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="reinitialiserFiltres()" title="Réinitialiser les filtres">
                        <i class="feather-refresh-cw me-1"></i> Réinit
                    </button>
                    <button type="button" class="btn btn-info btn-sm" onclick="previsualiserImpression()" title="Prévisualiser avant impression">
                        <i class="feather-eye me-1"></i> Prévisualiser
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Badge indiquant les filtres actifs -->
        @if($filtresActifs)
            <div class="mt-2">
                <span class="badge bg-soft-info text-info">
                    <i class="feather-filter me-1"></i>
                    Filtres actifs : 
                    @if(!empty($filtres['classe_id'])) Classe · @endif
                    @if(!empty($filtres['enseignant_id'])) Enseignant · @endif
                    @if(!empty($filtres['salle'])) Salle · @endif
                    {{ $tousCours->count() }} cours affichés
                </span>
            </div>
        @endif
    </div>

    <!-- Grille du calendrier -->
    <div class="calendrier-grid">
        <!-- En-tête avec les jours -->
        <div class="calendrier-header bg-light">HEURE</div>
        @foreach($joursSemaine as $jour)
            <div class="calendrier-header bg-light">
                {{ strtoupper(substr($jour, 0, 3)) }}<br>
                <span class="date-header">{{ $dates[$jour] }}</span>
            </div>
        @endforeach
        
        <!-- Lignes horaires -->
        @forelse($heures as $heure)
            <div class="calendrier-cell heure-cell text-center fw-semibold bg-light">
                {{ substr($heure, 0, 5) }}
            </div>
            
            @foreach($joursSemaine as $jour)
                @php
                    $coursCellule = collect($cours[$jour] ?? [])->filter(function($c) use ($heure) {
                        $debut = Carbon::parse($c->heure_debut)->format('H:i');
                        $fin = Carbon::parse($c->heure_fin)->format('H:i');
                        return $debut <= $heure && $fin > $heure;
                    })->first();
                @endphp
                
                <div class="calendrier-cell {{ $coursCellule ? 'cours-cell' : '' }}">
                    @if($coursCellule)
                        <div class="cours-compact" 
                             onclick="voirDetailsCours({{ $coursCellule->id }})"
                             title="{{ $coursCellule->matiere->nom ?? 'N/A' }} - {{ $coursCellule->class->nom ?? 'N/A' }}">
                            <div class="cours-ligne">
                                <span class="cours-matiere-compact">{{ \Str::limit($coursCellule->matiere->nom ?? 'N/A', 15) }}</span>
                                <span class="cours-classe-compact">{{ $coursCellule->class->nom ?? 'N/A' }}</span>
                            </div>
                            <div class="cours-ligne">
                                <span class="cours-enseignant-compact">{{ \Str::limit($coursCellule->enseignant->nom_complet ?? 'N/A', 15) }}</span>
                                <span class="cours-salle-compact">S{{ $coursCellule->class->salle ?? '?' }}</span>
                            </div>
                        </div>
                    @else
                        <div class="cours-vide-compact">—</div>
                    @endif
                </div>
            @endforeach
        @empty
            <div class="calendrier-cell text-center" colspan="6">
                Aucun cours programmé pour cette période
            </div>
        @endforelse
    </div>

    <!-- Légende -->
    <div class="calendrier-legende mt-2">
        <div class="legende-item">
            <div class="legende-couleur"></div>
            <span>Cours programmé</span>
        </div>
        <div class="legende-item">
            <i class="feather-info text-primary"></i>
            <span>Cliquer pour détails</span>
        </div>
        <div class="legende-item">
            <i class="feather-download text-success"></i>
            <span>{{ $tousCours->count() }} cours affichés</span>
        </div>
    </div>
</div>

<!-- MODAL DE PRÉVISUALISATION IMPRESSION -->
<div class="modal fade" id="printPreviewModal" tabindex="-1" aria-labelledby="printPreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="printPreviewModalLabel">
                    <i class="feather-printer me-2 text-info"></i>
                    Prévisualisation avant impression
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="printPreviewContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2">Génération de l'aperçu impression...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="feather-x me-2"></i>Fermer
                </button>
                <button type="button" class="btn btn-primary" onclick="lancerImpression()">
                    <i class="feather-printer me-2"></i>Imprimer
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* ============ STYLES GÉNÉRAUX ============ */
    .calendrier-grid, .calendrier-filtres, .calendrier-legende, 
    .modal-content, .btn, .form-select, .badge {
        font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }
    
    /* ============ GRILLE COMPACTE HORIZONTALE ============ */
    .calendrier-grid {
        display: grid;
        grid-template-columns: 70px repeat(5, 1fr);
        gap: 1px;
        background-color: #e9ecef;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        overflow: hidden;
        font-size: 0.9rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .calendrier-header {
        background-color: #f0f4f8;
        padding: 0.5rem 0.2rem;
        text-align: center;
        font-weight: 600;
        border-bottom: 1px solid #dee2e6;
        line-height: 1.3;
        color: #2c3e50;
        font-size: 0.95rem;
    }
    
    .date-header {
        font-size: 0.75rem;
        font-weight: normal;
        color: #5a6a7a;
        display: block;
        margin-top: 2px;
    }
    
    .calendrier-cell {
        background-color: white;
        padding: 0.25rem;
        min-height: 70px;
        border-right: 1px solid #dee2e6;
        border-bottom: 1px solid #dee2e6;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.2s;
    }
    
    .heure-cell {
        font-weight: 600;
        color: #2c3e50;
        background-color: #f8f9fa !important;
    }
    
    .cours-cell {
        background-color: rgba(52, 84, 209, 0.03);
    }
    
    /* ============ STYLE COMPACT POUR LES COURS ============ */
    .cours-compact {
        background-color: rgba(52, 84, 209, 0.08);
        border-left: 3px solid #3454d1;
        border-radius: 4px;
        padding: 0.3rem 0.2rem;
        width: 100%;
        cursor: pointer;
        transition: all 0.2s;
        line-height: 1.3;
        font-size: 0.8rem;
    }
    
    .cours-compact:hover {
        background-color: rgba(52, 84, 209, 0.15);
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(52, 84, 209, 0.15);
    }
    
    .cours-ligne {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2px;
    }
    
    .cours-matiere-compact {
        font-weight: 600;
        color: #3454d1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 60%;
    }
    
    .cours-classe-compact {
        font-weight: 500;
        color: #2c3e50;
        background-color: rgba(52, 84, 209, 0.1);
        padding: 1px 4px;
        border-radius: 3px;
        font-size: 0.7rem;
        white-space: nowrap;
    }
    
    .cours-enseignant-compact {
        color: #5a6a7a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 60%;
        font-size: 0.75rem;
    }
    
    .cours-salle-compact {
        font-weight: 600;
        color: #28a745;
        background-color: rgba(40, 167, 69, 0.1);
        padding: 1px 4px;
        border-radius: 3px;
        font-size: 0.7rem;
    }
    
    .cours-vide-compact {
        color: #ced4da;
        font-size: 0.9rem;
        font-weight: 300;
    }
    
    /* ============ FILTRES ============ */
    .calendrier-filtres .form-select-sm {
        font-size: 0.85rem;
        padding: 0.3rem 0.75rem;
        height: auto;
        border-radius: 6px;
    }
    
    .calendrier-filtres .btn-sm {
        font-size: 0.85rem;
        padding: 0.3rem 0.8rem;  /* Padding horizontal réduit */
        border-radius: 6px;
        font-weight: 500;
        width: auto;  /* Largeur automatique selon le contenu */
    }
    
    .justify-content-end {
        justify-content: flex-end !important;
    }
    
    /* ============ LÉGENDE ============ */
    .calendrier-legende {
        display: flex;
        gap: 1.5rem;
        padding: 0.5rem 1rem;
        background-color: #f8f9fa;
        border-radius: 8px;
        font-size: 0.85rem;
        flex-wrap: wrap;
        border: 1px solid #e9ecef;
    }
    
    .legende-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .legende-couleur {
        width: 20px;
        height: 20px;
        background-color: rgba(52, 84, 209, 0.1);
        border-left: 3px solid #3454d1;
        border-radius: 4px;
    }
    
    .badge {
        font-size: 0.8rem;
        font-weight: 500;
        padding: 0.3rem 0.6rem;
        border-radius: 6px;
    }
    
    /* ============ MODAL ============ */
    .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .modal-header {
        border-bottom: 1px solid #e9ecef;
        padding: 1rem 1.5rem;
    }
    
    .modal-footer {
        border-top: 1px solid #e9ecef;
        padding: 1rem 1.5rem;
    }
    
    /* ============ IMPRESSION ============ */
    @media print {
        .calendrier-filtres, .calendrier-legende, .modal-footer, .btn-close {
            display: none !important;
        }
        
        .modal-content {
            box-shadow: none !important;
            border: none !important;
        }
        
        .calendrier-grid {
            page-break-inside: avoid;
            box-shadow: none;
            border: 1px solid #000;
        }
        
        .calendrier-header {
            background-color: #f0f4f8 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<script>
    // Routes
    const CALENDRIER_ROUTE = '{{ route('admin.cours.calendrier') }}';
    const PREVIEW_ROUTE = '{{ route('admin.cours.preview.horaire') }}';
    const PDF_ROUTE = '{{ route('admin.cours.pdf.horaire') }}';

    function appliquerFiltresCalendrier() {
        // Récupérer les valeurs des filtres
        const classeId = $('#calendrierClasseFilter').val();
        const enseignantId = $('#calendrierEnseignantFilter').val();
        const salle = $('#calendrierSalleFilter').val();
        
        const currentOffset = $('#calendrierContent').data('offset') || 0;
        
        // Construire l'URL avec tous les paramètres
        let url = CALENDRIER_ROUTE + '?offset=' + currentOffset + '&ajax=1';
        
        if (classeId) {
            url += '&classe_id=' + encodeURIComponent(classeId);
        }
        
        if (enseignantId) {
            url += '&enseignant_id=' + encodeURIComponent(enseignantId);
        }
        
        if (salle) {
            url += '&salle=' + encodeURIComponent(salle);
        }
        
        // Afficher le chargement
        $('#calendrierContent').html(`
            <div class="text-center py-4">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2">Application des filtres...</p>
            </div>
        `);
        
        // Requête AJAX
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#calendrierContent').html(response.html);
                } else {
                    $('#calendrierContent').html(`
                        <div class="alert alert-danger m-3">
                            <i class="feather-alert-triangle me-2"></i>
                            Erreur lors de l'application des filtres
                        </div>
                    `);
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur AJAX:', error);
                $('#calendrierContent').html(`
                    <div class="alert alert-danger m-3">
                        <i class="feather-alert-triangle me-2"></i>
                        Erreur lors de l'application des filtres: ${error}
                    </div>
                `);
            }
        });
    }

    function changerSemaine(direction) {
        const currentOffset = parseInt($('#calendrierContent').data('offset') || 0);
        const newOffset = currentOffset + direction;
        
        // Récupérer les filtres actuels
        const classeId = $('#calendrierClasseFilter').val();
        const enseignantId = $('#calendrierEnseignantFilter').val();
        const salle = $('#calendrierSalleFilter').val();
        
        // Construire l'URL
        let url = CALENDRIER_ROUTE + '?offset=' + newOffset + '&ajax=1';
        
        if (classeId) {
            url += '&classe_id=' + encodeURIComponent(classeId);
        }
        
        if (enseignantId) {
            url += '&enseignant_id=' + encodeURIComponent(enseignantId);
        }
        
        if (salle) {
            url += '&salle=' + encodeURIComponent(salle);
        }
        
        // Afficher le chargement
        $('#calendrierContent').html(`
            <div class="text-center py-4">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2">Chargement de la semaine...</p>
            </div>
        `);
        
        // Requête AJAX
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#calendrierContent').html(response.html);
                } else {
                    $('#calendrierContent').html(`
                        <div class="alert alert-danger m-3">
                            <i class="feather-alert-triangle me-2"></i>
                            Erreur lors du chargement
                        </div>
                    `);
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur AJAX:', error);
                $('#calendrierContent').html(`
                    <div class="alert alert-danger m-3">
                        <i class="feather-alert-triangle me-2"></i>
                        Erreur lors du chargement: ${error}
                    </div>
                `);
            }
        });
    }
    
    function reinitialiserFiltres() {
        // Réinitialiser tous les filtres
        $('#calendrierClasseFilter').val('');
        $('#calendrierEnseignantFilter').val('');
        $('#calendrierSalleFilter').val('');
        
        const currentOffset = $('#calendrierContent').data('offset') || 0;
        
        // URL sans filtres
        const url = CALENDRIER_ROUTE + '?offset=' + currentOffset + '&ajax=1';
        
        // Afficher le chargement
        $('#calendrierContent').html(`
            <div class="text-center py-4">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2">Réinitialisation...</p>
            </div>
        `);
        
        // Requête AJAX
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#calendrierContent').html(response.html);
                } else {
                    $('#calendrierContent').html(`
                        <div class="alert alert-danger m-3">
                            <i class="feather-alert-triangle me-2"></i>
                            Erreur lors de la réinitialisation
                        </div>
                    `);
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur AJAX:', error);
                $('#calendrierContent').html(`
                    <div class="alert alert-danger m-3">
                        <i class="feather-alert-triangle me-2"></i>
                        Erreur lors de la réinitialisation: ${error}
                    </div>
                `);
            }
        });
    }
    
    function previsualiserImpression() {
        const offset = $('#calendrierContent').data('offset') || 0;
        const classeFilter = $('#calendrierClasseFilter').val() || '';
        const enseignantFilter = $('#calendrierEnseignantFilter').val() || '';
        const salleFilter = $('#calendrierSalleFilter').val() || '';
        
        $('#printPreviewContent').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2">Génération de l'aperçu impression...</p>
            </div>
        `);
        
        new bootstrap.Modal(document.getElementById('printPreviewModal')).show();
        
        // Construire l'URL avec tous les paramètres
        let url = PREVIEW_ROUTE + '?offset=' + offset;
        
        if (classeFilter) {
            url += '&classe_id=' + encodeURIComponent(classeFilter);
        }
        
        if (enseignantFilter) {
            url += '&enseignant_id=' + encodeURIComponent(enseignantFilter);
        }
        
        if (salleFilter) {
            url += '&salle=' + encodeURIComponent(salleFilter);
        }
        
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#printPreviewContent').html(response.html);
                } else {
                    $('#printPreviewContent').html(`
                        <div class="alert alert-danger m-3">
                            <i class="feather-alert-triangle me-2"></i>
                            Erreur: ${response.message || 'Erreur inconnue'}
                        </div>
                    `);
                }
            },
            error: function(xhr) {
                let errorMessage = 'Erreur lors de la génération de l\'aperçu';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                $('#printPreviewContent').html(`
                    <div class="alert alert-danger m-3">
                        <i class="feather-alert-triangle me-2"></i>
                        ${errorMessage}
                    </div>
                `);
            }
        });
    }
    
    function lancerImpression() {
        const printContent = document.getElementById('printPreviewContent').innerHTML;
        
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Emploi du temps - SchoolApp RDC</title>
                    <style>
                        body { font-family: 'Segoe UI', Roboto, sans-serif; margin: 20px; }
                        @media print { body { margin: 0; } }
                    </style>
                </head>
                <body>
                    ${printContent}
                </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.focus();
        setTimeout(() => printWindow.print(), 500);
    }
    
    function telechargerPdf() {
        const offset = $('#calendrierContent').data('offset') || 0;
        const classeFilter = $('#calendrierClasseFilter').val() || '';
        const enseignantFilter = $('#calendrierEnseignantFilter').val() || '';
        const salleFilter = $('#calendrierSalleFilter').val() || '';
        
        // Construire l'URL avec tous les paramètres
        let url = PDF_ROUTE + '?offset=' + offset;
        
        if (classeFilter) {
            url += '&classe_id=' + encodeURIComponent(classeFilter);
        }
        
        if (enseignantFilter) {
            url += '&enseignant_id=' + encodeURIComponent(enseignantFilter);
        }
        
        if (salleFilter) {
            url += '&salle=' + encodeURIComponent(salleFilter);
        }
        
        window.location.href = url;
    }
    
    function telechargerPdfDepuisPreview() {
        telechargerPdf();
    }
    
    function getDateDebutSemaine(offset) {
        const date = new Date();
        const firstDay = new Date(date.setDate(date.getDate() - date.getDay() + 1 + (offset * 7)));
        return firstDay.toLocaleDateString('fr-FR', {day: '2-digit', month: '2-digit'});
    }
    
    function getDateFinSemaine(offset) {
        const date = new Date();
        const lastDay = new Date(date.setDate(date.getDate() - date.getDay() + 5 + (offset * 7)));
        return lastDay.toLocaleDateString('fr-FR', {day: '2-digit', month: '2-digit', year: 'numeric'});
    }
    
    function getDateJourSemaine(offset, jourIndex) {
        const date = new Date();
        const jourDate = new Date(date.setDate(date.getDate() - date.getDay() + 1 + jourIndex + (offset * 7)));
        return jourDate.toLocaleDateString('fr-FR', {day: '2-digit', month: '2-digit'});
    }
    
    function voirDetailsCours(coursId) {
        Swal.fire({
            title: 'Détails du cours',
            html: '<div class="text-center py-3"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Chargement...</p></div>',
            showConfirmButton: false,
            width: '600px'
        });
        
        $.ajax({
            url: '/admin/cours/show/' + coursId,
            method: 'GET',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        title: 'Détails du cours',
                        html: response.html,
                        showConfirmButton: true,
                        confirmButtonText: 'Fermer',
                        width: '600px'
                    });
                } else {
                    Swal.fire({icon: 'error', title: 'Erreur', text: response.message});
                }
            },
            error: function() {
                Swal.fire({icon: 'error', title: 'Erreur', text: 'Impossible de charger les détails'});
            }
        });
    }
</script>