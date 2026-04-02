<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Classe PawaPayTransaction
 * 
 * Table associée : pawapay_transactions
 * 
 * @property int $id
 * @property string $reference Référence unique de la transaction
 * @property string|null $transaction_id ID transaction PawaPay
 * @property string $type Type: deposit, payout, refund
 * @property float $amount Montant de la transaction
 * @property string $currency Devise (CDF, USD)
 * @property string|null $operator_id ID opérateur Mobile Money
 * @property string|null $payer_id Numéro de téléphone du payeur
 * @property string|null $beneficiary_id Numéro de téléphone du bénéficiaire
 * @property string $status Statut: pending, success, failed, expired, cancelled, refunded
 * @property array|null $metadata Métadonnées supplémentaires
 * @property array|null $callback_data Données reçues du callback
 * @property int|null $paiement_souscription_id ID paiement souscription associé
 * @property int|null $facture_id ID facture associée
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class PawaPayTransaction extends Model
{
    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'pawapay_transactions';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'reference',
        'transaction_id',
        'type',
        'amount',
        'currency',
        'operator_id',
        'payer_id',
        'beneficiary_id',
        'status',
        'metadata',
        'callback_data',
        'paiement_souscription_id',
        'facture_id',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
        'callback_data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Les types de transaction possibles.
     */
    public const TYPE_DEPOSIT = 'deposit';
    public const TYPE_PAYOUT = 'payout';
    public const TYPE_REFUND = 'refund';

    /**
     * Les statuts possibles.
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED = 'failed';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_REFUNDED = 'refunded';

    /**
     * Relation avec le paiement de souscription.
     */
    public function paiementSouscription(): BelongsTo
    {
        return $this->belongsTo(PaiementSouscription::class, 'paiement_souscription_id');
    }

    /**
     * Relation avec la facture.
     */
    public function facture(): BelongsTo
    {
        return $this->belongsTo(Facture::class, 'facture_id');
    }

    /**
     * Vérifie si la transaction est un dépôt.
     */
    public function isDeposit(): bool
    {
        return $this->type === self::TYPE_DEPOSIT;
    }

    /**
     * Vérifie si la transaction est un paiement sortant.
     */
    public function isPayout(): bool
    {
        return $this->type === self::TYPE_PAYOUT;
    }

    /**
     * Vérifie si la transaction est un remboursement.
     */
    public function isRefund(): bool
    {
        return $this->type === self::TYPE_REFUND;
    }

    /**
     * Vérifie si la transaction est en attente.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Vérifie si la transaction a réussi.
     */
    public function isSuccess(): bool
    {
        return $this->status === self::STATUS_SUCCESS;
    }

    /**
     * Vérifie si la transaction a échoué.
     */
    public function isFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    /**
     * Vérifie si la transaction a expiré.
     */
    public function isExpired(): bool
    {
        return $this->status === self::STATUS_EXPIRED;
    }

    /**
     * Vérifie si la transaction a été annulée.
     */
    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Vérifie si la transaction a été remboursée.
     */
    public function isRefunded(): bool
    {
        return $this->status === self::STATUS_REFUNDED;
    }

    /**
     * Récupère le numéro de téléphone (payeur ou bénéficiaire selon le type).
     */
    public function getPhoneNumber(): ?string
    {
        if ($this->isDeposit()) {
            return $this->payer_id;
        }
        return $this->beneficiary_id;
    }

    /**
     * Récupère le montant formaté.
     */
    public function getFormattedAmount(): string
    {
        return number_format($this->amount, 0, ',', ' ') . ' ' . $this->currency;
    }

    /**
     * Récupère le libellé du statut.
     */
    public function getStatusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'En attente',
            self::STATUS_SUCCESS => 'Réussi',
            self::STATUS_FAILED => 'Échoué',
            self::STATUS_EXPIRED => 'Expiré',
            self::STATUS_CANCELLED => 'Annulé',
            self::STATUS_REFUNDED => 'Remboursé',
            default => $this->status,
        };
    }

    /**
     * Récupère la classe CSS du badge pour le statut.
     */
    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-warning',
            self::STATUS_SUCCESS => 'bg-success',
            self::STATUS_FAILED => 'bg-danger',
            self::STATUS_EXPIRED => 'bg-secondary',
            self::STATUS_CANCELLED => 'bg-dark',
            self::STATUS_REFUNDED => 'bg-info',
            default => 'bg-secondary',
        };
    }

    /**
     * Récupère le libellé du type.
     */
    public function getTypeLabel(): string
    {
        return match ($this->type) {
            self::TYPE_DEPOSIT => 'Dépôt',
            self::TYPE_PAYOUT => 'Paiement sortant',
            self::TYPE_REFUND => 'Remboursement',
            default => $this->type,
        };
    }

    /**
     * Scope pour les transactions réussies.
     */
    public function scopeSuccess($query)
    {
        return $query->where('status', self::STATUS_SUCCESS);
    }

    /**
     * Scope pour les transactions en attente.
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope pour les dépôts.
     */
    public function scopeDeposits($query)
    {
        return $query->where('type', self::TYPE_DEPOSIT);
    }

    /**
     * Scope pour les paiements sortants.
     */
    public function scopePayouts($query)
    {
        return $query->where('type', self::TYPE_PAYOUT);
    }

    /**
     * Scope par référence.
     */
    public function scopeByReference($query, string $reference)
    {
        return $query->where('reference', $reference);
    }

    /**
     * Scope par opérateur.
     */
    public function scopeByOperator($query, string $operatorId)
    {
        return $query->where('operator_id', $operatorId);
    }

    /**
     * Scope par période.
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }
}