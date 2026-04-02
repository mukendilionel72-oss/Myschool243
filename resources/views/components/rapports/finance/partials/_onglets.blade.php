<!-- Navigation par onglets -->
<ul class="nav nav-tabs mb-4" id="financeTab" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ $activeTab == 'dashboard' ? 'active' : '' }}" 
           id="dashboard-tab" 
           data-bs-toggle="tab" 
           href="#dashboard" 
           role="tab"
           aria-controls="dashboard" 
           aria-selected="{{ $activeTab == 'dashboard' ? 'true' : 'false' }}">
            <i class="feather-home"></i>
            Tableau de bord
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ $activeTab == 'paiements' ? 'active' : '' }}" 
           id="paiements-tab" 
           data-bs-toggle="tab" 
           href="#paiements" 
           role="tab"
           aria-controls="paiements" 
           aria-selected="{{ $activeTab == 'paiements' ? 'true' : 'false' }}">
            <i class="feather-dollar-sign"></i>
            Paiements
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ $activeTab == 'frais' ? 'active' : '' }}" 
           id="frais-tab" 
           data-bs-toggle="tab" 
           href="#frais" 
           role="tab"
           aria-controls="frais" 
           aria-selected="{{ $activeTab == 'frais' ? 'true' : 'false' }}">
            <i class="feather-book"></i>
            Frais scolaires
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ $activeTab == 'eleves' ? 'active' : '' }}" 
           id="eleves-tab" 
           data-bs-toggle="tab" 
           href="#eleves" 
           role="tab"
           aria-controls="eleves" 
           aria-selected="{{ $activeTab == 'eleves' ? 'true' : 'false' }}">
            <i class="feather-users"></i>
            Par élève
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ $activeTab == 'recouvrement' ? 'active' : '' }}" 
           id="recouvrement-tab" 
           data-bs-toggle="tab" 
           href="#recouvrement" 
           role="tab"
           aria-controls="recouvrement" 
           aria-selected="{{ $activeTab == 'recouvrement' ? 'true' : 'false' }}">
            <i class="feather-pie-chart"></i>
            Recouvrement
        </a>
    </li>
</ul>

<!-- Onglet caché pour le détail élève (affiché via JS) -->
<template id="eleve-detail-tab-template">
    <li class="nav-item" role="presentation" id="eleve-detail-tab-item" style="display: none;">
        <a class="nav-link" id="eleve-detail-tab" data-bs-toggle="tab" href="#eleve-detail" role="tab">
            <i class="feather-user"></i>
            Détail élève
        </a>
    </li>
</template>

<script>
    $(document).ready(function() {
        // Afficher l'onglet détail élève quand nécessaire
        window.showEleveDetail = function() {
            const tabItem = $('#eleve-detail-tab-item');
            if (tabItem.length === 0) {
                const template = $('#eleve-detail-tab-template').html();
                $('#financeTab').append(template);
            }
            $('#eleve-detail-tab-item').show();
            $('#eleve-detail-tab').tab('show');
        };

        window.hideEleveDetail = function() {
            $('#eleve-detail-tab-item').hide();
            $('#eleves-tab').tab('show');
        };
    });
</script>