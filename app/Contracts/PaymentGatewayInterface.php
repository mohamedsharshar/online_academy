<?php

namespace App\Contracts;

interface PaymentGatewayInterface
{
    public function initializePayment(array $data);
    public function verifyPayment(string $transactionId);
    public function refundPayment(string $transactionId);
}