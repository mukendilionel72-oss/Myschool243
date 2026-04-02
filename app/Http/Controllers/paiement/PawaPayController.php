<?php

namespace App\Services;

use App\Models\PawaPayTransaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;

class PawaPayService
{
    protected $apiKey;
    protected $baseUrl;
    protected $environment;
    protected $merchantId;

    public function __construct()
    {
        $this->apiKey = config('services.pawapay.api_key');
        $this->environment = config('services.pawapay.env', 'sandbox');
        
        // ✅ Correction des URLs
        $this->baseUrl = $this->environment === 'production' 
            ? config('services.pawapay.base_url', 'https://api.pawapay.io')
            : config('services.pawapay.sandbox_url', 'https://api.sandbox.pawapay.io');
        
        // Extraire le merchant ID du JWT
        $this->merchantId = $this->extractMerchantIdFromToken($this->apiKey);
        
        Log::info('🔵 PawaPayService initialisé', [
            'environment' => $this->environment,
            'baseUrl' => $this->baseUrl,
            'merchantId' => $this->merchantId
        ]);
    }

    /**
     * Extraire le merchant ID du token JWT
     */
    protected function extractMerchantIdFromToken($token): ?string
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return null;
        
        $payload = json_decode(base64_decode($parts[1]), true);
        return $payload['sub'] ?? null;
    }

    /**
     * Obtenir les headers d'authentification
     */
    protected function getHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    /**
     * Vérifier la disponibilité des opérateurs Mobile Money
     */
    public function getAvailableOperators(string $countryCode = 'CD'): array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->get($this->baseUrl . '/v2/active-conf');

            if ($response->successful()) {
                $data = $response->json();
                // Extraire les opérateurs pour le pays donné
                $countries = $data['countries'] ?? [];
                foreach ($countries as $country) {
                    if ($country['country'] === $countryCode) {
                        $providers = [];
                        foreach ($country['providers'] as $provider) {
                            $providers[] = [
                                'id' => $provider['provider'],
                                'name' => $provider['displayName'],
                                'logo' => $provider['logo'] ?? null,
                                'currencies' => $provider['currencies'] ?? []
                            ];
                        }
                        return $providers;
                    }
                }
                return [];
            }

            Log::error('PawaPay - Erreur récupération opérateurs', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            // ✅ Fallback pour le développement
            if (config('app.env') === 'local') {
                return [
                    ['id' => 'mpesa', 'name' => 'M-Pesa', 'logo' => null],
                    ['id' => 'airtel', 'name' => 'Airtel Money', 'logo' => null],
                    ['id' => 'orange', 'name' => 'Orange Money', 'logo' => null],
                ];
            }

            return [];
        } catch (Exception $e) {
            Log::error('PawaPay - Exception récupération opérateurs', [
                'message' => $e->getMessage()
            ]);
            
            if (config('app.env') === 'local') {
                return [
                    ['id' => 'mpesa', 'name' => 'M-Pesa', 'logo' => null],
                    ['id' => 'airtel', 'name' => 'Airtel Money', 'logo' => null],
                    ['id' => 'orange', 'name' => 'Orange Money', 'logo' => null],
                ];
            }
            return [];
        }
    }

    /**
     * Créer un dépôt (paiement entrant) avec enregistrement en base
     */
    public function createDeposit(array $data): array
    {
        $reference = $data['reference'] ?? $this->generateReference();
        
        // ✅ Mode développement : simuler un succès
        if (config('app.env') === 'local') {
            Log::warning('🔧 [PAIEMENT] MODE LOCAL: Simulation de paiement PawaPay', [
                'reference' => $reference,
                'amount' => $data['amount'],
                'operator' => $data['operator_id'],
                'phone' => $data['payer_id']
            ]);
            
            // Créer un enregistrement de transaction simulée
            $transaction = PawaPayTransaction::create([
                'reference' => $reference,
                'type' => 'deposit',
                'amount' => $data['amount'],
                'currency' => $data['currency'] ?? 'CDF',
                'operator_id' => $data['operator_id'],
                'payer_id' => $data['payer_id'],
                'status' => 'pending',
                'metadata' => $data['metadata'] ?? [],
                'paiement_souscription_id' => $data['metadata']['paiement_id'] ?? null,
            ]);
            
            return [
                'success' => true,
                'data' => [
                    'id' => 'SIM-' . $reference,
                    'reference' => $reference,
                    'status' => 'PENDING',
                    'message' => 'Mode test - paiement simulé'
                ],
                'transaction' => $transaction
            ];
        }
        
        // Créer l'enregistrement de la transaction en base (statut pending)
        $transaction = PawaPayTransaction::create([
            'reference' => $reference,
            'type' => 'deposit',
            'amount' => $data['amount'],
            'currency' => $data['currency'] ?? 'CDF',
            'operator_id' => $data['operator_id'],
            'payer_id' => $data['payer_id'],
            'status' => 'pending',
            'metadata' => $data['metadata'] ?? [],
            'paiement_souscription_id' => $data['metadata']['paiement_id'] ?? null,
        ]);

        $payload = [
            'merchantId' => $this->merchantId,
            'reference' => $reference,
            'amount' => (float) $data['amount'],
            'currency' => $data['currency'] ?? 'CDF',
            'operatorId' => $data['operator_id'],
            'payerId' => $data['payer_id'],
            'callbackUrl' => $data['callback_url'] ?? route('pawapay.callback'),
            'description' => $data['description'] ?? 'Paiement SchoolApp RDC',
            'metadata' => array_merge($data['metadata'] ?? [], [
                'transaction_id' => $transaction->id,
                'reference' => $reference
            ]),
        ];

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->post($this->baseUrl . '/v1/deposits', $payload);

            if ($response->successful()) {
                $responseData = $response->json();
                
                $transaction->update([
                    'transaction_id' => $responseData['id'] ?? null,
                    'status' => 'pending'
                ]);

                Log::info('PawaPay - Dépôt créé avec succès', [
                    'reference' => $reference,
                    'transaction_id' => $transaction->id,
                    'response' => $responseData
                ]);
                
                return [
                    'success' => true, 
                    'data' => $responseData,
                    'transaction' => $transaction
                ];
            }

            $transaction->update(['status' => 'failed']);

            Log::error('PawaPay - Erreur création dépôt', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'success' => false, 
                'message' => $response->json()['message'] ?? 'Erreur inconnue',
                'transaction' => $transaction
            ];
            
        } catch (Exception $e) {
            $transaction->update(['status' => 'failed']);
            
            Log::error('PawaPay - Exception création dépôt', [
                'message' => $e->getMessage(),
                'url' => $this->baseUrl
            ]);
            
            return [
                'success' => false, 
                'message' => $e->getMessage(),
                'transaction' => $transaction
            ];
        }
    }

    /**
     * Créer un paiement (envoi d'argent)
     */
    public function createPayout(array $data): array
    {
        $reference = $data['reference'] ?? $this->generateReference();
        
        $transaction = PawaPayTransaction::create([
            'reference' => $reference,
            'type' => 'payout',
            'amount' => $data['amount'],
            'currency' => $data['currency'] ?? 'CDF',
            'operator_id' => $data['operator_id'],
            'beneficiary_id' => $data['beneficiary_id'],
            'status' => 'pending',
            'metadata' => $data['metadata'] ?? [],
        ]);

        $payload = [
            'merchantId' => $this->merchantId,
            'reference' => $reference,
            'amount' => (float) $data['amount'],
            'currency' => $data['currency'] ?? 'CDF',
            'operatorId' => $data['operator_id'],
            'beneficiaryId' => $data['beneficiary_id'],
            'callbackUrl' => $data['callback_url'] ?? route('pawapay.callback'),
            'description' => $data['description'] ?? 'Remboursement SchoolApp RDC',
            'metadata' => array_merge($data['metadata'] ?? [], [
                'transaction_id' => $transaction->id
            ]),
        ];

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->post($this->baseUrl . '/v1/payouts', $payload);

            if ($response->successful()) {
                $responseData = $response->json();
                
                $transaction->update([
                    'transaction_id' => $responseData['id'] ?? null,
                    'status' => 'pending'
                ]);

                Log::info('PawaPay - Paiement créé avec succès', [
                    'reference' => $reference,
                    'response' => $responseData
                ]);
                
                return ['success' => true, 'data' => $responseData, 'transaction' => $transaction];
            }

            $transaction->update(['status' => 'failed']);

            Log::error('PawaPay - Erreur création paiement', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return ['success' => false, 'message' => $response->json()['message'] ?? 'Erreur inconnue'];
            
        } catch (Exception $e) {
            $transaction->update(['status' => 'failed']);
            
            Log::error('PawaPay - Exception création paiement', [
                'message' => $e->getMessage()
            ]);
            
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Mettre à jour le statut d'une transaction (appelé par le callback)
     */
    public function updateTransactionStatus(string $reference, string $status, array $callbackData = []): ?PawaPayTransaction
    {
        $transaction = PawaPayTransaction::where('reference', $reference)->first();
        
        if (!$transaction) {
            Log::error('PawaPay - Transaction non trouvée pour mise à jour', [
                'reference' => $reference
            ]);
            return null;
        }
        
        $mappedStatus = $this->mapStatus($status);
        
        $transaction->update([
            'status' => $mappedStatus,
            'callback_data' => $callbackData
        ]);
        
        Log::info('PawaPay - Transaction mise à jour', [
            'reference' => $reference,
            'old_status' => $transaction->getOriginal('status'),
            'new_status' => $mappedStatus
        ]);
        
        return $transaction->fresh();
    }

    /**
     * Vérifier le statut d'une transaction
     */
    public function getTransactionStatus(string $reference): array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->get($this->baseUrl . '/v1/transactions/' . $reference);

            if ($response->successful()) {
                $data = $response->json();
                
                // Mettre à jour la base locale
                $this->updateTransactionStatus($reference, $data['status'] ?? 'unknown', $data);
                
                return ['success' => true, 'data' => $data];
            }

            Log::error('PawaPay - Erreur vérification transaction', [
                'reference' => $reference,
                'status' => $response->status()
            ]);

            return ['success' => false, 'message' => 'Transaction non trouvée'];
            
        } catch (Exception $e) {
            Log::error('PawaPay - Exception vérification transaction', [
                'reference' => $reference,
                'message' => $e->getMessage()
            ]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Mapper le statut PawaPay vers notre statut interne
     */
    protected function mapStatus(string $pawaPayStatus): string
    {
        return match ($pawaPayStatus) {
            'SUCCESS', 'COMPLETED' => 'success',
            'FAILED' => 'failed',
            'EXPIRED' => 'expired',
            'CANCELLED' => 'cancelled',
            'REFUNDED' => 'refunded',
            default => 'pending',
        };
    }

    /**
     * Rembourser une transaction
     */
    public function refundTransaction(string $transactionId, array $data = []): array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->post($this->baseUrl . '/v1/transactions/' . $transactionId . '/refund', [
                    'reference' => $data['reference'] ?? $this->generateReference(),
                    'amount' => $data['amount'] ?? null,
                    'reason' => $data['reason'] ?? 'Remboursement demandé',
                ]);

            if ($response->successful()) {
                Log::info('PawaPay - Remboursement effectué', [
                    'transaction_id' => $transactionId,
                    'response' => $response->json()
                ]);
                return ['success' => true, 'data' => $response->json()];
            }

            return ['success' => false, 'message' => $response->json()['message'] ?? 'Erreur lors du remboursement'];
            
        } catch (Exception $e) {
            Log::error('PawaPay - Exception remboursement', [
                'transaction_id' => $transactionId,
                'message' => $e->getMessage()
            ]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Générer une référence unique
     */
    public function generateReference(): string
    {
        return 'SCH-' . date('Ymd') . '-' . strtoupper(Str::random(8));
    }

    /**
     * Vérifier si le service est opérationnel
     */
    public function healthCheck(): bool
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(10)
                ->get($this->baseUrl . '/v1/health');

            return $response->successful();
        } catch (Exception $e) {
            return false;
        }
    }
}