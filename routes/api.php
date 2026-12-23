<?php

use Illuminate\\Support\\Facades\\Route;

Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'service' => 'YUTA API',
        'status' => 'online',
        'version' => '0.1.0',
    ]);
});
