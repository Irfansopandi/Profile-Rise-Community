<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Seed dummy members for Tim Inti and all divisions.
     */
    public function run(): void
    {
        $members = [
            // Pembina (Tim Inti)
            [
                'nama' => 'Dr. Hendra Wijaya, M.Kom.',
                'nim' => 10000001,
                'kampus' => '',
                'divisi' => '',
                'jabatan' => 'Pembina',
                'photo' => null,
            ],

            // Fullstack Developer
            [
                'nama' => 'Rizky Pratama',
                'nim' => 24010001,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Fullstack Developer',
                'jabatan' => 'Mentor',
                'photo' => null,
            ],
            [
                'nama' => 'Nadia Putri',
                'nim' => 24010002,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Fullstack Developer',
                'jabatan' => 'Koordinator',
                'photo' => null,
            ],
            [
                'nama' => 'Bagas Saputra',
                'nim' => 24010003,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Fullstack Developer',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],
            [
                'nama' => 'Siti Rahmawati',
                'nim' => 24010004,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Fullstack Developer',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],
            [
                'nama' => 'Fajar Nugroho',
                'nim' => 24010005,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Fullstack Developer',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],

            // Media Kreatif
            [
                'nama' => 'Alya Kusuma',
                'nim' => 24020001,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Media Kreatif',
                'jabatan' => 'Mentor',
                'photo' => null,
            ],
            [
                'nama' => 'Dimas Aditya',
                'nim' => 24020002,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Media Kreatif',
                'jabatan' => 'Koordinator',
                'photo' => null,
            ],
            [
                'nama' => 'Clara Wijaya',
                'nim' => 24020003,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Media Kreatif',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],
            [
                'nama' => 'Reza Mahendra',
                'nim' => 24020004,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Media Kreatif',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],

            // RC News
            [
                'nama' => 'Dina Maharani',
                'nim' => 24030001,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'RC News',
                'jabatan' => 'Mentor',
                'photo' => null,
            ],
            [
                'nama' => 'Arif Hidayat',
                'nim' => 24030002,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'RC News',
                'jabatan' => 'Koordinator',
                'photo' => null,
            ],
            [
                'nama' => 'Maya Lestari',
                'nim' => 24030003,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'RC News',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],
            [
                'nama' => 'Kevin Gunawan',
                'nim' => 24030004,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'RC News',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],

            // Event
            [
                'nama' => 'Rama Permana',
                'nim' => 24040001,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Event',
                'jabatan' => 'Mentor',
                'photo' => null,
            ],
            [
                'nama' => 'Tari Puspita',
                'nim' => 24040002,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Event',
                'jabatan' => 'Koordinator',
                'photo' => null,
            ],
            [
                'nama' => 'Ilham Fauzi',
                'nim' => 24040003,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Event',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],
            [
                'nama' => 'Putri Anindya',
                'nim' => 24040004,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Event',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],
            [
                'nama' => 'Andika Ramadhan',
                'nim' => 24040005,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Event',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],

            // Public Relations
            [
                'nama' => 'Salsa Azzahra',
                'nim' => 24050001,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Public Relations',
                'jabatan' => 'Mentor',
                'photo' => null,
            ],
            [
                'nama' => 'Bima Santoso',
                'nim' => 24050002,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Public Relations',
                'jabatan' => 'Koordinator',
                'photo' => null,
            ],
            [
                'nama' => 'Larasati Dewi',
                'nim' => 24050003,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Public Relations',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],
            [
                'nama' => 'Yoga Pratama',
                'nim' => 24050004,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Public Relations',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],

            // Community Development
            [
                'nama' => 'Farhan Hakim',
                'nim' => 24060001,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Community Development',
                'jabatan' => 'Mentor',
                'photo' => null,
            ],
            [
                'nama' => 'Intan Permata',
                'nim' => 24060002,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Community Development',
                'jabatan' => 'Koordinator',
                'photo' => null,
            ],
            [
                'nama' => 'Raka Pradipta',
                'nim' => 24060003,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Community Development',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],
            [
                'nama' => 'Nisa Aulia',
                'nim' => 24060004,
                'kampus' => 'Universitas Bina Sarana Informatika (UBSI)',
                'divisi' => 'Community Development',
                'jabatan' => 'Anggota',
                'photo' => null,
            ],
        ];

        foreach ($members as $member) {
            Member::updateOrCreate(
                ['nim' => $member['nim']],
                $member
            );
        }
    }
}
