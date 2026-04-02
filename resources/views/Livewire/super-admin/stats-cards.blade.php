<div>
    <!-- [Élèves inscrits] start -->
    <div class="col-xxl-3 col-md-6">
        <div class="card stretch stretch-full">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div class="d-flex gap-4 align-items-center">
                        <div class="avatar-text avatar-lg bg-gray-200">
                            <i class="feather-users"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold text-dark">
                                <span class="counter">{{ $totalEleves }}</span>/
                                <span class="counter">{{ $objectifEleves }}</span>
                            </div>
                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Élèves inscrits</h3>
                        </div>
                    </div>
                    <a href="javascript:void(0);" class="">
                        <i class="feather-more-vertical"></i>
                    </a>
                </div>
                <div class="pt-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="javascript:void(0);"
                            class="fs-12 fw-medium text-muted text-truncate-1-line">Total plateforme</a>
                        <div class="w-100 text-end">
                            <span class="fs-12 text-dark">{{ $totalEleves }} élèves</span>
                            <span class="fs-11 text-muted">({{ $pourcentageEleves }}%)</span>
                        </div>
                    </div>
                    <div class="progress mt-2 ht-3">
                        <div class="progress-bar bg-primary" role="progressbar"
                            style="width: {{ $pourcentageEleves }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- [Élèves inscrits] end -->

    <!-- [Enseignants actifs] start -->
    <div class="col-xxl-3 col-md-6">
        <div class="card stretch stretch-full">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div class="d-flex gap-4 align-items-center">
                        <div class="avatar-text avatar-lg bg-gray-200">
                            <i class="feather-book"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold text-dark">
                                <span class="counter">{{ $totalEnseignants }}</span>/
                                <span class="counter">{{ $objectifEnseignants }}</span>
                            </div>
                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Enseignants actifs</h3>
                        </div>
                    </div>
                    <a href="javascript:void(0);" class="">
                        <i class="feather-more-vertical"></i>
                    </a>
                </div>
                <div class="pt-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="javascript:void(0);"
                            class="fs-12 fw-medium text-muted text-truncate-1-line">Personnel enseignant</a>
                        <div class="w-100 text-end">
                            <span class="fs-12 text-dark">{{ $totalEnseignants }} enseignants</span>
                            <span class="fs-11 text-muted">({{ $pourcentageEnseignants }}%)</span>
                        </div>
                    </div>
                    <div class="progress mt-2 ht-3">
                        <div class="progress-bar bg-warning" role="progressbar"
                            style="width: {{ $pourcentageEnseignants }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- [Enseignants actifs] end -->

    <!-- [Chiffre d'affaires] start -->
    <div class="col-xxl-3 col-md-6">
        <div class="card stretch stretch-full">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div class="d-flex gap-4 align-items-center">
                        <div class="avatar-text avatar-lg bg-gray-200">
                            <i class="feather-dollar-sign"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold text-dark">
                                <span class="counter">{{ number_format($caTotal / 1000000, 1) }}</span>/
                                <span class="counter">{{ number_format($objectifCa / 1000000, 1) }}</span>M
                            </div>
                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Chiffre d'affaires</h3>
                        </div>
                    </div>
                    <a href="javascript:void(0);" class="">
                        <i class="feather-more-vertical"></i>
                    </a>
                </div>
                <div class="pt-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="javascript:void(0);"
                            class="fs-12 fw-medium text-muted text-truncate-1-line">Paiements souscriptions</a>
                        <div class="w-100 text-end">
                            <span class="fs-12 text-dark">{{ number_format($caTotal, 0, ',', ' ') }} {{ $deviseCode }}</span>
                            <span class="fs-11 text-muted">({{ $pourcentageCa }}%)</span>
                        </div>
                    </div>
                    <div class="progress mt-2 ht-3">
                        <div class="progress-bar bg-success" role="progressbar"
                            style="width: {{ $pourcentageCa }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- [Chiffre d'affaires] end -->

    <!-- [Parents] start -->
    <div class="col-xxl-3 col-md-6">
        <div class="card stretch stretch-full">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div class="d-flex gap-4 align-items-center">
                        <div class="avatar-text avatar-lg bg-gray-200">
                            <i class="feather-users"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold text-dark">
                                <span class="counter">{{ $totalParents }}</span>/
                                <span class="counter">{{ $objectifParents }}</span>
                            </div>
                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Parents</h3>
                        </div>
                    </div>
                    <a href="javascript:void(0);" class="">
                        <i class="feather-more-vertical"></i>
                    </a>
                </div>
                <div class="pt-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="javascript:void(0);"
                            class="fs-12 fw-medium text-muted text-truncate-1-line">Comptes parents</a>
                        <div class="w-100 text-end">
                            <span class="fs-12 text-dark">{{ $totalParents }} parents</span>
                            <span class="fs-11 text-muted">({{ $pourcentageParents }}%)</span>
                        </div>
                    </div>
                    <div class="progress mt-2 ht-3">
                        <div class="progress-bar bg-info" role="progressbar"
                            style="width: {{ $pourcentageParents }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- [Parents] end -->
</div>