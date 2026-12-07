@extends('layouts.app')

@section('title', $program->title . ' | Rise Community')

@section('content')
@php
    $mode = $program->getAttribute('mode');
    $eventDate = $program->getAttribute('event_date');
    $eventTime = $program->getAttribute('event_time');
    $location = $program->getAttribute('location');
    $mapsUrl = $program->getAttribute('maps_url');
    $meetingUrl = $program->getAttribute('meeting_url');
    $hasBenefits = count($benefits) > 0;
    $displayPrice = $program->isFree() ? 'GRATIS' : $program->formattedPrice();
    $normalizedMode = is_string($mode) ? strtoupper(trim($mode)) : '';
    $isOffline = $normalizedMode === 'OFFLINE';
    $isOnline = $normalizedMode === 'ONLINE';
    $hasVenueOrMeeting = ($isOffline && (filled($location) || filled($mapsUrl)))
        || ($isOnline && filled($meetingUrl));
    $resolvedMapsUrl = filled($mapsUrl)
        ? $mapsUrl
        : (filled($location) ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($location) : null);
    $canAccessMeetingLink = $program->isFree()
        || $registrationStatus === \App\Services\ProgramPaymentService::STATUS_PAID;
    $bannerImg = $program->image ? Storage::url($program->image) : Storage::url('rise-community/about/about-workshop.jpg');
@endphp

