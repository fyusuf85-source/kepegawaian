<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Masuk' }} · Aplikasi Kepegawaian PIS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root{--auth-green:var(--pis-green,#07583f);--auth-dark:var(--pis-ink,#14231d);--auth-muted:var(--pis-muted,#5f6f65);--auth-line:var(--pis-line,#e8e4d9);--auth-gold:var(--pis-gold,#c6a15b);--auth-gold-strong:var(--pis-gold-strong,#8a6a2f);--auth-surface:var(--pis-surface,#faf9f5)}
        *,*::before,*::after{box-sizing:border-box}
        body{margin:0;background:var(--auth-surface);color:var(--auth-dark);font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;-webkit-font-smoothing:antialiased}
        button,input{font:inherit}button{cursor:pointer}[hidden]{display:none!important}
        .auth-shell{display:grid;grid-template-columns:minmax(380px,46%) minmax(0,1fr);min-height:100vh;min-height:100svh}
        .auth-identity{position:relative;isolation:isolate;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;gap:38px;padding:clamp(32px,5vw,76px);color:#fff;background:linear-gradient(150deg,#063b2c 0%,#07583f 55%,#0a6a49 100%)}
        .auth-identity::before{content:"";position:absolute;top:0;right:0;width:1px;height:100%;background:linear-gradient(180deg,transparent,rgba(198,161,91,.6),transparent);pointer-events:none}
        .identity-pattern{position:absolute;inset:0;width:100%;height:100%;z-index:-1;opacity:.16;pointer-events:none}
        .auth-brand{display:flex;align-items:center;gap:14px}
        .brand-mark{width:48px;height:48px;display:grid;place-items:center;flex-shrink:0;border:1px solid rgba(255,255,255,.36);border-radius:14px;background:rgba(255,255,255,.10);color:#fff}
        .brand-mark svg{width:30px;height:30px;fill:none;stroke:currentColor;stroke-width:1.55;stroke-linecap:round;stroke-linejoin:round}
        .brand-name{font-size:23px;font-weight:750;letter-spacing:-.045em;line-height:1.15}
        .brand-institution{font-size:13px;color:rgba(243,232,206,.82);margin-top:3px}
        .identity-main{max-width:510px}
        .identity-label{display:inline-flex;align-items:center;gap:8px;border:1px solid rgba(198,161,91,.42);background:rgba(255,255,255,.10);border-radius:100px;padding:6px 12px;font-size:11px;letter-spacing:.1em;text-transform:uppercase;font-weight:700;color:#f3e6c9}
        .identity-label i{width:7px;height:7px;border-radius:50%;background:var(--auth-gold)}
        .identity-main h1{margin:20px 0 14px;font-size:clamp(34px,3.5vw,56px);line-height:1.12;letter-spacing:-.055em;font-weight:730;color:#fff}
        .identity-main p{margin:0;max-width:420px;font-size:clamp(15px,1.25vw,18px);line-height:1.65;color:#e3efe8}
        .identity-art{display:block;width:min(100%,390px);height:auto;margin:30px 0 0;color:#b9d9c4;opacity:.7}
        .identity-footer{font-size:12px;color:rgba(243,232,206,.72);border-top:1px solid rgba(198,161,91,.28);padding-top:16px}
        .auth-form-panel{display:flex;align-items:center;justify-content:center;min-width:0;padding:42px clamp(24px,5vw,80px);background:var(--auth-surface)}
        .auth-form-wrap{width:100%;max-width:410px}
        .form-kicker{margin:0 0 9px;color:var(--auth-gold-strong);font-size:11px;font-weight:750;letter-spacing:.14em;text-transform:uppercase}
        .auth-form-wrap h2{margin:0;color:var(--auth-dark);font-size:clamp(27px,2.5vw,36px);font-weight:740;line-height:1.2;letter-spacing:-.045em}
        .form-intro{margin:8px 0 27px;font-size:15px;line-height:1.6;color:var(--auth-muted)}
        .auth-form{display:grid;gap:17px}
        .field{display:grid;gap:6px}
        .field label{font-size:13px;font-weight:650;color:#2f4338}
        .field input{width:100%;min-width:0;border:1px solid var(--pis-input-line,#d9d4c7);border-radius:10px;background:#fff;color:var(--auth-dark);padding:12px 13px;font-size:15px;line-height:1.4;transition:border-color .15s ease,box-shadow .15s ease}
        .field input::placeholder{color:#7c8b81}
        .field input:focus{outline:2px solid var(--pis-focus,#16815b);outline-offset:2px;border-color:var(--auth-green);box-shadow:0 0 0 4px rgba(22,129,91,.08)}
        .password-field{position:relative}
        .password-field input{padding-right:48px}
        .password-toggle{position:absolute;right:7px;top:50%;transform:translateY(-50%);display:grid;place-items:center;width:34px;height:34px;border:0;border-radius:7px;background:transparent;color:var(--auth-muted)}
        .password-toggle:hover{background:#f1eee4}
        .password-toggle svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
        .remember{display:flex;align-items:center;gap:9px;color:#43594b;font-size:14px}
        .remember input{width:17px;height:17px;accent-color:var(--auth-green)}
        .auth-primary,.auth-secondary{width:100%;border-radius:10px;padding:12px 16px;font-weight:700;font-size:15px;line-height:1.4}
        .auth-primary{border:1px solid var(--pis-green-strong,#063b2c);background:linear-gradient(180deg,var(--auth-green),var(--pis-green-strong,#063b2c));color:#fff;box-shadow:0 10px 22px -14px rgba(6,59,44,.65);transition:background .15s ease,box-shadow .15s ease}
        .auth-primary:hover{background:var(--pis-green-strong,#063b2c);box-shadow:0 12px 24px -14px rgba(6,59,44,.72)}
        .auth-secondary{border:1px solid var(--auth-line);background:#fff;color:#40594a}
        .auth-secondary:hover{background:#f3f0e6}
        button:focus-visible,input:focus-visible{outline:2px solid var(--pis-focus,#16815b);outline-offset:3px}
        .auth-error{border:1px solid #f1c5c5;border-radius:10px;background:#fff2f2;color:#902929;font-size:14px;padding:11px 13px;margin:0 0 18px}
        .form-footer{border-top:1px solid var(--auth-line);margin-top:28px;padding-top:17px;color:var(--auth-muted);font-size:12px;line-height:1.6}
        .otp-input{text-align:center;letter-spacing:.35em;font-size:23px!important}
        .cancel-form{margin-top:10px}
        @media(max-width:900px){
            .auth-shell{grid-template-columns:1fr;grid-template-rows:auto 1fr}
            .auth-identity{padding:20px 24px;gap:0}
            .brand-mark{width:40px;height:40px;border-radius:11px}
            .brand-mark svg{width:25px;height:25px}
            .brand-name{font-size:19px}.brand-institution{font-size:12px}
            .identity-main,.identity-footer{display:none}
            .auth-form-panel{align-items:flex-start;padding:clamp(30px,7vw,60px) 24px}
        }
        @media(max-width:420px){.auth-form-panel{padding:26px 20px}.auth-identity{padding:16px 20px}}
        @media(prefers-reduced-motion:reduce){*{scroll-behavior:auto!important}}
    </style>
    <script src="{{ asset('js/pis-theme.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/pis-theme.css') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=pis1" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('brand/favicon-32.png') }}?v=pis1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=pis1">
    <link rel="stylesheet" href="{{ asset('css/pis-brand.css') }}">
</head>
<body>
    @include('partials.theme-toggle', ['themeClass' => 'guest-theme-toggle'])
    <main class="auth-shell">
        <section class="auth-identity" aria-label="Identitas PIS HRIS">
            <svg class="identity-pattern" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <pattern id="geometry" width="96" height="96" patternUnits="userSpaceOnUse">
                        <path d="M48 0l12 20 20-4-4 20 20 12-20 12 4 20-20-4-12 20-12-20-20 4 4-20L0 48l20-12-4-20 20 4zM48 17l9 22 22 9-22 9-9 22-9-22-22-9 22-9z" fill="none" stroke="#c5f1d2" stroke-width="1"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#geometry)"/>
            </svg>
            <div class="auth-brand">
                <div class="brand-mark" >
                    <img src="{{ asset('brand/pis-logo.png') }}" alt="Logo PIS">
                </div>
                <div><div class="brand-name">PIS HRIS</div><div class="brand-institution">Pesantren Imam Syafi'i</div></div>
            </div>
            <div class="identity-main">
                <div class="identity-label"><i></i> Sistem Kepegawaian</div>
                <h1>Administrasi pegawai dalam satu ruang kerja.</h1>
                <p>Kelola layanan kepegawaian, presensi, dan administrasi Pesantren Imam Syafi'i dengan mudah.</p>
                <svg class="identity-art" viewBox="0 0 400 160" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                    <path d="M8 148h384M28 148V92l28-21 28 21v56M36 148V98h40v50M43 148v-31c0-9 6-15 13-20 7 5 13 11 13 20v31M84 148V84l27-17M316 148V84l-27-17M316 148V92l28-21 28 21v56M324 148V98h40v50M331 148v-31c0-9 6-15 13-20 7 5 13 11 13 20v31"/>
                    <path d="M111 148V79h178v69M120 148V86h160v62M147 79c2-24 21-37 53-54 32 17 51 30 53 54M200 25V12m-5 0h10M162 148v-23c0-18 17-32 38-44 21 12 38 26 38 44v23M173 148v-22c0-13 12-24 27-33 15 9 27 20 27 33v22M128 148v-22c0-8 5-14 11-18 6 4 11 10 11 18v22M250 148v-22c0-8 5-14 11-18 6 4 11 10 11 18v22"/>
                    <path d="M14 153h372M94 90h16m180 0h16M155 72h90" opacity=".6"/>
                </svg>
            </div>
            <div class="identity-footer">Aplikasi Kepegawaian · Pesantren Imam Syafi'i</div>
        </section>
        <section class="auth-form-panel" aria-label="Formulir akses aplikasi">
            <div class="auth-form-wrap">
                @yield('content')
                <p class="form-footer">Gunakan akun yang diberikan administrator. Aktivitas masuk dicatat oleh aplikasi. · v{{ config('app.version') }}</p>
            </div>
        </section>
    </main>
</body>
</html>