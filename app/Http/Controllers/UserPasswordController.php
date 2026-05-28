<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserPasswordController extends Controller
{
    public function reset(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin() || $request->user()?->isSchoolAdmin(), 403);

        if (! $request->user()?->isSuperAdmin()) {
            abort_unless($request->user()->school_id === $user->school_id, 403);
        }

        $user->update([
            'password' => Hash::make(User::DEFAULT_PORTAL_PASSWORD),
            'password_changed_at' => null,
        ]);

        return back()->with('success', 'Password reset to '.User::DEFAULT_PORTAL_PASSWORD.'.');
    }
}
