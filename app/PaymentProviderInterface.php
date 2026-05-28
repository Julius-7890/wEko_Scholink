<?php

namespace App;

use App\Models\PaymentTransaction;

interface PaymentProviderInterface
{
    /**
     * Initialize a payment request
     */
    public function initiatePayment(PaymentTransaction $transaction): array;

    /**
     * Check payment status with provider
     */
    public function checkStatus(string $providerReference): array;

    /**
     * Process webhook/callback from provider
     */
    public function processWebhook(array $data): bool;

    /**
     * Reconcile payments from provider
     */
    public function reconcilePayments(\DateTime $since): array;
}
