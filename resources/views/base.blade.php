<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta name="keyword" content="" />
    <meta name="author" content="flexilecode" />
    <meta name="user-id" content="{{ auth()->check() ? auth()->id() : '' }}">
    <meta name="language" content="{{ session('locale', 'fr') }}">
    <!--! BEGIN: Apps Title-->
    <title>@yield('title')</title>
    <!--! END:  Apps Title-->
    
    <!--! BEGIN: Favicon-->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}" />
    <!--! END: Favicon-->
    
    <!--! BEGIN: Bootstrap CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <!--! END: Bootstrap CSS-->
    
    <!--! BEGIN: Vendors CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/vendors.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/daterangepicker.min.css') }}" />
    <!--! END: Vendors CSS-->
    
    <!--! BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/theme.min.css') }}" />
    <!--! END: Custom CSS-->

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- SweetAlert2 - CHARGER AVANT LES AUTRES SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!--! BEGIN: Livewire Styles -->
    @livewireStyles
    <!--! END: Livewire Styles -->

    <!--! BEGIN: Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!--! END: Chart.js -->

    <!-- BEGIN: Additional Styles -->
    @stack('styles')
    <!-- END: Additional Styles -->

    <!-- BEGIN: Inline Styles -->
    <style>
        .hide-charts {
            display: none !important;
        }
        [data-bs-toggle="tooltip"] {
            cursor: help;
        }
        /* Style pour SweetAlert */
        .swal2-popup {
            font-size: 1rem !important;
        }
        /* Style pour les graphiques Livewire */
        canvas {
            max-width: 100%;
            height: auto;
        }
        .card {
            transition: all 0.3s ease;
        }
    </style>
    <!-- END: Inline Styles -->
</head>

<body>
    <!-- Dummy elements pour éviter l'erreur ApexCharts -->
    <div id="total-earning-chart" class="hide-charts"></div>
    <div id="earning-summary-chart" class="hide-charts"></div>
    <div id="students-ratio-chart" class="hide-charts"></div>
    <div id="online-course-chart" class="hide-charts"></div>
    <div id="overview-chart-1" class="hide-charts"></div>
    <div id="overview-chart-2" class="hide-charts"></div>
    <div id="overview-chart-3" class="hide-charts"></div>
    <div id="overview-chart-4" class="hide-charts"></div>
    <div id="activity-chart" class="hide-charts"></div>
    <div id="traffic-chart" class="hide-charts"></div>
    <div id="device-chart" class="hide-charts"></div>
    <div id="browser-chart" class="hide-charts"></div>
    <div id="revenue-chart" class="hide-charts"></div>
    <div id="balance-chart" class="hide-charts"></div>
    <div id="sales-chart" class="hide-charts"></div>
    <div id="profit-chart" class="hide-charts"></div>

    @include('Home/container/Header-page')

    @yield('content')

    <!--! BEGIN: Chart.js Plugins -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/hammerjs@2.0.8/hammer.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom@2.0.1/dist/chartjs-plugin-zoom.min.js"></script>
