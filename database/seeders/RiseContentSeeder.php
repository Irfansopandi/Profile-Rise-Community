<?php

namespace Database\Seeders;

use App\Models\NewsPost;
use App\Models\Program;
use Illuminate\Database\Seeder;

class RiseContentSeeder extends Seeder
{
    /**
     * Sample development content for Programs & News so homepage sections
     * render with real database records until official content is updated via Admin.
     */
    public function run(): void
    {
        $programs = [
            [
                'title' => 'Community Workshop',
                'slug' => 'community-workshop',
                'category' => 'Workshop',
                'mode' => 'OFFLINE',
                'price' => 25000,
                'original_price' => 50000,
                'event_date' => now()->addDays(14)->toDateString(),
                'event_time' => '09.00 - 12.00 WIB',
                'location' => 'Aula Universitas Bina Sarana Informatika (UBSI)',
                'maps_url' => 'https://maps.google.com/?q=Universitas+Bina+Sarana+Informatika',
                'meeting_url' => null,
                'quota' => 60,
                'registered_count' => 18,
                'description' => 'Learn, share, and grow together.',
                'content' => 'Program pelatihan rutin yang dirancang untuk membekali mahasiswa dengan keterampilan praktis di bidang teknologi, desain kreatif, komunikasi, dan kepemimpinan.',
                'benefits' => [
                    'E-Sertifikat Resmi | Sertifikat digital terverifikasi Rise Community setelah presensi & evaluasi.',
                    'Materi & Wawasan Praktis | Akses slide presentasi dan rangkuman materi pembelajaran usai sesi.',
                    'Forum QnA & Jejaring | Ruang tanya jawab langsung dan koneksi bersama mahasiswa se-Indonesia.',
                    'Penugasan & Sertifikat Apresiasi | Kesempatan mengumpulkan karya praktik untuk meraih Sertifikat Apresiasi.',
                ],
                'image' => 'rise-community/about/about-workshop.jpg',
                'is_featured' => true,
                'is_registration_open' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Social Action',
                'slug' => 'social-action',
                'category' => 'Social',
                'mode' => 'OFFLINE',
                'price' => 0,
                'original_price' => 75000,
                'event_date' => now()->addDays(21)->toDateString(),
                'event_time' => '08.00 - 13.00 WIB',
                'location' => 'Sekitar Kampus UBSI & Mitra Komunitas',
                'maps_url' => 'https://maps.google.com/?q=Universitas+Bina+Sarana+Informatika',
                'meeting_url' => null,
                'quota' => 45,
                'registered_count' => 12,
                'description' => 'Create a positive impact for society.',
                'content' => 'Inisiatif pengabdian dan aksi sosial mahasiswa untuk berkontribusi nyata bagi masyarakat sekitar melalui kolaborasi lintas divisi.',
                'benefits' => [
                    'Akses Tiket & Detail Venue | Informasi titik kumpul, jadwal, dan perlengkapan kegiatan resmi.',
                    'Presensi & Check-in Kehadiran | Pencatatan kehadiran resmi peserta selama program berlangsung.',
                    'E-Sertifikat Kontribusi | Sertifikat digital resmi atas partisipasi aktif dalam aksi sosial.',
                    'Jejaring Lintas Divisi | Kolaborasi langsung bersama anggota dan mentor Rise Community.',
                ],
                'image' => 'rise-community/about/about-together.jpg',
                'is_featured' => true,
                'is_registration_open' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Creative Hub',
                'slug' => 'creative-hub',
                'category' => 'Creative',
                'mode' => 'ONLINE',
                'price' => 35000,
                'original_price' => null,
                'event_date' => now()->addDays(28)->toDateString(),
                'event_time' => '19.00 - 21.00 WIB',
                'location' => null,
                'maps_url' => null,
                'meeting_url' => 'https://zoom.us/j/rise-creative-hub',
                'quota' => 80,
                'registered_count' => 24,
                'description' => 'Explore your creativity without limits.',
                'content' => 'Ruang kolaborasi kreatif untuk produksi konten digital, fotografi, videografi, dan karya media mahasiswa yang inspiratif.',
                'benefits' => [
                    'Materi & Template Kreatif | Akses slide presentasi dan aset pembelajaran produksi media.',
                    'Forum Diskusi Peserta | Ruang diskusi aktif bersama mentor dan peserta lintas kampus.',
                    'Pengumpulan Tugas & Umpan Balik | Kesempatan mengirimkan karya untuk ditinjau langsung oleh mentor.',
                    'E-Sertifikat Resmi | Sertifikat digital terverifikasi setelah menyelesaikan rangkaian sesi.',
                ],
                'image' => 'rise-community/hero/hero-community.jpg',
                'is_featured' => true,
                'is_registration_open' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($programs as $program) {
            Program::updateOrCreate(['slug' => $program['slug']], $program);
        }

        $news = [
            [
                'title' => 'Rise Community Gelar Program Workshop Inspiratif',
                'slug' => 'rise-community-gelar-program-workshop-inspiratif',
                'category' => 'Event',
                'excerpt' => 'Sesi berbagi pengalaman dan praktik langsung bersama mahasiswa lintas kampus.',
                'content' => 'Rise Community menyelenggarakan workshop kolaboratif yang menghadirkan berbagai sesi penguatan soft skill dan hard skill bagi mahasiswa baru maupun aktif.',
                'image' => 'rise-community/about/about-workshop.jpg',
                'published_at' => now()->subDays(5)->toDateString(),
                'is_published' => true,
            ],
            [
                'title' => 'Kolaborasi untuk Dampak Lebih Besar',
                'slug' => 'kolaborasi-untuk-dampak-lebih-besar',
                'category' => 'Update',
                'excerpt' => 'Membangun jejaring kemitraan komunitas untuk memperluas ruang karya mahasiswa.',
                'content' => 'Melalui semangat kebersamaan dan kolaborasi, Rise Community membuka peluang kerja sama dengan organisasi mahasiswa dan mitra kreatif.',
                'image' => 'rise-community/about/about-together.jpg',
                'published_at' => now()->subDays(10)->toDateString(),
                'is_published' => true,
            ],
            [
                'title' => 'Dokumentasi Kegiatan Rise Community',
                'slug' => 'dokumentasi-kegiatan-rise-community',
                'category' => 'Activity',
                'excerpt' => 'Rangkuman momen kebersamaan dan kegiatan produktif anggota Rise Community.',
                'content' => 'Setiap kegiatan di Rise Community didokumentasikan sebagai jejak pembelajaran, portofolio, dan inspirasi bagi calon anggota baru.',
                'image' => 'rise-community/hero/hero-community.jpg',
                'published_at' => now()->subDays(14)->toDateString(),
                'is_published' => true,
            ],
        ];

        foreach ($news as $item) {
            NewsPost::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
