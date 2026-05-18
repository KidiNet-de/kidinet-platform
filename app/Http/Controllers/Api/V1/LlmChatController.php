<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\LlmChatMessageResource;
use App\Http\Resources\V1\LlmChatSessionResource;
use App\Models\ChildProfile;
use App\Models\LlmChatSession;
use Illuminate\Http\Request;

class LlmChatController extends Controller
{
    /**
     * Display a listing of chat sessions for a child profile.
     */
    public function index(Request $request, ChildProfile $childProfile)
    {
        if ($childProfile->family_id !== $request->user()->family_id) {
            abort(403);
        }

        $sessions = $childProfile->llmChatSessions()
            ->latest()
            ->get();

        return LlmChatSessionResource::collection($sessions);
    }

    /**
     * Create a new chat session for a child profile.
     */
    public function storeSession(Request $request, ChildProfile $childProfile)
    {
        if ($childProfile->family_id !== $request->user()->family_id) {
            abort(403);
        }

        $session = $childProfile->llmChatSessions()->create();

        return new LlmChatSessionResource($session);
    }

    /**
     * Display messages for a chat session.
     */
    public function messages(Request $request, LlmChatSession $llmChatSession)
    {
        if ($llmChatSession->childProfile->family_id !== $request->user()->family_id) {
            abort(403);
        }

        $messages = $llmChatSession->messages()
            ->oldest()
            ->get();

        return LlmChatMessageResource::collection($messages);
    }

    /**
     * Send a message in a chat session.
     */
    public function sendMessage(Request $request, LlmChatSession $llmChatSession)
    {
        if ($llmChatSession->childProfile->family_id !== $request->user()->family_id) {
            abort(403);
        }

        $validated = $request->validate([
            'sender_type' => ['required', 'string', 'in:child,ai,system_moderator'],
            'content' => ['required', 'string'],
        ]);

        $message = $llmChatSession->messages()->create($validated);

        return new LlmChatMessageResource($message);
    }
}
