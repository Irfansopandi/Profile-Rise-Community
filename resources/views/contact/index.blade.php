@extends('layouts.app')

@section('title', 'Hubungi Kami — Rise Community')

@section('content')
@php
    $officialEmail = $closing['email'] ?? 'risecom851@gmail.com';
    $socialHandle = $closing['instagram_tiktok'] ?? '@rise_communityy';
@endphp

<div class="rise-org-canvas relative overflow-x-clip">
    @include('team.partials.org-backdrop')

    <div class="relative z-10 mx-auto max-w-6xl px-4 pt-28 sm:px-6 lg:px-8">
        {{-- A. Hero Section --}}
        <section class="pb-10" aria-labelledby="contact-hero-title">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2">
                    <span class="h-3.5 w-1 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                    <span class="text-xs font-extrabold tracking-[0.16em] text-[#0B2559] uppercase">
                        KONTAK
                    </span>
                </div>
                <h1 id="contact-hero-title" class="mt-3 text-3xl font-extrabold tracking-tight text-[#101828] sm:text-4xl lg:text-5xl">
                    Hubungi Kami
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Punya pertanyaan, ide kolaborasi, atau ingin menjadi bagian dari komunitas kami? Kami siap mendengarkan.
                </p>
            </div>
        </section>

        {{-- B. Informasi Kontak (Dua kolom horizontal tanpa card, background terpisah, atau shadow) --}}
        <section class="py-8" aria-label="Informasi Kontak">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 md:gap-0 md:divide-x md:divide-[#0B2559]/10">
                {{-- Kolom 1: Email Resmi --}}
                <div class="flex items-start gap-4 md:pr-10">
                    <span class="mt-0.5 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#0B2559]/[0.06] text-[#0B2559]">
                        <i data-lucide="mail" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <h2 class="text-base font-extrabold text-[#101828]">Email Resmi</h2>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                            Untuk pertanyaan dan proposal kolaborasi.
                        </p>
                        <a href="mailto:{{ $officialEmail }}"
                           class="mt-2 inline-flex items-center gap-1.5 text-sm font-bold text-[#0B2559] transition-colors hover:text-[#003EC3] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
                            <span>{{ $officialEmail }}</span>
                            <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>

                {{-- Kolom 2: Media Sosial --}}
                <div class="flex items-start gap-4 md:pl-10">
                    <span class="mt-0.5 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#0B2559]/[0.06] text-[#0B2559]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             class="h-5 w-5"
                             aria-hidden="true">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-base font-extrabold text-[#101828]">Media Sosial</h2>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                            Ikuti kegiatan dan dokumentasi Rise Community.
                        </p>
                        <div class="mt-2 flex flex-wrap items-center gap-4 text-sm font-bold text-[#0B2559]">
                            <a href="https://www.instagram.com/rise_communityy"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Instagram {{ $socialHandle }}"
                               class="inline-flex items-center gap-1 transition-colors hover:text-[#003EC3] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
                                <span>Instagram</span>
                                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                            </a>
                            <span class="text-slate-300" aria-hidden="true">|</span>
                            <a href="https://www.tiktok.com/@rise_communityy"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="TikTok {{ $socialHandle }}"
                               class="inline-flex items-center gap-1.5 transition-colors hover:text-[#003EC3] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     class="h-3.5 w-3.5"
                                     aria-hidden="true">
                                    <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/>
                                </svg>
                                <span>TikTok</span>
                                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                            </a>
                            <span class="text-slate-300" aria-hidden="true">|</span>
                            <a href="https://www.youtube.com/@rise_communityy"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="YouTube {{ $socialHandle }}"
                               class="inline-flex items-center gap-1.5 transition-colors hover:text-[#003EC3] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     class="h-3.5 w-3.5"
                                     aria-hidden="true">
                                    <path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/>
                                    <path d="m10 15 5-3-5-3v6Z"/>
                                </svg>
                                <span>YouTube</span>
                                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- C. Form Kirim Pesan (Grid berhenti dari pertengahan card ke bawah) --}}
    <section id="contact-form" class="relative z-10 py-6" aria-labelledby="send-message-title">
        <div class="pointer-events-none absolute inset-x-0 top-1/2 bottom-0 -z-10 bg-[#F8FAFC]" aria-hidden="true"></div>
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-[0_20px_50px_-18px_rgba(16,24,40,0.14)] sm:p-10">
                <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-10">
                    {{-- Kolom Kiri (Ilustrasi percakapan besar + garis pemisah + judul & deskripsi) --}}
                    <div class="lg:col-span-5 lg:border-r lg:border-slate-200/90 lg:pr-8">
                        <div class="flex flex-col items-start gap-5 sm:flex-row sm:items-center sm:gap-6">
                            <div class="flex h-36 w-36 shrink-0 items-center justify-center rounded-2xl bg-[#F5F8FC] p-3.5 sm:h-44 sm:w-44" aria-hidden="true">
                                <svg viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-full w-full">
                                    <path d="M16 26C16 21.5817 19.5817 18 24 18H56C60.4183 18 64 21.5817 64 26V46C64 50.4183 60.4183 54 56 54H32L20 63V54C17.7909 54 16 52.2091 16 50V26Z" fill="#0B2559"/>
                                    <circle cx="31" cy="36" r="2.8" fill="#FFFFFF"/>
                                    <circle cx="40" cy="36" r="2.8" fill="#FFFFFF"/>
                                    <circle cx="49" cy="36" r="2.8" fill="#FFFFFF"/>
                                    <path d="M44 50C44 46.6863 46.6863 44 50 44H74C77.3137 44 80 46.6863 80 50V66C80 69.3137 77.3137 72 74 72H68V79L59 72H50C46.6863 72 44 69.3137 44 66V50Z" fill="#FED804"/>
                                    <circle cx="55" cy="58" r="2.2" fill="#0B2559"/>
                                    <circle cx="62" cy="58" r="2.2" fill="#0B2559"/>
                                    <circle cx="69" cy="58" r="2.2" fill="#0B2559"/>
                                    <path d="M72 22L77 17M76 29H83M65 16V10" stroke="#FED804" stroke-width="2.5" stroke-linecap="round"/>
                                </svg>
                            </div>

                            <div class="sm:border-l sm:border-slate-200 sm:pl-6">
                                <h2 id="send-message-title" class="text-xl font-extrabold text-[#101828] sm:text-2xl">
                                    Kirim Pesan
                                </h2>
                                <p class="mt-2 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    Sampaikan pertanyaan, saran, atau pesan Anda kepada kami melalui form berikut.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Kolom Kanan --}}
                    <div class="lg:col-span-7">
                        @if(session('contact_success'))
                            <div role="status" class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                                <i data-lucide="check-circle-2" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600"></i>
                                <span>{{ session('contact_success') }}</span>
                            </div>
                        @endif

                        @if(session('contact_error'))
                            <div role="alert" class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-900">
                                <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-red-600"></i>
                                <span>{{ session('contact_error') }}</span>
                            </div>
                        @endif

                        <form action="{{ route('contact.send') }}" method="POST" data-no-swup class="space-y-3.5">
                            @csrf
                            <div class="hidden" aria-hidden="true">
                                <label for="website">Website</label>
                                <input type="text" id="website" name="website" value="" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                <div>
                                    <label for="contact-name" class="sr-only">Nama Lengkap</label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                            <i data-lucide="user" class="h-4 w-4"></i>
                                        </span>
                                        <input type="text"
                                               id="contact-name"
                                               name="name"
                                               value="{{ old('name') }}"
                                               required
                                               placeholder="Nama Lengkap"
                                               class="w-full rounded-xl border bg-white py-2.5 pr-4 pl-10 text-sm text-[#101828] shadow-[0_6px_18px_-6px_rgba(16,24,40,0.12)] placeholder:text-slate-400 transition focus:border-[#0B2559] focus:shadow-[0_10px_24px_-8px_rgba(11,37,89,0.2)] focus:outline-none {{ $errors->has('name') ? 'border-red-400' : 'border-slate-200/90' }}">
                                    </div>
                                    @error('name')
                                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="contact-email" class="sr-only">Email</label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                            <i data-lucide="mail" class="h-4 w-4"></i>
                                        </span>
                                        <input type="email"
                                               id="contact-email"
                                               name="email"
                                               value="{{ old('email') }}"
                                               required
                                               placeholder="Email"
                                               class="w-full rounded-xl border bg-white py-2.5 pr-4 pl-10 text-sm text-[#101828] shadow-[0_6px_18px_-6px_rgba(16,24,40,0.12)] placeholder:text-slate-400 transition focus:border-[#0B2559] focus:shadow-[0_10px_24px_-8px_rgba(11,37,89,0.2)] focus:outline-none {{ $errors->has('email') ? 'border-red-400' : 'border-slate-200/90' }}">
                                    </div>
                                    @error('email')
                                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="contact-subject" class="sr-only">Subjek</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                        <i data-lucide="tag" class="h-4 w-4"></i>
                                    </span>
                                    <input type="text"
                                           id="contact-subject"
                                           name="subject"
                                           value="{{ old('subject') }}"
                                           required
                                           placeholder="Subjek"
                                           class="w-full rounded-xl border bg-white py-2.5 pr-4 pl-10 text-sm text-[#101828] shadow-[0_6px_18px_-6px_rgba(16,24,40,0.12)] placeholder:text-slate-400 transition focus:border-[#0B2559] focus:shadow-[0_10px_24px_-8px_rgba(11,37,89,0.2)] focus:outline-none {{ $errors->has('subject') ? 'border-red-400' : 'border-slate-200/90' }}">
                                </div>
                                @error('subject')
                                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact-message" class="sr-only">Pesan Anda</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute top-3 left-3.5 text-slate-400">
                                        <i data-lucide="message-square" class="h-4 w-4"></i>
                                    </span>
                                    <textarea id="contact-message"
                                              name="message"
                                              rows="3"
                                              required
                                              placeholder="Pesan Anda..."
                                              class="w-full rounded-xl border bg-white py-2.5 pr-4 pl-10 text-sm text-[#101828] shadow-[0_6px_18px_-6px_rgba(16,24,40,0.12)] placeholder:text-slate-400 transition focus:border-[#0B2559] focus:shadow-[0_10px_24px_-8px_rgba(11,37,89,0.2)] focus:outline-none {{ $errors->has('message') ? 'border-red-400' : 'border-slate-200/90' }}">{{ old('message') }}</textarea>
                                </div>
                                @error('message')
                                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pt-1">
                                <button type="submit"
                                        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#FED804] px-6 py-3 text-sm font-bold text-[#0B2559] transition-colors duration-200 hover:bg-[#ffe135] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B2559]">
                                    <span>Kirim Pesan</span>
                                    <i data-lucide="send" class="h-4 w-4"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- D. Informasi Komunitas dan FAQ (Dua kolom tanpa card, latar bersih tanpa grid) --}}
    <div class="relative z-10 bg-[#F8FAFC] pb-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <section class="pt-10" aria-label="Informasi Komunitas dan FAQ">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
                {{-- Kolom Kiri: Tentang Komunitas --}}
                <div class="lg:col-span-5">
                    <div class="flex items-center gap-2.5">
                        <span class="h-6 w-1.5 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                        <h2 class="text-xl font-extrabold text-[#101828]">Tentang Komunitas</h2>
                    </div>
                    <p class="mt-4 text-sm font-bold text-[#0B2559]">
                        Universitas Bina Sarana Informatika (UBSI)
                    </p>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                        Rise Community lahir dan berkembang di lingkungan mahasiswa UBSI sebagai wadah pengembangan diri, karya kreatif, dan teknologi, serta terbuka untuk kolaborasi dengan komunitas maupun mitra eksternal.
                    </p>
                </div>

                {{-- Kolom Kanan: Pertanyaan Umum (Accordion sesuai referensi) --}}
                <div class="lg:col-span-7 lg:border-l lg:border-slate-200/90 lg:pl-10">
                    <div class="flex items-center gap-2.5">
                        <span class="h-5 w-1 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                        <h2 class="text-xl font-extrabold text-[#101828]">Pertanyaan Umum</h2>
                    </div>
                    <p class="mt-2 text-sm text-slate-600">
                        Temukan jawaban dari pertanyaan yang sering diajukan seputar Rise Community.
                    </p>

                    @php
                        $faqs = [
                            [
                                'q' => 'Siapa saja yang bisa bergabung dengan Rise Community?',
                                'a' => 'Mahasiswa baru (MABA) maupun mahasiswa aktif UBSI dari berbagai jurusan yang ingin belajar, berkolaborasi, dan berkontribusi di salah satu divisi.',
                            ],
                            [
                                'q' => 'Bagaimana cara mengikuti workshop atau program kegiatan?',
                                'a' => 'Anda dapat melihat jadwal dan detail program pada halaman Program, lalu mendaftar langsung melalui tombol yang tersedia.',
                            ],
                            [
                                'q' => 'Bagaimana cara mengajukan kerja sama atau media partner?',
                                'a' => 'Kirimkan detail acara atau proposal ke email resmi kami agar tim Public Relations dapat menindaklanjuti.',
                            ],
                        ];
                    @endphp

                    <div class="mt-5 divide-y divide-[#E2E8F0] overflow-hidden rounded-xl border border-[#E2E8F0] bg-white" data-contact-faq>
                        @foreach($faqs as $idx => $faq)
                            <div>
                                <button type="button"
                                        data-faq-btn
                                        aria-expanded="false"
                                        aria-controls="contact-faq-panel-{{ $idx }}"
                                        class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-3.5 text-left text-sm font-bold text-[#101828] transition-colors hover:bg-slate-50/70 hover:text-[#0B2559] focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-[#101828]">
                                    <span>{{ $faq['q'] }}</span>
                                    <i data-lucide="chevron-down"
                                       data-faq-icon
                                       class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-200"></i>
                                </button>
                                <div id="contact-faq-panel-{{ $idx }}"
                                     data-faq-panel
                                     class="hidden border-t border-slate-100 bg-slate-50/40 px-5 py-3.5 text-sm leading-relaxed text-slate-600">
                                    {{ $faq['a'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        </div>
    </div>
</div>
@endsection
