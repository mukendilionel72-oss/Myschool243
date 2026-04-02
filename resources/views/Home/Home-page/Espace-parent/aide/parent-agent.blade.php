@extends('base-parent')

@section('title')
    Assistant IA - Centre d'aide
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Assistant IA Parent</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.dashboard') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Centre d'aide</li>
                        <li class="breadcrumb-item active">Assistant IA</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex gap-2">
                            <button type="button" id="historiqueBtn" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#historiqueModal">
                                <i class="feather-clock me-1"></i> Historique
                            </button>
                            <button type="button" id="clearHistoryBtn" class="btn btn-sm btn-outline-danger">
                                <i class="feather-trash-2 me-1"></i> Effacer tout
                            </button>
                            <button type="button" id="newConversationBtn" class="btn btn-sm btn-outline-success">
                                <i class="feather-plus me-1"></i> Nouvelle conversation
                            </button>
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
                    <!-- [ Statistiques Cards ] start -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                        <i class="feather-message-square fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0" id="totalQuestions">{{ $stats['total_questions'] ?? 0 }}</h2>
                                        <span class="text-muted">Questions posées</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                        <i class="feather-thumbs-up fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0" id="satisfactionRate">{{ $stats['satisfaction_rate'] ?? 0 }}%</h2>
                                        <span class="text-muted">Taux de satisfaction</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                        <i class="feather-zap fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0" id="avgResponseTime">{{ $stats['avg_response_time'] ?? '0s' }}</h2>
                                        <span class="text-muted">Temps de réponse</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-clock fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0" id="activeToday">{{ $stats['questions_today'] ?? 0 }}</h2>
                                        <span class="text-muted">Aujourd'hui</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques Cards ] end -->

                    <!-- [ Assistant Chat ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-message-circle me-2"></i>
                                    Assistant virtuel Parent
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div id="chatContainer" style="height: 500px; overflow-y: auto; padding: 1.5rem; background: #f8f9fa;">
                                    <div class="text-center text-muted py-5" id="welcomeMessage">
                                        <i class="feather-message-circle fs-40 mb-3 d-block"></i>
                                        <p class="mb-2 fw-semibold">Bonjour ! Je suis votre assistant virtuel dédié aux parents.</p>
                                        <p class="mb-3">Je peux vous aider avec :</p>
                                        <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                                            <span class="badge bg-primary">👨‍👩‍👧‍👦 Mes enfants</span>
                                            <span class="badge bg-success">📝 Notes</span>
                                            <span class="badge bg-info">📄 Bulletins</span>
                                            <span class="badge bg-warning">📅 Absences</span>
                                            <span class="badge bg-danger">💰 Paiements</span>
                                            <span class="badge bg-secondary">⏰ Emploi du temps</span>
                                        </div>
                                        <div id="suggestions" class="d-flex flex-wrap justify-content-center gap-2">
                                            <button class="btn btn-sm btn-outline-primary suggestion-btn">Comment consulter les notes de mon enfant ?</button>
                                            <button class="btn btn-sm btn-outline-success suggestion-btn">Comment justifier une absence ?</button>
                                            <button class="btn btn-sm btn-outline-info suggestion-btn">Comment télécharger un bulletin ?</button>
                                            <button class="btn btn-sm btn-outline-warning suggestion-btn">Comment payer les frais scolaires ?</button>
                                        </div>
                                    </div>
                                    <div id="messages"></div>
                                </div>
                            </div>
                            <div class="card-footer bg-white p-3">
                                <form id="chatForm" class="d-flex gap-2">
                                    <input type="text" id="questionInput" class="form-control" placeholder="Posez votre question..." autocomplete="off">
                                    <button type="submit" class="btn btn-primary px-4" id="sendBtn">
                                        <i class="feather-send"></i> Envoyer
                                    </button>
                                </form>
                                <div class="mt-2 text-center small text-muted">
                                    <i class="feather-info me-1"></i> L'assistant connaît toutes les fonctionnalités de l'espace parent
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('Home/container/Footer-page')
        </div>
    </main>

    <!-- Modal Historique -->
    <div class="modal fade" id="historiqueModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="feather-clock me-2"></i>Historique des conversations</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="historiqueList" class="list-group">
                        <div class="text-center text-muted py-4">
                            <i class="feather-message-circle fs-40 mb-2 d-block"></i>
                            <p>Chargement de l'historique...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" id="clearAllHistoryBtn" class="btn btn-danger">
                        <i class="feather-trash-2 me-1"></i> Effacer tout
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .chat-message { margin-bottom: 1rem; animation: fadeIn 0.3s ease; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .user-message { text-align: right; }
    .user-message .message-bubble { background: #3454d1; color: white; display: inline-block; padding: 0.75rem 1rem; border-radius: 1rem; border-bottom-right-radius: 0.25rem; max-width: 80%; text-align: left; }
    .agent-message { position: relative; }
    .agent-message .message-bubble { background: white; color: #1a2a3a; display: inline-block; padding: 0.75rem 1rem; border-radius: 1rem; border-bottom-left-radius: 0.25rem; max-width: 80%; box-shadow: 0 1px 2px rgba(0,0,0,0.05); border: 1px solid #e9ecef; }
    .delete-message-btn { position: absolute; right: -30px; top: 8px; background: none; border: none; color: #dc3545; cursor: pointer; font-size: 0.8rem; opacity: 0; transition: opacity 0.2s; }
    .agent-message:hover .delete-message-btn { opacity: 1; }
    .typing-indicator { display: flex; gap: 4px; padding: 0.75rem 1rem; background: white; border-radius: 1rem; width: fit-content; border: 1px solid #e9ecef; }
    .typing-indicator span { width: 8px; height: 8px; background: #6c757d; border-radius: 50%; animation: typing 1.4s infinite; }
    .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
    .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes typing { 0%, 60%, 100% { transform: translateY(0); opacity: 0.4; } 30% { transform: translateY(-10px); opacity: 1; } }
    .knowledge-card { background: #f8f9fa; border-left: 3px solid #3454d1; padding: 0.75rem; margin-top: 0.5rem; border-radius: 0.5rem; }
    .feedback-buttons { margin-top: 0.5rem; display: flex; gap: 0.5rem; justify-content: flex-end; }
    .feedback-btn { background: none; border: none; font-size: 0.75rem; color: #6c757d; cursor: pointer; transition: all 0.2s; }
    .feedback-btn.evaluated { color: #28a745; }
    .avatar-text.avatar-lg { width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; }
    .historique-item { border-left: 3px solid #e9ecef; transition: all 0.2s; }
    .historique-item:hover { border-left-color: #3454d1; background: #f8f9fa; }
    .delete-item-btn { color: #dc3545; cursor: pointer; opacity: 0.5; transition: opacity 0.2s; }
    .delete-item-btn:hover { opacity: 1; }
</style>
@endpush

@push('scripts')
<!-- SweetAlert2 avec alias Swal -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // ✅ Créer l'alias Swal pour compatibilité
    window.Swal = window.Sweetalert2;
    console.log('SweetAlert2 chargé:', typeof Swal !== 'undefined');
    console.log('Swal.fire est une fonction:', typeof Swal.fire === 'function');
</script>

<script>
let typing = false;
let lastQuestion = '';
let currentMessageId = null;

$(document).ready(function() {
    console.log('=== AGENT IA PARENT CHARGÉ ===');
    
    // Tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
    
    loadSuggestions();
    
    // Suggestions
    $(document).on('click', '.suggestion-btn', function() {
        const question = $(this).text();
        $('#questionInput').val(question);
        sendQuestion(question);
    });
    
    // Formulaire
    $('#chatForm').on('submit', function(e) {
        e.preventDefault();
        const question = $('#questionInput').val().trim();
        if (question && !typing) sendQuestion(question);
    });
    
    // Touche Entrée
    $('#questionInput').on('keypress', function(e) {
        if (e.which === 13 && !typing) {
            e.preventDefault();
            const question = $(this).val().trim();
            if (question) sendQuestion(question);
        }
    });
    
    // Nouvelle conversation
    $('#newConversationBtn').on('click', function() {
        $('#messages').empty();
        $('#welcomeMessage').show();
        lastQuestion = '';
        if (Swal && Swal.fire) {
            Swal.fire({ icon: 'success', title: 'Nouvelle conversation', text: 'L\'affichage a été effacé', timer: 1500, showConfirmButton: false });
        }
    });
    
    // Effacer tout l'historique
    $('#clearHistoryBtn, #clearAllHistoryBtn').on('click', function() {
        if ($('#historiqueModal').hasClass('show')) {
            $('#historiqueModal').modal('hide');
            setTimeout(() => showClearHistoryConfirmation(), 300);
        } else {
            showClearHistoryConfirmation();
        }
    });
    
    // Charger l'historique
    $('#historiqueBtn').on('click', function() { loadHistorique(); });
    
    function showClearHistoryConfirmation() {
        Swal.fire({
            title: 'Confirmation',
            text: 'Effacer définitivement tout l\'historique des conversations ?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui, effacer tout',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#dc3545'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("dashboard.parent.agent.clear-history") }}',
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) {
                            $('#messages').empty();
                            $('#welcomeMessage').show();
                            updateStats();
                            Swal.fire('Effacé', response.message, 'success');
                        }
                    },
                    error: function() { Swal.fire('Erreur', 'Impossible d\'effacer l\'historique', 'error'); }
                });
            }
        });
    }
    
    function loadHistorique() {
        $('#historiqueList').html('<div class="text-center text-muted py-4"><i class="feather-message-circle fs-40 mb-2 d-block"></i><p>Chargement...</p></div>');
        $.ajax({
            url: '{{ route("dashboard.parent.agent.historique") }}',
            method: 'GET',
            success: function(response) {
                if (response.success && response.data.length > 0) {
                    let html = '';
                    response.data.forEach(item => {
                        const date = new Date(item.created_at);
                        const dateFormatted = date.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
                        const evaluationIcon = item.evaluation === 'utile' ? '✅' : (item.evaluation === 'inutile' ? '❌' : '⏳');
                        html += `
                            <div class="list-group-item historique-item mb-2 rounded" data-item-id="${item.id}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="fw-bold mb-1"><i class="feather-message-square me-1"></i> ${escapeHtml(item.message.substring(0, 100))}${item.message.length > 100 ? '...' : ''}</div>
                                        <small class="text-muted"><i class="feather-calendar me-1"></i>${dateFormatted}<span class="ms-2">${evaluationIcon} ${item.evaluation || 'Non évalué'}</span></small>
                                    </div>
                                    <button class="btn btn-sm btn-link text-danger delete-item-btn" onclick="deleteConversation(${item.id})"><i class="feather-trash-2"></i></button>
                                </div>
                            </div>`;
                    });
                    $('#historiqueList').html(html);
                } else {
                    $('#historiqueList').html('<div class="text-center text-muted py-4"><i class="feather-inbox fs-40 mb-2 d-block"></i><p>Aucune conversation dans l\'historique</p></div>');
                }
            },
            error: function() { $('#historiqueList').html('<div class="text-center text-muted py-4"><i class="feather-alert-circle fs-40 mb-2 d-block"></i><p>Erreur de chargement</p></div>'); }
        });
    }
    
    function loadSuggestions() {
        $.ajax({
            url: '{{ route("dashboard.parent.agent.suggestions") }}',
            method: 'GET',
            success: function(response) {
                if (response.success && response.suggestions) {
                    const suggestionsHtml = response.suggestions.map(s => `<button class="btn btn-sm btn-outline-primary suggestion-btn">${escapeHtml(s)}</button>`).join('');
                    $('#suggestions').html(suggestionsHtml);
                }
            }
        });
    }
    
    function sendQuestion(question) {
        typing = true;
        $('#questionInput').val('');
        $('#sendBtn').prop('disabled', true);
        $('#welcomeMessage').hide();
        
        addUserMessage(question);
        lastQuestion = question;
        showTypingIndicator();
        
        const startTime = Date.now();
        $.ajax({
            url: '{{ route("dashboard.parent.agent.ask") }}',
            method: 'POST',
            data: { question: question, _token: '{{ csrf_token() }}' },
            success: function(response) {
                const responseTime = ((Date.now() - startTime) / 1000).toFixed(1);
                removeTypingIndicator();
                if (response.success) {
                    addAgentMessage(response.data.id, response.data.reponse, response.data.connaissances, responseTime);
                    currentMessageId = response.data.id;
                    updateStats();
                } else {
                    addAgentMessage(null, "Désolé, une erreur est survenue. Veuillez réessayer.");
                }
            },
            error: function(xhr) {
                removeTypingIndicator();
                addAgentMessage(null, "Désolé, une erreur technique est survenue. Veuillez réessayer plus tard.");
            },
            complete: function() { typing = false; $('#sendBtn').prop('disabled', false); scrollToBottom(); }
        });
    }
    
    function addUserMessage(message) {
        $('#messages').append(`<div class="chat-message user-message"><div class="message-bubble">${escapeHtml(message)}</div></div>`);
        scrollToBottom();
    }
    
    function addAgentMessage(messageId, message, connaissances = [], responseTime = null) {
        let html = `<div class="chat-message agent-message" data-message-id="${messageId || Date.now()}"><div class="message-bubble">${formatMessage(message)}${responseTime ? `<div class="small text-muted mt-2"><i class="feather-clock me-1"></i>Réponse en ${responseTime} secondes</div>` : ''}`;
        if (connaissances && connaissances.length > 0) {
            html += `<div class="mt-3"><small class="text-muted"><i class="feather-book-open me-1"></i>Sources :</small><div class="mt-2">`;
            connaissances.forEach(k => { html += `<div class="knowledge-card"><strong>📖 ${escapeHtml(k.titre || 'Article')}</strong><small class="d-block text-muted">Module: ${escapeHtml(k.module || 'général')}</small></div>`; });
            html += `</div></div>`;
        }
        html += `<div class="feedback-buttons"><button class="feedback-btn" onclick="evaluateResponse(this, 'utile', '${escapeHtml(lastQuestion)}')"><i class="feather-thumbs-up me-1"></i>Utile</button><button class="feedback-btn" onclick="evaluateResponse(this, 'inutile', '${escapeHtml(lastQuestion)}')"><i class="feather-thumbs-down me-1"></i>Inutile</button></div></div>`;
        if (messageId) html += `<button class="delete-message-btn" onclick="deleteConversation(${messageId})" title="Supprimer cette conversation"><i class="feather-trash-2"></i></button>`;
        html += `</div>`;
        $('#messages').append(html);
        scrollToBottom();
    }
    
    function showTypingIndicator() { $('#messages').append('<div class="chat-message agent-message" id="typingIndicator"><div class="typing-indicator"><span></span><span></span><span></span></div></div>'); scrollToBottom(); }
    function removeTypingIndicator() { $('#typingIndicator').remove(); }
    function formatMessage(msg) {
        return msg.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/\*(.*?)\*/g, '<em>$1</em>').replace(/\n/g, '<br>')
            .replace(/✅/g, '<i class="feather-check-circle text-success"></i>').replace(/❌/g, '<i class="feather-x-circle text-danger"></i>')
            .replace(/⏰/g, '<i class="feather-clock text-warning"></i>').replace(/📝/g, '<i class="feather-file-text text-info"></i>')
            .replace(/☔/g, '<i class="feather-cloud-rain text-info"></i>').replace(/📋/g, '<i class="feather-list text-primary"></i>')
            .replace(/💰/g, '<i class="feather-dollar-sign text-success"></i>').replace(/👨‍🎓/g, '<i class="feather-users text-info"></i>')
            .replace(/👨‍👩‍👧‍👦/g, '<i class="feather-users text-primary"></i>');
    }
    function escapeHtml(text) { return String(text).replace(/[&<>"']/g, function(m) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]; }); }
    function scrollToBottom() { document.getElementById('chatContainer').scrollTop = document.getElementById('chatContainer').scrollHeight; }
    function updateStats() {
        $.ajax({ url: '{{ route("dashboard.parent.agent.stats") }}', method: 'GET', success: function(r) {
            if (r.success) { $('#totalQuestions').text(r.data.total_questions); $('#satisfactionRate').text(r.data.satisfaction_rate + '%'); $('#avgResponseTime').text(r.data.avg_response_time); $('#activeToday').text(r.data.questions_today); }
        } });
    }
});

// Suppression d'une conversation
function deleteConversation(id) {
    if ($('#historiqueModal').hasClass('show')) {
        $('#historiqueModal').modal('hide');
        setTimeout(() => showDeleteConfirmation(id), 300);
    } else {
        showDeleteConfirmation(id);
    }
}

function showDeleteConfirmation(id) {
    Swal.fire({
        title: 'Confirmation',
        text: 'Supprimer définitivement cette conversation ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#dc3545'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("dashboard.parent.agent.delete-interaction", ["id" => ":id"]) }}'.replace(':id', id),
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        $(`.agent-message[data-message-id="${id}"]`).remove();
                        if ($('#historiqueModal').hasClass('show')) loadHistorique();
                        updateStats();
                        Swal.fire('Supprimé', response.message, 'success');
                    }
                },
                error: function() { Swal.fire('Erreur', 'Impossible de supprimer cette conversation', 'error'); }
            });
        }
    });
}

// Évaluation d'une réponse
function evaluateResponse(btn, value, question) {
    if ($(btn).hasClass('evaluated')) return;
    $(btn).prop('disabled', true);
    $(btn).siblings('.feedback-btn').prop('disabled', true);
    const originalText = $(btn).html();
    $(btn).html('<span class="spinner-border spinner-border-sm me-1"></span>');
    $.ajax({
        url: '{{ route("dashboard.parent.agent.evaluate") }}',
        method: 'POST',
        data: { question: question, utile: value === 'utile' ? 1 : 0, _token: '{{ csrf_token() }}' },
        success: function(response) {
            if (response.success) {
                $(btn).addClass('evaluated').html(originalText);
                Swal.fire({ icon: 'success', title: 'Merci !', text: response.message, timer: 1500, showConfirmButton: false });
                updateStats();
            } else {
                $(btn).prop('disabled', false).siblings('.feedback-btn').prop('disabled', false).html(originalText);
                Swal.fire({ icon: 'error', title: 'Erreur', text: response.message, timer: 2000 });
            }
        },
        error: function() {
            $(btn).prop('disabled', false).siblings('.feedback-btn').prop('disabled', false).html(originalText);
            Swal.fire({ icon: 'error', title: 'Erreur', text: 'Impossible d\'enregistrer votre évaluation', timer: 2000 });
        }
    });
}
</script>
@endpush