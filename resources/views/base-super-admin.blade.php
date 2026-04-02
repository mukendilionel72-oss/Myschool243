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
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
        /* Style pour les notifications */
        .notifications-item {
            display: flex;
            padding: 12px 16px;
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.2s;
            cursor: pointer;
        }
        .notifications-item:hover {
            background-color: #f8f9fa;
        }
        .notifications-item.bg-light {
            background-color: #f0f7ff;
        }
        .avatar-text {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            flex-shrink: 0;
        }
        #notif-dropdown {
            min-width: 320px;
            max-width: 400px;
            padding: 0;
            margin-top: 10px;
            border: 1px solid rgba(0,0,0,0.15);
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .notifications-head {
            padding: 12px 16px;
            border-bottom: 1px solid #f0f0f0;
            background-color: #f8f9fa;
            border-radius: 8px 8px 0 0;
        }
        .notifications-footer {
            padding: 10px 16px;
            border-top: 1px solid #f0f0f0;
            background-color: #f8f9fa;
            border-radius: 0 0 8px 8px;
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

    @include('Home/Home-page/super-admin/nav-super-admin/Header-page')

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

    <!-- SOLUTION DÉFINITIVE POUR LES ERREURS APEXCHARTS -->
    <script>
        (function() {
            'use strict';
            
            // 1. Désactiver complètement les warnings ApexCharts
            window.Apex = {
                warnings: false
            };
            
            // 2. Sauvegarder l'original ApexCharts
            const originalApexCharts = window.ApexCharts;
            
            // 3. Vérifier si on est sur une page élève
            const isElevePage = function() {
                return window.location.pathname.includes('eleve') || 
                       document.querySelector('.eleve-dashboard') !== null ||
                       document.querySelector('[data-eleve-page]') !== null;
            };
            
            // 4. Remplacer ApexCharts par une version sécurisée
            window.ApexCharts = function(element, options) {
                // Si c'est une page élève, retourner un objet factice
                if (isElevePage()) {
                    return {
                        render: function() { 
                            return Promise.resolve(); 
                        },
                        updateOptions: function() { 
                            return Promise.resolve(); 
                        },
                        updateSeries: function() { 
                            return Promise.resolve(); 
                        },
                        appendData: function() { 
                            return Promise.resolve(); 
                        },
                        destroy: function() {},
                        exec: function() { 
                            return Promise.resolve(); 
                        }
                    };
                }
                
                // Pour les autres pages, utiliser le vrai ApexCharts
                if (!element || !document.body.contains(element)) {
                    console.warn('ApexCharts: Élément non trouvé, création annulée');
                    return {
                        render: function() { return Promise.resolve(); },
                        destroy: function() {}
                    };
                }
                
                return new originalApexCharts(element, options);
            };
            
            // 5. Copier les propriétés statiques
            if (originalApexCharts) {
                Object.keys(originalApexCharts).forEach(key => {
                    window.ApexCharts[key] = originalApexCharts[key];
                });
            }
            
            // 6. Intercepter et bloquer toutes les erreurs ApexCharts
            window.addEventListener('error', function(e) {
                if (e.message && (
                    e.message.includes('ApexCharts') || 
                    e.message.includes('Element not found') ||
                    e.message.includes('chart')
                )) {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }
            }, true);
            
            // 7. Redéfinir console.error pour filtrer les erreurs ApexCharts
            const originalConsoleError = console.error;
            console.error = function(...args) {
                const errorMsg = args[0] || '';
                if (typeof errorMsg === 'string' && (
                    errorMsg.includes('ApexCharts') || 
                    errorMsg.includes('Element not found') ||
                    errorMsg.includes('chart')
                )) {
                    return; // Ignorer silencieusement
                }
                originalConsoleError.apply(console, args);
            };
            
            // 8. Redéfinir console.warn pour filtrer les warnings ApexCharts
            const originalConsoleWarn = console.warn;
            console.warn = function(...args) {
                const warnMsg = args[0] || '';
                if (typeof warnMsg === 'string' && (
                    warnMsg.includes('ApexCharts') || 
                    warnMsg.includes('chart')
                )) {
                    return; // Ignorer silencieusement
                }
                originalConsoleWarn.apply(console, args);
            };
            
            // 9. Désactiver tous les scripts de dashboard sur la page élève
            if (isElevePage()) {
                // Empêcher le chargement du script dashboard-init
                const originalAppendChild = document.head.appendChild;
                document.head.appendChild = function(node) {
                    if (node.tagName === 'SCRIPT' && 
                        node.src && 
                        node.src.includes('dashboard-init')) {
                        console.log('🚫 Script dashboard bloqué sur page élève');
                        return node;
                    }
                    return originalAppendChild.call(this, node);
                };
                
                // Supprimer tous les éléments de graphique
                setTimeout(function() {
                    const chartElements = document.querySelectorAll('[id*="chart"]');
                    chartElements.forEach(el => {
                        if (!el.classList.contains('keep-chart')) {
                            el.style.display = 'none';
                        }
                    });
                }, 100);
            }
            
            console.log('✅ Protection ApexCharts activée');
        })();
    </script>

    <!-- Chargement sécurisé - NE CHARGER QUE SUR LES PAGES ADMIN -->
    <script>
        (function() {
            try {
                // Ne charger dashboard-init que sur les pages admin
                const isAdminPage = window.location.pathname.includes('admin') || 
                                   window.location.pathname.includes('administration');
                
                if (isAdminPage) {
                    const script = document.createElement('script');
                    script.src = "{{ asset('assets/js/dashboard-init.min.js') }}";
                    script.onerror = function() {
                        console.log('Dashboard script non disponible');
                    };
                    document.body.appendChild(script);
                }
            } catch (error) {
                console.log('Erreur de chargement ignorée');
            }
        })();
    </script>
    <!--! END: Apps Init !-->
    
    <!--! BEGIN: Theme Customizer  !-->
    <script src="{{ asset('assets/js/theme-customizer-init.min.js') }}"></script>
    <!--! END: Theme Customizer !-->
    
    <!-- BEGIN: Global Functions -->
    <script>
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
                        if (targetElement) {
                            targetElement.classList.add('show', 'active');
                        }
                    }
                }
            }
        }
        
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
        
        function goToParentTab() {
            navigateToTab('parent-tab');
        }
        
        // ===== INITIALISATION GLOBALE =====
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Application SchoolApp RDC initialisée');
            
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