<?php

namespace App\Http\Controllers;

use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA as CoreGoogle2FA;
use PragmaRX\Google2FALaravel\Google2FA as LaravelGoogle2FA;

class TwoFactorController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $secret = null;
        $otpauthUri = null;

        if (! $user->google2fa_enabled) {
            $secret = $request->session()->get('two_factor_pending_secret');

            if (! $secret) {
                $secret = app(CoreGoogle2FA::class)->generateSecretKey(16);
                $request->session()->put('two_factor_pending_secret', $secret);
            }

            $issuer = (string) config('app.name', 'PIS HRIS');
            $otpauthUri = 'otpauth://totp/'.rawurlencode($issuer).':'.rawurlencode($user->username)
                .'?secret='.$secret.'&issuer='.rawurlencode($issuer);
        }

        return view('auth.two-factor', [
            'user' => $user,
            'secret' => $secret,
            'otpauthUri' => $otpauthUri,
        ]);
    }

    public function confirm(Request $request, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();

        if ($user->google2fa_enabled) {
            return redirect()->route('two-factor.show');
        }

        $data = $request->validate([
            'code' => ['required', 'string', 'max:10'],
        ], [
            'code.required' => 'Kode OTP wajib diisi.',
        ]);

        $secret = $request->session()->get('two_factor_pending_secret');

        if (! $secret) {
            throw ValidationException::withMessages([
                'code' => 'Sesi pengaturan 2FA kedaluwarsa. Muat ulang halaman.',
            ]);
        }

        $code = preg_replace('/\s+/', '', $data['code']);
        $valid = app(LaravelGoogle2FA::class)->verifyKey($secret, $code);

        if (! $valid) {
            throw ValidationException::withMessages([
                'code' => 'Kode OTP salah atau kedaluwarsa.',
            ]);
        }

        $user->forceFill([
            'google2fa_secret' => $secret,
            'google2fa_enabled' => true,
        ])->save();

        $request->session()->forget('two_factor_pending_secret');

        $audit->recordRaw('update', $user->getMorphClass(), $user->id, null, [
            'google2fa' => 'diaktifkan',
        ]);

        return redirect()->route('two-factor.show')->with('success', 'Verifikasi dua faktor diaktifkan.');
    }

    public function disable(Request $request, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'password' => ['required', 'string'],
        ], [
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'Kata sandi tidak sesuai.',
            ]);
        }

        $user->forceFill([
            'google2fa_secret' => null,
            'google2fa_enabled' => false,
        ])->save();

        $request->session()->forget('two_factor_pending_secret');

        $audit->recordRaw('update', $user->getMorphClass(), $user->id, null, [
            'google2fa' => 'dinonaktifkan',
        ]);

        return redirect()->route('two-factor.show')->with('success', 'Verifikasi dua faktor dinonaktifkan.');
    }
}
