<!-- [ Filtres et Recherche Semestres ] start -->
<div class="col-xxl-12 mb-4">
    <div class="card stretch stretch-full">
        <div class="card-header">
            <h5 class="card-title">
                <i class="feather-search me-2"></i>
                Recherche et filtres - Semestres
            </h5>
          
        </div>
        <div class="card-body">
            <div class="row g-4">
                <!-- Recherche avec autocomplétion -->
                <div class="col-lg-4">
                    <div class="position-relative">
                        <label class="form-label fw-semibold">Rechercher un semestre</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="feather-search text-muted"></i>
                            </span>
                            <input type="text" id="searchInput{{ ucfirst($prefix) }}"
                                class="form-control border-start-0 ps-0 semestre-search-input"
                                placeholder="1er Semestre, 2ème Semestre..."
                                value="{{ request('search') ?? '' }}"
                                autocomplete="off"
                                data-search-url="{{ route('admin.semestres.search') }}">
                            @if (request('search'))
                                <a href="{{ route($route) }}"
                                    class="btn btn-outline-secondary">
                                    <i class="feather-x"></i>
                                </a>
                            @endif
                        </div>
                        <!-- Résultats de recherche -->
                        <div id="searchResults{{ ucfirst($prefix) }}" class="search-results-dropdown position-absolute w-100 mt-1 bg-white border rounded shadow-sm" style="display: none; z-index: 1000; max-height: 300px; overflow-y: auto;"></div>
                    </div>
                    <small class="text-muted mt-1 d-block">
                        <i class="feather-info me-1"></i> Tapez au moins 2 caractères
                    </small>
                </div>

                <!-- Filtres -->
                <div class="col-lg-8">
                    <label class="form-label fw-semibold">Filtres rapides</label>
                    <div class="d-flex gap-2 flex-wrap">
                        <select id="anneeScolaireFilter{{ ucfirst($prefix) }}" class="form-select" style="width: auto; min-width: 150px;">
                            <option value="">Toutes années</option>
                            @foreach($anneesScolaires as $annee)
                                <option value="{{ $annee->id }}" {{ request('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                                    {{ $annee->annee }}
                                </option>
                            @endforeach
                        </select>

                        <select id="semestreFilter" class="form-select" style="width: auto; min-width: 150px;">
                            <option value="">Tous semestres</option>
                            <option value="1" {{ request('semestre_numero') == '1' ? 'selected' : '' }}>1er Semestre</option>
                            <option value="2" {{ request('semestre_numero') == '2' ? 'selected' : '' }}>2ème Semestre</option>
                        </select>

                        <button id="applyFilters{{ ucfirst($prefix) }}" class="btn btn-primary">
                            <i class="feather-filter me-2"></i>Appliquer
                        </button>
                        <a href="{{ route($route) }}" class="btn btn-soft-secondary text-dark">
                            <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                        </a>
                    </div>
                </div>
            </div>

            <!-- Filtres actifs -->
            @if (request('search') || request('annee_scolaire_id') || request('semestre_numero'))
                <div class="mt-3 pt-3 border-top">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="fw-semibold me-2">Filtres actifs:</span>
                        @if (request('search'))
                            <span class="badge bg-soft-primary text-primary p-2">
                                <i class="feather-search me-1"></i>
                                Recherche: "{{ request('search') }}"
                                <a href="{{ route($route, array_merge(request()->except(['search', 'page']))) }}"
                                    class="ms-2 text-primary">
                                    <i class="feather-x"></i>
                                </a>
                            </span>
                        @endif
                        @if (request('annee_scolaire_id'))
                            <span class="badge bg-soft-info text-info p-2">
                                <i class="feather-calendar me-1"></i>
                                Année: {{ $anneesScolaires->find(request('annee_scolaire_id'))->annee ?? '' }}
                                <a href="{{ route($route, array_merge(request()->except(['annee_scolaire_id', 'page']))) }}"
                                    class="ms-2 text-info">
                                    <i class="feather-x"></i>
                                </a>
                            </span>
                        @endif
                        @if (request('semestre_numero'))
                            <span class="badge bg-soft-success text-success p-2">
                                <i class="feather-tag me-1"></i>
                                Semestre: {{ request('semestre_numero') == '1' ? '1er' : '2ème' }}
                                <a href="{{ route($route, array_merge(request()->except(['semestre_numero', 'page']))) }}"
                                    class="ms-2 text-success">
                                    <i class="feather-x"></i>
                                </a>
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
<!-- [ Filtres et Recherche Semestres ] end -->

@push('scripts')
<script>
$(document).ready(function() {
    // ===== AUTOCOMPLÉTION POUR LA RECHERCHE DES SEMESTRES =====
    let searchTimeout;
    const searchInput = $('#searchInput{{ ucfirst($prefix) }}');
    const searchResults = $('#searchResults{{ ucfirst($prefix) }}');
    const searchUrl = searchInput.data('search-url');

    // Gestion de la saisie pour l'autocomplétion
    searchInput.on('input', function() {
        const query = $(this).val().trim();
        
        // Annuler la requête précédente
        clearTimeout(searchTimeout);
        
        if (query.length < 2) {
            searchResults.hide();
            return;
        }
        
        // Nouveau timeout pour éviter trop de requêtes
        searchTimeout = setTimeout(function() {
            performSearch(query);
        }, 300);
    });

    // Cacher les résultats quand on clique ailleurs
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.semestre-search-input, .search-results-dropdown').length) {
            searchResults.hide();
        }
    });

    // Fonction de recherche
    function performSearch(query) {
        const anneeScolaireId = $('#anneeScolaireFilter{{ ucfirst($prefix) }}').val();
        
        $.ajax({
            url: searchUrl,
            method: 'GET',
            data: { 
                q: query,
                annee_scolaire_id: anneeScolaireId || null
            },
            dataType: 'json',
            beforeSend: function() {
                searchResults.html(`
                    <div class="text-center py-3">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">Recherche...</span>
                        </div>
                        <span class="ms-2 text-muted">Recherche en cours...</span>
                    </div>
                `).show();
            },
            success: function(semestres) {
                if (semestres.length === 0) {
                    searchResults.html(`
                        <div class="text-center py-4 text-muted">
                            <i class="feather-search fs-4 d-block mb-2"></i>
                            <span>Aucun semestre trouvé</span>
                        </div>
                    `).show();
                    return;
                }
                
                let html = '';
                semestres.forEach(function(semestre) {
                    html += `
                        <div class="search-result-item p-2 border-bottom" 
                             style="cursor: pointer;"
                             data-id="${semestre.id}"
                             data-nom="${semestre.nom}">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge ${semestre.numero == 1 ? 'bg-primary' : 'bg-info'}">
                                    ${semestre.libelle_court || semestre.nom}
                                </span>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">${semestre.nom}</div>
                                    <small class="text-muted">
                                        ${semestre.periodes_count || 0} période(s)
                                    </small>
                                </div>
                                ${semestre.annees_list && semestre.annees_list.length > 0 ? `
                                    <span class="badge bg-soft-secondary text-secondary">
                                        ${semestre.annees_list.join(', ')}
                                    </span>
                                ` : ''}
                            </div>
                        </div>
                    `;
                });
                
                searchResults.html(html).show();
            },
            error: function(xhr) {
                console.error('Erreur recherche:', xhr);
                searchResults.html(`
                    <div class="text-center py-3 text-danger">
                        <i class="feather-alert-circle fs-4 d-block mb-2"></i>
                        <span>Erreur lors de la recherche</span>
                    </div>
                `).show();
            }
        });
    }

    // Sélection d'un résultat
    $(document).on('click', '.search-result-item', function() {
        const semestreNom = $(this).data('nom');
        const semestreId = $(this).data('id');
        
        searchInput.val(semestreNom);
        searchResults.hide();
        
        // Optionnel : Appliquer automatiquement le filtre
        // $('#applyFilters{{ ucfirst($prefix) }}').click();
    });

    // Gestion des touches clavier pour la navigation dans les résultats
    searchInput.on('keydown', function(e) {
        const items = $('.search-result-item');
        const currentIndex = items.index(items.filter('.bg-light'));
        
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (currentIndex < items.length - 1) {
                items.removeClass('bg-light');
                $(items[currentIndex + 1]).addClass('bg-light');
            } else if (currentIndex === -1 && items.length > 0) {
                items.removeClass('bg-light');
                $(items[0]).addClass('bg-light');
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (currentIndex > 0) {
                items.removeClass('bg-light');
                $(items[currentIndex - 1]).addClass('bg-light');
            }
        } else if (e.key === 'Enter' && currentIndex !== -1) {
            e.preventDefault();
            $(items[currentIndex]).click();
        } else if (e.key === 'Escape') {
            searchResults.hide();
        }
    });

    // ===== GESTION DES FILTRES =====
    $('#applyFilters{{ ucfirst($prefix) }}').on('click', function() {
        let url = '{{ route($route) }}?';
        const params = [];

        const search = $('#searchInput{{ ucfirst($prefix) }}').val().trim();
        if (search.length >= 2) {
            params.push('search=' + encodeURIComponent(search));
        }

        const annee = $('#anneeScolaireFilter{{ ucfirst($prefix) }}').val();
        if (annee) {
            params.push('annee_scolaire_id=' + annee);
        }

        const semestre = $('#semestreFilter').val();
        if (semestre) {
            params.push('semestre_numero=' + semestre);
        }

        window.location.href = params.length > 0 ? url + params.join('&') : '{{ route($route) }}';
    });

    // Permettre la recherche en appuyant sur Entrée
    searchInput.on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#applyFilters{{ ucfirst($prefix) }}').click();
        }
    });

    // Mettre à jour la recherche quand le filtre d'année change
    $('#anneeScolaireFilter{{ ucfirst($prefix) }}').on('change', function() {
        const query = searchInput.val().trim();
        if (query.length >= 2) {
            performSearch(query);
        }
    });
});
</script>

<style>
.search-results-dropdown {
    border-color: #e9ecef;
    border-radius: 0.375rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.search-result-item:hover {
    background-color: #f8f9fa;
}

.search-result-item.bg-light {
    background-color: #e9ecef !important;
}

.search-result-item:last-child {
    border-bottom: none !important;
}
</style>
@endpush