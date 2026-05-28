<?php

namespace App\Http\Middleware;

use App\Models\School;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSchoolIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isSuperAdmin() && $user->school?->status === School::STATUS_SUSPENDED) {
            abort(403, 'This school account is suspended. Please contact wEkO_Scholink support.');
        }

        return $next($request);
    }
}
