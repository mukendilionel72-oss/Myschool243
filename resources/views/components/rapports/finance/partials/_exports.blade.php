<!-- Modal d'export -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="feather-download me-2"></i>
                    Exporter les données
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Type de rapport</label>
                    <select class="form-select" id="exportType" required>
                        <option value="">Sélectionnez...</option>
                        <option value="paiements">Paiements</option>
                        <option value="frais">Frais scolaires</option>
                        <option value="recouvrement">Recouvrement</option>
                        <option value="tresorerie">Trésorerie</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Format</label>
                    <div class="d-flex gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="format" id="formatPdf" value="pdf" checked>
                            <label class="form-check-label" for="formatPdf">
                                <i class="feather-file-text me-1"></i>PDF
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="format" id="formatCsv" value="csv">
                            <label class="form-check-label" for="formatCsv">
                                <i class="feather-file me-1"></i>CSV
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Période</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="date" class="form-control" id="exportDateDebut" value="{{ request('date_debut') }}" placeholder="Date début">
                        </div>
                        <div class="col-6">
                            <input type="date" class="form-control" id="exportDateFin" value="{{ request('date_fin') }}" placeholder="Date fin">
                        </div>
                    </div>
                </div>

                <!-- Filtres cachés -->
                <input type="hidden" id="exportEtablissementId" value="{{ request('etablissement_id') }}">
                <input type="hidden" id="exportAnneeScolaireId" value="{{ request('annee_scolaire_id') }}">
                <input type="hidden" id="exportDeviseId" value="{{ request('devise_id') }}">
                <input type="hidden" id="exportSearch" value="{{ request('search') }}">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="exportBtn">
                    <i class="feather-download me-2"></i>Exporter
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#exportBtn').on('click', function() {
            const type = $('#exportType').val();
            const format = $('input[name="format"]:checked').val();

            if (!type) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Attention',
                    text: 'Veuillez sélectionner un type de rapport'
                });
                return;
            }

            // ✅ CORRECTION: Construction de l'URL avec les routes nommées
            let url;
            
            if (format === 'pdf') {
                // Utilisation de la route nommée avec un placeholder
                url = '{{ route("admin.rapports-finance.export.pdf", ["type" => "REPLACE_TYPE"]) }}';
            } else {
                url = '{{ route("admin.rapports-finance.export.csv", ["type" => "REPLACE_TYPE"]) }}';
            }
            
            // Remplacer le placeholder par le type réel
            url = url.replace('REPLACE_TYPE', type);
            
            // Ajouter les paramètres de filtres
            const params = new URLSearchParams();
            
            const etablissement = $('#exportEtablissementId').val();
            if (etablissement) params.append('etablissement_id', etablissement);
            
            const annee = $('#exportAnneeScolaireId').val();
            if (annee) params.append('annee_scolaire_id', annee);
            
            const devise = $('#exportDeviseId').val();
            if (devise) params.append('devise_id', devise);
            
            const search = $('#exportSearch').val();
            if (search) params.append('search', search);
            
            const dateDebut = $('#exportDateDebut').val();
            if (dateDebut) params.append('date_debut', dateDebut);
            
            const dateFin = $('#exportDateFin').val();
            if (dateFin) params.append('date_fin', dateFin);
            
            // Ajouter l'onglet actif
            const activeTab = $('.nav-tabs .nav-link.active').attr('href');
            if (activeTab) {
                const tabId = activeTab.replace('#', '');
                params.append('tab', tabId);
            }
            
            if (params.toString()) {
                url += '?' + params.toString();
            }

            // Ouvrir dans un nouvel onglet pour téléchargement
            window.open(url, '_blank');
            
            // Fermer le modal
            $('#exportModal').modal('hide');
        });

        // Réinitialiser les champs quand le modal est fermé
        $('#exportModal').on('hidden.bs.modal', function() {
            $('#exportType').val('');
            $('#formatPdf').prop('checked', true);
        });
    });
</script>
@endpush