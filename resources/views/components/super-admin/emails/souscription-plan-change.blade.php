<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Changement de forfait - {{ config('app.name') }}</title>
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
            background: linear-gradient(135deg, #17a2b8, #138496);
            padding: 24px;
            text-align: center;
            color: white;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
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
        .plan-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 16px;
            margin: 16px 0;
        }
        .badge-info {
            background-color: #17a2b8;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3454d1;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 16px;
        }
        .btn:hover {
            background-color: #1e3a8a;
        }
        .text-info { color: #17a2b8; }
        .text-muted { color: #6c757d; }
        .fw-bold { font-weight: 600; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 16px; }
        .mt-3 { margin-top: 16px; }
        .text-center { text-align: center; }
        .border-bottom { border-bottom: 1px solid #e9ecef; padding-bottom: 12px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px 0; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Changement de forfait</h1>
        </div>
        
        <div class="content">
            <div class="mb-3">
                <span class="badge-info">
                    🔄 Plan modifié
                </span>
            </div>
            
            <h2 class="fw-bold mb-2">Bonjour {{ $etablissement->nom }},</h2>
            <p>Votre forfait a été modifié le {{ $date_changement }}.</p>
            
            <div class="plan-card">
                <h3 class="fw-bold mb-2 border-bottom">📦 Détails du changement</h3>
                <table>
                    <tr>
                        <td class="text-muted" style="width: 40%;">Nouveau plan :</td>
                        <td class="fw-bold">{{ $nouveau_plan->nom_plan }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Prix :</td>
                        <td class="fw-bold">{{ number_format($nouveau_plan->prix_mensuel, 0, ',', ' ') }} {{ $nouveau_plan->devise->code ?? 'CDF' }}/mois</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Motif :</td>
                        <td class="fw-bold">{{ $motif }}</td>
                    </tr>
                </table>
            </div>
            
            <div class="text-center">
                {{-- ✅ URL CORRECTE - Utilisation de dashboard_url (route qui existe) --}}
                <a href="{{ $dashboard_url ?? '#' }}" class="btn">
                    👁️ Accéder à mon espace
                </a>
            </div>
            
            <p class="text-muted mt-3" style="font-size: 12px;">
                💡 Pour toute question, contactez notre support : {{ config('mail.from.address') }}
            </p>
        </div>
        
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }} - Tous droits réservés
        </div>
    </div>
</body>
</html>