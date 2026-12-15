@extends('layouts.guest', ['title' => 'Masuk'])

@section('content')
    @if($errors->any())
        <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    @if(session('show_2fa'))
        <h2 class="text-lg font-semibold text-slate-900">Verifikasi Dua Faktor</h2>
        <p class="mt-1 text-sm text-slate-500">Masukkan 6 digit kode dari aplikasi autentikator Anda.</p>

        <form method="POST" action="{{ route('login.attempt') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label for="one_time_password" class="block text-sm font-medium text-slate-700">Kode OTP</label>
                <input id="one_time_password" name="one_time_password" type="text" inputmode="numeric"
                       autocomplete="one-time-code" maxlength="6" autofocus required
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-center text-lg tracking-[0.5em] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
            </div>
            <button type="submit" class="w-full rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('login.cancel') }}" class="mt-3">
            @csrf
            <button type="submit" class="w-full rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Batal, kembali ke login
            </button>
        </form>
    @else
        <h2 class="text-lg font-semibold text-slate-900">Masuk ke akun Anda</h2>
        <p class="mt-1 text-sm text-slate-500">Gunakan username atau email yang terdaftar.</p>

        <form method="POST" action="{{ route('login.attempt') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label for="username" class="block text-sm font-medium text-slate-700">Username atau Email</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Kata Sandi</label>
                <input id="password" name="password" type="password" required
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300">
                Ingat saya
            </label>

            <button type="submit" class="w-full rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                Masuk
            </button>
        </form>
    @endif
@endsection
