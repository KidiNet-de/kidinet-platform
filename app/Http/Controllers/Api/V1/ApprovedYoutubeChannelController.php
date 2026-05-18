<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ApprovedYoutubeChannelResource;
use App\Models\ApprovedYoutubeChannel;
use App\Models\ChildProfile;
use Illuminate\Http\Request;

class ApprovedYoutubeChannelController extends Controller
{
    /**
     * Display a listing of approved YouTube channels for a child profile.
     */
    public function index(Request $request, ChildProfile $childProfile)
    {
        if ($childProfile->family_id !== $request->user()->family_id) {
            abort(403);
        }

        return ApprovedYoutubeChannelResource::collection($childProfile->approvedYoutubeChannels);
    }

    /**
     * Approve a YouTube channel for a child profile.
     */
    public function store(Request $request, ChildProfile $childProfile)
    {
        if ($childProfile->family_id !== $request->user()->family_id) {
            abort(403);
        }

        $validated = $request->validate([
            'channel_id' => ['required', 'string', 'max:100'],
            'channel_name' => ['required', 'string', 'max:255'],
        ]);

        $channel = $childProfile->approvedYoutubeChannels()->updateOrCreate(
            ['channel_id' => $validated['channel_id']],
            ['channel_name' => $validated['channel_name']]
        );

        return new ApprovedYoutubeChannelResource($channel);
    }

    /**
     * Revoke approval for a YouTube channel.
     */
    public function destroy(ChildProfile $childProfile, ApprovedYoutubeChannel $approvedYoutubeChannel)
    {
        if ($childProfile->family_id !== auth()->user()->family_id || $approvedYoutubeChannel->child_profile_id !== $childProfile->id) {
            abort(403);
        }

        $approvedYoutubeChannel->delete();

        return response()->json(null, 204);
    }
}
