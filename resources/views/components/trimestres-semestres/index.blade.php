@extends('base')

@section('title')
    Gestion des trimestres, semestres et périodes - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des trimestres, semestres et périodes</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Trimestres & Semestres & Périodes</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex d-md-none">
                            <a href="javascript:void(0)" class="page-header-right-close-toggle">
                                <i class="feather-arrow-left me-2"></i>
                                <span>Retour</span>
                            </a>
                        </div>
                    </div>
                    <div class="d-md-none d-flex align-items-center">
                        <a href="javascript:void(0)" class="page-header-right-open-toggle">
                            <i class="feather-align-right fs-20"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- [ page-header ] end -->

            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row">
                    <!-- Onglets -->
                    <div class="col-xxl-12 mb-4">
                        <ul class="nav nav-tabs" id="gestionTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="trimestres-tab" data-bs-toggle="tab"
                                    data-bs-target="#trimestres" type="button" role="tab">
                                    <i class="feather-layers me-2"></i>Trimestres
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="semestres-tab" data-bs-toggle="tab" data-bs-target="#semestres"
                                    type="button" role="tab">
                                    <i class="feather-calendar me-2"></i>Semestres
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="periodes-tab" data-bs-toggle="tab" data-bs-target="#periodes"
                                    type="button" role="tab">
                                    <i class="feather-clock me-2"></i>Périodes
                                </button>
                            </li>
                        </ul>
                    </div>

                    <!-- Contenu des onglets -->
                    <div class="tab-content" id="gestionTabsContent">
                        <!-- ============ ONGLET TRIMESTRES ============ -->
                        <div class="tab-pane fade show active" id="trimestres" role="tabpanel">
                            @include('components.trimestres-semestres.trimestres.partials.stats', [
                                'stats' => $statsTrimestres,
                                'trimestres' => $trimestresPaginated,
                            ])

                            @include('components.trimestres-semestres.trimestres.partials.filters', [
                                'anneesScolaires' => $anneesScolaires,
                                'statuts' => \App\Models\Trimestre::STATUTS,
                                'route' => 'admin.trimestres.index',
                                'prefix' => 'trimestre',
                            ])

                            @include('components.trimestres-semestres.trimestres.partials.table', [
                                'trimestres' => $trimestresPaginated,
                                'sortBy' => $sortByTrimestres ?? 'created_at',
                                'sortDir' => $sortDirTrimestres ?? 'desc',
                            ])
                        </div>

                        <!-- ============ ONGLET SEMESTRES ============ -->
                        <div class="tab-pane fade" id="semestres" role="tabpanel">
                            @include('components.trimestres-semestres.semestres.partials.stats', [
                                'stats' => $statsSemestres,
                                'semestres' => $semestresPaginated,
                            ])

                            @include('components.trimestres-semestres.semestres.partials.filters', [
                                'anneesScolaires' => $anneesScolaires,
                                'route' => 'admin.semestres.index',
                                'prefix' => 'semestre',
                            ])

                            @include('components.trimestres-semestres.semestres.partials.table', [
                                'semestres' => $semestresPaginated,
                                'sortBy' => $sortBySemestres ?? 'id',
                                'sortDir' => $sortDirSemestres ?? 'asc',
                            ])
                        </div>

                        <!-- ============ ONGLET PÉRIODES ============ -->
                        <div class="tab-pane fade" id="periodes" role="tabpanel">
                            @include('components.trimestres-semestres.periodes.partials.stats', [
                                'stats' => $statsPeriodes,
                                'periodes' => $periodesPaginated,
                            ])

                            @include('components.trimestres-semestres.periodes.partials.filters', [
                                'anneesScolaires' => $anneesScolaires,
                                'semestres' => $semestresListe,
                                'trimestres' => $trimestresListe,
                                'statuts' => \App\Models\PeriodesScolaire::STATUTS,
                                'route' => 'admin.periodes-scolaires.index',
                                'prefix' => 'periode',
                            ])

                            @include('components.trimestres-semestres.periodes.partials.table', [
                                'periodes' => $periodesPaginated,
                                'sortBy' => $sortByPeriodes ?? 'date_debut',
                                'sortDir' => $sortDirPeriodes ?? 'asc',
                            ])
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->

            <!-- [ Footer ] start -->
            @include('Home/container/Footer-page')
            <!-- [ Footer ] end -->

            <!-- [Theme Customizer] start -->
            @include('Home/container/Theme-Customizer')
            <!-- [Theme Customizer] end -->
        </div>
    </main>

    <!-- ============ MODALS TRIMESTRES ============ -->
    @include('components.trimestres-semestres.trimestres.partials.modals', [
        'anneesScolaires' => $anneesScolaires,
    ])

    <!-- ============ MODALS SEMESTRES ============ -->
    @include('components.trimestres-semestres.semestres.partials.modals')

    <!-- ============ MODALS PÉRIODES ============ -->
    @include('components.trimestres-semestres.periodes.partials.modals', [
        'anneesScolaires' => $anneesScolaires,
        'semestres' => $semestresListe,
        'trimestres' => $trimestresListe,
    ])
