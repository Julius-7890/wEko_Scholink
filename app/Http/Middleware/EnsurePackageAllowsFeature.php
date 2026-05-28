<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePackageAllowsFeature
{
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $school = $request->user()?->school;

        if ($school && ! $school->allowsFeature($feature)) {
            abort(403, 'This feature is not included in the school subscription package.');
        }

        return $next($request);
    }
}
