<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Seed 10 dummy gallery/activity items with distinct photos for the Activities page.
     */
    public function run(): void
    {
        $activities = [
            [
                'title' => 'Workshop Web Development & Kolaborasi Git',
                'description' => 'Sesi praktik langsung membangun aplikasi web modern dan alur kerja kolaborasi tim menggunakan Git & GitHub.',
                'image' => 'rise-community/about/about-workshop.jpg',
                'event_date' => now()->subDays(3)->toDateString(),
            ],
            [
                'title' => 'Gathering Kebersamaan Anggota Baru RISE',
                'description' => 'Momen perkenalan anggota baru bersama pengurus dan mentor lintas divisi untuk membangun koneksi awal.',
                'image' => 'rise-community/about/about-together.jpg',
                'event_date' => now()->subDays(7)->toDateString(),
            ],
            [
                'title' => 'Seminar Mahasiswa: Grow Together, Rise Beyond Limits',
                'description' => 'Diskusi terbuka tentang pengembangan diri, kepemimpinan mahasiswa, dan peran komunitas kreatif di kampus.',
                'image' => 'rise-community/hero/hero-community.jpg',
                'event_date' => now()->subDays(12)->toDateString(),
            ],
            [
                'title' => 'Creative Media Production & Visual Storytelling',
                'description' => 'Pelatihan fotografi, videografi, dan desain komunikasi visual bersama divisi Media Kreatif.',
                'image' => 'rise-community/about/about-workshop.jpg',
                'event_date' => now()->subDays(18)->toDateString(),
            ],
            [
                'title' => 'Aksi Sosial & Kolaborasi Lintas Komunitas',
                'description' => 'Kegiatan pengabdian dan berbagi manfaat bersama mitra komunitas mahasiswa di lingkungan sekitar.',
                'image' => 'rise-community/about/about-together.jpg',
                'event_date' => now()->subDays(24)->toDateString(),
            ],
            [
                'title' => 'Tech Sharing & Eksplorasi Produk Digital',
                'description' => 'Forum diskusi santai membahas UI/UX, arsitektur sistem, dan pengalaman membangun proyek digital.',
                'image' => 'rise-community/hero/hero-community.jpg',
                'event_date' => now()->subDays(30)->toDateString(),
            ],
            [
                'title' => 'Klinik Jurnalisme Kampus & Penulisan Editorial',
                'description' => 'Pelatihan teknik wawancara, penulisan berita kampus, dan penyusunan konten publikasi yang informatif.',
                'image' => 'rise-community/about/about-workshop.jpg',
                'event_date' => now()->subDays(36)->toDateString(),
            ],
            [
                'title' => 'Mini Hackathon & Kolaborasi Tim Produk',
                'description' => 'Tantangan membangun prototipe solusi digital dalam satu hari bersama tim lintas jurusan dan divisi.',
                'image' => 'rise-community/about/about-together.jpg',
                'event_date' => now()->subDays(43)->toDateString(),
            ],
            [
                'title' => 'Bootcamp Event Management & Public Speaking',
                'description' => 'Latihan manajemen acara kampus serta teknik berbicara di depan umum secara percaya diri.',
                'image' => 'rise-community/hero/hero-community.jpg',
                'event_date' => now()->subDays(50)->toDateString(),
            ],
            [
                'title' => 'RISE Digital & Creative Showcase',
                'description' => 'Pameran karya proyek digital, desain kreatif, dan dokumentasi kontribusi anggota Rise Community.',
                'image' => 'rise-community/about/about-workshop.jpg',
                'event_date' => now()->subDays(58)->toDateString(),
            ],
        ];

        foreach ($activities as $activity) {
            Gallery::updateOrCreate(
                ['title' => $activity['title']],
                $activity
            );
        }
    }
}
