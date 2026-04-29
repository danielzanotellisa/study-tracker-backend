<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'data' => [
            'name' => 'Study Tracker API',
        ],
        'message' => 'Backend online.',
        'status' => 200,
    ]);
});
