<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;

class FirstPasswordChangeController extends Controller
{
    /**
     * Show the first password change form.
     */
    public function show()
    {
        return view('auth.first-change-password');
    }

    /**
     * Handle the password update.
     */
    public function update(Request $request)
    {
        $request->validate([
            'old_password' => ['required'],
            'new_password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = Auth::user();

        // Check old password
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Old password is incorrect.']);
        }

        // Update new password & reset flag
        $user->update([
            'password' => Hash::make($request->new_password),
            'force_password_change' => false,
        ]);

        // Refresh token & logout others
        $user->setRememberToken(Str::random(60));
        Auth::logoutOtherDevices($request->new_password);

        // ✅ Logout user after password change
        Auth::logout();

        // ✅ Redirect to login with success message
        return redirect()->route('login')->with('status', 'Password changed successfully! Please login again.');
    }
}
