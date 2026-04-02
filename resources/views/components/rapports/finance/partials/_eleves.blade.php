<div class="card stretch stretch-full">
    <div class="card-header">
        <h5 class="card-title">
            <i class="feather-users me-2"></i>
            Synthèse par élève
        </h5>
        <div class="card-header-action">
            <div class="card-header-btn">
                <div class="position-relative">
                    <input type="text" class="form-control form-control-sm" id="globalSearchInput" 
                           placeholder="Rechercher un élève..." style="width: 250px; padding-right: 35px;" 
                           value="{{ request('search_eleve') }}" autocomplete="off">
                    <i class="feather-search position-absolute" style="right: 10px; top: 8px; color: #6c757d; pointer-events: none;"></i>
                    <!-- Zone des résultats d'autocomplétion -->
                    <div id="globalAutocompleteResults" class="autocomplete-results" style="display: none; top: 40px;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques des élèves - PAR DEVISE comme dans les frais -->
    <div class="card-body bg-light border-bottom">
        <div class="row align-items-center">
            <div class="col-md-2">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                        <i class="feather-users"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block">Total élèves</span>
                        <span class="fw-bold">
                            @if($elevesListe instanceof \Illuminate\Pagination\LengthAwarePaginator)
                                {{ number_format($elevesListe->total(), 0, ',', ' ') }}
                            @else
                                {{ number_format($elevesListe->count(), 0, ',', ' ') }}
                            @endif
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="d-flex gap-3 flex-wrap">
                    @php
                        $totauxParDevise = [];
                        foreach($elevesListe ?? [] as $eleve) {
                            if(!empty($eleve->paiements_par_devise)) {
                                foreach($eleve->paiements_par_devise as $devise => $montant) {
                                    if(!isset($totauxParDevise[$devise])) {
                                        $totauxParDevise[$devise] = 0;
                                    }
                                    $totauxParDevise[$devise] += $montant;
                                }
                            }
                        }
                    @endphp
                    
                    @foreach($totauxParDevise as $devise => $montant)
                        <div class="d-flex align-items-center">
                            <span class="badge bg-soft-{{ $devise == 'USD' ? 'primary' : 'success' }} text-{{ $devise == 'USD' ? 'primary' : 'success' }} me-2">
                                {{ $devise }}
                            </span>
                            <span class="fw-bold">{{ number_format($montant, 0, ',', ' ') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-md-2 text-end">
                <!-- ESPACE VIDE POUR ALIGNEMENT (OPTIONNEL) -->
            </div>
        </div>
    </div>

    <!-- Tableau des élèves - SANS CASES À COCHER -->
    <div class="card-body custom-card-action p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="elevesTable">
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Élève</th>
                        <th>Classe</th>
                        <th>Section</th>
                        <th>Total payé</th>
                        <th>Nombre paiements</th>
                        <th>Dernier paiement</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($elevesListe ?? [] as $eleve)
                        <tr id="eleve-row-{{ $eleve->id }}" 
                            data-nom="{{ strtolower($eleve->nom_complet) }}"
                            data-matricule="{{ strtolower($eleve->matricule) }}"
                            data-classe="{{ strtolower($eleve->classe->nom ?? '') }}"
                            data-section="{{ strtolower($eleve->classe->section->nom_section ?? '') }}">
                            <td>
                                <span class="badge bg-primary">{{ $eleve->matricule ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if(!empty($eleve->photo_url))
                                        <div class="avatar avatar-xs me-2">
                                            <img src="{{ $eleve->photo_url }}" alt="{{ $eleve->nom_complet }}" class="rounded-circle" style="width: 24px; height: 24px; object-fit: cover;">
                                        </div>
                                    @else
                                        <div class="avatar-text avatar-xs bg-soft-{{ $eleve->genre == 'F' ? 'danger' : 'info' }} text-{{ $eleve->genre == 'F' ? 'danger' : 'info' }} rounded-circle me-2">
                                            {{ $eleve->initiale ?? substr($eleve->nom_complet, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <span class="fw-bold d-block">{{ $eleve->nom_complet }}</span>
                                        @if($eleve->genre)
                                            <small class="text-muted">{{ $eleve->genre == 'F' ? 'Fille' : 'Garçon' }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $eleve->classe->nom ?? 'N/A' }}</td>
                            <td>{{ $eleve->classe->section->nom_section ?? $eleve->classe->section->code_section ?? 'N/A' }}</td>
                            
                            <!-- COLONNE TOTAL PAYÉ AVEC TOUTES LES DEVISES -->
                            <td class="fw-bold text-success">
                               @if(!empty($eleve->paiements_par_devise) && count($eleve->paiements_par_devise) > 0)
                                    @foreach($eleve->paiements_par_devise as $devise => $montant)
                                        <div class="d-flex align-items-center mb-1">
                                            <span class="badge bg-{{ $devise == 'USD' ? 'primary' : 'success' }} me-2" style="min-width: 45px;">
                                                {{ $devise }}
                                            </span>
                                            <span>{{ number_format($montant, 0, ',', ' ') }}</span>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-secondary me-2" style="min-width: 45px;">FC</span>
                                        <span>0</span>
                                    </div>
                                @endif
                            </td>
                            
                            <td>
                                <span class="badge bg-soft-info text-info">{{ $eleve->nb_paiements ?? 0 }}</span>
                            </td>
                            <td>
                                @if($eleve->dernier_paiement)
                                    <span>{{ \Carbon\Carbon::parse($eleve->dernier_paiement->date_paiement)->format('d/m/Y') }}</span>
                                    <br>
                                    <small class="text-muted">{{ number_format($eleve->dernier_paiement->montant_paye, 0, ',', ' ') }} {{ $eleve->dernier_paiement->devise->code ?? 'FC' }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $totalAttendu = $eleve->total_attendu ?? 0;
                                    $totalPaye = $eleve->total_paye ?? 0;
                                    
                                    if ($totalAttendu == 0) {
                                        $statut = 'info';
                                        $libelle = 'N/A';
                                    } elseif ($totalPaye >= $totalAttendu) {
                                        $statut = 'success';
                                        $libelle = 'Complet';
                                    } elseif ($totalPaye > 0) {
                                        $statut = 'warning';
                                        $libelle = 'Partiel';
                                    } else {
                                        $statut = 'danger';
                                        $libelle = 'Aucun';
                                    }
                                @endphp
                                <span class="badge bg-soft-{{ $statut }} text-{{ $statut }}">
                                    {{ $libelle }}
                                </span>
                            </td>
                           
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="feather-users fs-40 mb-3 d-block"></i>
                                    <p class="mb-2 fw-semibold">Aucun élève trouvé</p>
                                    <p class="fs-13">Aucun élève ne correspond à vos critères de recherche.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if(($elevesListe ?? []) instanceof \Illuminate\Pagination\LengthAwarePaginator && $elevesListe->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Affichage de {{ $elevesListe->firstItem() }} à {{ $elevesListe->lastItem() }} sur {{ $elevesListe->total() }} élèves
                </div>
                <div>
                    {{ $elevesListe->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    @endif
</div>

@push('styles')
<style>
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
    
    /* Style pour les avatars */
    .avatar-xs {
        width: 24px;
        height: 24px;
        font-size: 11px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .avatar-text {
        background-color: #f8f9fa;
        color: #6c757d;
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

    .dropdown-menu button.dropdown-item.text-primary:hover {
        background-color: #3454d1 !important;
        color: white !important;
    }

    /* Styles pour l'autocomplétion */
    .autocomplete-results {
        position: absolute;
        z-index: 1060;
        width: 100%;
        max-height: 400px;
        overflow-y: auto;
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 0 0 8px 8px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        margin-top: 2px;
    }
    
    .autocomplete-item {
        padding: 12px 15px;
        cursor: pointer;
        border-bottom: 1px solid #f1f1f1;
        transition: all 0.2s;
        display: flex;
        align-items: center;
    }
    
    .autocomplete-item:last-child {
        border-bottom: none;
    }
    
    .autocomplete-item:hover {
        background-color: #f0f7ff;
    }
    
    .autocomplete-item.active {
        background-color: #e8f0fe;
        border-left: 3px solid #3454d1;
    }
    
    .autocomplete-item .avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
        margin-right: 12px;
        flex-shrink: 0;
    }
    
    .autocomplete-item .avatar img {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
    }
    
    .autocomplete-item .info {
        flex: 1;
    }
    
    .autocomplete-item .info .nom {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 4px;
    }
    
    .autocomplete-item .info .details {
        font-size: 12px;
        color: #6c757d;
        display: flex;
        gap: 10px;
    }
    
    /* Indicateur de chargement */
    .autocomplete-loading {
        padding: 20px;
        text-align: center;
        color: #6c757d;
    }
    
    .autocomplete-loading i {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    /* Position relative pour le conteneur de recherche */
    .position-relative {
        position: relative;
    }
    
    /* Style pour la barre de recherche */
    #globalSearchInput {
        border-radius: 20px;
        border: 1px solid #dee2e6;
        padding-left: 15px;
    }
    
    #globalSearchInput:focus {
        box-shadow: 0 0 0 3px rgba(52, 84, 209, 0.1);
        border-color: #3454d1;
    }
    
    /* Animation de surbrillance pour les lignes filtrées */
    .search-highlight {
        background-color: rgba(52, 84, 209, 0.1) !important;
        transition: background-color 0.3s ease;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // ============ RECHERCHE DIRECTE DANS LE TABLEAU ============
        const searchInput = $('#globalSearchInput');
        const autocompleteResults = $('#globalAutocompleteResults');
        const tableRows = $('#elevesTable tbody tr');
        let selectedIndex = -1;
        let currentResults = [];
        let debounceTimer;

        // Fonction pour filtrer le tableau
        function filterTable(query) {
            if (query.length < 2) {
                // Si moins de 2 caractères, afficher toutes les lignes
                tableRows.show();
                tableRows.removeClass('search-highlight');
                autocompleteResults.hide();
                return;
            }

            const searchTerm = query.toLowerCase();
            let visibleCount = 0;

            tableRows.each(function() {
                const $row = $(this);
                const nom = $row.data('nom') || '';
                const matricule = $row.data('matricule') || '';
                const classe = $row.data('classe') || '';
                const section = $row.data('section') || '';
                
                // Recherche dans nom, matricule, classe et section
                if (nom.includes(searchTerm) || 
                    matricule.includes(searchTerm) || 
                    classe.includes(searchTerm) || 
                    section.includes(searchTerm)) {
                    $row.show();
                    $row.addClass('search-highlight');
                    visibleCount++;
                } else {
                    $row.hide();
                    $row.removeClass('search-highlight');
                }
            });

            // Afficher un message si aucun résultat
            if (visibleCount === 0 && tableRows.length > 0) {
                if ($('#no-search-results').length === 0) {
                    $('#elevesTable tbody').append(`
                        <tr id="no-search-results">
                            <td colspan="9" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="feather-search fs-40 mb-3 d-block"></i>
                                    <p class="mb-2 fw-semibold">Aucun élève trouvé pour "${query}"</p>
                                </div>
                            </td>
                        </tr>
                    `);
                }
            } else {
                $('#no-search-results').remove();
            }
        }

        // Fonction de recherche pour l'autocomplétion
        function searchAutocomplete(query) {
            if (query.length < 2) {
                autocompleteResults.hide();
                return;
            }

            // Afficher le chargement
            autocompleteResults.html('<div class="autocomplete-loading"><i class="feather-loader me-2"></i>Recherche en cours...</div>').show();

            // Filtrer les données du tableau pour l'autocomplétion
            const searchTerm = query.toLowerCase();
            const results = [];

            tableRows.each(function() {
                const $row = $(this);
                if ($row.find('td').length === 0) return; // Ignorer les lignes vides
                
                const nom = $row.data('nom') || '';
                const matricule = $row.data('matricule') || '';
                const classe = $row.data('classe') || '';
                const section = $row.data('section') || '';
                const nomComplet = $row.find('td:eq(1) .fw-bold').text().trim();
                const classeNom = $row.find('td:eq(2)').text().trim();
                const sectionNom = $row.find('td:eq(3)').text().trim();
                const photoUrl = $row.find('.avatar img').attr('src') || null;
                const initiale = $row.find('.avatar-text').text().trim() || 'E';
                
                if (nom.includes(searchTerm) || 
                    matricule.includes(searchTerm) || 
                    classe.includes(searchTerm) || 
                    section.includes(searchTerm)) {
                    
                    results.push({
                        id: $row.attr('id').replace('eleve-row-', ''),
                        nom: nomComplet,
                        matricule: matricule,
                        classe: classeNom,
                        section: sectionNom,
                        photo_url: photoUrl,
                        initiale: initiale,
                        avatar_color: $row.find('.avatar-text').hasClass('bg-soft-danger') ? 'danger' : 'info'
                    });
                }
            });

            displayResults(results);
        }

        // Afficher les résultats de l'autocomplétion
        function displayResults(results) {
            if (results.length === 0) {
                autocompleteResults.html('<div class="autocomplete-loading">Aucun élève trouvé</div>');
                setTimeout(() => autocompleteResults.hide(), 1000);
                return;
            }

            let html = '';
            results.forEach((eleve, index) => {
                html += `
                    <div class="autocomplete-item" data-index="${index}" data-id="${eleve.id}">
                        <div class="avatar">
                            ${eleve.photo_url 
                                ? `<img src="${eleve.photo_url}" alt="${eleve.nom}">` 
                                : `<div class="avatar-text bg-soft-${eleve.avatar_color} text-${eleve.avatar_color}" style="width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;">${eleve.initiale}</div>`
                            }
                        </div>
                        <div class="info">
                            <div class="nom">${eleve.nom}</div>
                            <div class="details">
                                <span><i class="feather-hash"></i> ${eleve.matricule}</span>
                                <span><i class="feather-book"></i> ${eleve.classe}</span>
                                <span><i class="feather-layers"></i> ${eleve.section}</span>
                            </div>
                        </div>
                    </div>
                `;
            });

            autocompleteResults.html(html).show();
            selectedIndex = -1;
        }

        // Gestion de la saisie
        searchInput.on('input', function() {
            const query = $(this).val();
            clearTimeout(debounceTimer);
            
            // Filtrer le tableau en temps réel
            filterTable(query);
            
            // Recherche pour l'autocomplétion
            debounceTimer = setTimeout(() => searchAutocomplete(query), 300);
        });

        // Gestion des touches du clavier
        searchInput.on('keydown', function(e) {
            const items = $('.autocomplete-item');
            
            if (items.length === 0) return;

            switch(e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    selectedIndex = (selectedIndex + 1) % items.length;
                    items.removeClass('active');
                    items.eq(selectedIndex).addClass('active');
                    
                    // Faire défiler si nécessaire
                    const activeItem = items.eq(selectedIndex);
                    const resultsHeight = autocompleteResults.height();
                    const itemTop = activeItem.position().top;
                    const itemHeight = activeItem.outerHeight();
                    
                    if (itemTop + itemHeight > resultsHeight) {
                        autocompleteResults.scrollTop(autocompleteResults.scrollTop() + itemHeight);
                    } else if (itemTop < 0) {
                        autocompleteResults.scrollTop(autocompleteResults.scrollTop() - itemHeight);
                    }
                    break;
                    
                case 'ArrowUp':
                    e.preventDefault();
                    selectedIndex = (selectedIndex - 1 + items.length) % items.length;
                    items.removeClass('active');
                    items.eq(selectedIndex).addClass('active');
                    
                    // Faire défiler si nécessaire
                    const activeItemUp = items.eq(selectedIndex);
                    const itemTopUp = activeItemUp.position().top;
                    
                    if (itemTopUp < 0) {
                        autocompleteResults.scrollTop(autocompleteResults.scrollTop() - activeItemUp.outerHeight());
                    }
                    break;
                    
                case 'Enter':
                    e.preventDefault();
                    if (selectedIndex >= 0 && items.eq(selectedIndex).length) {
                        const eleveId = items.eq(selectedIndex).data('id');
                        // Mettre en surbrillance la ligne correspondante
                        $('html, body').animate({
                            scrollTop: $('#eleve-row-' + eleveId).offset().top - 100
                        }, 300);
                        $('#eleve-row-' + eleveId).addClass('search-highlight');
                        setTimeout(() => {
                            $('#eleve-row-' + eleveId).removeClass('search-highlight');
                        }, 2000);
                        autocompleteResults.hide();
                    }
                    break;
                    
                case 'Escape':
                    autocompleteResults.hide();
                    break;
            }
        });

        // Clic sur un résultat
        $(document).on('click', '.autocomplete-item', function() {
            const eleveId = $(this).data('id');
            // Mettre en surbrillance la ligne correspondante
            $('html, body').animate({
                scrollTop: $('#eleve-row-' + eleveId).offset().top - 100
            }, 300);
            $('#eleve-row-' + eleveId).addClass('search-highlight');
            setTimeout(() => {
                $('#eleve-row-' + eleveId).removeClass('search-highlight');
            }, 2000);
            autocompleteResults.hide();
        });

        // Cacher les résultats quand on clique ailleurs
        $(document).on('click', function(e) {
            if (!$(e.target).closest('#globalSearchInput, #globalAutocompleteResults').length) {
                autocompleteResults.hide();
            }
        });

        // Initialisation : afficher la recherche si déjà dans l'URL
        const urlParams = new URLSearchParams(window.location.search);
        const searchParam = urlParams.get('search_eleve');
        if (searchParam) {
            searchInput.val(searchParam);
            filterTable(searchParam);
        }

        // ============ VOIR DÉTAIL ÉLÈVE ============
        $(document).on('click', '.voir-detail-eleve', function() {
            const eleveId = $(this).data('id');
            window.location.href = '{{ route('admin.rapports-finance.index') }}?tab=eleve-detail&eleve_id=' + eleveId;
        });

        // ============ IMPRESSION RECUS INDIVIDUELS ============
        $(document).on('click', '.imprimer-recus-eleve', function() {
            const eleveId = $(this).data('id');
            window.open('/admin/paiements/imprimer-recus-eleve/' + eleveId, '_blank');
        });

        // ============ TOUCHE ÉCHAP ============
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape') {
                if (autocompleteResults.is(':visible')) {
                    autocompleteResults.hide();
                }
            }
        });

        // ============ CHARGEMENT INITIAL ============
        console.log('✅ Recherche en temps réel initialisée');
    });
</script>
@endpush