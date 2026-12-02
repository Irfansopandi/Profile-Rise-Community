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
                'price' => 25000,
                'original_price' => 50000,
                'description' => 'Learn, share, and grow together.',
                'content' => 'Program pelatihan rutin yang dirancang untuk membekali mahasiswa dengan keterampilan praktis di bidang teknologi, desain kreatif, komunikasi, dan kepemimpinan.',
                'image' => 'rise-community/about/about-workshop.jpg',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Social Action',
                'slug' => 'social-action',
                'category' => 'Social',
                'price' => 0,
                'original_price' => 75000,
                'description' => 'Create a positive impact for society.',
                'content' => 'Inisiatif pengabdian dan aksi sosial mahasiswa untuk berkontribusi nyata bagi masyarakat sekitar melalui kolaborasi lintas divisi.',
                'image' => 'rise-community/about/about-together.jpg',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Creative Hub',
                'slug' => 'creative-hub',
                'category' => 'Creative',
                'price' => 35000,
                'original_price' => null,
                'description' => 'Explore your creativity without limits.',
                'content' => 'Ruang kolaborasi kreatif untuk produksi konten digital, fotografi, videografi, dan karya media mahasiswa yang inspiratif.',
                'image' => 'rise-community/hero/hero-community.jpg',
                'is_featured' => true,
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