@endsection

@push('styles')
    <style>
        .avatar-image img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 84, 209, 0.05);
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
        }

        .fs-40 {
            font-size: 40px;
        }

        .card-footer {
            background-color: transparent;
            border-top: 1px solid #e9ecef;
        }

        .btn-primary {
            background-color: #3454d1;
            border-color: #3454d1;
        }

        .fw-bold {
            font-weight: 600;
        }

        .avatar-text.avatar-xs {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        td {
            vertical-align: middle;
        }

        .pagination {
            margin-bottom: 0;
            gap: 5px;
        }

        .page-item .page-link {
            color: #3454d1;
            border-radius: 6px !important;
            margin: 0 2px;
            border: 1px solid #dee2e6;
            padding: 0.5rem 0.85rem;
        }

        .page-item.active .page-link {
            background-color: #3454d1;
            border-color: #3454d1;
            color: white;
        }

        .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #fff;
            border-color: #dee2e6;
        }

        .dropdown-menu button.dropdown-item {
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            padding: 0.25rem 1rem;
            font-size: 0.875rem;
        }

        .dropdown-menu button.dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .modal-content {
            max-height: 85vh;
            overflow-y: auto;
        }

        .modal-body {
            max-height: 70vh;
            overflow-y: auto;
        }

        .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        .nav-tabs {
            border-bottom: 2px solid #dee2e6;
            margin-bottom: 20px;
        }

        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
            border: none;
            padding: 10px 20px;
            margin-right: 10px;
            border-radius: 0;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link:hover {
            color: #3454d1;
            background-color: rgba(52, 84, 209, 0.05);
        }

        .nav-tabs .nav-link.active {
            color: #3454d1;
            background-color: transparent;
            border-bottom: 3px solid #3454d1;
        }

        .nav-tabs .nav-link i {
            margin-right: 8px;
        }

        .tab-pane {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endpush

@push('scripts')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // ============ CONFIGURATION CSRF ============
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        const getCsrfToken = () => {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        };

        (function verifyCsrfToken() {
            const token = getCsrfToken();
            if (!token) {
                console.error('❌ Meta tag CSRF manquant dans la page');
                const meta = document.createElement('meta');
                meta.name = 'csrf-token';
                meta.content = '{{ csrf_token() }}';
                document.head.appendChild(meta);
                console.log('✅ Meta tag CSRF créé automatiquement');
            } else {
                console.log('✅ Token CSRF chargé avec succès');
            }
        })();

        // ============ CLASSE DE GESTION DES REQUÊTES AJAX ============
        class ApiService {
            static async request(url, method = 'POST', data = null) {
                const token = getCsrfToken();
                
                const options = {
                    method: method,
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                };

                if (data) {
                    if (data instanceof FormData) {
                        options.body = data;
                    } else {
                        options.headers['Content-Type'] = 'application/json';
                        options.body = JSON.stringify(data);
                    }
                }

                try {
                    const response = await fetch(url, options);
                    
                    if (response.status === 419) {
                        throw new Error('Votre session a expiré. Veuillez rafraîchir la page.');
                    }
                    
                    if (!response.ok) {
                        const errorData = await response.json().catch(() => ({}));
                        throw new Error(errorData.message || `Erreur ${response.status}`);
                    }
                    
                    return await response.json();
                } catch (error) {
                    console.error('❌ Erreur API:', error);
                    throw error;
                }
            }

            static async get(url) {
                const options = {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                };
                
                try {
                    const response = await fetch(url, options);
                    if (!response.ok) throw new Error(`Erreur ${response.status}`);
                    return await response.json();
                } catch (error) {
                    console.error('❌ Erreur GET:', error);
                    throw error;
                }
            }

            static async post(url, data = null) {
                return this.request(url, 'POST', data);
            }

            static async put(url, data = null) {
                return this.request(url, 'PUT', data);
            }

            static async delete(url) {
                return this.request(url, 'DELETE');
            }
        }

        // ============ CLASSE DE GESTION DES CONFIRMATIONS ============
        class ConfirmationDialog {
            static async confirm(options) {
                return await Swal.fire({
                    title: options.title || 'Confirmer l\'action',
                    html: options.html || '<p>Êtes-vous sûr de vouloir continuer ?</p>',
                    icon: options.icon || 'question',
                    showCancelButton: true,
                    confirmButtonText: options.confirmText || 'Oui, confirmer',
                    cancelButtonText: options.cancelText || 'Annuler',
                    confirmButtonColor: options.confirmColor || '#3454d1',
                    reverseButtons: true,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showLoaderOnConfirm: options.showLoader || false,
                    preConfirm: options.preConfirm || null
                });
            }

            static async success(message, title = 'Succès !', timer = 2000) {
                await Swal.fire({
                    icon: 'success',
                    title: title,
                    text: message,
                    timer: timer,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
            }

            static async error(message, title = 'Erreur') {
                await Swal.fire({
                    icon: 'error',
                    title: title,
                    text: message,
                    confirmButtonColor: '#dc3545'
                });
            }

            static async warning(message, title = 'Attention') {
                await Swal.fire({
                    icon: 'warning',
                    title: title,
                    text: message,
                    confirmButtonColor: '#ffc107'
                });
            }
        }

        // ============ GESTION DES MODALS D'ÉDITION ============
        $(document).ready(function() {
            // MODAL ÉDITION TRIMESTRE
            $('#editTrimestreModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const id = button.data('id');
                const anneeScolaireId = button.data('annee-scolaire-id');
                const nom = button.data('nom');
                const statut = button.data('statut');
                
                console.log('Données trimestre reçues:', { id, anneeScolaireId, nom, statut });
                
                $('#edit_annee_scolaire_id').val(anneeScolaireId);
                $('#edit_nom').val(nom);
                $('#edit_statut').val(statut);
                $('#editTrimestreForm').attr('action', `/admin/trimestres/${id}`);
            });

            // MODAL ÉDITION SEMESTRE
            $('#editSemestreModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const id = button.data('id');
                const nom = button.data('nom');
                
                console.log('Données semestre reçues:', { id, nom });
                
                $('#edit_semestre_nom').val(nom);
                $('#editSemestreForm').attr('action', `/admin/semestres/${id}`);
            });

            // MODAL ÉDITION PÉRIODE
            $('#editPeriodeModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                if (button.length === 0) return;

                const id = button.data('periode-id');
                const anneeScolaireId = button.data('periode-annee-scolaire-id');
                const semestreId = button.data('periode-semestre-id');
                const trimestreId = button.data('periode-trimestre-id');
                const periode = button.data('periode-nom');
                const dateDebut = button.data('periode-date-debut');
                const dateFin = button.data('periode-date-fin');
                const dateLimitNotes = button.data('periode-date-limit-notes');
                const dateLimitBulletin = button.data('periode-date-limit-bulletin');
                const statut = button.data('periode-statut');

                console.log('Données période reçues:', { 
                    id, anneeScolaireId, semestreId, trimestreId, periode, 
                    dateDebut, dateFin, dateLimitNotes, dateLimitBulletin, statut 
                });

                $('#edit_annee_scolaire_id').val(anneeScolaireId);
                $('#edit_semestre_id').val(semestreId);
                $('#edit_trimestre_id').val(trimestreId);
                $('#edit_periode').val(periode);
                $('#edit_date_debut').val(dateDebut);
                $('#edit_date_fin').val(dateFin);
                $('#edit_date_limit_notes').val(dateLimitNotes);
                $('#edit_date_limit_bulletin').val(dateLimitBulletin);
                $('#edit_statut').val(statut);
                $('#editPeriodeForm').attr('action', `/admin/periodes-scolaires/${id}`);
            });

            $('#editPeriodeModal, #editTrimestreModal, #editSemestreModal').on('hidden.bs.modal', function() {
                $(this).find('form')[0]?.reset();
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');
            });
        });

        // ============ CLASSE DE GESTION DES TRIMESTRES ============
        class TrimestreManager {
            static async activer(id, nom) {
                try {
                    const result = await ConfirmationDialog.confirm({
                        title: 'Confirmer l\'activation',
                        html: `<p>Activer le trimestre <strong>${nom}</strong> ?</p>`,
                        icon: 'question',
                        confirmText: 'Oui, activer',
                        cancelText: 'Annuler',
                        confirmColor: '#28a745',
                        showLoader: true,
                        preConfirm: async () => {
                            try {
                                return await ApiService.post(`/admin/trimestres/${id}/activer`);
                            } catch (error) {
                                Swal.showValidationMessage(error.message);
                                return false;
                            }
                        }
                    });

                    if (result.isConfirmed) {
                        await ConfirmationDialog.success(`Le trimestre ${nom} a été activé avec succès.`);
                        window.location.reload();
                    }
                } catch (error) {
                    await ConfirmationDialog.error(error.message);
                    this.fallbackSubmit(id, 'activer');
                }
            }

            static async supprimer(id, nom) {
                try {
                    const result = await ConfirmationDialog.confirm({
                        title: 'Confirmer la suppression',
                        html: `
                            <p>Supprimer le trimestre <strong>${nom}</strong> ?</p>
                            <div class="alert alert-danger mt-3 mb-0 p-2">
                                <i class="feather-alert-triangle me-1"></i>
                                <small>Cette action est irréversible.</small>
                            </div>
                        `,
                        icon: 'warning',
                        confirmText: 'Oui, supprimer',
                        cancelText: 'Annuler',
                        confirmColor: '#dc3545'
                    });

                    if (result.isConfirmed) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/admin/trimestres/${id}`;
                        form.innerHTML = '@csrf @method('DELETE')';
                        document.body.appendChild(form);
                        form.submit();
                    }
                } catch (error) {
                    await ConfirmationDialog.error(error.message);
                }
            }

            static fallbackSubmit(id, action) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/trimestres/${id}/${action}`;
                form.innerHTML = '@csrf';
                document.body.appendChild(form);
                form.submit();
            }
        }

        // ============ CLASSE DE GESTION DES PÉRIODES ============
        class PeriodeManager {
            static async activer(id, periode) {
                try {
                    const result = await ConfirmationDialog.confirm({
                        title: 'Confirmer l\'activation',
                        html: `<p>Activer la période <strong>${periode}</strong> ?</p>`,
                        icon: 'question',
                        confirmText: 'Oui, activer',
                        cancelText: 'Annuler',
                        confirmColor: '#28a745',
                        showLoader: true,
                        preConfirm: async () => {
                            try {
                                return await ApiService.post(`/admin/periodes-scolaires/${id}/activer`);
                            } catch (error) {
                                Swal.showValidationMessage(error.message);
                                return false;
                            }
                        }
                    });

                    if (result.isConfirmed) {
                        await ConfirmationDialog.success(`La période ${periode} a été activée avec succès.`);
                        window.location.reload();
                    }
                } catch (error) {
                    await ConfirmationDialog.error(error.message);
                    this.fallbackSubmit(id, 'activer');
                }
            }

            static async archiver(id, periode) {
                try {
                    const result = await ConfirmationDialog.confirm({
                        title: 'Confirmer l\'archivage',
                        html: `
                            <p>Archiver la période <strong>${periode}</strong> ?</p>
                            <div class="alert alert-secondary mt-3 mb-0 p-2">
                                <i class="feather-archive me-1"></i>
                                <small>La période sera déplacée dans l'historique.</small>
                            </div>
                        `,
                        icon: 'info',
                        confirmText: 'Oui, archiver',
                        cancelText: 'Annuler',
                        confirmColor: '#6c757d'
                    });

                    if (result.isConfirmed) {
                        this.fallbackSubmit(id, 'archiver');
                    }
                } catch (error) {
                    await ConfirmationDialog.error(error.message);
                }
            }

            static async restaurer(id, periode) {
                try {
                    const result = await ConfirmationDialog.confirm({
                        title: 'Confirmer la restauration',
                        html: `<p>Restaurer la période <strong>${periode}</strong> ?</p>`,
                        icon: 'question',
                        confirmText: 'Oui, restaurer',
                        cancelText: 'Annuler',
                        confirmColor: '#17a2b8'
                    });

                    if (result.isConfirmed) {
                        this.fallbackSubmit(id, 'restaurer');
                    }
                } catch (error) {
                    await ConfirmationDialog.error(error.message);
                }
            }

            static async supprimer(id, periode) {
                try {
                    const result = await ConfirmationDialog.confirm({
                        title: 'Confirmer la suppression',
                        html: `
                            <p>Supprimer la période <strong>${periode}</strong> ?</p>
                            <div class="alert alert-danger mt-3 mb-0 p-2">
                                <i class="feather-alert-triangle me-1"></i>
                                <small>Cette action est irréversible.</small>
                            </div>
                        `,
                        icon: 'warning',
                        confirmText: 'Oui, supprimer',
                        cancelText: 'Annuler',
                        confirmColor: '#dc3545'
                    });

                    if (result.isConfirmed) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/admin/periodes-scolaires/${id}`;
                        form.innerHTML = '@csrf @method('DELETE')';
                        document.body.appendChild(form);
                        form.submit();
                    }
                } catch (error) {
                    await ConfirmationDialog.error(error.message);
                }
            }

            static fallbackSubmit(id, action) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/periodes-scolaires/${id}/${action}`;
                form.innerHTML = '@csrf';
                document.body.appendChild(form);
                form.submit();
            }
        }

        // ============ CLASSE DE GESTION DES SEMESTRES ============
        class SemestreManager {
            static async supprimer(id, nom) {
                try {
                    const result = await ConfirmationDialog.confirm({
                        title: 'Confirmer la suppression',
                        html: `
                            <p>Supprimer le semestre <strong>${nom}</strong> ?</p>
                            <div class="alert alert-danger mt-3 mb-0 p-2">
                                <i class="feather-alert-triangle me-1"></i>
                                <small>Cette action est irréversible.</small>
                            </div>
                        `,
                        icon: 'warning',
                        confirmText: 'Oui, supprimer',
                        cancelText: 'Annuler',
                        confirmColor: '#dc3545'
                    });

                    if (result.isConfirmed) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/admin/semestres/${id}`;
                        form.innerHTML = '@csrf @method('DELETE')';
                        document.body.appendChild(form);
                        form.submit();
                    }
                } catch (error) {
                    await ConfirmationDialog.error(error.message);
                }
            }
        }

        // ============ FONCTIONS DE DÉTAILS ============
        async function showTrimestreDetails(id) {
            const modal = new bootstrap.Modal(document.getElementById('trimestreDetailsModal'));
            const contentDiv = document.getElementById('trimestreDetailsContent');

            contentDiv.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement des informations...</p>
                </div>
            `;
            modal.show();

            try {
                const data = await ApiService.get(`/admin/trimestres/${id}`);
                
                if (data.success) {
                    const t = data.trimestre;
                    contentDiv.innerHTML = `
                        <div class="container-fluid">
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <h4>${t.nom}</h4>
                                        <span class="badge bg-${t.statut_color} fs-6 p-2">
                                            <i class="${t.statut_icon} me-1"></i>${t.statut_libelle}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light p-3">
                                        <h6>Informations</h6>
                                        <table class="table table-sm">
                                             <tr><th>Année scolaire:</th><td>${t.annee_scolaire || 'N/A'}</td></tr>
                                             <tr><th>Numéro:</th><td>${t.numero || 'N/A'}</td></tr>
                                             <tr><th>Créé le:</th><td>${t.created_at || 'N/A'}</td></tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light p-3">
                                        <h6>Statistiques</h6>
                                        <table class="table table-sm">
                                             <tr><th>Total périodes:</th><td>${t.total_periodes || 0}</td></tr>
                                             <tr><th>Enseignement:</th><td>${t.periodes_enseignement || 0}</td></tr>
                                             <tr><th>Examens:</th><td>${t.periodes_examen || 0}</td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    contentDiv.innerHTML = '<div class="alert alert-danger">Erreur de chargement</div>';
                }
            } catch (error) {
                contentDiv.innerHTML = `<div class="alert alert-danger">Erreur: ${error.message}</div>`;
            }
        }

        async function showSemestreDetails(id) {
            const modal = new bootstrap.Modal(document.getElementById('semestreDetailsModal'));
            const contentDiv = document.getElementById('semestreDetailsContent');

            contentDiv.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement des informations...</p>
                </div>
            `;
            modal.show();

            try {
                const data = await ApiService.get(`/admin/semestres/${id}`);
                
                if (data.success) {
                    const s = data.semestre;
                    contentDiv.innerHTML = `
                        <div class="container-fluid">
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <h4>${s.nom}</h4>
                                        <span class="badge bg-${s.couleur || 'primary'} fs-6 p-2">
                                            <i class="${s.icone || 'feather-calendar'} me-1"></i>${s.libelle_court || s.nom}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light p-3">
                                        <h6>Informations</h6>
                                        <table class="table table-sm">
                                            <tr><th>Nom:</th><td>${s.nom}</td></tr>
                                            <tr><th>Numéro:</th><td>${s.numero || 'N/A'}</td></tr>
                                            <tr><th>Libellé court:</th><td>${s.libelle_court || 'N/A'}</td></tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light p-3">
                                        <h6>Statistiques</h6>
                                        <table class="table table-sm">
                                            <tr><th>Total périodes:</th><td>${s.total_periodes || 0}</td></tr>
                                            <tr><th>Périodes par année:</th><td>${Object.entries(s.periodes_par_annee || {}).map(([k,v]) => `${k}: ${v}`).join(', ') || 'Aucune'}</td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    contentDiv.innerHTML = '<div class="alert alert-danger">Erreur de chargement</div>';
                }
            } catch (error) {
                contentDiv.innerHTML = `<div class="alert alert-danger">Erreur: ${error.message}</div>`;
            }
        }

// ============ FONCTIONS DE DÉTAILS ============
async function showPeriodeDetails(id) {
    // ✅ Vérifier que l'ID est un nombre valide
    if (!id || isNaN(parseInt(id))) {
        console.error('ID invalide pour les détails:', id);
        Swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: 'ID de période invalide'
        });
        return;
    }

    const modal = new bootstrap.Modal(document.getElementById('periodeDetailsModal'));
    const contentDiv = document.getElementById('periodeDetailsContent');

    contentDiv.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-2 text-muted">Chargement des informations...</p>
        </div>
    `;
    modal.show();

    try {
        // ✅ Utiliser l'ID numérique
        const data = await ApiService.get(`/admin/periodes-scolaires/${id}`);
        
        if (data.success) {
            const p = data.periode;
            contentDiv.innerHTML = `
                <div class="container-fluid">
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between">
                                <h4>${p.periode} - ${p.annee_scolaire || 'N/A'}</h4>
                                <span class="badge bg-${p.statut_color} fs-6 p-2">
                                    <i class="${p.statut_icon} me-1"></i>${p.statut_libelle}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light p-3">
                                <h6>Informations</h6>
                                <table class="table table-sm">
                                    60
                                        <th>Année scolaire:</th>
                                        <td>${p.annee_scolaire || 'N/A'}60
                                    60
                                    60
                                        <th>Semestre:</th>
                                        <td>${p.semestre_nom || 'N/A'}60
                                    60
                                    60
                                        <th>Trimestre:</th>
                                        <td>${p.trimestre_nom || 'N/A'}60
                                    60
                                    60
                                        <th>Date début:</th>
                                        <td>${p.date_debut || 'N/A'}60
                                    60
                                    60
                                        <th>Date fin:</th>
                                        <td>${p.date_fin || 'N/A'}60
                                    60
                                60
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light p-3">
                                <h6>Échéances</h6>
                                <table class="table table-sm">
                                    60
                                        <th>Date limite notes:</th>
                                        <td>${p.date_limit_notes || 'N/A'}60
                                    60
                                    60
                                        <th>Date limite bulletin:</th>
                                        <td>${p.date_limit_bulletin || 'N/A'}60
                                    60
                                60
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            contentDiv.innerHTML = '<div class="alert alert-danger">Erreur de chargement</div>';
        }
    } catch (error) {
        console.error('Erreur chargement période:', error);
        contentDiv.innerHTML = `<div class="alert alert-danger">Erreur: ${error.message}</div>`;
    }
}

        // ============ INITIALISATION ============
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();

            const token = getCsrfToken();
            if (token) {
                console.log('✅ Token CSRF présent et valide');
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': token
                    }
                });
            } else {
                console.error('❌ Token CSRF manquant');
            }
        });

        // ============ EXPOSITION DES FONCTIONS ============
        window.TrimestreManager = TrimestreManager;
        window.PeriodeManager = PeriodeManager;
        window.SemestreManager = SemestreManager;
        window.showTrimestreDetails = showTrimestreDetails;
        window.showSemestreDetails = showSemestreDetails;
        window.showPeriodeDetails = showPeriodeDetails;
        window.activerTrimestre = (id, nom) => TrimestreManager.activer(id, nom);
        window.supprimerTrimestre = (id, nom) => TrimestreManager.supprimer(id, nom);
        window.activerPeriode = (id, periode) => PeriodeManager.activer(id, periode);
        window.archiverPeriode = (id, periode) => PeriodeManager.archiver(id, periode);
        window.restaurerPeriode = (id, periode) => PeriodeManager.restaurer(id, periode);
        window.supprimerPeriode = (id, periode) => PeriodeManager.supprimer(id, periode);
        window.supprimerSemestre = (id, nom) => SemestreManager.supprimer(id, nom);
    </script>
@endpush