@php
    $isRegisterMode = session('auth_mode') === 'register'
        || $errors->hasAny(['nama', 'no_hp'])
        || ($initialMode ?? null) === 'register'
        || request()->query('mode') === 'register';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isRegisterMode ? 'Daftar' : 'Masuk' }} | RISE Community</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon-rise.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#DCE8F8] via-[#E8F0FC] to-[#D2E1F6] p-4 text-[#101828] antialiased sm:p-6 lg:p-8">
    {{-- Frame Utama di Dalam Latar Biru Muda --}}
    <div class="relative mx-auto flex min-h-[calc(100vh-2rem)] max-w-[1380px] flex-col overflow-hidden rounded-[32px] border border-white/90 bg-[#F8FAFC] shadow-[0_28px_70px_-20px_rgba(11,37,89,0.22)] sm:min-h-[calc(100vh-3rem)] lg:h-[calc(100vh-4rem)] lg:min-h-[640px] lg:flex-row">
        {{-- Latar Belakang Deep Midnight Charcoal-Navy + Lengkungan Organik S-Wave Ganda (Desktop) --}}
        <div class="pointer-events-none absolute inset-0 hidden lg:block" aria-hidden="true">
            <svg viewBox="0 0 1440 900"
                 preserveAspectRatio="none"
                 class="h-full w-full">
                <defs>
                    <linearGradient id="riseLoginBg" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#09111E"/>
                        <stop offset="55%" stop-color="#101828"/>
                        <stop offset="100%" stop-color="#182742"/>
                    </linearGradient>
                    <linearGradient id="riseWaveRibbon" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#223557" stop-opacity="0.45"/>
                        <stop offset="50%" stop-color="#335285" stop-opacity="0.35"/>
                        <stop offset="100%" stop-color="#1B2B47" stop-opacity="0.5"/>
                    </linearGradient>
                </defs>

                {{-- Layer Ribbon Biru Keabu-abuan (Mengikuti Kurva Utama Secara Konsisten) --}}
                <path d="M 0,215 C 18,150 55,148 135,145 C 215,142 252,95 235,0 L 685,0 C 735,35 765,115 745,195 C 725,275 685,350 692,445 C 698,545 775,635 778,745 C 780,825 760,868 745,900 L 0,900 Z"
                      fill="url(#riseWaveRibbon)"/>

                {{-- Layer Utama Deep Midnight Charcoal-Navy --}}
                <path d="M 0,215 C 18,150 55,148 135,145 C 215,142 252,95 235,0 L 645,0 C 695,35 725,115 705,195 C 685,275 645,350 652,445 C 658,545 735,635 738,745 C 740,825 720,868 705,900 L 0,900 Z"
                      fill="url(#riseLoginBg)"/>
            </svg>

            {{-- Ambient Glow Halus Khas RISE --}}
            <div class="absolute -top-24 -left-24 h-80 w-80 rounded-full bg-[#FED804]/[0.07] blur-3xl"></div>
            <div class="absolute bottom-20 left-1/4 h-64 w-64 rounded-full bg-[#003EC3]/[0.12] blur-3xl"></div>
        </div>

        {{-- Dekorasi Lingkaran Halus di Pojok Kanan Bawah --}}
        <div class="pointer-events-none absolute -right-24 -bottom-24 hidden h-80 w-80 rounded-full border border-[#101828]/[0.05] lg:block" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-10 -bottom-10 hidden h-48 w-48 rounded-full border border-[#FED804]/35 lg:block" aria-hidden="true"></div>

        {{-- Kolom Kiri: Brand Notch + Headline --}}
        <div class="relative z-10 flex w-full flex-col justify-between bg-gradient-to-br from-[#09111E] via-[#101828] to-[#182742] lg:w-[54%] lg:bg-none">
            {{-- Notch Brand di Pojok Kiri Atas (Tanpa Garis di Atas Logo) --}}
            <div class="flex items-center">
                <a href="{{ route('home.welcome') }}"
                   class="inline-flex items-center gap-3 rounded-br-[32px] bg-[#F8FAFC] py-4 pr-8 pl-6 sm:pl-8 lg:rounded-none lg:bg-transparent lg:py-5 lg:pr-10">
                    <img src="{{ Storage::url('rise-community/logo/rise-logo.png') }}"
                         alt="Logo RISE Community"
                         class="h-10 w-auto object-contain">
                    <div class="leading-tight">
                        <span class="block text-base font-extrabold tracking-tight text-[#E5A900]">RISE</span>
                        <span class="block text-[10px] font-bold tracking-[0.2em] text-[#E5A900] uppercase">COMMUNITY</span>
                    </div>
                </a>
            </div>

            {{-- Konten Hero Kiri --}}
            <div class="px-6 py-10 sm:px-10 lg:my-auto lg:px-14 lg:py-16 xl:px-16">
                <p class="text-[11px] font-extrabold tracking-[0.2em] text-slate-300 uppercase">
                    RUANG UNTUK BERTUMBUH
                </p>

                <h1 class="mt-4 grid max-w-[560px] grid-cols-1 grid-rows-1 text-2xl font-extrabold leading-[1.16] tracking-tight text-white sm:text-3xl lg:text-[2.5rem] xl:text-[2.75rem]"
                    aria-label="Tumbuh dan berkarya bersama.">
                    {{-- Sizer tak terlihat agar tinggi tetap konsisten tanpa layout shift --}}
                    <span class="pointer-events-none invisible col-start-1 row-start-1 select-none" aria-hidden="true">
                        Terhubung, berkembang, dan menginspirasi.
                    </span>

                    {{-- Teks aktif dengan efek mengetik --}}
                    <span class="col-start-1 row-start-1" data-typing-headline aria-hidden="true">
                        <span data-typed-before>Tumbuh dan berkarya </span><span data-typed-accent class="text-[#FED804]">bersama.</span><span data-typed-after></span><span class="ml-1 inline-block h-[0.82em] w-[3px] translate-y-0.5 animate-pulse rounded-full bg-[#FED804]" aria-hidden="true"></span>
                    </span>
                </h1>

                <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-300/90 sm:text-base">
                    Terhubung dengan sesama, kembangkan potensimu, dan ciptakan pengalaman bermakna bersama RISE Community.
                </p>
            </div>

            <div class="hidden h-8 lg:block" aria-hidden="true"></div>
        </div>

        {{-- Kolom Kanan: Card Form Login / Daftar Melayang --}}
        <main class="relative z-10 flex flex-1 flex-col items-center justify-center px-5 py-8 sm:px-8 lg:w-[46%] lg:overflow-y-auto lg:py-6">
            <div class="w-full max-w-[440px]">
                <div class="rounded-[28px] border border-white bg-white p-6 shadow-[0_32px_70px_-15px_rgba(11,37,89,0.22),0_10px_24px_-8px_rgba(16,24,40,0.08)] sm:p-8">
                    {{-- PANEL 1: FORM MASUK --}}
                    <div data-auth-panel="login"
                         class="transition-[opacity,transform] duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none {{ $isRegisterMode ? 'hidden opacity-0 translate-y-2' : 'opacity-100 translate-y-0' }}">
                        <h2 class="text-2xl font-extrabold tracking-tight text-[#101828]">
                            Masuk ke Akun
                        </h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-500 sm:text-[13px] sm:whitespace-nowrap">
                            Masuk menggunakan akun RISE Community yang terdaftar.
                        </p>

                        <form action="{{ route('auth.adlogin') }}" method="POST" novalidate data-login-form class="mt-6 space-y-4">
                            @csrf

                            <div>
                                <label for="email" class="mb-1.5 block text-xs font-bold text-[#101828]">
                                    Alamat Email
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                            <rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                        </svg>
                                    </span>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           value="{{ $isRegisterMode ? '' : old('email') }}"
                                           required
                                           autofocus
                                           placeholder="nama@email.com"
                                           data-error-input="email"
                                           class="w-full rounded-xl border bg-[#F1F5F9]/85 py-3 pr-4 pl-10 text-sm font-medium text-[#101828] placeholder:text-slate-400 transition focus:bg-white focus:ring-4 focus:outline-none {{ ! $isRegisterMode && $errors->has('email') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-[#E2E8F0] focus:border-[#101828] focus:ring-[#FED804]/25' }}">
                                </div>
                                <p data-error-msg="email" class="mt-1.5 text-xs font-medium text-red-600 {{ ! $isRegisterMode && $errors->has('email') ? '' : 'hidden' }}">{{ ! $isRegisterMode ? $errors->first('email') : '' }}</p>
                            </div>

                            <div>
                                <label for="password" class="mb-1.5 block text-xs font-bold text-[#101828]">
                                    Kata Sandi
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                        </svg>
                                    </span>
                                    <input type="password"
                                           id="password"
                                           name="password"
                                           required
                                           placeholder="••••••••"
                                           data-error-input="password"
                                           class="w-full rounded-xl border bg-[#F1F5F9]/85 py-3 pr-11 pl-10 text-sm font-medium text-[#101828] placeholder:text-slate-400 transition focus:bg-white focus:ring-4 focus:outline-none {{ ! $isRegisterMode && $errors->has('password') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-[#E2E8F0] focus:border-[#101828] focus:ring-[#FED804]/25' }}">
                                    <button type="button"
                                            data-toggle-password="password"
                                            aria-label="Tampilkan atau sembunyikan kata sandi"
                                            class="absolute inset-y-0 right-3.5 flex cursor-pointer items-center text-slate-400 transition-colors hover:text-[#101828]">
                                        <svg data-eye-open xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                            <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hidden h-4 w-4" aria-hidden="true">
                                            <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/>
                                        </svg>
                                    </button>
                                </div>
                                <p data-error-msg="password" class="mt-1.5 text-xs font-medium text-red-600 {{ ! $isRegisterMode && $errors->has('password') ? '' : 'hidden' }}">{{ ! $isRegisterMode ? $errors->first('password') : '' }}</p>
                            </div>

                            {{-- CAPTCHA Penjumlahan Sederhana --}}
                            <div>
                                <div class="mb-1.5 flex items-center justify-between gap-2">
                                    <label for="captcha" class="text-xs font-bold text-[#101828]" data-captcha-question>
                                        Berapa hasil dari {{ $captchaA ?? 0 }} + {{ $captchaB ?? 0 }}?
                                    </label>
                                    <button type="button"
                                            data-refresh-captcha
                                            data-refresh-url="{{ route('auth.captcha.refresh') }}"
                                            class="inline-flex cursor-pointer items-center gap-1 text-[11px] font-bold text-[#0B2559] transition-colors hover:text-[#003EC3]">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3" aria-hidden="true">
                                            <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>
                                        </svg>
                                        <span>Ganti Soal</span>
                                    </button>
                                </div>
                                <input type="text"
                                       inputmode="numeric"
                                       autocomplete="off"
                                       id="captcha"
                                       name="captcha"
                                       required
                                       placeholder="Masukkan hasil penjumlahan"
                                       data-error-input="captcha"
                                       class="w-full rounded-xl border bg-[#F1F5F9]/85 px-4 py-3 text-sm font-medium text-[#101828] placeholder:text-slate-400 transition focus:bg-white focus:ring-4 focus:outline-none {{ ! $isRegisterMode && $errors->has('captcha') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-[#E2E8F0] focus:border-[#101828] focus:ring-[#FED804]/25' }}">
                                <p data-error-msg="captcha" class="mt-1.5 text-xs font-medium text-red-600 {{ ! $isRegisterMode && $errors->has('captcha') ? '' : 'hidden' }}">{{ ! $isRegisterMode ? $errors->first('captcha') : '' }}</p>
                            </div>

                            <div class="pt-2">
                                <button type="submit"
                                        data-login-submit
                                        class="rise-holo-btn group inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#FED804] px-6 py-3.5 text-sm font-extrabold text-[#101828] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#ffe135] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828] disabled:cursor-not-allowed disabled:opacity-85 disabled:hover:translate-y-0">
                                    <svg data-login-spinner class="hidden h-4 w-4 animate-spin text-[#101828]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                                    </svg>
                                    <span data-login-btn-text class="relative z-10">Masuk Sekarang</span>
                                    <svg data-login-arrow xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="relative z-10 h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">
                                        <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </form>

                        <p class="mt-5 text-center text-xs text-slate-500">
                            Belum punya akun RISE?
                            <button type="button"
                                    data-switch-auth="register"
                                    class="cursor-pointer font-extrabold text-[#0B2559] transition-colors hover:text-[#003EC3]">
                                Daftar
                            </button>
                        </p>
                    </div>

                    {{-- PANEL 2: FORM PENDAFTARAN --}}
                    <div data-auth-panel="register"
                         class="transition-[opacity,transform] duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none {{ $isRegisterMode ? 'opacity-100 translate-y-0' : 'hidden opacity-0 translate-y-2' }}">
                        <h2 class="text-2xl font-extrabold tracking-tight text-[#101828]">
                            Buat Akun Baru
                        </h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-500 sm:text-[13px] sm:whitespace-nowrap">
                            Lengkapi data dirimu untuk bergabung di RISE Community.
                        </p>

                        <form action="{{ route('auth.register') }}" method="POST" novalidate data-register-form class="mt-4 space-y-3">
                            @csrf

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label for="reg-nama" class="mb-1 block text-xs font-bold text-[#101828]">
                                        Nama Lengkap
                                    </label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                                            </svg>
                                        </span>
                                        <input type="text"
                                               id="reg-nama"
                                               name="nama"
                                               value="{{ $isRegisterMode ? old('nama') : '' }}"
                                               required
                                               placeholder="Nama lengkap"
                                               data-reg-input="nama"
                                               class="w-full rounded-xl border bg-[#F1F5F9]/85 py-2.5 pr-3 pl-10 text-sm font-medium text-[#101828] placeholder:text-slate-400 transition focus:bg-white focus:ring-4 focus:outline-none {{ $isRegisterMode && $errors->has('nama') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-[#E2E8F0] focus:border-[#101828] focus:ring-[#FED804]/25' }}">
                                    </div>
                                    <p data-reg-error="nama" class="mt-1 text-[11px] font-medium text-red-600 {{ $isRegisterMode && $errors->has('nama') ? '' : 'hidden' }}">{{ $isRegisterMode ? $errors->first('nama') : '' }}</p>
                                </div>

                                <div>
                                    <label for="reg-no-hp" class="mb-1 block text-xs font-bold text-[#101828]">
                                        Nomor HP
                                    </label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                                <rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>
                                            </svg>
                                        </span>
                                        <input type="tel"
                                               inputmode="numeric"
                                               pattern="[0-9]*"
                                               id="reg-no-hp"
                                               name="no_hp"
                                               value="{{ $isRegisterMode ? old('no_hp') : '' }}"
                                               required
                                               maxlength="15"
                                               placeholder="08xxxxxxxxxx"
                                               data-reg-input="no_hp"
                                               class="w-full rounded-xl border bg-[#F1F5F9]/85 py-2.5 pr-3 pl-10 text-sm font-medium text-[#101828] placeholder:text-slate-400 transition focus:bg-white focus:ring-4 focus:outline-none {{ $isRegisterMode && $errors->has('no_hp') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-[#E2E8F0] focus:border-[#101828] focus:ring-[#FED804]/25' }}">
                                    </div>
                                    <p data-reg-error="no_hp" class="mt-1 text-[11px] font-medium text-red-600 {{ $isRegisterMode && $errors->has('no_hp') ? '' : 'hidden' }}">{{ $isRegisterMode ? $errors->first('no_hp') : '' }}</p>
                                </div>
                            </div>

                            <div>
                                <label for="reg-email" class="mb-1 block text-xs font-bold text-[#101828]">
                                    Alamat Email
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                            <rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                        </svg>
                                    </span>
                                    <input type="email"
                                           id="reg-email"
                                           name="email"
                                           value="{{ $isRegisterMode ? old('email') : '' }}"
                                           required
                                           placeholder="nama@email.com"
                                           data-reg-input="email"
                                           class="w-full rounded-xl border bg-[#F1F5F9]/85 py-2.5 pr-4 pl-10 text-sm font-medium text-[#101828] placeholder:text-slate-400 transition focus:bg-white focus:ring-4 focus:outline-none {{ $isRegisterMode && $errors->has('email') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-[#E2E8F0] focus:border-[#101828] focus:ring-[#FED804]/25' }}">
                                </div>
                                <p data-reg-error="email" class="mt-1 text-[11px] font-medium text-red-600 {{ $isRegisterMode && $errors->has('email') ? '' : 'hidden' }}">{{ $isRegisterMode ? $errors->first('email') : '' }}</p>
                            </div>

                            <div>
                                <label for="reg-password" class="mb-1 block text-xs font-bold text-[#101828]">
                                    Kata Sandi
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                        </svg>
                                    </span>
                                    <input type="password"
                                           id="reg-password"
                                           name="password"
                                           required
                                           placeholder="••••••••"
                                           data-reg-input="password"
                                           class="w-full rounded-xl border bg-[#F1F5F9]/85 py-2.5 pr-11 pl-10 text-sm font-medium text-[#101828] placeholder:text-slate-400 transition focus:bg-white focus:ring-4 focus:outline-none {{ $isRegisterMode && $errors->has('password') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-[#E2E8F0] focus:border-[#101828] focus:ring-[#FED804]/25' }}">
                                    <button type="button"
                                            data-toggle-password="reg-password"
                                            aria-label="Tampilkan atau sembunyikan kata sandi"
                                            class="absolute inset-y-0 right-3.5 flex cursor-pointer items-center text-slate-400 transition-colors hover:text-[#101828]">
                                        <svg data-eye-open xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                            <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hidden h-4 w-4" aria-hidden="true">
                                            <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/>
                                        </svg>
                                    </button>
                                </div>
                                <p data-reg-error="password" class="mt-1 text-xs font-medium text-red-600 {{ $isRegisterMode && $errors->has('password') ? '' : 'hidden' }}">{{ $isRegisterMode ? $errors->first('password') : '' }}</p>

                                {{-- Daftar Persyaratan Kata Sandi Real-Time (Grid Kompak) --}}
                                <ul class="mt-2 grid grid-cols-1 gap-x-3 gap-y-1 rounded-xl bg-[#F8FAFC] p-2.5 text-[11px] sm:grid-cols-2" aria-label="Persyaratan kata sandi">
                                    @php
                                        $pwRules = [
                                            ['key' => 'min8', 'label' => 'Minimal 8 karakter', 'span' => false],
                                            ['key' => 'upper', 'label' => 'Huruf besar (A–Z)', 'span' => false],
                                            ['key' => 'lower', 'label' => 'Huruf kecil (a–z)', 'span' => false],
                                            ['key' => 'number', 'label' => 'Angka (0–9)', 'span' => false],
                                            ['key' => 'special', 'label' => 'Karakter khusus (@, #, !, dll.)', 'span' => true],
                                        ];
                                    @endphp
                                    @foreach($pwRules as $rule)
                                        <li data-pw-rule="{{ $rule['key'] }}" class="flex items-center gap-1.5 text-slate-500 transition-colors duration-200 {{ $rule['span'] ? 'sm:col-span-2' : '' }}">
                                            <span class="flex h-4 w-4 shrink-0 items-center justify-center">
                                                <span data-pw-dot class="h-1.5 w-1.5 rounded-full bg-slate-300 transition-all duration-200"></span>
                                                <svg data-pw-check xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" class="hidden h-3.5 w-3.5 text-emerald-600 transition-all duration-200" aria-hidden="true">
                                                    <path d="M20 6 9 17l-5-5"/>
                                                </svg>
                                            </span>
                                            <span>{{ $rule['label'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="pt-1.5">
                                <button type="submit"
                                        data-register-submit
                                        class="rise-holo-btn group inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#FED804] px-6 py-3.5 text-sm font-extrabold text-[#101828] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#ffe135] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828] disabled:cursor-not-allowed disabled:opacity-85 disabled:hover:translate-y-0">
                                    <svg data-reg-spinner class="hidden h-4 w-4 animate-spin text-[#101828]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                                    </svg>
                                    <span data-reg-btn-text class="relative z-10">Daftar</span>
                                    <svg data-reg-arrow xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="relative z-10 h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">
                                        <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </form>

                        <p class="mt-5 text-center text-xs text-slate-500">
                            Sudah punya akun?
                            <button type="button"
                                    data-switch-auth="login"
                                    class="cursor-pointer font-extrabold text-[#0B2559] transition-colors hover:text-[#003EC3]">
                                Masuk
                            </button>
                        </p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    @include('partials.auth-loader')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const authLoader = document.getElementById('rise-auth-loader');
            const showAuthLoader = () => {
                if (!authLoader) return;
                authLoader.classList.remove('hidden');
                authLoader.classList.add('flex');
                void authLoader.offsetWidth;
                authLoader.classList.remove('opacity-0');
                authLoader.classList.add('opacity-100');
            };
            const hideAuthLoader = () => {
                if (!authLoader) return;
                authLoader.classList.remove('opacity-100');
                authLoader.classList.add('opacity-0', 'hidden');
                authLoader.classList.remove('flex');
            };
            document.querySelectorAll('[data-toggle-password]').forEach((toggleBtn) => {
                const targetId = toggleBtn.getAttribute('data-toggle-password');
                const input = targetId ? document.getElementById(targetId) : null;
                if (!input) return;

                const eyeOpen = toggleBtn.querySelector('[data-eye-open]');
                const eyeClosed = toggleBtn.querySelector('[data-eye-closed]');

                toggleBtn.addEventListener('click', () => {
                    const isPassword = input.getAttribute('type') === 'password';
                    input.setAttribute('type', isPassword ? 'text' : 'password');
                    if (eyeOpen && eyeClosed) {
                        eyeOpen.classList.toggle('hidden', isPassword);
                        eyeClosed.classList.toggle('hidden', !isPassword);
                    }
                });
            });

            // Smooth Card Switch: Login <-> Register (no reload, updates URL & title)
            const loginPanel = document.querySelector('[data-auth-panel="login"]');
            const registerPanel = document.querySelector('[data-auth-panel="register"]');
            const loginUrl = @json(route('auth.login'));
            const registerUrl = @json(route('auth.register.form'));

            const switchAuthPanel = (target) => {
                if (!loginPanel || !registerPanel) return;
                const isRegister = target === 'register';
                const showEl = isRegister ? registerPanel : loginPanel;
                const hideEl = isRegister ? loginPanel : registerPanel;

                document.title = isRegister ? 'Daftar | RISE Community' : 'Masuk | RISE Community';
                if (window.history && typeof window.history.replaceState === 'function') {
                    window.history.replaceState(null, '', isRegister ? registerUrl : loginUrl);
                }

                hideEl.classList.remove('opacity-100', 'translate-y-0');
                hideEl.classList.add('opacity-0', 'translate-y-2');

                const finishSwitch = () => {
                    hideEl.classList.add('hidden');
                    showEl.classList.remove('hidden');
                    void showEl.offsetWidth;
                    showEl.classList.remove('opacity-0', 'translate-y-2');
                    showEl.classList.add('opacity-100', 'translate-y-0');
                    const firstInput = showEl.querySelector('input:not([type="hidden"])');
                    if (firstInput) firstInput.focus();
                };

                const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (reduceMotion) {
                    finishSwitch();
                } else {
                    window.setTimeout(finishSwitch, 220);
                }
            };

            document.querySelectorAll('[data-switch-auth]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    switchAuthPanel(btn.getAttribute('data-switch-auth'));
                });
            });

            const form = document.querySelector('[data-login-form]');
            const emailInput = document.getElementById('email');
            const captchaInput = document.getElementById('captcha');
            const submitBtn = document.querySelector('[data-login-submit]');
            const spinner = document.querySelector('[data-login-spinner]');
            const btnText = document.querySelector('[data-login-btn-text]');
            const btnArrow = document.querySelector('[data-login-arrow]');
            const refreshBtn = document.querySelector('[data-refresh-captcha]');
            const captchaQuestionEl = document.querySelector('[data-captcha-question]');

            const setFieldError = (field, message) => {
                const input = document.querySelector(`[data-error-input="${field}"]`);
                const msgEl = document.querySelector(`[data-error-msg="${field}"]`);
                if (input) {
                    input.classList.toggle('border-red-500', Boolean(message));
                    input.classList.toggle('focus:border-red-500', Boolean(message));
                    input.classList.toggle('focus:ring-red-500/15', Boolean(message));
                    input.classList.toggle('border-[#E2E8F0]', !message);
                    input.classList.toggle('focus:border-[#101828]', !message);
                    input.classList.toggle('focus:ring-[#FED804]/25', !message);
                }
                if (msgEl) {
                    msgEl.textContent = message || '';
                    msgEl.classList.toggle('hidden', !message);
                }
            };

            const setLoadingState = (isLoading) => {
                if (!submitBtn) return;
                submitBtn.disabled = isLoading;
                if (spinner) spinner.classList.toggle('hidden', !isLoading);
                if (btnArrow) btnArrow.classList.toggle('hidden', isLoading);
                if (btnText) btnText.textContent = isLoading ? 'Sedang masuk...' : 'Masuk Sekarang';
            };

            ['email', 'password', 'captcha'].forEach((field) => {
                const input = document.querySelector(`[data-error-input="${field}"]`);
                if (input) {
                    input.addEventListener('input', () => setFieldError(field, ''));
                }
            });

            if (refreshBtn && captchaQuestionEl) {
                refreshBtn.addEventListener('click', async () => {
                    const url = refreshBtn.getAttribute('data-refresh-url');
                    if (!url) return;
                    refreshBtn.disabled = true;
                    try {
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        if (res.ok) {
                            const data = await res.json();
                            if (data.question) {
                                captchaQuestionEl.textContent = data.question;
                            }
                            if (captchaInput) {
                                captchaInput.value = '';
                                setFieldError('captcha', '');
                                captchaInput.focus();
                            }
                        }
                    } finally {
                        refreshBtn.disabled = false;
                    }
                });
            }

            let isSubmitting = false;
            if (form) {
                form.addEventListener('submit', (e) => {
                    if (isSubmitting) {
                        e.preventDefault();
                        return;
                    }

                    let hasError = false;
                    const emailVal = (emailInput?.value || '').trim();
                    const passwordVal = passwordInput?.value || '';
                    const captchaVal = (captchaInput?.value || '').trim();
                    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                    if (emailVal === '') {
                        setFieldError('email', 'Email wajib diisi.');
                        hasError = true;
                    } else if (!emailPattern.test(emailVal)) {
                        setFieldError('email', 'Format email tidak valid.');
                        hasError = true;
                    } else {
                        setFieldError('email', '');
                    }

                    if (passwordVal === '') {
                        setFieldError('password', 'Kata sandi wajib diisi.');
                        hasError = true;
                    } else {
                        setFieldError('password', '');
                    }

                    if (captchaVal === '') {
                        setFieldError('captcha', 'Jawaban CAPTCHA wajib diisi.');
                        hasError = true;
                    } else {
                        setFieldError('captcha', '');
                    }

                    if (hasError) {
                        e.preventDefault();
                        return;
                    }

                    isSubmitting = true;
                    setLoadingState(true);
                    showAuthLoader();
                });
            }

            window.addEventListener('pageshow', () => {
                isSubmitting = false;
                setLoadingState(false);
                hideAuthLoader();
            });

            // Register Form: Numeric-only Phone + Real-time Password Rules + Validation + Loading
            const regForm = document.querySelector('[data-register-form]');
            const regNamaInput = document.getElementById('reg-nama');
            const regEmailInput = document.getElementById('reg-email');
            const regPhoneInput = document.getElementById('reg-no-hp');
            const regPasswordInput = document.getElementById('reg-password');
            const regSubmitBtn = document.querySelector('[data-register-submit]');
            const regSpinner = document.querySelector('[data-reg-spinner]');
            const regBtnText = document.querySelector('[data-reg-btn-text]');
            const regArrow = document.querySelector('[data-reg-arrow]');

            const setRegFieldError = (field, message) => {
                const input = document.querySelector(`[data-reg-input="${field}"]`);
                const msgEl = document.querySelector(`[data-reg-error="${field}"]`);
                if (input) {
                    input.classList.toggle('border-red-500', Boolean(message));
                    input.classList.toggle('focus:border-red-500', Boolean(message));
                    input.classList.toggle('focus:ring-red-500/15', Boolean(message));
                    input.classList.toggle('border-[#E2E8F0]', !message);
                    input.classList.toggle('focus:border-[#101828]', !message);
                    input.classList.toggle('focus:ring-[#FED804]/25', !message);
                }
                if (msgEl) {
                    msgEl.textContent = message || '';
                    msgEl.classList.toggle('hidden', !message);
                }
            };

            const setRegLoadingState = (isLoading) => {
                if (!regSubmitBtn) return;
                regSubmitBtn.disabled = isLoading;
                if (regSpinner) regSpinner.classList.toggle('hidden', !isLoading);
                if (regArrow) regArrow.classList.toggle('hidden', isLoading);
                if (regBtnText) regBtnText.textContent = isLoading ? 'Sedang mendaftar...' : 'Daftar';
            };

            const checkPasswordRules = (val) => ({
                min8: val.length >= 8,
                upper: /[A-Z]/.test(val),
                lower: /[a-z]/.test(val),
                number: /[0-9]/.test(val),
                special: /[^A-Za-z0-9\s]/.test(val),
            });

            const updatePasswordChecklist = (val) => {
                const status = checkPasswordRules(val);
                Object.entries(status).forEach(([key, met]) => {
                    const row = document.querySelector(`[data-pw-rule="${key}"]`);
                    if (!row) return;
                    const dot = row.querySelector('[data-pw-dot]');
                    const check = row.querySelector('[data-pw-check]');
                    row.classList.toggle('text-emerald-700', met);
                    row.classList.toggle('font-semibold', met);
                    row.classList.toggle('text-slate-500', !met);
                    if (dot) dot.classList.toggle('hidden', met);
                    if (check) check.classList.toggle('hidden', !met);
                });
                return Object.values(status).every(Boolean);
            };

            if (regPhoneInput) {
                regPhoneInput.addEventListener('input', () => {
                    const digitsOnly = regPhoneInput.value.replace(/\D+/g, '').slice(0, 15);
                    if (regPhoneInput.value !== digitsOnly) {
                        regPhoneInput.value = digitsOnly;
                    }
                    setRegFieldError('no_hp', '');
                });
            }

            if (regPasswordInput) {
                regPasswordInput.addEventListener('input', () => {
                    updatePasswordChecklist(regPasswordInput.value);
                    setRegFieldError('password', '');
                });
            }

            ['nama', 'email'].forEach((field) => {
                const input = document.querySelector(`[data-reg-input="${field}"]`);
                if (input) {
                    input.addEventListener('input', () => setRegFieldError(field, ''));
                }
            });

            let isRegSubmitting = false;
            if (regForm) {
                regForm.addEventListener('submit', (e) => {
                    if (isRegSubmitting) {
                        e.preventDefault();
                        return;
                    }

                    let hasError = false;
                    const namaVal = (regNamaInput?.value || '').trim();
                    const emailVal = (regEmailInput?.value || '').trim();
                    const phoneVal = (regPhoneInput?.value || '').trim();
                    const pwVal = regPasswordInput?.value || '';
                    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                    if (namaVal === '') {
                        setRegFieldError('nama', 'Nama lengkap wajib diisi dan tidak boleh hanya berisi spasi.');
                        hasError = true;
                    } else {
                        setRegFieldError('nama', '');
                    }

                    if (emailVal === '') {
                        setRegFieldError('email', 'Email wajib diisi.');
                        hasError = true;
                    } else if (!emailPattern.test(emailVal)) {
                        setRegFieldError('email', 'Format email tidak valid.');
                        hasError = true;
                    } else {
                        setRegFieldError('email', '');
                    }

                    if (phoneVal === '') {
                        setRegFieldError('no_hp', 'Nomor HP wajib diisi.');
                        hasError = true;
                    } else if (!/^[0-9]{10,15}$/.test(phoneVal)) {
                        setRegFieldError('no_hp', 'Nomor HP hanya boleh berisi 10–15 digit angka.');
                        hasError = true;
                    } else {
                        setRegFieldError('no_hp', '');
                    }

                    if (pwVal === '') {
                        setRegFieldError('password', 'Kata sandi wajib diisi.');
                        hasError = true;
                    } else if (!updatePasswordChecklist(pwVal)) {
                        setRegFieldError('password', 'Kata sandi harus memenuhi seluruh persyaratan keamanan.');
                        hasError = true;
                    } else {
                        setRegFieldError('password', '');
                    }

                    if (hasError) {
                        e.preventDefault();
                        return;
                    }

                    isRegSubmitting = true;
                    setRegLoadingState(true);
                    showAuthLoader();
                });
            }

            window.addEventListener('pageshow', () => {
                isRegSubmitting = false;
                setRegLoadingState(false);
                hideAuthLoader();
            });

            // Typewriter Headline Animation (respects prefers-reduced-motion)
            const typingEl = document.querySelector('[data-typing-headline]');
            const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (typingEl && !reduceMotion) {
                const beforeEl = typingEl.querySelector('[data-typed-before]');
                const accentEl = typingEl.querySelector('[data-typed-accent]');
                const afterEl = typingEl.querySelector('[data-typed-after]');

                const sentences = [
                    { before: 'Tumbuh dan berkarya ', accent: 'bersama.', after: '' },
                    { before: 'Temukan ', accent: 'potensi,', after: ' ciptakan peluang.' },
                    { before: 'Bersama kita melangkah ', accent: 'lebih jauh.', after: '' },
                    { before: 'Terhubung, berkembang, dan ', accent: 'menginspirasi.', after: '' },
                ];

                let sentenceIdx = 0;
                let charCount = (sentences[0].before + sentences[0].accent + sentences[0].after).length;
                let isDeleting = true;

                const renderTyped = (item, count) => {
                    const bLen = item.before.length;
                    const aLen = item.accent.length;

                    if (beforeEl) beforeEl.textContent = item.before.slice(0, Math.min(count, bLen));
                    if (accentEl) {
                        const accentCount = Math.max(0, Math.min(count - bLen, aLen));
                        accentEl.textContent = item.accent.slice(0, accentCount);
                    }
                    if (afterEl) {
                        const afterCount = Math.max(0, count - bLen - aLen);
                        afterEl.textContent = item.after.slice(0, afterCount);
                    }
                };

                const step = () => {
                    const current = sentences[sentenceIdx];
                    const fullLength = current.before.length + current.accent.length + current.after.length;

                    if (isDeleting) {
                        charCount = Math.max(0, charCount - 1);
                        renderTyped(current, charCount);

                        if (charCount === 0) {
                            isDeleting = false;
                            sentenceIdx = (sentenceIdx + 1) % sentences.length;
                            window.setTimeout(step, 400);
                            return;
                        }
                        window.setTimeout(step, 42);
                    } else {
                        charCount = Math.min(fullLength, charCount + 1);
                        renderTyped(current, charCount);

                        if (charCount === fullLength) {
                            isDeleting = true;
                            window.setTimeout(step, 3000);
                            return;
                        }
                        window.setTimeout(step, 75);
                    }
                };

                window.setTimeout(step, 3000);
            }
        });
    </script>
</body>
</html>
