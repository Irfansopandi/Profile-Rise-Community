<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | RISE Community</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F8FC] text-slate-700 antialiased">

    <section id="login" class="flex min-h-screen items-center py-16" aria-labelledby="login-title">
        <div class="mx-auto w-full max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-stretch gap-8 lg:grid-cols-12">
                {{-- Panel kiri --}}
                <div class="flex flex-col justify-between rounded-2xl bg-[#101828] p-8 text-white lg:col-span-5">
                    <div>
                        <span class="inline-block rounded-full bg-[#FED804] px-4 py-1 text-xs font-bold uppercase tracking-wide text-[#101828]">Admin</span>
                        <p class="mt-6 text-xl font-bold leading-relaxed md:text-2xl">
                            “Kelola RISE Community dengan mudah dan terarah.”
                        </p>
                    </div>
                    <p class="mt-8 border-t border-white/15 pt-4 text-xs font-semibold tracking-wider text-[#FED804] uppercase">
                        Grow • Inspire • Empower
                    </p>
                </div>

                {{-- Form --}}
                <div class="flex flex-col justify-center rounded-2xl border border-slate-200/80 bg-white p-8 lg:col-span-7">
                    <h1 id="login-title" class="text-2xl font-extrabold text-[#101828] md:text-3xl">Login Admin</h1>
                    <p class="mt-2 text-sm text-slate-600">Masuk menggunakan email dan password akunmu.</p>

                    @if ($errors->any())
                        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            <ul class="list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('auth.adlogin') }}" method="post" class="mt-6 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-[#101828]">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                placeholder="nama@email.com"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 placeholder:text-slate-400 focus:border-[#101828] focus:outline-none focus:ring-2 focus:ring-[#FED804]">
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-[#101828]">Password</label>
                            <input type="password" id="password" name="password" required
                                placeholder="••••••••"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 placeholder:text-slate-400 focus:border-[#101828] focus:outline-none focus:ring-2 focus:ring-[#FED804]">
                        </div>

                        <button type="submit"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-[#101828] px-6 py-3 text-sm font-bold text-[#FED804] transition hover:bg-[#1d2939] focus:outline-none focus:ring-2 focus:ring-[#FED804] focus:ring-offset-2">
                            Login
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

</body>
</html>