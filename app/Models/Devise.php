<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Models\PaiementSouscription;
use App\Traits\ScopeByEtablissement; // 👈 AJOUT DU TRAIT
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class Devise
 * 
 * @property int $id
 * @property int|null $etablissement_id
 * @property string $code
 * @property string $nom
 * @property string|null $symbole
 * @property float|null $taux_change
 * @property bool|null $est_devise_base
 * @property Carbon|null $date_maj_taux
 * @property bool|null $active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Etablissement $etablissement
 * @property Collection|Etablissement[] $etablissements_devise_base
 * @property Collection|FrScolaire[] $frais_scolaires
 * @property Collection|Paiement[] $paiements
 * @property Collection|Souscription[] $souscriptions
 * @property Collection|Facture[] $factures
 * @property Collection|Enseignant[] $enseignants
 * @property Collection|Coupon[] $coupons
 *
 * @package App\Models
 */
class Devise extends Model
{
    use ScopeByEtablissement; // 👈 APPLICATION DU TRAIT POUR L'ISOLATION

    protected $table = 'devises';

    protected $casts = [
        'etablissement_id' => 'integer',
        'taux_change' => 'float',
        'est_devise_base' => 'boolean',
        'date_maj_taux' => 'datetime',
        'active' => 'boolean'
    ];

    protected $dates = [
        'date_maj_taux'
    ];

