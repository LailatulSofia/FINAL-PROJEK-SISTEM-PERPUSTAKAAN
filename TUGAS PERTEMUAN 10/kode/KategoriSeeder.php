<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriData = [
            [
                'nama_kategori' => 'Programming',
                'deskripsi' => 'Buku pemrograman dan coding',
                'icon' => 'code-slash',
                'warna' => 'primary'
            ],
            [
                'nama_kategori' => 'Database',
                'deskripsi' => 'Buku sistem basis data',
                'icon' => 'database',
                'warna' => 'success'
            ],
            [
                'nama_kategori' => 'Web Design',
                'deskripsi' => 'Buku desain web dan antarmuka',
                'icon' => 'palette',
                'warna' => 'info'
            ],
            [
                'nama_kategori' => 'Networking',
                'deskripsi' => 'Buku jaringan komputer dan keamanan',
                'icon' => 'wifi',
                'warna' => 'warning'
            ],
            [
                'nama_kategori' => 'Data Science',
                'deskripsi' => 'Buku analisis data dan machine learning',
                'icon' => 'graph-up',
                'warna' => 'danger'
            ],
        ];

        foreach ($kategoriData ?? [] as $data) {
            Kategori::updateOrCreate(['nama_kategori' => $data['nama_kategori']], $data);
        }
    }
}