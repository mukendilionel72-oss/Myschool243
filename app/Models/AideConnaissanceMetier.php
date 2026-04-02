<?php
// app/Models/Aide/AideConnaissanceMetier.php

namespace App\Models\Aide;

use App\Traits\ScopeByEtablissement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class AideConnaissanceMetier extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'aide_connaissances_metier';

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'module',
        'table_concernee',
        'categorie',
        'titre',
        'slug',
        'contenu',
        'resume',
        'mots_cles',
        'role_cible',
        'ordre',
        'active',
        'created_by',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'active' => 'boolean',
        'ordre' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Catégories disponibles
     */
    const CATEGORIES = [
        'structure' => 'Structure',
        'fonctionnement' => 'Fonctionnement',
        'regle_metier' => 'Règle métier',
        'procedure' => 'Procédure',
    ];

    /**
     * Rôles cibles
     */
    const ROLES = [
        'tous' => 'Tous',
        'admin' => 'Administrateur',
        'enseignant' => 'Enseignant',
        'parent' => 'Parent',
        'eleve' => 'Élève',
    ];

    /**
     * Modules disponibles
     */
    const MODULES = [
        'etablissement' => 'Établissement',
        'classes' => 'Classes',
        'eleves' => 'Élèves',
        'enseignants' => 'Enseignants',
        'presences' => 'Présences / Absences',
        'notes' => 'Notes / Évaluations',
        'bulletins' => 'Bulletins',
        'finances' => 'Finances',
        'utilisateurs' => 'Utilisateurs',
        'general' => 'Général',
    ];

    // ============================================
    // BOOT
    // ============================================

    protected static function boot()
    {
        parent::boot();
        
        // Générer le slug automatiquement
        static::creating(function ($connaissance) {
            if (empty($connaissance->slug)) {
                $connaissance->slug = Str::slug($connaissance->titre);
            }
        });
        
        // Générer le résumé automatiquement si vide
        static::saving(function ($connaissance) {
            if (empty($connaissance->resume) && !empty($connaissance->contenu)) {
                $connaissance->resume = Str::limit(strip_tags($connaissance->contenu), 200);
            }
        });
    }

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Relation avec l'utilisateur créateur
     */
    public function createur()
    {
        return $this->belongsTo(\App\Models\Utilisateur::class, 'created_by');
    }

    /**
     * Relation avec les interactions
     */
    public function interactions(): HasMany
    {
        return $this->hasMany(AideInteraction::class, 'connaissance_id');
    }

    // ============================================
    // ACCESSEURS
    // ============================================

    /**
     * Obtenir le libellé de la catégorie
     */
    public function getCategorieLibelleAttribute(): string
    {
        return self::CATEGORIES[$this->categorie] ?? $this->categorie;
    }

    /**
     * Obtenir le libellé du rôle cible
     */
    public function getRoleCibleLibelleAttribute(): string
    {
        return self::ROLES[$this->role_cible] ?? $this->role_cible;
    }

    /**
     * Obtenir le libellé du module
     */
    public function getModuleLibelleAttribute(): string
    {
        return self::MODULES[$this->module] ?? $this->module;
    }

    /**
     * Obtenir la couleur Bootstrap pour la catégorie
     */
    public function getCategorieCouleurAttribute(): string
    {
        return match($this->categorie) {
            'structure' => 'primary',
            'fonctionnement' => 'success',
            'regle_metier' => 'warning',
            'procedure' => 'info',
            default => 'secondary',
        };
    }

    /**
     * Obtenir l'icône pour la catégorie
     */
    public function getCategorieIconeAttribute(): string
    {
        return match($this->categorie) {
            'structure' => 'feather-grid',
            'fonctionnement' => 'feather-play-circle',
            'regle_metier' => 'feather-book-open',
            'procedure' => 'feather-list',
            default => 'feather-help-circle',
        };
    }

    /**
     * URL de la connaissance
     */
    public function getUrlAttribute(): string
    {
        return route('aide.connaissance.show', $this->slug);
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les connaissances actives
     */
    public function scopeActif($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope pour un module spécifique
     */
    public function scopePourModule($query, string $module)
    {
        return $query->where('module', $module);
    }

    /**
     * Scope pour une catégorie spécifique
     */
    public function scopePourCategorie($query, string $categorie)
    {
        return $query->where('categorie', $categorie);
    }

    /**
     * Scope pour un rôle spécifique
     */
    public function scopePourRole($query, string $role)
    {
        return $query->where(function($q) use ($role) {
            $q->where('role_cible', 'tous')
              ->orWhere('role_cible', $role);
        });
    }

    /**
     * Scope pour la recherche plein texte
     */
    public function scopeRecherche($query, string $search)
    {
        return $query->whereRaw('MATCH(titre, contenu, mots_cles) AGAINST(? IN NATURAL LANGUAGE MODE)', [$search]);
    }

    /**
     * Scope pour les connaissances populaires (les plus consultées)
     */
    public function scopePopulaires($query, int $limit = 5)
    {
        return $query->withCount('interactions')
            ->orderBy('interactions_count', 'desc')
            ->limit($limit);
    }

    // ============================================
    // MÉTHODES STATIQUES
    // ============================================

    /**
     * Obtenir les connaissances par module
     */
    public static function getParModule(): array
    {
        $result = [];
        foreach (self::MODULES as $module => $libelle) {
            $result[$module] = [
                'libelle' => $libelle,
                'count' => self::where('module', $module)->where('active', true)->count(),
                'items' => self::where('module', $module)->where('active', true)->orderBy('ordre')->get()
            ];
        }
        return $result;
    }

    /**
     * Recherche sémantique dans les connaissances
     */
    public static function searchSemantic(string $query, int $limit = 5): array
    {
        // Recherche FULLTEXT
        $results = self::actif()
            ->recherche($query)
            ->limit($limit)
            ->get();
        
        if ($results->isEmpty()) {
            // Fallback sur recherche par mots-clés
            $results = self::actif()
                ->where('mots_cles', 'LIKE', '%' . strtolower($query) . '%')
                ->limit($limit)
                ->get();
        }
        
        return $results->toArray();
    }

    /**
     * Obtenir les connaissances suggérées pour un module
     */
    public static function getSuggestions(string $module, int $limit = 3)
    {
        return self::actif()
            ->where('module', $module)
            ->orderBy('ordre')
            ->limit($limit)
            ->get();
    }

    /**
     * Incrémenter le compteur d'utilisation
     */
    public function incrementerUtilisation(): void
    {
        $this->increment('utilisations');
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Vérifier si la connaissance est accessible à un rôle
     */
    public function accessiblePour(string $role): bool
    {
        return $this->role_cible === 'tous' || $this->role_cible === $role;
    }

    /**
     * Formater le contenu pour l'affichage
     */
    public function getContenuFormateAttribute(): string
    {
        // Convertir les balises en HTML sécurisé
        $content = $this->contenu;
        
        // Ajouter des classes Bootstrap aux tableaux
        $content = preg_replace('/<table>/', '<table class="table table-bordered">', $content);
        
        // Ajouter des classes aux alertes
        $content = preg_replace('/<div class="alert">/', '<div class="alert alert-info">', $content);
        
        return $content;
    }

    /**
     * Obtenir les mots-clés sous forme de tableau
     */
    public function getMotsClesArrayAttribute(): array
    {
        if (empty($this->mots_cles)) {
            return [];
        }
        return explode(',', $this->mots_cles);
    }

    /**
     * Articles similaires (même module ou mêmes mots-clés)
     */
    public function articlesSimilaires(int $limit = 3)
    {
        return self::actif()
            ->where('id', '!=', $this->id)
            ->where(function($q) {
                $q->where('module', $this->module)
                  ->orWhere('mots_cles', 'LIKE', '%' . $this->module . '%');
            })
            ->limit($limit)
            ->get();
    }
}