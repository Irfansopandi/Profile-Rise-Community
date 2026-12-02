@extends('layouts.app')

@section('title', 'Hubungi Kami — Rise Community')

@section('content')
<section class="bg-white pt-28 pb-10 border-b border-slate-200/80">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-[#101828] sm:text-4xl">Hubungi Kami</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
            Hubungi tim Rise Community untuk informasi keanggotaan, kolaborasi acara, atau kemitraan komunitas.
        </p>
    </div>
</section>

<section class="bg-[#F5F8FC] py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <div class="rounded-xl border border-slate-200/80 bg-white p-8">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#EBF3FE] text-[#003EC3]">
                    <i data-lucide="mail" class="h-6 w-6"></i>
                </div>
                <h2 class="mt-5 text-lg font-bold text-[#101828]">Email Resmi</h2>
                <p class="mt-2 text-sm text-slate-600">Kirimkan pertanyaan atau proposal kolaborasi melalui email kami.</p>
                <a href="mailto:{{ $closing['email'] ?? 'risecom851@gmail.com' }}" class="mt-4 inline-block text-sm font-bold text-[#003EC3] hover:underline">
                    {{ $closing['email'] ?? 'risecom851@gmail.com' }}
                </a>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-white p-8">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#EBF3FE] text-[#003EC3]">
                    <i data-lucide="instagram" class="h-6 w-6"></i>
                </div>
                <h2 class="mt-5 text-lg font-bold text-[#101828]">Media Sosial</h2>
                <p class="mt-2 text-sm text-slate-600">Ikuti pembaruan kegiatan dan dokumentasi harian Rise Community.</p>
                <p class="mt-4 text-sm font-bold text-[#003EC3]">{{ $closing['instagram_tiktok'] ?? '@rise_communityy' }}</p>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-white p-8">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#EBF3FE] text-[#003EC3]">
                    <i data-lucide="user-plus" class="h-6 w-6"></i>
                </div>
                <h2 class="mt-5 text-lg font-bold text-[#101828]">Bergabung Sekarang</h2>
                <p class="mt-2 text-sm text-slate-600">Tertarik menjadi bagian dari Rise Community? Daftar melalui formulir resmi.</p>
                <a href="{{ route('auth.join') }}" class="mt-4 inline-flex items-center gap-2 rounded-full bg-[#FED804] px-5 py-2 text-xs font-bold text-[#101828]">
                    <span>Form Pendaftaran</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
