{{-- resources/views/components/classement/partials/top3-tab.blade.php --}}

<div class="filter-section">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Année scolaire</label>
            <select id="anneeScolaireTop3" class="form-select">
                <option value="">Toutes les années</option>
                @foreach($anneesScolaires as $annee)
                    <option value="{{ $annee->id }}">{{ $annee->annee }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="col-md-6">
            <label class="form-label fw-semibold">&nbsp;</label>
            <button id="chargerTop3Btn" class="btn btn-primary w-100">
                <i class="feather-trending-up me-1"></i> Charger le Top 3
            </button>
        </div>
    </div>
</div>

<!-- Top 3 Cards -->
<div id="top3Container">
    <div class="row justify-content-center">
        <div class="col-12 text-center py-5 text-muted">
            <i class="feather-award fs-40 mb-3 d-block"></i>
            <p>Sélectionnez une année scolaire et cliquez sur "Charger"</p>
        </div>
    </div>
</div>