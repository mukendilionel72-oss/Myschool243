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
    <!--! BEGIN: Apps Title-->
    <title>
        @yield('title')
    </title>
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
    
    <!-- BEGIN: Additional Styles -->
    @stack('styles')
    <!-- END: Additional Styles -->
    
    <!-- BEGIN: Inline Styles for Critical Functions -->
    <style>
        .hide-charts {
            display: none !important;
        }
    </style>
    <!-- END: Inline Styles for Critical Functions -->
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

    @include('Home/container/Header-page-ensignants')

    @yield('content')


     <!-- Alpine.js pour les notifications -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!--! BEGIN: Vendors JS !-->
    <script src="{{ asset('assets/vendors/js/vendors.min.js') }}"></script>
    <!-- vendors.min.js {always must need to be top} -->
    <script src="{{ asset('assets/vendors/js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/circle-progress.min.js') }}"></script>
    <!--! END: Vendors JS !-->
    
    <!--! BEGIN: Apps Init  !-->
    <script src="{{ asset('assets/js/common-init.min.js') }}"></script>
    
    <!-- Script pour désactiver les charts si l'élément n'existe pas -->
    <script>
        // Prévenir les erreurs ApexCharts
        document.addEventListener('DOMContentLoaded', function() {
            // Créer une fonction safeApexCharts pour éviter les erreurs
            if (typeof ApexCharts !== 'undefined') {
                const originalApexCharts = window.ApexCharts;
                
                window.ApexCharts = function(el, options) {
                    // Vérifier si l'élément existe
                    if (!el || !document.body.contains(el)) {
                        console.warn('ApexCharts: Élément non trouvé, création annulée');
                        return {
                            render: function() { return Promise.resolve(); },
                            updateOptions: function() { return Promise.resolve(); },
                            destroy: function() {},
                            exec: function() { return Promise.resolve(); }
                        };
                    }
                    return new originalApexCharts(el, options);
                };
                
                // Copier les propriétés statiques
                Object.keys(originalApexCharts).forEach(key => {
                    window.ApexCharts[key] = originalApexCharts[key];
                });
            }
            
            // Désactiver l'initialisation automatique des charts du dashboard
            window.dashboardCharts = [];
        });
    </script>
    
    <!-- Chargement sécurisé du dashboard-init -->
    <script>
        (function() {
            try {
                // Vérifier si on est sur une page de dashboard
                const isDashboardPage = document.querySelector('.dashboard-chart') || 
                                      document.querySelector('[data-chart]') ||
                                      window.location.pathname.includes('dashboard') ||
                                      window.location.pathname.includes('home');
                
                if (isDashboardPage) {
                    // Charger le script de dashboard seulement si nécessaire
                    const script = document.createElement('script');
                    script.src = "{{ asset('assets/js/dashboard-init.min.js') }}";
                    script.onerror = function() {
                        console.log('Dashboard script non chargé (fichier non trouvé)');
                    };
                    document.body.appendChild(script);
                } else {
                    console.log('Page non-dashboard, scripts de chart non chargés');
                }
            } catch (error) {
                console.log('Erreur lors du chargement conditionnel:', error.message);
            }
        })();
    </script>
    <!--! END: Apps Init !-->
    
    <!--! BEGIN: Theme Customizer  !-->
    <script src="{{ asset('assets/js/theme-customizer-init.min.js') }}"></script>
    <!--! END: Theme Customizer !-->
    
    <!-- BEGIN: Global Functions (doit être APRÈS tous les autres scripts) -->
    <script>
        // ===== FONCTIONS GLOBALES POUR INSCRIPTION MULTIPLE =====
        
        // Fonction intermédiaire pour réinitialiser le parent
        function handleResetParent() {
            if (typeof resetParentForm === 'function') {
                resetParentForm();
            } else {
                // Si la fonction n'est pas encore définie
                showAlert('Veuillez patienter, le système est en cours de chargement');
            }
        }
        
        // Fonction pour naviguer vers l'onglet enfants
        function goToChildrenTab() {
            // Vérifier si les fonctions nécessaires sont définies
            if (typeof validateParentInfo === 'function' && typeof updateParentRecap === 'function') {
                // Valider les informations du parent
                if (!validateParentInfo()) {
                    showAlert('Veuillez remplir tous les champs obligatoires du parent.');
                    return;
                }
                
                // Mettre à jour le récapitulatif
                updateParentRecap();
                
                // Aller à l'onglet enfants
                navigateToTab('children-tab');
            } else {
                showAlert('Veuillez attendre le chargement complet de la page.');
            }
        }
        
        // Fonction utilitaire pour naviguer entre les onglets
        function navigateToTab(tabId) {
            const tabElement = document.getElementById(tabId);
            if (tabElement) {
                // Utiliser Bootstrap si disponible
                if (typeof bootstrap !== 'undefined' && bootstrap.Tab) {
                    const tab = new bootstrap.Tab(tabElement);
                    tab.show();
                } else {
                    // Fallback manuel
                    document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
                    document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('show', 'active'));
                    
                    tabElement.classList.add('active');
                    const target = tabElement.getAttribute('data-bs-target') || tabElement.getAttribute('href');
                    if (target) {
                        const targetElement = document.querySelector(target);
                        if (targetElement) {
                            targetElement.classList.add('show', 'active');
                        }
                    }
                }
            }
        }
        
        // Fonction utilitaire pour afficher des alertes
        function showAlert(message, type = 'warning') {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: type,
                    title: type === 'warning' ? 'Attention' : 'Information',
                    text: message,
                    timer: 2000
                });
            } else {
                alert(message);
            }
        }
        
        // Fonction pour retourner à l'onglet parent
        function goToParentTab() {
            navigateToTab('parent-tab');
        }
        
        // ===== INITIALISATION GLOBALE =====
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Application SchoolApp RDC initialisée');
            
            // Prévenir les erreurs de ressources manquantes
            const images = document.querySelectorAll('img');
            images.forEach(img => {
                img.onerror = function() {
                    console.log('Image non trouvée:', this.src);
                    this.style.display = 'none';
                };
            });
        });
    </script>
    <!-- END: Global Functions -->
    
    <!-- BEGIN: Page Specific Scripts -->
    @stack('scripts')
    <!-- END: Page Specific Scripts -->
</body>

</html>