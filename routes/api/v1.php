<?php

use App\Http\Controllers\Api\V1\ActivityLogController;
use App\Http\Controllers\Api\V1\ApprovedYoutubeChannelController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ChildProfileController;
use App\Http\Controllers\Api\V1\DomainWhitelistController;
use App\Http\Controllers\Api\V1\LlmChatController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return response()->json([
        'message' => __('messages.api_v1_root'),
        'status' => 'ok',
        'version' => 'v1',
    ]);
});

Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Child Profiles
    Route::apiResource('child-profiles', ChildProfileController::class);

    // Whitelisting
    Route::apiResource('domain-whitelists', DomainWhitelistController::class)->except(['show', 'update']);

    // YouTube Channels
    Route::get('child-profiles/{childProfile}/youtube-channels', [ApprovedYoutubeChannelController::class, 'index']);
    Route::post('child-profiles/{childProfile}/youtube-channels', [ApprovedYoutubeChannelController::class, 'store']);
    Route::delete('child-profiles/{childProfile}/youtube-channels/{approvedYoutubeChannel}', [ApprovedYoutubeChannelController::class, 'destroy']);

    // Activity Logs
    Route::get('child-profiles/{childProfile}/activity-logs', [ActivityLogController::class, 'index']);
    Route::post('activity-logs', [ActivityLogController::class, 'store']);

    // LLM Chat
    Route::get('child-profiles/{childProfile}/chat-sessions', [LlmChatController::class, 'index']);
    Route::post('child-profiles/{childProfile}/chat-sessions', [LlmChatController::class, 'storeSession']);
    Route::get('chat-sessions/{llmChatSession}/messages', [LlmChatController::class, 'messages']);
    Route::post('chat-sessions/{llmChatSession}/messages', [LlmChatController::class, 'sendMessage']);
});
