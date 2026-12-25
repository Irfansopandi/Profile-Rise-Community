<nav class="justify-items-center mb-6 border-b border-slate-200 bg-white">
    <div class="navbar flex flex-wrap justify-between w-5/6 py-3 px-3 items-center mx-auto gap-4">
        <div class="nav-head flex items-center gap-3">
            <img src="{{ Storage::url('rise-community/logo/rise-logo.png') }}" alt="Rise Logo" class="h-8 w-auto">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-[#101828]">
                <span class="text-[#003EC3]">RISE</span> Admin
            </a>
        </div>

        <div class="nav-container flex flex-wrap gap-2 items-center text-sm font-medium">
            <a href="{{ route('home.welcome') }}" target="_blank" class="px-3 py-2 text-slate-600 hover:text-[#003EC3] rounded-lg">Lihat Web</a>
            <span class="text-slate-300">|</span>
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-lg transition hover:bg-[#FED804]">Dashboard</a>
            <a href="{{ route('join.index') }}" class="px-3 py-2 rounded-lg transition hover:bg-[#FED804]">Pendaftar</a>
            <a href="{{ route('member.index') }}" class="px-3 py-2 rounded-lg transition hover:bg-[#FED804]">Anggota</a>
            <a href="{{ route('admin.programs.index') }}" class="px-3 py-2 rounded-lg transition hover:bg-[#FED804]">Programs</a>
            <a href="{{ route('admin.galleries.index') }}" class="px-3 py-2 rounded-lg transition hover:bg-[#FED804]">Galeri</a>
            @if(auth()->user()?->role === 'admin')
                <a href="{{ route('admin.news.index') }}" class="px-3 py-2 rounded-lg transition hover:bg-[#FED804]">Verifikasi News</a>
            @endif

            <form action="{{ route('auth.logout') }}" method="POST" class="ml-2">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-lg bg-red-50 text-red-600 font-semibold transition hover:bg-red-500 hover:text-white cursor-pointer">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
