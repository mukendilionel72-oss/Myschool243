<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ScopeByEtablissement;

class PaiementSouscription extends Model
{
    use HasFactory, ScopeByEtablissement;

    /**
     * Nom de la table
     */
    protected $table = 'paiements_souscriptions';

    /**
     * Attributs assignables en masse
     */
    protected $fillable = [
        'facture_id',
        'souscription_id',
        'etablissement_id',
        'montant',
        'devise_id',
        'mode_paiement',
        'reference_paiement',
        'date_paiement',
        'statut',
        'details'
    ];

    /**
     * Cast des attributs
     */
    protected $casts = [
        'montant' => 'decimal:2',
        'date_paiement' => 'datetime',
        'details' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Statuts de paiement disponibles
     */
    const STATUTS = [
        'reussi' => 'Réussi',
        'echoue' => 'Échoué',
        'en_attente' => 'En attente',
        'rembourse' => 'Remboursé'
    ];

    /**
     * Modes de paiement disponibles
     */
    const MODES_PAIEMENT = [
        'carte_bancaire' => 'Carte Bancaire',
        'virement' => 'Virement Bancaire',
        'mobile_money' => 'Mobile Money',
        'cash' => 'Espèces',
        'prelevement' => 'Prélèvement Automatique'
    ];

    // ==========================================
    // RELATIONS
    // ==========================================

    /**
     * Relation avec la facture
     */
    public function facture()
    {
        return $this->belongsTo(Facture::class, 'facture_id');
    }

    /**
     * Relation avec la souscription
     */
    public function souscription()
    {
        return $this->belongsTo(Souscription::class, 'souscription_id');
    }

    /**
     * Relation avec l'établissement
     */
    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }
    /**
     * Relation avec les paiements de souscriptions
     */
    public function paiementsSouscriptions()
    {
        return $this->hasMany(PaiementSouscription::class, 'etablissement_id');
    }
    /**
     * Relation avec la devise
     */
    public function devise()
    {
        return $this->belongsTo(Devise::class, 'devise_id');
    }

    // ==========================================
    // SCOPES
    // ==========================================

    /**
     * Scope pour les paiements réussis
     */
    public function scopeReussis($query)
    {
        return $query->where('statut', 'reussi');
    }

    /**
     * Scope pour les paiements échoués
     */
    public function scopeEchoues($query)
    {
        return $query->where('statut', 'echoue');
    }

    /**
     * Scope pour les paiements en attente
     */
    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    /**
     * Scope pour les paiements remboursés
     */
    public function scopeRembourses($query)
    {
        return $query->where('statut', 'rembourse');
    }

    /**
     * Scope pour filtrer par mode de paiement
     */
    public function scopeParMode($query, $mode)
    {
        return $query->where('mode_paiement', $mode);
    }

    /**
     * Scope pour les paiements entre deux dates
     */
    public function scopeEntreDates($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('date_paiement', [$dateDebut, $dateFin]);
    }

    /**
     * Scope pour les paiements d'une période spécifique
     */
    public function scopeDuMois($query, $mois, $annee = null)
    {
        $annee = $annee ?? now()->year;
        return $query->whereYear('date_paiement', $annee)
                     ->whereMonth('date_paiement', $mois);
    }

    // ==========================================
    // ACCESSORS
    // ==========================================

    /**
     * Libellé du statut
     */
    public function getStatutLibelleAttribute()
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    /**
     * Couleur du statut pour l'affichage
     */
    public function getStatutColorAttribute()
    {
        return match($this->statut) {
            'reussi' => 'success',
            'en_attente' => 'warning',
            'echoue' => 'danger',
            'rembourse' => 'secondary',
            default => 'secondary'
        };
    }

    /**
     * Icône du statut
     */
    public function getStatutIconeAttribute()
    {
        return match($this->statut) {
            'reussi' => 'feather-check-circle',
            'en_attente' => 'feather-clock',
            'echoue' => 'feather-x-circle',
            'rembourse' => 'feather-rotate-ccw',
            default => 'feather-help-circle'
        };
    }

    /**
     * Libellé du mode de paiement
     */
    public function getModePaiementLibelleAttribute()
    {
        return self::MODES_PAIEMENT[$this->mode_paiement] ?? $this->mode_paiement;
    }

    /**
     * Icône du mode de paiement
     */
    public function getModePaiementIconeAttribute()
    {
        return match($this->mode_paiement) {
            'carte_bancaire' => 'feather-credit-card',
            'virement' => 'feather-repeat',
            'mobile_money' => 'feather-smartphone',
            'cash' => 'feather-dollar-sign',
            'prelevement' => 'feather-zap',
            default => 'feather-help-circle'
        };
    }

