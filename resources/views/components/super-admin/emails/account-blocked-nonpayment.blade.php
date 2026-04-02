<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Compte bloqué - {{ config('app.name') }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; }
        .header { background: #dc3545; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; }
        .alert { background: #f8d7da; border-left: 4px solid #dc3545; padding: 15px; margin: 20px 0; }
        .btn { background: #28a745; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; display: inline-block; }
        .btn-primary { background: #3454d1; }
        .footer { background: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #6c757d; }
        .btn-group { margin: 20px 0; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔒 Compte bloqué</h1>
        </div>
        <div class="content">
            <h2>Bonjour {{ $etablissement->nom }},</h2>
            <div class="alert">
                <strong>Votre compte a été bloqué le {{ $date_blocage }} en raison d'un non-paiement prolongé.</strong>
                <p style="margin-top: 10px;">L'accès à la plateforme a été suspendu.</p>
            </div>
            <p>Pour réactiver votre compte :</p>
            <ul>
                <li>Régularisez vos factures impayées</li>
                <li>Effectuez le paiement en ligne</li>
                <li>Contactez notre service commercial</li>
            </ul>
            
            <div class="btn-group">
                {{-- ✅ REDIRECTION VERS LA PAGE DE PAIEMENT (vue index) --}}
                <a href="{{ route('admin.paiement-abonnement.index', $souscription->id) }}" class="btn btn-primary">
                    💳 Payer mon abonnement
                </a>
                <br>
                <a href="{{ route('admin.paiement-abonnement.historique') }}" class="btn" style="background: #6c757d; margin-top: 10px;">
                    📜 Voir historique des paiements
                </a>
            </div>
            
            <p>Email de support : <a href="mailto:{{ $support_email }}">{{ $support_email }}</a></p>
            <p style="margin-top: 20px; font-size: 12px; color: #6c757d;">
                <strong>À noter :</strong> Après paiement, votre compte sera automatiquement réactivé dans les 5 minutes.
            </p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }} - Tous droits réservés
        </div>
    </div>
</body>
</html>