<?php
// app/Http/Controllers/Public/DemandeInscriptionController.php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\InscriptionEtablissementAttente;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DemandeInscriptionController extends Controller
{
    /**
     * Affiche la page des offres avec les plans
     */
    public function index()
    {
        $plans = Plan::where('actif', true)
            ->where('visible_public', true)
            ->with('devise')
            ->orderBy('ordre_affichage')
            ->get();
        
        return view('public.offres', compact('plans'));
    }

   /**
 * Traite la soumission du formulaire d'inscription
 * Route: offres.soumettre.documents (POST)
 */
public function soumettre(Request $request)
{
    // Validation des données
    $validator = Validator::make($request->all(), [
        'plan_id' => 'required|exists:plans,id',
        'nom_contact' => 'required|string|max:200',
        'email_contact' => 'required|email|max:100',
        'telephone_contact' => 'required|string|max:20',
        'fonction_contact' => 'nullable|string|max:100',
        'lien_avec_ecole' => 'nullable|string|max:100',
        'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'agrement' => 'nullable|mimes:pdf|max:2048',
        'statuts' => 'nullable|mimes:pdf|max:2048',
        'documents' => 'required|array|min:1',
        'documents.*.nom' => 'required|string|max:200',
        'documents.*.type' => 'required|string|in:formulaire,agrement,statuts,identite,autre',
        'documents.*.fichier' => 'required|file|mimes:pdf|max:2048',
    ]);

    if ($validator->fails()) {
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Veuillez corriger les erreurs dans le formulaire.',
                'errors' => $validator->errors()
            ], 422);
        }
        return redirect()->back()
            ->withErrors($validator)
            ->withInput()
            ->with('error', 'Veuillez corriger les erreurs dans le formulaire.');
    }

    DB::beginTransaction();
    
    try {
        // ===== 1. RÉCUPÉRER LE NOM DE L'ÉTABLISSEMENT PRINCIPAL =====
        $premierDocument = $request->documents[0];
        $nomEtablissementPrincipal = $premierDocument['nom'];
        
        // Nettoyer le nom pour le dossier
        $nomEtablissementClean = $this->nettoyerNomDossier($nomEtablissementPrincipal);
        
        // Générer un identifiant unique (6 caractères)
        $uniqueId = strtoupper(Str::random(6));
        
        // Nom du dossier : "Nom_Etablissement_XYZ123"
        $dossierName = $nomEtablissementClean . '_' . $uniqueId;
        $basePath = 'inscriptions_etablissements/' . $dossierName;
        
        Log::info('📁 Création dossier pour établissement', [
            'nom_etablissement' => $nomEtablissementPrincipal,
            'dossier' => $dossierName
        ]);

        // ===== 2. CRÉER L'ARBORESCENCE DES DOSSIERS =====
        Storage::disk('public')->makeDirectory($basePath);
        Storage::disk('public')->makeDirectory($basePath . '/logo');
        Storage::disk('public')->makeDirectory($basePath . '/agrement');
        Storage::disk('public')->makeDirectory($basePath . '/statuts');
        Storage::disk('public')->makeDirectory($basePath . '/documents_supplementaires');

        // ===== 3. TRAITER LE LOGO (optionnel) =====
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension();
            $filename = 'logo_' . $nomEtablissementClean . '.' . $extension;
            $logoPath = $file->storeAs($basePath . '/logo', $filename, 'public');
            Log::info('✅ Logo enregistré', ['path' => $logoPath]);
        }

        // ===== 4. TRAITER L'AGRÉMENT (optionnel) =====
        $agrementPath = null;
        if ($request->hasFile('agrement')) {
            $file = $request->file('agrement');
            $filename = 'agrement_' . $nomEtablissementClean . '.pdf';
            $agrementPath = $file->storeAs($basePath . '/agrement', $filename, 'public');
            Log::info('✅ Agrément enregistré', ['path' => $agrementPath]);
        }

        // ===== 5. TRAITER LES STATUTS (optionnel) =====
        $statutsPath = null;
        if ($request->hasFile('statuts')) {
            $file = $request->file('statuts');
            $filename = 'statuts_' . $nomEtablissementClean . '.pdf';
            $statutsPath = $file->storeAs($basePath . '/statuts', $filename, 'public');
            Log::info('✅ Statuts enregistrés', ['path' => $statutsPath]);
        }

        // ===== 6. TRAITER LES DOCUMENTS SUPPLÉMENTAIRES =====
        $documentsData = [];
        foreach ($request->documents as $index => $docData) {
            if (isset($docData['fichier']) && $docData['fichier'] instanceof \Illuminate\Http\UploadedFile) {
                $file = $docData['fichier'];
                
                // Nettoyer le nom de l'établissement pour ce document
                $nomEtabDoc = $this->nettoyerNomDossier($docData['nom']);
                
                // Déterminer le préfixe selon le type
                $prefixe = match($docData['type']) {
                    'formulaire' => 'formulaire',
                    'agrement' => 'agrement',
                    'statuts' => 'statuts',
                    'identite' => 'identite',
                    default => 'document'
                };
                
                // Nom du fichier : "prefixe_nometablissement_AAAAMMJJ_HHMMSS.pdf"
                $timestamp = now()->format('Ymd_His');
                $filename = $prefixe . '_' . $nomEtabDoc . '_' . $timestamp . '.pdf';
                
                $path = $file->storeAs($basePath . '/documents_supplementaires', $filename, 'public');
                
                $documentsData[] = [
                    'nom' => $docData['nom'],
                    'type' => $docData['type'],
                    'fichier' => $path,
                    'date_upload' => now()->toDateTimeString()
                ];
                
                Log::info('✅ Document supplémentaire enregistré', [
                    'etablissement' => $docData['nom'],
                    'path' => $path
                ]);
            }
        }

        // ===== 7. CRÉER L'INSCRIPTION DANS LA BASE DE DONNÉES =====
        $inscription = InscriptionEtablissementAttente::create([
            'token' => InscriptionEtablissementAttente::generateUniqueToken(),
            'statut' => 'en_attente',
            'nom_soumetteur' => $request->nom_contact,
            'fonction_soumetteur' => $request->fonction_contact,
            'email_soumetteur' => $request->email_contact,
            'telephone_soumetteur' => $request->telephone_contact,
            'lien_avec_ecole' => $request->lien_avec_ecole,
            'nom_etablissement' => $nomEtablissementPrincipal, 
            'plan_id' => $request->plan_id,
            'code_promo' => $request->code_promo,
            'documents' => json_encode([
                'etablissements' => $documentsData,
                'etablissement_principal' => $nomEtablissementPrincipal
            ]),
            'logo_path' => $logoPath,
            'agrement_path' => $agrementPath,
            'statuts_path' => $statutsPath,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'date_soumission' => now(),
        ]);

        DB::commit();

        Log::info('✅ Demande d\'inscription soumise avec succès', [
            'id' => $inscription->id,
            'dossier' => $dossierName,
            'etablissement' => $nomEtablissementPrincipal
        ]);

        // ✅ RETOUR JSON POUR AJAX (sans redirection)
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Votre demande d\'inscription a été soumise avec succès ! Nous vous contacterons dans les plus brefs délais.'
            ]);
        }
        
        // Fallback pour les requêtes non AJAX
        return redirect()->back()
            ->with('success', 'Votre demande d\'inscription a été soumise avec succès !');

    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('❌ Erreur lors de la soumission', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la soumission de votre demande. Veuillez réessayer.'
            ], 500);
        }

        return redirect()->back()
            ->with('error', 'Une erreur est survenue lors de la soumission.')
            ->withInput();
    }
}

