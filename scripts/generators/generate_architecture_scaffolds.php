<?php

// Paths
$basePath = __DIR__ . '/../../';
$traitsPath = $basePath . 'app/Traits';
$apiControllersPath = $basePath . 'app/Http/Controllers/Api/V1';
$routesPath = $basePath . 'routes';
$servicesPath = $basePath . 'app/Services';
$mediaServicesPath = $servicesPath . '/Media';
$systemServicesPath = $servicesPath . '/System';

// Ensure directories exist
$dirs = [$traitsPath, $apiControllersPath, $mediaServicesPath, $systemServicesPath];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) mkdir($dir, 0755, true);
}

// 1. ApiResponses Trait
$apiResponsesContent = <<<'PHP'
<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponses
{
    protected function successResponse(string $message, mixed $data = null, array $meta = [], int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => empty($meta) ? null : $meta,
            'errors' => null,
        ], $code);
    }

    protected function errorResponse(string $message, mixed $errors = null, int $code = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
            'meta' => null,
            'errors' => $errors,
        ], $code);
    }
}
PHP;
file_put_contents("$traitsPath/ApiResponses.php", $apiResponsesContent);

// 2. Base API Controller
$baseApiControllerContent = <<<'PHP'
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;

abstract class BaseApiController extends Controller
{
    use ApiResponses;
}
PHP;
file_put_contents("$apiControllersPath/BaseApiController.php", $baseApiControllerContent);

// 3. routes/api_v1.php
$apiV1RoutesContent = <<<'PHP'
<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'API V1 is up and running.',
        'data' => null,
        'meta' => null,
        'errors' => null,
    ]);
});
PHP;
file_put_contents("$routesPath/api_v1.php", $apiV1RoutesContent);

// 4. Media Services
$mediaServiceContent = <<<'PHP'
<?php

namespace App\Services\Media;

class MediaService
{
    public function uploadFile($file, string $collectionName, string $visibility = 'private')
    {
        // To be implemented
    }

    public function deleteFile(string $mediaId)
    {
        // To be implemented
    }
}
PHP;
file_put_contents("$mediaServicesPath/MediaService.php", $mediaServiceContent);

$storageServiceContent = <<<'PHP'
<?php

namespace App\Services\Media;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class StorageService
{
    public function getTemporarySignedUrl(string $path, int $minutes = 5): string
    {
        // Use Storage::temporaryUrl if S3, or signed route if local
        return ''; 
    }
}
PHP;
file_put_contents("$mediaServicesPath/StorageService.php", $storageServiceContent);

$imageServiceContent = <<<'PHP'
<?php

namespace App\Services\Media;

class ImageService
{
    public function processToWebp($file)
    {
        // Resize, crop, convert to webp
    }
}
PHP;
file_put_contents("$mediaServicesPath/ImageService.php", $imageServiceContent);

$videoServiceContent = <<<'PHP'
<?php

namespace App\Services\Media;

class VideoService
{
    public function extractThumbnail(string $videoPath)
    {
        // Use FFmpeg to get duration and thumbnail
    }
}
PHP;
file_put_contents("$mediaServicesPath/VideoService.php", $videoServiceContent);

// 5. System Services (Events & Queues)
$notificationServiceContent = <<<'PHP'
<?php

namespace App\Services\System;

class NotificationService
{
    public function sendToUser($user, $notification)
    {
        $user->notify($notification);
    }
}
PHP;
file_put_contents("$systemServicesPath/NotificationService.php", $notificationServiceContent);

$mailServiceContent = <<<'PHP'
<?php

namespace App\Services\System;

use Illuminate\Support\Facades\Mail;

class MailService
{
    public function queueMail($recipient, $mailable)
    {
        Mail::to($recipient)->queue($mailable);
    }
}
PHP;
file_put_contents("$systemServicesPath/MailService.php", $mailServiceContent);

echo "Architectural Scaffolds Generated Successfully.\n";
