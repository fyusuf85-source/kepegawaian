<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PragmaRX\Google2FALaravel\Google2FA;

class LoginController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        if ($request->session()->has('google2fa_pending_user_id') && ! session('show_2fa')) {
            session()->flash('show_2fa', true);
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        // 2FA Challenge flow (tanpa menyimpan/mengirim ulang password plaintext)
        if ($request->session()->has('google2fa_pending_user_id') && $request->has('one_time_password')) {
            $pendingId = $request->session()->get('google2fa_pending_user_id');
            $pendingUser = User::find($pendingId);

            if ($pendingUser && $pendingUser->is_active && $pendingUser->google2fa_enabled && $pendingUser->google2fa_secret) {
                $otpData = $request->validate([
                    'one_time_password' => ['required', 'string', 'max:10'],
                ], [
                    'one_time_password.required' => 'Kode OTP wajib diisi.',
                ]);

                $rateKey = Str::lower($pendingUser->username).'|'.$request->ip();
                if (RateLimiter::tooManyAttempts($rateKey, 5)) {
                    $this->logAttempt($request, $pendingUser, $pendingUser->username, false, 'throttled');

                    throw ValidationException::withMessages([
                        'one_time_password' => 'Terlalu banyak percobaan OTP. Coba lagi dalam '.RateLimiter::availableIn($rateKey).' detik.',
                    ]);
                }

                $google2fa = app(Google2FA::class);
                if (! $google2fa->verifyKey($pendingUser->google2fa_secret, $otpData['one_time_password'])) {
                    RateLimiter::hit($rateKey, 60);
                    $this->logAttempt($request, $pendingUser, $pendingUser->username, false, 'invalid_otp');

                    return redirect()->route('login')
                        ->with('show_2fa', true)
                        ->withErrors(['one_time_password' => 'Kode OTP salah atau kedaluwarsa.']);
                }

                RateLimiter::clear($rateKey);
                $remember = (bool) $request->session()->pull('google2fa_remember', false);
                $request->session()->forget('google2fa_pending_user_id');
                Auth::login($pendingUser, $remember);
                $request->session()->regenerate();
                $request->session()->put('google2fa_verified', true);
                $pendingUser->forceFill(['last_login_at' => now()])->saveQuietly();
                $this->logAttempt($request, $pendingUser, $pendingUser->username, true);

                return redirect()->intended(route('dashboard'));
            }

            $request->session()->forget(['google2fa_pending_user_id', 'google2fa_remember']);
        }

        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ]);

        $request->session()->forget(['google2fa_pending_user_id', 'google2fa_remember']);

        $key = Str::lower($credentials['username']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->logAttempt($request, null, $credentials['username'], false, 'throttled');

            throw ValidationException::withMessages([
                'username' => 'Terlalu banyak percobaan masuk. Coba lagi dalam '.RateLimiter::availableIn($key).' detik.',
            ]);
        }

        RateLimiter::hit($key, 60);

        $user = User::query()
            ->where('username', $credentials['username'])
            ->orWhere('email', $credentials['username'])
            ->first();

        if (! $user || ! Auth::validate(
            ['username' => $user->username, 'password' => $credentials['password']]
        )) {
            $this->logAttempt($request, $user, $credentials['username'], false, 'invalid_credentials');

            throw ValidationException::withMessages([
                'username' => 'Username atau kata sandi tidak sesuai.',
            ]);
        }

        if (! $user->is_active) {
            $this->logAttempt($request, $user, $credentials['username'], false, 'inactive');

            throw ValidationException::withMessages([
                'username' => 'Akun Anda nonaktif. Hubungi administrator.',
            ]);
        }

        // Jika 2FA enabled, simpan pending dan minta OTP
        if ($user->google2fa_enabled && $user->google2fa_secret) {
            $request->session()->put('google2fa_pending_user_id', $user->id);
            $request->session()->put('google2fa_remember', $request->boolean('remember'));

            return redirect()->route('login')->with('show_2fa', true);
        }

        // Login normal
        Auth::login($user, $request->boolean('remember'));
        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->saveQuietly();

        $this->logAttempt($request, $user, $credentials['username'], true);

        return redirect()->intended(route('dashboard'));
    }

    public function cancelTwoFactor(Request $request): RedirectResponse
    {
        $request->session()->forget(['google2fa_pending_user_id', 'google2fa_remember', 'show_2fa']);

        return redirect()->route('login');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function logAttempt(
        Request $request,
        ?User $user,
        string $username,
        bool $success,
        ?string $reason = null
    ): void {
        LoginHistory::create([
            'user_id' => $user?->id,
            'username_attempt' => Str::limit($username, 100),
            'success' => $success,
            'failure_reason' => $reason,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 255),
            'login_at' => now(),
        ]);
    }
}
