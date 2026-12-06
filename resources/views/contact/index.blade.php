@extends('layouts.app')

@section('title', 'Hubungi Kami — Rise Community')

@section('content')
@php
    $officialEmail = $closing['email'] ?? 'risecom851@gmail.com';
    $socialHandle = $closing['instagram_tiktok'] ?? '@rise_communityy';
    $whatsappNumber = preg_replace('/\D+/', '', (string) ($closing['whatsapp_number'] ?? '6289503725449'));
    $whatsappDisplay = $closing['whatsapp_display'] ?? '+62 895-0372-5449';
    $whatsappHours = $closing['whatsapp_hours'] ?? '08.00 – 21.00 WIB';
    $whatsappCommunityUrl = $closing['whatsapp_community_url'] ?? 'https://chat.whatsapp.com/BCiwUmND0Zn3AsqwDX3dIH?s=cl&p=a&iam=2';

    $whatsappMessage = "Halo Tim Rise Community,\n\n"
        . "Perkenalkan saya:\n"
        . "Nama:\n"
        . "Instansi / Kampus:\n\n"
        . "Saya ingin menanyakan informasi mengenai Rise Community.";
    $whatsappChatUrl = 'https://wa.me/' . $whatsappNumber . '?' . http_build_query([
        'text' => $whatsappMessage,
    ], '', '&', PHP_QUERY_RFC3986);

    $emailSubject = '[Pertanyaan Umum] Hubungi Tim Rise Community';
    $emailBody = "Halo Tim Rise Community,\n\n"
        . "Perkenalkan saya:\n"
        . "Nama:\n"
        . "Instansi / Kampus:\n"
        . "No. WhatsApp:\n\n"
        . "Saya ingin menanyakan / mendiskusikan perihal:\n\n\n"
        . "Terima kasih atas perhatiannya.\n"
        . "Salam hangat,";
    $gmailComposeUrl = 'https://mail.google.com/mail/?' . http_build_query([
        'view' => 'cm',
        'fs' => '1',
        'to' => $officialEmail,
        'su' => $emailSubject,
        'body' => $emailBody,
    ], '', '&', PHP_QUERY_RFC3986);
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

        {{-- B. Informasi Kontak (Grid 2x2 Seimbang: Email, WhatsApp, Grup Komunitas, Media Sosial) --}}
        <section class="py-8" aria-label="Informasi Kontak">
            <div class="grid grid-cols-1 gap-8 border-y border-[#0B2559]/10 py-8 md:grid-cols-2 md:gap-x-12 md:gap-y-10">
                {{-- 1. Email Resmi --}}
                <div class="flex items-start gap-4">
                    <span class="mt-0.5 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#0B2559]/[0.06] text-[#0B2559]">
                        <i data-lucide="mail" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <h2 class="text-base font-extrabold text-[#101828]">Email Resmi</h2>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                            Untuk pertanyaan dan proposal kolaborasi.
                        </p>
                        <a href="{{ $gmailComposeUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-2 inline-flex items-center gap-1.5 text-sm font-bold text-[#0B2559] transition-colors hover:text-[#003EC3] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
                            <span>{{ $officialEmail }}</span>
                            <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>

                {{-- 2. WhatsApp Resmi & Jam Operasional --}}
                <div class="flex items-start gap-4">
                    <span class="mt-0.5 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#0B2559]/[0.06] text-[#0B2559]">
                        <i data-lucide="message-circle" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base font-extrabold text-[#101828]">WhatsApp Resmi</h2>
                            <span class="inline-flex items-center gap-1 rounded-full bg-[#0B2559]/[0.08] px-2.5 py-0.5 text-[11px] font-bold text-[#0B2559]">
                                <i data-lucide="clock" class="h-3 w-3" aria-hidden="true"></i>
                                <span>{{ $whatsappHours }}</span>
                            </span>
                        </div>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                            Layanan chat admin aktif setiap hari pukul 08.00 – 21.00 WIB.
                        </p>
                        <a href="{{ $whatsappChatUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-2 inline-flex items-center gap-1.5 text-sm font-bold text-[#0B2559] transition-colors hover:text-[#003EC3] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
                            <span>{{ $whatsappDisplay }}</span>
                            <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>

                {{-- 3. Grup Komunitas WhatsApp --}}
                <div class="flex items-start gap-4">
                    <span class="mt-0.5 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#0B2559]/[0.06] text-[#0B2559]">
                        <i data-lucide="users" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <h2 class="text-base font-extrabold text-[#101828]">Grup Komunitas</h2>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                            Terhubung langsung bersama anggota, informasi event, dan diskusi komunitas.
                        </p>
                        <a href="{{ $whatsappCommunityUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-2 inline-flex items-center gap-1.5 text-sm font-bold text-[#0B2559] transition-colors hover:text-[#003EC3] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
                            <span>Gabung Grup WhatsApp</span>
                            <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>

                {{-- 4. Media Sosial --}}
                <div class="flex items-start gap-4">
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
                               class="inline-flex items-center gap-1 transition-colors hover:text-[#003EC3] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
                                <span>Instagram</span>
                                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                            </a>
                            <span class="text-slate-300" aria-hidden="true">|</span>
                            <a href="https://www.tiktok.com/@rise_communityy"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="TikTok {{ $socialHandle }}"
                               class="inline-flex items-center gap-1.5 transition-colors hover:text-[#003EC3] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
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
                               class="inline-flex items-center gap-1.5 transition-colors hover:text-[#003EC3] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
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

    {{-- C. Form Kirim Pesan Modern --}}
    <section id="contact-form" class="relative z-10 py-6" aria-labelledby="send-message-title">
        <div class="pointer-events-none absolute inset-x-0 top-1/2 bottom-0 -z-10 bg-[#F8FAFC]" aria-hidden="true"></div>
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 shadow-[0_24px_60px_-20px_rgba(16,24,40,0.12)] sm:p-10">
                <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-12">
                    {{-- Kolom Kiri: Judul & Deskripsi di Atas, Ilustrasi di Bawah --}}
                    <div class="flex flex-col justify-between lg:col-span-5 lg:border-r lg:border-slate-200/80 lg:pr-10">
                        <div>
                            <div class="h-1 w-10 rounded-full bg-[#FED804]" aria-hidden="true"></div>
                            <h2 id="send-message-title" class="mt-4 text-2xl font-extrabold tracking-tight text-[#101828] sm:text-3xl">
                                Kirim Pesan
                            </h2>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                                Sampaikan pertanyaan, saran, atau pesan Anda kepada kami melalui form berikut. Tim kami akan segera merespons.
                            </p>
                        </div>

                        <div class="mt-4 flex items-center justify-center" aria-hidden="true">
                            <svg viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-64 w-64 sm:h-80 sm:w-80">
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
                    </div>

                    {{-- Kolom Kanan: Pilihan Topik + Form Input Modern --}}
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

                        @php
                            $contactTopics = [
                                [
                                    'label' => 'Pertanyaan Umum',
                                    'icon' => 'help-circle',
                                    'subject' => '[Pertanyaan Umum] Informasi seputar Rise Community',
                                    'placeholder' => 'Halo Tim Rise Community, saya ingin menanyakan informasi mengenai kegiatan, keanggotaan, atau hal umum lainnya...',
                                ],
                                [
                                    'label' => 'Kegiatan & Acara',
                                    'icon' => 'calendar',
                                    'subject' => '[Kegiatan & Acara] Pertanyaan jadwal & pendaftaran program',
                                    'placeholder' => 'Halo Tim Rise Community, saya ingin bertanya terkait program/acara (sebutkan nama kegiatan, tanggal, atau detail pendaftaran)...',
                                ],
                                [
                                    'label' => 'E-Sertifikat',
                                    'icon' => 'badge-check',
                                    'subject' => '[E-Sertifikat] Verifikasi atau kendala penerbitan sertifikat',
                                    'placeholder' => 'Halo Tim Rise Community, saya ingin menanyakan E-Sertifikat untuk kegiatan (sebutkan nama kegiatan, nama lengkap, dan email terdaftar)...',
                                ],
                                [
                                    'label' => 'Kendala Akun',
                                    'icon' => 'user',
                                    'subject' => '[Kendala Akun] Bantuan akses atau data akun anggota',
                                    'placeholder' => 'Halo Tim Rise Community, saya mengalami kendala akun anggota (cantumkan email terdaftar dan kendala yang dialami)...',
                                ],
                                [
                                    'label' => 'Kemitraan & PR',
                                    'icon' => 'briefcase',
                                    'subject' => '[Kemitraan & PR] Proposal kolaborasi & kerja sama komunitas',
                                    'placeholder' => 'Halo Tim Rise Community, kami dari (nama instansi/komunitas) ingin mengajukan kerja sama atau media partner terkait...',
                                ],
                            ];
                            $selectedTopic = old('topic', 'Pertanyaan Umum');
                            $activeTopicConfig = collect($contactTopics)->firstWhere('label', $selectedTopic) ?? $contactTopics[0];
                        @endphp

                        <form action="{{ route('contact.send') }}" method="POST" data-no-swup class="space-y-5">
                            @csrf
                            <div class="hidden" aria-hidden="true">
                                <label for="website">Website</label>
                                <input type="text" id="website" name="website" value="" tabindex="-1" autocomplete="off">
                            </div>
                            <input type="hidden" name="topic" value="{{ $selectedTopic }}" data-contact-topic-input>

                            {{-- Pilih Topik Pesan --}}
                            <div>
                                <span class="block text-[11px] font-extrabold tracking-wider text-[#0B2559]/75 uppercase">
                                    Pilih Topik Pesan
                                </span>
                                <div class="mt-2.5 flex flex-wrap gap-2.5" role="group" aria-label="Pilih Topik Pesan">
                                    @foreach($contactTopics as $topicItem)
                                        @php $isSelectedTopic = $selectedTopic === $topicItem['label']; @endphp
                                        <button type="button"
                                                data-contact-topic="{{ $topicItem['label'] }}"
                                                data-contact-subject="{{ $topicItem['subject'] }}"
                                                data-contact-placeholder="{{ $topicItem['placeholder'] }}"
                                                aria-pressed="{{ $isSelectedTopic ? 'true' : 'false' }}"
                                                class="inline-flex cursor-pointer items-center gap-2 rounded-xl border px-3.5 py-2 text-xs font-bold transition-all duration-200 {{ $isSelectedTopic ? 'border-[#FED804] bg-[#FED804] text-[#0B2559] shadow-[0_8px_20px_-8px_rgba(254,216,4,0.75)]' : 'border-[#0B2559]/12 bg-[#0B2559]/[0.05] text-[#0B2559] hover:bg-[#0B2559]/[0.10]' }}">
                                            <i data-lucide="{{ $topicItem['icon'] }}" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                            <span>{{ $topicItem['label'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="contact-name" class="mb-1.5 block text-[11px] font-extrabold tracking-wider text-[#0B2559]/75 uppercase">
                                        Nama Lengkap <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                            <i data-lucide="user" class="h-4 w-4"></i>
                                        </span>
                                        <input type="text"
                                               id="contact-name"
                                               name="name"
                                               value="{{ old('name') }}"
                                               required
                                               placeholder="Masukkan nama lengkap"
                                               class="w-full rounded-xl border bg-[#F8FAFC] py-2.5 pr-4 pl-10 text-sm text-[#101828] placeholder:text-slate-400 transition focus:border-[#0B2559] focus:bg-white focus:ring-4 focus:ring-[#0B2559]/10 focus:outline-none {{ $errors->has('name') ? 'border-red-400' : 'border-[#E2E8F0]' }}">
                                    </div>
                                    @error('name')
                                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="contact-email" class="mb-1.5 block text-[11px] font-extrabold tracking-wider text-[#0B2559]/75 uppercase">
                                        Alamat Email <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                            <i data-lucide="mail" class="h-4 w-4"></i>
                                        </span>
                                        <input type="email"
                                               id="contact-email"
                                               name="email"
                                               value="{{ old('email') }}"
                                               required
                                               placeholder="nama@email.com"
                                               class="w-full rounded-xl border bg-[#F8FAFC] py-2.5 pr-4 pl-10 text-sm text-[#101828] placeholder:text-slate-400 transition focus:border-[#0B2559] focus:bg-white focus:ring-4 focus:ring-[#0B2559]/10 focus:outline-none {{ $errors->has('email') ? 'border-red-400' : 'border-[#E2E8F0]' }}">
                                    </div>
                                    @error('email')
                                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="contact-subject" class="mb-1.5 block text-[11px] font-extrabold tracking-wider text-[#0B2559]/75 uppercase">
                                    Subjek <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                        <i data-lucide="tag" class="h-4 w-4"></i>
                                    </span>
                                    <input type="text"
                                           id="contact-subject"
                                           name="subject"
                                           value="{{ old('subject', $activeTopicConfig['subject']) }}"
                                           required
                                           placeholder="Subjek pesan Anda"
                                           class="w-full rounded-xl border bg-[#F8FAFC] py-2.5 pr-4 pl-10 text-sm text-[#101828] placeholder:text-slate-400 transition focus:border-[#0B2559] focus:bg-white focus:ring-4 focus:ring-[#0B2559]/10 focus:outline-none {{ $errors->has('subject') ? 'border-red-400' : 'border-[#E2E8F0]' }}">
                                </div>
                                @error('subject')
                                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact-message" class="mb-1.5 block text-[11px] font-extrabold tracking-wider text-[#0B2559]/75 uppercase">
                                    Pesan Anda <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute top-3 left-3.5 text-slate-400">
                                        <i data-lucide="message-square" class="h-4 w-4"></i>
                                    </span>
                                    <textarea id="contact-message"
                                              name="message"
                                              rows="4"
                                              required
                                              placeholder="{{ $activeTopicConfig['placeholder'] }}"
                                              class="w-full rounded-xl border bg-[#F8FAFC] py-2.5 pr-4 pl-10 text-sm text-[#101828] placeholder:text-slate-400 transition focus:border-[#0B2559] focus:bg-white focus:ring-4 focus:ring-[#0B2559]/10 focus:outline-none {{ $errors->has('message') ? 'border-red-400' : 'border-[#E2E8F0]' }}">{{ old('message') }}</textarea>
                                </div>
                                @error('message')
                                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pt-1">
                                <button type="submit"
                                        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#FED804] px-6 py-3 text-sm font-extrabold text-[#0B2559] shadow-[0_10px_24px_-10px_rgba(254,216,4,0.8)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#ffe135] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B2559]">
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

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const topicButtons = Array.from(document.querySelectorAll('[data-contact-topic]'));
        const topicInput = document.querySelector('[data-contact-topic-input]');
        const subjectInput = document.getElementById('contact-subject');
        const messageInput = document.getElementById('contact-message');
        if (!topicButtons.length) return;

        const activeClasses = ['border-[#FED804]', 'bg-[#FED804]', 'text-[#0B2559]', 'shadow-[0_8px_20px_-8px_rgba(254,216,4,0.75)]'];
        const inactiveClasses = ['border-[#0B2559]/12', 'bg-[#0B2559]/[0.05]', 'text-[#0B2559]', 'hover:bg-[#0B2559]/[0.10]'];
        const defaultSubjects = topicButtons.map((b) => (b.getAttribute('data-contact-subject') || '').trim());

        topicButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const topic = btn.getAttribute('data-contact-topic') || 'Pertanyaan Umum';
                const subjectTpl = btn.getAttribute('data-contact-subject') || `[${topic}] `;
                const placeholderTpl = btn.getAttribute('data-contact-placeholder') || '';
                if (topicInput) topicInput.value = topic;

                topicButtons.forEach((other) => {
                    const isCurrent = other === btn;
                    other.setAttribute('aria-pressed', isCurrent ? 'true' : 'false');
                    activeClasses.forEach((cls) => other.classList.toggle(cls, isCurrent));
                    inactiveClasses.forEach((cls) => other.classList.toggle(cls, !isCurrent));
                });

                if (subjectInput) {
                    const currentVal = subjectInput.value.trim();
                    if (currentVal === '' || defaultSubjects.includes(currentVal)) {
                        subjectInput.value = subjectTpl;
                    } else {
                        const stripped = currentVal.replace(/^\[[^\]]+\]\s*/, '');
                        subjectInput.value = `[${topic}] ${stripped}`;
                    }
                }

                if (messageInput && placeholderTpl) {
                    messageInput.setAttribute('placeholder', placeholderTpl);
                }
            });
        });
    });
    </script>

    {{-- D. Informasi Komunitas dan FAQ (Dua kolom tanpa card, latar bersih tanpa grid) --}}
    <div class="relative z-10 bg-[#F8FAFC] pb-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <section class="pt-10" aria-label="Informasi Komunitas dan FAQ">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
                {{-- Kolom Kiri: Peta Lokasi Sekretariat --}}
                <div class="lg:col-span-5">
                    <div class="flex items-center gap-2.5">
                        <span class="h-6 w-1.5 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                        <h2 class="text-xl font-extrabold text-[#101828]">Lokasi Sekretariat</h2>
                    </div>
                    <p class="mt-3 text-sm font-bold text-[#0B2559]">
                        Sekretariat Rise Community
                    </p>
                    <p class="mt-1 text-sm leading-relaxed text-slate-600">
                        Jl. Dewi Sartika No. 289, Cawang, Kramat Jati, Jakarta Timur 13630
                    </p>

                    <div class="mt-4 overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white shadow-xs">
                        <iframe title="Peta Lokasi Sekretariat Rise Community"
                                src="https://maps.google.com/maps?q=Jl.+Dewi+Sartika+No.+289,+Cawang,+Kramat+Jati,+Jakarta+Timur+13630&t=&z=16&ie=UTF8&iwloc=&output=embed"
                                class="h-56 w-full border-0 sm:h-64"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen></iframe>
                    </div>

                    <a href="https://www.google.com/maps/search/?api=1&query=Jl.+Dewi+Sartika+No.+289,+Cawang,+Kramat+Jati,+Jakarta+Timur+13630"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-[#0B2559] transition-colors hover:text-[#003EC3] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
                        <i data-lucide="map-pin" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span>Buka di Google Maps</span>
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    </a>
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
