<?php

$basePath = __DIR__ . '/../../';

function makeDir($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

makeDir($basePath . 'app/Models');
makeDir($basePath . 'app/Repositories');
makeDir($basePath . 'app/Services');
makeDir($basePath . 'app/Services/PaymentGateways');
makeDir($basePath . 'app/Contracts');
makeDir($basePath . 'app/Livewire/Student/Ecommerce');
makeDir($basePath . 'resources/views/livewire/student/ecommerce');

// 1. Contracts
$contractPath = $basePath . 'app/Contracts/PaymentGatewayInterface.php';
$contractContent = <<<PHP
<?php

namespace App\Contracts;

interface PaymentGatewayInterface
{
    public function initializePayment(array \$data);
    public function verifyPayment(string \$transactionId);
    public function refundPayment(string \$transactionId);
}
PHP;
file_put_contents($contractPath, $contractContent);

// 2. Models
$models = ['Coupon', 'Cart', 'CartItem', 'Order', 'OrderItem', 'PaymentTransaction', 'Invoice'];
foreach($models as $model) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:model $model");
}

// 3. Repositories
$repos = ['CartRepository', 'OrderRepository', 'CouponRepository', 'TransactionRepository', 'InvoiceRepository', 'PaymentRepository'];
foreach($repos as $repo) {
    $repoPath = $basePath . 'app/Repositories/' . $repo . '.php';
    $repoContent = <<<PHP
<?php

namespace App\Repositories;

class $repo
{
    // Scaffolding for $repo
}
PHP;
    file_put_contents($repoPath, $repoContent);
}

// 4. Services
$services = [
    'CartService', 'CheckoutService', 'CouponService', 'OrderService', 'InvoiceService',
    'PaymentManager', 'PaymentCallbackService', 'PaymentWebhookService'
];
foreach($services as $service) {
    $servicePath = $basePath . 'app/Services/' . $service . '.php';
    $serviceContent = <<<PHP
<?php

namespace App\Services;

class $service
{
    // Scaffolding for $service
}
PHP;
    file_put_contents($servicePath, $serviceContent);
}

// Gateway specific service
$fawryPath = $basePath . 'app/Services/PaymentGateways/FawryPaymentService.php';
$fawryContent = <<<PHP
<?php

namespace App\Services\PaymentGateways;

use App\Contracts\PaymentGatewayInterface;

class FawryPaymentService implements PaymentGatewayInterface
{
    public function initializePayment(array \$data)
    {
        // Setup Fawry redirect URL and signature
    }

    public function verifyPayment(string \$transactionId)
    {
        // Call Fawry API to verify status
    }

    public function refundPayment(string \$transactionId)
    {
        // Issue refund to Fawry
    }
}
PHP;
file_put_contents($fawryPath, $fawryContent);


// 5. Livewire Components
$components = [
    'Student\\Ecommerce\\ShoppingCart',
    'Student\\Ecommerce\\Checkout',
    'Student\\Ecommerce\\CouponForm',
    'Student\\Ecommerce\\OrderSummary',
    'Student\\Ecommerce\\PaymentStatus',
    'Student\\Ecommerce\\PurchaseHistory',
    'Student\\Ecommerce\\InvoiceViewer'
];
foreach($components as $component) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:livewire $component");
}

echo "Phase 14 Generation Completed.\n";
