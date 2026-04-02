@if($pourcentages->count() > 0)
<table class="table table-bordered table-hover" width="100%" cellspacing="0">
    <thead class="thead-dark">
        <tr>
            <th>#</th>
            <th>Élève</th>
            <th>Classe</th>
            <th>Période</th>
            <th>Pourcentage</th>
            <th>Rang</th>
            <th>Mention</th>
            <th>Décision</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pourcentages as $pourcentage)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                <strong>{{ $pourcentage->elefe->personne->nom_complet ?? 'N/A' }}</strong><br>
                <small class="text-muted">{{ $pourcentage->elefe->matricule ?? '' }}</small>
            </td>
            <td>{{ $pourcentage->elefe->classe_actuelle->nom ?? 'N/A' }}</td>
            <td>{{ $pourcentage->periodes_scolaire->periode ?? 'N/A' }}</td>
            <td class="font-weight-bold">
                <span class="badge badge-{{ $pourcentage->pourcentage_general >= 50 ? 'success' : 'danger' }}">
                    {{ number_format($pourcentage->pourcentage_general, 1) }}%
                </span>
            </td>
            <td>
                <span class="badge badge-info">{{ $pourcentage->rang_classe ?? 'N/A' }}</span>
            </td>
            <td>{{ $pourcentage->mention ?? '-' }}</td>
            <td>
                <span class="badge badge-{{ $pourcentage->decision == 'Admis' ? 'success' : 'warning' }}">
                    {{ $pourcentage->decision ?? '-' }}
                </span>
            </td>
            <td>
                <a href="{{ route('admin.pourcentages.show.general', $pourcentage->id) }}" 
                   class="btn btn-sm btn-info">
                    <i class="fas fa-eye"></i>
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle"></i> 
    Aucun résultat trouvé.
</div>
@endif