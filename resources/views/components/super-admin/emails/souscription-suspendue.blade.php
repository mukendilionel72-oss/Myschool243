<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suspension de votre abonnement - {{ $plateforme->nom ?? config('app.name') }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #ffc107, #e0a800);
            padding: 24px;
            text-align: center;
            color: #212529;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .header p {
            margin: 8px 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        .content {
            padding: 24px;
        }
        .footer {
            background: #f8f9fa;
            padding: 16px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
            border-top: 1px solid #e9ecef;
        }
        .alert-warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 12px;
            border-radius: 8px;
            margin: 16px 0;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #212529;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #3454d1;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 16px;
            font-weight: 600;
        }
        .btn:hover {
            background-color: #1e3a8a;
        }
        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }
        .btn-warning:hover {
            background-color: #e0a800;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        .text-warning { color: #ffc107; }
        .text-muted { color: #6c757d; }
        .fw-bold { font-weight: 600; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 16px; }
        .mt-3 { margin-top: 16px; }
        .text-center { text-align: center; }
        .border-bottom { border-bottom: 1px solid #e9ecef; padding-bottom: 12px; margin-bottom: 16px; }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        .info-table td {
            padding: 12px 8px;
            border-bottom: 1px solid #e9ecef;
        }
        .info-table td:first-child {
            width: 40%;
            font-weight: 500;
            color: #6c757d;
        }
        .info-table td:last-child {
            font-weight: 600;
        }
        .contact-info {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        .btn-group {
            margin: 20px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>⏸️ Suspension de votre abonnement</h1>
            <p>{{ $plateforme->nom ?? config('app.name') }}</p>
            @if($plateforme->slogan)
                <p style="font-size: 12px; opacity: 0.8;">{{ $plateforme->slogan }}</p>
            @endif
        </div>
        
        <div class="content">
            <div class="mb-3">
                <span class="badge-warning">
                    ⏸️ Abonnement suspendu
                </span>
            </div>
            
            <h2 class="fw-bold mb-2">Bonjour {{ $etablissement->nom }},</h2>
            
            <div class="alert-warning">
                <strong>Votre abonnement a été suspendu le {{ $date_suspension }}.</strong>
            </div>
            
            <div class="info-card" style="background: #f8f9fa; border-radius: 12px; padding: 16px; margin: 16px 0;">
                <h3 class="fw-bold mb-2 border-bottom">📋 Détails de la suspension</h3>
                <table class="info-table" cellpadding="0" cellspacing="0" border="0">
                    <tr style="background-color: #fff3cd;">
                        <td class="text-muted">📝 Motif de la suspension :</td>
                        <td class="fw-bold">{{ $motif ?? 'Suspension administrative' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">🏢 Établissement :</td>
                        <td class="fw-bold text-warning">Suspendu</td>
                    </tr>
                    <tr>
                        <td class="text-muted">🔒 Accès plateforme :</td>
                        <td class="fw-bold text-warning">Bloqué temporairement</td>
                    </tr>
                </table>
            </div>
            
            <div class="btn-group">
                <a href="mailto:{{ $plateforme->email_support ?? config('mail.from.address') }}?subject=Réactivation de mon abonnement - {{ $etablissement->nom }}" class="btn btn-warning" style="background-color: #ffc107; color: #212529; text-decoration: none; display: inline-block; padding: 12px 24px; border-radius: 8px;">
                    📧 Demander la réactivation
                </a>
            </div>
            
            <div class="contact-info">
                <h4 style="margin: 0 0 10px 0; font-size: 14px;">📞 Besoin d'aide ?</h4>
                @if($plateforme->email_support)
                    <p style="margin: 5px 0;">
                        <strong>Email :</strong> 
                        <a href="mailto:{{ $plateforme->email_support }}" style="color: #3454d1;">{{ $plateforme->email_support }}</a>
                    </p>
                @endif
                @if($plateforme->telephone)
                    <p style="margin: 5px 0;"><strong>Téléphone :</strong> {{ $plateforme->telephone }}</p>
                @endif
                @if($plateforme->telephone_whatsapp)
                    <p style="margin: 5px 0;"><strong>WhatsApp :</strong> {{ $plateforme->telephone_whatsapp }}</p>
                @endif
            </div>
            
            <p class="text-muted mt-3" style="font-size: 12px;">
                💡 Pour réactiver votre abonnement, veuillez contacter notre support : 
                <a href="mailto:{{ $plateforme->email_support ?? config('mail.from.address') }}" style="color: #3454d1;">
                    {{ $plateforme->email_support ?? config('mail.from.address') }}
                </a>
            </p>
        </div>
        
        <div class="footer">
            &copy; {{ date('Y') }} <strong>{{ $plateforme->nom ?? config('app.name') }}</strong> - Tous droits réservés
            @if($plateforme->numero_rc)
                <br><small>RC : {{ $plateforme->numero_rc }}</small>
            @endif
            @if($plateforme->numero_id_national)
                <br><small>ID Nat : {{ $plateforme->numero_id_national }}</small>
            @endif
            <br>
            <small>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</small>
        </div>
    </div>
</body>
</html>