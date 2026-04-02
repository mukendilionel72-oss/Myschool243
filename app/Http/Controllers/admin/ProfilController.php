<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfilController extends Controller
{
    /**
     * Constantes pour les dossiers d'upload
     */
    const PHOTO_UTILISATEUR_DIR = 'utilisateurs/photos/';

    /**
     * Afficher le formulaire de modification du profil admin
     */
    public function edit()
    {
        /** @var Utilisateur $user */
        $user = Auth::user();
        
        // Récupérer les relations en rechargeant l'utilisateur avec ses relations
        $user = Utilisateur::with(['personne', 'role'])
            ->where('id', $user->id)
            ->first();
        
        // Récupérer le rôle pour affichage
        $role = $user->role;
        
        return view('components/profils/profil-admin', compact('user', 'role'));
    }

    /**
     * Mettre à jour le profil de l'administrateur
     */
    public function update(Request $request)
    {
        /** @var Utilisateur $user */
        $user = Auth::user();

        $request->validate([
            'username' => 'nullable|string|max:50|unique:utilisateurs,username,' . $user->id,
            'email' => 'nullable|email|unique:utilisateurs,email,' . $user->id,
            'telephone' => 'nullable|string|max:20',
            'photo_utilisateur' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|min:6|confirmed',
        ]);

        // ============================================
        // MISE À JOUR DIRECTE EN BASE DE DONNÉES
        // ============================================
        
        $data = [];
        
        if ($request->filled('username')) {
            $data['username'] = $request->username;
        }
        
        if ($request->filled('email')) {
            $data['email'] = $request->email;
        }
        
        if ($request->filled('telephone')) {
            $data['telephone'] = $request->telephone;
        }
        
        if ($request->filled('password')) {
            $data['password_hash'] = Hash::make($request->password);
        }
        
        if ($request->hasFile('photo_utilisateur')) {
            // Supprimer l'ancienne photo si elle existe
            if ($user->photo_utilisateur && Storage::disk('public')->exists($user->photo_utilisateur)) {
                Storage::disk('public')->delete($user->photo_utilisateur);
            }
            $data['photo_utilisateur'] = $this->uploadPhotoUtilisateur($request->file('photo_utilisateur'));
        }
        
        if (!empty($data)) {
            // Mise à jour directe
            DB::table('utilisateurs')
                ->where('id', $user->id)
                ->update($data);
            
            Log::info('✅ Profil admin mis à jour', [
                'user_id' => $user->id, 
                'champs' => array_keys($data)
            ]);
        }

        // ✅ CORRECTION ICI : Utiliser le bon nom de route
        return redirect()->route('dashboard.profil.edit')
            ->with('success', 'Votre profil a été mis à jour avec succès');
    }
    
    /**
     * Upload la photo de l'utilisateur
     */
    private function uploadPhotoUtilisateur($photo): string
    {
        try {
            $directory = self::PHOTO_UTILISATEUR_DIR . date('Y/m/d');
            
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            
            $extension = $photo->getClientOriginalExtension();
            $filename = 'admin_' . Str::uuid() . '.' . $extension;
            
            $path = $photo->storeAs($directory, $filename, 'public');
            
            Log::info('Photo admin enregistrée', [
                'path' => $path,
                'size' => $photo->getSize()
            ]);
            
            return $path;
            
        } catch (\Exception $e) {
            Log::error('Erreur upload photo admin', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw new \Exception('Erreur lors de l\'upload de la photo');
        }
    }

    /**
     * Supprimer la photo de profil
     */
    public function deletePhoto()
    {
        /** @var Utilisateur $user */
        $user = Auth::user();
        
        if ($user->photo_utilisateur && Storage::disk('public')->exists($user->photo_utilisateur)) {
            Storage::disk('public')->delete($user->photo_utilisateur);
            
            DB::table('utilisateurs')
                ->where('id', $user->id)
                ->update(['photo_utilisateur' => null]);
            
            return response()->json([
                'success' => true, 
                'message' => 'Photo supprimée avec succès'
            ]);
        }
        
        return response()->json([
            'success' => false, 
            'message' => 'Aucune photo à supprimer'
        ], 404);
    }
}