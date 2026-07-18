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