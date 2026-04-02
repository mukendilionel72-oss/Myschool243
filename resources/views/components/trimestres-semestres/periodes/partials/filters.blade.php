<!-- [ Filtres et Recherche Périodes ] start -->
<div class="col-xxl-12 mb-4">
    <div class="card stretch stretch-full">
        <div class="card-header">
            <h5 class="card-title">
                <i class="feather-search me-2"></i>
                Recherche et filtres - Périodes
            </h5>
           
        </div>
        <div class="card-body">
            <div class="row g-4">
                <!-- Recherche avec autocomplétion -->
                <div class="col-lg-4">
                    <label class="form-label fw-semibold">Rechercher une période</label>
                    <div class="position-relative">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="feather-search text-muted"></i>
                            </span>
                            <input type="text" id="searchInput{{ ucfirst($prefix) }}"
                                class="form-control border-start-0 ps-0 periode-search-input"
                                placeholder="Période, année..."
                                value="{{ request('search') ?? '' }}"
                                autocomplete="off"
                                data-search-url="{{ route('admin.periodes-scolaires.search') }}">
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
                            <option value="">Année scolaire</option>
                            @foreach($anneesScolaires as $annee)
                                <option value="{{ $annee->id }}" {{ request('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                                    {{ $annee->annee }}
                                </option>
                            @endforeach
                        </select>

                        <select id="semestreFilter{{ ucfirst($prefix) }}" class="form-select" style="width: auto; min-width: 120px;">
                            <option value="">Semestre</option>
                            @foreach($semestres as $semestre)
                                <option value="{{ $semestre->id }}" {{ request('semestre_id') == $semestre->id ? 'selected' : '' }}>
                                    {{ $semestre->libelle_court }}
                                </option>
                            @endforeach
                        </select>

                        <select id="trimestreFilter{{ ucfirst($prefix) }}" class="form-select" style="width: auto; min-width: 120px;">
                            <option value="">Trimestre</option>
                            @foreach($trimestres as $trimestre)
                                <option value="{{ $trimestre->id }}" {{ request('trimestre_id') == $trimestre->id ? 'selected' : '' }}>
                                    {{ $trimestre->nom }}
                                </option>
                            @endforeach
                        </select>

                        <select id="statutFilter{{ ucfirst($prefix) }}" class="form-select" style="width: auto; min-width: 120px;">
                            <option value="">Statut</option>
                            @foreach($statuts as $value => $label)
                                <option value="{{ $value }}" {{ request('statut') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <select id="typePeriodeFilter" class="form-select" style="width: auto; min-width: 120px;">
                            <option value="">Type</option>
                            <option value="enseignement" {{ request('type_periode') == 'enseignement' ? 'selected' : '' }}>Enseignement</option>
                            <option value="examen" {{ request('type_periode') == 'examen' ? 'selected' : '' }}>Examen</option>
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
            @if (request('search') || request('annee_scolaire_id') || request('semestre_id') || request('trimestre_id') || request('statut') || request('type_periode'))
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
                        @if (request('semestre_id'))
                            <span class="badge bg-soft-success text-success p-2">
                                <i class="feather-tag me-1"></i>
                                Semestre: {{ $semestres->find(request('semestre_id'))?->libelle_court }}
                                <a href="{{ route($route, array_merge(request()->except(['semestre_id', 'page']))) }}"
                                    class="ms-2 text-success">
                                    <i class="feather-x"></i>
                                </a>
                            </span>
                        @endif
                        @if (request('trimestre_id'))
                            <span class="badge bg-soft-warning text-warning p-2">
                                <i class="feather-tag me-1"></i>
                                Trimestre: {{ $trimestres->find(request('trimestre_id'))?->nom }}
                                <a href="{{ route($route, array_merge(request()->except(['trimestre_id', 'page']))) }}"
                                    class="ms-2 text-warning">
                                    <i class="feather-x"></i>
                                </a>
                            </span>
                        @endif
                        @if (request('statut'))
                            <span class="badge bg-soft-secondary text-secondary p-2">
                                <i class="feather-tag me-1"></i>
                                Statut: {{ $statuts[request('statut')] ?? '' }}
                                <a href="{{ route($route, array_merge(request()->except(['statut', 'page']))) }}"
                                    class="ms-2 text-secondary">
                                    <i class="feather-x"></i>
                                </a>
                            </span>
                        @endif
                        @if (request('type_periode'))
                            <span class="badge bg-soft-info text-info p-2">
                                <i class="feather-filter me-1"></i>
                                Type: {{ request('type_periode') == 'enseignement' ? 'Enseignement' : 'Examen' }}
                                <a href="{{ route($route, array_merge(request()->except(['type_periode', 'page']))) }}"
                                    class="ms-2 text-info">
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
<!-- [ Filtres et Recherche Périodes ] end -->

@push('scripts')
<script>
$(document).ready(function() {
    // ===== AUTOCOMPLÉTION POUR LA RECHERCHE DES PÉRIODES =====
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
        if (!$(e.target).closest('.periode-search-input, .search-results-dropdown').length) {
            searchResults.hide();
        }
    });

    // Fonction de recherche
    function performSearch(query) {
        $.ajax({
            url: searchUrl,
            method: 'GET',
            data: { q: query },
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
            success: function(periodes) {
                if (periodes.length === 0) {
                    searchResults.html(`
                        <div class="text-center py-4 text-muted">
                            <i class="feather-search fs-4 d-block mb-2"></i>
                            <span>Aucune période trouvée</span>
                        </div>
                    `).show();
                    return;
                }
                
                let html = '';
                periodes.forEach(function(periode) {
                    const statutClass = periode.statut_color || 'secondary';
                    html += `
                        <div class="search-result-item p-2 border-bottom" 
                             style="cursor: pointer;"
                             data-id="${periode.id}"
                             data-text="${periode.text}">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary">${periode.periode}</span>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">${periode.annee_scolaire || 'N/A'}</div>
                                    <small class="text-muted">
                                        ${periode.semestre ? periode.semestre.libelle_court + ' - ' : ''}
                                        ${periode.trimestre ? periode.trimestre.nom : ''}
                                    </small>
                                </div>
                                <span class="badge bg-soft-${statutClass} text-${statutClass}">
                                    ${periode.statut_libelle}
                                </span>
                            </div>
                            ${periode.date_debut_formatee ? `
                                <div class="mt-1 small text-muted">
                                    <i class="feather-calendar me-1"></i>
                                    ${periode.date_debut_formatee} - ${periode.date_fin_formatee || '...'}
                                </div>
                            ` : ''}
                        </div>
                    `;
                });
                
                searchResults.html(html).show();
            },
            error: function() {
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
        const periodeText = $(this).data('text');
        const periodeId = $(this).data('id');
        
        searchInput.val(periodeText);
        searchResults.hide();
        
        // Optionnel : Ajouter l'ID comme paramètre caché ou rediriger
        // window.location.href = '{{ route($route) }}?periode_id=' + periodeId;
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

        const semestre = $('#semestreFilter{{ ucfirst($prefix) }}').val();
        if (semestre) {
            params.push('semestre_id=' + semestre);
        }

        const trimestre = $('#trimestreFilter{{ ucfirst($prefix) }}').val();
        if (trimestre) {
            params.push('trimestre_id=' + trimestre);
        }

        const statut = $('#statutFilter{{ ucfirst($prefix) }}').val();
        if (statut) {
            params.push('statut=' + statut);
        }

        const typePeriode = $('#typePeriodeFilter').val();
        if (typePeriode) {
            params.push('type_periode=' + typePeriode);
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