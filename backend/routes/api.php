<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'ServiGo API is running successfully!',
        'version' => '1.0.0',
    ]);
});