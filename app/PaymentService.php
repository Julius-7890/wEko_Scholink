<?php

namespace App;

use App\Models\PaymentTransaction;
use App\Models\FeePayment;
use App\Models\Student;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected array $providers = [
        'orange_money' => OrangeMoneyPaymentProvider::class,
        'mtn_mobile_money' => MTNMobileMoneyPaymentProvider::class,
        'bank_transfer' => null, // Manual reconciliation
    ];

    public function createPaymentTransaction(
        FeePayment $feePayment,
        string $paymentMethod,
        float $amount = null
    ): PaymentTransaction {
        $amount = $amount ?? $feePayment->amount;

        $transaction = PaymentTransaction::create([
            'school_id' => $feePayment->student->school_id,
            'fee_payment_id' => $feePayment->id,
            'student_id' => $feePayment->student_id,
            'amount' => $amount,
            'payment_method' => $paymentMethod,
            'transaction_reference' => $this->generateTransactionReference(),
            'status' => 'initiated',
        ]);

        Log::info('Payment transaction created', ['transaction_id' => $transaction->id]);

        return $transaction;
    }

    public function initiatePayment(PaymentTransaction $transaction): array
    {
        try {
            $provider = $this->getProvider($transaction->payment_method);
            if (! $provider) {
                return [
                    'success' => false,
                    'error' => "Payment method {$transaction->payment_method} is not supported for online initiation",
                ];
            }

            $result = $provider->initiatePayment($transaction);

            if ($result['success'] ?? false) {
                $transaction->update([
                    'status' => 'pending',
                    'provider_reference' => $result['provider_reference'],
                    'metadata' => $result['metadata'] ?? [],
                ]);
            }

            return $result;
        } catch (\Exception $e) {
            Log::error('Payment initiation failed', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function checkPaymentStatus(PaymentTransaction $transaction): array
    {
        if (! $transaction->provider_reference) {
            return ['status' => $transaction->status];
        }

        try {
            $provider = $this->getProvider($transaction->payment_method);
            if (! $provider) {
                return ['status' => $transaction->status];
            }

            $result = $provider->checkStatus($transaction->provider_reference);

            // Update transaction if status changed
            if (($result['status'] ?? 'pending') !== $transaction->status) {
                match ($result['status'] ?? 'pending') {
                    'completed' => $transaction->markAsCompleted(),
                    'failed' => $transaction->markAsFailed($result['error'] ?? 'Payment failed'),
                    default => null,
                };
            }

            return $result;
        } catch (\Exception $e) {
            Log::error('Payment status check failed', ['error' => $e->getMessage()]);

            return ['status' => 'unknown', 'error' => $e->getMessage()];
        }
    }

    public function processWebhook(string $provider, array $data): bool
    {
        try {
            $providerInstance = $this->getProvider($provider);
            if (! $providerInstance) {
                return false;
            }

            return $providerInstance->processWebhook($data);
        } catch (\Exception $e) {
            Log::error('Webhook processing failed', ['provider' => $provider, 'error' => $e->getMessage()]);

            return false;
        }
    }

    public function reconcilePayments(string $provider, \DateTime $since = null): array
    {
        $since = $since ?? now()->subDays(7);

        try {
            $providerInstance = $this->getProvider($provider);
            if (! $providerInstance) {
                return ['error' => "Provider {$provider} not supported"];
            }

            return $providerInstance->reconcilePayments($since);
        } catch (\Exception $e) {
            Log::error('Reconciliation failed', ['provider' => $provider, 'error' => $e->getMessage()]);

            return ['error' => $e->getMessage()];
        }
    }

    public function recordManualPayment(
        FeePayment $feePayment,
        string $method,
        string $reference = ''
    ): PaymentTransaction {
        $transaction = $this->createPaymentTransaction($feePayment, $method);
        $transaction->update([
            'status' => 'completed',
            'provider_reference' => $reference,
        ]);
        $transaction->markAsCompleted();

        return $transaction;
    }

    protected function getProvider(string $method): ?PaymentProviderInterface
    {
        $providerClass = $this->providers[$method] ?? null;

        if (! $providerClass) {
            return null;
        }

        return new $providerClass();
    }

    protected function generateTransactionReference(): string
    {
        return 'TXN-' . strtoupper(Str::random(12)) . '-' . now()->timestamp;
    }
}
