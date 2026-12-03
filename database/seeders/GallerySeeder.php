<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Seed dummy gallery/activity items for the Activities page.
     */
    public function run(): void
    {
        $activities = [
            [
                'title' => 'Workshop Web Development & Kolaborasi Git',
                'description' => 'Sesi praktik langsung membangun aplikasi web modern dan alur kerja kolaborasi tim menggunakan Git & GitHub.',
                'image' => 'rise-community/about/about-workshop.jpg',
                'event_date' => now()->subDays(4)->toDateString(),
            ],
            [
                'title' => 'Gathering Kebersamaan Anggota Baru RISE',
                'description' => 'Momen perkenalan anggota baru bersama pengurus dan mentor lintas divisi untuk membangun koneksi awal.',
                'image' => 'rise-community/about/about-together.jpg',
                'event_date' => now()->subDays(9)->toDateString(),
            ],
            [
                'title' => 'Seminar Mahasiswa: Grow Together, Rise Beyond Limits',
                'description' => 'Diskusi terbuka tentang pengembangan diri, kepemimpinan mahasiswa, dan peran komunitas kreatif di kampus.',
                'image' => 'rise-community/hero/hero-community.jpg',
                'event_date' => now()->subDays(15)->toDateString(),
            ],
            [
                'title' => 'Creative Media Production & Visual Storytelling',
                'description' => 'Pelatihan fotografi, videografi, dan desain komunikasi visual bersama divisi Media Kreatif.',
                'image' => 'rise-community/about/about-workshop.jpg',
                'event_date' => now()->subDays(22)->toDateString(),
            ],
            [
                'title' => 'Aksi Sosial & Kolaborasi Lintas Komunitas',
                'description' => 'Kegiatan pengabdian dan berbagi manfaat bersama mitra komunitas mahasiswa di lingkungan sekitar.',
                'image' => 'rise-community/about/about-together.jpg',
                'event_date' => now()->subDays(30)->toDateString(),
            ],
            [
                'title' => 'Tech Sharing & Eksplorasi Produk Digital',
                'description' => 'Forum diskusi santai membahas UI/UX, arsitektur sistem, dan pengalaman membangun proyek digital.',
                'image' => 'rise-community/hero/hero-community.jpg',
                'event_date' => now()->subDays(38)->toDateString(),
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
