<?php

namespace App;

use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OrangeMoneyPaymentProvider implements PaymentProviderInterface
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $merchantId;

    public function __construct()
    {
        $this->baseUrl = config('services.orange_money.base_url', 'https://api.orange.com');
        $this->apiKey = config('services.orange_money.api_key');
        $this->merchantId = config('services.orange_money.merchant_id');
    }

    public function initiatePayment(PaymentTransaction $transaction): array
    {
        try {
            $payload = [
                'amount' => $transaction->amount,
                'currency' => 'LRD',
                'reference' => $transaction->transaction_reference,
                'description' => "School fee payment - Student ID: {$transaction->student_id}",
                'callback_url' => route('payments.webhook', ['provider' => 'orange_money']),
                'merchant_id' => $this->merchantId,
            ];

            $response = Http::withToken($this->apiKey)
                ->post("{$this->baseUrl}/payment/initiate", $payload)
                ->throw()
                ->json();

            Log::info('Orange Money payment initiated', ['transaction_id' => $transaction->id, 'response' => $response]);

            return [
                'success' => true,
                'provider_reference' => $response['transaction_id'] ?? null,
                'payment_url' => $response['redirect_url'] ?? null,
                'metadata' => $response,
            ];
        } catch (\Exception $e) {
            Log::error('Orange Money payment failed', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function checkStatus(string $providerReference): array
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->get("{$this->baseUrl}/payment/status/{$providerReference}")
                ->throw()
                ->json();

            return [
                'status' => strtolower($response['status'] ?? 'pending'),
                'metadata' => $response,
            ];
        } catch (\Exception $e) {
            Log::error('Orange Money status check failed', ['error' => $e->getMessage()]);

            return [
                'status' => 'unknown',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function processWebhook(array $data): bool
    {
        try {
            $providerReference = $data['transaction_id'] ?? null;
            $status = strtolower($data['status'] ?? 'pending');

            $transaction = PaymentTransaction::where('provider_reference', $providerReference)->first();
            if (! $transaction) {
                Log::warning('Orange Money webhook: transaction not found', ['provider_reference' => $providerReference]);

                return false;
            }

            if ($status === 'completed') {
                $transaction->markAsCompleted();
                Log::info('Orange Money payment completed', ['transaction_id' => $transaction->id]);

                return true;
            } elseif ($status === 'failed') {
                $transaction->markAsFailed($data['error_message'] ?? 'Payment failed');
                Log::warning('Orange Money payment failed', ['transaction_id' => $transaction->id]);

                return false;
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Orange Money webhook processing failed', ['error' => $e->getMessage()]);

            return false;
        }
    }

    public function reconcilePayments(\DateTime $since): array
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->get("{$this->baseUrl}/payment/reconcile", [
                    'since' => $since->toIso8601String(),
                    'merchant_id' => $this->merchantId,
                ])
                ->throw()
                ->json();

            $reconciled = 0;
            foreach ($response['transactions'] ?? [] as $data) {
                $transaction = PaymentTransaction::where('provider_reference', $data['transaction_id'])->first();
                if ($transaction) {
                    $transaction->markAsReconciled($data['details'] ?? '');
                    $reconciled++;
                }
            }

            Log::info('Orange Money reconciliation completed', ['reconciled' => $reconciled]);

            return ['reconciled' => $reconciled];
        } catch (\Exception $e) {
            Log::error('Orange Money reconciliation failed', ['error' => $e->getMessage()]);

            return ['error' => $e->getMessage()];
        }
    }
}
