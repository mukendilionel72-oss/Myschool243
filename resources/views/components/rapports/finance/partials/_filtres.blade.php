<div class="row g-4">
    <!-- Filtres communs à tous les rapports -->
    <div class="col-lg-3">
        <label class="form-label fw-semibold">Établissement</label>
        <select class="form-select" id="etablissementFilter">
            <option value="">Tous les établissements</option>
            @foreach($etablissements as $etab)
                <option value="{{ $etab->id }}" {{ $etablissementId == $etab->id ? 'selected' : '' }}>
                    {{ $etab->nom }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-lg-3">
        <label class="form-label fw-semibold">Année scolaire</label>
        <select class="form-select" id="anneeScolaireFilter">
            <option value="">Toutes les années</option>
            @foreach($anneesScolaires as $annee)
                <option value="{{ $annee->id }}" {{ $anneeScolaireId == $annee->id ? 'selected' : '' }}>
                    {{ $annee->annee ?? $annee->code }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-lg-3">
        <label class="form-label fw-semibold">Devise</label>
        <select class="form-select" id="deviseFilter">
            <option value="">Toutes les devises</option>
            @foreach($devises as $devise)
                <option value="{{ $devise->id }}" {{ $deviseId == $devise->id ? 'selected' : '' }}>
                    {{ $devise->code }} - {{ $devise->nom }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-lg-3">
        <label class="form-label fw-semibold">Période</label>
        <div class="d-flex gap-2">
            <input type="date" class="form-control" id="dateDebut" value="{{ request('date_debut') }}" placeholder="Date début">
            <input type="date" class="form-control" id="dateFin" value="{{ request('date_fin') }}" placeholder="Date fin">
        </div>
    </div>

    <div class="col-12">
        <div class="d-flex gap-2 justify-content-end">
            <button type="button" class="btn btn-primary" id="applyFilters">
                <i class="feather-filter me-2"></i>Appliquer
            </button>
            <a href="{{ route('admin.rapports-finance.index') }}" class="btn btn-soft-secondary">
                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
            </a>
        </div>
    </div>
</div>

<!-- Filtres actifs -->
@if(request('etablissement_id') || request('annee_scolaire_id') || request('devise_id') || request('date_debut') || request('date_fin'))
    <div class="mt-3 pt-3 border-top">
        <div class="d-flex align-items-center flex-wrap gap-2">
            <span class="fw-semibold me-2">Filtres actifs:</span>
            
            @if(request('etablissement_id'))
                @php $etab = $etablissements->find(request('etablissement_id')); @endphp
                <span class="badge bg-soft-primary text-primary p-2">
                    <i class="feather-home me-1"></i>
                    Établissement: {{ $etab->nom ?? request('etablissement_id') }}
                    <a href="{{ route('admin.rapports-finance.index', array_merge(request()->except(['etablissement_id', 'page']))) }}"
                        class="ms-2 text-primary">
                        <i class="feather-x"></i>
                    </a>
                </span>
            @endif

            @if(request('annee_scolaire_id'))
                @php $annee = $anneesScolaires->find(request('annee_scolaire_id')); @endphp
                <span class="badge bg-soft-success text-success p-2">
                    <i class="feather-calendar me-1"></i>
                    Année: {{ $annee->annee ?? $annee->code }}
                    <a href="{{ route('admin.rapports-finance.index', array_merge(request()->except(['annee_scolaire_id', 'page']))) }}"
                        class="ms-2 text-success">
                        <i class="feather-x"></i>
                    </a>
                </span>
            @endif

            @if(request('devise_id'))
                @php $devise = $devises->find(request('devise_id')); @endphp
                <span class="badge bg-soft-info text-info p-2">
                    <i class="feather-dollar-sign me-1"></i>
                    Devise: {{ $devise->code ?? request('devise_id') }}
                    <a href="{{ route('admin.rapports-finance.index', array_merge(request()->except(['devise_id', 'page']))) }}"
                        class="ms-2 text-info">
                        <i class="feather-x"></i>
                    </a>
                </span>
            @endif

            @if(request('date_debut'))
                <span class="badge bg-soft-warning text-warning p-2">
                    <i class="feather-calendar me-1"></i>
                    Du: {{ \Carbon\Carbon::parse(request('date_debut'))->format('d/m/Y') }}
                    <a href="{{ route('admin.rapports-finance.index', array_merge(request()->except(['date_debut', 'page']))) }}"
                        class="ms-2 text-warning">
                        <i class="feather-x"></i>
                    </a>
                </span>
            @endif

            @if(request('date_fin'))
                <span class="badge bg-soft-danger text-danger p-2">
                    <i class="feather-calendar me-1"></i>
                    Au: {{ \Carbon\Carbon::parse(request('date_fin'))->format('d/m/Y') }}
                    <a href="{{ route('admin.rapports-finance.index', array_merge(request()->except(['date_fin', 'page']))) }}"
                        class="ms-2 text-danger">
                        <i class="feather-x"></i>
                    </a>
                </span>
            @endif
        </div>
    </div>
@endif

<script>
    $(document).ready(function() {
        $('#applyFilters').on('click', function() {
            let url = '{{ route('admin.rapports-finance.index') }}?';
            const params = [];

            const etablissement = $('#etablissementFilter').val();
            if (etablissement) params.push('etablissement_id=' + etablissement);

            const annee = $('#anneeScolaireFilter').val();
            if (annee) params.push('annee_scolaire_id=' + annee);

            const devise = $('#deviseFilter').val();
            if (devise) params.push('devise_id=' + devise);

            const dateDebut = $('#dateDebut').val();
            if (dateDebut) params.push('date_debut=' + dateDebut);

            const dateFin = $('#dateFin').val();
            if (dateFin) params.push('date_fin=' + dateFin);

            // Conserver l'onglet actif
            const activeTab = $('.nav-tabs .nav-link.active').attr('href').replace('#', '');
            if (activeTab) params.push('tab=' + activeTab);

            if (params.length > 0) {
                window.location.href = url + params.join('&');
            } else {
                window.location.href = '{{ route('admin.rapports-finance.index') }}';
            }
        });
    });
</script>