<div class="bg-white">
    {{-- 1. Full-Width Atmospheric Dark Banner Header (sesuai referensi) --}}
    <header class="relative overflow-hidden bg-[#101828] pt-28 pb-10 text-white md:pt-32 md:pb-12">
        {{-- Blurred atmospheric background image --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <img src="{{ $bannerImg }}"
                 alt=""
                 class="h-full w-full scale-110 object-cover opacity-70 blur-xl">
            <div class="absolute inset-0 bg-gradient-to-r from-[#101828]/85 via-[#101828]/55 to-[#101828]/40"></div>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('programs.index') }}"
               class="group inline-flex items-center gap-2 text-xs font-bold text-white/80 transition-colors hover:text-[#FED804]">
                <i data-lucide="arrow-left" class="h-4 w-4 transition-transform duration-200 group-hover:-translate-x-1"></i>
                <span>Kembali ke Program</span>
            </a>

            <div class="mt-5 grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-10">
                {{-- Kolom Kiri: Judul & Metadata --}}
                <div class="lg:col-span-7">
                    <h1 class="text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl lg:text-4xl">
                        {{ $program->title }}
                    </h1>

                    <dl class="mt-5 space-y-2.5 text-sm text-white/90">
                        @if($isOffline && filled($location))
                            <div class="flex items-start gap-3">
                                <dt class="sr-only">Lokasi</dt>
                                <i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-[#FED804]" aria-hidden="true"></i>
                                <dd>{{ $location }}</dd>
                            </div>
                        @elseif(filled($mode))
                            <div class="flex items-start gap-3">
                                <dt class="sr-only">Format</dt>
                                <i data-lucide="monitor" class="mt-0.5 h-4 w-4 shrink-0 text-[#FED804]" aria-hidden="true"></i>
                                <dd>Kegiatan dilaksanakan secara {{ strtoupper(trim((string) $mode)) }}</dd>
                            </div>
                        @endif

                        @if(filled($eventDate) || filled($eventTime))
                            <div class="flex items-start gap-3">
                                <dt class="sr-only">Jadwal Pelaksanaan</dt>
                                <i data-lucide="calendar" class="mt-0.5 h-4 w-4 shrink-0 text-[#FED804]" aria-hidden="true"></i>
                                <dd>
                                    @if(filled($eventDate))
                                        {{ \Carbon\Carbon::parse($eventDate)->translatedFormat('d M Y') }}
                                    @endif
                                    @if(filled($eventDate) && filled($eventTime))
                                        ,
                                    @endif
                                    @if(filled($eventTime))
                                        {{ $eventTime }}
                                    @endif
                                </dd>
                            </div>
                        @endif

                        <div class="flex flex-wrap items-center gap-2.5 pt-1 text-xs font-semibold text-white/85">
                            <i data-lucide="tag" class="h-4 w-4 shrink-0 text-[#FED804]" aria-hidden="true"></i>
                            @if(filled($program->category))
                                <span>{{ $program->category }}</span>
                            @endif
                            @if(filled($mode))
                                <span aria-hidden="true">&bull;</span>
                                <span>{{ strtoupper(trim((string) $mode)) }}</span>
                            @endif
                            <span aria-hidden="true">&bull;</span>
                            <span class="font-extrabold text-[#FED804]">{{ $displayPrice }}</span>
                        </div>
                    </dl>
                </div>

                {{-- Kolom Kanan: Gambar Utama Program --}}
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-xl border border-white/15 bg-slate-900 shadow-2xl">
                        <img src="{{ $bannerImg }}"
                             alt="{{ $program->title }}"
                             class="aspect-[16/9] w-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- 2. Konten Editorial (Kiri) + Panel Pendaftaran & Pembayaran (Kanan Sticky) --}}
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-12">
        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
            {{-- Kolom Kiri: Tab Navigasi Minimalis + Konten --}}
            <div data-no-aos class="lg:col-span-8">
                <nav class="flex items-center gap-7 overflow-x-auto border-b border-slate-200 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                     aria-label="Informasi Program"
                     role="tablist">
                    <button type="button"
                            role="tab"
                            id="tab-deskripsi"
                            aria-controls="panel-deskripsi"
                            aria-selected="true"
                            data-program-tab="deskripsi"
                            class="shrink-0 cursor-pointer border-b-2 border-[#0B2559] pb-3.5 text-sm font-extrabold text-[#0B2559] transition-colors">
                        Deskripsi
                    </button>

                    @if($hasBenefits)
                        <button type="button"
                                role="tab"
                                id="tab-benefit"
                                aria-controls="panel-benefit"
                                aria-selected="false"
                                data-program-tab="benefit"
                                class="shrink-0 cursor-pointer border-b-2 border-transparent pb-3.5 text-sm font-semibold text-slate-500 transition-colors hover:text-[#101828]">
                            Benefit
                        </button>
                    @endif

                    @if($hasVenueOrMeeting)
                        <button type="button"
                                role="tab"
                                id="tab-akses"
                                aria-controls="panel-akses"
                                aria-selected="false"
                                data-program-tab="akses"
                                class="shrink-0 cursor-pointer border-b-2 border-transparent pb-3.5 text-sm font-semibold text-slate-500 transition-colors hover:text-[#101828]">
                            {{ $isOffline ? 'Lokasi & Maps' : 'Link Zoom' }}
                        </button>
                    @endif
                </nav>

                {{-- Tab Panel: Deskripsi (Modern Editorial Card) --}}
                <section id="panel-deskripsi"
                         role="tabpanel"
                         aria-labelledby="tab-deskripsi"
                         data-program-tabpanel="deskripsi"
                         class="pt-7">
                    <div class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC]/70 p-6 sm:p-8">
                        <div class="flex items-center gap-2.5">
                            <span class="h-4 w-1 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                            <span class="text-xs font-extrabold tracking-[0.14em] text-[#0B2559] uppercase">
                                Tentang Program
                            </span>
                        </div>

                        @if(filled($program->description))
                            <p class="mt-3 text-lg font-extrabold leading-snug text-[#101828] sm:text-xl">
                                {{ $program->description }}
                            </p>
                        @endif

                        @if(filled($program->content))
                            <div class="mt-4 space-y-4 border-t border-slate-200/80 pt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                                {!! nl2br(e($program->content)) !!}
                            </div>
                        @endif
                    </div>
                </section>

                {{-- Tab Panel: Benefit (2x2 Grid Modern RISE, hanya muncul jika data benefit tersedia) --}}
                @if($hasBenefits)
                    @php
                        $benefitIcons = ['award', 'book-open', 'message-square', 'clipboard-check'];
                    @endphp
                    <section id="panel-benefit"
                             role="tabpanel"
                             aria-labelledby="tab-benefit"
                             data-program-tabpanel="benefit"
                             class="hidden pt-7">
                        <div class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC]/70 p-6 sm:p-8">
                            <div class="flex items-center gap-2.5">
                                <span class="h-4 w-1 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                                <span class="text-xs font-extrabold tracking-[0.14em] text-[#0B2559] uppercase">
                                    Benefit Peserta
                                </span>
                            </div>
                            <h2 class="mt-2 text-2xl font-extrabold text-[#101828]">
                                Apa yang Anda Dapatkan?
                            </h2>

                            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                @foreach($benefits as $idx => $benefit)
                                    @php
                                        $parts = explode('|', $benefit, 2);
                                        $benefitTitle = trim($parts[0]);
                                        $benefitDesc = isset($parts[1]) ? trim($parts[1]) : null;
                                        $benefitIcon = $benefitIcons[$idx % count($benefitIcons)];
                                    @endphp
                                    <div class="flex items-start gap-4 rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-2xs transition-colors hover:border-[#CBD5E1]">
                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#0B2559]/[0.06] text-[#0B2559]">
                                            <i data-lucide="{{ $benefitIcon }}" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <h3 class="text-sm font-extrabold text-[#101828]">{{ $benefitTitle }}</h3>
                                            @if(filled($benefitDesc))
                                                <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                                                    {{ $benefitDesc }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </section>
                @endif

                {{-- Tab Panel: Lokasi & Maps (Offline) / Link Zoom (Online) --}}
                @if($hasVenueOrMeeting)
                    <section id="panel-akses"
                             role="tabpanel"
                             aria-labelledby="tab-akses"
                             data-program-tabpanel="akses"
                             class="hidden pt-7">
                        <div class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC]/70 p-6 sm:p-8">
                            @if($isOffline)
                                <div class="flex items-center gap-2.5">
                                    <span class="h-4 w-1 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                                    <span class="text-xs font-extrabold tracking-[0.14em] text-[#0B2559] uppercase">
                                        Lokasi Kegiatan
                                    </span>
                                </div>
                                <h2 class="mt-2 text-2xl font-extrabold text-[#101828]">
                                    Alamat &amp; Peta Lokasi
                                </h2>

                                <div class="mt-5 flex flex-col justify-between gap-4 rounded-xl border border-[#E2E8F0] bg-white p-5 sm:flex-row sm:items-center">
                                    <div class="flex items-start gap-3.5">
                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#0B2559]/[0.06] text-[#0B2559]">
                                            <i data-lucide="map-pin" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <div>
                                            <p class="text-xs font-bold tracking-wide text-slate-500 uppercase">Venue Acara</p>
                                            <p class="mt-1 text-sm font-extrabold text-[#101828]">
                                                {{ $location ?: 'Lokasi pelaksanaan kegiatan' }}
                                            </p>
                                        </div>
                                    </div>

                                    @if($resolvedMapsUrl)
                                        <a href="{{ $resolvedMapsUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#0B2559] px-4 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#101828]">
                                            <span>Buka Google Maps</span>
                                            <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                </div>

                                @if(filled($location))
                                    <div class="mt-5 overflow-hidden rounded-xl border border-[#E2E8F0] bg-white">
                                        <iframe title="Peta Lokasi {{ $program->title }}"
                                                src="https://maps.google.com/maps?q={{ urlencode($location) }}&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                                loading="lazy"
                                                referrerpolicy="no-referrer-when-downgrade"
                                                class="h-64 w-full border-0 sm:h-72"></iframe>
                                    </div>
                                @endif
                            @else
                                <div class="flex items-center gap-2.5">
                                    <span class="h-4 w-1 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                                    <span class="text-xs font-extrabold tracking-[0.14em] text-[#0B2559] uppercase">
                                        Akses Online
                                    </span>
                                </div>
                                <h2 class="mt-2 text-2xl font-extrabold text-[#101828]">
                                    Tautan Zoom Meeting
                                </h2>

                                <div class="mt-5 rounded-xl border border-[#E2E8F0] bg-white p-5 sm:p-6">
                                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                        <div class="flex items-start gap-3.5">
                                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#0B2559]/[0.06] text-[#0B2559]">
                                                <i data-lucide="video" class="h-5 w-5" aria-hidden="true"></i>
                                            </span>
                                            <div>
                                                <p class="text-xs font-bold tracking-wide text-slate-500 uppercase">Ruang Pertemuan Virtual</p>
                                                <p class="mt-1 text-sm font-extrabold text-[#101828]">
                                                    Zoom Meeting — {{ $program->title }}
                                                </p>
                                                @if(filled($eventDate) || filled($eventTime))
                                                    <p class="mt-1 text-xs text-slate-600">
                                                        @if(filled($eventDate)) {{ \Carbon\Carbon::parse($eventDate)->translatedFormat('d M Y') }} @endif
                                                        @if(filled($eventDate) && filled($eventTime)) &bull; @endif
                                                        @if(filled($eventTime)) {{ $eventTime }} @endif
                                                    </p>
                                                @endif
                                            </div>
                                        </div>

                                        @if($canAccessMeetingLink && filled($meetingUrl))
                                            <a href="{{ $meetingUrl }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#0B2559] px-5 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#101828]">
                                                <span>Gabung Zoom</span>
                                                <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                    </div>

                                    @if(! $canAccessMeetingLink)
                                        <div class="mt-4 flex items-start gap-2.5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-medium text-amber-900">
                                            <i data-lucide="lock" class="mt-0.5 h-4 w-4 shrink-0 text-amber-700" aria-hidden="true"></i>
                                            <span>Tautan Zoom akan terbuka secara penuh setelah pendaftaran dan pembayaran Anda terkonfirmasi.</span>
                                        </div>
                                    @elseif(filled($meetingUrl))
                                        <div class="mt-4 flex items-center justify-between gap-3 rounded-lg border border-slate-200 bg-[#F8FAFC] px-3.5 py-2.5 text-xs text-slate-600">
                                            <span class="truncate font-mono">{{ $meetingUrl }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </section>
                @endif
            </div>

            {{-- Kolom Kanan: Panel Harga, Kuota, Pendaftaran/Pembayaran, Akses & Bagikan --}}
            <aside data-no-aos class="space-y-5 lg:sticky lg:top-24 lg:col-span-4" aria-label="Pendaftaran dan Pembayaran">
                {{-- Card 1: Harga, Kuota & Pembayaran --}}
                <div class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-[0_14px_38px_-16px_rgba(16,24,40,0.14)]">
                    <p class="text-xs font-bold tracking-wide text-slate-500 uppercase">
                        Pendaftaran Kegiatan
                    </p>

                    <div class="mt-2">
                        @if($program->hasDiscount() && ! $program->isFree())
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-medium text-slate-400 line-through">
                                    {{ $program->formattedOriginalPrice() }}
                                </span>
                                <span class="rounded bg-[#FED804]/35 px-1.5 py-0.5 text-[11px] font-extrabold text-[#101828]">
                                    -{{ $program->discountPercent() }}%
                                </span>
                            </div>
                        @endif

                        <p class="mt-0.5 text-2xl font-extrabold tracking-tight text-[#101828] sm:text-3xl">
                            {{ $displayPrice }}
                        </p>
                    </div>

                    {{-- Informasi Kuota --}}
                    <div class="mt-4 space-y-2">
                        @if($quotaSummary['has_quota'])
                            <div class="flex items-center justify-between text-xs font-semibold text-slate-600">
                                <span>Peserta Terdaftar</span>
                                <span class="font-bold text-[#101828] tabular-nums">
                                    {{ $quotaSummary['registered'] }} / {{ $quotaSummary['total'] }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-xs font-semibold text-slate-600">
                                <span>Sisa Kuota</span>
                                <span class="font-bold text-[#0B2559] tabular-nums">
                                    {{ $quotaSummary['remaining'] }} kursi
                                </span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-valuenow="{{ $quotaSummary['percent'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Keterisian kuota program">
                                <div class="h-full rounded-full bg-[#0B2559]" style="width: {{ $quotaSummary['percent'] }}%"></div>
                            </div>
                        @else
                            <p class="text-xs font-medium text-slate-500">
                                Kuota peserta mengikuti kapasitas yang ditetapkan penyelenggara.
                            </p>
                        @endif
                    </div>

                    <hr class="my-5 border-slate-200">

                    {{-- Flash Notice Checkout Placeholder --}}
                    @if(session('payment_info'))
                        <div role="status" class="mb-4 flex items-start gap-2.5 rounded-xl border border-sky-200 bg-sky-50 px-3.5 py-3 text-xs font-medium leading-relaxed text-[#0B2559]">
                            <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-[#0B2559]" aria-hidden="true"></i>
                            <span>{{ session('payment_info') }}</span>
                        </div>
                    @endif

                    @if(session('payment_error'))
                        <div role="alert" class="mb-4 flex items-start gap-2.5 rounded-xl border border-red-200 bg-red-50 px-3.5 py-3 text-xs font-medium leading-relaxed text-red-800">
                            <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-red-600" aria-hidden="true"></i>
                            <span>{{ session('payment_error') }}</span>
                        </div>
                    @endif

                    {{-- Aksi Pendaftaran / Pembayaran sesuai status --}}
                    @if($registrationStatus === \App\Services\ProgramPaymentService::STATUS_CLOSED)
                        <div class="rounded-xl bg-slate-100 px-4 py-3 text-xs font-semibold text-slate-600">
                            Pendaftaran untuk program ini sedang ditutup.
                        </div>
                        <button type="button"
                                disabled
                                class="mt-4 w-full cursor-not-allowed rounded-xl bg-slate-200 px-5 py-3 text-sm font-bold text-slate-500">
                            Pendaftaran Ditutup
                        </button>
                    @elseif($registrationStatus === \App\Services\ProgramPaymentService::STATUS_FULL)
                        <div class="rounded-xl bg-amber-50 px-4 py-3 text-xs font-semibold text-amber-900">
                            Kuota peserta untuk program ini telah penuh.
                        </div>
                        <button type="button"
                                disabled
                                class="mt-4 w-full cursor-not-allowed rounded-xl bg-slate-200 px-5 py-3 text-sm font-bold text-slate-500">
                            Kuota Penuh
                        </button>
                    @elseif($registrationStatus === \App\Services\ProgramPaymentService::STATUS_GUEST)
                        <a href="{{ route('auth.login') }}"
                           class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#FED804] px-5 py-3.5 text-sm font-extrabold text-[#101828] transition-colors hover:bg-[#ffe135] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B2559]">
                            <span>Masuk untuk Mendaftar</span>
                            <i data-lucide="log-in" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                        <p class="mt-3 text-center text-xs leading-relaxed text-slate-500">
                            Belum menjadi anggota? Pendaftaran keanggotaan gratis melalui
                            <a href="{{ route('auth.join') }}" class="font-bold text-[#0B2559] hover:underline">halaman gabung</a>.
                        </p>
                    @elseif($registrationStatus === \App\Services\ProgramPaymentService::STATUS_FREE)
                        <form action="{{ route('programs.checkout', $program->slug) }}" method="POST" data-no-swup data-checkout-form>
                            @csrf
                            <button type="submit"
                                    data-checkout-submit
                                    class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#FED804] px-5 py-3.5 text-sm font-extrabold text-[#101828] transition-colors hover:bg-[#ffe135] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B2559] disabled:cursor-not-allowed disabled:opacity-60">
                                <span data-checkout-label>Daftar Gratis</span>
                                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                            </button>
                        </form>
                    @elseif($registrationStatus === \App\Services\ProgramPaymentService::STATUS_PENDING)
                        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-semibold text-amber-900">
                            Pembayaran tertunda. Selesaikan pembayaran Anda melalui gateway.
                        </div>
                        <button type="button"
                                disabled
                                class="mt-4 w-full cursor-not-allowed rounded-xl bg-[#FED804]/60 px-5 py-3.5 text-sm font-extrabold text-[#101828]/70">
                            Lanjutkan Pembayaran
                        </button>
                    @elseif($registrationStatus === \App\Services\ProgramPaymentService::STATUS_PAID)
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-900">
                            Pembayaran berhasil. Anda telah terdaftar pada program ini.
                        </div>
                        <a href="#panel-deskripsi"
                           class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0B2559] px-5 py-3.5 text-sm font-bold text-white transition-colors hover:bg-[#101828]">
                            <span>Akses Program</span>
                            <i data-lucide="check-circle-2" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                    @else
                        {{-- Sudah Login, Belum Mendaftar (Program Berbayar) --}}
                        <div>
                            <h2 class="text-sm font-extrabold text-[#101828]">Ringkasan Pembayaran</h2>
                            <dl class="mt-3 space-y-2 text-xs">
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="text-slate-600">Program</dt>
                                    <dd class="text-right font-semibold text-[#101828]">{{ $paymentSummary['program_name'] }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="text-slate-600">Harga Program</dt>
                                    <dd class="font-semibold text-[#101828] tabular-nums">{{ $paymentSummary['formatted_base_price'] }}</dd>
                                </div>
                                @if($paymentSummary['formatted_additional_fee'])
                                    <div class="flex items-center justify-between gap-3">
                                        <dt class="text-slate-600">Biaya Tambahan</dt>
                                        <dd class="font-semibold text-[#101828] tabular-nums">{{ $paymentSummary['formatted_additional_fee'] }}</dd>
                                    </div>
                                @endif
                                <div class="flex items-center justify-between gap-3 border-t border-slate-200 pt-2.5 text-sm">
                                    <dt class="font-bold text-[#101828]">Total Pembayaran</dt>
                                    <dd class="font-extrabold text-[#0B2559] tabular-nums">{{ $paymentSummary['formatted_total'] }}</dd>
                                </div>
                            </dl>
                        </div>

                        <form action="{{ route('programs.checkout', $program->slug) }}" method="POST" data-no-swup data-checkout-form class="mt-5">
                            @csrf
                            <button type="submit"
                                    data-checkout-submit
                                    class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#FED804] px-5 py-3.5 text-sm font-extrabold text-[#101828] transition-colors hover:bg-[#ffe135] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B2559] disabled:cursor-not-allowed disabled:opacity-60">
                                <span data-checkout-label>Bayar Sekarang</span>
                                <i data-lucide="credit-card" class="h-4 w-4" aria-hidden="true"></i>
                            </button>
                        </form>
                    @endif

                    {{-- Penyelenggara (sesuai referensi) --}}
                    <div class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-4">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-[#F5F8FC] p-1.5">
                            <img src="{{ Storage::url('rise-community/logo/rise-logo.png') }}"
                                 alt="Rise Community"
                                 class="h-full w-full object-contain">
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium text-slate-500">Diselenggarakan oleh</p>
                            <p class="truncate text-xs font-extrabold text-[#101828]">Rise Community</p>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Akses & Fasilitas (di bawah card pembayaran) --}}
                @if($hasBenefits)
                    <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-xs sm:p-6">
                        <h2 class="text-sm font-extrabold text-[#101828]">Akses &amp; Fasilitas</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Tersedia setelah pendaftaran dan pembayaran terkonfirmasi.
                        </p>
                        <ul class="mt-4 space-y-2.5">
                            @foreach($benefits as $benefit)
                                @php $benefitLabel = trim(explode('|', $benefit, 2)[0]); @endphp
                                <li class="flex items-start gap-2.5 text-xs font-medium text-slate-700">
                                    <i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-[#0B2559]" aria-hidden="true"></i>
                                    <span>{{ $benefitLabel }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Bagikan Program --}}
                <div class="pt-1">
                    <p class="text-xs font-bold text-[#101828]">Bagikan Program</p>
                    <div class="mt-2.5 flex items-center gap-2.5">
                        <button type="button"
                                data-copy-program-link="{{ route('programs.show', $program->slug) }}"
                                aria-label="Salin tautan program"
                                class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition-colors hover:border-[#0B2559] hover:text-[#0B2559]">
                            <i data-lucide="copy" class="h-4 w-4"></i>
                        </button>
                        <a href="https://wa.me/?text={{ urlencode($program->title . ' — ' . route('programs.show', $program->slug)) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Bagikan ke WhatsApp"
                           class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition-colors hover:border-[#0B2559] hover:text-[#0B2559]">
                            <i data-lucide="share-2" class="h-4 w-4"></i>
                        </a>
                        <span data-copy-feedback class="hidden text-xs font-semibold text-emerald-700">Tautan disalin</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection
