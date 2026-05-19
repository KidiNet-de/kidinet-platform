<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ChildProfileResource;
use App\Models\ChildProfile;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChildProfileController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the child profiles for the family.
     */
    public function index(Request $request)
    {
        $profiles = $request->user()->family->childProfiles()->get();

        return ChildProfileResource::collection($profiles);
    }

    /**
     * Store a newly created child profile.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pseudonym' => ['required', 'string', 'max:100'],
            'birth_year' => ['required', 'integer', 'min:1900', 'max:'.now()->year],
            'content_level' => ['required', Rule::in(['strict', 'moderate', 'custom'])],
            'messenger_enabled' => ['sometimes', 'boolean'],
            'avatar_type' => ['sometimes', Rule::in(['initials', 'icon', 'image'])],
            'avatar_icon' => ['sometimes', 'nullable', 'string'],
        ]);

        $profile = $request->user()->family->childProfiles()->create($validated);

        return new ChildProfileResource($profile);
    }

    /**
     * Display the specified child profile.
     */
    public function show(ChildProfile $childProfile)
    {
        $this->authorize('view', $childProfile);

        return new ChildProfileResource($childProfile);
    }

    /**
     * Update the specified child profile.
     */
    public function update(Request $request, ChildProfile $childProfile)
    {
        $this->authorize('update', $childProfile);

        $validated = $request->validate([
            'pseudonym' => ['sometimes', 'required', 'string', 'max:100'],
            'birth_year' => ['sometimes', 'required', 'integer', 'min:1900', 'max:'.now()->year],
            'content_level' => ['sometimes', 'required', Rule::in(['strict', 'moderate', 'custom'])],
            'messenger_enabled' => ['sometimes', 'boolean'],
            'avatar_type' => ['sometimes', Rule::in(['initials', 'icon', 'image'])],
            'avatar_icon' => ['sometimes', 'nullable', 'string'],
        ]);

        $childProfile->update($validated);

        return new ChildProfileResource($childProfile);
    }

    /**
     * Remove the specified child profile.
     */
    public function destroy(ChildProfile $childProfile)
    {
        $this->authorize('delete', $childProfile);

        $childProfile->delete();

        return response()->json(null, 204);
    }
}
