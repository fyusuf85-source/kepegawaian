@extends('layouts.guest', ['title' => 'Masuk'])

@section('content')
    @if(session('show_2fa'))
        <p class="form-kicker">Verifikasi akun</p>
        <h2>Verifikasi dua faktor</h2>
        <p class="form-intro">Masukkan 6 digit kode dari aplikasi autentikator Anda.</p>
    @else
        <p class="form-kicker">PIS HRIS</p>
        <h2>Selamat datang kembali</h2>
        <p class="form-intro">Masuk ke akun Anda untuk mengakses aplikasi kepegawaian.</p>
    @endif

    @if($errors->any())
        <div class="auth-error" role="alert">{{ $errors->first() }}</div>
    @endif

    @if(session('show_2fa'))
        <form method="POST" action="{{ route('login.attempt') }}" class="auth-form">
            @csrf
            <div class="field">
                <label for="one_time_password">Kode OTP</label>
                <input id="one_time_password" name="one_time_password" type="text" inputmode="numeric"
                       autocomplete="one-time-code" maxlength="6" autofocus required
                       class="otp-input" placeholder="000000">
            </div>
            <button type="submit" class="auth-primary">Verifikasi</button>
        </form>
        <form method="POST" action="{{ route('login.cancel') }}" class="cancel-form">
            @csrf
            <button type="submit" class="auth-secondary">Kembali ke halaman masuk</button>
        </form>
    @else
        <form method="POST" action="{{ route('login.attempt') }}" class="auth-form">
            @csrf
            <div class="field">
                <label for="username">Username atau email</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}"
                       placeholder="Masukkan username atau email" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <div class="password-field">
                    <input id="password" name="password" type="password" placeholder="Masukkan kata sandi"
                           autocomplete="current-password" required>
                    <button id="password-toggle" class="password-toggle" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <svg id="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg id="eye-closed" viewBox="0 0 24 24" aria-hidden="true" hidden><path d="M3 3l18 18M10 5.2A12 12 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3 3.8M6.3 6.8A17 17 0 0 0 2 12s3.5 7 10 7a12 12 0 0 0 4.3-.8M10 10a3 3 0 0 0 4 4"/></svg>
                    </button>
                </div>
            </div>
            <label class="remember">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Ingat saya
            </label>
            <button type="submit" class="auth-primary">Masuk</button>
        </form>
        <script>
        (function () {
            const button = document.getElementById('password-toggle');
            const password = document.getElementById('password');
            button.addEventListener('click', function () {
                const visible = password.type === 'password';
                password.type = visible ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(visible));
                button.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                document.getElementById('eye-open').toggleAttribute('hidden', visible);
                document.getElementById('eye-closed').toggleAttribute('hidden', !visible);
            });
        })();
        </script>
    @endif
@endsection