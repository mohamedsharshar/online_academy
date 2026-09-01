<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\HealthCheckController;

Route::get('/health', [HealthCheckController::class, 'index']);
Route::post('/webhooks/daily', [\App\Http\Controllers\Api\WebhookController::class, 'dailyWebhook']);