/**
 * Page de remerciement après soumission (gardée pour compatibilité mais plus utilisée)
 */
public function merci()
{
    // Rediriger vers la page des offres si quelqu'un essaie d'accéder directement
    return redirect()->route('offres.plans');
}

public function getPlanDetails($id)
{
    try {
        $plan = Plan::with('devise')->findOrFail($id);
        
        // ✅ Gestion des modules
        $modules = $plan->modules_inclus;
        if (is_string($modules)) {
            $modules = json_decode($modules, true);
        }
        $modules = $modules ?? [];
        
        // ✅ Gestion des modes de paiement
        $modePaiementAcceptes = $plan->mode_paiement_acceptes;
        if (is_string($modePaiementAcceptes)) {
            $modePaiementAcceptes = json_decode($modePaiementAcceptes, true);
        }
        $modePaiementAcceptes = $modePaiementAcceptes ?? [];
        
        return response()->json([
            'success' => true,
            'plan' => [
                'id' => $plan->id,
                'code_plan' => $plan->code_plan,
                'nom_plan' => $plan->nom_plan,
                'description' => $plan->description,
                'couleur_hex' => $plan->couleur_hex ?? '#007bff',
                'icone' => $plan->icone ?? 'fas-crown',
                'prix_mensuel' => $plan->prix_mensuel,
                'prix_annuel' => $plan->prix_annuel,
                'prix_trimestriel' => $plan->prix_trimestriel,
                'prix_semestriel' => $plan->prix_semestriel,
                // ✅ COMME DANS LE FORMULAIRE DE SOUMISSION
                'devise_code' => $plan->devise->code ?? 'CDF',  // ← MÊME CODE
                'devise' => [  // Gardé pour compatibilité
                    'code' => $plan->devise->code ?? 'CDF',
                ],
                'max_eleves' => $plan->max_eleves,
                'max_enseignants' => $plan->max_enseignants,
                'max_classes' => $plan->max_classes,
                'max_etablissements' => $plan->max_etablissements ?? 1,
                'nb_etablissements' => $plan->nb_etablissements ?? 1,
                'stockage_max_mb' => $plan->stockage_max_mb,
                'modules_inclus' => $modules,
                'mode_paiement_acceptes' => $modePaiementAcceptes,
                'support_niveau' => $plan->support_niveau ?? 'standard',
                'support_niveau_label' => $this->getSupportLabel($plan->support_niveau),
                'support_description' => $plan->support_description,
                'est_populaire' => $plan->est_populaire ?? false,
                'badge_texte' => $plan->badge_texte,
                'periode_essai_jours' => $plan->periode_essai_jours ?? 0,
                'actif' => $plan->actif,
                'visible_public' => $plan->visible_public,
                'ordre_affichage' => $plan->ordre_affichage,
            ]
        ]);
        
    } catch (\Exception $e) {
        Log::error('Erreur chargement plan: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Impossible de charger les détails du plan'
        ], 404);
    }
}

