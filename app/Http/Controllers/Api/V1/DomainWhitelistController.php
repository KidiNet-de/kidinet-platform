<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\DomainWhitelistResource;
use App\Models\DomainWhitelist;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class DomainWhitelistController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the whitelisted domains (Global + Family).
     */
    public function index(Request $request)
    {
        $domains = DomainWhitelist::whereNull('family_id')
            ->orWhere('family_id', $request->user()->family_id)
            ->get();

        return DomainWhitelistResource::collection($domains);
    }

    /**
     * Store a newly created whitelisted domain for the family.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'domain' => ['required', 'string', 'max:255', 'unique:domain_whitelists,domain,NULL,id,family_id,'.$request->user()->family_id],
        ]);

        $whitelist = $request->user()->family->domainWhitelists()->create($validated);

        return new DomainWhitelistResource($whitelist);
    }

    /**
     * Remove the specified whitelisted domain.
     */
    public function destroy(DomainWhitelist $domainWhitelist)
    {
        if ($domainWhitelist->family_id !== auth()->user()->family_id) {
            abort(403, 'You can only delete your family\'s whitelisted domains.');
        }

        $domainWhitelist->delete();

        return response()->json(null, 204);
    }
}
