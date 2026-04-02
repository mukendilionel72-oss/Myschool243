<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre facture - {{ config('app.name') }}</title>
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
            background: linear-gradient(135deg, #3454d1, #1e3a8a);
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
        .facture-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 16px;
            margin: 16px 0;
        }
        .badge-primary {
            background-color: #3454d1;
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
        .btn-success {
            background-color: #28a745;
        }
        .btn-success:hover {
            background-color: #1e7e34;
        }
        .btn:hover {
            background-color: #1e3a8a;
        }
        .text-primary { color: #3454d1; }
        .text-muted { color: #6c757d; }
        .fw-bold { font-weight: 600; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 16px; }
        .mt-3 { margin-top: 16px; }
        .text-center { text-align: center; }
        .border-bottom { border-bottom: 1px solid #e9ecef; padding-bottom: 12px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px 0; }
        .btn-group { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Votre facture</h1>
            <p>{{ config('app.name') }}</p>
        </div>
        
        <div class="content">
            <div class="mb-3">
                <span class="badge-primary">
                    📄 Facture #{{ $facture->numero_facture }}
                </span>
            </div>
            
            <h2 class="fw-bold mb-2">Bonjour {{ $etablissement->nom }},</h2>
            <p>Veuillez trouver ci-dessous le récapitulatif de votre facture.</p>
            
            <div class="facture-card">
                <h3 class="fw-bold mb-2 border-bottom">📊 Détails de la facture</h3>
                <table>
                    <tr>
                        <td class="text-muted" style="width: 40%;">N° Facture :</td>
                        <td class="fw-bold">{{ $facture->numero_facture }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Date d'émission :</td>
                        <td>{{ $facture->date_facture->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Date d'échéance :</td>
                        <td>{{ $facture->date_echeance->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Période :</td>
                        <td>{{ $facture->periode_debut->format('d/m/Y') }} - {{ $facture->periode_fin->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Montant :</td>
                        <td class="fw-bold text-primary">{{ number_format($facture->montant_ttc, 0, ',', ' ') }} {{ $devise }}</td>
                    </tr>
                </table>
            </div>
            
            <div class="text-center btn-group">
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