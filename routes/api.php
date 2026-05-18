<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/', function () {
    return response()->json([
        'message' => __('messages.api_root'),
        'versions' => [
            'v1' => url('/api/v1'),
        ],
    ]);
});

Route::prefix('v1')->group(base_path('routes/api/v1.php'));
