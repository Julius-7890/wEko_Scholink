<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class SchoolAdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        if (! $user || $user->isSuperAdmin() || ! in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PRINCIPAL], true)) {
            abort(403, 'Unauthorized - School Admin only');
        }
        return $next($request);
    }
}
