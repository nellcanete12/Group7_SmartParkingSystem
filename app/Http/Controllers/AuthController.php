<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'These credentials do not match our records.']);
    }

    public function sendOtp(Request $request)
    {
        try {
            $data = $request->validate([
                'name'     => ['required', 'string', 'max:255'],
                'email'    => ['required', 'email', 'unique:users,email'],
                'password' => ['required', Password::min(8)->mixedCase()->numbers()],
            ]);

            $data['role'] = 'operator';

            $otp   = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $token = Str::random(40);

            Cache::put("otp:{$token}", [
                'otp'      => Hash::make($otp),
                'email'    => $data['email'],
                'name'     => $data['name'],
                'role'     => $data['role'],
                'password' => $data['password'],
            ], now()->addMinutes(10));

            Mail::raw("Your Smart Parking verification code is: {$otp}\n\nThis code expires in 10 minutes.", function ($message) use ($data) {
                $message->to($data['email'])
                        ->subject('Smart Parking — Email Verification Code');
            });

            return response()->json(['token' => $token]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => collect($e->errors())->flatten()->first()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('sendOtp error: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to send email. Please try again.'], 500);
        }
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp'   => ['required', 'digits:6'],
            'token' => ['required', 'string'],
        ]);

        $cached = Cache::get("otp:{$request->token}");

        if (! $cached || $cached['email'] !== $request->email) {
            return response()->json(['message' => 'Invalid or expired code.'], 422);
        }

        if (! Hash::check($request->otp, $cached['otp'])) {
            return response()->json(['message' => 'Incorrect verification code.'], 422);
        }

        Cache::put("otp:{$request->token}:verified", true, now()->addMinutes(5));

        return response()->json(['message' => 'OTP verified.']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'unique:users,email'],
            'password'  => ['required', Password::min(8)->mixedCase()->numbers()],
            'otp_token' => ['required', 'string'],
        ]);

        if (! Cache::get("otp:{$request->otp_token}:verified")) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Email verification expired. Please register again.']);
        }

        $cached = Cache::get("otp:{$request->otp_token}");

        if (!$cached) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Registration data expired. Please try again.']);
        }

        Cache::forget("otp:{$request->otp_token}");
        Cache::forget("otp:{$request->otp_token}:verified");

        $user = User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'password'          => Hash::make($cached['password']),
            'role'              => $cached['role'],
            'email_verified_at' => now(),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('status', 'Account created successfully! Welcome.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function sendResetOtp(Request $request)
    {
        try {
            $data = $request->validate([
                'email' => ['required', 'email', 'exists:users,email'],
            ]);

            $otp   = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $token = Str::random(40);

            Cache::put("reset_otp:{$token}", [
                'otp'   => Hash::make($otp),
                'email' => $data['email'],
            ], now()->addMinutes(10));

            Mail::raw("Your Smart Parking password reset code is: {$otp}\n\nThis code expires in 10 minutes.\n\nIf you didn't request this, please ignore this email.", function ($message) use ($data) {
                $message->to($data['email'])
                        ->subject('Smart Parking — Password Reset Code');
            });

            return response()->json([
                'token' => $token,
                'email' => $data['email']
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => collect($e->errors())->flatten()->first()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('sendResetOtp error: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to send reset email. Please try again.'], 500);
        }
    }

    public function verifyResetOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp'   => ['required', 'digits:6'],
            'token' => ['required', 'string'],
        ]);

        $cached = Cache::get("reset_otp:{$request->token}");

        if (! $cached || $cached['email'] !== $request->email) {
            return response()->json(['message' => 'Invalid or expired code.'], 422);
        }

        if (! Hash::check($request->otp, $cached['otp'])) {
            return response()->json(['message' => 'Incorrect verification code.'], 422);
        }

        Cache::put("reset_otp:{$request->token}:verified", true, now()->addMinutes(10));

        return response()->json(['message' => 'OTP verified.']);
    }

    public function resetPassword(Request $request)
    {
        // Validate and return JSON errors instead of redirecting
        try {
            $request->validate([
                'email'    => ['required', 'email', 'exists:users,email'],
                'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
                'token'    => ['required', 'string'],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => collect($e->errors())->flatten()->first()
            ], 422);
        }

        if (! Cache::get("reset_otp:{$request->token}:verified")) {
            return response()->json(['message' => 'Verification expired. Please try again.'], 422);
        }

        $user = User::where('email', $request->email)->first();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        Cache::forget("reset_otp:{$request->token}");
        Cache::forget("reset_otp:{$request->token}:verified");

        return response()->json(['message' => 'Password reset successful!']);
    }

    public function showResetForm(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        if (! Cache::get("reset_otp:{$token}:verified")) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Invalid or expired reset link.']);
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }
}