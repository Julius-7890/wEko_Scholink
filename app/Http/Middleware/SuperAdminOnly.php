<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperAdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized - Super Admin only');
        }
        return $next($request);
    }
}
