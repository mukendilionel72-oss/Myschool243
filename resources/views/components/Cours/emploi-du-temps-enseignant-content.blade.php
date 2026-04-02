<!-- Informations enseignant -->
<div class="info-card mb-4">
    <div class="row">
        <div class="col-md-4">
            <p class="mb-0"><strong>Enseignant :</strong> 
                <span class="badge bg-primary">{{ $enseignant->nom_complet }}</span>
            </p>
        </div>
        <div class="col-md-4">
            <p class="mb-0"><strong>Matricule :</strong> 
                <span class="fw-normal">{{ $enseignant->matricule }}</span>
            </p>
        </div>
        <div class="col-md-4">
            <p class="mb-0"><strong>Spécialité :</strong> 
                <span class="fw-normal">{{ $enseignant->specialite ?? 'Non spécifiée' }}</span>
            </p>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-4">
            <p class="mb-0"><strong>Année scolaire :</strong> 
                <span class="fw-normal">{{ App\Models\AnneesScolaire::find($anneeScolaireId)?->annee ?? $anneeScolaireId }}</span>
            </p>
        </div>
        <div class="col-md-4">
            <p class="mb-0"><strong>Total cours :</strong> 
                <span class="fw-bold">{{ collect($coursGroupes)->flatten()->count() }}</span>
            </p>
        </div>
    </div>
</div>

<!-- Tableau des cours par jour -->
<div class="table-responsive">
    <table class="table table-bordered table-hover table-emploi">
        <thead class="table-light">
            <tr>
                <th class="text-center" style="width: 120px;">Jour</th>
                <th class="text-center">Horaire</th>
                <th class="text-center">Classe</th>
                <th class="text-center">Matière</th>
                <th class="text-center">Salle</th>
            </tr>
        </thead>
        <tbody>
            @php $hasCours = false; @endphp
            @foreach($jours as $jour)
                @php
                    $coursDuJour = $coursGroupes[$jour] ?? collect();
                @endphp
                
                @if($coursDuJour->isNotEmpty())
                    @php $hasCours = true; @endphp
                    @foreach($coursDuJour as $index => $cour)
                        <tr>
                            @if($index == 0)
                                <td rowspan="{{ $coursDuJour->count() }}" 
                                    class="align-middle text-center fw-bold bg-light">
                                    {{ ucfirst($jour) }}
                                </td>
                            @endif
                            <td class="text-center">
                                {{ $cour->heure_debut ? Carbon\Carbon::parse($cour->heure_debut)->format('H:i') : '??' }} - 
                                {{ $cour->heure_fin ? Carbon\Carbon::parse($cour->heure_fin)->format('H:i') : '??' }}
                            </td>
                            <td>
                                @php
                                    $sectionNom = $cour->class && $cour->class->section ? 
                                        ($cour->class->section->nom_section ?? $cour->class->section->nom) : '';
                                    $sectionLettre = $cour->class && $cour->class->section_lettre ? 
                                        ' - ' . $cour->class->section_lettre : '';
                                @endphp
                                <span class="badge bg-primary">{{ $cour->class->nom ?? 'N/A' }}</span>
                                @if($sectionNom || $sectionLettre)
                                    <small class="text-muted d-block">{{ $sectionNom }}{{ $sectionLettre }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="fw-semibold">{{ $cour->matiere->nom ?? 'N/A' }}</span>
                                @if($cour->matiere && $cour->matiere->coefficient)
                                    <small class="text-muted d-block">
                                        Coef: {{ $cour->matiere->coefficient }}
                                    </small>
                                @endif
                            </td>
                            <td>
                                @if($cour->class && $cour->class->salle)
                                    <span class="badge bg-soft-secondary text-secondary">
                                        <i class="feather-map-pin me-1"></i>
                                        {{ $cour->class->salle }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
            @endforeach
            
            @if(!$hasCours)
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="text-muted">
                            <i class="feather-calendar fs-40 mb-3 d-block"></i>
                            <p class="mb-2 fw-semibold">Aucun cours programmé</p>
                            <p class="fs-13">Cet enseignant n'a aucun cours pour le moment.</p>
                        </div>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>