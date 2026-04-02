<?php
// app/Http/Controllers/NotificationController.php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    /**
     * Afficher toutes les notifications de l'utilisateur connecté
     */
    public function index(Request $request)
    {
        Log::info('🔔 [INDEX] Début - Affichage page notifications');
        
        if (!Auth::check()) {
            Log::warning('🔔 [INDEX] Utilisateur non connecté, redirection vers login');
            return redirect()->route('login');
        }

        /** @var Utilisateur $user */
        $user = Auth::user();
        Log::info('🔔 [INDEX] Utilisateur connecté', [
            'id' => $user->id,
            'username' => $user->username,
            'role_id' => $user->role_id,
            'role_code' => $user->role->code_role ?? 'aucun'
        ]);
        
        // ===== 1. CONSTRUIRE LA REQUÊTE DE BASE =====
        $query = $user->notifications();
        
        // ===== 2. RECHERCHE TEXTUELLE =====
        if ($request->filled('search')) {
            $search = $request->search;
            Log::info('🔔 [INDEX] Recherche textuelle', ['search' => $search]);
            
            // Note: La recherche sur le contenu JSON est complexe
            // On peut filtrer après récupération ou utiliser whereRaw
            $notifications = $user->notifications()->get();
            $filteredIds = [];
            
            foreach ($notifications as $notif) {
                $data = is_string($notif->data) ? json_decode($notif->data, true) : $notif->data;
                $title = $data['title'] ?? '';
                $message = $data['message'] ?? '';
                $type = $data['type'] ?? '';
                
                if (stripos($title, $search) !== false || 
                    stripos($message, $search) !== false || 
                    stripos($type, $search) !== false) {
                    $filteredIds[] = $notif->id;
                }
            }
            
            if (!empty($filteredIds)) {
                $query->whereIn('id', $filteredIds);
            } else {
                // Aucun résultat, forcer une requête vide
                $query->whereRaw('1 = 0');
            }
        }
        
        // ===== 3. FILTRE PAR TYPE (dans le JSON) =====
        if ($request->filled('type')) {
            $type = $request->type;
            Log::info('🔔 [INDEX] Filtre par type', ['type' => $type]);
            
            // Récupérer les notifications et filtrer par type
            $notifications = $user->notifications()->get();
            $filteredIds = [];
            
            foreach ($notifications as $notif) {
                $data = is_string($notif->data) ? json_decode($notif->data, true) : $notif->data;
                $notifType = $data['type'] ?? '';
                
                if ($notifType === $type) {
                    $filteredIds[] = $notif->id;
                }
            }
            
            if (!empty($filteredIds)) {
                $query->whereIn('id', $filteredIds);
            } else {
                $query->whereRaw('1 = 0');
            }
        }
        
        // ===== 4. FILTRE PAR STATUT (lues/non lues) =====
        if ($request->filled('filter')) {
            Log::info('🔔 [INDEX] Filtre par statut', ['filter' => $request->filter]);
            if ($request->filter === 'unread') {
                $query->whereNull('read_at');
            } elseif ($request->filter === 'read') {
                $query->whereNotNull('read_at');
            }
        }
        
        // ===== 5. FILTRE PAR DATE =====
        if ($request->filled('date')) {
            Log::info('🔔 [INDEX] Filtre par date', ['date' => $request->date]);
            switch ($request->date) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', now()->month)
                          ->whereYear('created_at', now()->year);
                    break;
            }
        }
        
        // ===== 6. TRI =====
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        
        $sortableColumns = [
            'date' => 'created_at',
            'read_at' => 'read_at',
        ];
        
        if (array_key_exists($sortBy, $sortableColumns)) {
            $query->orderBy($sortableColumns[$sortBy], $sortDir);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        
        // ===== 7. RÉCUPÉRER LES NOTIFICATIONS AVEC PAGINATION =====
        $notifications = $query->paginate(8)->withQueryString();
        Log::info('🔔 [INDEX] Notifications récupérées', [
            'total' => $notifications->total(),
            'count_page' => $notifications->count()
        ]);
        
        // ===== 8. PRÉPARER LES NOTIFICATIONS AVEC ICÔNES ET COULEURS =====
        $notifications->getCollection()->transform(function ($notification) {
            $data = is_string($notification->data) ? json_decode($notification->data, true) : $notification->data;
            $type = $data['type'] ?? 'default';
            
            // Ajouter les propriétés calculées à l'objet notification
            $notification->icon = $this->getIconForType($type);
            $notification->color = $this->getColorForType($type);
            $notification->display_type = ucfirst(str_replace('_', ' ', $type));
            $notification->data_array = $data; // Ajouter les données décodées
            
            return $notification;
        });
        
        // ===== 9. STATISTIQUES =====
        $stats = [
            'total' => $user->notifications()->count(),
            'lues' => $user->notifications()->whereNotNull('read_at')->count(),
            'non_lues' => $user->notifications()->whereNull('read_at')->count(),
        ];
        
        Log::info('🔔 [INDEX] Statistiques', $stats);
        
        // ===== 10. TYPES DE NOTIFICATIONS DISPONIBLES (pour les filtres) =====
        $allNotifications = $user->notifications()->get();
        $types = [];
        foreach ($allNotifications as $notif) {
            $data = is_string($notif->data) ? json_decode($notif->data, true) : $notif->data;
            if (isset($data['type']) && !in_array($data['type'], $types)) {
                $types[] = $data['type'];
            }
        }
        
        // Trier les types par ordre alphabétique
        sort($types);
        
        // Variables pour les cartes statistiques
        $notificationsLues = $stats['lues'];
        $notificationsNonLues = $stats['non_lues'];
        
        // ===== 11. DÉTERMINER LA VUE SELON LE RÔLE =====
        $view = $this->getViewForRole($user);
        Log::info('🔔 [INDEX] Vue sélectionnée', ['view' => $view]);
        
        return view($view, compact(
            'notifications', 
            'stats', 
            'notificationsLues', 
            'notificationsNonLues',
            'types',
            'user',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Détermine la vue à utiliser selon le rôle de l'utilisateur
     */
   private function getViewForRole($user): string
    {
        if (!$user->role) {
            Log::warning('🔔 [ROLE] Utilisateur sans rôle', ['user_id' => $user->id]);
            return 'components/notifications/notification-default';
        }
        
        $roleCode = $user->role->code_role;
        
        Log::info('🔔 [ROLE] DÉTAIL COMPLET DU RÔLE', [
            'user_id' => $user->id,
            'username' => $user->username,
            'role_id' => $user->role_id,
            'role_code' => $roleCode,
            'role_nom' => $user->role->nom_role ?? 'non défini'
        ]);
        
        switch ($roleCode) {
            case 'ELEVE':
            case 'eleve':
            case 'ÉLÈVE':
            case 'Eleve':
                return 'components/notifications/notification-eleve';
            
            case 'ADMIN_ECOLE':
            case 'admin_ecole':
            case 'Admin_ecole':
                return 'components/notifications/notification-admin';
            
            case 'PARENT':
            case 'parent':
            case 'Parent':
                return 'components/notifications/notification-parent';
            
            case 'ENSEIGNANT':
            case 'enseignant':
            case 'Enseignant':
                return 'components/notifications/notification-enseignant';
            
            default:
                Log::info('🔔 [ROLE] Rôle non spécifiquement géré', ['role_code' => $roleCode]);
                return 'components/notifications/notification-default';
        }
    }

    /**
     * Obtenir l'icône pour un type de notification
     */
    private function getIconForType($type): string
    {
        switch ($type) {
            case 'periode_activee':
            case 'periode_cloturee':
                return 'calendar';
            case 'paiement':
            case 'paiement_recu':
                return 'dollar-sign';
            case 'absence':
            case 'absence_eleve':
                return 'user-x';
            case 'note':
            case 'note_publiee':
                return 'book-open';
            case 'bulletin':
            case 'bulletin_disponible':
                return 'file-text';
            case 'message':
            case 'nouveau_message':
                return 'message-circle';
            case 'evenement':
                return 'calendar';
            case 'urgence':
            case 'urgent':
                return 'alert-triangle';
            case 'test':
                return 'bell';
            default:
                return 'bell';
        }
    }

    /**
     * Obtenir la couleur pour un type de notification
     */
    private function getColorForType($type): string
    {
        switch ($type) {
            case 'periode_activee':
                return 'success';
            case 'periode_cloturee':
                return 'warning';
            case 'paiement':
            case 'paiement_recu':
                return 'success';
            case 'absence':
            case 'absence_eleve':
                return 'danger';
            case 'note':
            case 'note_publiee':
                return 'info';
            case 'bulletin':
            case 'bulletin_disponible':
                return 'primary';
            case 'message':
            case 'nouveau_message':
                return 'info';
            case 'evenement':
                return 'warning';
            case 'urgence':
            case 'urgent':
                return 'danger';
            case 'test':
                return 'primary';
            default:
                return 'primary';
        }
    }

    /**
     * Obtenir les notifications pour le dropdown (appel AJAX)
     */
    public function getDropdownNotifications()
    {
        Log::info('🔔 ========== DÉBUT API NOTIFICATIONS DROPDOWN ==========');
        
        if (!Auth::check()) {
            Log::error('🔔 ERREUR: Utilisateur non authentifié');
            return response()->json([
                'success' => false,
                'error' => 'Non authentifié',
                'unread_count' => 0,
                'notifications' => []
            ], 401);
        }

        /** @var Utilisateur $user */
        $user = Auth::user();
        Log::info('🔔 Utilisateur connecté:', [
            'id' => $user->id,
            'username' => $user->username,
            'role' => $user->role->code_role ?? 'aucun'
        ]);
        
        try {
            $totalNotif = $user->notifications()->count();
            $unreadCount = $user->unreadNotifications()->count();
            
            Log::info('🔔 Statistiques:', [
                'total_notifications' => $totalNotif,
                'non_lues' => $unreadCount
            ]);
            
            if ($totalNotif === 0) {
                return response()->json([
                    'success' => true,
                    'notifications' => [],
                    'unread_count' => 0
                ]);
            }
            
            $notifications = $user->notifications()
                ->latest()
                ->take(10)
                ->get();
            
            $mappedNotifications = [];
            
            foreach ($notifications as $notification) {
                $data = $notification->data;
                
                if (is_string($data)) {
                    $data = json_decode($data, true);
                    if (is_string($data)) {
                        $data = json_decode($data, true);
                    }
                }
                
                if (is_object($data)) {
                    $data = (array) $data;
                }
                
                if (!is_array($data)) {
                    $data = [];
                }
                
                $mappedNotifications[] = [
                    'id' => $notification->id,
                    'type' => $data['type'] ?? 'default',
                    'title' => $data['title'] ?? 'Notification',
                    'message' => $data['message'] ?? '',
                    'icon' => $data['icon'] ?? 'bell',
                    'color' => $data['color'] ?? 'primary',
                    'time' => $notification->created_at->diffForHumans(),
                    'url' => $this->getUrlForNotification($data, $user),
                    'is_read' => !is_null($notification->read_at)
                ];
            }
            
            return response()->json([
                'success' => true,
                'notifications' => $mappedNotifications,
                'unread_count' => $unreadCount
            ]);
            
        } catch (\Exception $e) {
            Log::error('🔔 EXCEPTION: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Erreur serveur',
                'notifications' => [],
                'unread_count' => 0
            ], 500);
        }
    }

    /**
     * Génère l'URL appropriée selon le rôle et le type de notification
     */
    private function getUrlForNotification($data, $user): string
    {
        $type = $data['type'] ?? 'default';
        
        if (isset($data['url']) && !empty($data['url'])) {
            return $data['url'];
        }
        
        if (!$user->role) {
            return route('accueil.notifications');
        }
        
        $roleCode = $user->role->code_role;
        
        switch ($roleCode) {
            case 'ELEVE':
            case 'eleve':
                switch ($type) {
                    case 'paiement':
                        return route('dashboard.eleve.paiements');
                    case 'note':
                        return route('dashboard.eleve.notes');
                    case 'absence':
                        return route('dashboard.eleve.absences');
                    case 'bulletin':
                        return route('dashboard.eleve.bulletins');
                    default:
                        return route('accueil.notifications');
                }
            
            case 'ADMIN':
            case 'admin':
                switch ($type) {
                    case 'paiement':
                        return route('admin.paiements.index');
                    case 'absence':
                        return route('admin.absences-eleves.index');
                    case 'inscription':
                        return route('admin.inscriptions.index');
                    default:
                        return route('accueil.notifications');
                }
            
            case 'PARENT':
            case 'parent':
                return route('dashboard.parent.dashboard');
            
            case 'ENSEIGNANT':
            case 'enseignant':
                return route('dashboard.enseignant.dashboard');
            
            default:
                return route('accueil.notifications');
        }
    }

    /**
     * Marquer une notification comme lue
     */
    public function markAsRead($id)
    {
        Log::info('🔔 [MARK_READ] Début - ID: ' . $id);
        
        if (!Auth::check()) {
            return response()->json(['success' => false, 'error' => 'Non authentifié'], 401);
        }

        /** @var Utilisateur $user */
        $user = Auth::user();
        
        $notification = $user->notifications()->find($id);
        
        if ($notification) {
            $notification->markAsRead();
            
            if (request()->wantsJson()) {
                return response()->json(['success' => true]);
            }
            
            return redirect()->route('accueil.notifications')
                            ->with('success', 'Notification marquée comme lue');
        }
        
        return redirect()->route('accueil.notifications')
                        ->with('error', 'Notification non trouvée');
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead()
    {
        Log::info('🔔 [MARK_ALL] Début');
        
        if (!Auth::check()) {
            return response()->json(['success' => false, 'error' => 'Non authentifié'], 401);
        }

        /** @var Utilisateur $user */
        $user = Auth::user();
        
        $count = $user->unreadNotifications()->count();
        $user->unreadNotifications()->update(['read_at' => now()]);
        
        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'count' => $count]);
        }
        
        return redirect()->route('accueil.notifications')
                        ->with('success', $count . ' notification(s) marquée(s) comme lue(s)');
    }

    /**
     * Marquer plusieurs notifications comme lues (action de masse)
     */
    public function massMarkAsRead(Request $request)
    {
        Log::info('🔔 [MASS_MARK] Début');
        
        if (!Auth::check()) {
            return response()->json(['success' => false, 'error' => 'Non authentifié'], 401);
        }

        $request->validate([
            'notification_ids' => 'required|string'
        ]);

        /** @var Utilisateur $user */
        $user = Auth::user();
        
        $ids = explode(',', $request->notification_ids);
        Log::info('🔔 [MASS_MARK] IDs à marquer', ['ids' => $ids]);
        
        $count = $user->notifications()
                      ->whereIn('id', $ids)
                      ->whereNull('read_at')
                      ->update(['read_at' => now()]);
        
        Log::info('🔔 [MASS_MARK] Marquées', ['count' => $count]);
        
        return response()->json(['success' => true, 'count' => $count]);
    }

    /**
     * Supprimer une notification
     */
    public function destroy($id)
    {
        Log::info('🔔 [DESTROY] Début - ID: ' . $id);
        
        if (!Auth::check()) {
            return response()->json(['success' => false, 'error' => 'Non authentifié'], 401);
        }

        /** @var Utilisateur $user */
        $user = Auth::user();
        
        $notification = $user->notifications()->find($id);
        
        if ($notification) {
            $notification->delete();
            
            if (request()->wantsJson()) {
                return response()->json(['success' => true]);
            }
            
            return redirect()->route('accueil.notifications')
                            ->with('success', 'Notification supprimée');
        }
        
        return redirect()->route('accueil.notifications')
                        ->with('error', 'Notification non trouvée');
    }

    /**
     * Supprimer plusieurs notifications (action de masse)
     */
    public function massDestroy(Request $request)
    {
        Log::info('🔔 [MASS_DESTROY] Début');
        
        if (!Auth::check()) {
            Log::warning('🔔 [MASS_DESTROY] Utilisateur non authentifié');
            return response()->json(['success' => false, 'error' => 'Non authentifié'], 401);
        }

        $request->validate([
            'notification_ids' => 'required|string'
        ]);

        /** @var Utilisateur $user */
        $user = Auth::user();
        
        $ids = explode(',', $request->notification_ids);
        Log::info('🔔 [MASS_DESTROY] IDs à supprimer', ['ids' => $ids]);
        
        $count = $user->notifications()
                      ->whereIn('id', $ids)
                      ->delete();
        
        Log::info('🔔 [MASS_DESTROY] Supprimées', ['count' => $count]);
        
        return response()->json([
            'success' => true, 
            'count' => $count,
            'message' => $count . ' notification(s) supprimée(s) avec succès'
        ]);
    }

    /**
     * Obtenir le nombre de notifications non lues
     */
    public function unreadCount()
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'count' => 0], 401);
        }

        /** @var Utilisateur $user */
        $user = Auth::user();
        
        return response()->json([
            'success' => true,
            'count' => $user->unreadNotifications()->count()
        ]);
    }
}