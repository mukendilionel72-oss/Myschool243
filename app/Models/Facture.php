<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{

    use HasFactory;

    protected $table = 'factures';

    protected $fillable = [
        'souscription_id',
        'etablissement_id',
        'numero_facture',
        'date_facture',
        'date_echeance',
        'periode_debut',
        'periode_fin',
        'montant_ht',
        'montant_tva',
        'montant_ttc',
        'devise_id',
        'statut_paiement',
        'mode_paiement',
        'date_paiement',
        'transaction_id',
        'chemin_fichier',
        'notes'
    ];

    protected $casts = [
        'date_facture' => 'date',
        'date_echeance' => 'date',
        'periode_debut' => 'date',
        'periode_fin' => 'date',
        'date_paiement' => 'datetime',
        'montant_ht' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2'
    ];

    const STATUTS_PAIEMENT = [
        'impayee' => 'Impayée',
        'payee' => 'Payée',
        'partielle' => 'Partielle',
        'annulee' => 'Annulée',
        'en_attente' => 'En attente'
    ];

    const MODES_PAIEMENT = [
        'carte_bancaire' => 'Carte bancaire',
        'virement' => 'Virement',
        'mobile_money' => 'Mobile Money',
        'cash' => 'Espèces',
        'prelevement' => 'Prélèvement'
    ];

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($facture) {
            if (empty($facture->numero_facture)) {
                $facture->numero_facture = static::genererNumeroFacture();
            }
        });
    }

    /**
     * Génère un numéro de facture unique
     */
    public static function genererNumeroFacture()
    {
        $prefix = 'FAC';
        $date = date('Ymd');
        $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        $numero = $prefix . '-' . $date . '-' . $random;
        
        while (static::where('numero_facture', $numero)->exists()) {
            $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $numero = $prefix . '-' . $date . '-' . $random;
        }
        
        return $numero;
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
     * Relation avec la devise
     */
    public function devise()
    {
        return $this->belongsTo(Devise::class, 'devise_id');
    }

    /**
     * Relation avec les paiements
     */
    public function paiements()
    {
        return $this->hasMany(PaiementSouscription::class, 'facture_id');
    }

    /**
     * Vérifie si la facture est payée
     */
    public function estPayee()
    {
        return $this->statut_paiement === 'payee';
    }

    /**
     * Vérifie si la facture est en retard
     */
    public function estEnRetard()
    {
        return $this->statut_paiement === 'impayee' && $this->date_echeance < now();
    }

    /**
     * Calcule le nombre de jours de retard
     */
    public function getJoursRetardAttribute()
    {
        if (!$this->estEnRetard()) {
            return 0;
        }
        
        return $this->date_echeance->diffInDays(now());
    }

    /**
     * Marque la facture comme payée
     */
    public function marquerPayee($modePaiement, $transactionId = null)
    {
        $this->update([
            'statut_paiement' => 'payee',
            'mode_paiement' => $modePaiement,
            'date_paiement' => now(),
            'transaction_id' => $transactionId
        ]);
    }

   /**
 * Récupère le montant TTC formaté
 */
public function getMontantTtcFormateAttribute(): string
{
    $montant = (float) ($this->montant_ttc ?? 0);
    $devise = $this->devise->code ?? 'FC';
    
    return number_format($montant, 0, ',', ' ') . ' ' . $devise;
}
    /**
     * Récupère le libellé du statut
     */
    public function getStatutLibelleAttribute()
    {
        return self::STATUTS_PAIEMENT[$this->statut_paiement] ?? $this->statut_paiement;
    }

    /**
     * Récupère la couleur du statut
     */
    public function getStatutColorAttribute()
    {
        return match($this->statut_paiement) {
            'payee' => 'success',
            'partielle' => 'info',
            'en_attente' => 'warning',
            'impayee' => $this->estEnRetard() ? 'danger' : 'secondary',
            'annulee' => 'dark',
            default => 'secondary'
        };
    }

    /**
     * Scope pour les factures impayées
     */
    public function scopeImpayees($query)
    {
        return $query->where('statut_paiement', 'impayee');
    }

    /**
     * Scope pour les factures en retard
     */
    public function scopeEnRetard($query)
    {
        return $query->where('statut_paiement', 'impayee')
                     ->where('date_echeance', '<', now());
    }

    /**
     * Scope pour les factures du mois
     */
    public function scopeDuMois($query, $mois = null, $annee = null)
    {
        $mois = $mois ?? now()->month;
        $annee = $annee ?? now()->year;
        
        return $query->whereMonth('date_facture', $mois)
                     ->whereYear('date_facture', $annee);
    }
}