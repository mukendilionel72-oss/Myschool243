<!--! ================================================================ !-->
<!--! [Start] Header Élève avec Notifications TEMPS RÉEL ET LOGS DÉTAILLÉS !-->
<!--! ================================================================ !-->
<header class="nxl-header">
    <div class="header-wrapper">
        <!--! [Start] Header Left !-->
        <div class="header-left d-flex align-items-center gap-4">
            <a href="javascript:void(0);" class="nxl-head-mobile-toggler" id="mobile-collapse">
                <div class="hamburger hamburger--arrowturn">
                    <div class="hamburger-box">
                        <div class="hamburger-inner"></div>
                    </div>
                </div>
            </a>
            <div class="nxl-navigation-toggle">
                <a href="javascript:void(0);" id="menu-mini-button">
                    <i class="feather-align-left"></i>
                </a>
                <a href="javascript:void(0);" id="menu-expend-button" style="display: none">
                    <i class="feather-arrow-right"></i>
                </a>
            </div>
        </div>
        <!--! [End] Header Left !-->

        <!--! [Start] Header Right !-->
        <div class="header-right ms-auto">
            <div class="d-flex align-items-center">
                <!-- USER DROPDOWN -->
                <div class="dropdown nxl-h-item">
                    <a href="javascript:void(0);" class="nxl-head-link me-0" data-bs-toggle="dropdown">
                        @php
                            $user = Auth::user();
                            $initials = strtoupper(substr($user->username ?? 'U', 0, 2));
                        @endphp
                        <div class="avatar-text bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px; font-weight: bold;">
                            {{ $initials }}
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a href="{{ route('dashboard.eleve.profil') }}" class="dropdown-item">
                            <i class="feather-user"></i> Mon profil
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('logout') }}" class="dropdown-item text-danger"
                            onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                            <i class="feather-log-out"></i> Déconnexion
                        </a>
                        <form id="logout-form-header" action="{{ route('logout') }}" method="POST"
                            style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>

                <!-- ========== NOTIFICATIONS AVEC LOGS DÉTAILLÉS ========== -->
                <div class="dropdown nxl-h-item">
                    <a class="nxl-head-link me-3" href="javascript:void(0);" onclick="toggleNotifDropdown()"
                        role="button">
                        <i class="feather-bell"></i>
                        <span class="badge bg-danger nxl-h-badge" id="notif-counter">0</span>
                    </a>

                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-notifications-menu"
                        id="notif-dropdown" style="display: none;">

                        <div class="d-flex justify-content-between align-items-center notifications-head">
                            <h6 class="fw-bold text-dark mb-0">Notifications</h6>
                            <a href="javascript:void(0);" onclick="markAllNotifRead()"
                                class="fs-11 text-success text-end ms-auto">
                                <i class="feather-check"></i> <span>Marquer tout comme lus</span>
                            </a>
                        </div>

                        <div id="notif-list">
                            <div class="text-center py-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                                <p class="text-muted mt-2">Chargement...</p>
                            </div>
                        </div>

                        <div class="text-center notifications-footer">
                            <a href="{{ route('accueil.notifications') }}" class="fs-13 fw-semibold text-dark">
                                Toutes les notification
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Search -->
                <div class="dropdown nxl-h-item nxl-header-search">
                    <a href="javascript:void(0);" class="nxl-head-link me-0" data-bs-toggle="dropdown">
                        <i class="feather-search"></i>
                    </a>
                </div>
            </div>
        </div>
        <!--! [End] Header Right !-->
    </div>
</header>

<audio id="notification-ding" preload="auto" style="display: none;">
    <source src="{{ asset('sounds/ding.mp3') }}" type="audio/mpeg">
</audio>

<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="user-id" content="{{ auth()->id() }}">

