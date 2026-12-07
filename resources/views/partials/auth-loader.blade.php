{{-- Overlay Loading Transisi Orbital RISE Community --}}
<div id="rise-auth-loader"
     role="status"
     aria-live="polite"
     aria-label="Memuat halaman"
     class="fixed inset-0 z-[100] hidden items-center justify-center bg-[#09111E]/55 opacity-0 backdrop-blur-md transition-opacity duration-200">
    <div class="flex flex-col items-center">
        <div class="relative flex h-40 w-40 items-center justify-center">
            {{-- Cincin Luar Berputar (Aksen Emas & Biru RISE) --}}
            <svg viewBox="0 0 160 160" class="rise-orbit-spin absolute inset-0 h-full w-full" aria-hidden="true">
                <circle cx="80" cy="80" r="70" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="3"/>
                <path d="M 80 10 A 70 70 0 0 1 146 58" fill="none" stroke="#FED804" stroke-width="4" stroke-linecap="round"/>
                <path d="M 14 102 A 70 70 0 0 1 56 15" fill="none" stroke="#3B82F6" stroke-width="4" stroke-linecap="round"/>
                <circle cx="80" cy="10" r="5" fill="#FED804"/>
            </svg>

            {{-- Cincin Dalam Putus-Putus Berlawanan Arah --}}
            <div class="rise-orbit-reverse absolute inset-4 rounded-full border border-dashed border-[#FED804]/45" aria-hidden="true"></div>

            {{-- Logo RISE di Tengah --}}
            <div class="relative z-10 flex h-24 w-24 items-center justify-center rounded-full bg-white/95 p-4 shadow-[0_14px_34px_-8px_rgba(11,37,89,0.45)] ring-4 ring-white/20">
                <img src="{{ Storage::url('rise-community/logo/rise-logo.png') }}"
                     alt="RISE Community"
                     class="h-full w-full object-contain">
            </div>
        </div>

        <p class="mt-4 text-xs font-extrabold tracking-[0.2em] text-white uppercase">
            Memuat Halaman...
        </p>
    </div>
</div>
