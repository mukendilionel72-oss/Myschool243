@extends('base')

@section('title')
    Archivage de classe - SchoolApp RDC
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .table-scroll-container {
            overflow-x: auto;
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #e5e7eb;
            border-radius: 0.375rem;
        }

        .table-scroll-container table {
            min-width: 800px;
        }

        .table-scroll-container thead th {
            position: sticky;
            top: 0;
            background: #f9fafb;
            z-index: 10;
        }

        .info-box {
            background: #f8fafc;
            border-left: 4px solid #3b82f6;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
        }
    </style>
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- Header -->
            <div class="page-header d-flex justify-content-between align-items-center">
                <div class="page-header-left">
                    <h5 class="m-b-10">Archivage de classe</h5>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.classes.index') }}">Classes</a></li>
                        <li class="breadcrumb-item active">Archivage</li>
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
                    <div class="col-xxl-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-archive me-2"></i>
                                    Archiver : {{ $sourceClasse->nom }} {{ $sourceClasse->section_lettre ?? '' }}
                                </h5>
                            </div>

                            <div class="card-body">
                                <!-- Message d'information -->
                                <div class="info-box mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <i class="feather-info text-info fs-4"></i>
                                        <div>
                                            <strong>À quoi sert cette page ?</strong><br>
                                            Archiver une classe permet de la déplacer vers l'historique. 
                                            Cette action est <span class="text-danger fw-bold">irréversible</span>.
                                            La classe ne sera plus active mais restera consultable dans l'historique.
                                        </div>
                                    </div>
                                </div>

                                <!-- Formulaire -->
                                <form action="{{ route('admin.classes.transfer', $sourceClasse->id) }}" method="POST">
                                    @csrf

                                    <!-- Récapitulatif rapide -->
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-3">
                                            <div class="border rounded p-2 text-center">
                                                <small class="text-muted">Classe</small>
                                                <div class="fw-bold">{{ $sourceClasse->nom }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-2 text-center">
                                                <small class="text-muted">Niveau</small>
                                                <div class="fw-bold">{{ $sourceClasse->niveau->nom ?? '-' }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-2 text-center">
                                                <small class="text-muted">Élèves</small>
                                                <div class="fw-bold">{{ $sourceClasse->eleves_count ?? 0 }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-2 text-center">
                                                <small class="text-muted">Destination</small>
                                                <div class="fw-bold text-info">classe historique</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Liste des élèves (si nécessaire) -->
                                    @if(($sourceClasse->eleves_count ?? 0) > 0)
                                    <div class="mb-3">
                                        <label class="fw-semibold mb-2">Élèves concernés ({{ $sourceClasse->eleves_count }})</label>
                                        <div class="table-scroll-container">
                                            <table class="table table-sm table-bordered mb-0">
                                                <thead>
                                                    
                                                        <th style="width: 50px" class="text-center">Photo</th>
                                                        <th>Nom</th>
                                                        <th style="width: 60px" class="text-center">Sexe</th>
                                                        <th>Option</th>
                                                        <th style="width: 60px" class="text-center">Lettre</th>
                                                     </thead>
                                                <tbody>
                                                    @forelse($eleves as $eleve)
                                                    @php
                                                        $sexe = $eleve->inscription->sexe_eleve ?? null;
                                                    @endphp
                                                
                                                        <td class="text-center">
                                                            @if($eleve->photo)
                                                                <img src="{{ Storage::url($eleve->photo) }}" 
                                                                     style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid #dee2e6;">
                                                            @else
                                                                <div style="width: 32px; height: 32px; border-radius: 50%; background-color: #e9ecef; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 600; margin: 0 auto;">
                                                                    {{ substr($eleve->personne->nom_complet ?? 'EL', 0, 2) }}
                                                                </div>
                                                            @endif
                                                        </td>
                                                        <td>{{ $eleve->personne->nom_complet ?? $eleve->nom_complet ?? '-' }}</td>
                                                        <td class="text-center">
                                                            @if($sexe == 'M')
                                                                <span class="badge bg-info">M</span>
                                                            @elseif($sexe == 'F')
                                                                <span class="badge bg-warning">F</span>
                                                            @else
                                                                <span class="badge bg-secondary">-</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $sourceClasse->option->nom_option ?? '-' }}</td>
                                                        <td class="text-center">
                                                            <span class="badge bg-dark">{{ $sourceClasse->section_lettre ?? '-' }}</span>
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center">Aucun élève</td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Confirmation -->
                                    <div class="border rounded p-3 mt-4">
                                        <div class="form-check mb-3">
                                            <input type="checkbox" class="form-check-input" id="confirmTransfer" name="confirm_transfer" required>
                                            <label class="form-check-label" for="confirmTransfer">
                                                Je confirme l'archivage de la classe <strong>{{ $sourceClasse->nom }}</strong>
                                                et le transfert de ses <strong>{{ $sourceClasse->eleves_count ?? 0 }} élève(s)</strong>.
                                            </label>
                                        </div>
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
                                                <i class="feather-x me-1"></i> Annuler
                                            </a>
                                            <button type="submit" class="btn btn-danger" id="submitBtn" disabled>
                                                <i class="feather-archive me-1"></i> Archiver
                                            </button>
                                        </div>
                                    </div>
                                </form>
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
<script>
    document.getElementById('confirmTransfer')?.addEventListener('change', function() {
        document.getElementById('submitBtn').disabled = !this.checked;
    });
</script>
@endpush