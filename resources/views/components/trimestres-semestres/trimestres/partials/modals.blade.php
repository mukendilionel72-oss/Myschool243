<!-- MODAL CRÉATION TRIMESTRE -->
<div class="modal fade" id="createTrimestreModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouveau trimestre</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.trimestres.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Année scolaire <span class="text-danger">*</span></label>
                        <select name="annee_scolaire_id" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach($anneesScolaires as $annee)
                                <option value="{{ $annee->id }}">{{ $annee->annee }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trimestre <span class="text-danger">*</span></label>
                        <select name="nom" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach(App\Models\Trimestre::TRIMESTRES as $trimestre)
                                <option value="{{ $trimestre }}">{{ $trimestre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select">
                            @foreach(App\Models\Trimestre::STATUTS as $value => $label)
                                <option value="{{ $value }}" {{ $value == 'planifie' ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL MODIFICATION TRIMESTRE -->
<div class="modal fade" id="editTrimestreModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier le trimestre</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editTrimestreForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Année scolaire <span class="text-danger">*</span></label>
                        <select name="annee_scolaire_id" id="edit_annee_scolaire_id" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach($anneesScolaires as $annee)
                                <option value="{{ $annee->id }}">{{ $annee->annee }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trimestre <span class="text-danger">*</span></label>
                        <select name="nom" id="edit_nom" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach(App\Models\Trimestre::TRIMESTRES as $trimestre)
                                <option value="{{ $trimestre }}">{{ $trimestre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select name="statut" id="edit_statut" class="form-select">
                            @foreach(App\Models\Trimestre::STATUTS as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL GÉNÉRATION TRIMESTRES -->
<div class="modal fade" id="genererTrimestresModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-info">Générer les trimestres</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.trimestres.generer') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Générer automatiquement les 3 trimestres pour une année scolaire.</p>
                    <div class="mb-3">
                        <label class="form-label">Année scolaire <span class="text-danger">*</span></label>
                        <select name="annee_scolaire_id" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach($anneesScolaires as $annee)
                                <option value="{{ $annee->id }}">{{ $annee->annee }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="alert alert-info mb-0">
                        <i class="feather-info me-2"></i>
                        Les trimestres suivants seront créés : 1er Trimestre, 2ème Trimestre, 3ème Trimestre
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-info">Générer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL DÉTAILS TRIMESTRE -->
<div class="modal fade" id="trimestreDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="feather-layers me-2"></i>Détails du trimestre
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="trimestreDetailsContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement des informations...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>