<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Souscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'souscriptions';

    protected $fillable = [
        'etablissement_id',
        'plan_id',
        'numero_souscription',
        'date_debut',
        'date_fin',
        'date_prochaine_facture',
        'statut',
        'mode_paiement',
        'montant_souscrit',
        'devise_id',
        'periode_essai_fin',
        'date_resiliation',
        'motif_resiliation',
        'auto_renouvellement',
        'derniere_notification',
        'notes'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'date_prochaine_facture' => 'date',
        'periode_essai_fin' => 'date',
        'date_resiliation' => 'datetime',
        'derniere_notification' => 'datetime',
        'montant_souscrit' => 'decimal:2',
        'auto_renouvellement' => 'boolean'
    ];

    const STATUTS = [
        'active' => 'Active',
        'en_attente' => 'En attente',
        'suspendue' => 'Suspendue',
        'expiree' => 'Expirée',
        'resiliee' => 'Résiliée',
        'periode_essai' => 'Période d\'essai'
    ];

    const MODES_PAIEMENT = [
        'mensuel' => 'Mensuel',
        'annuel' => 'Annuel'
    ];

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($souscription) {
            if (empty($souscription->numero_souscription)) {
                $souscription->numero_souscription = static::genererNumeroSouscription();
            }
        });
    }

    /**
     * Génère un numéro de souscription unique
     */
    public static function genererNumeroSouscription()
    {
        $prefix = 'SUB';
        $date = date('Ymd');
        $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        $numero = $prefix . '-' . $date . '-' . $random;
        
        while (static::where('numero_souscription', $numero)->exists()) {
            $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $numero = $prefix . '-' . $date . '-' . $random;
        }
        
        return $numero;
    }

    // ==========================================
    // RELATIONS
    // ==========================================

    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    public function devise()
    {
        return $this->belongsTo(Devise::class, 'devise_id');
    }

    public function factures()
    {
        return $this->hasMany(Facture::class, 'souscription_id');
    }

    public function paiements()
    {
        return $this->hasMany(PaiementSouscription::class, 'souscription_id');
    }

    public function historique()
    {
        return $this->hasMany(HistoriqueSouscription::class, 'souscription_id');
    }

    // ==========================================
    // MÉTHODES DE VÉRIFICATION
    // ==========================================

    public function estActive()
    {
        return $this->statut === 'active' && $this->date_fin >= Carbon::today();
    }

    public function estEnPeriodeEssai()
    {
        return $this->statut === 'periode_essai' && 
               $this->periode_essai_fin && 
               $this->periode_essai_fin >= Carbon::today();
    }

    public function estExpiree()
    {
        return $this->date_fin < Carbon::today() && $this->statut !== 'resiliee';
    }

    public function estSuspendue()
    {
        return $this->statut === 'suspendue';
    }

    public function derniereFactureImpayee()
    {
        return $this->factures()
            ->where('statut_paiement', 'impayee')
            ->latest('date_echeance')
            ->first();
    }

    // ==========================================
    // MÉTHODES DE CALCUL
    // ==========================================

    /**
     * Calcule la nouvelle date de fin après un paiement
     * 
     * @param float $montantPaye Montant payé
     * @param string $dateDebut Date de début pour le calcul (null = date_fin actuelle ou aujourd'hui)
     * @return Carbon
     */
    public function calculerNouvelleDateFin($montantPaye, $dateDebut = null)
    {
        $prixMensuel = (float) $this->montant_souscrit;
        
        // Déterminer la date de début
        if (!$dateDebut) {
            if ($this->estActive() && $this->date_fin->isFuture()) {
                // Abonnement actif : on prolonge à partir de la date_fin
                $dateDebut = $this->date_fin;
            } else {
                // Abonnement expiré/suspendu : on prolonge à partir d'aujourd'hui
                $dateDebut = Carbon::today();
            }
        } else {
            $dateDebut = Carbon::parse($dateDebut);
        }
        
        // Calculer le nombre de mois payés
        $nombreMois = floor($montantPaye / $prixMensuel);
        $reste = $montantPaye % $prixMensuel;
        
        // Calculer la nouvelle date
        $nouvelleDate = $dateDebut->copy()->addMonths($nombreMois);
        
        // Si reste, ajouter des jours au prorata (30 jours par mois)
        if ($reste > 0) {
            $joursSupp = floor(($reste / $prixMensuel) * 30);
            $nouvelleDate = $nouvelleDate->addDays($joursSupp);
        }
        
        return $nouvelleDate;
    }

    /**
     * Calcule le nombre de mois payés
     * 
     * @param float $montantPaye
     * @return int
     */
    public function calculerNombreMoisPayes($montantPaye)
    {
        $prixMensuel = (float) $this->montant_souscrit;
        return floor($montantPaye / $prixMensuel);
    }

    /**
     * Calcule le reste à payer après paiement
     * 
     * @param float $montantPaye
     * @return float
     */
    public function calculerResteApresPaiement($montantPaye)
    {
        $prixMensuel = (float) $this->montant_souscrit;
        $nombreMois = $this->calculerNombreMoisPayes($montantPaye);
        $montantUtilise = $nombreMois * $prixMensuel;
        return $montantPaye - $montantUtilise;
    }

    // ==========================================
    // MÉTHODES DE PROLONGATION
    // ==========================================

    /**
     * Prolonge l'abonnement après un paiement
     * 
     * @param float $montantPaye
     * @param string $modePaiement
     * @param string $reference
     * @param int|null $utilisateurId
     * @return array
     */
    public function prolongerApresPaiement($montantPaye, $modePaiement, $reference, $utilisateurId = null)
    {
        $prixMensuel = (float) $this->montant_souscrit;
        $prixAnnuel = $prixMensuel * 12;
        
        // Déterminer la date de début et le type de prolongation
        if ($this->estActive() && $this->date_fin->isFuture()) {
            // Cas 1: Abonnement actif - on prolonge à partir de la date_fin
            $dateDebut = $this->date_fin;
            $typeProlongation = 'extension';
            $message = "Prolongation de l'abonnement actif";
        } elseif ($this->estExpiree()) {
            // Cas 2: Abonnement expiré - on réactive à partir d'aujourd'hui
            $dateDebut = Carbon::today();
            $typeProlongation = 'reactivation';
            $message = "Réactivation après expiration";
        } elseif ($this->estSuspendue()) {
            // Cas 3: Abonnement suspendu - on réactive à partir d'aujourd'hui
            $dateDebut = Carbon::today();
            $typeProlongation = 'reprise';
            $message = "Reprise après suspension";
        } else {
            // Cas 4: Autres cas - on prolonge à partir d'aujourd'hui
            $dateDebut = Carbon::today();
            $typeProlongation = 'creation';
            $message = "Premier paiement";
        }
        
        // Calculer la nouvelle date
        $nouvelleDate = $this->calculerNouvelleDateFin($montantPaye, $dateDebut);
        $nombreMois = $this->calculerNombreMoisPayes($montantPaye);
        $reste = $this->calculerResteApresPaiement($montantPaye);
        
        // Enregistrer les détails
        $details = [
            'montant_paye' => $montantPaye,
            'nombre_mois' => $nombreMois,
            'prix_mensuel' => $prixMensuel,
            'date_debut_calcul' => $dateDebut->format('Y-m-d'),
            'ancienne_date_fin' => $this->date_fin ? $this->date_fin->format('Y-m-d') : null,
            'nouvelle_date_fin' => $nouvelleDate->format('Y-m-d'),
            'type_prolongation' => $typeProlongation,
            'reference_paiement' => $reference,
            'mode_paiement' => $modePaiement,
            'reste' => $reste,
            'message' => $message
        ];
        
        // Mettre à jour la souscription
        $this->update([
            'statut' => 'active',
            'date_fin' => $nouvelleDate,
            'auto_renouvellement' => true,
            'date_resiliation' => null,
            'motif_resiliation' => null
        ]);
        
        // Enregistrer dans l'historique
        HistoriqueSouscription::create([
            'souscription_id' => $this->id,
            'etablissement_id' => $this->etablissement_id,
            'action' => 'prolongation',
            'utilisateur_id' => $utilisateurId ?? Auth::id(),
            'motif' => "Paiement de " . number_format($montantPaye, 0, ',', ' ') . " " . ($this->devise->code ?? 'CDF') . " - +{$nombreMois} mois",
            'details' => json_encode($details, JSON_UNESCAPED_UNICODE),
            'date_action' => now()
        ]);
        
        return [
            'success' => true,
            'ancienne_date_fin' => $dateDebut,
            'nouvelle_date_fin' => $nouvelleDate,
            'nombre_mois_ajoutes' => $nombreMois,
            'reste' => $reste,
            'type' => $typeProlongation,
            'message' => $message
        ];
    }

    /**
     * Prolonge l'abonnement d'un nombre de mois donné
     * 
     * @param int $nombreMois
     * @param string $motif
     * @param int|null $utilisateurId
     * @return array
     */
    public function prolongerMois($nombreMois, $motif, $utilisateurId = null)
    {
        $prixMensuel = (float) $this->montant_souscrit;
        $montant = $nombreMois * $prixMensuel;
        
        $ancienneDateFin = $this->date_fin;
        
        if ($this->estActive() && $this->date_fin->isFuture()) {
            $nouvelleDateFin = $this->date_fin->copy()->addMonths($nombreMois);
        } else {
            $nouvelleDateFin = Carbon::today()->addMonths($nombreMois);
        }
        
        $this->update([
            'date_fin' => $nouvelleDateFin,
            'statut' => 'active',
            'auto_renouvellement' => true
        ]);
        
        HistoriqueSouscription::create([
            'souscription_id' => $this->id,
            'etablissement_id' => $this->etablissement_id,
            'action' => 'prolongation',
            'utilisateur_id' => $utilisateurId ?? Auth::id(),
            'motif' => $motif . " - Prolongation de {$nombreMois} mois",
            'details' => json_encode([
                'nombre_mois' => $nombreMois,
                'montant' => $montant,
                'ancienne_date_fin' => $ancienneDateFin,
                'nouvelle_date_fin' => $nouvelleDateFin
            ]),
            'date_action' => now()
        ]);
        
        return [
            'success' => true,
            'ancienne_date_fin' => $ancienneDateFin,
            'nouvelle_date_fin' => $nouvelleDateFin,
            'nombre_mois' => $nombreMois,
            'montant' => $montant
        ];
    }

    // ==========================================
    // MÉTHODES DE GESTION
    // ==========================================

    /**
     * Suspend la souscription
     */
    public function suspendre($motif = null, $utilisateurId = null)
    {
        $ancienStatut = $this->statut;
        
        $this->update([
            'statut' => 'suspendue',
            'motif_resiliation' => $motif ?? 'Suspension administrative'
        ]);
        
        HistoriqueSouscription::create([
            'souscription_id' => $this->id,
            'etablissement_id' => $this->etablissement_id,
            'action' => 'suspension',
            'utilisateur_id' => $utilisateurId ?? Auth::id(),
            'motif' => $motif ?? 'Suspension administrative',
            'details' => json_encode(['ancien_statut' => $ancienStatut]),
            'date_action' => now()
        ]);
        
        return $this;
    }

    /**
     * Active la souscription
     */
    public function activer($motif = null, $utilisateurId = null)
    {
        $ancienStatut = $this->statut;
        
        $this->update([
            'statut' => 'active',
            'motif_resiliation' => null
        ]);
        
        HistoriqueSouscription::create([
            'souscription_id' => $this->id,
            'etablissement_id' => $this->etablissement_id,
            'action' => 'activation',
            'utilisateur_id' => $utilisateurId ?? Auth::id(),
            'motif' => $motif ?? 'Activation manuelle',
            'details' => json_encode(['ancien_statut' => $ancienStatut]),
            'date_action' => now()
        ]);
        
        return $this;
    }

    /**
     * Résilie la souscription
     */
    public function resilier($motif, $utilisateurId = null)
    {
        $ancienStatut = $this->statut;
        
        $this->update([
            'statut' => 'resiliee',
            'date_resiliation' => now(),
            'motif_resiliation' => $motif,
            'auto_renouvellement' => false
        ]);
        
        HistoriqueSouscription::create([
            'souscription_id' => $this->id,
            'etablissement_id' => $this->etablissement_id,
            'action' => 'resiliation',
            'utilisateur_id' => $utilisateurId ?? Auth::id(),
            'motif' => $motif,
            'details' => json_encode(['ancien_statut' => $ancienStatut]),
            'date_action' => now()
        ]);
        
        return $this;
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopeActives($query)
    {
        return $query->where('statut', 'active')
                     ->whereDate('date_fin', '>=', Carbon::today());
    }

    public function scopeExpirees($query)
    {
        return $query->whereDate('date_fin', '<', Carbon::today())
                     ->where('statut', '!=', 'resiliee');
    }

    public function scopeEnPeriodeEssai($query)
    {
        return $query->where('statut', 'periode_essai')
                     ->where('periode_essai_fin', '>=', Carbon::today());
    }

    public function scopeSuspendues($query)
    {
        return $query->where('statut', 'suspendue');
    }

    public function scopeResiliees($query)
    {
        return $query->where('statut', 'resiliee');
    }

    public function scopeExpirantBientot($query, $jours = 30)
    {
        $seuil = Carbon::today()->addDays($jours);
        return $query->where('statut', 'active')
                     ->whereDate('date_fin', '<=', $seuil)
                     ->whereDate('date_fin', '>=', Carbon::today());
    }

    // ==========================================
    // ATTRIBUTS ACCESSORS
    // ==========================================

    public function getStatutLibelleAttribute()
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    public function getStatutColorAttribute()
    {
        return match($this->statut) {
            'active' => 'success',
            'periode_essai' => 'info',
            'suspendue' => 'warning',
            'expiree', 'resiliee' => 'danger',
            default => 'secondary'
        };
    }

    public function getJoursRestantsAttribute()
    {
        if ($this->date_fin < Carbon::today()) {
            return 0;
        }
        
        return Carbon::today()->diffInDays($this->date_fin);
    }

    public function getEstExpireeAttribute()
    {
        return $this->estExpiree();
    }
    // app/Models/Souscription.php


    public function getEstActiveAttribute()
    {
        return $this->estActive();
    }

   public function getMontantMensuelFormateAttribute()
    {
        $montant = (float) $this->montant_souscrit;
        $deviseCode = $this->devise ? $this->devise->code : ($this->devise_id == 1 ? 'USD' : 'CDF');
        
        return number_format($montant, 0, ',', ' ') . ' ' . $deviseCode;
    }
}