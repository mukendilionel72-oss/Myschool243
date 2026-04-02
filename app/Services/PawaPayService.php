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
        
        $this->baseUrl = $this->environment === 'production' 
            ? config('services.pawapay.base_url', 'https://api.pawapay.io')
            : config('services.pawapay.sandbox_url', 'https://api.sandbox.pawapay.io');
        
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
     * GET /v2/active-conf
     */
    public function getAvailableOperators(string $countryCode = 'COD'): array
    {
        try {
            Log::info('🔵 PawaPay - Appel API active-conf', [
                'url' => $this->baseUrl . '/v2/active-conf',
                'countryCode' => $countryCode
            ]);
            
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->get($this->baseUrl . '/v2/active-conf');

            if ($response->successful()) {
                $data = $response->json();
                $countries = $data['countries'] ?? [];
                
                Log::info('🔵 PawaPay - Pays disponibles', [
                    'available' => array_column($countries, 'country')
                ]);
                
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
                        Log::info('🔵 PawaPay - Opérateurs trouvés', [
                            'count' => count($providers),
                            'providers' => array_column($providers, 'id')
                        ]);
                        return $providers;
                    }
                }
                
                Log::warning('⚠️ PawaPay - Pays non trouvé', ['countryCode' => $countryCode]);
                return [];
            }

            Log::error('PawaPay - Erreur récupération opérateurs', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [];
            
        } catch (Exception $e) {
            Log::error('PawaPay - Exception récupération opérateurs', [
                'message' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * Vérifier le statut d'une transaction
     * GET /v2/deposits/{reference}
     */
    public function getTransactionStatus(string $reference): array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->get($this->baseUrl . '/v2/deposits/' . $reference);

            if ($response->successful()) {
                $data = $response->json();
                $status = $this->mapStatus($data['status'] ?? 'unknown');
                
                // Mettre à jour la base locale
                $this->updateTransactionStatus($reference, $status, $data);
                
                return ['success' => true, 'data' => $data, 'status' => $status];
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
     * Mettre à jour le statut d'une transaction
     */
    public function updateTransactionStatus(string $reference, string $status, array $callbackData = []): ?PawaPayTransaction
    {
        $transaction = PawaPayTransaction::where('reference', $reference)->first();
        
        if (!$transaction) {
            Log::error('PawaPay - Transaction non trouvée', ['reference' => $reference]);
            return null;
        }
        
        $transaction->update([
            'status' => $status,
            'callback_data' => $callbackData
        ]);
        
        Log::info('PawaPay - Transaction mise à jour', [
            'reference' => $reference,
            'new_status' => $status
        ]);
        
        return $transaction->fresh();
    }

   public function createDeposit(array $data): array
{
    // Nettoyer le numéro de téléphone
    $payerId = preg_replace('/[^0-9]/', '', $data['payer_id']);
    if (substr($payerId, 0, 1) === '0') {
        $payerId = substr($payerId, 1);
    }
    if (strlen($payerId) === 9) {
        $payerId = '243' . $payerId;
    }
    
    // Générer un UUID v4 pour depositId
    $depositId = (string) Str::uuid();
    $reference = $data['reference'] ?? $this->generateReference();
    
    Log::info('🔵 PawaPay - Création dépôt V2', [
        'depositId' => $depositId,
        'reference' => $reference,
        'amount' => $data['amount'],
        'currency' => $data['currency'],
        'operator' => $data['operator_id'],
        'phone' => $payerId
    ]);
    
    // Créer l'enregistrement de la transaction en base
    $transaction = PawaPayTransaction::create([
        'reference' => $reference,
        'transaction_id' => $depositId,
        'type' => 'deposit',
        'amount' => $data['amount'],
        'currency' => $data['currency'] ?? 'CDF',
        'operator_id' => $data['operator_id'],
        'payer_id' => $payerId,
        'status' => 'pending',
        'metadata' => $data['metadata'] ?? [],
        'paiement_souscription_id' => $data['metadata']['paiement_id'] ?? null,
    ]);

    // Payload conforme à l'API V2
    $payload = [
        'depositId' => $depositId,
        'amount' => (string) $data['amount'],
        'currency' => $data['currency'] ?? 'CDF',
        'payer' => [
            'type' => 'MMO',
            'accountDetails' => [
                'phoneNumber' => $payerId,
                'provider' => $data['operator_id'],
            ]
        ],
        'customerMessage' => 'Paiement SchoolApp', // ✅ 22 caractères max
        'metadata' => [
            [
                'reference' => $reference
            ],
            [
                'transaction_id' => (string) $transaction->id
            ],
            [
                'merchant_ref' => $reference
            ]
        ],
    ];

    try {
        $response = Http::withHeaders($this->getHeaders())
            ->timeout(30)
            ->post($this->baseUrl . '/v2/deposits', $payload);

        if ($response->successful()) {
            $responseData = $response->json();
            
            $transaction->update([
                'status' => $this->mapStatus($responseData['status'] ?? 'ACCEPTED'),
                'callback_data' => $responseData
            ]);

            Log::info('PawaPay - Dépôt créé avec succès V2', [
                'depositId' => $depositId,
                'reference' => $reference,
                'status' => $responseData['status'] ?? 'unknown'
            ]);
            
            return [
                'success' => true, 
                'data' => $responseData,
                'transaction' => $transaction
            ];
        }

        $transaction->update(['status' => 'failed']);

        Log::error('PawaPay - Erreur création dépôt V2', [
            'status' => $response->status(),
            'body' => $response->body(),
            'payload' => $payload
        ]);

        return [
            'success' => false, 
            'message' => $response->json()['failureReason']['failureMessage'] ?? $response->json()['message'] ?? 'Erreur inconnue',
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
     * Vérifier le statut d'un dépôt - API V2
     * GET /v2/deposits/{depositId}
     */
    public function getDepositStatus(string $depositId): array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->get($this->baseUrl . '/v2/deposits/' . $depositId);

            if ($response->successful()) {
                $data = $response->json();
                $status = $this->mapStatus($data['status'] ?? 'unknown');
                
                return ['success' => true, 'data' => $data, 'status' => $status];
            }

            Log::error('PawaPay - Erreur vérification dépôt', [
                'depositId' => $depositId,
                'status' => $response->status()
            ]);

            return ['success' => false, 'message' => 'Dépôt non trouvé'];
            
        } catch (Exception $e) {
            Log::error('PawaPay - Exception vérification dépôt', [
                'depositId' => $depositId,
                'message' => $e->getMessage()
            ]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Créer un paiement sortant (payout) - API V2
     * POST /v2/payouts
     */
    public function createPayout(array $data): array
    {
        // Nettoyer le numéro de téléphone
        $beneficiaryId = preg_replace('/[^0-9]/', '', $data['beneficiary_id']);
        if (substr($beneficiaryId, 0, 1) === '0') {
            $beneficiaryId = substr($beneficiaryId, 1);
        }
        if (strlen($beneficiaryId) === 9) {
            $beneficiaryId = '243' . $beneficiaryId;
        }
        
        $payoutId = (string) Str::uuid();
        $reference = $data['reference'] ?? $this->generateReference();
        
        $transaction = PawaPayTransaction::create([
            'reference' => $reference,
            'transaction_id' => $payoutId,
            'type' => 'payout',
            'amount' => $data['amount'],
            'currency' => $data['currency'] ?? 'CDF',
            'operator_id' => $data['operator_id'],
            'beneficiary_id' => $beneficiaryId,
            'status' => 'pending',
            'metadata' => $data['metadata'] ?? [],
        ]);

        $payload = [
            'payoutId' => $payoutId,
            'amount' => (string) $data['amount'],
            'currency' => $data['currency'] ?? 'CDF',
            'recipient' => [
                'type' => 'MMO',
                'accountDetails' => [
                    'phoneNumber' => $beneficiaryId,
                    'provider' => $data['operator_id'],
                ],
            ],
            'customerMessage' => $data['description'] ?? 'Remboursement SchoolApp RDC',
            'metadata' => $data['metadata'] ?? [],
        ];

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->post($this->baseUrl . '/v2/payouts', $payload);

            if ($response->successful()) {
                $responseData = $response->json();
                
                $transaction->update([
                    'status' => $this->mapStatus($responseData['status'] ?? 'ACCEPTED'),
                    'callback_data' => $responseData
                ]);

                Log::info('PawaPay - Paiement créé avec succès', [
                    'payoutId' => $payoutId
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
     * Créer un remboursement - API V2
     * POST /v2/refunds
     */
    public function createRefund(array $data): array
    {
        $refundId = (string) Str::uuid();
        $reference = $data['reference'] ?? $this->generateReference();
        
        $payload = [
            'refundId' => $refundId,
            'depositId' => $data['deposit_id'],
            'amount' => (string) $data['amount'],
            'currency' => $data['currency'],
            'metadata' => $data['metadata'] ?? [],
        ];

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->post($this->baseUrl . '/v2/refunds', $payload);

            if ($response->successful()) {
                Log::info('PawaPay - Remboursement créé', [
                    'refundId' => $refundId,
                    'depositId' => $data['deposit_id']
                ]);
                return ['success' => true, 'data' => $response->json()];
            }

            return ['success' => false, 'message' => $response->json()['message'] ?? 'Erreur lors du remboursement'];
            
        } catch (Exception $e) {
            Log::error('PawaPay - Exception remboursement', [
                'message' => $e->getMessage()
            ]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Mapper le statut PawaPay V2 vers notre statut interne
     */
    protected function mapStatus(string $pawaPayStatus): string
    {
        return match ($pawaPayStatus) {
            'ACCEPTED', 'PROCESSING' => 'pending',
            'COMPLETED' => 'success',
            'FAILED' => 'failed',
            'IN_RECONCILIATION' => 'pending',
            default => 'pending',
        };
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