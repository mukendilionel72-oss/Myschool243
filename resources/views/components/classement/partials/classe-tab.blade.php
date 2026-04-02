{{-- resources/views/components/classement/partials/classe-tab.blade.php --}}

<div class="filter-section">
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label fw-semibold">Classe</label>
            <select id="classeFilter" class="form-select">
                <option value="">Sélectionner une classe</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}">
                        {{ $classe->nom }} 
                        @if($classe->section) {{ $classe->section->nom_section }} @endif
                        @if($classe->option) ({{ $classe->option->nom_option }}) @endif
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="col-md-3">
            <label class="form-label fw-semibold">Période</label>
            <select id="periodeFilter" class="form-select">
                <option value="">Toutes les périodes</option>
                @foreach($periodes as $periode)
                    <option value="{{ $periode->id }}">{{ $periode->periode }} ({{ $periode->anneeScolaire->annee ?? '' }})</option>
                @endforeach
            </select>
        </div>
        
        <div class="col-md-2">
            <label class="form-label fw-semibold">Type</label>
            <select id="typeClassement" class="form-select">
                <option value="periode">Période</option>
                <option value="semestre">Semestre</option>
                <option value="annuel">Annuel</option>
            </select>
        </div>
        
        <div class="col-md-4">
            <label class="form-label fw-semibold">&nbsp;</label>
            <div class="d-flex gap-2">
                <button id="genererClassementBtn" class="btn btn-primary">
                    <i class="feather-refresh-cw me-1"></i> Générer
                </button>
                <button id="validerClassementBtn" class="btn btn-success">
                    <i class="feather-check-circle me-1"></i> Valider
                </button>
                <button id="exportCsvBtn" class="btn btn-info">
                    <i class="feather-download me-1"></i> Export CSV
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques de la classe -->
<div id="classeStats"></div>

<!-- Tableau de classement -->
<div class="card ranking-table">
    <div class="card-header">
        <h5 class="card-title">
            <i class="feather-trophy me-2"></i> Classement des élèves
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
                        <th>Points obtenus</th>
                        <th>Points max</th>
                        <th>Pourcentage</th>
                        <th>Mention</th>
                        <th>Décision</th>
                    </tr>
                </thead>
                <tbody id="classementTableBody">
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="feather-info me-2"></i> Sélectionnez une classe et cliquez sur "Générer"
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>