    protected $fillable = [
        'etablissement_id', // 👈 AJOUT
        'code',
        'nom',
        'symbole',
        'taux_change',
        'est_devise_base',
        'date_maj_taux',
        'active'
    ];

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Établissement propriétaire de cette devise
     */
    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class);
    }

    /**
     * Établissements qui utilisent cette devise comme devise de base
     */
    public function etablissements_devise_base()
    {
        return $this->hasMany(Etablissement::class, 'devise_base_id');
    }

    /**
     * Frais scolaires utilisant cette devise
     */
    public function frais_scolaires()
    {
        return $this->hasMany(FrScolaire::class);
    }

    /**
     * Paiements effectués dans cette devise
     */
    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    /**
     * Souscriptions utilisant cette devise
     */
    public function souscriptions()
    {
        return $this->hasMany(Souscription::class);
    }

    /**
     * Factures libellées dans cette devise
     */
    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    /**
     * Paiements de souscriptions dans cette devise
     */
    public function paiements_souscriptions()
    {
        return $this->hasMany(PaiementSouscription::class);
    }

    /**
     * Enseignants avec salaire dans cette devise
     */
    public function enseignants()
    {
        return $this->hasMany(Enseignant::class);
    }

    /**
     * Coupons avec réduction en montant fixe dans cette devise
     */
    public function coupons()
    {
        return $this->hasMany(Coupon::class);
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope pour les devises actives
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope pour les devises inactives
     */
    public function scopeInactive($query)
    {
        return $query->where('active', false);
    }

    /**
     * Scope pour la devise de base de l'établissement
     */
    public function scopeBaseDevise($query)
    {
        return $query->where('est_devise_base', true);
    }

    /**
     * Scope pour les devises secondaires (non base)
     */
    public function scopeSecondaire($query)
    {
        return $query->where('est_devise_base', false);
    }

    // ============================================
    // ATTRIBUTS PERSONNALISÉS
    // ============================================

    /**
     * Obtenir le libellé du statut
     */
    public function getStatutLabelAttribute(): string
    {
        return $this->active ? 'Active' : 'Inactive';
    }

    /**
     * Obtenir la couleur du statut
     */
    public function getStatutColorAttribute(): string
    {
        return $this->active ? 'success' : 'danger';
    }

    /**
     * Obtenir le libellé de devise de base
     */
    public function getEstDeviseBaseLabelAttribute(): string
    {
        return $this->est_devise_base ? 'Oui' : 'Non';
    }

    /**
     * Obtenir le taux formaté
     */
    public function getTauxFormateAttribute(): string
    {
        return number_format($this->taux_change, 4, ',', ' ');
    }

    /**
     * Obtenir la date de mise à jour formatée
     */
    public function getDateMajTauxFormateAttribute(): string
    {
        return $this->date_maj_taux ? $this->date_maj_taux->format('d/m/Y H:i') : 'Jamais';
    }

    /**
     * Vérifier si la devise peut être supprimée
     */
    public function getCanDeleteAttribute(): bool
    {
        return !($this->paiements()->exists() || 
                 $this->frais_scolaires()->exists() || 
                 $this->souscriptions()->exists() ||
                 $this->factures()->exists() ||
                 $this->enseignants()->exists() ||
                 $this->coupons()->exists());
    }

    /**
     * Compter les utilisations de cette devise
     */
    public function getUtilisationsCountAttribute(): array
    {
        return [
            'paiements' => $this->paiements()->count(),
            'frais_scolaires' => $this->frais_scolaires()->count(),
            'souscriptions' => $this->souscriptions()->count(),
            'factures' => $this->factures()->count(),
            'enseignants' => $this->enseignants()->count(),
            'coupons' => $this->coupons()->count(),
            'etablissements' => $this->etablissements_devise_base()->count(),
        ];
    }

    // ============================================
    // MÉTHODES
    // ============================================

    /**
     * Définir comme devise de base (désactive les autres du même établissement)
     */
    public function setAsBase(): bool
    {
        if ($this->est_devise_base) {
            return true;
        }

        return DB::transaction(function () {
            // Désactiver les autres devises de base du même établissement
            static::where('etablissement_id', $this->etablissement_id)
                ->where('est_devise_base', true)
                ->where('id', '!=', $this->id)
                ->update(['est_devise_base' => false]);

            $this->est_devise_base = true;
            
            // Log manuel
            Log::info('Devise définie comme base', [
                'devise_id' => $this->id,
                'code' => $this->code,
                'etablissement_id' => $this->etablissement_id
            ]);
            
            return $this->save();
        });
    }

    /**
     * Mettre à jour le taux de change
     */
    public function updateTaux(float $nouveauTaux): bool
    {
        $ancienTaux = $this->taux_change;
        $this->taux_change = $nouveauTaux;
        $this->date_maj_taux = now();
        
        $saved = $this->save();
        
        if ($saved) {
            // Log manuel
            Log::info('Taux de change mis à jour', [
                'devise_id' => $this->id,
                'code' => $this->code,
                'ancien_taux' => $ancienTaux,
                'nouveau_taux' => $nouveauTaux,
                'etablissement_id' => $this->etablissement_id
            ]);
        }
        
        return $saved;
    }

    /**
     * Convertir un montant depuis cette devise vers une autre
     */
    public function convertTo(float $montant, Devise $deviseCible): float
    {
        // Conversion via la devise de base de l'établissement
        $montantEnBase = $montant / $this->taux_change;
        return $montantEnBase * $deviseCible->taux_change;
    }

    /**
     * Convertir un montant depuis une autre devise vers celle-ci
     */
    public function convertFrom(float $montant, Devise $deviseSource): float
    {
        return $deviseSource->convertTo($montant, $this);
    }

    /**
     * Activer la devise
     */
    public function activate(): bool
    {
        $this->active = true;
        
        $saved = $this->save();
        
        if ($saved) {
            Log::info('Devise activée', [
                'devise_id' => $this->id,
                'code' => $this->code,
                'etablissement_id' => $this->etablissement_id
            ]);
        }
        
        return $saved;
    }

    /**
     * Désactiver la devise
     */
    public function deactivate(): bool
    {
        if ($this->est_devise_base) {
            Log::warning('Tentative de désactivation de la devise de base', [
                'devise_id' => $this->id,
                'code' => $this->code,
                'etablissement_id' => $this->etablissement_id
            ]);
            throw new \Exception('Impossible de désactiver la devise de base');
        }
        
        $this->active = false;
        
        $saved = $this->save();
        
        if ($saved) {
            Log::info('Devise désactivée', [
                'devise_id' => $this->id,
                'code' => $this->code,
                'etablissement_id' => $this->etablissement_id
            ]);
        }
        
        return $saved;
    }

    /**
     * Vérifier si la devise est utilisée
     */
    public function isUsed(): bool
    {
        return $this->paiements()->exists() || 
               $this->frais_scolaires()->exists() || 
               $this->souscriptions()->exists() ||
               $this->factures()->exists() ||
               $this->enseignants()->exists() ||
               $this->coupons()->exists() ||
               $this->etablissements_devise_base()->exists();
    }

    // ============================================
    // BOOT
    // ============================================

    protected static function boot()
    {
        parent::boot();

        // ✅ S'assurer qu'une seule devise de base par établissement
        static::saving(function ($devise) {
            if ($devise->est_devise_base && $devise->isDirty('est_devise_base')) {
                static::where('etablissement_id', $devise->etablissement_id)
                    ->where('est_devise_base', true)
                    ->where('id', '!=', $devise->id)
                    ->update(['est_devise_base' => false]);
            }
        });

        // ✅ Vérifier avant suppression
        static::deleting(function ($devise) {
            if ($devise->paiements()->exists()) {
                throw new \Exception('Impossible de supprimer une devise utilisée dans des paiements');
            }
            if ($devise->frais_scolaires()->exists()) {
                throw new \Exception('Impossible de supprimer une devise utilisée dans des frais scolaires');
            }
            if ($devise->souscriptions()->exists()) {
                throw new \Exception('Impossible de supprimer une devise utilisée dans des souscriptions');
            }
            if ($devise->factures()->exists()) {
                throw new \Exception('Impossible de supprimer une devise utilisée dans des factures');
            }
            if ($devise->enseignants()->exists()) {
                throw new \Exception('Impossible de supprimer une devise utilisée pour des salaires');
            }
            if ($devise->etablissements_devise_base()->exists()) {
                throw new \Exception('Impossible de supprimer une devise utilisée comme devise de base par des établissements');
            }
        });

        // ✅ Logguer les actions importantes (sans activity)
        static::created(function ($devise) {
            Log::info('Devise créée', [
                'devise_id' => $devise->id,
                'code' => $devise->code,
                'etablissement_id' => $devise->etablissement_id
            ]);
        });

        static::updated(function ($devise) {
            if ($devise->wasChanged('est_devise_base')) {
                Log::info('Statut de devise de base modifié', [
                    'devise_id' => $devise->id,
                    'code' => $devise->code,
                    'est_devise_base' => $devise->est_devise_base,
                    'etablissement_id' => $devise->etablissement_id
                ]);
            }
            
            if ($devise->wasChanged('taux_change')) {
                Log::info('Taux de change modifié', [
                    'devise_id' => $devise->id,
                    'code' => $devise->code,
                    'ancien_taux' => $devise->getOriginal('taux_change'),
                    'nouveau_taux' => $devise->taux_change,
                    'etablissement_id' => $devise->etablissement_id
                ]);
            }
            
            if ($devise->wasChanged('active')) {
                Log::info('Statut actif modifié', [
                    'devise_id' => $devise->id,
                    'code' => $devise->code,
                    'active' => $devise->active,
                    'etablissement_id' => $devise->etablissement_id
                ]);
            }
        });

        static::deleted(function ($devise) {
            Log::info('Devise supprimée', [
                'devise_id' => $devise->id,
                'code' => $devise->code,
                'etablissement_id' => $devise->etablissement_id
            ]);
        });
    }
}