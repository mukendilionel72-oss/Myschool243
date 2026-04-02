{{-- resources/views/components/super-admin/emails/subscription-expiring-soon.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Votre abonnement expire bientôt - {{ $plateforme->nom ?? config('app.name') }}</title>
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
        .alert {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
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
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 16px;
            font-weight: 600;
        }
        .btn:hover {
            background-color: #1e7e34;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        .text-warning { color: #ffc107; }
        .text-danger { color: #dc3545; }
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
            <h1>⚠️ Votre abonnement expire bientôt</h1>
            <p>{{ $plateforme->nom ?? config('app.name') }}</p>
            @if($plateforme->slogan)
                <p style="font-size: 12px; opacity: 0.8;">{{ $plateforme->slogan }}</p>
            @endif
        </div>
        
        <div class="content">
            <div class="mb-3">
                <span class="badge-warning">
                    ⏰ Expiration imminente
                </span>
            </div>
            
            <h2 class="fw-bold mb-2">Bonjour {{ $etablissement->nom }},</h2>
            
            <div class="alert">
                <strong>Votre abonnement expire dans <span style="font-size: 24px; color: #dc3545;">{{ $jours_restants }} jour(s)</span> (le {{ $date_expiration }}).</strong>
                @if($jours_restants <= 3)
                    <p style="color: #dc3545; margin-top: 10px;">⚠️ Action immédiate requise pour éviter toute interruption de service.</p>
                @endif
            </div>
            
            <div class="info-card" style="background: #f8f9fa; border-radius: 12px; padding: 16px; margin: 16px 0;">
                <h3 class="fw-bold mb-2 border-bottom">📋 Détails de votre abonnement</h3>
                <table class="info-table" cellpadding="0" cellspacing="0" border="0">
                     <tr style="background-color: #fff3cd;">
                        <td class="text-muted">📅 Date d'expiration :</td>
                        <td class="fw-bold text-warning">{{ $date_expiration }}</td>
                     </tr>
                     <tr>
                        <td class="text-muted">⏰ Jours restants :</td>
                        <td class="fw-bold">{{ $jours_restants }} jour(s)</td>
                     </tr>
                     <tr>
                        <td class="text-muted">💰 Prix mensuel :</td>
                        <td class="fw-bold">{{ $prix_mensuel }}</td>
                     </tr>
                     <tr>
                        <td class="text-muted">🏢 Établissement :</td>
                        <td class="fw-bold">{{ $etablissement->nom }}</td>
                     </tr>
                </table>
            </div>
            
            <p>Pour éviter toute interruption de service, nous vous invitons à :</p>
            <ul>
                <li>🔄 Renouveler votre abonnement dès maintenant</li>
                <li>📄 Vérifier vos factures en attente</li>
                <li>💳 Mettre à jour vos informations de paiement</li>
            </ul>
            
            <div class="btn-group">
                {{-- ✅ LIEN VERS LE DASHBOARD ADMIN ÉCOLE --}}
                <a href="{{ $adminDashboardUrl }}" class="btn" style="background-color: #28a745; color: white; text-decoration: none; display: inline-block; padding: 12px 24px; border-radius: 8px;">
                    💳 Gérer mon abonnement
                </a>
                <br>
                <a href="mailto:{{ $plateforme->email_support ?? config('mail.from.address') }}" class="btn btn-secondary" style="background-color: #6c757d; color: white; text-decoration: none; display: inline-block; padding: 12px 24px; border-radius: 8px; margin-top: 10px;">
                    📧 Contacter le support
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
                💡 Pour toute question, contactez notre support : 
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