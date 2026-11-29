@php
    $mainActivity = $activities->get(0);
    $subActivity1 = $activities->get(1);
    $subActivity2 = $activities->get(2);
@endphp

<section class="bg-white pb-16 md:pb-20 reveal-section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:items-center">
            {{-- Left Half: Our Activities (Editorial) --}}
            <div class="lg:col-span-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-12 sm:items-center">
                    <div class="sm:col-span-5">
                        <h2 class="text-2xl font-extrabold leading-tight text-[#101828] sm:text-3xl">
                            Capture Our Journey
                        </h2>

                        <p class="mt-3 text-xs leading-relaxed text-slate-600 sm:text-sm">
                            A glimpse of our latest activities and memorable moments.
                        </p>

                        <div class="mt-5">
                            <a href="{{ route('activities.index') }}"
                               class="inline-flex items-center gap-2 rounded-full bg-[#FED804] px-5 py-2 text-xs font-bold text-[#101828] transition hover:bg-[#ffe135]">
                                <span>View All Activities</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                    </div>

                    {{-- 1 Main Photo + 2 Supporting Photos --}}
                    <div class="grid grid-cols-2 gap-3 sm:col-span-7">
                        <div class="overflow-hidden rounded-xl bg-slate-100">
                            <img src="{{ $mainActivity?->image ? Storage::url($mainActivity->image) : Storage::url('rise-community/hero/hero-community.jpg') }}"
                                 alt="{{ $mainActivity->title ?? 'Dokumentasi Rise Community' }}"
                                 class="h-44 w-full object-cover">
                        </div>
                        <div class="grid grid-rows-2 gap-3">
                            <div class="overflow-hidden rounded-xl bg-slate-100">
                                <img src="{{ $subActivity1?->image ? Storage::url($subActivity1->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                                     alt="{{ $subActivity1->title ?? 'Kegiatan Workshop Rise Community' }}"
                                     class="h-[82px] w-full object-cover">
                            </div>
                            <div class="overflow-hidden rounded-xl bg-slate-100">
                                <img src="{{ $subActivity2?->image ? Storage::url($subActivity2->image) : Storage::url('rise-community/about/about-together.jpg') }}"
                                     alt="{{ $subActivity2->title ?? 'Kebersamaan Rise Community' }}"
                                     class="h-[82px] w-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Half: Our Team --}}
            <div class="lg:col-span-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-12 sm:items-center">
                    <div class="sm:col-span-5">
                        <h2 class="text-2xl font-extrabold leading-tight text-[#101828] sm:text-3xl">
                            Meet The Team
                        </h2>

                        <p class="mt-3 text-xs leading-relaxed text-slate-600 sm:text-sm">
                            A dedicated team behind the growth of Rise Community.
                        </p>

                        <div class="mt-5">
                            <a href="{{ route('team.index') }}"
                               class="inline-flex items-center gap-2 rounded-full bg-[#FED804] px-5 py-2 text-xs font-bold text-[#101828] transition hover:bg-[#ffe135]">
                                <span>Meet Our Team</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3 sm:col-span-7">
                        @forelse($teamMembers as $member)
                            <div class="rounded-xl border border-slate-200/80 bg-white p-2 text-center">
                                <div class="aspect-[3/4] w-full overflow-hidden rounded-lg bg-[#EBF3FE]">
                                    @if($member->photo)
                                        <img src="{{ Storage::url($member->photo) }}"
                                             alt="{{ $member->nama }}"
                                             class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-lg font-extrabold text-[#003EC3]">
                                            {{ strtoupper(substr($member->nama, 0, 2)) }}
                                        </div>
                                    @endif
                                </div>
                                <h3 class="mt-2 truncate text-xs font-bold text-[#101828]">{{ $member->nama }}</h3>
                                <p class="truncate text-[10px] font-medium text-slate-500">{{ $member->jabatan }}</p>
                            </div>
                        @empty
                            <div class="col-span-3 rounded-xl border border-slate-200 bg-[#F5F8FC] p-5 text-center text-xs text-slate-500">
                                Data pengurus belum tersedia. Tambahkan anggota melalui Dashboard Admin.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