<script>
    // ============================================
    // SCRIPT COMPLET DE DIAGNOSTIC NOTIFICATIONS
    // ============================================
    console.log('%c🔍 DÉBUT DU DIAGNOSTIC NOTIFICATIONS', 'color: blue; font-size: 16px; font-weight: bold');
    console.log('');

    // 1. VÉRIFICATION DES META TAGS
    console.log('%c1️⃣ VÉRIFICATION DES META TAGS', 'color: orange; font-weight: bold');
    const userId = document.querySelector('meta[name="user-id"]')?.content;
    const csrfMeta = document.querySelector('meta[name="csrf-token"]')?.content;
    console.log('User ID:', userId || '❌ NON TROUVÉ');
    console.log('CSRF Token:', csrfMeta ? '✅ PRÉSENT' : '❌ ABSENT');

    // 2. LISTE DE TOUS LES IDs DANS LA PAGE
    console.log('%c2️⃣ LISTE DES IDs DISPONIBLES', 'color: orange; font-weight: bold');
    const allIds = [];
    document.querySelectorAll('[id]').forEach(el => {
        allIds.push(el.id);
        console.log(`- #${el.id}`);
    });
    console.log('IDs trouvés:', allIds);

    // 3. VÉRIFICATION DES ÉLÉMENTS NÉCESSAIRES
    console.log('%c3️⃣ VÉRIFICATION DES ÉLÉMENTS', 'color: orange; font-weight: bold');
    const elements = {
        dropdown: document.getElementById('notif-dropdown'),
        counter: document.getElementById('notif-counter'),
        list: document.getElementById('notif-list'),
        audio: document.getElementById('notification-ding'),
        bell: document.querySelector('.feather-bell')
    };

    for (const [name, el] of Object.entries(elements)) {
        console.log(`${name}:`, el ? '✅ TROUVÉ' : '❌ MANQUANT');
    }

    // 4. VÉRIFICATION DES FONCTIONS
    console.log('%c4️⃣ VÉRIFICATION DES FONCTIONS', 'color: orange; font-weight: bold');
    const functions = ['loadNotifications', 'toggleNotifDropdown', 'markNotifRead', 'markAllNotifRead'];
    functions.forEach(fn => {
        console.log(`${fn}:`, typeof window[fn] === 'function' ? '✅ DISPONIBLE' : '❌ INDISPONIBLE');
    });

    // 5. TEST DIRECT DE L'API
    console.log('%c5️⃣ TEST DE L\'API', 'color: orange; font-weight: bold');
    fetch('/accueil/api/notifications/dropdown', {
            headers: {
                'X-CSRF-TOKEN': csrfMeta || '',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(res => {
            console.log('Status:', res.status, res.statusText);
            console.log('Headers:', {
                'content-type': res.headers.get('content-type'),
                'content-length': res.headers.get('content-length')
            });
            return res.json();
        })
        .then(data => {
            console.log('✅ Données reçues:', data);
            if (data.notifications && data.notifications.length > 0) {
                console.log(`🎉 ${data.notifications.length} notification(s) trouvée(s) !`);
                data.notifications.forEach((n, i) => {
                    console.log(
                        `   ${i+1}. [${n.color}] ${n.icon} ${n.title}: ${n.message?.substring(0, 50)}`);
                });
            } else {
                console.log('📭 Aucune notification dans la réponse');
            }
            console.log('📊 Non lues:', data.unread_count);
        })
        .catch(err => {
            console.error('❌ Erreur API:', err);
        });

    // 6. SOLUTION SI ÉLÉMENTS MANQUANTS
    console.log('%c6️⃣ CORRECTIONS SI NÉCESSAIRE', 'color: orange; font-weight: bold');

    // Ajouter CSRF token si manquant
    if (!csrfMeta) {
        console.log('⚠️ Ajout du CSRF token...');
        const token = document.querySelector('input[name="_token"]')?.value;
        if (token) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = token;
            document.head.appendChild(meta);
            console.log('✅ CSRF token ajouté');
        } else {
            console.log('❌ Impossible de trouver le token');
        }
    }

    // Créer les éléments manquants si nécessaire
    if (!elements.dropdown) {
        console.log('⚠️ Création du dropdown...');
        const dropdown = document.createElement('div');
        dropdown.id = 'notif-dropdown';
        dropdown.className = 'dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-notifications-menu';
        dropdown.style.display = 'none';
        dropdown.innerHTML = `
        <div class="d-flex justify-content-between align-items-center notifications-head">
            <h6 class="fw-bold text-dark mb-0">Notifications</h6>
            <a href="javascript:void(0);" onclick="markAllNotifRead()" class="fs-11 text-success text-end ms-auto">
                <i class="feather-check"></i> <span>Marquer tout comme lu</span>
            </a>
        </div>
        <div id="notif-list">
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="text-muted mt-2">Chargement...</p>
            </div>
        </div>
        <div class="text-center notifications-footer">
            <a href="/accueil/notifications" class="fs-13 fw-semibold text-dark">Toutes les notifications</a>
        </div>
    `;
        document.querySelector('.nxl-h-item')?.appendChild(dropdown);
        console.log('✅ Dropdown créé');
    }

    if (!elements.counter) {
        console.log('⚠️ Création du compteur...');
        const badge = document.createElement('span');
        badge.id = 'notif-counter';
        badge.className = 'badge bg-danger nxl-h-badge';
        badge.textContent = '0';
        document.querySelector('.feather-bell')?.parentElement?.appendChild(badge);
        console.log('✅ Compteur créé');
    }

    if (!elements.list) {
        console.log('⚠️ Création de la liste...');
        const listDiv = document.createElement('div');
        listDiv.id = 'notif-list';
        listDiv.innerHTML =
            '<div class="text-center py-4"><i class="feather-bell-off fs-1 text-muted mb-2"></i><p class="text-muted">Aucunes notification</p></div>';
        document.getElementById('notif-dropdown')?.appendChild(listDiv);
        console.log('✅ Liste créée');
    }

    if (!elements.audio) {
        console.log('⚠️ Création de l\'audio...');
        const audio = document.createElement('audio');
        audio.id = 'notification-ding';
        audio.preload = 'auto';
        audio.style.display = 'none';
        audio.innerHTML = '<source src="/sounds/ding.mp3" type="audio/mpeg">';
        document.body.appendChild(audio);
        console.log('✅ Audio créé');
    }

    console.log('');
    console.log('%c✅ DIAGNOSTIC TERMINÉ', 'color: green; font-size: 14px; font-weight: bold');
    console.log('📝 Vérifiez les résultats ci-dessus pour identifier le problème.');
</script>

<style>
    .notifications-item {
        display: flex;
        padding: 12px 16px;
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.2s;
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

    .bg-primary {
        background-color: #3454d1 !important;
    }

    .bg-success {
        background-color: #28a745 !important;
    }

    .bg-info {
        background-color: #17a2b8 !important;
    }

    .bg-danger {
        background-color: #dc3545 !important;
    }

    .bg-warning {
        background-color: #ffc107 !important;
    }

    .badge.bg-danger {
        background-color: #dc3545 !important;
        color: white;
        padding: 3px 6px;
        border-radius: 10px;
        font-size: 11px;
        margin-left: 5px;
    }

    .feather-bell {
        transition: transform 0.2s ease;
    }
</style>
<!--! ================================================================ !-->
<!--! [End] Header !-->
<!--! ================================================================ !-->
