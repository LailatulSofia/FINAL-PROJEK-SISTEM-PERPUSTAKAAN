<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori_list = [
            [
                'id' => 1,
                'nama' => 'Programming',
                'deskripsi' => 'Buku pemrograman, framework, dan coding modern',
                'jumlah_buku' => 3
            ],
            [
                'id' => 2,
                'nama' => 'Database',
                'deskripsi' => 'Buku mengenai basis data, query, dan optimasi SQL',
                'jumlah_buku' => 1
            ],
            [
                'id' => 3,
                'nama' => 'Web Design',
                'deskripsi' => 'Buku panduan desain antarmuka, HTML, dan CSS',
                'jumlah_buku' => 1
            ],
            [
                'id' => 4,
                'nama' => 'Fiksi',
                'deskripsi' => 'Kumpulan novel, komik, dan cerita hiburan',
                'jumlah_buku' => 0
            ],
            [
                'id' => 5,
                'nama' => 'Sains',
                'deskripsi' => 'Buku ilmu pengetahuan alam, fisika, dan matematika',
                'jumlah_buku' => 0
            ],
        ];
        
        return view('kategori.index', compact('kategori_list'));
    }

    public function show($id)
    {
        $semua_kategori = [
            1 => [
                'id' => 1,
                'nama' => 'Programming',
                'deskripsi' => 'Buku pemrograman, framework, dan coding modern',
                'jumlah_buku' => 3
            ],
            2 => [
                'id' => 2,
                'nama' => 'Database',
                'deskripsi' => 'Buku mengenai basis data, query, dan optimasi SQL',
                'jumlah_buku' => 1
            ],
            3 => [
                'id' => 3,
                'nama' => 'Web Design',
                'deskripsi' => 'Buku panduan desain antarmuka, HTML, dan CSS',
                'jumlah_buku' => 1
            ],
            4 => [
                'id' => 4,
                'nama' => 'Fiksi',
                'deskripsi' => 'Kumpulan novel, komik, dan cerita hiburan',
                'jumlah_buku' => 0
            ],
            5 => [
                'id' => 5,
                'nama' => 'Sains',
                'deskripsi' => 'Buku ilmu pengetahuan alam, fisika, dan matematika',
                'jumlah_buku' => 0
            ],
        ];

        $kategori = collect($semua_kategori)->firstWhere('id', $id);

        if (!$kategori) {
            abort(404, 'Kategori tidak ditemukan');
        }

        $semua_buku = [
            [
                'kategori_id' => 1,
                'judul' => 'Pemrograman PHP',
                'pengarang' => 'Budi Raharjo',
                'harga' => 75000,
                'stok' => 10
            ],
            [
                'kategori_id' => 1,
                'judul' => 'Laravel Framework',
                'pengarang' => 'Andi Nugroho',
                'harga' => 125000,
                'stok' => 5
            ],
            [
                'kategori_id' => 1,
                'judul' => 'JavaScript Modern',
                'pengarang' => 'Rina Wijaya',
                'harga' => 80000,
                'stok' => 12
            ],
            [
                'kategori_id' => 2,
                'judul' => 'MySQL Database',
                'pengarang' => 'Siti Aminah',
                'harga' => 95000,
                'stok' => 0
            ],
            [
                'kategori_id' => 3,
                'judul' => 'Web Design',
                'pengarang' => 'Dedi Santoso',
                'harga' => 85000,
                'stok' => 8
            ],
        ]; 

        $buku_list = collect($semua_buku)->where('kategori_id', $id)->all();
        
        return view('kategori.show', compact('kategori', 'buku_list'));
    }

    public function search($keyword)
    {
        $kategori_list = [
            [
                'id' => 1,
                'nama' => 'Programming',
                'deskripsi' => 'Buku pemrograman dan coding',
                'jumlah_buku' => 25
            ],
            [
                'id' => 2,
                'nama' => 'Database',
                'deskripsi' => 'Buku MySQL dan PostgreSQL',
                'jumlah_buku' => 18
            ],
            [
                'id' => 3,
                'nama' => 'Jaringan',
                'deskripsi' => 'Buku jaringan komputer',
                'jumlah_buku' => 15
            ],
            [
                'id' => 4,
                'nama' => 'Desain Grafis',
                'deskripsi' => 'Buku Photoshop dan Illustrator',
                'jumlah_buku' => 10
            ],
            [
                'id' => 5,
                'nama' => 'Artificial Intelligence',
                'deskripsi' => 'Buku Machine Learning dan AI',
                'jumlah_buku' => 12
            ],
        ];

        $hasil = array_filter($kategori_list, function ($kategori) use ($keyword) {
            return stripos($kategori['nama'], $keyword) !== false;
        });

        return view('kategori.search', [
            'keyword' => $keyword,
            'hasil' => $hasil
        ]);
    }
}