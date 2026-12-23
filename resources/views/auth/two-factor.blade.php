@extends('layouts.app', [
    'title' => 'Verifikasi Dua Faktor',
    'heading' => 'Verifikasi Dua Faktor',
    'subheading' => 'Keamanan akun '.$user->username,
])

@section('content')
    <div class="max-w-2xl space-y-5">
        @if($user->google2fa_enabled)
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-6 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-emerald-900">Verifikasi dua faktor aktif</p>
                        <p class="mt-1 text-xs text-emerald-800">
                            Setiap kali masuk, Anda akan diminta kode 6 digit dari aplikasi authenticator.
                        </p>
                    </div>
                    <span class="rounded-full bg-emerald-200 px-2 py-0.5 text-xs font-medium text-emerald-800">Aktif</span>
                </div>
            </div>

            <form method="POST" action="{{ route('two-factor.disable') }}"
                  class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                @csrf
                <h2 class="text-sm font-semibold text-slate-800">Nonaktifkan verifikasi dua faktor</h2>
                <p class="mt-1 text-xs text-slate-500">Masukkan kata sandi akun Anda untuk mengonfirmasi.</p>
                <label class="mt-3 block text-sm font-medium text-slate-700">Kata sandi</label>
                <input type="password" name="password" required autocomplete="current-password"
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('password')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                <button class="mt-4 rounded-lg border border-rose-300 bg-white px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">
                    Nonaktifkan 2FA
                </button>
            </form>
        @else
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-800">Aktifkan verifikasi dua faktor</h2>
                <ol class="mt-3 list-decimal space-y-1 pl-5 text-sm text-slate-600">
                    <li>Pasang aplikasi authenticator (Google Authenticator, Microsoft Authenticator, atau Authy).</li>
                    <li>Tambahkan akun baru secara manual menggunakan kunci rahasia di bawah, atau tempel URI otpauth.</li>
                    <li>Masukkan kode 6 digit yang muncul untuk mengonfirmasi.</li>
                </ol>

                <div class="mt-4 rounded-lg bg-slate-50 p-4">
                    <p class="text-xs font-medium text-slate-500">Kunci rahasia</p>
                    <p class="mt-1 select-all break-all font-mono text-sm font-semibold tracking-wider text-slate-900">{{ $secret }}</p>
                    <p class="mt-3 text-xs font-medium text-slate-500">URI otpauth</p>
                    <p class="mt-1 select-all break-all rounded border border-slate-200 bg-white p-2 font-mono text-xs text-slate-700">{{ $otpauthUri }}</p>
                </div>

                <form method="POST" action="{{ route('two-factor.confirm') }}" class="mt-5">
                    @csrf
                    <label class="block text-sm font-medium text-slate-700">Kode OTP 6 digit</label>
                    <input type="text" name="code" inputmode="numeric" maxlength="10" required autocomplete="one-time-code"
                           value="{{ old('code') }}"
                           class="mt-1 w-48 rounded-lg border border-slate-300 px-3 py-2 font-mono text-sm tracking-widest">
                    @error('code')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    <div class="mt-4 flex items-center gap-3">
                        <button class="rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                            Aktifkan 2FA
                        </button>
                        <a href="{{ route('profile.show') }}" class="text-sm text-slate-600 hover:underline">Kembali ke profil</a>
                    </div>
                </form>
            </div>
        @endif
    </div>
@endsection
