<!-- [ Statistiques Cards Périodes ] start -->
<div class="row">
    <div class="col-xxl-3 col-md-6 mb-4">
        <div class="card stretch stretch-full">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                        <i class="feather-clock fs-24"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? 0 }}</h2>
                        <span class="text-muted">Total périodes</span>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="badge bg-soft-success text-success">
                        <i class="feather-trending-up me-1"></i>{{ $stats['enseignement'] ?? 0 }} ens. · {{ $stats['examens'] ?? 0 }} exam.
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
                        <i class="feather-play-circle fs-24"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $stats['en_cours'] ?? 0 }}</h2>
                        <span class="text-muted">En cours</span>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success"
                            style="width: {{ ($stats['total'] ?? 0) > 0 ? (($stats['en_cours'] ?? 0) / ($stats['total'] ?? 1)) * 100 : 0 }}%">
                        </div>
                    </div>
                    <span class="text-muted fs-12 mt-1 d-block">
                        {{ ($stats['total'] ?? 0) > 0 ? round((($stats['en_cours'] ?? 0) / ($stats['total'] ?? 1)) * 100, 1) : 0 }}%
                        du total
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
                        <i class="feather-calendar fs-24"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $stats['planifiees'] ?? 0 }}</h2>
                        <span class="text-muted">Planifiées</span>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-muted fs-12">
                        <i class="feather-clock me-1"></i>À venir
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
                        <i class="feather-check-circle fs-24"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $stats['cloturees'] ?? 0 }} / {{ $stats['archivees'] ?? 0 }}</h2>
                        <span class="text-muted">Clôturées/Archivées</span>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-muted fs-12">
                        <i class="feather-chevrons-right me-1"></i>
                        Page {{ $periodes->currentPage() }} / {{ $periodes->lastPage() }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- [ Statistiques Cards Périodes ] end -->

<!-- Messages de session pour périodes -->
@if (session('success_periode'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="feather-check-circle me-2"></i>
        {{ session('success_periode') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error_periode'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="feather-alert-triangle me-2"></i>
        {{ session('error_periode') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif