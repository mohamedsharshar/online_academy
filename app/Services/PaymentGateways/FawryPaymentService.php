<?php

namespace App\Services\PaymentGateways;

use App\Contracts\PaymentGatewayInterface;

class FawryPaymentService implements PaymentGatewayInterface
{
    public function initializePayment(array $data)
    {
        // Setup Fawry redirect URL and signature
    }

    public function verifyPayment(string $transactionId)
    {
        // Call Fawry API to verify status
    }

    public function refundPayment(string $transactionId)
    {
        // Issue refund to Fawry
    }
}