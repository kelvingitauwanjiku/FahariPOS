<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Setting;
use App\Models\UserAuditLog;

class AuthController extends Controller
{
    /**
     * Show login page
     */
    public function login()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        $setting = \App\Models\Setting::first();

        return view('auth.login', compact('setting'));
    }

    /**
     * Handle login request
     */
    public function auth_login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->filled('remember');

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember)) {
            $user = Auth::user();

            // Update last login info
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
                'is_online' => true,
            ]);

            // Log audit event
            UserAuditLog::create([
                'user_id' => $user->id,
                'event' => 'login',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect('/dashboard');
        }

        // Log failed login attempt
        $user = User::where('email', $request->email)->first();
        if ($user) {
            UserAuditLog::create([
                'user_id' => $user->id,
                'event' => 'failed_login',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        return back()->with('error', 'Invalid email or password');
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            // Update logout info
            $user->update([
                'last_logout_at' => now(),
                'is_online' => false,
            ]);

            // Log audit
            UserAuditLog::create([
                'user_id' => $user->id,
                'event' => 'logout',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Show lockscreen page
     */
    public function lockscreen()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/login');
        }

        // Store user id in session for unlocking
        session(['locked_user_id' => $user->id]);
        Auth::logout();

        return view('auth.lockscreen', compact('user'));
    }

    /**
     * Unlock the lockscreen
     */
    public function unlock(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $userId = session('locked_user_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect('/login')->with('error', 'No user to unlock');
        }

        if (Hash::check($request->password, $user->password)) {
            Auth::login($user);

            // Clear lockscreen session
            session()->forget('locked_user_id');

            // Update login timestamp
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
                'is_online' => true,
            ]);

            // Log unlock event
            UserAuditLog::create([
                'user_id' => $user->id,
                'event' => 'unlock',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Incorrect password');
    }

    /**
     * Show password reset request form
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle password reset link email
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', 'Reset link sent to your email!')
            : back()->with('error', 'Unable to send reset link.');
    }

    /**
     * Show password reset form
     */
    public function showResetForm($token)
    {
        return view('auth.reset-password', compact('token'));
    }

    /**
     * Handle password reset
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill(['password' => Hash::make($password)])->save();

                // Log password change
                UserAuditLog::create([
                    'user_id' => $user->id,
                    'event' => 'password_change',
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect('/login')->with('status', 'Password reset successful!')
            : back()->with('error', 'Failed to reset password.');
    }

    // Show user profile page
    public function profile()
    {
        $user = Auth::user();
        $setting = \App\Models\Setting::first();

        return view('auth.profile', compact('user', 'setting'));
    }

    // Update non-sensitive user details
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // 1️⃣ Validate incoming data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // 2️⃣ Update user data
        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->phone = $validatedData['phone'] ?? null;
        $user->address = $validatedData['address'] ?? null;

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');

            // Delete old photo if exists
            if ($user->profile_photo && Storage::disk('public')->exists('profile_photos/' . $user->profile_photo)) {
                Storage::disk('public')->delete('profile_photos/' . $user->profile_photo);
            }

            // Store new photo in public disk
            $path = $file->store('profile_photos', 'public'); // ✅ public disk
            $user->profile_photo = basename($path);
        }

        // 4️⃣ Save all changes
        $user->save();

        // 5️⃣ Log audit event
        UserAuditLog::create([
            'user_id' => $user->id,
            'event' => 'profile_update',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'details' => 'Updated profile information',
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }


    // Update user password
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        // Validate input
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|confirmed|min:8',
        ]);

        // Check if current password matches
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('password_error', 'Current password is incorrect.');
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        // Log audit event
        UserAuditLog::create([
            'user_id' => $user->id,
            'event' => 'password_update',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'details' => 'User updated password',
        ]);

        return redirect()->back()->with('password_success', 'Password updated successfully.');
    }
}
