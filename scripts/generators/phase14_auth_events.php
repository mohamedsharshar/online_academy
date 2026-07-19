<?php

$basePath = __DIR__ . '/../../';

// Generate Requests
$requests = [
    'AddToCartRequest', 'UpdateCartRequest', 'CheckoutRequest', 'ApplyCouponRequest',
    'CreateOrderRequest', 'ProcessPaymentRequest', 'VerifyPaymentRequest'
];
foreach($requests as $request) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:request Ecommerce/$request");
}

// Generate Policies
$policies = ['CartPolicy' => 'Cart', 'OrderPolicy' => 'Order', 'InvoicePolicy' => 'Invoice', 'CouponPolicy' => 'Coupon'];
foreach($policies as $policy => $model) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy Ecommerce/$policy --model=$model");
}

// Generate Events
$events = [
    'CourseAddedToCart', 'CartUpdated', 'CheckoutStarted', 'OrderCreated', 
    'PaymentInitiated', 'PaymentSucceeded', 'PaymentFailed', 'PaymentVerified', 
    'OrderCompleted', 'CouponApplied', 'InvoiceGenerated'
];
foreach($events as $event) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:event Ecommerce/$event");
}

// Generate Feature Tests
$tests = [
    'CartTest', 'CheckoutTest', 'OrderTest', 'PaymentTest', 'CouponTest', 'InvoiceTest', 'PaymentGatewayTest', 'WebhookTest'
];
foreach($tests as $test) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test Ecommerce/$test");
}

echo "Requests, Policies, Events, and Tests Generated Successfully.\n";