    /**
     * Montant formaté
     */
    public function getMontantFormateAttribute()
    {
        return number_format($this->montant, 0, ',', ' ') . ' ' . ($this->devise->code ?? 'CDF');
    }

    /**
     * Date de paiement formatée
     */
    public function getDatePaiementFormateeAttribute()
    {
        return $this->date_paiement ? $this->date_paiement->format('d/m/Y H:i') : '-';
    }

    /**
     * Date de paiement courte (jour/mois/année)
     */
    public function getDatePaiementCourteAttribute()
    {
        return $this->date_paiement ? $this->date_paiement->format('d/m/Y') : '-';
    }

    /**
     * Référence formatée
     */
    public function getReferenceFormateeAttribute()
    {
        return $this->reference_paiement ?? '-';
    }

    /**
     * Numéro de reçu formaté
     */
    public function getNumeroRecuAttribute()
    {
        return 'REC-' . $this->date_paiement->format('Ymd') . '-' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Détails du paiement (sécurisé)
     */
    public function getDetailsAttribute($value)
    {
        if (is_null($value)) {
            return [];
        }
        
        if (is_array($value)) {
            return $value;
        }
        
        return json_decode($value, true) ?? [];
    }

    // ==========================================
    // MUTATORS
    // ==========================================

    /**
     * Définit les détails comme JSON
     */
    public function setDetailsAttribute($value)
    {
        $this->attributes['details'] = is_array($value) ? json_encode($value) : $value;
    }

    // ==========================================
    // MÉTHODES MÉTIER
    // ==========================================

    /**
     * Vérifie si le paiement est réussi
     */
    public function estReussi(): bool
    {
        return $this->statut === 'reussi';
    }

    /**
     * Vérifie si le paiement est en attente
     */
    public function estEnAttente(): bool
    {
        return $this->statut === 'en_attente';
    }

    /**
     * Vérifie si le paiement a échoué
     */
    public function estEchoue(): bool
    {
        return $this->statut === 'echoue';
    }

    /**
     * Vérifie si le paiement est remboursé
     */
    public function estRembourse(): bool
    {
        return $this->statut === 'rembourse';
    }

    /**
     * Valide un paiement en attente
     */
    public function valider(?string $transactionId = null): bool
    {
        if ($this->statut !== 'en_attente') {
            return false;
        }
        
        $this->update([
            'statut' => 'reussi',
            'details' => array_merge($this->details, [
                'date_validation' => now(),
                'transaction_id' => $transactionId
            ])
        ]);
        
        // Mettre à jour la facture associée
        if ($this->facture) {
            $totalPaye = self::where('facture_id', $this->facture_id)
                ->where('statut', 'reussi')
                ->sum('montant');
            
            if ($totalPaye >= $this->facture->montant_ttc) {
                $this->facture->marquerPayee($this->mode_paiement, $transactionId);
            } elseif ($totalPaye > 0) {
                $this->facture->update([
                    'statut_paiement' => 'partielle',
                    'mode_paiement' => $this->mode_paiement,
                    'date_paiement' => now(),
                ]);
            }
        }
        
        return true;
    }

    /**
     * Refuse un paiement en attente
     */
    public function refuser(?string $motif = null): bool
    {
        if ($this->statut !== 'en_attente') {
            return false;
        }
        
        $this->update([
            'statut' => 'echoue',
            'details' => array_merge($this->details, [
                'date_refus' => now(),
                'motif_refus' => $motif
            ])
        ]);
        
        return true;
    }

    /**
     * Rembourse un paiement réussi
     */
    public function rembourser(?string $motif = null): bool
    {
        if ($this->statut !== 'reussi') {
            return false;
        }
        
        $this->update([
            'statut' => 'rembourse',
            'details' => array_merge($this->details, [
                'date_remboursement' => now(),
                'motif_remboursement' => $motif
            ])
        ]);
        
        // Mettre à jour la facture associée
        if ($this->facture) {
            $this->facture->update(['statut_paiement' => 'impayee']);
        }
        
        return true;
    }

    /**
     * Calcule le nombre de jours depuis le paiement
     */
    public function getJoursDepuisPaiementAttribute(): int
    {
        return $this->date_paiement->diffInDays(now());
    }

    /**
     * Vérifie si le paiement est récent (moins de 7 jours)
     */
    public function estRecenteAttribute(): bool
    {
        return $this->getJoursDepuisPaiementAttribute() <= 7;
    }

    // ==========================================
    // BOOT
    // ==========================================

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();
        
        // Générer automatiquement la référence si non fournie
        static::creating(function ($paiement) {
            if (empty($paiement->reference_paiement)) {
                $paiement->reference_paiement = 'PAY-' . date('Ymd') . '-' . strtoupper(uniqid());
            }
            
            if (empty($paiement->date_paiement)) {
                $paiement->date_paiement = now();
            }
        });
    }
}