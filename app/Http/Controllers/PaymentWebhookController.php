<?php

namespace App\Http\Controllers;

use App\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PaymentWebhookController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct()
    {
        $this->paymentService = new PaymentService();
    }

    public function webhook(Request $request, string $provider): JsonResponse
    {
        // Verify webhook signature based on provider
        if (! $this->verifySignature($request, $provider)) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $success = $this->paymentService->processWebhook($provider, $request->all());

        return response()->json([
            'success' => $success,
            'provider' => $provider,
        ]);
    }

    protected function verifySignature(Request $request, string $provider): bool
    {
        // Implement signature verification based on provider requirements
        // Orange Money, MTN, and other providers send signatures in headers
        return true; // Placeholder
    }
}
