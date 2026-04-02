{{-- resources/views/components/classement/partials/general-tab.blade.php --}}

<div class="filter-section">
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Année scolaire</label>
            <select id="anneeScolaireGeneral" class="form-select">
                <option value="">Toutes les années</option>
                @foreach($anneesScolaires as $annee)
                    <option value="{{ $annee->id }}">{{ $annee->annee }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="col-md-3">
            <label class="form-label fw-semibold">Type</label>
            <select id="typeClassementGeneral" class="form-select">
                <option value="annuel">Annuel</option>
                <option value="semestre">Semestre</option>
                <option value="periode">Période</option>
            </select>
        </div>
        
        <div class="col-md-5">
            <label class="form-label fw-semibold">&nbsp;</label>
            <button id="chargerGeneralBtn" class="btn btn-primary w-100">
                <i class="feather-search me-1"></i> Charger le classement général
            </button>
        </div>
    </div>
</div>

<!-- Tableau classement général -->
<div class="card ranking-table">
    <div class="card-header">
        <h5 class="card-title">
            <i class="feather-globe me-2"></i> Classement général de l'établissement
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Rang</th>
                        <th>Matricule</th>
                        <th>Élève</th>
                        <th>Classe</th>
                        <th>Pourcentage</th>
                        <th>Mention</th>
                        <th>Décision</th>
                    </tr>
                </thead>
                <tbody id="generalTableBody">
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="feather-info me-2"></i> Sélectionnez les filtres et cliquez sur "Charger"
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<div id="generalPagination" class="d-flex justify-content-center mt-3"></div>