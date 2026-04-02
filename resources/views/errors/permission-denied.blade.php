{{-- resources/views/errors/permission-denied.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès refusé - SchoolApp RDC</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .fallback-container {
            max-width: 500px;
            text-align: center;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <script>
        $(document).ready(function() {
            // Formater les descriptions pour l'affichage
            const descriptions = @json($permission_descriptions);
            const permissionNames = @json($permission_names);
            
            let descriptionHtml = '';
            
            if (descriptions.length === 1) {
                descriptionHtml = `
                    <div class="alert alert-light bg-light p-3 mb-3 border-start border-4 border-warning">
                        <small class="text-muted d-block mb-2">
                            <i class="fas fa-key me-1"></i>
                            Accès requis :
                        </small>
                        <strong class="d-block fs-5">${descriptions[0]}</strong>
                        <code class="small text-muted mt-2 d-block">${permissionNames[0]}</code>
                    </div>
                `;
            } else {
                descriptionHtml = `
                    <div class="alert alert-light bg-light p-3 mb-3 border-start border-4 border-warning">
                        <small class="text-muted d-block mb-2">
                            <i class="fas fa-key me-1"></i>
                            Accès requis (l'un de ces droits) :
                        </small>
                        <ul class="list-unstyled mb-0">
                `;
                
                descriptions.forEach((desc, index) => {
                    descriptionHtml += `
                        <li class="mb-2 pb-2 border-bottom border-light">
                            <strong>${desc}</strong>
                            <br>
                            <small class="text-muted">${permissionNames[index]}</small>
                        </li>
                    `;
                });
                
                descriptionHtml += `
                        </ul>
                    </div>
                `;
            }

            Swal.fire({
                icon: 'error',
                title: '⛔ Accès refusé',
                html: `
                    <div class="text-start">
                        <p class="mb-3">Vous n'avez pas les droits nécessaires pour accéder à cette page.</p>
                        
                        ${descriptionHtml}
                        
                        <p class="text-muted small mb-0 mt-3">
                            <i class="fas fa-envelope me-1"></i>
                            Contactez votre administrateur pour obtenir ces droits.
                        </p>
                    </div>
                `,
                showConfirmButton: true,
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonText: '<i class="fas fa-home me-2"></i>Accueil',
                confirmButtonColor: '#3454d1',
                cancelButtonText: '<i class="fas fa-sync-alt me-2"></i>Rafraîchir',
                cancelButtonColor: '#6c757d',
                denyButtonText: '<i class="fas fa-times me-2"></i>Rester ici',
                denyButtonColor: '#dc3545',
                allowOutsideClick: false,
                allowEscapeKey: false,
                backdrop: true,
                customClass: {
                    popup: 'rounded-4 shadow-lg',
                    confirmButton: 'px-4 py-2',
                    cancelButton: 'px-4 py-2',
                    denyButton: 'px-4 py-2'
                },
                didOpen: () => {
                    document.body.style.backdropFilter = 'blur(8px)';
                    document.body.style.backgroundColor = 'rgba(0,0,0,0.5)';
                },
                willClose: () => {
                    document.body.style.backdropFilter = '';
                    document.body.style.backgroundColor = '';
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ route("accueil.index") }}';
                } else if (result.isDenied) {
                    console.log('Utilisateur a choisi de rester');
                    document.body.style.backdropFilter = '';
                    document.body.style.backgroundColor = '#f8f9fa';
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    window.location.reload();
                }
            });
        });
    </script>

    <!-- Fallback si SweetAlert ne se charge pas -->
    <noscript>
        <div class="fallback-container">
            <h3 class="text-danger mb-3">⛔ Accès refusé</h3>
            <p>Vous n'avez pas les droits nécessaires pour accéder à cette page.</p>
            
            <div class="alert alert-light bg-light text-start">
                <small>Accès requis :</small>
                @foreach($permission_descriptions as $index => $desc)
                    <div class="mb-2">
                        <strong>{{ $desc }}</strong><br>
                        <small class="text-muted">{{ $permission_names[$index] }}</small>
                    </div>
                @endforeach
            </div>
            
            <div class="d-flex gap-2 justify-content-center mt-4">
                <a href="{{ route('accueil.index') }}" class="btn btn-primary">
                    <i class="fas fa-home me-2"></i>Accueil
                </a>
                <button onclick="window.location.reload()" class="btn btn-secondary">
                    <i class="fas fa-sync-alt me-2"></i>Rafraîchir
                </button>
            </div>
        </div>
    </noscript>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>