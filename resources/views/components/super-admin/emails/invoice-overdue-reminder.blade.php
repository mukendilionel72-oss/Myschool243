{{-- resources/views/components/super-admin/emails/invoice-overdue-reminder.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rappel de paiement - {{ config('app.name') }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; }
        .header { background: #dc3545; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; }
        .alert { background: #f8d7da; border-left: 4px solid #dc3545; padding: 15px; margin: 20px 0; }
        .btn { background: #28a745; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; display: inline-block; }
        .btn-primary { background: #3454d1; }
        .footer { background: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #6c757d; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        td { padding: 8px; border-bottom: 1px solid #e9ecef; }
        .btn-group { margin: 20px 0; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚠️ Rappel de paiement</h1>
        </div>
        <div class="content">
            <h2>Bonjour {{ $etablissement->nom }},</h2>
            <div class="alert">
                <strong>Votre facture n°{{ $facture->numero_facture }} est impayée depuis {{ $jours_retard }} jour(s).</strong>
                @if($jours_retard > 30)
                    <p style="color: #dc3545; margin-top: 10px;">⚠️ Action immédiate requise - Votre accès sera bloqué sous 24h.</p>
                @endif
            </div>
            
            <table>
                <tr style="background: #f8f9fa;">
                    <td style="padding: 12px;"><strong>Facture N°</strong></td>
                    <td style="padding: 12px;">{{ $facture->numero_facture }}</td>
                </tr>
                <tr>
                    <td style="padding: 12px;"><strong>Date d'échéance</strong></td>
                    <td style="padding: 12px;">{{ $date_echeance }}</td>
                </tr>
                <tr style="background: #f8f9fa;">
                    <td style="padding: 12px;"><strong>Montant dû</strong></td>
                    <td style="padding: 12px;"><strong style="color: #dc3545;">{{ $montant }} {{ $devise }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 12px;"><strong>Retard</strong></td>
                    <td style="padding: 12px;">{{ $jours_retard }} jour(s)</td>
                </tr>
            </table>
            
            <div class="btn-group">
                {{-- ✅ REDIRECTION VERS LA PAGE DE PAIEMENT (vue index) --}}
                <a href="{{ route('admin.paiement-abonnement.index', $souscription->id) }}" class="btn btn-primary">
                    💳 Payer maintenant
                </a>
                <br>
                <a href="{{ route('admin.paiement-abonnement.historique') }}" class="btn" style="background: #6c757d; margin-top: 10px;">
                    📜 Voir historique des paiements
                </a>
            </div>
            
            <p style="margin-top: 20px;">
                Email de support : <a href="mailto:{{ $support_email }}">{{ $support_email }}</a>
            </p>
            <p style="font-size: 12px; color: #6c757d; margin-top: 15px;">
                <strong>💡 Information :</strong> Après paiement, votre abonnement sera automatiquement prolongé.
            </p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }} - Tous droits réservés
        </div>
    </div>
</body>
</html>