eleve-messages.blade.php@extends('base-eleve')

@section('title')
    Messages - {{ $eleve->personne->nom_complet ?? 'Élève' }}
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Messages</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve.index') }}">Accueil</a></li>
                    <li class="breadcrumb-item active">Messages</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newMessageModal">
                        <i class="feather-plus me-2"></i>Nouveau message
                    </button>
                </div>
            </div>
        </div>
        <!-- [ page-header ] end -->

        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-message-circle me-2"></i>
                                Mes conversations
                            </h5>
                            <div class="card-header-action">
                                <div class="input-group" style="width: 250px;">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="feather-search text-muted"></i>
                                    </span>
                                    <input type="text" id="searchConversations" class="form-control border-start-0 ps-0" 
                                           placeholder="Rechercher...">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Filtres rapides -->
                            <div class="d-flex gap-2 mb-4">
                                <button class="btn btn-sm btn-outline-primary active" data-filter="all">Tous</button>
                                <button class="btn btn-sm btn-outline-warning" data-filter="non_lus">Non lus</button>
                                <button class="btn btn-sm btn-outline-danger" data-filter="urgent">Urgents</button>
                            </div>

                            <!-- Liste des conversations -->
                            <div id="conversationsList" class="conversations-list">
                                <!-- Chargé dynamiquement via AJAX -->
                                <div class="text-center py-5">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Chargement...</span>
                                    </div>
                                </div>
                            </div>
                        </div>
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

<!-- Modal Nouveau Message -->
<div class="modal fade" id="newMessageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouveau message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
             <form id="replyForm" method="POST" action="{{ route('dashboard.eleve.messages.reply', $conversation->id) }}" class="d-flex gap-2">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Direction</label>
                        <select name="direction_id" class="form-select" required>
                            <option value="">Choisir...</option>
                            @foreach($directions as $direction)
                                <option value="{{ $direction->id }}">{{ $direction->nom_direction }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Objet</label>
                        <input type="text" name="objet" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="contenu" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Envoyer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        loadConversations();

        // Filtres
        $('[data-filter]').click(function() {
            $('[data-filter]').removeClass('active');
            $(this).addClass('active');
            loadConversations($(this).data('filter'));
        });

        // Recherche
        let searchTimer;
        $('#searchConversations').on('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                loadConversations($('[data-filter].active').data('filter'), $(this).val());
            }, 300);
        });
    });

    function loadConversations(filter = 'all', search = '') {
        $.ajax({
            url: '{{ route("dashboard.eleve.messages.conversations") }}',
            data: { filter, search },
            success: function(conversations) {
                let html = '';
                
                if (conversations.length === 0) {
                    html = '<div class="text-center py-5 text-muted">Aucune conversation</div>';
                } else {
                    conversations.forEach(conv => {
                        html += `
                            <a href="/dashboard/eleve/messages/${conv.id}" class="text-decoration-none">
                                <div class="conversation-item p-3 border-bottom ${conv.non_lus > 0 ? 'bg-light' : ''}">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-text" style="background: ${conv.avatar}; color: white;">
                                            ${conv.nom.charAt(0)}
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between">
                                                <h6 class="mb-1 ${conv.non_lus > 0 ? 'fw-bold' : ''}">${conv.nom}</h6>
                                                <small class="text-muted">${conv.date}</small>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <p class="mb-0 text-muted small">${conv.dernier_message}</p>
                                                <div>
                                                    ${conv.a_des_pieces ? '<span class="badge bg-secondary me-1">📎</span>' : ''}
                                                    ${conv.non_lus > 0 ? '<span class="badge bg-danger">' + conv.non_lus + '</span>' : ''}
                                                    ${conv.priorite == 'urgente' ? '<span class="badge bg-warning ms-1">⚠️</span>' : ''}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        `;
                    });
                }
                
                $('#conversationsList').html(html);
            }
        });
    }
</script>
@endpush

@push('styles')
<style>
    .conversation-item {
        transition: background 0.2s;
        cursor: pointer;
    }
    .conversation-item:hover {
        background: #f8f9fa !important;
    }
    .avatar-text {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: 600;
        font-size: 1.2rem;
    }
</style>
@endpush