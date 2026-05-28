<?php

namespace App;

use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MTNMobileMoneyPaymentProvider implements PaymentProviderInterface
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $merchantId;

    public function __construct()
    {
        $this->baseUrl = config('services.mtn_mobile_money.base_url', 'https://api.mtn.com');
        $this->apiKey = config('services.mtn_mobile_money.api_key');
        $this->merchantId = config('services.mtn_mobile_money.merchant_id');
    }

    public function initiatePayment(PaymentTransaction $transaction): array
    {
        try {
            $payload = [
                'amount' => $transaction->amount,
                'currency' => 'LRD',
                'externalId' => $transaction->transaction_reference,
                'description' => "School fee payment - Student ID: {$transaction->student_id}",
                'callbackUrl' => route('payments.webhook', ['provider' => 'mtn_mobile_money']),
                'x-reference-id' => $transaction->transaction_reference,
            ];

            $response = Http::withHeaders([
                'X-Reference-Id' => $this->merchantId,
                'Authorization' => "Bearer {$this->apiKey}",
            ])
                ->post("{$this->baseUrl}/v1/collection/payment-requests", $payload)
                ->throw()
                ->json();

            Log::info('MTN Mobile Money payment initiated', ['transaction_id' => $transaction->id, 'response' => $response]);

            return [
                'success' => true,
                'provider_reference' => $response['financialTransactionId'] ?? null,
                'metadata' => $response,
            ];
        } catch (\Exception $e) {
            Log::error('MTN Mobile Money payment failed', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function checkStatus(string $providerReference): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
            ])
                ->get("{$this->baseUrl}/v1/collection/payment-requests/{$providerReference}")
                ->throw()
                ->json();

            return [
                'status' => strtolower($response['status'] ?? 'pending'),
                'metadata' => $response,
            ];
        } catch (\Exception $e) {
            Log::error('MTN Mobile Money status check failed', ['error' => $e->getMessage()]);

            return [
                'status' => 'unknown',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function processWebhook(array $data): bool
    {
        try {
            $providerReference = $data['financialTransactionId'] ?? null;
            $status = strtolower($data['status'] ?? 'pending');

            $transaction = PaymentTransaction::where('provider_reference', $providerReference)->first();
            if (! $transaction) {
                Log::warning('MTN webhook: transaction not found', ['provider_reference' => $providerReference]);

                return false;
            }

            if ($status === 'successful') {
                $transaction->markAsCompleted();
                Log::info('MTN Mobile Money payment completed', ['transaction_id' => $transaction->id]);

                return true;
            } elseif ($status === 'failed') {
                $transaction->markAsFailed($data['reason'] ?? 'Payment failed');
                Log::warning('MTN Mobile Money payment failed', ['transaction_id' => $transaction->id]);

                return false;
            }

            return true;
        } catch (\Exception $e) {
            Log::error('MTN webhook processing failed', ['error' => $e->getMessage()]);

            return false;
        }
    }

    public function reconcilePayments(\DateTime $since): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
            ])
                ->get("{$this->baseUrl}/v1/collection/transactions", [
                    'from' => $since->toIso8601String(),
                    'to' => now()->toIso8601String(),
                ])
                ->throw()
                ->json();

            $reconciled = 0;
            foreach ($response['transactions'] ?? [] as $data) {
                $transaction = PaymentTransaction::where('provider_reference', $data['financialTransactionId'])->first();
                if ($transaction && strtolower($data['status'] ?? '') === 'successful') {
                    $transaction->markAsReconciled($data['description'] ?? '');
                    $reconciled++;
                }
            }

            Log::info('MTN Mobile Money reconciliation completed', ['reconciled' => $reconciled]);

            return ['reconciled' => $reconciled];
        } catch (\Exception $e) {
            Log::error('MTN Mobile Money reconciliation failed', ['error' => $e->getMessage()]);

            return ['error' => $e->getMessage()];
        }
    }
}
