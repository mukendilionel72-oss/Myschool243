@extends('base')

@section('title')
    Historique des classes archivées - SchoolApp RDC
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .avatar-text {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            cursor: pointer;
        }

        .avatar-xs {
            width: 24px;
            height: 24px;
        }

        .bg-warning {
            background-color: #f59e0b;
            color: white;
        }

        .bg-success {
            background-color: #10b981;
            color: white;
        }

        .bg-info {
            background-color: #3b82f6;
            color: white;
        }

        .card-header {
            border-bottom: 1px solid #e9ecef;
            padding: 1rem 1.5rem;
            background-color: white;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #374151;
            margin: 0;
            display: flex;
            align-items: center;
        }

        .card-header-action {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
        }

        .bg-soft-primary {
            background-color: rgba(52, 84, 209, 0.1);
        }

        .text-primary {
            color: #3454d1 !important;
        }

        .bg-soft-success {
            background-color: rgba(16, 185, 129, 0.1);
        }

        .text-success {
            color: #10b981 !important;
        }

        .bg-soft-warning {
            background-color: rgba(245, 158, 11, 0.1);
        }

        .text-warning {
            color: #f59e0b !important;
        }

        .bg-soft-info {
            background-color: rgba(59, 130, 246, 0.1);
        }

        .text-info {
            color: #3b82f6 !important;
        }

        .bg-soft-secondary {
            background-color: rgba(107, 114, 128, 0.1);
        }

        .text-secondary {
            color: #6b7280 !important;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background-color: #3454d1;
            border-color: #3454d1;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2d46b8;
            border-color: #2d46b8;
        }

        .btn-outline-secondary {
            background-color: transparent;
            border-color: #6b7280;
            color: #6b7280;
        }

        .btn-outline-secondary:hover {
            background-color: #6b7280;
            color: white;
        }

        .table {
            width: 100%;
            margin-bottom: 0;
            font-size: 0.75rem;
        }

        .table th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
            font-size: 0.7rem;
            padding: 0.5rem 0.4rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            white-space: nowrap;
            height: 36px;
            vertical-align: middle;
        }

        .table td {
            padding: 0.4rem;
            vertical-align: middle;
            border-top: 1px solid #e5e7eb;
            height: 42px;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .code-badge {
            font-family: monospace;
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
            background-color: #f1f5f9;
            border-radius: 4px;
            border-left: 3px solid #3454d1;
        }

        .stats-card {
            transition: all 0.2s;
            border: none;
            border-radius: 0.75rem;
            text-align: center;
        }

        .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .stats-card .avatar-text {
            margin: 0 auto 0.5rem auto;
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

        @media (max-width: 768px) {
            .stats-card .card-body {
                padding: 1rem;
            }
            .stats-card h2 {
                font-size: 1.5rem;
            }
            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }
            .table th, .table td {
                padding: 0.3rem;
                font-size: 0.7rem;
            }
        }
    </style>
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- Header -->
            <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="page-header-left">
                    <h5 class="m-b-10">Historique des classes archivées</h5>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.classes.index') }}">Classes</a></li>
                        <li class="breadcrumb-item active">Historique</li>
                    </ul>
                </div>
                <div class="page-header-right">
                    <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="feather-arrow-left me-1"></i> Retour
                    </a>
                </div>
            </div>

            <div class="main-content">
                <div class="row">
                    <!-- Statistiques Cards - Responsive -->
                    <div class="col-12 mb-4">
                        <div class="row g-3">
                            <div class="col-sm-6 col-lg-3">
                                <div class="card stats-card bg-soft-primary">
                                    <div class="card-body py-3">
                                        <div class="avatar-text avatar-lg bg-primary text-white rounded-circle mx-auto mb-2">
                                            <i class="feather-archive fs-24"></i>
                                        </div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? 0 }}</h2>
                                        <span class="text-muted">Total archives</span>
                                    </div>
                                </div>
                            </div>

                            @php
                                $motifColors = [
                                    'Désactivation individuelle' => 'warning',
                                    'Désactivation massive' => 'info',
                                    'Suppression manuelle' => 'danger',
                                    'Transfert vers archive' => 'secondary',
                                ];
                            @endphp

                            @foreach ($stats['par_motif'] ?? [] as $motif => $count)
                                @php $color = $motifColors[$motif] ?? 'secondary'; @endphp
                                <div class="col-sm-6 col-lg-3">
                                    <div class="card stats-card bg-soft-{{ $color }}">
                                        <div class="card-body py-3">
                                            <div class="avatar-text avatar-lg bg-{{ $color }} text-white rounded-circle mx-auto mb-2">
                                                <i class="feather-{{ $motif == 'Suppression manuelle' ? 'trash-2' : 'eye-off' }} fs-24"></i>
                                            </div>
                                            <h2 class="fw-bold mb-0">{{ $count }}</h2>
                                            <span class="text-muted">{{ Str::limit($motif, 20) }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Filtres - Responsive -->
                    <div class="col-12 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-search me-2"></i> Recherche et filtres
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="{{ route('admin.classes.historique') }}" class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="{{ route('admin.classes.historique') }}" id="filterForm">
                                    <div class="row g-2">
                                        <div class="col-md-5">
                                            <label class="form-label small fw-semibold mb-1">Recherche</label>
                                            <input type="text" name="search" class="form-control form-control-sm"
                                                placeholder="Nom, code, motif, établissement..."
                                                value="{{ request('search') ?? '' }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small fw-semibold mb-1">Établissement</label>
                                            <select name="etablissement_id" class="form-select form-select-sm">
                                                <option value="">Tous</option>
                                                @foreach ($etablissements ?? [] as $etab)
                                                    <option value="{{ $etab->id }}"
                                                        {{ request('etablissement_id') == $etab->id ? 'selected' : '' }}>
                                                        {{ $etab->nom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small fw-semibold mb-1">Motif</label>
                                            <select name="motif" class="form-select form-select-sm">
                                                <option value="">Tous</option>
                                                @foreach ($motifs ?? [] as $motif)
                                                    <option value="{{ $motif }}"
                                                        {{ request('motif') == $motif ? 'selected' : '' }}>
                                                        {{ $motif }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                                <i class="feather-filter me-1"></i>Filtrer
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                <!-- Filtres actifs -->
                                @if (request('search') || request('etablissement_id') || request('motif'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i> "{{ request('search') }}"
                                                    <a href="{{ route('admin.classes.historique', request()->except(['search', 'page'])) }}"
                                                        class="ms-2 text-primary"><i class="feather-x"></i></a>
                                                </span>
                                            @endif
                                            
                                            @if (request('etablissement_id') && isset($etablissements))
                                                @php $etab = $etablissements->firstWhere('id', request('etablissement_id')); @endphp
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-home me-1"></i> {{ $etab->nom ?? request('etablissement_id') }}
                                                    <a href="{{ route('admin.classes.historique', request()->except(['etablissement_id', 'page'])) }}"
                                                        class="ms-2 text-success"><i class="feather-x"></i></a>
                                                </span>
                                            @endif
                                            
                                            @if (request('motif'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-tag me-1"></i> {{ request('motif') }}
                                                    <a href="{{ route('admin.classes.historique', request()->except(['motif', 'page'])) }}"
                                                        class="ms-2 text-warning"><i class="feather-x"></i></a>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Tableau des archives - Responsive -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-archive me-2"></i> Classes archivées
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Exporter">
                                            <a href="{{ route('admin.classes.export') }}?type=historique" class="avatar-text avatar-xs bg-primary">
                                                <i class="feather-download"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Imprimer">
                                            <a href="javascript:void(0);" onclick="window.print()" class="avatar-text avatar-xs bg-info">
                                                <i class="feather-printer"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                @if ($classesArchivees->isEmpty())
                                    <div class="text-center py-5">
                                        <i class="feather-archive fs-40 text-muted mb-3"></i>
                                        <h6 class="fw-semibold mb-2">Aucune classe archivée</h6>
                                        <p class="text-muted">Les classes désactivées apparaîtront ici.</p>
                                    </div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead>
                                                <tr>
                                                    <th width="50">#</th>
                                                    <th>Classe</th>
                                                    <th>Code</th>
                                                    <th>Option</th>
                                                    <th>Établissement</th>
                                                    <th>Date fermeture</th>
                                                    <th>Motif</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($classesArchivees as $index => $archive)
                                                    @php
                                                        $optionNom = $archive->option->nom_option ?? 'N/A';
                                                        $motifColor = match ($archive->motif) {
                                                            'Suppression manuelle' => 'danger',
                                                            'Désactivation individuelle' => 'warning',
                                                            'Désactivation massive' => 'info',
                                                            'Transfert vers archive' => 'secondary',
                                                            default => 'secondary',
                                                        };
                                                    @endphp
                                                    <tr id="row-{{ $archive->id }}">
                                                        <td>{{ $classesArchivees->firstItem() + $index }}</td>
                                                        <td>
                                                            <span class="fw-bold">{{ $archive->nom }}</span>
                                                            @if ($archive->section_lettre)
                                                                <span class="badge bg-dark ms-1">{{ $archive->section_lettre }}</span>
                                                            @endif
                                                        </td>
                                                        <td><span class="code-badge">{{ $archive->code_classe ?? 'N/A' }}</span></td>
                                                        <td><span class="badge bg-soft-info">{{ $optionNom }}</span></td>
                                                        <td>{{ $archive->etablissement->nom ?? 'N/A' }}</td>
                                                        <td>{{ $archive->date_fermeture->format('d/m/Y H:i') }}</td>
                                                        <td><span class="badge bg-soft-{{ $motifColor }}">{{ $archive->motif }}</span></td>
                                                        <td class="text-center">
                                                            <div class="d-flex gap-1 justify-content-center">
                                                                <form action="{{ route('admin.classes.restaurer', $archive->id) }}"
                                                                    method="POST" class="d-inline restore-form">
                                                                    @csrf
                                                                    <button type="submit" class="btn btn-sm btn-success"
                                                                        style="width: 32px; height: 32px; padding: 0;"
                                                                        title="Restaurer">
                                                                        <i class="feather-refresh-cw"></i>
                                                                    </button>
                                                                </form>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-danger delete-archive"
                                                                    style="width: 32px; height: 32px; padding: 0;"
                                                                    data-id="{{ $archive->id }}"
                                                                    data-name="{{ $archive->nom }}"
                                                                    title="Supprimer définitivement">
                                                                    <i class="feather-trash-2"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    @if ($classesArchivees->hasPages())
                                        <div class="card-footer">
                                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                <div class="text-muted small">
                                                    {{ $classesArchivees->firstItem() }} à {{ $classesArchivees->lastItem() }}
                                                    sur {{ $classesArchivees->total() }}
                                                </div>
                                                {{ $classesArchivees->appends(request()->query())->links('pagination::bootstrap-5') }}
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('Home/container/Footer-page')
        </div>
    </main>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Restauration
            $('.restore-form').on('submit', function(e) {
                e.preventDefault();
                const form = this;
                Swal.fire({
                    title: 'Restaurer cette classe ?',
                    text: 'Une nouvelle classe active sera créée.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, restaurer',
                    confirmButtonColor: '#10b981'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });

            // Suppression définitive
            $('.delete-archive').on('click', function() {
                const id = $(this).data('id');
                const name = $(this).data('name');

                Swal.fire({
                    title: 'Supprimer définitivement ?',
                    html: `La classe <strong>${name}</strong> sera supprimée définitivement.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, supprimer',
                    confirmButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/admin/classes/historique/delete/' + id,
                            type: 'DELETE',
                            data: { _token: '{{ csrf_token() }}' },
                            success: function(response) {
                                if (response.success) {
                                    $('#row-' + id).fadeOut(300, function() {
                                        $(this).remove();
                                        if ($('tbody tr').length === 0) location.reload();
                                    });
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Supprimé',
                                        toast: true,
                                        timer: 1500,
                                        showConfirmButton: false
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erreur',
                                    text: 'Impossible de supprimer'
                                });
                            }
                        });
                    }
                });
            });

            // Notifications
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: '{{ session('success') }}',
                    toast: true,
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif
        });
    </script>
@endpush