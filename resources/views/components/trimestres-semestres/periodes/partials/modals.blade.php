<!-- MODAL CRÉATION PÉRIODE (SIMPLE) -->
<div class="modal fade" id="createPeriodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouvelle période</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.periodes-scolaires.store') }}" method="POST">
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
                        <label class="form-label">Semestre <span class="text-danger">*</span></label>
                        <select name="semestre_id" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach($semestres as $semestre)
                                <option value="{{ $semestre->id }}">{{ $semestre->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trimestre <span class="text-danger">*</span></label>
                        <select name="trimestre_id" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach($trimestres as $trimestre)
                                <option value="{{ $trimestre->id }}">{{ $trimestre->nom }} ({{ $trimestre->anneeScolaire->annee ?? '' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Période <span class="text-danger">*</span></label>
                        <select name="periode" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach(App\Models\PeriodesScolaire::PERIODES as $periode)
                                <option value="{{ $periode }}">{{ $periode }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date début</label>
                            <input type="date" name="date_debut" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date fin</label>
                            <input type="date" name="date_fin" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Limite notes</label>
                            <input type="date" name="date_limit_notes" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Limite bulletins</label>
                            <input type="date" name="date_limit_bulletin" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select">
                            @foreach(App\Models\PeriodesScolaire::STATUTS as $value => $label)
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

<!-- MODAL MODIFICATION PÉRIODE (SIMPLE) -->
<div class="modal fade" id="editPeriodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier la période</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editPeriodeForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <!-- Champs cachés pour les IDs -->
                    <input type="hidden" name="annee_scolaire_id" id="edit_annee_scolaire_id">
                    <input type="hidden" name="semestre_id" id="edit_semestre_id">
                    <input type="hidden" name="trimestre_id" id="edit_trimestre_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Période</label>
                        <input type="text" id="edit_periode" class="form-control" readonly>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date début</label>
                            <input type="date" name="date_debut" id="edit_date_debut" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date fin</label>
                            <input type="date" name="date_fin" id="edit_date_fin" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Limite notes</label>
                            <input type="date" name="date_limit_notes" id="edit_date_limit_notes" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Limite bulletins</label>
                            <input type="date" name="date_limit_bulletin" id="edit_date_limit_bulletin" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select name="statut" id="edit_statut" class="form-select">
                            @foreach(App\Models\PeriodesScolaire::STATUTS as $value => $label)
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

<!-- MODAL GÉNÉRATION PÉRIODES -->
<div class="modal fade" id="genererPeriodesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-info">Générer les périodes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.periodes-scolaires.generer') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Générer automatiquement les 9 périodes (P1 à EXAM-T3) pour une année scolaire.</p>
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
                        <label class="form-label">Trimestre pour le Semestre 1 <span class="text-danger">*</span></label>
                        <select name="trimestre_semestre_1" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach($trimestres as $trimestre)
                                <option value="{{ $trimestre->id }}">{{ $trimestre->nom }} ({{ $trimestre->anneeScolaire->annee ?? '' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trimestre pour le Semestre 2 <span class="text-danger">*</span></label>
                        <select name="trimestre_semestre_2" class="form-select" required>
                            <option value="">Sélectionner</option>
                            @foreach($trimestres as $trimestre)
                                <option value="{{ $trimestre->id }}">{{ $trimestre->nom }} ({{ $trimestre->anneeScolaire->annee ?? '' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="alert alert-info mb-0">
                        <i class="feather-info me-2"></i>
                        Les périodes suivantes seront créées : P1, P2, EXAM-T1 (Semestre 1) et P3, P4, EXAM-T2, P5, P6, EXAM-T3 (Semestre 2)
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

<!-- MODAL DÉTAILS PÉRIODE -->
<div class="modal fade" id="periodeDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="feather-clock me-2"></i>Détails de la période
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="periodeDetailsContent">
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