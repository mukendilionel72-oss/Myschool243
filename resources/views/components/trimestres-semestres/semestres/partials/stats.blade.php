<!-- [ Statistiques Cards Semestres ] start -->
<div class="row">
    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                        <i class="feather-calendar fs-24"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? 0 }}</h2>
                        <span class="text-muted">Total semestres</span>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="badge bg-soft-success text-success">
                        <i class="feather-trending-up me-1"></i>{{ $stats['premier'] ?? 0 }} premier · {{ $stats['deuxieme'] ?? 0 }} deuxième
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                        <i class="feather-chevrons-left fs-24"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $stats['premier'] ?? 0 }}</h2>
                        <span class="text-muted">1er Semestre</span>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-muted fs-12">
                        <i class="feather-clock me-1"></i>P1, P2, EXAM-T1
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                        <i class="feather-chevrons-right fs-24"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $stats['deuxieme'] ?? 0 }}</h2>
                        <span class="text-muted">2ème Semestre</span>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-muted fs-12">
                        <i class="feather-clock me-1"></i>P3, P4, EXAM-T2, P5, P6, EXAM-T3
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                        <i class="feather-layers fs-24"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $stats['avec_periodes'] ?? 0 }} / {{ $stats['sans_periodes'] ?? 0 }}</h2>
                        <span class="text-muted">Avec/sans périodes</span>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-muted fs-12">
                        <i class="feather-chevrons-right me-1"></i>
                        Page {{ $semestres->currentPage() }} / {{ $semestres->lastPage() }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- [ Statistiques Cards Semestres ] end -->

<!-- Messages de session pour semestres -->
@if (session('success_semestre'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="feather-check-circle me-2"></i>
        {{ session('success_semestre') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error_semestre'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="feather-alert-triangle me-2"></i>
        {{ session('error_semestre') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif