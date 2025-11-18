<?php

namespace Database\Seeders;

use App\Models\KategoriMasalah;
use Illuminate\Database\Seeder;

class KategoriMasalahSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'nama_kategori' => 'Akademik',
                'deskripsi' => 'Masalah terkait pembelajaran dan prestasi akademik',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Pribadi',
                'deskripsi' => 'Masalah personal dan emosional siswa',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Sosial',
                'deskripsi' => 'Masalah hubungan dengan teman dan lingkungan sosial',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Karir',
                'deskripsi' => 'Konsultasi tentang pilihan karir dan masa depan',
                'is_active' => true,
            ],
            [
                'nama_kategori' => 'Keluarga',
                'deskripsi' => 'Masalah terkait hubungan dan kondisi keluarga',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            KategoriMasalah::create($category);
        }
    }
}

