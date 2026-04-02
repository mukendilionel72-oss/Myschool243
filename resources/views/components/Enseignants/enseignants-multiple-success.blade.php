{{-- resources/views/components/Enseignants/enseignants-multiple-success.blade.php --}}
@extends('base')

@section('title', 'Inscription multiple réussie - SchoolApp RDC')

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .success-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: #10b981;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 20px;
        }
        .success-title {
            font-size: 28px;
            font-weight: 700;
            color: #10b981;
            margin-bottom: 10px;
            text-align: center;
        }
        .success-subtitle {
            text-align: center;
            color: #6b7280;
            margin-bottom: 30px;
        }
        .summary-card {
            background: #f8fafc;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .enseignant-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        .enseignant-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-color: #3454d1;
        }
        .credential-badge {
            background: #f3f4f6;
            padding: 5px 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 12px;
        }
        .btn-primary {
            background: #3454d1;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-success {
            background: #10b981;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
    </style>
@endsection

@section('content')
<div class="success-container">
    <div class="success-icon">
        <i class="fas fa-check"></i>
    </div>
    
    <h1 class="success-title">Inscription réussie !</h1>
    <p class="success-subtitle">{{ count($enseignants) }} enseignant(s) ont été inscrits avec succès</p>
    
    <div class="summary-card">
        <h5 class="mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Résumé de l'opération</h5>
        <div class="row">
            <div class="col-md-6">
                <p class="mb-1"><strong>Total enseignants :</strong> {{ count($enseignants) }}</p>
                <p class="mb-1"><strong>Date :</strong> {{ now()->format('d/m/Y H:i') }}</p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><strong>Mot de passe par défaut :</strong> <code>{{ $defaultPassword }}</code></p>
                <p class="mb-0 text-warning"><i class="fas fa-exclamation-triangle me-1"></i>À changer à la première connexion</p>
            </div>
        </div>
    </div>
    
    <h5 class="mb-3"><i class="fas fa-list me-2 text-success"></i>Liste des enseignants inscrits</h5>
    
    @foreach($enseignants as $enseignant)
    <div class="enseignant-card">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h6 class="mb-1">{{ $enseignant['nom'] }}</h6>
                <small class="text-muted">Matricule: <strong>{{ $enseignant['matricule'] }}</strong></small>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-column align-items-md-end">
                    <span class="credential-badge mb-1">
                        <i class="fas fa-user me-1"></i> {{ $enseignant['username'] }}
                    </span>
                    <span class="credential-badge">
                        <i class="fas fa-lock me-1"></i> {{ $defaultPassword }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    
    <div class="d-flex justify-content-between mt-4 pt-3 border-top">
        <a href="{{ route('admin.enseignants.index') }}" class="btn btn-primary">
            <i class="fas fa-list me-2"></i>Liste des enseignants
        </a>
        <a href="{{ route('admin.enseignants.create-multiple') }}" class="btn btn-success">
            <i class="fas fa-plus me-2"></i>Nouvelle inscription multiple
        </a>
    </div>
</div>
@endsection