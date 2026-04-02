@extends('base')

@section('title')
    Conversation - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Conversation avec {{ $conversation->expediteur_nom ?? 'l\'expéditeur' }}
                        </h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.messages.index') }}">Messages reçus</a>
                        </li>
                        <li class="breadcrumb-item active">Conversation</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="feather-arrow-left me-1"></i> Retour
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-info" id="refreshMessagesBtn">
                                <i class="feather-refresh-cw me-1"></i> Actualiser
                            </button>
                            @if ($conversation->statut !== 'ferme')
                                <button type="button" class="btn btn-sm btn-primary" id="repondreBtn">
                                    <i class="feather-message-circle me-1"></i> Répondre
                                </button>
                            @endif
                            @if ($conversation->priorite === 'urgente')
                                <span class="badge bg-danger p-2">
                                    <i class="feather-alert-triangle me-1"></i> Urgent
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="main-content">
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-white border-bottom-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg rounded-circle me-3"
                                        style="background-color: {{ $conversation->expediteur_type == 'parent' ? '#28a745' : ($conversation->expediteur_type == 'eleve' ? '#17a2b8' : '#ffc107') }}; color: white;">
                                        {{ strtoupper(substr($conversation->expediteur_nom ?? 'E', 0, 1)) }}
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">{{ $conversation->objet }}</h5>
                                        <div class="d-flex flex-wrap gap-2 align-items-center">
                                            <span
                                                class="badge bg-soft-{{ $conversation->statut == 'nouveau' ? 'warning' : ($conversation->statut == 'en_cours' ? 'info' : ($conversation->statut == 'traite' ? 'success' : 'secondary')) }}">
                                                {{ ucfirst($conversation->statut) }}
                                            </span>
                                            <span
                                                class="badge bg-soft-{{ $conversation->priorite == 'urgente' ? 'danger' : ($conversation->priorite == 'haute' ? 'warning' : ($conversation->priorite == 'normale' ? 'info' : 'secondary')) }}">
                                                <i class="feather-flag me-1"></i>
                                                {{ ucfirst($conversation->priorite) }}
                                            </span>
                                            <small class="text-muted">
                                                <i class="feather-calendar me-1"></i>
                                                Créé le {{ $conversation->created_at->format('d/m/Y à H:i') }}
                                            </small>
                                            <small class="text-muted">
                                                <i class="feather-user me-1"></i>
                                                Expéditeur: {{ $conversation->expediteur_nom ?? 'Inconnu' }}
                                                ({{ ucfirst($conversation->expediteur_type) }})
                                            </small>
                                            @if ($conversation->direction)
                                                <small class="text-muted">
                                                    <i class="feather-folder me-1"></i>
                                                    Direction: {{ $conversation->direction->nom_direction }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-0">
                                @if ($conversation->pieces_jointes)
                                    <div class="border-top pt-3 mt-2">
                                        <small class="text-muted">
                                            <i class="feather-paperclip me-1"></i>
                                            Pièces jointes:
                                        </small>
                                        <div class="d-flex flex-wrap gap-2 mt-2">
                                            @foreach ($conversation->pieces_jointes as $idx => $piece)
                                                <a href="{{ url('/admin/messages/download/' . $conversation->id . '/' . $idx) }}"
                                                    class="btn btn-sm btn-outline-secondary" target="_blank">
                                                    <i class="feather-file me-1"></i>
                                                    {{ $piece['nom'] }}
                                                    <span class="small text-muted">({{ round($piece['size'] / 1024) }}
                                                        KB)</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="card-title mb-0">
                                    <i class="feather-message-circle me-2"></i>
                                    Conversation
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div id="chatContainer" style="height: 500px; overflow-y: auto; background: #f5f7fb;">
                                    <div class="p-4" id="messagesContainer">
                                        @forelse($messages as $message)
                                            <div class="chat-message {{ $message['est_moi'] ? 'message-outgoing' : 'message-incoming' }} mb-4"
                                                data-message-id="{{ $message['id'] }}"
                                                data-message-type="{{ $message['expediteur_type'] ?? 'direction' }}"
                                                data-message-content="{{ e($message['contenu']) }}"
                                                data-message-date="{{ $message['date_complete'] }}"
                                                data-expediteur-nom="{{ $message['expediteur_nom'] }}">
                                                <div class="message-wrapper">
                                                    <div class="message-bubble">
                                                        <div class="message-header mb-2">
                                                            <span class="message-author fw-semibold">
                                                                @if ($message['est_moi'])
                                                                    <i class="feather-user-check me-1"></i>
                                                                    Moi (Direction)
                                                                @else
                                                                    @if ($message['expediteur_type'] === 'parent')
                                                                        <i class="feather-users me-1"></i>
                                                                    @elseif($message['expediteur_type'] === 'eleve')
                                                                        <i class="feather-user me-1"></i>
                                                                    @elseif($message['expediteur_type'] === 'enseignant')
                                                                        <i class="feather-book-open me-1"></i>
                                                                    @else
                                                                        <i class="feather-user me-1"></i>
                                                                    @endif
                                                                    {{ $message['expediteur_nom'] }}
                                                                @endif
                                                            </span>
                                                            <span class="message-time small text-muted ms-2">
                                                                <i class="feather-clock me-1"></i>
                                                                {{ $message['date_complete'] }}
                                                            </span>
                                                            @if ($message['lu'] && $message['est_moi'])
                                                                <span class="message-read ms-2 small text-success"
                                                                    data-bs-toggle="tooltip" title="Lu par l'expéditeur">
                                                                    <i class="feather-check-circle"></i>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="message-content">
                                                            {!! nl2br(e($message['contenu'])) !!}
                                                        </div>
                                                        @if (!empty($message['pieces_jointes']))
                                                            <div class="message-attachments mt-3 pt-2 border-top">
                                                                <small class="text-muted d-block mb-2">
                                                                    <i class="feather-paperclip me-1"></i>
                                                                    Pièces jointes:
                                                                </small>
                                                                <div class="d-flex flex-wrap gap-2">
                                                                    @foreach ($message['pieces_jointes'] as $idx => $piece)
                                                                        @php
                                                                            $isAudio = in_array($piece['extension'], [
                                                                                'mp3',
                                                                                'wav',
                                                                                'ogg',
                                                                                'aac',
                                                                                'm4a',
                                                                                'flac',
                                                                            ]);
                                                                            $isImage =
                                                                                strpos($piece['type'], 'image') !==
                                                                                false;
                                                                            $isVideo =
                                                                                strpos($piece['type'], 'video') !==
                                                                                false;
                                                                            $isPDF = $piece['extension'] === 'pdf';
                                                                        @endphp

                                                                        @if ($isAudio)
                                                                            <div class="audio-message border rounded p-2 bg-light"
                                                                                style="min-width: 280px;">
                                                                                <div
                                                                                    class="d-flex align-items-center gap-2">
                                                                                    <i class="feather-mic text-primary"></i>
                                                                                    <span
                                                                                        class="small flex-grow-1 text-truncate">{{ $piece['nom'] }}</span>
                                                                                    <audio controls class="audio-preview"
                                                                                        style="height: 35px; width: 180px;">
                                                                                        <source
                                                                                            src="{{ url('/admin/messages/download/' . $conversation->id . '/' . $idx) }}"
                                                                                            type="{{ $piece['mime'] }}">
                                                                                    </audio>
                                                                                    <a href="{{ url('/admin/messages/download/' . $conversation->id . '/' . $idx) }}"
                                                                                        class="btn btn-sm btn-outline-secondary"
                                                                                        target="_blank">
                                                                                        <i class="feather-download"></i>
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        @else
                                                                            <a href="{{ url('/admin/messages/download/' . $conversation->id . '/' . $idx) }}"
                                                                                class="btn btn-sm btn-outline-secondary"
                                                                                target="_blank">
                                                                                <i class="feather-file me-1"></i>
                                                                                {{ $piece['nom'] }}
                                                                                <span
                                                                                    class="small text-muted">({{ round($piece['size'] / 1024) }}
                                                                                    KB)</span>
                                                                            </a>
                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-center text-muted py-5">
                                                <i class="feather-message-square fs-40 mb-3 d-block"></i>
                                                <p>Aucun message dans cette conversation</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                            @if ($conversation->statut !== 'ferme')
                                <div class="card-footer bg-white border-top-0 p-3" id="replyForm" style="display: none;">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Votre réponse</label>
                                        <textarea id="replyContent" class="form-control" rows="3" placeholder="Écrivez votre réponse..."></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            <i class="feather-mic me-1 text-danger"></i>
                                            Enregistrement vocal
                                        </label>
                                        <div class="d-flex flex-wrap gap-2 align-items-center">
                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                id="startRecordBtn">
                                                <i class="feather-circle me-1"></i> Enregistrer
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                                id="stopRecordBtn" disabled>
                                                <i class="feather-square me-1"></i> Arrêter
                                            </button>
                                            <button type="button" class="btn btn-outline-success btn-sm"
                                                id="sendAudioBtn" disabled>
                                                <i class="feather-send me-1"></i> Envoyer audio
                                            </button>
                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                id="discardAudioBtn" disabled>
                                                <i class="feather-trash-2 me-1"></i> Annuler
                                            </button>
                                            <span id="recordingTimer" class="small text-muted">00:00</span>
                                        </div>
                                        <div id="recordingStatus" class="text-muted small mt-2">
                                            <i class="feather-info me-1"></i>
                                            Cliquez sur "Enregistrer" pour démarrer l'enregistrement audio (max 2 minutes)
                                        </div>
                                        <div id="audioPreviewContainer" class="mt-2" style="display: none;">
                                            <div class="border rounded p-2 bg-light">
                                                <div class="d-flex align-items-center gap-2">
                                                    <i class="feather-mic text-danger"></i>
                                                    <span class="small fw-semibold">Aperçu audio:</span>
                                                    <audio id="audioPreview" controls class="flex-grow-1"
                                                        style="height: 40px;"></audio>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Pièces jointes (optionnel)</label>
                                        <input type="file" id="replyFiles" class="form-control" multiple
                                            accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.mp4,.mp3,.wav,.ogg,audio/*">
                                        <small class="text-muted">
                                            <i class="feather-info me-1"></i>
                                            Formats acceptés: images, PDF, DOC, MP4, MP3, WAV, OGG. Max 20MB par fichier
                                        </small>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-primary" id="sendReplyBtn">
                                            <i class="feather-send me-2"></i>Envoyer
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary" id="cancelReplyBtn">
                                            <i class="feather-x me-2"></i>Annuler
                                        </button>
                                    </div>
                                </div>
                                <div class="card-footer bg-white p-3 text-center" id="replyButton">
                                    <button type="button" class="btn btn-primary" id="showReplyFormBtn">
                                        <i class="feather-message-circle me-2"></i>Répondre
                                    </button>
                                </div>
                            @else
                                <div class="card-footer bg-white p-3 text-center">
                                    <span class="text-muted">
                                        <i class="feather-lock me-1"></i>
                                        Cette conversation est fermée
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @include('Home/container/Footer-page')
        </div>
    </main>
@endsection

@push('styles')
    <style>
        #chatContainer {
            background: linear-gradient(135deg, #f5f7fb 0%, #eef2f6 100%);
            scroll-behavior: smooth;
        }

        .chat-message {
            display: flex;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.3s ease;
        }

        .message-outgoing {
            justify-content: flex-end;
        }

        .message-incoming {
            justify-content: flex-start;
        }

        .message-wrapper {
            max-width: 75%;
        }

        .message-bubble {
            padding: 1rem 1.25rem;
            border-radius: 1.25rem;
            position: relative;
            word-wrap: break-word;
        }

        .message-outgoing .message-bubble {
            background: linear-gradient(135deg, #3454d1 0%, #2c3e9e 100%);
            color: white;
            border-bottom-right-radius: 0.25rem;
            box-shadow: 0 2px 8px rgba(52, 84, 209, 0.15);
        }

        .message-outgoing .message-author {
            color: rgba(255, 255, 255, 0.9);
        }

        .message-outgoing .message-time {
            color: rgba(255, 255, 255, 0.7);
        }

        .message-outgoing .message-read {
            color: #a0c4ff !important;
        }

        .message-incoming .message-bubble {
            background: white;
            color: #1a2a3a;
            border-bottom-left-radius: 0.25rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid #e9ecef;
        }

        .message-incoming .message-author {
            color: #3454d1;
        }

        .message-header {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }

        .message-author {
            font-weight: 600;
        }

        .message-time {
            font-size: 0.7rem;
        }

        .message-content {
            line-height: 1.5;
            font-size: 0.95rem;
        }

        .message-content p {
            margin-bottom: 0.5rem;
        }

        .message-content p:last-child {
            margin-bottom: 0;
        }

        .message-attachments {
            font-size: 0.8rem;
        }

        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 0.75rem 1rem;
            background: white;
            border-radius: 1rem;
            width: fit-content;
            border: 1px solid #e9ecef;
        }

        .typing-indicator span {
            width: 8px;
            height: 8px;
            background: #6c757d;
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }

        .typing-indicator span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-indicator span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {

            0%,
            60%,
            100% {
                transform: translateY(0);
                opacity: 0.4;
            }

            30% {
                transform: translateY(-10px);
                opacity: 1;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0% {
                opacity: 0.6;
            }

            50% {
                opacity: 1;
            }

            100% {
                opacity: 0.6;
            }
        }

        .recording-active {
            animation: pulse 1s infinite;
            background-color: #dc3545 !important;
            color: white !important;
        }

        #chatContainer::-webkit-scrollbar {
            width: 6px;
        }

        #chatContainer::-webkit-scrollbar-track {
            background: #e9ecef;
            border-radius: 3px;
        }

        #chatContainer::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 3px;
        }

        #chatContainer::-webkit-scrollbar-thumb:hover {
            background: #a0aec0;
        }

        .audio-message {
            transition: all 0.2s;
        }

        .audio-message:hover {
            background-color: #f0f2f5;
        }

        audio {
            border-radius: 20px;
        }

        audio::-webkit-media-controls-panel {
            background-color: #f8f9fa;
        }

        .bg-soft-warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .bg-soft-info {
            background-color: rgba(23, 162, 184, 0.1);
            color: #17a2b8;
        }

        .bg-soft-success {
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .bg-soft-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .bg-soft-secondary {
            background-color: rgba(108, 117, 125, 0.1);
            color: #6c757d;
        }

        .avatar-text.avatar-lg {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            border-radius: 50%;
        }

        .chat-message.new-message {
            animation: messageAppear 0.3s ease forwards;
        }

        @keyframes messageAppear {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Notification toast */
        .toast-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            animation: slideInRight 0.3s ease;
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let isSending = false;
    let mediaRecorder = null;
    let audioChunks = [];
    let recordedBlob = null;
    let recordingTimer = null;
    let recordingSeconds = 0;
    let pollingInterval = null;
    let lastMessageId = 0;

    const chatContainer = document.getElementById('chatContainer');
    const messagesContainer = document.getElementById('messagesContainer');
    const conversationId = {{ $conversation->id }};

    const startRecordBtn = document.getElementById('startRecordBtn');
    const stopRecordBtn = document.getElementById('stopRecordBtn');
    const sendAudioBtn = document.getElementById('sendAudioBtn');
    const discardAudioBtn = document.getElementById('discardAudioBtn');
    const recordingTimerSpan = document.getElementById('recordingTimer');
    const recordingStatus = document.getElementById('recordingStatus');
    const audioPreviewContainer = document.getElementById('audioPreviewContainer');
    const audioPreview = document.getElementById('audioPreview');

    // Récupérer l'ID du dernier message affiché
    function getLastMessageId() {
        const messages = document.querySelectorAll('.chat-message');
        if (messages.length > 0) {
            for (let i = messages.length - 1; i >= 0; i--) {
                const messageId = messages[i].getAttribute('data-message-id');
                if (messageId && !messageId.startsWith('temp_')) {
                    return parseInt(messageId);
                }
            }
        }
        return 0;
    }

    // Vérifier si un message existe déjà
    function messageExists(messageId) {
        return document.querySelector(`.chat-message[data-message-id="${messageId}"]`) !== null;
    }

    // Afficher une notification de succès
    function showSuccessNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'toast-notification alert alert-success alert-dismissible fade show';
        notification.innerHTML = `
            <i class="feather-check-circle me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(notification);
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Ajouter un nouveau message
    function addNewMessage(message) {
        if (messageExists(message.id)) {
            console.log('Message déjà affiché, ignoré:', message.id);
            return false;
        }
        
        const isMoi = message.est_moi;
        const expediteurType = message.expediteur_type || (isMoi ? 'direction' : 'parent');
        const expediteurNom = message.expediteur_nom || (isMoi ? 'Moi (Direction)' : 'Expéditeur');
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `chat-message ${isMoi ? 'message-outgoing' : 'message-incoming'} mb-4 new-message`;
        messageDiv.setAttribute('data-message-id', message.id);
        messageDiv.setAttribute('data-message-type', expediteurType);
        
        let piecesHtml = '';
        if (message.pieces_jointes && message.pieces_jointes.length > 0) {
            piecesHtml = `
                <div class="message-attachments mt-3 pt-2 border-top">
                    <small class="text-muted d-block mb-2">
                        <i class="feather-paperclip me-1"></i>
                        Pièces jointes:
                    </small>
                    <div class="d-flex flex-wrap gap-2">
            `;
            message.pieces_jointes.forEach((piece, idx) => {
                piecesHtml += `
                    <a href="/admin/messages/download/${conversationId}/${idx}" 
                       class="btn btn-sm btn-outline-secondary" target="_blank">
                        <i class="feather-file me-1"></i>
                        ${piece.nom}
                        <span class="small text-muted">(${Math.round(piece.size / 1024)} KB)</span>
                    </a>
                `;
            });
            piecesHtml += `</div></div>`;
        }
        
        messageDiv.innerHTML = `
            <div class="message-wrapper">
                <div class="message-bubble">
                    <div class="message-header mb-2">
                        <span class="message-author fw-semibold">
                            ${isMoi ? 
                                '<i class="feather-user-check me-1"></i> Moi (Direction)' : 
                                `<i class="feather-users me-1"></i> ${escapeHtml(expediteurNom)}`
                            }
                        </span>
                        <span class="message-time small text-muted ms-2">
                            <i class="feather-clock me-1"></i>
                            ${message.date_complete}
                        </span>
                    </div>
                    <div class="message-content">
                        ${escapeHtml(message.contenu).replace(/\n/g, '<br>')}
                    </div>
                    ${piecesHtml}
                </div>
            </div>
        `;
        
        messagesContainer.appendChild(messageDiv);
        
        setTimeout(() => {
            messageDiv.classList.remove('new-message');
        }, 300);
        
        chatContainer.scrollTop = chatContainer.scrollHeight;
        return true;
    }

    // Vérifier les nouveaux messages (POLLING)
    async function checkNewMessages() {
        try {
            const currentLastId = getLastMessageId();
            
            if (currentLastId === lastMessageId && lastMessageId !== 0) {
                return;
            }
            
            const response = await fetch(`/admin/messages/${conversationId}/echanges?since=${lastMessageId}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                if (data.messages && data.messages.length > 0) {
                    let newMessagesAdded = false;
                    data.messages.forEach(message => {
                        if (addNewMessage(message)) {
                            newMessagesAdded = true;
                        }
                    });
                    if (newMessagesAdded) {
                        lastMessageId = getLastMessageId();
                    }
                }
            }
        } catch (error) {
            console.error('Erreur polling:', error);
        }
    }

    // Démarrer le polling
    function startPolling() {
        if (pollingInterval) clearInterval(pollingInterval);
        lastMessageId = getLastMessageId();
        pollingInterval = setInterval(checkNewMessages, 5000);
    }

    // Arrêter le polling
    function stopPolling() {
        if (pollingInterval) {
            clearInterval(pollingInterval);
            pollingInterval = null;
        }
    }

    // Initialiser le polling
    setTimeout(() => {
        lastMessageId = getLastMessageId();
        startPolling();
    }, 500);

    window.addEventListener('beforeunload', function() {
        stopPolling();
    });

    if (chatContainer) {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    const replyButton = document.getElementById('replyButton');
    const replyForm = document.getElementById('replyForm');
    const showReplyFormBtn = document.getElementById('showReplyFormBtn');
    const cancelReplyBtn = document.getElementById('cancelReplyBtn');
    const repondreBtn = document.getElementById('repondreBtn');
    const sendReplyBtn = document.getElementById('sendReplyBtn');
    const replyContent = document.getElementById('replyContent');
    const replyFiles = document.getElementById('replyFiles');

    // ============ ENREGISTREMENT AUDIO ============
    if (startRecordBtn) {
        startRecordBtn.addEventListener('click', async function() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                mediaRecorder = new MediaRecorder(stream);
                audioChunks = [];

                mediaRecorder.ondataavailable = event => {
                    audioChunks.push(event.data);
                };

                mediaRecorder.onstop = () => {
                    recordedBlob = new Blob(audioChunks, { type: 'audio/webm' });
                    const audioUrl = URL.createObjectURL(recordedBlob);
                    audioPreview.src = audioUrl;
                    audioPreviewContainer.style.display = 'block';
                    sendAudioBtn.disabled = false;
                    discardAudioBtn.disabled = false;
                    recordingStatus.innerHTML = '<i class="feather-check-circle text-success me-1"></i> Audio enregistré !';
                    recordingStatus.classList.add('text-success');
                    stream.getTracks().forEach(track => track.stop());
                };

                mediaRecorder.start();
                recordingSeconds = 0;
                updateRecordingTimer();
                recordingTimer = setInterval(updateRecordingTimer, 1000);

                startRecordBtn.disabled = true;
                stopRecordBtn.disabled = false;
                startRecordBtn.classList.remove('recording-active');
                stopRecordBtn.classList.add('recording-active');
                recordingStatus.innerHTML = '<i class="feather-circle text-danger me-1"></i> Enregistrement en cours...';
                recordingStatus.classList.remove('text-success');

            } catch (err) {
                recordingStatus.innerHTML = '<i class="feather-alert-triangle text-danger me-1"></i> Impossible d\'accéder au microphone.';
            }
        });
    }

    function updateRecordingTimer() {
        recordingSeconds++;
        const minutes = Math.floor(recordingSeconds / 60);
        const seconds = recordingSeconds % 60;
        recordingTimerSpan.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

        if (recordingSeconds >= 120 && mediaRecorder && mediaRecorder.state === 'recording') {
            if (stopRecordBtn) stopRecordBtn.click();
            recordingStatus.innerHTML = '<i class="feather-clock me-1"></i> Limite de 2 minutes atteinte';
        }
    }

    if (stopRecordBtn) {
        stopRecordBtn.addEventListener('click', function() {
            if (mediaRecorder && mediaRecorder.state === 'recording') {
                mediaRecorder.stop();
                clearInterval(recordingTimer);
                stopRecordBtn.disabled = true;
                startRecordBtn.disabled = false;
                stopRecordBtn.classList.remove('recording-active');
                recordingTimerSpan.textContent = '00:00';
            }
        });
    }

    if (discardAudioBtn) {
        discardAudioBtn.addEventListener('click', function() {
            recordedBlob = null;
            audioPreview.src = '';
            audioPreviewContainer.style.display = 'none';
            sendAudioBtn.disabled = true;
            discardAudioBtn.disabled = true;
            recordingStatus.innerHTML = '<i class="feather-info me-1"></i> Audio annulé.';
            recordingStatus.classList.remove('text-success');
        });
    }

    if (sendAudioBtn) {
        sendAudioBtn.addEventListener('click', async function() {
            if (!recordedBlob || isSending) return;
            isSending = true;

            const sendBtn = sendAudioBtn;
            const originalText = sendBtn.innerHTML;
            sendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Envoi...';
            sendBtn.disabled = true;

            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('contenu', '🎤 Message vocal');
            const audioFile = new File([recordedBlob], `audio_${Date.now()}.webm`, { type: 'audio/webm' });
            formData.append('pieces_jointes[]', audioFile);

            showTypingIndicator();

            try {
                const response = await fetch('/admin/messages/{{ $conversation->id }}/reply', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });

                removeTypingIndicator();

                if (response.ok) {
                    const data = await response.json();
                    if (data.success) {
                        recordedBlob = null;
                        audioPreview.src = '';
                        audioPreviewContainer.style.display = 'none';
                        sendAudioBtn.disabled = true;
                        discardAudioBtn.disabled = true;
                        showSuccessNotification('Message vocal envoyé avec succès !');
                        // Recharger la page pour rafraîchir la vue
                        location.reload();
                    } else if (data.error) {
                        throw new Error(data.error);
                    }
                } else {
                    throw new Error('Erreur serveur');
                }
            } catch (err) {
                removeTypingIndicator();
                alert('Erreur lors de l\'envoi: ' + err.message);
                sendBtn.innerHTML = originalText;
                sendBtn.disabled = false;
                isSending = false;
            }
        });
    }

    if (showReplyFormBtn) {
        showReplyFormBtn.addEventListener('click', function() {
            if (replyButton) replyButton.style.display = 'none';
            if (replyForm) replyForm.style.display = 'block';
            if (replyContent) replyContent.focus();
        });
    }

    if (cancelReplyBtn) {
        cancelReplyBtn.addEventListener('click', function() {
            if (replyForm) replyForm.style.display = 'none';
            if (replyButton) replyButton.style.display = 'block';
            if (replyContent) replyContent.value = '';
            if (replyFiles) replyFiles.value = '';
            if (recordedBlob) {
                recordedBlob = null;
                audioPreview.src = '';
                audioPreviewContainer.style.display = 'none';
                if (sendAudioBtn) sendAudioBtn.disabled = true;
                if (discardAudioBtn) discardAudioBtn.disabled = true;
            }
        });
    }

    if (repondreBtn) {
        repondreBtn.addEventListener('click', function() {
            if (replyForm && replyForm.style.display === 'block') {
                replyForm.style.display = 'none';
                if (replyButton) replyButton.style.display = 'block';
                if (replyContent) replyContent.value = '';
                if (replyFiles) replyFiles.value = '';
            } else {
                if (replyButton) replyButton.style.display = 'none';
                if (replyForm) replyForm.style.display = 'block';
                if (replyContent) replyContent.focus();
            }
        });
    }

    function addTemporaryUserMessage(message) {
        const date = new Date();
        const dateComplete = date.toLocaleDateString('fr-FR', {
            day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit'
        });
        const messageId = 'temp_' + Date.now();
        const messageDiv = document.createElement('div');
        messageDiv.className = 'chat-message message-outgoing mb-4';
        messageDiv.setAttribute('data-message-id', messageId);
        messageDiv.innerHTML = `
            <div class="message-wrapper">
                <div class="message-bubble">
                    <div class="message-header mb-2">
                        <span class="message-author fw-semibold"><i class="feather-user-check me-1"></i> Moi (Direction)</span>
                        <span class="message-time small text-muted ms-2"><i class="feather-clock me-1"></i> ${dateComplete}</span>
                    </div>
                    <div class="message-content">${escapeHtml(message)}</div>
                </div>
            </div>
        `;
        messagesContainer.appendChild(messageDiv);
        chatContainer.scrollTop = chatContainer.scrollHeight;
        return messageId;
    }

    function addTemporaryAudioMessage(message) {
        const date = new Date();
        const dateComplete = date.toLocaleDateString('fr-FR', {
            day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit'
        });
        const messageId = 'temp_audio_' + Date.now();
        const messageDiv = document.createElement('div');
        messageDiv.className = 'chat-message message-outgoing mb-4';
        messageDiv.setAttribute('data-message-id', messageId);
        messageDiv.innerHTML = `
            <div class="message-wrapper">
                <div class="message-bubble">
                    <div class="message-header mb-2">
                        <span class="message-author fw-semibold"><i class="feather-user-check me-1"></i> Moi (Direction)</span>
                        <span class="message-time small text-muted ms-2"><i class="feather-clock me-1"></i> ${dateComplete}</span>
                    </div>
                    <div class="message-content">
                        <div class="d-flex align-items-center gap-2">
                            <i class="feather-mic text-danger"></i>
                            <span>🎤 Message vocal en cours d'envoi...</span>
                            <div class="spinner-border spinner-border-sm text-primary"></div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        messagesContainer.appendChild(messageDiv);
        chatContainer.scrollTop = chatContainer.scrollHeight;
        return messageId;
    }

    function showTypingIndicator() {
        if (document.getElementById('typingIndicator')) return;
        const typingDiv = document.createElement('div');
        typingDiv.className = 'chat-message message-incoming';
        typingDiv.id = 'typingIndicator';
        typingDiv.innerHTML = `<div class="message-wrapper"><div class="typing-indicator"><span></span><span></span><span></span></div></div>`;
        messagesContainer.appendChild(typingDiv);
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    function removeTypingIndicator() {
        const typingDiv = document.getElementById('typingIndicator');
        if (typingDiv) typingDiv.remove();
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // ============ ENVOI DE MESSAGE TEXTE ============
    if (sendReplyBtn) {
        sendReplyBtn.addEventListener('click', function() {
            if (isSending) return;

            const contenu = replyContent ? replyContent.value.trim() : '';
            const files = replyFiles ? replyFiles.files : [];

            if (!contenu && files.length === 0 && !recordedBlob) {
                alert('Veuillez saisir un message ou ajouter une pièce jointe');
                return;
            }

            isSending = true;
            const sendBtn = sendReplyBtn;
            const originalText = sendBtn.innerHTML;
            sendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Envoi...';
            sendBtn.disabled = true;

            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            if (contenu) formData.append('contenu', contenu);
            if (files && files.length > 0) {
                for (let i = 0; i < files.length; i++) {
                    formData.append('pieces_jointes[]', files[i]);
                }
            }
            if (recordedBlob) {
                const audioFile = new File([recordedBlob], `audio_${Date.now()}.webm`, { type: 'audio/webm' });
                formData.append('pieces_jointes[]', audioFile);
            }

            if (contenu) addTemporaryUserMessage(contenu);
            else if (recordedBlob) addTemporaryAudioMessage('🎤 Message vocal');
            showTypingIndicator();

            fetch('/admin/messages/{{ $conversation->id }}/reply', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                removeTypingIndicator();
                
                if (response.ok) {
                    return response.json();
                } else {
                    return response.text().then(text => {
                        throw new Error('Erreur serveur: ' + response.status + ' - ' + text);
                    });
                }
            })
            .then(data => {
                if (data && data.success) {
                    // ✅ Réinitialiser le formulaire
                    if (replyContent) replyContent.value = '';
                    if (replyFiles) replyFiles.value = '';
                    if (recordedBlob) {
                        recordedBlob = null;
                        if (audioPreview) audioPreview.src = '';
                        if (audioPreviewContainer) audioPreviewContainer.style.display = 'none';
                        if (sendAudioBtn) sendAudioBtn.disabled = true;
                        if (discardAudioBtn) discardAudioBtn.disabled = true;
                    }
                    
                    // ✅ Fermer le formulaire de réponse
                    if (replyForm) replyForm.style.display = 'none';
                    if (replyButton) replyButton.style.display = 'block';
                    
                    // ✅ Supprimer les messages temporaires
                    document.querySelectorAll('[data-message-id^="temp_"]').forEach(msg => msg.remove());
                    
                    // ✅ Recharger la page pour afficher le nouveau message
                    window.location.reload();
                    
                } else if (data && data.error) {
                    throw new Error(data.error);
                }
            })
            .catch(err => {
                console.error('Erreur:', err);
                removeTypingIndicator();
                alert('Erreur lors de l\'envoi: ' + err.message);
                // ✅ Réinitialiser le bouton en cas d'erreur
                sendBtn.innerHTML = originalText;
                sendBtn.disabled = false;
                isSending = false;
            });
        });
    }

    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush