<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Plateforme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PlateformeController extends Controller
{
    /**
     * Afficher la liste des plateformes (une seule normalement)
     */
    public function index()
    {
        $plateformes = Plateforme::all(); // Récupère toutes les plateformes (0 ou 1)
        $plateforme = $plateformes->first(); // La première si elle existe
        
        return view('Home/home-page/Super-admin/index', compact('plateformes', 'plateforme'));
    }

   /**
 * Afficher le formulaire de création (si aucune plateforme n'existe)
 */
public function create()
{
    // Vérifier si une plateforme existe déjà
    $plateformeExistante = Plateforme::first();
    
    if ($plateformeExistante) {
        // Rediriger vers l'édition si une plateforme existe
        return redirect()->route('dashboard.super-admin.plateforme.edit', $plateformeExistante->id)
            ->with('warning', 'Une plateforme existe déjà. Vous pouvez la modifier ici.');
    }
    
    // Mode création : pas de plateforme existante
    $plateforme = null;
    return view('Home.home-page.Super-admin.plateforme-formulaire', compact('plateforme'));
}

/**
 * Afficher le formulaire d'édition
 */
public function edit($id)
{
    $plateforme = Plateforme::findOrFail($id);
    
    // Mode édition : on passe la plateforme existante
    return view('Home.home-page.Super-admin.plateforme-formulaire', compact('plateforme'));
}

    /**
     * Stocker une nouvelle plateforme
     */
    public function store(Request $request)
    {
        // Vérification qu'une seule plateforme peut exister
        if (Plateforme::count() > 0) {
            return redirect()->back()
                ->with('error', 'Une seule plateforme est autorisée. Vous ne pouvez pas en créer une nouvelle.')
                ->withInput();
        }

        // Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:200',
            'sigle' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'slogan' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png|max:1024',
            'email_contact' => 'nullable|email|max:100',
            'email_support' => 'nullable|email|max:100',
            'telephone' => 'nullable|string|max:20',
            'telephone_whatsapp' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'ville' => 'nullable|string|max:100',
            'pays' => 'nullable|string|max:100',
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'whatsapp_url' => 'nullable|url|max:255',
            'site_web' => 'nullable|url|max:255',
            'numero_rc' => 'nullable|string|max:100',
            'numero_id_national' => 'nullable|string|max:100',
            'annee_creation' => 'nullable|integer|min:1900|max:' . date('Y'),
            'nb_ecoles_public' => 'nullable|integer|min:0',
            'nb_eleves_public' => 'nullable|integer|min:0',
        ]);

        // Gestion des fichiers uploadés
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('plateforme/logos', 'public');
            $validated['logo_url'] = $path;
        }
        
        if ($request->hasFile('banner')) {
            $path = $request->file('banner')->store('plateforme/banners', 'public');
            $validated['banner_url'] = $path;
        }
        
        if ($request->hasFile('favicon')) {
            $path = $request->file('favicon')->store('plateforme/favicons', 'public');
            $validated['favicon_url'] = $path;
        }

        // Création de la plateforme
        $plateforme = Plateforme::create($validated);

        return redirect()->route('dashboard.super-admin.plateforme.index')
            ->with('success', 'Plateforme créée avec succès !');
    }

    /**
     * Afficher les détails d'une plateforme
     */
    public function show($id)
    {
        $plateforme = Plateforme::findOrFail($id);
        
        return view('Home.home-page.Super-admin.plateforme.show', compact('plateforme'));
    }

   

   /**
 * Mettre à jour une plateforme
 */
public function update(Request $request, $id)
{
    // 🟡 LOG 1: Voir toutes les données reçues
    Log::info('=== MISE À JOUR PLATEFORME ===');
    Log::info('ID plateforme: ' . $id);
    Log::info('Toutes les données:', $request->all());
    
    // 🟡 LOG 2: Voir spécifiquement les champs numériques
    Log::info('nb_ecoles_public reçu: ' . $request->nb_ecoles_public);
    Log::info('nb_eleves_public reçu: ' . $request->nb_eleves_public);
    Log::info('Type nb_ecoles_public: ' . gettype($request->nb_ecoles_public));
    Log::info('Type nb_eleves_public: ' . gettype($request->nb_eleves_public));

    $plateforme = Plateforme::findOrFail($id);

    // 🟡 LOG 3: Valeurs avant mise à jour
    Log::info('AVANT mise à jour - nb_ecoles_public: ' . $plateforme->nb_ecoles_public);
    Log::info('AVANT mise à jour - nb_eleves_public: ' . $plateforme->nb_eleves_public);

    // Validation des données
    $validated = $request->validate([
        'nom' => 'required|string|max:200',
        'sigle' => 'nullable|string|max:50',
        'description' => 'nullable|string',
        'slogan' => 'nullable|string|max:255',
        'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'favicon' => 'nullable|image|mimes:ico,png|max:1024',
        'email_contact' => 'nullable|email|max:100',
        'email_support' => 'nullable|email|max:100',
        'telephone' => 'nullable|string|max:20',
        'telephone_whatsapp' => 'nullable|string|max:20',
        'adresse' => 'nullable|string',
        'ville' => 'nullable|string|max:100',
        'pays' => 'nullable|string|max:100',
        'facebook_url' => 'nullable|url|max:255',
        'twitter_url' => 'nullable|url|max:255',
        'linkedin_url' => 'nullable|url|max:255',
        'whatsapp_url' => 'nullable|url|max:255',
        'site_web' => 'nullable|url|max:255',
        'numero_rc' => 'nullable|string|max:100',
        'numero_id_national' => 'nullable|string|max:100',
        'annee_creation' => 'nullable|integer|min:1900|max:' . date('Y'),
        'nb_ecoles_public' => 'nullable|integer|min:0',
        'nb_eleves_public' => 'nullable|integer|min:0',
    ]);

    // 🟡 LOG 4: Données validées
    Log::info('Données validées:', $validated);

    // Gestion des fichiers uploadés
    if ($request->hasFile('logo')) {
        if ($plateforme->logo_url) {
            Storage::disk('public')->delete($plateforme->logo_url);
        }
        $path = $request->file('logo')->store('plateforme/logos', 'public');
        $validated['logo_url'] = $path;
        Log::info('Nouveau logo uploadé: ' . $path);
    }
    
    if ($request->hasFile('banner')) {
        if ($plateforme->banner_url) {
            Storage::disk('public')->delete($plateforme->banner_url);
        }
        $path = $request->file('banner')->store('plateforme/banners', 'public');
        $validated['banner_url'] = $path;
        Log::info('Nouvelle bannière uploadée: ' . $path);
    }
    
    if ($request->hasFile('favicon')) {
        if ($plateforme->favicon_url) {
            Storage::disk('public')->delete($plateforme->favicon_url);
        }
        $path = $request->file('favicon')->store('plateforme/favicons', 'public');
        $validated['favicon_url'] = $path;
        Log::info('Nouveau favicon uploadé: ' . $path);
    }

    // Gestion de la suppression des images
    if ($request->has('remove_logo') && $request->remove_logo) {
        if ($plateforme->logo_url) {
            Storage::disk('public')->delete($plateforme->logo_url);
        }
        $validated['logo_url'] = null;
        Log::info('Logo supprimé');
    }
    
    if ($request->has('remove_banner') && $request->remove_banner) {
        if ($plateforme->banner_url) {
            Storage::disk('public')->delete($plateforme->banner_url);
        }
        $validated['banner_url'] = null;
        Log::info('Bannière supprimée');
    }
    
    if ($request->has('remove_favicon') && $request->remove_favicon) {
        if ($plateforme->favicon_url) {
            Storage::disk('public')->delete($plateforme->favicon_url);
        }
        $validated['favicon_url'] = null;
        Log::info('Favicon supprimé');
    }

    // ✅ FORCER les valeurs numériques
    $validated['nb_ecoles_public'] = $request->has('nb_ecoles_public') ? (int)$request->nb_ecoles_public : 0;
    $validated['nb_eleves_public'] = $request->has('nb_eleves_public') ? (int)$request->nb_eleves_public : 0;
    
    Log::info('Valeurs numériques forcées:');
    Log::info('nb_ecoles_public forcé: ' . $validated['nb_ecoles_public']);
    Log::info('nb_eleves_public forcé: ' . $validated['nb_eleves_public']);

    // Mise à jour de la plateforme
    $plateforme->update($validated);

    // 🟢 LOG 5: Valeurs après mise à jour
    $plateforme->refresh(); // Recharger depuis la BD
    Log::info('APRÈS mise à jour - nb_ecoles_public: ' . $plateforme->nb_ecoles_public);
    Log::info('APRÈS mise à jour - nb_eleves_public: ' . $plateforme->nb_eleves_public);
    Log::info('=== FIN MISE À JOUR ===');

    return redirect()->route('dashboard.super-admin.plateforme.index')
        ->with('success', 'Plateforme mise à jour avec succès !');
}
    /**
     * Supprimer une plateforme
     */
    public function destroy($id)
    {
        $plateforme = Plateforme::findOrFail($id);
        
        // Supprimer les fichiers associés
        if ($plateforme->logo_url) {
            Storage::disk('public')->delete($plateforme->logo_url);
        }
        if ($plateforme->banner_url) {
            Storage::disk('public')->delete($plateforme->banner_url);
        }
        if ($plateforme->favicon_url) {
            Storage::disk('public')->delete($plateforme->favicon_url);
        }
        
        $plateforme->delete();

        return redirect()->route('dashboard.super-admin.plateforme.index')
            ->with('success', 'Plateforme supprimée avec succès !');
    }
}