<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rise Community | Grow Together, Rise Beyond Limits')</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon-rise.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ Storage::url('rise-community/logo/rise-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="rise-org-canvas text-[#101828] antialiased overflow-x-clip">
    @unless(View::hasSection('hideNavbar'))
        @include('layouts.navbar')
    @endunless

    <main id="swup" class="transition-fade">
        @yield('content')
    </main>

    @include('layouts.footer')

    @include('partials.auth-loader')

    @auth
        {{-- Modal Konfirmasi Keluar Minimalis --}}
        <div id="rise-logout-modal"
             role="dialog"
             aria-modal="true"
             aria-labelledby="rise-logout-title"
             class="fixed inset-0 z-[95] hidden items-center justify-center bg-[#09111E]/40 p-4 opacity-0 backdrop-blur-xs transition-opacity duration-200">
            <div class="w-full max-w-xs rounded-2xl border border-white/60 bg-white/85 p-6 text-center shadow-2xl backdrop-blur-md">
                <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-rose-50/90 text-rose-600">
                    <i data-lucide="log-out" class="h-5 w-5" aria-hidden="true"></i>
                </div>
                <h2 id="rise-logout-title" class="mt-3.5 text-base font-extrabold text-[#101828]">
                    Yakin ingin keluar?
                </h2>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                    Kamu bisa masuk kembali kapan saja untuk melanjutkan aktivitas di RISE Community.
                </p>
                <div class="mt-5 grid grid-cols-2 gap-2.5">
                    <button type="button"
                            data-logout-cancel
                            class="cursor-pointer rounded-xl border border-slate-200/80 bg-white/80 px-4 py-2.5 text-xs font-bold text-[#101828] transition hover:bg-white">
                        Batal
                    </button>
                    <button type="button"
                            data-logout-confirm
                            class="cursor-pointer rounded-xl bg-rose-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-rose-700">
                        Ya, Keluar
                    </button>
                </div>
            </div>
        </div>

        <form id="rise-logout-form" action="{{ route('auth.logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    @endauth

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }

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

            document.addEventListener('click', (e) => {
                const trigger = e.target.closest('[data-auth-nav]');
                if (!trigger) return;
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
                showAuthLoader();
            });

            const logoutModal = document.getElementById('rise-logout-modal');
            const logoutForm = document.getElementById('rise-logout-form');
            const openLogoutModal = () => {
                if (!logoutModal) return;
                logoutModal.classList.remove('hidden');
                logoutModal.classList.add('flex');
                void logoutModal.offsetWidth;
                logoutModal.classList.remove('opacity-0');
                logoutModal.classList.add('opacity-100');
            };
            const closeLogoutModal = () => {
                if (!logoutModal) return;
                logoutModal.classList.remove('opacity-100');
                logoutModal.classList.add('opacity-0', 'hidden');
                logoutModal.classList.remove('flex');
            };

            document.addEventListener('click', (e) => {
                if (e.target.closest('[data-logout-trigger]')) {
                    openLogoutModal();
                    return;
                }
                if (e.target.closest('[data-logout-cancel]') || e.target === logoutModal) {
                    closeLogoutModal();
                    return;
                }
                if (e.target.closest('[data-logout-confirm]')) {
                    closeLogoutModal();
                    showAuthLoader();
                    if (logoutForm) logoutForm.submit();
                }
            });

            window.addEventListener('pageshow', hideAuthLoader);
        });
    </script>
</body>
</html>
