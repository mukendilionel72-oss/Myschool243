<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vos identifiants - SchoolApp RDC</title>
    <style>
        /* Styles inline pour la compatibilité email */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: #3454d1;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 30px;
        }
        .credentials-box {
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }
        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #3454d1;
            padding: 15px;
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #3454d1;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 10px 0;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            background: #e9ecef;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0; font-size: 24px;">SchoolApp RDC</h1>
            <p style="margin: 5px 0 0 0; opacity: 0.9;">Vos identifiants de connexion</p>
        </div>
        
        <div class="content">
            <h2>Bonjour {{ $parent->nom ?? 'Cher parent' }},</h2>
            
            <p>Votre inscription et celle de votre enfant ont été traitées avec succès.</p>
            <p>Voici vos identifiants de connexion :</p>
            
            <div class="credentials-box">
                <h3 style="color: #3454d1; margin-top: 0;">
                    <i class="fas fa-user"></i> Parent
                </h3>
                <p><strong>Nom d'utilisateur :</strong> {{ $parent_user->username ?? 'N/A' }}</p>
                <p><strong>Mot de passe temporaire :</strong> {{ $default_password ?? '123456' }}</p>
                
                @if(isset($eleve_user))
                <h3 style="color: #3454d1; margin-top: 20px;">
                    <i class="fas fa-user-graduate"></i> Élève
                </h3>
                <p><strong>Nom d'utilisateur :</strong> {{ $eleve_user->username ?? 'N/A' }}</p>
                <p><strong>Mot de passe temporaire :</strong> {{ $default_password ?? '123456' }}</p>
                @endif
            </div>
            
            <div class="info-box">
                <p><strong>⚠️ Important :</strong> Pour des raisons de sécurité, veuillez changer votre mot de passe à votre première connexion.</p>
            </div>
            
            <a href="{{ url('/login') }}" class="btn">Accéder à la plateforme</a>
            
            <p><strong>Informations de contact :</strong></p>
            <ul>
                <li>Plateforme : {{ config('app.url') }}</li>
                <li>Email : {{ config('app.contact_email', 'contact@ecole-rdc.com') }}</li>
                <li>Téléphone : {{ config('app.contact_phone', '+243 XX XXX XXXX') }}</li>
            </ul>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} SchoolApp RDC. Tous droits réservés.</p>
            <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
        </div>
    </div>
</body>
</html>