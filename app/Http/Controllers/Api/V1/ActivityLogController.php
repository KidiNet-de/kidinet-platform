<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ActivityLogResource;
use App\Models\ChildProfile;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs for a specific child profile.
     */
    public function index(Request $request, ChildProfile $childProfile)
    {
        // Guardians can view logs of children in their family
        if ($childProfile->family_id !== $request->user()->family_id) {
            abort(403);
        }

        $logs = $childProfile->activityLogs()
            ->latest()
            ->paginate(50);

        return ActivityLogResource::collection($logs);
    }

    /**
     * Store a newly created activity log.
     * (Typically called by the child application)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'child_profile_id' => ['required', 'uuid', 'exists:child_profiles,id'],
            'activity_type' => ['required', 'string', 'max:50'],
            'metadata' => ['required', 'array'],
        ]);

        $childProfile = ChildProfile::findOrFail($validated['child_profile_id']);

        // Ensure the authenticated user (token owner) has access to this child
        if ($childProfile->family_id !== $request->user()->family_id) {
            abort(403);
        }

        $log = $childProfile->activityLogs()->create([
            'activity_type' => $validated['activity_type'],
            'metadata' => $validated['metadata'],
        ]);

        return new ActivityLogResource($log);
    }
}
