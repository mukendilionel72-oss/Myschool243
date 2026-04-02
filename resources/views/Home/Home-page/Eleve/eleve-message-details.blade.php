@extends('base-eleve')

@section('title')
    {{ $conversation->direction->nom_direction ?? 'Conversation' }}
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <div class="main-content">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <div class="d-flex align-items-center gap-3">
                                <a href="{{ route('dashboard.eleve.messages') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="feather-arrow-left"></i>
                                </a>
                                <div class="avatar-text" style="background: {{ $conversation->direction->couleur_code ?? '#3498db' }}; color: white;">
                                    {{ substr($conversation->direction->nom_direction ?? 'D', 0, 1) }}
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ $conversation->direction->nom_direction ?? 'Direction' }}</h5>
                                    <small class="text-muted">{{ ucfirst($conversation->statut) }}</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-body" style="height: 500px; overflow-y: auto;" id="messagesContainer">
                            @php
                                $currentDate = null;
                            @endphp
                            
                            @foreach($messages as $message)
                                @php
                                    $messageDate = \Carbon\Carbon::parse($message['date_complete'])->format('d/m/Y');
                                @endphp
                                
                                @if($currentDate != $messageDate)
                                    <div class="text-center my-3">
                                        <span class="badge bg-light text-dark">
                                            {{ $messageDate == now()->format('d/m/Y') ? "Aujourd'hui" : 
                                               ($messageDate == now()->subDay()->format('d/m/Y') ? "Hier" : $messageDate) }}
                                        </span>
                                    </div>
                                    @php $currentDate = $messageDate; @endphp
                                @endif
                                
                                <div class="message-row {{ $message['est_moi'] ? 'text-end' : '' }} mb-3">
                                    <div class="d-inline-block" style="max-width: 70%;">
                                        <div class="message-bubble p-3 rounded-3 
                                            {{ $message['est_moi'] ? 'bg-primary text-white' : 'bg-light' }}">
                                            <p class="mb-1">{{ $message['contenu'] }}</p>
                                            
                                            @if(!empty($message['pieces_jointes']))
                                                <div class="mt-2">
                                                    @foreach($message['pieces_jointes'] as $piece)
                                                        <a href="#" class="badge bg-secondary text-decoration-none">
                                                            📎 {{ $piece['nom'] }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                            
                                            <div class="d-flex justify-content-end align-items-center gap-1 mt-1 
                                                {{ $message['est_moi'] ? 'text-white-50' : 'text-muted' }}" 
                                                style="font-size: 0.7rem;">
                                                <span>{{ $message['date'] }}</span>
                                                @if($message['est_moi'])
                                                    <span>{{ $message['statut_icone'] }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="card-footer">
                            <form id="replyForm" class="d-flex gap-2">
                                @csrf
                                <input type="text" name="contenu" class="form-control" 
                                       placeholder="Écrivez votre message..." required>
                                <button type="submit" class="btn btn-primary">
                                    <i class="feather-send"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Scroll en bas
        $('#messagesContainer').scrollTop($('#messagesContainer')[0].scrollHeight);
        
        // Envoi de message
        $('#replyForm').submit(function(e) {
            e.preventDefault();
            
            $.ajax({
                url: '{{ route("dashboard.eleve.messages.reply", $conversation->id) }}',
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    location.reload();
                }
            });
        });
    });
</script>
@endpush

@push('styles')
<style>
    .message-bubble {
        word-wrap: break-word;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }
    .message-row {
        transition: opacity 0.3s;
    }
    .message-row:hover {
        opacity: 0.9;
    }
    #messagesContainer {
        scroll-behavior: smooth;
    }
</style>
@endpush