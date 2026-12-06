@php
    $mode = $program->getAttribute('mode');
    $eventDate = $program->getAttribute('event_date');
    $eventTime = $program->getAttribute('event_time');
    $location = $program->getAttribute('location');
    $normalizedMode = is_string($mode) ? strtoupper(trim($mode)) : '';
    $isOffline = $normalizedMode === 'OFFLINE';
    $isOnline = $normalizedMode === 'ONLINE';
    $hasMetaBox = filled($eventDate) || filled($eventTime) || ($isOffline && filled($location)) || $isOnline;
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E8F0] bg-[#F1F5F9] text-[#101828] shadow-xs transition-[transform,box-shadow,border-color,background-color] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1 hover:border-[#CBD5E1] hover:bg-[#EAF0F6] hover:shadow-[0_20px_40px_-16px_rgba(16,24,40,0.12)]">
    {{-- Gambar Program --}}
    <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
        <img src="{{ $program->image ? Storage::url($program->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
             alt="{{ $program->title }}"
             class="h-full w-full object-cover transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.035]">
    </div>

    {{-- Bagian Bawah Card Modern sesuai UI RISE --}}
    <div class="flex flex-1 flex-col justify-between p-5">
        <div>
            @if(filled($program->category) || $isOffline || $isOnline)
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    @if(filled($program->category))
                        <span class="inline-flex items-center rounded-full bg-[#0B2559]/[0.08] px-3 py-1 text-[11px] font-bold tracking-wide text-[#0B2559] uppercase">
                            {{ $program->category }}
                        </span>
                    @endif

                    @if($isOffline || $isOnline)
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold {{ $isOffline ? 'bg-emerald-500/10 text-emerald-700' : 'bg-[#003EC3]/[0.08] text-[#003EC3]' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $isOffline ? 'bg-emerald-500' : 'bg-[#003EC3]' }}" aria-hidden="true"></span>
                            <span>{{ $isOffline ? 'Offline' : 'Online' }}</span>
                        </span>
                    @endif
                </div>
            @endif

            <h3 class="text-base font-extrabold leading-snug text-[#101828] line-clamp-1">
                {{ $program->title }}
            </h3>
            <p class="mt-1.5 min-h-[2.25rem] text-xs leading-relaxed text-slate-600 line-clamp-2">
                {{ $program->description }}
            </p>

            @if($hasMetaBox)
                <div class="mt-3.5 space-y-2 rounded-xl border border-[#E2E8F0] bg-white/85 p-3">
                    @if(filled($eventDate) || filled($eventTime))
                        <div class="flex items-center gap-2.5 text-xs text-slate-700">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-[#0B2559]/[0.07] text-[#0B2559]">
                                <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            </span>
                            <span class="truncate font-semibold text-[#101828]">
                                @if(filled($eventDate))
                                    {{ \Carbon\Carbon::parse($eventDate)->translatedFormat('d M Y') }}
                                @endif
                                @if(filled($eventDate) && filled($eventTime))
                                    <span class="mx-1 text-slate-400">&bull;</span>
                                @endif
                                @if(filled($eventTime))
                                    <span class="font-medium text-slate-600">{{ $eventTime }}</span>
                                @endif
                            </span>
                        </div>
                    @endif

                    @if($isOffline && filled($location))
                        <div class="flex items-center gap-2.5 text-xs text-slate-600">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-[#0B2559]/[0.07] text-[#0B2559]">
                                <i data-lucide="map-pin" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            </span>
                            <span class="truncate">{{ $location }}</span>
                        </div>
                    @elseif($isOnline)
                        <div class="flex items-center gap-2.5 text-xs text-slate-600">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-[#0B2559]/[0.07] text-[#0B2559]">
                                <i data-lucide="video" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            </span>
                            <span class="truncate">Online via Zoom Meeting</span>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="mt-4 flex items-center justify-between gap-3 border-t border-dashed border-slate-300/80 pt-3.5">
            <div class="min-w-0">
                @if($program->hasDiscount() && ! $program->isFree())
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs font-medium text-slate-400 line-through">
                            {{ $program->formattedOriginalPrice() }}
                        </span>
                        <span class="rounded bg-[#FED804]/35 px-1.5 py-0.5 text-[10px] font-extrabold text-[#101828]">
                            -{{ $program->discountPercent() }}%
                        </span>
                    </div>
                @endif
                <span class="block text-base font-extrabold tracking-tight {{ $program->isFree() ? 'text-emerald-700' : 'text-[#101828]' }}">
                    {{ $program->formattedPrice() }}
                </span>
            </div>

            <a href="{{ route('programs.show', $program->slug) }}"
               aria-label="Detail {{ $program->title }}"
               class="group/btn inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-[#FED804] px-4 py-2 text-xs font-extrabold text-[#101828] transition-[background-color,box-shadow,transform] duration-300 ease-out hover:bg-[#ffe135] hover:shadow-[0_8px_18px_-8px_rgba(220,159,0,0.55)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828] active:scale-[0.98]">
                <span>Detail</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-300 ease-out group-hover/btn:translate-x-1"></i>
            </a>
        </div>
    </div>
</article>
