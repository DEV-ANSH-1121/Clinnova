<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Feature;
use Illuminate\Support\Facades\Auth;

class CheckFeature
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $featureName): Response
    {
        $feature = Feature::where('name', $featureName)->first();

        if (!$feature || !$feature->is_enabled) {
            abort(403, 'This feature is disabled.');
        }

        // Check if feature is enabled for user's role
        if ($feature->enabled_for_roles) {
            $userRole = Auth::user()?->roles->first()?->name;
            if ($userRole && !in_array($userRole, $feature->enabled_for_roles)) {
                abort(403, 'You do not have access to this feature.');
            }
        }

        return $next($request);
    }
}
