<?php

use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PerpustakaanController;

Route::get('/', function () {
    return view('welcome');
});

// Route test koneksi database
Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();
        
        return "Koneksi database berhasil!<br />Database: <strong>{$dbName}</strong>";
    } catch (\Exception $e) {
        return "Koneksi database gagal!<br />Error: " . $e->getMessage();
    }
});

// route menggunakan controller
Route::get('/perpustakaan', [PerpustakaanController::class, 'index']);
Route::get('/buku/{id}', [PerpustakaanController::class, 'show']);
Route::get('/about', [PerpustakaanController::class, 'about']);

Route::get('/anggota', function () {

    $anggota_list = [
        [
            'id' => 1,
            'kode' => 'AGT-001',
            'nama' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'telepon' => '081234567890',
            'alamat' => 'Jakarta',
            'status' => 'Aktif'
        ],
        [
            'id' => 2,
            'kode' => 'AGT-002',
            'nama' => 'Siti Aminah',
            'email' => 'siti@email.com',
            'telepon' => '081234567891',
            'alamat' => 'Bandung',
            'status' => 'Aktif'
        ],
        [
            'id' => 3,
            'kode' => 'AGT-003',
            'nama' => 'Andi Saputra',
            'email' => 'andi@email.com',
            'telepon' => '081234567892',
            'alamat' => 'Surabaya',
            'status' => 'Aktif'
        ],
        [
            'id' => 4,
            'kode' => 'AGT-004',
            'nama' => 'Dewi Lestari',
            'email' => 'dewi@email.com',
            'telepon' => '081234567893',
            'alamat' => 'Semarang',
            'status' => 'Nonaktif'
        ],
        [
            'id' => 5,
            'kode' => 'AGT-005',
            'nama' => 'Rizky Pratama',
            'email' => 'rizky@email.com',
            'telepon' => '081234567894',
            'alamat' => 'Yogyakarta',
            'status' => 'Aktif'
        ],
    ];

    return view('anggota.index', compact('anggota_list'));
});

Route::get('/anggota/{id}', function ($id) {

    $anggota_list = [
        [
            'id' => 1,
            'kode' => 'AGT-001',
            'nama' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'telepon' => '081234567890',
            'alamat' => 'Jakarta',
            'status' => 'Aktif'
        ],
        [
            'id' => 2,
            'kode' => 'AGT-002',
            'nama' => 'Siti Aminah',
            'email' => 'siti@email.com',
            'telepon' => '081234567891',
            'alamat' => 'Bandung',
            'status' => 'Aktif'
        ],
        [
            'id' => 3,
            'kode' => 'AGT-003',
            'nama' => 'Andi Saputra',
            'email' => 'andi@email.com',
            'telepon' => '081234567892',
            'alamat' => 'Surabaya',
            'status' => 'Aktif'
        ],
        [
            'id' => 4,
            'kode' => 'AGT-004',
            'nama' => 'Dewi Lestari',
            'email' => 'dewi@email.com',
            'telepon' => '081234567893',
            'alamat' => 'Semarang',
            'status' => 'Nonaktif'
        ],
        [
            'id' => 5,
            'kode' => 'AGT-005',
            'nama' => 'Rizky Pratama',
            'email' => 'rizky@email.com',
            'telepon' => '081234567894',
            'alamat' => 'Yogyakarta',
            'status' => 'Aktif'
        ],
    ];

    $anggota = collect($anggota_list)->firstWhere('id', $id);

    return view('anggota.show', compact('anggota'));
});

Route::get('/hello', function () {
    return 'Hello dari Laravel!';
});

Route::get('/info', function () {
    return '<h1>Sistem Perpustakaan</h1><p>Selamat datang!</p>';
});

Route::get('/buku', function () {
    return [
        'judul' => 'Laravel Programming',
        'pengarang' => 'John Doe',
        'harga' => 150000
    ];
});

Route::get('/kategori', [KategoriController::class, 'index']);
Route::get('/kategori/{id}', [KategoriController::class, 'show']);
Route::get('/kategori/search/{keyword}', [KategoriController::class, 'search']);

// Route dg parameter required
// Dikomentari karena sudah menggunakan controller
// Route::get('/buku/{id}', function ($id) {
//     return "Detail buku dengan ID: " . $id;
// });

// // Route dg parameter optional
// Route::get('/kategori/{nama?}', function ($nama = 'Semua Kategori') {
//     return "Menampilkan kategori: " . $nama;
// });

// // Route dg multiple parameters
// Route::get('/search/{kategori}/{keyword}', function ($kategori, $keyword) {
//     return "Cari buku kategori: $kategori dengan keyword: $keyword";
// });

// named route
// Route::get('/perpustakaan', function () {
//     return 'Halaman Perpustakaan';
// })->name('perpus.home');

// gunakan named route
// Route::get('/test-route', function () {
//     $url = route('perpus.home');
//     return "URL perpustakaan: " . $url;
// });

// Dikomentari karena sudah menggunakan controller
// Route::get('/perpustakaan', function () {
//     // data untuk dikirim ke view
//     $nama_sistem = "Sistem Perpustakaan Laravel";
//     $versi = "12.x";
//     $total_buku = 5;

//     $buku_list = [
//         [
//             'judul' => 'Pemrograman PHP',
//             'pengarang' => 'Budi Raharjo',
//             'harga' => 75000,
//             'stok' => 10
//         ],
//         [
//             'judul' => 'Laravel Framework',
//             'pengarang' => 'Andi Nugroho',
//             'harga' => 125000,
//             'stok' => 5
//         ],
//         [
//             'judul' => 'MySQL Database',
//             'pengarang' => 'Siti Aminah',
//             'harga' => 95000,
//             'stok' => 0
//         ],
//         [
//             'judul' => 'Web Design',
//             'pengarang' => 'Dedi Santoso',
//             'harga' => 85000,
//             'stok' => 8
//         ],
//         [
//             'judul' => 'JavaScript Modern',
//             'pengarang' => 'Rina Wijaya',
//             'harga' => 80000,
//             'stok' => 12
//         ]
//     ];

//     return view('perpustakaan.index', compact(
//         'nama_sistem',
//         'versi',
//         'total_buku',
//         'buku_list'
//     ));
// });