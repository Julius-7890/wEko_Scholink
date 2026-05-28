<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class SuperAdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('super_admin')->check() && Auth::guard('super_admin')->user()->isSuperAdmin()) {
            return redirect()->route('super-admin.dashboard');
        }

        return view('auth.super-admin-login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('login_id', $validated['login_id'])
            ->orWhere('email', $validated['login_id'])
            ->first();

        if (!$user) {
            return back()->withErrors(['login_id' => 'Invalid credentials'])->withInput();
        }

        if (!$user->isSuperAdmin()) {
            return back()->withErrors(['login_id' => 'This account is not a Super Admin'])->withInput();
        }

        if (!$user->is_active) {
            return back()->withErrors(['login_id' => 'This account has been deactivated'])->withInput();
        }

        if (!Auth::guard('super_admin')->attempt(['email' => $user->email, 'password' => $validated['password']], $request->boolean('remember'))) {
            return back()->withErrors(['password' => 'Invalid credentials'])->withInput();
        }

        $request->session()->regenerate();

        return redirect()->intended(route('super-admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::guard('super_admin')->logout();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
