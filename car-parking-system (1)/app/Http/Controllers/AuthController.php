<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // ==============================
    // 🔐 LOGIN
    // ==============================
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            // Store admin session
            session(['admin' => $admin->id, 'admin_name' => $admin->name]);
            return redirect()
                ->route('dashboard')
                ->with('success', 'Welcome back, ' . $admin->name . '!');
        }

        return back()->withErrors(['email' => 'Invalid email or password.']);
    }

    // ==============================
    // 🚪 LOGOUT
    // ==============================
    public function logout()
    {
        session()->forget(['admin', 'admin_name']);
        session()->flush();
        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out successfully.');
    }

    // ==============================
    // 🧾 REGISTER
    // ==============================
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:admins',
            'password' => 'required|min:6|confirmed'
        ]);

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        session(['admin' => $admin->id, 'admin_name' => $admin->name]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Registration successful! Welcome, ' . $admin->name . '.');
    }

    // ==============================
    // 🔄 FORGOT PASSWORD
    // ==============================
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            return back()->withErrors(['email' => 'No account found with that email.']);
        }

        $token = Str::random(60);
        $admin->update(['remember_token' => $token]);

        $resetLink = url('/reset-password/' . $token);

        try {
            Mail::raw("Click here to reset your password: $resetLink", function ($message) use ($admin) {
                $message->to($admin->email)
                        ->subject('Reset Your Password');
            });
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Failed to send email. Check your mail configuration.']);
        }

        return back()->with('success', 'Password reset link sent to your email!');
    }

    // ==============================
    // 🔑 RESET PASSWORD
    // ==============================
    public function showResetForm($token)
    {
        return view('auth.reset-password', compact('token'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:6|confirmed'
        ]);

        $admin = Admin::where('remember_token', $request->token)->first();

        if (!$admin) {
            return back()->withErrors(['token' => 'Invalid or expired token.']);
        }

        $admin->update([
            'password' => Hash::make($request->password),
            'remember_token' => null
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Password reset successfully! You can now log in.');
    }
}
