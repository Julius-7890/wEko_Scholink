<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SchoolContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            return $next($request);
        }

        // Super admins can access super-admin routes without school_id
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // School users must have a school_id
        if ($user->school_id === null) {
            auth()->logout();
            return redirect('/login')->with('error', 'No school assigned to user');
        }

        // Share school info with views
        view()->share('currentSchool', $user->school);
        $request->attributes->set('school_id', $user->school_id);

        return $next($request);
    }
}