/**
 * Retourne le libellé du niveau de support
 */
private function getSupportLabel($niveau)
{
    $labels = [
        'standard' => 'Standard',
        'prioritaire' => 'Prioritaire',
        'dedie' => 'Dédié'
    ];
    return $labels[$niveau] ?? 'Standard';
}

    /**
     * Nettoie un nom pour en faire un nom de dossier/fichier valide
     * Exemple: "Complexe scolaire Wakitulu Ndunga Kora" -> "Complexe_scolaire_Wakitulu_Ndunga_Kora"
     */
    private function nettoyerNomDossier($nom)
    {
        // Supprimer les accents
        $nom = strtr($nom, [
            'á' => 'a', 'â' => 'a', 'ã' => 'a', 'à' => 'a',
            'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'è' => 'e',
            'í' => 'i', 'î' => 'i', 'ï' => 'i', 'ì' => 'i',
            'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ò' => 'o',
            'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ù' => 'u',
            'ç' => 'c', 'ñ' => 'n',
            'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'À' => 'A',
            'É' => 'E', 'Ê' => 'E', 'Ë' => 'E', 'È' => 'E',
            'Í' => 'I', 'Î' => 'I', 'Ï' => 'I', 'Ì' => 'I',
            'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ò' => 'O',
            'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 'Ù' => 'U',
            'Ç' => 'C', 'Ñ' => 'N'
        ]);
        
        // Remplacer les caractères non alphanumériques par des underscores
        $nom = preg_replace('/[^a-zA-Z0-9]/', '_', $nom);
        
        // Supprimer les underscores multiples
        $nom = preg_replace('/_+/', '_', $nom);
        
        // Supprimer les underscores au début et à la fin
        $nom = trim($nom, '_');
        
        return $nom;
    }
}