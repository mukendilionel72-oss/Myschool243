{{-- resources/views/components/super-admin/emails/souscription-rappel-paiement.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rappel de paiement - {{ $plateforme->nom ?? config('app.name') }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 20px;
            line-height: 1.5;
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
            background: linear-gradient(135deg, #dc3545, #c82333);
            padding: 24px;
            text-align: center;
            color: white;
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
            background-color: #f8d7da;
            border-left: 4px solid #dc3545;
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
        .facture-info {
            background-color: #f8f9fa;
            border-radius: 12px;
            padding: 16px;
            margin: 20px 0;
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
        .btn-primary {
            background-color: #3454d1;
        }
        .btn-primary:hover {
            background-color: #1e3a8a;
        }
        .btn-success {
            background-color: #28a745;
        }
        .btn-success:hover {
            background-color: #1e7e34;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        .text-primary { color: #3454d1; }
        .text-danger { color: #dc3545; }
        .text-warning { color: #ffc107; }
        .text-success { color: #28a745; }
        .text-muted { color: #6c757d; }
        .fw-bold { font-weight: 600; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 16px; }
        .mt-3 { margin-top: 16px; }
        .text-center { text-align: center; }
        .border-bottom {
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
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
        .btn-group {
            margin: 20px 0;
            text-align: center;
        }
        .warning-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 12px;
            border-radius: 8px;
            margin: 16px 0;
        }
        .contact-info {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        .social-links {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #e9ecef;
            text-align: center;
        }
        .social-links a {
            display: inline-block;
            margin: 0 8px;
            text-decoration: none;
            color: #6c757d;
        }
        .social-links a:hover {
            color: #3454d1;
        }
        .icon {
            display: inline-block;
            width: 20px;
            text-align: center;
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>⚠️ Rappel de paiement</h1>
            <p>{{ $plateforme->nom ?? config('app.name') }}</p>
            @if($plateforme->slogan)
                <p style="font-size: 12px; opacity: 0.8;">{{ $plateforme->slogan }}</p>
            @endif
        </div>
        
        <div class="content">
            <div class="mb-3">
                <span class="badge-warning">
                    ⏰ En attente de paiement
                </span>
            </div>
            
            <h2 class="fw-bold mb-2">Bonjour {{ $etablissement->nom }},</h2>
            <p class="text-muted">Nous vous rappelons qu'une facture est en attente de paiement pour votre abonnement.</p>
            
            @php
                $joursRetard = max(0, $jours_retard);
            @endphp
            
            <div class="alert">
                <strong>Votre facture n°{{ $facture->numero_facture }} est impayée depuis {{ $joursRetard }} jour(s).</strong>
                @if($joursRetard > 30)
                    <p style="color: #dc3545; margin-top: 10px;">⚠️ Action immédiate requise - Votre accès sera bloqué sous 24h.</p>
                @endif
            </div>
            
            <div class="facture-info">
                <h3 class="fw-bold mb-2 border-bottom">📄 Détails de la facture</h3>
                <table class="info-table" cellpadding="0" cellspacing="0" border="0">
                     <tr>
                        <td>N° Facture</td>
                        <td><strong>{{ $facture->numero_facture }}</strong></td>
                    </tr>
                    <tr>
                        <td>Date d'échéance</td>
                        <td>{{ \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td>Montant dû</td>
                        <td><strong style="color: #dc3545;">{{ $montant }} {{ $devise }}</strong></td>
                    </tr>
                    @if($joursRetard > 0)
                    <tr style="background-color: #fff3cd;">
                        <td>Retard de paiement</td>
                        <td><strong class="text-warning">{{ $joursRetard }} jour(s)</strong></td>
                    </tr>
                    @endif
                </table>
            </div>
            
            @if($joursRetard > 15)
                <div class="warning-box">
                    <strong>⚠️ Attention :</strong> Si vous ne régularisez pas votre situation rapidement, votre accès à la plateforme pourrait être suspendu.
                </div>
            @endif
            
            <div class="btn-group">
                <a href="{{ $dashboard_url }}" class="btn btn-success" style="background-color: #28a745; color: white; text-decoration: none;">
                    💳 Payer maintenant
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
                @if($plateforme->adresse)
                    <p style="margin: 5px 0;">
                        <strong>Adresse :</strong> {{ $plateforme->adresse }}
                        {{ $plateforme->ville ? ', ' . $plateforme->ville : '' }}
                        {{ $plateforme->pays ? ', ' . $plateforme->pays : '' }}
                    </p>
                @endif
            </div>
            
            @if($plateforme->facebook_url || $plateforme->twitter_url || $plateforme->linkedin_url || $plateforme->whatsapp_url)
            <div class="social-links">
                <p style="margin-bottom: 10px; color: #6c757d;">Suivez-nous sur les réseaux sociaux</p>
                @if($plateforme->facebook_url)
                    <a href="{{ $plateforme->facebook_url }}" style="text-decoration: none; color: #3b5998;">f</a>
                @endif
                @if($plateforme->twitter_url)
                    <a href="{{ $plateforme->twitter_url }}" style="text-decoration: none; color: #1da1f2;">𝕏</a>
                @endif
                @if($plateforme->linkedin_url)
                    <a href="{{ $plateforme->linkedin_url }}" style="text-decoration: none; color: #0077b5;">in</a>
                @endif
                @if($plateforme->whatsapp_url)
                    <a href="{{ $plateforme->whatsapp_url }}" style="text-decoration: none; color: #25d366;">💬</a>
                @endif
            </div>
            @endif
            
            <p style="font-size: 12px; color: #6c757d; margin-top: 15px;">
                <strong>💡 Information :</strong> Après paiement, votre abonnement sera automatiquement prolongé.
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