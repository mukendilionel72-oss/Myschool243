{{-- resources/views/components/classement/partials/statistiques-tab.blade.php --}}

<div class="filter-section">
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Classe</label>
            <select id="classeStatsFilter" class="form-select">
                <option value="">Toutes les classes</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}">
                        {{ $classe->nom }} 
                        @if($classe->section) {{ $classe->section->nom_section }} @endif
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="col-md-3">
            <label class="form-label fw-semibold">Période</label>
            <select id="periodeStatsFilter" class="form-select">
                <option value="">Toutes les périodes</option>
                @foreach($periodes as $periode)
                    <option value="{{ $periode->id }}">{{ $periode->periode }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="col-md-5">
            <label class="form-label fw-semibold">&nbsp;</label>
            <button id="chargerStatsBtn" class="btn btn-primary w-100">
                <i class="feather-bar-chart-2 me-1"></i> Charger les statistiques
            </button>
        </div>
    </div>
</div>

<!-- Statistiques Cards -->
<div id="statsCardsContainer"></div>

<!-- Graphique des mentions -->
<div class="card mt-3">
    <div class="card-header">
        <h5 class="card-title">
            <i class="feather-pie-chart me-2"></i> Répartition des mentions
        </h5>
    </div>
    <div class="card-body">
        <canvas id="mentionsChart" style="max-height: 300px;"></canvas>
    </div>
</div>