<!--! END: Chart.js Plugins -->

    <!-- Alpine.js pour les notifications -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!--! BEGIN: Vendors JS !-->
    <script src="{{ asset('assets/vendors/js/vendors.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/circle-progress.min.js') }}"></script>
    <!--! END: Vendors JS !-->

    <!--! BEGIN: Apps Init  !-->
    <script src="{{ asset('assets/js/common-init.min.js') }}"></script>

    <!-- Script pour désactiver les charts -->
    <script>
        (function() {
            // Prévenir les erreurs ApexCharts
            if (typeof ApexCharts !== 'undefined') {
                const originalApexCharts = window.ApexCharts;
                window.ApexCharts = function(el, options) {
                    if (!el || !document.body.contains(el)) {
                        console.warn('ApexCharts: Élément non trouvé');
                        return { render: () => Promise.resolve(), updateOptions: () => Promise.resolve(), destroy: () => {}, exec: () => Promise.resolve() };
                    }
                    return new originalApexCharts(el, options);
                };
                Object.keys(originalApexCharts).forEach(key => window.ApexCharts[key] = originalApexCharts[key]);
            }

            // Chargement conditionnel du dashboard
            try {
                const isDashboardPage = document.querySelector('.dashboard-chart') || 
                                        document.querySelector('[data-chart]') || 
                                        window.location.pathname.includes('dashboard') ||
                                        window.location.pathname.includes('home');
                
                if (isDashboardPage) {
                    const script = document.createElement('script');
                    script.src = "{{ asset('assets/js/dashboard-init.min.js') }}";
                    script.onerror = () => console.log('Dashboard script non trouvé');
                    document.body.appendChild(script);
                } else {
                    console.log('Page non-dashboard, scripts de chart non chargés');
                }
            } catch (error) {
                console.log('Erreur de chargement:', error.message);
            }
        })();
    </script>
    <!--! END: Apps Init !-->

    <!--! BEGIN: Theme Customizer  !-->
    <script src="{{ asset('assets/js/theme-customizer-init.min.js') }}"></script>
    <!--! END: Theme Customizer !-->

    <!-- ========================================== -->
    <!-- GESTION DES PERMISSIONS REFUSÉES VIA SESSION -->
    <!-- ========================================== -->
    @if(session('permission_denied'))
    <script>
        $(document).ready(function() {
            console.log('🟢 Permission refusée détectée en session');
            showPermissionDeniedModal({
                permission_names: @json(session('permission_names')),
                permission_descriptions: @json(session('permission_descriptions'))
            });
            
            // Nettoyer la session pour éviter de réafficher au rafraîchissement
            @php
                session()->forget(['permission_denied', 'permission_names', 'permission_descriptions']);
            @endphp
        });
    </script>
    @endif
    <!-- ========================================== -->

    <!-- BEGIN: Global Functions -->
    <script>
        // ===== GESTION DES IMAGES POUR ÉVITER LES ERREURS 404 =====
        document.addEventListener('DOMContentLoaded', function() {
            // Gérer toutes les images avec une image par défaut
            const images = document.querySelectorAll('img');
            images.forEach(img => {
                // Si l'image a déjà un attribut onerror, ne pas l'écraser
                if (!img.hasAttribute('onerror')) {
                    img.onerror = function() {
                        // Ne pas essayer de recharger si c'est déjà l'image par défaut
                        if (!this.src.includes('avatar-default.png')) {
                            console.log('Image non trouvée, masquage:', this.src);
                            this.style.display = 'none';
                        } else {
                            console.log('Image par défaut non trouvée');
                        }
                    };
                }
            });
        });

        // ===== FONCTIONS GLOBALES POUR INSCRIPTION MULTIPLE =====
        function handleResetParent() {
            if (typeof resetParentForm === 'function') {
                resetParentForm();
            } else {
                showAlert('Veuillez patienter, le système est en cours de chargement');
            }
        }

        function goToChildrenTab() {
            if (typeof validateParentInfo === 'function' && typeof updateParentRecap === 'function') {
                if (!validateParentInfo()) {
                    showAlert('Veuillez remplir tous les champs obligatoires du parent.');
                    return;
                }
                updateParentRecap();
                navigateToTab('children-tab');
            } else {
                showAlert('Veuillez attendre le chargement complet de la page.');
            }
        }

        function navigateToTab(tabId) {
            const tabElement = document.getElementById(tabId);
            if (tabElement) {
                if (typeof bootstrap !== 'undefined' && bootstrap.Tab) {
                    const tab = new bootstrap.Tab(tabElement);
                    tab.show();
                } else {
                    document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
                    document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('show', 'active'));
                    tabElement.classList.add('active');
                    const target = tabElement.getAttribute('data-bs-target') || tabElement.getAttribute('href');
                    if (target) {
                        const targetElement = document.querySelector(target);
                        if (targetElement) targetElement.classList.add('show', 'active');
                    }
                }
            }
        }

        function showAlert(message, type = 'warning') {
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: type, title: type === 'warning' ? 'Attention' : 'Information', text: message, timer: 2000 });
            } else {
                alert(message);
            }
        }

        function goToParentTab() {
            navigateToTab('parent-tab');
        }

        // ===== INITIALISATION =====
        document.addEventListener('DOMContentLoaded', function() {
            console.log('✅ Application SchoolApp RDC initialisée');
            
            // Initialiser les tooltips Bootstrap
            if (typeof bootstrap !== 'undefined') {
                $('[data-bs-toggle="tooltip"]').tooltip();
            }
        });
    </script>
    <!-- END: Global Functions -->

    <!-- ✅ Vérification finale jQuery -->
    <script>
        if (typeof jQuery === 'undefined') {
            console.warn('⚠️ jQuery non trouvé, chargement...');
            var script = document.createElement('script');
            script.src = 'https://code.jquery.com/jquery-3.6.0.min.js';
            script.onload = () => {
                console.log('✅ jQuery chargé');
                document.dispatchEvent(new Event('jquery:loaded'));
            };
            document.head.appendChild(script);
        } else {
            console.log('✅ jQuery déjà chargé');
            document.dispatchEvent(new Event('jquery:loaded'));
        }
    </script>

    <!-- ========================================== -->
    <!-- INTERCEPTEUR PERMISSION (AJAX) -->
    <!-- ========================================== -->
    <script>
        // ==========================================
        // INTERCEPTEUR GLOBAL POUR LES ERREURS 403
        // ==========================================
        $(document).ready(function() {
            console.log('🟢 Intercepteur de permissions activé');

            // Intercepter les réponses AJAX
            $(document).ajaxError(function(event, xhr, settings, error) {
                console.log('🔴 Erreur AJAX interceptée:', xhr.status, xhr.responseJSON);
                
                if (xhr.status === 403 && xhr.responseJSON && xhr.responseJSON.permission_denied) {
                    event.preventDefault();
                    event.stopPropagation();
                    showPermissionDeniedModal(xhr.responseJSON);
                    return false;
                }
            });

            // Intercepter les réponses Fetch
            const originalFetch = window.fetch;
            window.fetch = function() {
                return originalFetch.apply(this, arguments)
                    .then(response => {
                        if (response.status === 403) {
                            console.log('🔴 Erreur Fetch 403 interceptée');
                            return response.clone().json().then(data => {
                                if (data.permission_denied) {
                                    showPermissionDeniedModal(data);
                                    // Retourner une promesse qui ne résout pas
                                    return new Promise(() => {});
                                }
                                return response;
                            }).catch(() => response);
                        }
                        return response;
                    });
            };
        });

        // ==========================================
        // FONCTION POUR AFFICHER LE MODAL
        // ==========================================
        function showPermissionDeniedModal(data) {
            console.log('🟢 Affichage du modal de permission refusée', data);
            
            const descriptions = data.permission_descriptions || [];
            const permissionNames = data.permission_names || [];
            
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

            // Vérifier que Swal est disponible
            if (typeof Swal === 'undefined') {
                console.error('❌ SweetAlert2 non chargé!');
                alert('Accès refusé: ' + descriptions.join(', '));
                return;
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
                denyButtonText: '<i class="fas fa-times me-2"></i>Fermer',
                denyButtonColor: '#6c757d',
                allowOutsideClick: false,
                allowEscapeKey: false,
                backdrop: true,
                customClass: {
                    popup: 'rounded-4 shadow-lg',
                    confirmButton: 'px-4 py-2',
                    cancelButton: 'px-4 py-2',
                    denyButton: 'px-4 py-2'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ route("accueil.index") }}';
                } else if (result.isDenied) {
                    // Fermer le modal - ne rien faire
                    console.log('Modal fermé');
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    window.location.reload();
                }
            });
        }
    </script>

    <!--! BEGIN: Livewire Scripts -->
    @livewireScripts
    <!--! END: Livewire Scripts -->

    <!--! BEGIN: Livewire Configuration -->
    <script>
        // Configuration Livewire pour éviter les conflits avec Alpine.js
        document.addEventListener('alpine:init', () => {
            console.log('Alpine.js initialisé');
        });
        
        // S'assurer que Livewire est chargé
        window.addEventListener('load', function() {
            setTimeout(function() {
                if (typeof Livewire === 'undefined') {
                    console.warn('⚠️ Livewire non détecté, vérification...');
                } else {
                    console.log('✅ Livewire chargé avec succès');
                }
            }, 500);
        });
        
        // Gestion des événements Livewire
        document.addEventListener('livewire:init', () => {
            console.log('🎯 Livewire initialisé');
        });
        
        document.addEventListener('livewire:load', () => {
            console.log('📦 Livewire chargé');
        });
    </script>
    <!--! END: Livewire Configuration -->

    <!-- BEGIN: Page Specific Scripts -->
    @stack('scripts')
    <!-- END: Page Specific Scripts -->
</body>
</html>